#!/usr/bin/env bash

WEB_IMG=test-web
REDIS_IMG=test-redis

docker build -t $WEB_IMG:latest -f web/Dockerfile .
docker build -t $REDIS_IMG:latest -f redis-debian/Dockerfile redis-debian

mkdir -p tmp
docker save -o tmp/$WEB_IMG.tar $WEB_IMG:latest
docker save -o tmp/$REDIS_IMG.tar $REDIS_IMG:latest

minikube image load $WEB_IMG:latest
minikube image load $REDIS_IMG:latest

rm -r ./tmp