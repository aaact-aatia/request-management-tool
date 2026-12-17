#!/bin/bash
set -eu

cd "$(dirname "$0")"

# Start docker if not running
docker compose up -d web db

# Give containers a moment to start
sleep 3

echo "Validating PHP syntax..."
docker compose exec -T web sh -lc \
    "find /var/www/html -name '*.php' -print0 | xargs -0 -n1 php -l"

echo ""
echo "Validation complete. No syntax errors detected."
