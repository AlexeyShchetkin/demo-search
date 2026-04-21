# Demo Search (Laravel) - ТЗ и реализация

Проект демонстрирует **поиск по товарам** с фильтрами, сортировкой и обязательной пагинацией через HTTP API.

Код приложения находится в **`src/`**.

## ТЗ (функциональные требования)

### Сущность `Product`

У товара должны быть поля:

- **id**
- **name** (string, индекс для поиска по `LIKE` или `FULLTEXT`)
- **price** (decimal)
- **category_id** (foreign key на таблицу `categories`)
- **in_stock** (boolean)
- **rating** (float, 0–5)
- **created_at**
- **updated_at**

### HTTP endpoint

Нужно реализовать HTTP-endpoint, который возвращает список товаров с возможностью **фильтрации**, **сортировки** и **пагинации**.

- **Method**: `GET`
- **Path**: `/api/v1/products`
- **Throttling**: включён (rate limit middleware)

### Фильтры (query-параметры)

- **q** - поиск по подстроке в `name` (реализовано через `LIKE "%q%"`)
- **price_from**, **price_to**
- **category_id**
- **in_stock** (`true/false`; строковые булевые приводятся к boolean)
- **rating_from**

### Сортировка

Параметр **sort** с допустимыми значениями:

- `price_asc`
- `price_desc`
- `rating_desc`
- `newest`

### Пагинация

Обязательна пагинация:

- **per_page** (1..100, по умолчанию 15)
- **page** (>= 1)

## API (контракт)

### Примеры запросов

```bash
# 1) Базовый список (пагинация по умолчанию)
curl -s "http://10.10.102.4/api/v1/products"

# 2) Поиск по имени
curl -s "http://10.10.102.4/api/v1/products?q=iphone"

# 3) Фильтры + сортировка
curl -s "http://10.10.102.4/api/v1/products?category_id=1&price_from=100&price_to=2000&in_stock=true&rating_from=4.5&sort=price_asc"

# 4) Пагинация
curl -s "http://10.10.102.4/api/v1/products?per_page=2&page=2"
```

### Формат ответа

Endpoint возвращает `ProductResource::collection($paginator)` - стандартный Laravel paginator JSON:

- **data**: массив товаров
- **links**
- **meta**

## OpenAPI

Описание API лежит в **`src/openapi.yml`**.

## Запуск (Docker + Make)

Модульная Docker-инфраструктура для локальной разработки. Compose-файлы лежат в **`modules/`**, список задаётся в **`.docker.local`** переменной **`COMPOSE_FILES`**.

### Требования

- Docker >= 20.10
- Docker Compose v2
- Make

Команды **`make`** выполняйте из **корня репозитория**.

### Быстрый старт

```bash
make init
make build
make start
```

## Разработка и проверки качества

### Консоль приложения

```bash
make shell
php artisan migrate
php artisan db:seed
```

### Тесты (feature)

Тесты покрывают позитивные/негативные сценарии по всем полям фильтров и учитывают `null`/граничные значения.

```bash
# внутри контейнера app
docker exec demo_search-app-1 php artisan test
```

### Pint (форматирование)

```bash
cd src
composer pint
composer pint:test
```

### Larastan / PHPStan

```bash
cd src
composer stan
```

## Команды Make (инфраструктура)

| Команда | Описание |
| :--- | :--- |
| `make init` | Создать `.docker.local` |
| `make check-config` | Проверить `.docker.local`, `PROJECT_ALIAS`, `NETWORK_SUBNET`, `COMPOSE_FILES` |
| `make build` | Сборка образов |
| `make start` | Запуск |
| `make stop` | Остановка |
| `make down` | То же, что `stop` |
| `make ps` | Список контейнеров |
| `make config` | Итоговый compose (проверка YAML) |
| `make pull` | Обновить образы из registry |
| `make restart` | Перезапуск |
| `make shell` | Bash в `app` |
| `make logs` | Логи `app` |
| `make help` | Справка |
