FROM php:8.2-apache

# Install mysqli extension
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copy application files
COPY . /var/www/html/

# Ensure web root is writable for RCE practice
RUN chown -R www-data:www-data /var/www/html/ && chmod -R 777 /var/www/html/

EXPOSE 80
