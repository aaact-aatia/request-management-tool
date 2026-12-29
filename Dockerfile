ARG PHP_IMAGE=mirror.gcr.io/library/php:8.5-apache
ARG COMPOSER_IMAGE=mirror.gcr.io/library/composer:2

FROM ${COMPOSER_IMAGE} AS vendor

WORKDIR /app
ARG COMPOSER_FILE=app/composer.json
ARG COMPOSER_INSTALL_FLAGS="--no-dev"
COPY ${COMPOSER_FILE} /app/composer.json
RUN composer install \
	${COMPOSER_INSTALL_FLAGS} \
	--no-interaction \
	--prefer-dist \
	--optimize-autoloader

FROM ${PHP_IMAGE}

RUN apt-get update && apt-get install -y --no-install-recommends unzip curl git ca-certificates \
	&& docker-php-ext-install mysqli pdo pdo_mysql \
	&& a2enmod rewrite \
	&& printf 'ServerName localhost\n' > /etc/apache2/conf-available/servername.conf \
	&& a2enconf servername \
	&& rm -rf /var/lib/apt/lists/*

COPY certs/goc-gdc-root-a.cer /usr/local/share/ca-certificates/goc-gdc-root-a.crt
RUN update-ca-certificates

WORKDIR /var/www/html

COPY app/ /var/www/html/
COPY docs/ /var/www/docs/
COPY --from=vendor /app/vendor /var/www/html/vendor
COPY entrypoint.sh /entrypoint.sh

RUN chmod +x /entrypoint.sh \
	&& chown -R www-data:www-data /var/www/html

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
