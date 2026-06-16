# 💰 Financial Transactions API

Навчальний проєкт — реалізація однакового REST API для управління обліком фінансових транзакцій на двох PHP-фреймворках: **Symfony** та **Laravel**.

---

## 📋 Зміст

- [Про проєкт](#про-проєкт)
- [Структура проєкту](#структура-проєкту)
- [API Ендпоінти](#api-ендпоінти)
- [Запуск — Symfony](#запуск--symfony)
- [Запуск — Laravel](#запуск--laravel)
- [Документація Postman](#документація-postman)
- [Автор](#автор)

---

## Про проєкт

Реалізовано два ідентичні за функціональністю REST API:

|                    | Symfony                                        | Laravel                                         |
| ------------------ | ---------------------------------------------- | ----------------------------------------------- |
| **Фреймворк**      | Symfony 7+                                     | Laravel 11+                                     |
| **Контролер**      | `TestController`                               | `TestController`                                |
| **Маршрути**       | PHP-атрибути `#[Route('/api', name: 'api_')]`  | `routes/web.php` без префіксу `/api`            |
| **JSON-парсинг**   | `json_decode($request->getContent())`          | `$request->json()->all()`                       |
| **База даних**     | In-memory масив `self::TRANSACTIONS`           | In-memory масив `self::TRANSACTIONS`            |
| **Префікс API**    | `/api/transactions`                            | `/transactions`                                 |

Обидва API підтримують повний **CRUD** для сутності `Transaction`:

| Поле         | Тип     | Обов'язкове | Опис                        |
| ------------ | ------- | ----------- | --------------------------- |
| `id`         | integer | авто        | Унікальний ідентифікатор    |
| `title`      | string  | ✅           | Назва транзакції            |
| `amount`     | numeric | ✅           | Сума транзакції             |
| `category`   | string  | ✅           | Категорія транзакції        |

> ⚠️ **Важливо:** Дані зберігаються у локальній константі `self::TRANSACTIONS` (in-memory масив) і **не зберігаються між запитами**. Всі зміни діють виключно в межах одного HTTP-запиту.

---

## Структура проєкту

```
financial-transactions-api/
├── symfony/
│   └── src/
│       └── Controller/
│           └── TestController.php
├── laravel/
│   ├── app/
│   │   └── Http/
│   │       └── Controllers/
│   │           └── TestController.php
│   └── routes/
│       └── web.php
├── symfony_transactions.postman_collection.json
└── laravel_transactions.postman_collection.json
```

---

## API Ендпоінти

### Symfony — префікс `/api`

| Метод           | Маршрут                    | Дія                         | Статус-коди   |
| --------------- | -------------------------- | --------------------------- | ------------- |
| `GET`           | `/api/transactions`        | Список усіх транзакцій      | 200           |
| `POST`          | `/api/transactions`        | Створити транзакцію         | 201, 400, 500 |
| `GET`           | `/api/transactions/{id}`   | Отримати транзакцію за ID   | 200, 404      |
| `PUT / PATCH`   | `/api/transactions/{id}`   | Оновити транзакцію          | 200, 400, 404 |
| `DELETE`        | `/api/transactions/{id}`   | Видалити транзакцію         | 200, 404      |

### Laravel — без префіксу `/api`

| Метод           | Маршрут               | Дія                         | Статус-коди   |
| --------------- | --------------------- | --------------------------- | ------------- |
| `GET`           | `/transactions`       | Список усіх транзакцій      | 200           |
| `POST`          | `/transactions`       | Створити транзакцію         | 201, 400, 500 |
| `GET`           | `/transactions/{id}`  | Отримати транзакцію за ID   | 200, 404      |
| `PUT / PATCH`   | `/transactions/{id}`  | Оновити транзакцію          | 200, 400, 404 |
| `DELETE`        | `/transactions/{id}`  | Видалити транзакцію         | 200, 404      |

---

### Приклади запитів та відповідей

#### `GET /api/transactions` — список усіх транзакцій

```json
{
    "status": "success",
    "data": [
        { "id": 1, "title": "Salary", "amount": 50000, "category": "Income" },
        { "id": 2, "title": "Groceries", "amount": 1200, "category": "Food" },
        { "id": 3, "title": "Internet", "amount": 300, "category": "Utilities" }
    ]
}
```

#### `POST /api/transactions` — створити транзакцію

**Тіло запиту:**
```json
{
    "title": "Gym Membership",
    "amount": 800,
    "category": "Health"
}
```

**Відповідь `201 Created`:**
```json
{
    "status": "success",
    "data": {
        "id": 4,
        "title": "Gym Membership",
        "amount": 800,
        "category": "Health"
    }
}
```

**Відповідь `400 Bad Request`** (якщо відсутнє обов'язкове поле):
```json
{
    "status": "error",
    "message": "Fields 'title', 'amount' and 'category' are required."
}
```

#### `GET /api/transactions/{id}` — отримати транзакцію за ID

**Відповідь `200 OK`:**
```json
{
    "status": "success",
    "data": {
        "id": 2,
        "title": "Groceries",
        "amount": 1200,
        "category": "Food"
    }
}
```

**Відповідь `404 Not Found`:**
```json
{
    "status": "error",
    "message": "Transaction not found."
}
```

#### `PUT /api/transactions/{id}` — оновити транзакцію

**Тіло запиту:**
```json
{
    "title": "Groceries Updated",
    "amount": 1500,
    "category": "Food"
}
```

**Відповідь `200 OK`:**
```json
{
    "status": "success",
    "data": {
        "id": 2,
        "title": "Groceries Updated",
        "amount": 1500,
        "category": "Food"
    }
}
```

#### `DELETE /api/transactions/{id}` — видалити транзакцію

**Відповідь `200 OK`:**
```json
{
    "status": "success",
    "message": "Transaction deleted successfully."
}
```

---

## Запуск — Symfony

### Вимоги

- PHP 8.2+
- Composer
- Symfony CLI _(рекомендовано)_

### Кроки

```bash
# 1. Перейти до папки проєкту
cd symfony/

# 2. Встановити залежності
composer install

# 3. Запустити сервер
symfony serve
# або без Symfony CLI:
php -S localhost:8000 -t public/
```

### Перевірка

```bash
curl http://localhost:8000/api/transactions
```

> ⚠️ Symfony за замовчуванням запускається на `https://127.0.0.1:8000` при використанні `symfony serve`. Якщо потрібен HTTP — використовуй `symfony serve --no-tls`.

---

## Запуск — Laravel

### Вимоги

- PHP 8.2+
- Composer

### Кроки

```bash
# 1. Перейти до папки проєкту
cd laravel/

# 2. Встановити залежності
composer install

# 3. Скопіювати конфіг середовища
cp .env.example .env

# 4. Змінити SESSION_DRIVER у файлі .env
# Знайти рядок:
#   SESSION_DRIVER=database
# Замінити на:
#   SESSION_DRIVER=file
# Це необхідно, оскільки роути лежать у web.php і Laravel намагається
# зберігати сесії у БД — без цього виникне помилка відсутності SQLite.

# 5. Очистити кеш конфігурації
php artisan config:clear

# 6. Згенерувати ключ додатку
php artisan key:generate

# 7. Запустити сервер
php artisan serve
```

### Перевірка

```bash
curl http://localhost:8000/transactions
```

> ⚠️ **Важливо щодо CSRF (помилка 419):** Оскільки роути прописані у `web.php`, Laravel за замовчуванням перевіряє CSRF-токен. Щоб уникнути помилки `419 Page Expired` під час тестування через Postman, **обов'язково** додавай до кожного запиту два заголовки:
>
> | Заголовок              | Значення              |
> | ---------------------- | --------------------- |
> | `Accept`               | `application/json`    |
> | `X-Requested-With`     | `XMLHttpRequest`      |

---

## Документація Postman

До обох API додано повні колекції Postman у форматі **Collection v2.1.0**.

### Імпорт

1. Відкрити **Postman**
2. `File → Import`
3. Вибрати потрібний файл колекції з кореня проєкту

### Файли колекцій

| Фреймворк | Файл                                              |
| --------- | ------------------------------------------------- |
| Symfony   | `symfony_transactions.postman_collection.json`    |
| Laravel   | `laravel_transactions.postman_collection.json`    |

### Змінні середовища

Обидві колекції використовують змінну `{{baseUrl}}`.

| Змінна     | Значення за замовчуванням |
| ---------- | ------------------------- |
| `baseUrl`  | `http://localhost:8000`   |

Щоб змінити — відкрити колекцію → `Variables` → відредагувати `baseUrl`.

### Що включено в документацію

Кожен ендпоінт містить:

- Повний опис маршруту та його призначення
- Таблицю параметрів (path / body) з типами та обов'язковістю
- Приклади **всіх можливих відповідей** — успішних та помилкових
- Реальні JSON-тіла у вкладці **Examples**
- Опис усіх можливих HTTP статус-кодів

### Обов'язкові заголовки для Laravel-колекції

У колекції для Laravel до кожного запиту вже додано заголовки для обходу CSRF-перевірки:

```
Accept: application/json
X-Requested-With: XMLHttpRequest
```

---

## Автор

|              |                                    |
| ------------ | ---------------------------------- |
| **Виконав**  | Дмитрищак Дмитро                   |
| **Група**    | ЗІПЗ-24-1                          |
| **Email**    | zipz241_ddi@student.ztu.edu.ua     |