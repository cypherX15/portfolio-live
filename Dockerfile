FROM php:8.2-apache

# Install PDO MySQL extension
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache mod_rewrite for .htaccess support
RUN a2enmod rewrite

# Copy all application files to the Apache web directory
COPY . /var/www/html/

# Set working directory and configure permissions
WORKDIR /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# Expose port 80
EXPOSE 80
