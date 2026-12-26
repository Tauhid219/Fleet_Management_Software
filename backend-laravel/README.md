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
| | `/api/admins` | অ্যাডমিন ইউজার |
| | `/api/bookings` | বুকিং, `?status=`, `?vehicle_id=`, `?driver_id=`, `?customer_id=` দিয়ে ছাঁকা যায় |
| GET | `/api/availability` | `start_date` ও `end_date`-এর মধ্যে খালি গাড়ি ও ড্রাইভার; এডিটের সময় `booking_id`-ও দিন |
| GET | `/api/reports/bookings` | `from` থেকে `to` তারিখে শুরু হওয়া বুকিং ও মোট হিসাব; না দিলে এই মাসের আজ পর্যন্ত |
| | `/api/customers` | কাস্টমার |
| | `/api/drivers` | ড্রাইভার, `photo` ও `documents` ফাইলসহ |
| | `/api/driver-payments` | ড্রাইভারের পেমেন্ট, `?driver_id=` দিয়ে ছাঁকা যায় |
| | `/api/fuels` | জ্বালানি, `?vehicle_id=`, `?driver_id=` |
| | `/api/income-expenses` | হাতে লেখা আয় ও ব্যয়, `?vehicle_id=`, `?type=` |
| | `/api/maintenances` | মেইনটেন্যান্স, পার্টসের তালিকা, `paid` ও `due`-সহ; `?vehicle_id=`, `?vendor_id=`, `?status=` |
| | `/api/parts` | পার্টস, বর্তমান `stock`-সহ |
| GET | `/api/parts/{id}/stock-report` | `from` থেকে `to` পর্যন্ত দিনভিত্তিক স্টক, শুরু ও শেষের পরিমাণসহ |
| | `/api/part-stock-ins` | পার্টস কেনা, `?part_id=` |
| | `/api/part-stock-outs` | পার্টস বের করা, `?part_id=` |
| | `/api/vehicle-types` | গাড়ির ধরন |
| | `/api/vehicles` | গাড়ি, `photo` ও `documents` ফাইলসহ |
| | `/api/vendor-payments` | মেইনটেন্যান্সের পেমেন্ট, `?maintenance_id=`, `?vendor_id=` |
| | `/api/vendors` | ভেন্ডর |

Method লেখা নেই এমন সবগুলোতে একই নিয়ম: `GET` তালিকা, `POST` যোগ, আর `/{id}`-তে `GET`, `PUT`, `DELETE`।

- **পৃষ্ঠা:** পেমেন্ট, আয়-ব্যয়, জ্বালানি, বুকিং, স্টক ও মেইনটেন্যান্সের তালিকা ৫০টি করে আসে, পরেরটির জন্য `?page=2`। মোট সংখ্যা `meta.total`-এ।
- **সময়:** বুকিংয়ের সময় `2027-01-10T09:00` আকারে, বাংলাদেশ সময়ে।
- **বুকিংয়ের সংঘর্ষ:** গাড়ি বা ড্রাইভার ব্যস্ত থাকলে 422, `errors.vehicle_id` বা `errors.driver_id`-এ কারণ।
- **মেইনটেন্যান্সের পার্টস:** প্রতিবার পুরো তালিকা পাঠান: `"parts": [{"part_id": 1, "qty": 2}]`। পার্টস না থাকলে `[]`।
- **স্টক কম হলে:** 422, `errors.qty` বা `errors.parts`-এ কোন পার্টস কত কম।
- **ভেন্ডর পেমেন্ট:** `vendor_id` পাঠাতে হয় না, মেইনটেন্যান্স থেকে নেওয়া হয়। খরচের বেশি হলে 422, `errors.paid_amount`-এ কত বাকি।
- **মিটার রিডিং:** অন্য তারিখের রিডিংয়ের সঙ্গে না মিললে 422, `errors.odometer`-এ কোন তারিখের সঙ্গে।
- **ফাইলসহ বদল:** PHP `PUT`-এ ফাইল পড়ে না। `POST` পাঠান, ফর্মে `_method=PUT` দিন। ফাইল না দিলে পুরোনোটি থাকে।
- **ফাইল দেখা:** উত্তরের `photo_url` ও `documents_url` ৩০ মিনিট চলে, জমিয়ে রাখবেন না। লিংক `APP_URL` দিয়ে তৈরি হয়, তাই সেটি সঠিক হতে হবে।
- **ভুলের উত্তর:** 401 লগইন নেই, 403 অনুমতি নেই, 409 রেকর্ডটি ব্যবহৃত, 422 ইনপুট ভুল (`errors`-এ ঘর ধরে বার্তা)।

লগইন ছাড়া সব request-এ `Authorization: Bearer <token>` লাগে। নতুন route `routes/api.php`-এর অ্যাডমিন group-এ বসাতে হবে; বাইরে রাখলে টেস্ট ফেল করে।
