FROM debian:bookworm
LABEL author="Antonio Melero Parra"
LABEL description="haproxy to balance traffic load"

run apt-get update && apt-get install -y haproxy

COPY haproxy.cfg /usr/local/etc/haproxy/haproxy.cfg

#Run config file when container starts
CMD ["haproxy", "-f", "/usr/local/etc/haproxy/haproxy.cfg"]

ENTRYPOINT ["top", "-b"]