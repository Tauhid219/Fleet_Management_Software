# Fleet Management Software

A web application for companies that run a fleet of vehicles. Administrators use it to manage vehicles, drivers, customers, bookings, maintenance, spare parts and running costs from one dashboard.

## Features

| Module | What it covers |
|---|---|
| Vehicles | Vehicle types, registration and chassis details, expiry dates, photos and documents |
| Drivers | Profiles, licences, documents and driver payments |
| Customers | Customer records and contact details |
| Bookings | Trips with vehicle, driver, route, distance and amount, plus a report by date range |
| Maintenance | Service jobs per vehicle and vendor, including the parts used |
| Parts inventory | Purchases, stock-outs, current stock and stock history |
| Vendors | Workshops and suppliers, and payments to them with the amount still due |
| Fuel | Fill-ups with quantity, odometer reading and cost |
| Income and expenses | Income and expense entries per vehicle |
| Administration | Admin accounts and secure login |

## Technology

| Directory | Contents | Built with |
|---|---|---|
| `frontend/` | Single-page web application | React 18, React Router 6, Axios, AdminLTE |
| `backend-laravel/` | REST API used by the web application | PHP 8.3, Laravel 13, Sanctum, MySQL / MariaDB |
| `backend/` | Previous API, no longer used by the web application | PHP, CodeIgniter 3, JWT |
| `database/` | Database schema and demo data for `backend/` | MySQL / MariaDB |

## Getting started

### Requirements

- PHP 8.3 or later and [Composer](https://getcomposer.org)
- MySQL or MariaDB, for example from [XAMPP](https://www.apachefriends.org)
- Node.js 18 or later

### 1. Get the code

```bash
git clone https://github.com/Tauhid219/Fleet_Management_Software.git
cd Fleet_Management_Software
```

### 2. Start the API

Create an empty database named `fleet_laravel`, then run:

```bash
cd backend-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The API is now available at `http://localhost:8000/api`. The database connection is set in `.env`.

### 3. Start the web application

In a second terminal:

```bash
cd frontend
npm install
cp .env.example .env.local
```

`.env.local` holds the address of the API. Change it if the API runs somewhere else:

```
REACT_APP_API_URL=http://localhost:8000/api
```

Then start the application:

```bash
npm start
```

It opens at `http://localhost:3000`. Sign in with the demo account `nasim@email.com` and password `12345`.

> The demo accounts are for local use only. Remove them or change their passwords before you put the application on a server.

## API and tests

The [API README](backend-laravel/README.md) describes the endpoints, the business rules and the file uploads.

```bash
cd backend-laravel && php artisan test
cd ../frontend && npm test
```

## Security

- Every API endpoint except login requires an administrator token.
- Passwords are hashed with bcrypt and never returned by the API.
- Keys and machine-specific settings are kept in files that are not committed.
