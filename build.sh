#!/usr/bin/env bash

WEB_IMG=test-web
DB_IMG=test-db

docker build -t $WEB_IMG:latest -f web/Dockerfile .
docker build -t $DB_IMG:latest -f redis-debian/Dockerfile redis-debian

mkdir -p tmp
docker save -o tmp/$WEB_IMG.tar $WEB_IMG:latest
docker save -o tmp/$DB_IMG.tar $DB_IMG:latest

minikube image load $WEB_IMG:latest
minikube image load $DB_IMG:latest

rm -r ./tmp