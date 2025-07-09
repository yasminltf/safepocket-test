####### LOCAL DEVELOPMENT TESTING #######

#build images
docker compose -f docker-compose.dev.yml up --build -d 

# App key generation
# Manually create the key on local and move it to production
php artisan key:generate --show

# Restart 
docker compose -f docker-compose.dev.yml restart

# Run migrations
docker compose exec app php artisan migrate --seed

# Start watch and run the app
docker -f docker-compose.dev.yml watch

####### Production #######

## If needed to clean the docker, Nuke it ##
# Stop all running containers
sudo docker stop $(sudo docker ps -aq)

# Remove all containers
sudo docker rm $(sudo docker ps -aq)

# Remove all unused networks
sudo docker network prune

# get project files
git clone <repository-url>

## Build and run the containers ##
docker compose -f docker-compose.prod.yml up --build -d 

# if no cache build needed
docker compose -f docker-compose.prod.yml build --no-cache
docker compose -f docker-compose.prod.yml up -d

# if containers recreation needed
docker compose -f docker-compose.prod.yml up -d --force-recreate

# certbot initial certificates command
docker compose -f docker-compose.prod.yml run --rm certbot certonly --webroot --webroot-path /var/www/certbot/ --dry-run -d safepocket.eu

# Restart a container
docker compose -f docker-compose.prod.yml restart <service-name> # example : app, nginx, mysql

# See logs of a container
docker compose -f docker-compose.prod.yml logs <service-name> # example : app, nginx, mysql

# Get shell access of a container
docker compose -f docker-compose.prod.yml exec <service-name> sh # example : app, nginx, mysql


####### Update #######

# Pull the latest changes
git pull origin main

# Rebuild the containers
docker compose -f docker-compose.prod.yml up -d --build
