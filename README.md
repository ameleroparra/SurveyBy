# cloud_computing_2025
QR code based survey creation. 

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

## Add your files

- [ ] [Create](https://docs.gitlab.com/ee/user/project/repository/web_editor.html#create-a-file) or [upload](https://docs.gitlab.com/ee/user/project/repository/web_editor.html#upload-a-file) files
- [ ] [Add files using the command line](https://docs.gitlab.com/topics/git/add_files/#add-files-to-a-git-repository) or push an existing Git repository with the following command:

```
cd existing_repo
git remote add origin https://gitlab.hof-university.de/antoniomelero/cloud_computing_2025.git
git branch -M main
git push -uf origin main
```


***
