#!/bin/sh
set -eu

current_project=""

cleanup() {
    if [ -n "$current_project" ]; then
        docker compose -p "$current_project" -f docker-compose.test.yml down --volumes --remove-orphans
    fi
}
trap cleanup EXIT INT TERM

subject_type_references=$(grep -c 'request_subject_type' database/export-local-seed.sh)
if [ "$subject_type_references" -ne 6 ]; then
    printf 'FAIL: local seed exporter must copy request_subject_type for all three hierarchy tables\n' >&2
    exit 1
fi
printf 'PASS: local seed exporter preserves request subject types\n'

for profile in default clean example local; do
    current_project="rmt-seed-${profile}-test"
    cleanup

    if [ "$profile" = "default" ]; then
        RMT_SEED_PROFILE= docker compose \
            -p "$current_project" \
            -f docker-compose.test.yml \
            up -d --wait seed-db
    else
        RMT_SEED_PROFILE="$profile" docker compose \
            -p "$current_project" \
            -f docker-compose.test.yml \
            up -d --wait seed-db
    fi

    counts=$(docker compose \
        -p "$current_project" \
        -f docker-compose.test.yml \
        exec -T seed-db \
        mysql -uroot -prmt_test_root rmt_seed_test -N -B -e '
            SELECT
                (SELECT COUNT(*) FROM tblaccounttype),
                (SELECT COUNT(*) FROM tblcatalogue),
                (SELECT COUNT(*) FROM tblservices),
                (SELECT COUNT(*) FROM tblteams),
                (SELECT COUNT(*) FROM tblusers),
                (SELECT COUNT(*) FROM tbltriage),
                (SELECT COUNT(*) FROM tblnotificationtemplates
                    WHERE team_id = 0 AND service_id = 0 AND subservice_id = 0 AND status = 1)
        ' 2>/dev/null)

    case "$profile" in
        default) expected=$(printf '4\t3\t10\t2\t12\t12\t18') ;;
        clean) expected=$(printf '4\t0\t0\t0\t0\t0\t18') ;;
        example) expected=$(printf '4\t3\t10\t2\t12\t12\t18') ;;
        local) expected=$(printf '4\t1\t1\t1\t1\t0\t18') ;;
    esac

    if [ "$counts" != "$expected" ]; then
        printf 'FAIL: %s profile returned %s; expected %s\n' "$profile" "$counts" "$expected" >&2
        exit 1
    fi

    printf 'PASS: %s profile (%s)\n' "$profile" "$counts"

    invalid_defaults=$(docker compose \
        -p "$current_project" \
        -f docker-compose.test.yml \
        exec -T seed-db \
        mysql -uroot -prmt_test_root rmt_seed_test -N -B -e "
            SELECT COUNT(*)
            FROM tblnotificationtemplates
            WHERE team_id = 0
              AND service_id = 0
              AND subservice_id = 0
              AND status = 1
              AND (
                  subject = ''
                  OR body = ''
                  OR (audience, event, language) NOT IN (
                      ('client', 'request_created', 'en'),
                      ('client', 'request_created', 'fr'),
                      ('client', 'resolved', 'en'),
                      ('client', 'resolved', 'fr'),
                      ('employee', 'request_created', 'en'),
                      ('employee', 'request_created', 'fr'),
                      ('employee', 'resolved', 'en'),
                      ('employee', 'resolved', 'fr'),
                      ('employee', 'details_updated', 'en'),
                      ('employee', 'details_updated', 'fr'),
                      ('employee', 'reassigned', 'en'),
                      ('employee', 'reassigned', 'fr'),
                      ('employee', 'status_changed', 'en'),
                      ('employee', 'status_changed', 'fr'),
                      ('employee', 'ownership_changed', 'en'),
                      ('employee', 'ownership_changed', 'fr'),
                      ('employee', 'survey_completed', 'en'),
                      ('employee', 'survey_completed', 'fr')
                  )
              )
        " 2>/dev/null)

    if [ "$invalid_defaults" -ne 0 ]; then
        printf 'FAIL: %s profile contains %s invalid notification defaults\n' "$profile" "$invalid_defaults" >&2
        exit 1
    fi

    printf 'PASS: %s profile notification defaults\n' "$profile"

    if [ "$profile" = "default" ] || [ "$profile" = "example" ]; then
        invalid_demo_data=$(docker compose \
            -p "$current_project" \
            -f docker-compose.test.yml \
            exec -T seed-db \
            mysql -uroot -prmt_test_root rmt_seed_test -N -B -e "
                SELECT
                    (SELECT COUNT(*) FROM tbltriage
                     WHERE request_subject IS NULL
                        OR additionalinfo IS NULL
                        OR cataloguenameen IS NULL
                        OR servicenameen IS NULL)
                  + (SELECT COUNT(*) FROM tbltriage request
                     LEFT JOIN tblsubservices subservice ON subservice.id = request.subserviceid
                     WHERE request.subserviceid IS NOT NULL AND subservice.id IS NULL)
                  + (SELECT COUNT(*) FROM tblusers
                     WHERE atype = 5 AND manager_id IS NULL)
            " 2>/dev/null)

        if [ "$invalid_demo_data" -ne 0 ]; then
            printf 'FAIL: %s profile contains stale demo data\n' "$profile" >&2
            exit 1
        fi

        printf 'PASS: %s profile current demo data\n' "$profile"
    fi

    cleanup
    current_project=""
done

current_project="rmt-seed-invalid-test"
cleanup

if RMT_SEED_PROFILE=invalid docker compose \
    -p "$current_project" \
    -f docker-compose.test.yml \
    up -d --wait seed-db; then
    echo "FAIL: invalid profile initialized successfully" >&2
    exit 1
fi

if ! docker compose \
    -p "$current_project" \
    -f docker-compose.test.yml \
    logs seed-db 2>&1 | grep -q "Unsupported RMT_SEED_PROFILE: invalid"; then
    echo "FAIL: invalid profile did not report the expected error" >&2
    exit 1
fi

echo "PASS: invalid profile rejected"
cleanup
current_project=""