FROM php:8.2.18-fpm-alpine

WORKDIR  /var/www


RUN apk add --no-cache \
    libzip-dev \
    oniguruma-dev \
    zlib-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    bash \
    git \
    curl \
    zip \
    unzip \
    libxml2-dev \
    icu-dev \
    autoconf \
    gcc \
    g++ \
    make


RUN docker-php-ext-install pdo_mysql zip exif pcntl bcmath
RUN docker-php-ext-configure gd  --with-freetype=/usr/include/ --with-jpeg=/usr/include/ 
RUN docker-php-ext-install gd

RUN apk add --update supervisor && rm  -rf /tmp/* /var/cache/apk/*

RUN apk add autoconf && pecl install -o -f redis \
&& rm -rf /tmp/pear \
&& docker-php-ext-enable redis && apk del autoconf

# Copy php configs
COPY ./docker/php.ini /usr/local/etc/php/conf.d/local.ini

# Install composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

COPY ./docker/entrypoint.sh /entrypoint.sh
COPY ./docker/supervisord.conf /etc/
COPY ./docker/conf.d/* /etc/supervisor/conf.d/

RUN chmod +x /entrypoint.sh

RUN addgroup -g 1000 -S www && \
    adduser -u 1000 -S www -G www

RUN chown www:www -R /usr/local/etc/php/conf.d
# Copy existing application directory permissions and content
COPY --chown=www:www . /var/www

# add root to www group
RUN chmod -R ug+w /var/www/storage

RUN touch /var/www/supervisord.log && chmod 666 /var/www/supervisord.log

# Deployment steps
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-scripts --no-dev --optimize-autoloader

# Change current user to www
USER www

# Expose port 9000 and start php-fpm server
EXPOSE 9000

CMD ["/entrypoint.sh"]
