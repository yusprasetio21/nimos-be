# BMKG - Sistem Metadata

## Prerequisites

make sure you have the following packages installed:

- [`docker`](https://www.docker.com/)
- [`docker-compose`](https://docs.docker.com/compose/install/)
- [`redis`](https://www.redis.io)
- [`php`](https://www.php.net/) version 8.1 including php-redis extension and all other required extension for common [`laravel`](https://laravel.com/docs/9.x/deployment#server-requirements) application
- [`composer`](https://getcomposer.org/)
- edit or create a `~/.bash_aliases` file if haven't had one yet, then add the following:

    ```bash
    alias sail='bash vendor/bin/sail'
    ```

    then run

    ```bash
    source ~/.bashrc
    ```

## First Installation

- Run composer install

```bash
composer install
```

- stop redis service

```bash
sudo systemctl stop redis-server.service
```

- Build docker image and initial setup

```bash
cp .env.example .env
sail build --no-cache
sail up -d
sail artisan key:generate
sail npm install
sail artisan passport:install
sail migrate:fresh --seed
```

## After each pull

```bash
git pull
sail artisan optimize:clear
sail artisan optimize
sail artisan octane:reload
sail artisan migrate:fresh --seed
sail artisan passport:client --password 
```

then copy the generated client id and secret to .environment.ts file in frontend application

## About Laravel Sail

Fire up the services:

```bash
sail up -d
```

Stop all services:

```bash
sail down
```

Everytime you/other installed composer package:

```bash
sail composer install
```

OR

```bash
sail composer update
```

Everytime you/other have made new migration:

```bash
sail artisan migrate
```

Everytime you/other have made new seed:

```bash
sail artisan db:seed
```

consult laravel [`sail`](https://laravel.com/docs/9.*/sail) documentation for more information or the general [`laravel`](https://laravel.com/) documentation
