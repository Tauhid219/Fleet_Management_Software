# Fleet Management API

Fleet Management Software-এর নতুন backend। Laravel 13, Sanctum, MariaDB/MySQL। প্ল্যান ও রেকর্ড আছে [docs](../docs/README.md)-এ।

## সেটআপ

PHP 8.3+, Composer ও চালু MySQL লাগবে।

1. `fleet_laravel` নামে খালি ডেটাবেস বানান।
2. চালান:

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

API চলবে `http://localhost:8000/api`-তে। ডেমো লগইন: `nasim@email.com` / `12345`। Production-এ ডেমো ডেটা বসে না।

## টেস্ট

```
php artisan test
```

টেস্ট memory-তে SQLite ব্যবহার করে, আপনার ডেটাবেসে হাত দেয় না।

## API

| Method | ঠিকানা | কাজ |
|---|---|---|
| POST | `/api/login` | `email`, `password` দিলে `token` ও `user` ফেরত |
| GET | `/api/me` | লগইন করা ইউজার |
| POST | `/api/logout` | এই টোকেন বাতিল |

লগইন ছাড়া সব request-এ `Authorization: Bearer <token>` লাগে। নতুন route `routes/api.php`-এর অ্যাডমিন group-এ বসাতে হবে; বাইরে রাখলে টেস্ট ফেল করে।
