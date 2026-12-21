#!/bin/sh
set -eu

site_dir="${1:-daid-site}"

for required_file in \
    "$site_dir/index.html" \
    "$site_dir/en/index.html" \
    "$site_dir/fr/index.html"
do
    if [ ! -f "$required_file" ]; then
        echo "Missing required DAID artifact file: $required_file" >&2
        exit 1
    fi
done

if ! grep -F 'url=/daid/en/' "$site_dir/index.html" >/dev/null ||
   ! grep -F 'window.location.replace("/daid/en/")' "$site_dir/index.html" >/dev/null; then
    echo "DAID root index does not redirect to /daid/en/." >&2
    exit 1
fi

if grep -R -n -E \
    '(href|src)=[\"]/(en|fr|assets)/|(href|src)=['\'']/(en|fr|assets)/' \
    "$site_dir" \
    --include='*.html'; then
    echo "DAID artifact contains an unprefixed /en/, /fr/, or /assets/ reference." >&2
    exit 1
fi

echo "Validated DAID artifact at $site_dir."
