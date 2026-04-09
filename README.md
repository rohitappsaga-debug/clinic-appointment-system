# Clinic Appointment System

A comprehensive Clinic Appointment and Management System built with Laravel, Livewire, and Tailwind CSS. The application supports a multi-tenant structure to handle system administration, individual clinics, and doctor operations efficiently.

## Core Features

The system provides tailored experiences based on user roles, including:

### Super Admin
- **Dashboard & Analytics:** Platform-wide oversight and monitoring.
- **Clinic Management:** Register, approve, and oversee multiple clinics.
- **User Management:** Manage roles and permissions for system users using Spatie Permissions.
- **Payments & Reports:** Track financial transactions, subscriptions, and platform analytical reports.

### Clinic Admin
- **Clinic Dashboard:** Insight into daily clinic operations.
- **Appointment & Queue Management:** Schedule appointments and oversee the live patient queue.
- **Staff & Doctor Management:** Manage receptionists, clinic staff, and doctor profiles.
- **Patient Records:** Maintain secure patient histories and information.
- **Billing & Prescriptions:** Handle invoicing, billing, and clinical prescriptions.

### Doctor
- **Doctor Dashboard:** Personalized view of daily schedules and pending tasks.
- **Schedule Management:** Manage availability and working hours.
- **Appointments & Patients:** View upcoming appointments, previous visit logs, and patient details.
- **Prescriptions:** Write and issue digital medical prescriptions.

## Tech Stack

- **Backend:** Laravel 12 / PHP 8.5
- **Frontend Stack:** Livewire 4, Tailwind CSS 4, Vite
- **Database & Services:** MySQL
- **Role Management:** Spatie Laravel Permission
- **Visualizations:** Chart.js

## Requirements

## Requirements & Fresh PC Setup

To run this project on a brand new Windows (or macOS/Linux) computer, you will need to install the following software stack:

1. **PHP & Database Toolkit:**
   We recommend installing **[Laravel Herd](https://herd.laravel.com/)** or **[Laragon](https://laragon.org/)**. 
   - Ensure the active runtime is **PHP 8.2 or higher**.
   - These toolkits provide the MySQL service required for the database.
2. **Composer:**
   - Install **[Composer](https://getcomposer.org/download/)**, the dependency manager for PHP.
3. **Node.js & NPM:**
   - Install **[Node.js](https://nodejs.org/)** (LTS version recommended). This is required to compile Tailwind CSS and Vite assets.
4. **Git:**
   - Install **[Git](https://git-scm.com/downloads)** to manage version control and clone the repository.

---

## Installation & Setup

1. **Clone the repository** and navigate to the directory using your terminal:
   ```bash
   git clone <repository_url>
   cd "Clinic Appointment System"
   ```

2. **Install PHP and Node dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup:**
   Copy the example environment variables file and generate your application encryption key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration:**
   - Start your MySQL server (via Herd, Laragon, or XAMPP).
   - Create a new empty database (e.g., `clinic_saas`).
   - Open the `.env` file and fill in the database credentials:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=clinic_saas
     DB_USERNAME=root
     DB_PASSWORD=
     ```

5. **Run Migrations & Seed Default Data:**
   Run the following command to create all the database tables and populate the system with default roles, demo clinics, and test users:
   ```bash
   php artisan migrate --seed
   ```

6. **Start the Development Server:**
   This project uses a unified start command via Laravel's composer scripts to run the local dev server, Vite (for frontend assets), and queue listeners simultaneously:
   ```bash
   composer run dev
   ```
   *Your application will now be accessible at `http://127.0.0.1:8000` (or `http://localhost:8000`).*

---

## Demo Credentials

After running `php artisan migrate --seed`, you can log into the application using the following pre-configured default accounts.

**Super Admin Access:**
- **Email:** `admin@clinicsaas.com`
- **Password:** `password`

**Clinic Admin (Owner) Access:**
- **Email:** `owner1@example.com` (up to `owner5@example.com`)
- **Password:** `password`

---

## License

This project is proprietary and confidential.
