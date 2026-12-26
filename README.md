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
| Vendors | Workshops and suppliers |
| Fuel | Fill-ups with quantity, odometer reading and cost |
| Income and expenses | Income and expense entries per vehicle |
| Administration | Admin accounts and secure login |

## Technology

| Directory | Contents | Built with |
|---|---|---|
| `frontend/` | Single-page web application | React 18, React Router 6, Axios, AdminLTE |
| `backend/` | API used by the web application | PHP, CodeIgniter 3, JWT |
| `backend-laravel/` | REST API with stricter business rules and an automated test suite | PHP 8.3, Laravel 13, Sanctum |
| `database/` | Database schema and demo data for `backend/` | MySQL / MariaDB |

## Getting started

### Requirements

- PHP 8.3 or later and [Composer](https://getcomposer.org)
- MySQL or MariaDB
- Apache with `mod_rewrite`, for example [XAMPP](https://www.apachefriends.org)
- Node.js 18 or later

### 1. Get the code

Clone the repository into the web root of Apache, such as `C:\xampp\htdocs`:

```bash
git clone https://github.com/Tauhid219/Fleet_Management_Software.git
cd Fleet_Management_Software
```

### 2. Set up the backend

1. Create a database named `fleet_manage` and import `database/fleet_manage.sql`.
2. Install the packages and create the local configuration:

   ```bash
   cd backend
   composer install
   cp application/config/local.example.php application/config/local.php
   ```

3. In `local.php`, set `base_url` to `http://localhost/Fleet_Management_Software/backend/` and `jwt_key` to a random key. This command creates one:

   ```bash
   php -r "echo bin2hex(random_bytes(32));"
   ```

The database connection is configured in `application/config/database.php`.

### 3. Set up the frontend

```bash
cd ../frontend
npm install
cp .env.example .env.local
```

In `.env.local`, set the address of the backend:

```
REACT_APP_API_URL=http://localhost/Fleet_Management_Software/backend
```

Then start the application:

```bash
npm start
```

It opens at `http://localhost:3000`. Sign in with the demo account `nasim@email.com` and password `12345`.

> The demo accounts are for local use only. Remove them or change their passwords before you put the application on a server.

## Laravel API

`backend-laravel/` can be run on its own. Its [README](backend-laravel/README.md) covers the setup, the endpoints and the tests.

## Security

- Every API endpoint except login requires an administrator token.
- Passwords are hashed with bcrypt and never returned by the API.
- Keys and machine-specific settings are kept in files that are not committed.
