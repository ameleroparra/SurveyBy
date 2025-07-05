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
auth <password>
```

kubectl get pods -n test
kubectl port-forward pods/web-7886896bff-pjt25 5000:5000 -n test
kubectl exec -it <web-pod-name> -n test

##  Start minikube
```
minikube delete
minikube start --driver=docker
minikube addons enable ingress
minikube addons enable registry
minikube addons enable default-storageclass
minikube addons enable storage-provisioner

minikube start --addons=ingress,registry,default-storageclass,storage-provisioner
```
then we run the shell scripts: build and rollout
##  Ingress windows
check teacher video, but the idea is to adjust etc/host/ and then it should be accesible from the browser while running minikube tunnel


***
