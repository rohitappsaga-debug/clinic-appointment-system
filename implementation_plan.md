# Super Admin Panel Implementation Plan

This plan outlines the steps to complete the Super Admin Panel, transforming it from a UI skeleton into a fully functional production-ready system.

## User Review Required

> [!IMPORTANT]
> - **Database Schema**: I will be adding `doctors`, `patients`, and `appointments` tables. These are essential for the Super Admin to see aggregate statistics (e.g., total appointments across all clinics).
> - **Role Management**: I will ensure `spatie/laravel-permission` (or equivalent if already present) is correctly utilized for the `super_admin` role.
> - **Settings Persistence**: SMTP and Gateway settings will be stored in a `settings` table to allow real-time updates from the UI without manual `.env` changes.

## Proposed Changes

### 1. Database & Models
I will create the missing tables and models to support the business logic.

#### [NEW] [2026_04_08_000001_create_doctors_table.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/database/migrations/2026_04_08_000001_create_doctors_table.php)
- Fields: `id`, `clinic_id`, `name`, `specialization`, `status`, `soft_deletes`.

#### [NEW] [2026_04_08_000002_create_patients_table.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/database/migrations/2026_04_08_000002_create_patients_table.php)
- Fields: `id`, `clinic_id`, `name`, `email`, `phone`, `soft_deletes`.

#### [NEW] [2026_04_08_000003_create_appointments_table.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/database/migrations/2026_04_08_000003_create_appointments_table.php)
- Fields: `id`, `clinic_id`, `doctor_id`, `patient_id`, `appointment_date`, `status`, `notes`.

#### [MODIFY] [Clinic.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Models/Clinic.php)
- Add relationships: `users()`, `doctors()`, `patients()`, `appointments()`, `payments()`.

#### [NEW] [Doctor.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Models/Doctor.php)
- BelongsTo `Clinic`.

#### [NEW] [Patient.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Models/Patient.php)
- BelongsTo `Clinic`.

#### [NEW] [Appointment.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Models/Appointment.php)
- BelongsTo `Clinic`, `Doctor`, `Patient`.

---

### 2. Backend Logic (Livewire)
I will enhance the existing components to handle real data and actions.

#### [MODIFY] [AdminDashboard.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Livewire/AdminDashboard.php)
- Replaces placeholders with real counts for Doctors, Patients, and Appointments.
- Implement real "Recent Activity" using `ActivityLog`.

#### [MODIFY] [AdminClinicsIndex.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Livewire/AdminClinicsIndex.php)
- Add counts for Doctors and Patients in the clinic list.
- Improve registration logic to ensure clinic owners are correctly linked.

#### [MODIFY] [AdminUsersIndex.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Livewire/AdminUsersIndex.php)
- Implement full CRUD for users.
- Add role switching and status toggling.

#### [MODIFY] [AdminPaymentsIndex.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Livewire/AdminPaymentsIndex.php)
- Implement filtering by status and date range.
- Implement CSV export.

#### [MODIFY] [AdminMonitoring.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Livewire/AdminMonitoring.php)
- Fetch and filter `ActivityLog` and `ErrorLog` entries.

#### [MODIFY] [AdminReports.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Livewire/AdminReports.php)
- Implement report generation logic (clinics summary, revenue summary).

#### [MODIFY] [AdminSettings.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/app/Livewire/AdminSettings.php)
- Implement logic to save SMTP, Twilio, and Gateway configs to the database.

---

### 3. Data Integrity & Services
I will implement a `ClinicService` and `UserService` to centralize business logic if needed, or keep it scoped within Livewire components for simplicity if the logic is straightforward.

#### [NEW] [DatabaseSeeder.php](file:///c:/Users/Rohit%20S/Clinic%20Appoinement%20System/database/seeders/DatabaseSeeder.php)
- Create a master seeder that populates Clinics, Users, Doctors, Patients, Appointments, and Logs for a rich testing environment.

---

### 4. Verification Plan

#### Automated Tests
- I will verify page loads using the browser tool.
- I will run `php artisan migrate --fresh --seed` to ensure the database structure is perfect.

#### Manual Verification
- Testing Clinic registration.
- Testing User creation/edit.
- Testing Filter functionality in Payments and Monitoring.
- Verifying Dashboard calculations.

## Open Questions

- Do you have a preferred CSV export package (like Maatwebsite/Laravel-Excel), or should I use simple PHP output streams?
- For the `settings` table, should I use a simple key-value pair schema?
