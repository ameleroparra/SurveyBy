FROM debian:bookworm
LABEL author="Antonio Melero Parra"
LABEL description="Using redis as a Database"

RUN apt-get update && \
    apt-get install -y redis-server && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

COPY redis.conf /etc/redis/redis.conf

#Redis default port
EXPOSE 6379

#Redis server on container start
CMD ["redis-server",  "/etc/redis/redis.conf", "--bind", "0.0.0.0", "--protected-mode", "no"]
