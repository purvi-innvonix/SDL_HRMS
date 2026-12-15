# 1. Use the official PHP 7.4 image with Apache
FROM php:7.4-apache 

# 2. Set the working directory inside the container
WORKDIR /var/www/html

# 3. Install PHP extensions required for MySQL connectivity and calendar functions
RUN docker-php-ext-install mysqli pdo_mysql calendar

# 4. Enable Apache URL rewriting module
RUN a2enmod rewrite

# 5. Copy the CodeIgniter application into the container
COPY . /var/www/html/

# 6. Create writable directories and files if they don't exist
RUN mkdir -p /var/www/html/invx_code_application/logs \
    /var/www/html/files && \
    touch /var/www/html/logs.txt

# 7. Set ownership of writable directories
RUN chown -R www-data:www-data \
    /var/www/html/invx_code_application/cache \
    /var/www/html/invx_code_application/logs \
    /var/www/html/files \
    /var/www/html/logs.txt
RUN chown -R www-data:www-data /var/www/html/files && chmod -R 775 /var/www/html/files

# 7. Document the port used by Apache
EXPOSE 80

# 8. Start Apache in the foreground
CMD ["apache2-foreground"]