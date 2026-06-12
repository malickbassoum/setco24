ARG BASE_REGISTRY=docker.io/
ARG ADDIN_OUTLOOK_IMAGE=registry.maarch.org/maarch-dev/courrier-plugin-outlook:latest

FROM ${BASE_REGISTRY}php:8.2-apache-bullseye AS base

# Copy dependencies lists
COPY ./container/dependences.apt ./container/dependences.php /mnt/

## Dependencies
# Binaries dependencies + configuration
RUN apt-get update \
    && apt-get install --only-upgrade -y apache2 \
    && apt-get install --no-install-recommends -y debsecan \
    && apt-get install --no-install-recommends -y $(debsecan --suite buster --format packages --only-fixed) \
    && apt-get purge -y debsecan \
    && apt-get install --no-install-recommends -y $(cat /mnt/dependences.apt) \
    && sed -i 's/rights="none" pattern="PDF"/rights="read" pattern="PDF"/' /etc/ImageMagick-6/policy.xml \
    && rm -rf /var/lib/apt/lists/* \
    && rm -rf /mnt/dependences.apt \
    && curl -sSLf \
               -o /usr/local/bin/install-php-extensions \
               https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions

RUN chmod +x /usr/local/bin/install-php-extensions  \
    && install-php-extensions $(cat /mnt/dependences.php) \
    && rm -rf /usr/local/bin/install-php-extensions \
    && rm -rf /mnt/dependences.php \
    && echo "fr_FR.UTF-8 UTF-8" > /etc/locale.gen \
    && locale-gen \
    && echo "LC_ALL=fr_FR.UTF-8" > /etc/environment \
    && a2enmod rewrite headers \
    && sed -i 's/^ServerTokens.*/ServerTokens Prod/' /etc/apache2/conf-available/security.conf \
    && sed -i 's/^ServerSignature.*/ServerSignature Off/' /etc/apache2/conf-available/security.conf

# Install Postgresql-16
RUN apt-get update \
    && apt-get install -y wget gnupg lsb-release \
    && echo "deb https://apt.postgresql.org/pub/repos/apt bullseye-pgdg main" > /etc/apt/sources.list.d/pgdg.list \
    && wget --quiet -O - https://www.postgresql.org/media/keys/ACCC4CF8.asc | apt-key add - \
    && apt-get update \
    && apt-get install -y postgresql-client-16 \
    && rm -rf /var/lib/apt/lists/*

## Application files
# Create the MaarchCourrier dirs
RUN mkdir -p --mode=700 /var/www/html/MaarchCourrier /opt/maarch/docservers \
  && chown www-data:www-data /var/www/html/MaarchCourrier /opt/maarch/docservers

WORKDIR /var/www/html/MaarchCourrier

## Openssl config
COPY --chmod=644 container/openssl.cnf /etc/ssl/openssl.cnf

# Apache vhost
COPY container/default-vhost.conf /etc/apache2/sites-available/000-default.conf

# PHP Configuration
COPY container/php.ini /usr/local/etc/php/php.ini

RUN mkdir -p /home/scripts
COPY --chown=www-data:www-data container/initialize_app.sh /home/scripts/initialize_app.sh
COPY --chown=www-data:www-data container/initialize_app_dev.sh /home/scripts/initialize_app_dev.sh
COPY --chown=www-data:www-data container/initialize_db.sh /home/scripts/initialize_db.sh
RUN chmod +x /home/scripts/initialize_app.sh && chmod +x /home/scripts/initialize_app_dev.sh && chmod +x /home/scripts/initialize_db.sh


# Set default healthcheck
COPY --chown=root:root --chmod=500 container/healthcheck.sh /bin/healthcheck.sh

RUN printf '%s\n' \
  '# www-data crontab' \
  'MAILTO=""' \
  > /tmp/cron.www-data
RUN crontab -u www-data /tmp/cron.www-data && rm -f /tmp/cron.www-data

# run cron in the background
RUN sed -i 's/^exec /service cron start\n\nexec /' /usr/local/bin/apache2-foreground

#
# Base APP
#

FROM base AS base_app

# Copy the app files inside the container
# ordered from least likely to change, to most likely (to optimize build cache)
COPY --chown=www-data:www-data index.php LICENSE.txt CONTRIBUTING.md CLA.md .htaccess /var/www/html/MaarchCourrier/
COPY --chown=www-data:www-data modules /var/www/html/MaarchCourrier/modules
COPY --chown=www-data:www-data install /var/www/html/MaarchCourrier/install
COPY --chown=www-data:www-data rest /var/www/html/MaarchCourrier/rest
COPY --chown=www-data:www-data bin /var/www/html/MaarchCourrier/bin
COPY --chown=www-data:www-data config /var/www/html/MaarchCourrier/config
COPY --chown=www-data:www-data referential /var/www/html/MaarchCourrier/referential
COPY --chown=www-data:www-data sql /var/www/html/MaarchCourrier/sql
COPY --chown=www-data:www-data migration /var/www/html/MaarchCourrier/migration
COPY --chown=www-data:www-data package.json package-lock.json composer.json composer.lock /var/www/html/MaarchCourrier/
COPY --chown=www-data:www-data src/app /var/www/html/MaarchCourrier/src/app
COPY --chown=www-data:www-data src/core /var/www/html/MaarchCourrier/src/core
COPY --chown=www-data:www-data src/backend /var/www/html/MaarchCourrier/src/backend
COPY --chown=www-data:www-data src/lang /var/www/html/MaarchCourrier/src/lang

# Correct permissions
RUN mkdir /var/www/html/MaarchCourrier/custom && chown -R www-data:www-data /var/www/html/MaarchCourrier/custom

RUN find /var/www/html/MaarchCourrier -type d -exec chmod 770 {} + \
    & find /var/www/html/MaarchCourrier -type f -exec chmod 660 {} + \
    & chmod 770 /opt/maarch/docservers \
    & chmod 440 /usr/local/etc/php/php.ini \
    & wait


#
# PHP build vendor
#
FROM composer:lts AS composer

# Get composer depencies list + app PHP files
COPY composer.json composer.lock /app/

COPY src/app /app/src/app
COPY src/core /app/src/core
COPY src/backend /app/src/backend

RUN composer install --ignore-platform-reqs --no-scripts --no-dev

#
# Front build
#
FROM node:18.13-alpine AS front

ARG NOW

# to store the value as environment variable in the image
ENV BUILD_DATE=$NOW

WORKDIR /app

COPY package.json package-lock.json angular.json tsconfig.base.json /app/

COPY build-info.js /app/

COPY src/frontend /app/src/frontend/

RUN sed -i 's/"description": ""/"description": "(BUILD '"$BUILD_DATE"')"/' package.json

RUN npm -v && node -v \
    && npm ci --legacy-peer-deps \
    && npm run build-prod \
    && rm -rf node_modules

FROM $ADDIN_OUTLOOK_IMAGE AS addin

FROM base_app AS app

# Copy built vendor + dist folders
COPY --chown=www-data:www-data --from=composer /app/vendor ./vendor/
COPY --chown=www-data:www-data --from=front /app/dist ./dist/
COPY --chown=www-data:www-data --from=addin /app/dist-addin ./dist-addin/

# Set default entrypoint
COPY --chown=root:www-data container/entrypoint.sh /bin/entrypoint.sh
ENTRYPOINT ["/bin/entrypoint.sh"]

# Correct permissions
RUN find /var/www/html/MaarchCourrier -type d -exec chmod 700 {} + \
    & find /var/www/html/MaarchCourrier -type f -exec chmod 600 {} + \
    & chmod 700 /opt/maarch/docservers \
    & chmod 444 /usr/local/etc/php/php.ini \
    & chmod 500 /bin/entrypoint.sh \
    & wait

RUN chown -R www-data:www-data /var/run/apache2 /var/lock/apache2 /var/log/apache2

CMD ["/usr/local/bin/apache2-foreground"]

FROM app AS app_dev

# Create user maarch
RUN  groupadd --gid 1001 maarch \
  && useradd -m --uid 1001 --gid 1001 maarch --shell /bin/bash \
  && usermod --groups www-data maarch \
  && (echo 'maarch'; echo 'maarch') | passwd maarch

RUN  apt-get update \
  && curl -sL https://deb.nodesource.com/setup_18.x | bash - \
  && apt-get install -y nodejs nano jq \
  && apt update && apt upgrade -y \
  && export NPM_VERSION=$(jq '.engines.npm' package.json) \
  && export FORMATED_NPM_VERSION=$(echo $NPM_VERSION | tr -dc '[:alnum:].') \
  && npm install -g npm@"$FORMATED_NPM_VERSION"

RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
  && php composer-setup.php \
  && php -r "unlink('composer-setup.php');" \
  && mv composer.phar /usr/local/bin/composer

RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

RUN sed -i 's/display_errors = Off/display_errors = On/' "${PHP_INI_DIR}"/php.ini

COPY container/php-dev.ini "${PHP_INI_DIR}"/conf.d/
