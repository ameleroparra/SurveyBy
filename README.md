# cloud computing 2025 - Antonio Melero Parra
QR code based survey creation. Using PHP and Redis.
## Run Docker desktop
```
docker compose build --no-cache
docker compose up -d
docker compose down
```


## check redis
```
docker exec -it cloud_computing_2025-redis-1 redis-cli
KEYS *
get here-survey-id
lrange here-survey-id 0 -1
```

i did not understand well last part video 2, i dont have passwords or secrets in my configmap.
i dont have env: in m y deployment.

kubectl get pods -n test
kubectl port-forward pods/web-7886896bff-pjt25  5000:5000 -n test

***
