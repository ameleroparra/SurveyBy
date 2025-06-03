FROM debian:bookworm
LABEL author="Antonio Melero Parra"
LABEL description="Webserver number 2"

RUN rm -f /var/www/html/index.html


RUN apt-get update && apt-get install -y apache2 php libapache2-mod-php php-redis

COPY ../pages/ /var/www/html/
COPY ../assets/ /var/www/html/assets/

EXPOSE 80

CMD ["apache2ctl", "-D", "FOREGROUND"]