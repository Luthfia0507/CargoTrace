# CargoTrace — Global Shipment Visibility & Tracking Platform

**CargoTrace** is a web-based platform and REST API service for national and international cargo shipment visibility. The system is engineered to manage end-to-end shipment lifecycles, multi-modal transit journey legs, interactive route mapping, arrival punctuality and delay monitoring (ETA & Delay), field exception management, printable operational reporting, and system-wide audit logs.

- **Live Application:** [https://cargotrace-production-2965a44b.up.railway.app](https://cargotrace-production-2965a44b.up.railway.app)

---

## Core Features

### 1. Role-Based Access Control (RBAC)
* **Administrator:** Full access to all operational modules (Dashboard, Shipments, ETA & Delay, Customers, Exceptions, Reports) as well as master data management (Carriers, Locations, Users, and Audit Logs).
* **Operator:** Manages shipment creation and updates, adds multi-modal transit legs (Shipment Journey), monitors ETA & Delay, and resolves Exceptions (restricted from Users and Audit Logs).
* **Customer:** Monitors shipments associated with their company account (either as Sender or Recipient) in read-only mode along with real-time in-app status notifications.

### 2. Shipment Lifecycle & Chronological Tracking History
* Enforces sequential server-side status transitions: `CREATED` → `BOOKED` → `PICKED_UP` → `IN_TRANSIT` → `DELIVERED`.
* Shipments reaching the terminal `DELIVERED` state are automatically locked (`Protected`) against deletion or further status alterations.
* Every status update and operational event is recorded historically in `shipment_events` without overwriting prior logs.

### 3. Interactive Route Map & Multi-Modal Transit Legs (Shipment Journey)
* Visualizes Origin, Transit Stops, and Destination points using **Leaflet.js** and **OpenStreetMap**.
* Supports multi-modal route segments—including overland routes (powered by **OSRM**), maritime corridors, and air freight routes—complete with scheduled and actual departure/arrival timestamps per leg.

### 4. ETA & Delay Monitoring & Exception Management
* Automatically calculates delay durations by comparing promised expected arrival timestamps against estimated, actual, or current monitoring times, classifying severity into `ON TIME`, `LOW`, `MEDIUM`, and `HIGH`.
* Tracks and resolves operational disruptions such as `CUSTOMS_HOLD` and `WEATHER_DELAY` through a structured resolution lifecycle (`OPEN` → `INVESTIGATING` → `RESOLVED`).

### 5. Operational Reporting, Notifications & Audit Logs
* **Reports:** Filterable shipment summaries by date range and status with print-ready/PDF export formatting.
* **Notifications:** In-app alerts for Customers and Operators triggered upon shipment status updates or exception changes.
* **Audit Logs:** Comprehensive activity trail capturing actor identity, action type, affected entity, IP address, and timestamp.

---

## System Architecture & Database Design

### System Architecture Diagram
![System Architecture](<docs/System Architecture Report.png>)

### Entity Relationship Diagram (ERD)
![Entity Relationship Diagram](docs/ERD.jfif)

---

## Application Screenshots

### 1. Operational Dashboard (Admin & Customer)
![Dashboard Admin](<docs/screenshots/Dashboard Admin.png>)
![Dashboard Customer](<docs/screenshots/Dashboard Customer.png>)

### 2. Shipment Management
![Shipments Admin](<docs/screenshots/Shipments Admin.png>)
![Detail Shipment Admin](<docs/screenshots/Detail Shipment Admin.png>)

### 3. Interactive Route & Transit Legs (Shipment Journey)
![Shipment Journey](<docs/screenshots/Detail Shipment Journey Admin.png>)

### 4. ETA & Delay Monitoring
![ETA & Delay Monitoring](<docs/screenshots/ETA & Delay Admin.png>)

### 5. Exception Management & Operational Reports
![Exceptions](<docs/screenshots/Exceptions Admin.png>)
![Reports](<docs/screenshots/Reports Admin.png>)

### 6. Audit Logs (Administrator)
![Audit Logs](<docs/screenshots/Audit Logs.png>)

---

## Demo Credentials

| Role | Email / Username | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@cargotrace.com` | `admin777` |
| **Operator** | `operator@cargotrace.com` | `operator777` |
| **Customer** | `customer002` | `customer234` |

---

## REST API Endpoints

CargoTrace exposes 11 JSON REST API endpoints secured with **Bearer Token** authentication (Laravel Sanctum):

| Method | Endpoint | Authentication | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Public | Authenticates user credentials and issues a Bearer Token |
| `GET` | `/api/user` | Bearer Token | Retrieves the currently authenticated user profile |
| `POST` | `/api/logout` | Bearer Token | Terminates the API session and revokes the active token |
| `GET` | `/api/shipments` | Bearer Token | Lists all registered cargo shipments |
| `POST` | `/api/shipments` | Bearer Token | Creates a new shipment record with server-side validation |
| `PUT` | `/api/shipments/{id}` | Bearer Token | Updates shipment details by ID |
| `GET` | `/api/shipments/{id}/tracking` | Bearer Token | Retrieves chronological tracking event history for a shipment |
| `GET` | `/api/shipments/{id}/exceptions` | Bearer Token | Lists recorded exceptions for a specific shipment |
| `GET` | `/api/carriers` | Bearer Token | Retrieves paginated master carrier records |
| `GET` | `/api/locations` | Bearer Token | Retrieves paginated master port, airport, and warehouse locations |

---

## Tech Stack

* **Backend & API:** PHP 8.3, Laravel 12 Framework, Laravel Sanctum
* **Database:** MySQL 8 (12 core tables & 23 foreign key constraints)
* **Frontend & Visualization:** Blade Templates, Tailwind CSS v4, Vite v6, Chart.js, Axios
* **Mapping & Routing:** Leaflet.js, OpenStreetMap, Open Source Routing Machine (OSRM)
* **Testing & Cloud Hosting:** Postman, GitHub, Railway Cloud Platform