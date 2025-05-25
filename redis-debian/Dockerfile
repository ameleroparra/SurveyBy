FROM debian:bookworm

RUN apt-get update && \
    apt-get install -y redis-server && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

#Redis default port
EXPOSE 6379

#Redis server
CMD ["redis-server", "--bind", "0.0.0.0"]
