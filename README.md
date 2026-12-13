# Хвостик — грумінг-салон

Каталог послуг грумінг-салону з кошиком і онлайн-записом.
Фронтенд — Vue 3 + Vite, бекенд — PHP API, дані — SQLite.

![Головна сторінка](docs/screenshot-desktop.png)

## Запуск

Потрібні PHP 8.1+ з розширеннями `pdo_sqlite` і `mbstring` (увімкнути в `php.ini`) та Node.js 22.18+.

**1. Бекенд** (з кореня проєкту):

```sh
php -S localhost:8000 backend/public/index.php
```

База `backend/database/hvostyk.sqlite` створюється й заповнюється автоматично з
`schema.sql` і `seed.sql` під час першого запиту. Перестворити її: `php backend/init.php`.

**2. Фронтенд** (в іншому терміналі):

```sh
npm install
npm run dev
```

Сайт: http://localhost:5173. Адресу API можна змінити у `.env` (див. `.env.example`).

## API

| Метод | Адреса                               | Що робить                          |
| ----- | ------------------------------------ | ---------------------------------- |
| GET   | `/api/services`                      | каталог послуг (JSON)              |
| GET   | `/api/services?category=Стрижка`     | послуги однієї категорії           |
| GET   | `/api/categories`                    | категорії з кількістю послуг       |
| POST  | `/api/bookings`                      | створити запис (перевірка полів, сума рахується за цінами з бази) |
| GET   | `/api/bookings`                      | список збережених записів          |

## Структура

```
backend/
  database/schema.sql   таблиці categories, services, bookings, booking_items
  database/seed.sql     12 послуг у 5 категоріях
  public/index.php      маршрутизація API, CORS
  src/                  підключення до БД, каталог, записи
src/
  api.js                запити до бекенду
  App.vue               завантаження каталогу, фільтри, пошук, сортування
  composables/useCart.js  кошик і промокоди, збереження в localStorage
  components/           ServiceCard, CartItem, CartPanel, BookingForm та інші
```

Промокоди для перевірки: `HVOSTYK10` (−10%), `PERSHYI15` (−15%).
