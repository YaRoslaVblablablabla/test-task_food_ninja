php artisan make:model Statistic -m
php artisan migrate
php artisan migrate:fresh
php artisan migrate:fresh
php artisan make:controller LinkController
php artisan make:request CheckLinkRequest
php artisan make:filament-widget NumberOfClicksWidget --resource=LinkResource
php artisan make:filament-page DetailLink --resource=LinkResource
php artisan make:filament-relation-manager LinkResource statistics link_id
clear
php artisan make:filament-relation-manager LinkResource statistics link_id
php artisan make:filament-widget LinksStats
clear
php artisan make:filament-widget LinksStats
php artisan make:seeder LinkSeeder
php artisan make:seeder UserSeeder
clear
php artisan migrate:fresh --seed
exit
