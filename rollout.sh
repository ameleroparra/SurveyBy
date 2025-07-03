#!/usr/bin/env bash
kubectl apply -f namespace.yaml
kubectl apply -f config.yaml
kubectl apply -f redis.yaml
kubectl apply -f web.yaml
kubectl apply -f ingress.yaml