FROM debian:bookworm
LABEL author="Antonio Melero Parra"
LABEL description="Webserver number 1"

RUN apt-get update && apt-get install -y apache2 php libapache2-mod-php php-redis php-gd

RUN rm -rf /var/www/html/*

COPY ../pages/ /var/www/html/
COPY ../assets/ /var/www/html/assets/
copy ../vendor/ /var/www/html/vendor/

EXPOSE 80

CMD ["apache2ctl", "-D", "FOREGROUND"]