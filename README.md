# CargoTrace – Shipment Tracking and Logistics Management System

CargoTrace is a web-based shipment tracking and logistics management application built with Laravel. It is designed to help logistics operators manage shipment information, monitor shipment progress, record tracking events, and handle delivery exceptions. Customers can verify shipment access and follow the progress of their shipments.

> **Project status:** This README describes the database structure defined by the Laravel migrations supplied for this documentation. Feature availability should be checked against the current deployed application before the final project submission.

## Table of Contents
- [Project Overview](#project-overview)
- [Objectives](#objectives)
- [Key Modules](#key-modules)
- [User Roles](#user-roles)
- [Technology Stack](#technology-stack)
- [Database Design](#database-design)
- [Installation](#installation)
- [Environment Configuration](#environment-configuration)
- [Running the Application](#running-the-application)
- [Demo Data and Accounts](#demo-data-and-accounts)
- [Testing](#testing)
- [Deployment](#deployment)
- [Security Notes](#security-notes)
- [Project Structure](#project-structure)
- [Limitations and Future Improvements](#limitations-and-future-improvements)

## Project Overview

Shipment visibility is important in logistics operations because senders, recipients, and operators need reliable information about shipment status and delivery progress. CargoTrace provides a centralized application for recording shipment details, organizing transport routes, maintaining shipment event history, and managing operational exceptions.

The application uses a relational database to connect customers, carriers, locations, shipments, shipment legs, tracking events, and exceptions.

## Objectives

- Centralize shipment and logistics data.
- Provide shipment tracking information through unique tracking numbers.
- Record shipment progress as historical events.
- Organize multi-stage shipment journeys.
- Record and manage shipment exceptions.
- Provide role-based access to application functions.
- Present operational information through a dashboard.

## Key Modules

The database schema and application structure support the following modules:

| Module | Description |
|---|---|
| Dashboard | Operational overview of shipment activity. |
| Shipments | Shipment records, tracking numbers, sender, recipient, carrier, origin, destination, and delivery estimates. |
| Shipment Items | Item-level cargo details, including quantity, weight, and volume. |
| Shipment Journey | Ordered transport legs between locations. |
| Tracking Events | Historical shipment status updates with event time, location, and user who recorded the update. |
| Shipment Exceptions | Records operational problems, severity, status, detection time, and resolution information. |
| Customers | Sender and recipient contact information. |
| Carriers | Logistics carrier information. |
| Locations | Location information and geographic coordinates. |
| Users and Roles | User accounts and role assignment. |
| Notifications | In-app notification records associated with users and optionally shipments. |
| Audit Logs | Records actions and entity changes, including old and new values where available. |

## User Roles

CargoTrace uses a `roles` table linked to `users` through `users.role_id`.

The application is designed around these operational roles:

- **Admin** – manages application data and administrative functions.
- **Operator** – handles shipment operations, tracking updates, and exceptions.
- **Customer** – accesses shipment information after customer shipment verification.

Actual permissions are enforced by the application's authentication, middleware, and controller logic. Review the deployed application for the latest permission rules.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.3+ | Server-side programming language |
| Laravel 12 | Backend web application framework |
| MySQL 8+ | Relational database |
| Blade | Server-rendered user interface |
| HTML, CSS, JavaScript | Frontend structure and interactions |
| Leaflet.js | Interactive map display, where enabled |
| OpenStreetMap | Map tile data, where enabled |
| Composer | PHP dependency management |
| Node.js and npm | Frontend asset tooling |
| Git and GitHub | Version control and source-code hosting |
| Railway | Application deployment |

## Database Design

The ERD below is generated from the migration files supplied with this project. It represents the foreign-key relationships declared in those migrations.

![CargoTrace Entity Relationship Diagram](docs/erd.png)

### Main Entities

| Table | Purpose |
|---|---|
| `roles` | Stores role names and descriptions. |
| `users` | Stores application user accounts and an optional role reference. |
| `customers` | Stores sender/recipient contact details and an optional linked user account. |
| `carriers` | Stores logistics carrier details. |
| `locations` | Stores location names, types, addresses, scope, and coordinates. |
| `shipments` | Stores the main shipment record and references its sender, recipient, carrier, origin, and destination. |
| `shipment_items` | Stores cargo items belonging to a shipment. |
| `shipment_legs` | Stores ordered transport stages for a shipment. |
| `shipment_events` | Stores the historical tracking events of a shipment. |
| `shipment_exceptions` | Stores shipment problems and their resolution details. |
| `notifications` | Stores user notifications and an optional shipment reference. |
| `audit_logs` | Stores action history and polymorphic-style entity identifiers. |
| `api_tokens` | Stores hashed API tokens belonging to users. |
| `personal_access_tokens` | Stores personal access tokens using Laravel's morph relationship. |

### Important Relationships

- One role can be assigned to many users; each user can reference one role.
- A customer can be linked to one user account. The `customers.user_id` field is nullable and unique.
- A customer can be the sender of many shipments and can also be the recipient of many shipments.
- A carrier can be assigned to many shipments and shipment legs.
- A location can be referenced by many shipments as an origin or destination.
- A shipment can contain many items, legs, tracking events, and exceptions.
- A shipment leg belongs to one shipment and references an origin and destination location.
- A tracking event belongs to one shipment and can optionally reference a shipment leg, location, and user.
- A shipment exception belongs to one shipment and can optionally reference a tracking event and the user who resolved it.
- A user can have many notifications and API tokens.
- A notification can optionally reference a shipment.

**Schema note:** `audit_logs.entity_type` and `audit_logs.entity_id` form a generic entity reference; the migration does not declare a foreign key to every possible entity table. `personal_access_tokens` uses Laravel's polymorphic `tokenable` columns. Framework tables such as `cache`, `jobs`, `sessions`, and password reset tables are omitted from the ERD because they are infrastructure tables rather than core logistics entities.

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/Luthfia0507/CargoTrace.git
cd CargoTrace
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Create the environment file

```bash
cp .env.example .env
```

On Windows Command Prompt, use:

```bat
copy .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Create a MySQL database, then update the database settings in your `.env` file.

### 7. Run migrations and seeders

```bash
php artisan migrate --seed
```

If the project uses a different seeder setup in the current branch, follow the seeder instructions included in the repository. Do not use `migrate:fresh` on a database containing data you need to keep.

### 8. Build frontend assets

```bash
npm run build
```

## Environment Configuration

Set the following values in `.env` according to your local environment:

```dotenv
APP_NAME=CargoTrace
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cargotrace
DB_USERNAME=root
DB_PASSWORD=
```

Additional service credentials, if used, must be stored in environment variables and must never be committed to Git.

## Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

Open the application at:

```text
http://127.0.0.1:8000
```

For local development with Laragon, the project can also be placed inside Laragon's `www` directory and served through its configured local environment.

## Demo Data and Accounts

The project can use seeders to create initial roles and demonstration accounts. Use the credentials configured in the project's seeders or deployment environment.

> Do not publish real passwords, API keys, or private account credentials in this README. Add temporary demo credentials only when preparing a public demonstration, and change them when necessary.

## Testing

Run the automated test suite with:

```bash
php artisan test
```

Tests should cover authentication, role-based authorization, shipment validation, tracking event creation, shipment status rules, and exception handling. Add or update tests whenever business rules change.

## Deployment

CargoTrace is configured for cloud deployment. The deployed application URL used for the project is:

[CargoTrace – Production Application](https://cargotrace-production-2965a44b.up.railway.app)

Deployment configuration may differ from local development. Configure production environment variables in the hosting provider, run migrations carefully, and keep `APP_DEBUG=false` in production.

## Security Notes

- Keep `.env` out of version control.
- Never commit database passwords, API keys, or private tokens.
- Use Laravel's password hashing and request validation.
- Protect restricted pages and actions with server-side authentication and authorization.
- Use HTTPS in production.
- Avoid exposing stack traces or sensitive application details to end users.

## Project Structure

```text
CargoTrace/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Services/
├── database/
│   ├── migrations/
│   └── seeders/
├── docs/
│   └── erd.png
├── resources/
│   └── views/
├── routes/
├── public/
├── .env.example
└── README.md
```

## Limitations and Future Improvements

Potential improvements for a logistics tracking system include:

- Expanding automated tests for all role and shipment workflows.
- Completing and documenting the REST API contract and Postman collection.
- Adding or extending external geocoding/weather integrations with proper timeout and error handling.
- Improving notification delivery and audit-log coverage.
- Adding more operational reports and data export options.
- Maintaining updated technical documentation as the database and application evolve.

---

## Academic Project

CargoTrace is developed as an individual Web Programming 2 final project. The project demonstrates Laravel application development, relational database design, shipment workflow management, tracking history, role-based access, and deployment.
