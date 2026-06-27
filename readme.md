# 🏫 SmartSchool Portal - Modernized Ecosystem

Welcome to the modernized **SmartSchool Portal**, a premium, high-performance, and responsive school management system built on the **CodeIgniter** framework. This repository serves as a unified digital ecosystem designed for students, teachers, administrators, and staff.

The portal has been modernized with a state-of-the-art design system incorporating **Tailwind CSS**, **Outfit Font**, **glassmorphism** visual panels, dynamic **Lucide Icons**, and responsive grid layouts for seamless mobile and desktop experiences.

---

## 🚀 Setup & Local Installation

To deploy this project locally, follow these simple steps:

### 1. Prerequisites
- **Web Server:** XAMPP, Laragon, or aaPanel (running PHP 5.6 to 7.4).
- **Database:** MySQL / MariaDB.

### 2. Database Import
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database named `smartschool`.
3. Import the database dump file `smartschool.sql` located in the root directory.

### 3. Application Configuration
Ensure your database connectivity settings in `application/config/database.php` match your local environment:

```php
$db['default']['hostname'] = "localhost";
$db['default']['username'] = "root";
$db['default']['password'] = "";
$db['default']['database'] = "smartschool";
$db['default']['dbdriver'] = "mysqli";
```

### 4. Accessing the Portal
Place the project directory inside your web server's root (e.g., `C:/xampp/htdocs/smartschool`).
Open your browser and navigate to:
```bash
http://localhost/smartschool/
```

---

## 🔑 Portal Access Credentials

The portal features multiple tailored dashboards for different roles. Use the mapping below to access each module's interface:

### 1. Administrative & Staff Portals (Central Login System)
All administrative roles can log in through either the **Central Login Panel** or their **Specific Panel Routes**. They authenticate against the `tbl_users` database table.

> [!NOTE]
> For all default administrative accounts, the password is identical to the username.

| Role | Portal Link | Username | Default Password | Dashboard Interface |
| :--- | :--- | :--- | :--- | :--- |
| **System Administrator** | [`/login`](http://localhost/smartschool/login) | `admin` | `admin` | `/admin/dashboard` |
| **School Treasurer (Bendahara)** | [`/loginbendahara`](http://localhost/smartschool/loginbendahara) | `bendahara` | `bendahara` | `/bendahara/dashboard` |
| **Counseling (BK)** | [`/loginbk`](http://localhost/smartschool/loginbk) | `bk` | `bk` | `/bk/dashboard` |
| **Infrastructure (Sarpras)** | [`/loginsarpras`](http://localhost/smartschool/loginsarpras) | `sarpras` | `sarpras` | `/sarpras/dashboard` |
| **Receptionist (Resepsionis)** | [`/loginresepsionis`](http://localhost/smartschool/loginresepsionis) | `resepsionis` | `resepsionis` | `/resepsionis/dashboard` |
| **Librarian (Perpustakaan)** | [`/loginperpustakaan`](http://localhost/smartschool/loginperpustakaan) | `perpustakaan` | `perpustakaan` | `/perpustakaan/dashboard` |

---

### 2. Student, Teacher, & Academic Portals
These portals authenticate against specialized database tables (like `pendaftar`, `guru`, `walikelas`, or `pemilihosis`) using plaintext or tailored access control.

| Role | Portal Link | Username | Default Password | Table Ref |
| :--- | :--- | :--- | :--- | :--- |
| **Student (Siswa)** | [`/loginsiswa`](http://localhost/smartschool/loginsiswa) | *Student NIS* (e.g., `14648`) | *Student NIS* (e.g., `14648`) | `pendaftar` |
| **Teacher (Guru) - eKinerja** | [`/loginekinerja`](http://localhost/smartschool/loginekinerja) | *Teacher NIP* (e.g., `196710091991011003`) | *Teacher NIP* (e.g., `196710091991011003`) | `guru` |
| **Teacher (Guru) - Academic** | [`/loginguru`](http://localhost/smartschool/loginguru) | *Teacher NIP* (e.g., `196608261995122005`) | *Teacher NIP* (e.g., `196608261995122005`) | `guru` |
| **Homeroom (Wali Kelas)** | [`/loginwalikelas`](http://localhost/smartschool/loginwalikelas) | *Configured by Admin* | *Configured by Admin* | `walikelas` |
| **E-Voting OSIS Voter** | [`/loginpemilih`](http://localhost/smartschool/loginpemilih) | *Configured by Admin* | *Configured by Admin* | `pemilihosis` |

---

## 🎨 Modernized Visual Features

The portal has been modernized to provide a premium user experience:
1. **Dynamic Homepage (`beranda.php`):** Clean Tailwind CSS columns, responsive mobile header controls, Outfit typography, and dynamic Lucide icons loaded on runtime.
2. **PPDB Online Dashboard (`ppdb/dashboard.php`):** High-end glassmorphism menus, interactive card buttons with vibrant hover effects, announcement modals, and responsive step-by-step progress timelines.
3. **Interactive 404 Space Canvas (`errors/404.php`):** Interactive canvas rendering a stellar background, custom animated SVGs, and responsive CTA button pathways.

---
*Created and maintained under the SmartSchool Modernization Initiative.*
