# Exel (фича) - Laravel  + Docker + Inertion

Простое приложение для управления задачами.

## Быстрый старт

1. **Клонируйте репозиторий**
   ```bash
        
        перейди в папку проекта если не в ней
        cd to_do_list_test


2. **Настройте окружение**

   ```bash
        cp .env.example .env
Отредактируйте файл .env и установите следующие настройки:

        APP_URL=http://localhost:8022/
        DB_CONNECTION=mysql
        DB_HOST=db_mob_api
        DB_PORT=3306
        DB_DATABASE=MobApi
        DB_USERNAME=root
        DB_PASSWORD=root


3. **Запустите Docker**

   ```bash
        docker-compose up -d --build

4. **Установите зависимости и настройте приложение**

   ```bash
        docker exec -it app_mob_api bash
   входим в контейнер
        composer install
   устанавливаем зависимости самого проекта
        php artisan key:generate
   генерируем ключ проекта
        php artisan migrate
   создаем бд и миграции
        exit
   выходим из контейнера
        sudo chmod 777 -R storage/.
   даем все права на папку storage и все что в ней для коректной работы
