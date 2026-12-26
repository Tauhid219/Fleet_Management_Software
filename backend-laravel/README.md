# Fleet Management API

REST API for the Fleet Management Software, built with Laravel 13, Sanctum and MySQL or MariaDB.

## Setup

Requires PHP 8.3 or later, Composer and a running MySQL or MariaDB server.

1. Create an empty database named `fleet_laravel`.
2. Run:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

The API is now available at `http://localhost:8000/api`. Sign in with the demo account `nasim@email.com` and password `12345`. Demo data is never seeded in production.

The database connection and the address of the web application (`FRONTEND_URL`, for CORS) are set in `.env`.

## Tests

```bash
php artisan test
```

The tests use an in-memory SQLite database and do not touch your data.

## Authentication

`POST /api/login` with `email` and `password` returns a `token`. Send it with every other request:

```
Authorization: Bearer <token>
```

All endpoints except login are restricted to administrators.

## Endpoints

| Method | Path | Description |
|---|---|---|
| POST | `/api/login` | Sign in; returns `token` and `user` |
| GET | `/api/me` | The signed-in user |
| POST | `/api/logout` | Revoke the current token |
| GET | `/api/availability` | Vehicles and drivers that are free between `start_date` and `end_date`. Pass `booking_id` when editing a booking |
| GET | `/api/reports/bookings` | Bookings that start between `from` and `to`, with totals. Defaults to the current month until today |
| GET | `/api/parts/{id}/stock-report` | Stock movements per day between `from` and `to`, with opening and closing stock |

The resources below all support `GET` (list) and `POST` (create) on the path itself, and `GET`, `PUT` and `DELETE` on `/{id}`.

| Path | Description | Filters |
|---|---|---|
| `/api/admins` | Administrator accounts | |
| `/api/bookings` | Bookings | `status`, `vehicle_id`, `driver_id`, `customer_id` |
| `/api/customers` | Customers | |
| `/api/drivers` | Drivers, with `photo` and `documents` files | |
| `/api/driver-payments` | Payments to drivers | `driver_id` |
| `/api/fuels` | Fuel fill-ups | `vehicle_id`, `driver_id` |
| `/api/income-expenses` | Income and expense entries | `vehicle_id`, `type` |
| `/api/maintenances` | Maintenance jobs, with parts used and the amounts `paid` and `due` | `vehicle_id`, `vendor_id`, `status` |
| `/api/parts` | Parts, with current `stock` | |
| `/api/part-stock-ins` | Part purchases | `part_id` |
| `/api/part-stock-outs` | Parts taken out of stock | `part_id` |
| `/api/vehicle-types` | Vehicle types | |
| `/api/vehicles` | Vehicles, with `photo` and `documents` files | |
| `/api/vendor-payments` | Payments for maintenance jobs | `maintenance_id`, `vendor_id` |
| `/api/vendors` | Vendors | |

## Conventions

- **Pagination:** bookings, payments, fuel, income and expenses, stock movements and maintenance jobs are returned 50 at a time. Use `?page=2` for the next page; the total is in `meta.total`.
- **Dates:** dates use `2027-01-10`, booking times `2027-01-10T09:00`, in the time zone set by `APP_TIMEZONE` (`Asia/Dhaka` by default).
- **File uploads:** PHP does not read files from `PUT` requests. To update a record with files, send a `POST` form with `_method=PUT`. A file that is left out stays unchanged.
- **File links:** `photo_url` and `documents_url` are signed links that expire after 30 minutes. They are built from `APP_URL`, which therefore has to be correct.

| Status | Meaning |
|---|---|
| 401 | Not signed in |
| 403 | Not an administrator |
| 409 | The record is in use and cannot be deleted |
| 422 | Invalid input; `errors` holds the messages per field |

## Business rules

Requests that break one of these rules are answered with status 422, unless noted otherwise.

- A vehicle or driver cannot have two bookings at the same time, and a vehicle cannot be booked while it is in maintenance.
- Stock cannot drop below zero. Deleting a maintenance job returns its parts to stock.
- `parts` of a maintenance job is always the complete list, such as `[{"part_id": 1, "qty": 2}]`, or `[]` for none.
- The payments for a maintenance job cannot exceed its cost. The vendor is taken from the job. A job with payments cannot be deleted (409) or change its vendor.
- The odometer readings of a vehicle must follow the order of their dates.

## Adding endpoints

Add new routes to the administrator group in `routes/api.php`. A test fails for any route outside it.
