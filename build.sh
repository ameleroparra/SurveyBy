#!/usr/bin/env bash

WEB_IMG=test-web
DB_IMG=test-db

docker build -t $WEB_IMG:latest -f web1/Dockerfile .

mkdir -p tmp
docker save -o tmp/$WEB_IMG.tar $WEB_IMG:latest

rm -r ./tmp