init:
	docker-compose up -d --build
	docker-compose exec php composer install
	docker-compose exec php php artisan key:generate
	docker-compose exec php php artisan storage:link
	@make migrate-seed

migrate-seed:
	docker-compose exec php php artisan migrate:fresh --seed

restart:
	@make down
	@make up

up:
	docker-compose up -d

down:
	docker compose down --remove-orphans

cache:
    docker-compose exec php php artisan optimize:clear
    docker-compose exec php php artisan config:cache
    docker-compose exec php php artisan route:cache
    docker-compose exec php php artisan view:cache

stop:
	docker-compose stop