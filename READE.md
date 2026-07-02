для запуска
docker compose up -d --build

docker exec -it task_php bash
chmod 777 -R storage
php artisan migrate:fresh --seed

генерируется пользователь и тестовые ссылки 
логин admin@admin.com
пароль qwe123asd