# cloud computing 2025 - Antonio Melero Parra
QR code based survey creation. Using PHP and Redis.

## Run with Docker

Follow these steps to run the program using Docker:

1. **Build the Docker images**  
   Open a terminal in the project directory and run:
   ```
   docker compose build --no-cache
   ```

2. **Start the containers**  
   ```
   docker compose up -d
   ```

3. **Access the application**  
   Open your browser and go to the address:
    ```
    http://localhost

4. **Stop the containers**  
5. To stop the containers, run:
   ```
   docker compose down
   ```

---

## Run with Kubernetes (Minikube)

Follow these steps to run the program using Kubernetes and Minikube:

 1. **Delete any existing Minikube**  
   ```
   minikube delete
   ```

2. **Start Minikube with Docker driver and required addons**  
   ```
   minikube start --driver=docker
   minikube addons enable ingress
   minikube addons enable registry
   minikube addons enable default-storageclass
   minikube addons enable storage-provisioner
   ```

   Or, all at once:
   ```
   minikube start --addons=ingress,registry,default-storageclass,storage-provisioner
   ```

3. **Build and deploy the application**  
   Run the provided shell scripts (make sure they are executable):
   ```
   ./build.sh
   ./rollout.sh
   ```

4. **Configure Ingress on Windows**  
   - Open the hosts file:
     ```
     Start-Process notepad 'C:\Windows\System32\drivers\etc\hosts'
     ```
   - Add the Minikube IP and your chosen hostname (test.sample will work fine).

5. **Start Minikube tunnel**  
   ```
   minikube tunnel
   ```

6. **Access the application**  
   Open your browser and go to the hostname you configured in the hosts file.

---

## Notes

- Make sure Docker and Minikube are installed on your system.
- Adjust ports and hostnames as needed for your environment.

## check redis
```
auth <password>
KEYS *
get here-survey-id
lrange here-survey-id 0 -1
```

## some minikube commands
```
kubectl get pods -n test
kubectl port-forward pods/web-7886896bff-pjt25 5000:5000 -n test
kubectl exec -it <web-pod-name> -n test
```

***
