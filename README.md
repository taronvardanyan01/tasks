## Task Tracking API (Laravel)

Simple REST API

### Setup
1) Install deps
```
composer install
```
2) Env & key
```
cp .env.example .env
php artisan key:generate
```
3) Configure DB in `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_pass

QUEUE_CONNECTION=database
```
4) Migrate & seed
```
php artisan migrate
php artisan db:seed
```

5) Serve API
```
php artisan serve 
```





