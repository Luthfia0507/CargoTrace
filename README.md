# CargoTrace — Global Shipment Visibility & Tracking Platform

**CargoTrace** adalah platform pemantauan visibilitas pengiriman barang berskala nasional maupun internasional berbasis web dan REST API. Sistem ini dirancang untuk mengelola siklus hidup pengiriman (*shipment lifecycle*), tahapan rute transit multi-moda (*shipment journey*), pemetaan interaktif, pemantauan ketepatan waktu (*ETA & delay monitoring*), manajemen kendala lapangan (*exception management*), pelaporan operasional siap cetak, hingga pencatatan jejak audit (*audit logs*).

- **Aplikasi Live:** [https://cargotrace-production-2965a44b.up.railway.app](https://cargotrace-production-2965a44b.up.railway.app)
- **Pengembang:** Luthfia Putri (250180084) — Program Studi Sistem Informasi, Universitas Malikussaleh
- **Dosen Pengampu:** Muhammad Ikhwani, S.Pd.I., M.Sc

---

## Fitur Utama Sistem

### 1. Pembagian Hak Akses Berbasis Peran (RBAC)
* **Administrator:** Mengakses penuh seluruh modul operasional (Dashboard, Shipments, ETA & Delay, Customers, Exceptions, Reports) serta modul manajemen master data (Carriers, Locations, Users, dan Audit Logs).
* **Operator:** Mengelola pembuatan dan pembaruan transaksi Shipments, menambahkan tahapan perjalanan transit (Shipment Journey), memantau ETA & Delay, serta menangani Exceptions (tanpa akses ke Users dan Audit Logs).
* **Customer:** Memantau daftar pengiriman yang melibatkan akun perusahaannya (baik sebagai Pengirim maupun Penerima) secara *read-only* beserta notifikasi pembaruan status pengiriman.

### 2. Siklus Hidup Pengiriman & Riwayat Kronologis
* Mengendalikan transisi status pengiriman secara berurutan di sisi server: `CREATED` → `BOOKED` → `PICKED_UP` → `IN_TRANSIT` → `DELIVERED`.
* Pengiriman dengan status terminal `DELIVERED` otomatis terkunci (`Protected`) dari penghapusan maupun perubahan status lanjutan.
* Setiap perubahan status maupun kejadian baru direkam ke dalam riwayat pelacakan (`shipment_events`) tanpa menimpa catatan sebelumnya.

### 3. Peta Rute Interaktif & Tahapan Transit (Shipment Journey)
* Visualisasi lokasi asal (*Origin*), titik transit, dan tujuan (*Destination*) menggunakan **Leaflet.js** dan **OpenStreetMap**.
* Mendukung segmen rute multi-moda: rute darat (terintegrasi **OSRM**), koridor laut, dan rute udara beserta jadwal keberangkatan serta kedatangan tiap tahapan.

### 4. Pemantauan ETA & Delay serta Exception Management
* Menghitung selisih durasi keterlambatan secara otomatis dengan membandingkan jadwal kedatangan yang dijanjikan dengan waktu tiba aktual/estimasi, disertai indikator keparahan (`ON TIME`, `LOW`, `MEDIUM`, `HIGH`).
* Mencatat dan melacak penyelesaian kendala pengiriman seperti penahanan bea cukai (`CUSTOMS_HOLD`) maupun gangguan cuaca (`WEATHER_DELAY`) melalui siklus status `OPEN` → `INVESTIGATING` → `RESOLVED`.

### 5. Pelaporan Operasional, Notifikasi & Audit Logs
* **Reports:** Rekapitulasi data pengiriman berdasarkan rentang tanggal dan status yang dilengkapi format cetak laporan/PDF.
* **Notifications:** Pemberitahuan dalam aplikasi bagi Customer dan Operator saat terjadi pembaruan status pengiriman atau kendala.
* **Audit Logs:** Rekam jejak aktivitas perubahan data sistem lengkap dengan identitas aktor, jenis aksi, entitas terdampak, alamat IP, dan waktu kejadian.

---

## Arsitektur Sistem & Perancangan Basis Data

### Diagram Arsitektur Sistem
![System Architecture](<docs/System Architecture Report.png>)

### Entity Relationship Diagram (ERD)
![Entity Relationship Diagram](docs/ERD.jfif)

---

## Tangkapan Layar Aplikasi

### 1. Dashboard Operasional (Admin & Customer)
![Dashboard Admin](<docs/screenshots/Dashboard Admin.png>)
![Dashboard Customer](<docs/screenshots/Dashboard Customer.png>)

### 2. Manajemen Pengiriman (Shipments)
![Shipments Admin](<docs/screenshots/Shipments Admin.png>)
![Detail Shipment Admin](<docs/screenshots/Detail Shipment Admin.png>)

### 3. Peta Rute & Tahapan Transit (Shipment Journey)
![Shipment Journey](<docs/screenshots/Detail Shipment Journey Admin.png>)

### 4. Pemantauan Keterlambatan (ETA & Delay Monitoring)
![ETA & Delay Monitoring](<docs/screenshots/ETA & Delay Admin.png>)

### 5. Manajemen Kendala (Exception Management) & Laporan
![Exceptions](<docs/screenshots/Exceptions Admin.png>)
![Reports](<docs/screenshots/Reports Admin.png>)

### 6. Audit Logs (Administrator)
![Audit Logs](<docs/screenshots/Audit Logs.png>)

---

## Akun Demo Pengujian

| Peran (Role) | Email / Username | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@cargotrace.com` | `admin777` |
| **Operator** | `operator@cargotrace.com` | `operator777` |
| **Customer** | `customer002` | `customer234` |

---

## Layanan REST API

CargoTrace menyediakan 11 skenario *endpoint* REST API berformat JSON yang dilindungi autentikasi **Bearer Token** (Laravel Sanctum):

| Metode | Endpoint | Autentikasi | Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Publik | Autentikasi pengguna untuk memperoleh Bearer Token |
| `GET` | `/api/user` | Bearer Token | Mengambil profil pengguna yang sedang terautentikasi |
| `POST` | `/api/logout` | Bearer Token | Mengakhiri sesi API dan mencabut token aktif |
| `GET` | `/api/shipments` | Bearer Token | Menampilkan daftar seluruh data pengiriman |
| `POST` | `/api/shipments` | Bearer Token | Membuat data pengiriman baru dengan validasi server |
| `PUT` | `/api/shipments/{id}` | Bearer Token | Memperbarui data pengiriman berdasarkan ID |
| `GET` | `/api/shipments/{id}/tracking` | Bearer Token | Mengambil riwayat kronologis pelacakan pengiriman |
| `GET` | `/api/shipments/{id}/exceptions` | Bearer Token | Mengambil daftar kendala yang tercatat pada pengiriman |
| `GET` | `/api/carriers` | Bearer Token | Mengambil daftar data master perusahaan ekspedisi |
| `GET` | `/api/locations` | Bearer Token | Mengambil daftar data master lokasi pelabuhan/bandara |

---

## Teknologi yang Digunakan

* **Backend & API:** PHP 8.3, Laravel 12 Framework, Laravel Sanctum
* **Basis Data:** MySQL 8 (12 tabel utama aplikasi & 23 relasi *foreign key*)
* **Antarmuka & Visualisasi:** Blade Templates, Tailwind CSS v4, Vite v6, Chart.js, Axios
* **Pemetaan & Rute:** Leaflet.js, OpenStreetMap, Open Source Routing Machine (OSRM)
* **Pengujian & Deployment:** Postman, GitHub, Railway Cloud Platform