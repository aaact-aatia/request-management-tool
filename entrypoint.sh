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

exec docker-php-entrypoint apache2-foreground
