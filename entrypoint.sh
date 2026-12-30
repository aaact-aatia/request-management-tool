#!/bin/sh
set -eu

BASE_PATH="${APP_BASE_PATH:-/rmt-ogd}"
case "$BASE_PATH" in
    /*) ;;
    *)
        echo "APP_BASE_PATH must begin with /." >&2
        exit 1
        ;;
esac
case "$BASE_PATH" in
    *[!A-Za-z0-9/_-]*|*//*)
        echo "APP_BASE_PATH contains unsupported characters." >&2
        exit 1
        ;;
esac
while [ "$BASE_PATH" != "/" ] && [ "${BASE_PATH%/}" != "$BASE_PATH" ]; do
    BASE_PATH="${BASE_PATH%/}"
done
if [ "$BASE_PATH" = "/" ]; then
    echo "APP_BASE_PATH must identify an application subdirectory." >&2
    exit 1
fi

APP_BASE_PATH="$BASE_PATH"
export APP_BASE_PATH

mkdir -p /var/www/rmt-root
cat > /etc/apache2/sites-available/000-default.conf <<EOF
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot /var/www/rmt-root

    RedirectMatch 302 ^/$ ${BASE_PATH}/
    RedirectMatch 301 ^${BASE_PATH}$ ${BASE_PATH}/
    Alias "${BASE_PATH}/" "/var/www/html/"

    <Directory /var/www/html>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
        DirectoryIndex index.php index.html
    </Directory>

    <Directory /var/www/rmt-root>
        Require all granted
    </Directory>

    ErrorDocument 404 "${BASE_PATH}/error-page.php"
    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

UPLOAD_PATH="${FILE_STORAGE_LOCAL_PATH:-/var/uploads/rmt}"
mkdir -p "$UPLOAD_PATH"
chown www-data:www-data "$UPLOAD_PATH" 2>/dev/null || true
chmod u+rwX,g+rwX "$UPLOAD_PATH" 2>/dev/null || true

MAX_FILES="${FILE_UPLOAD_MAX_FILES:-5}"
MAX_SIZE_MB="${FILE_UPLOAD_MAX_SIZE_MB:-10}"
case "$MAX_FILES:$MAX_SIZE_MB" in
    *[!0-9:]*|:*)
        echo "FILE_UPLOAD_MAX_FILES and FILE_UPLOAD_MAX_SIZE_MB must be positive integers." >&2
        exit 1
        ;;
esac
while [ "${MAX_FILES#0}" != "$MAX_FILES" ]; do
    MAX_FILES=${MAX_FILES#0}
done
while [ "${MAX_SIZE_MB#0}" != "$MAX_SIZE_MB" ]; do
    MAX_SIZE_MB=${MAX_SIZE_MB#0}
done
MAX_FILES="${MAX_FILES:-0}"
MAX_SIZE_MB="${MAX_SIZE_MB:-0}"
if [ "$MAX_FILES" -lt 1 ] || [ "$MAX_SIZE_MB" -lt 1 ]; then
    echo "FILE_UPLOAD_MAX_FILES and FILE_UPLOAD_MAX_SIZE_MB must be positive integers." >&2
    exit 1
fi
POST_MAX_SIZE_MB=$((MAX_FILES * MAX_SIZE_MB + 10))
cat > /usr/local/etc/php/conf.d/zz-rmt-uploads.ini <<EOF
upload_max_filesize = ${MAX_SIZE_MB}M
post_max_size = ${POST_MAX_SIZE_MB}M
max_file_uploads = ${MAX_FILES}
EOF

exec docker-php-entrypoint apache2-foreground
