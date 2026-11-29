FROM php:8.4.28-apache

# Extensions used by the application. The legacy mysql_*/mcrypt APIs are
# provided by init_conf/php84_compat.php (see auto_prepend_file below).
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libjpeg62-turbo-dev libpng-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" mysqli pdo_mysql gd \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache rewrite module (needed by public_html/.htaccess)
RUN a2enmod rewrite

# PHP settings. short_open_tag is still required by the legacy templates.
RUN printf '%s\n' \
    'short_open_tag=On' \
    'display_errors=Off' \
    'log_errors=On' \
    'date.timezone=UTC' \
    'expose_php=Off' \
    'auto_prepend_file=/var/www/html/init_conf/php84_compat.php' \
    > /usr/local/etc/php/conf.d/zz-abdoun.ini

# Copy project into container
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Document root points to public_html
ENV APACHE_DOCUMENT_ROOT /var/www/html/public_html
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

EXPOSE 80
CMD ["apache2-foreground"]
