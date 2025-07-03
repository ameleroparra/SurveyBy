FROM debian:bookworm
LABEL author="Antonio Melero Parra"
LABEL description="Webservers"

RUN apt-get update && apt-get install -y apache2 php libapache2-mod-php php-redis php-gd unzip curl git

RUN rm -rf /var/www/html/*

COPY ../pages /var/www/html/
COPY ../assets /var/www/html/assets/

WORKDIR /var/www/html

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install endroid/qr-code
RUN composer require endroid/qr-code

# Make Apache listen on port 5000
RUN sed -i 's/80/5000/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 5000

CMD ["apache2ctl", "-D", "FOREGROUND"]