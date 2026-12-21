#!/bin/sh
set -eu

repository="aaact-aatia/daid-anci"
workflow=".github/workflows/artifact.yml"
artifact_name="daid-site"
destination="${1:-daid-site}"

if ! command -v gh >/dev/null 2>&1; then
    echo "GitHub CLI (gh) is required to download the DAID artifact." >&2
    exit 1
fi

run_id="$(
    gh run list \
        --repo "$repository" \
        --workflow "$workflow" \
        --branch main \
        --status success \
        --limit 1 \
        --json databaseId \
        --jq '.[0].databaseId'
)"

if [ -z "$run_id" ] || [ "$run_id" = "null" ]; then
    echo "No successful Build DAID static artifact run was found on main." >&2
    exit 1
fi

rm -rf "$destination"
mkdir -p "$destination"
gh run download "$run_id" \
    --repo "$repository" \
    --name "$artifact_name" \
    --dir "$destination"

"$(dirname "$0")/validate-daid-artifact.sh" "$destination"
echo "Downloaded DAID artifact from workflow run $run_id."
