FROM php:8.3-apache

WORKDIR /var/www/html

COPY . /var/www/html/

RUN a2enmod rewrite headers \
    && mkdir -p /var/www/html/database \
    && chown -R www-data:www-data /var/www/html/database \
    && chmod -R 775 /var/www/html/database \
    && printf '<DirectoryMatch "^/var/www/html/(config|database|includes)">\n    Require all denied\n</DirectoryMatch>\n<FilesMatch "\\.(sqlite|sql|log|md|txt)$">\n    Require all denied\n</FilesMatch>\n' > /etc/apache2/conf-available/protect-internals.conf \
    && a2enconf protect-internals \
    && printf 'output_buffering = On\ndisplay_errors = Off\nlog_errors = On\n' > /usr/local/etc/php/conf.d/production.ini

ENV PORT=8080
EXPOSE 8080

CMD ["sh", "-c", "mkdir -p /var/www/html/database && chown -R www-data:www-data /var/www/html/database && sed -i \"s/Listen 80$/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
