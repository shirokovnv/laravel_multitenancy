# Скрипт для подготовки мультитенантной архитектуры (db per tenant) в Laravel

1. composer require spatie/laravel-multitenancy

2. php artisan vendor:publish --provider="Spatie\Multitenancy\MultitenancyServiceProvider" --tag="multitenancy-config"

3. php artisan vendor:publish --provider="Spatie\Multitenancy\MultitenancyServiceProvider" --tag="multitenancy-migrations"

4. Добавление полей `host`, `port` в таблицу `tenants`

5. php artisan migrate --path=database/migrations/landlord --database=landlord

6. php artisan db:seed --class=TenantSeeder --database=landlord

7. Настройка middleware group

8. Создание задачи SwitchConnParamsTask

9. Настройка конфигурации multitenancy

10. Миграция тенантов: php artisan tenants:artisan "migrate --database=tenant --path=database/migrations/tenant"

11. Засевание данных тенантов: php artisan tenants:artisan "db:seed --database=tenant --class=Database\Seeders\Tenant\ProfileSeeder"

12. Защита роутов
