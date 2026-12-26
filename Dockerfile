FROM serversideup/php:8.4-frankenphp AS app
USER root
RUN install-php-extensions intl
USER www-data
WORKDIR /var/www/html
COPY --chown=www-data:www-data . .
RUN composer install --no-dev --optimize-autoloader --no-interaction

FROM node:24 AS assets
WORKDIR /app
COPY --from=app /var/www/html .
RUN npm install && npm run build

FROM app
COPY --from=assets --chown=www-data:www-data /app/public/build public/build