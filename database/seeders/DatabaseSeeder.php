<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Clinic;
use App\Models\SubscriptionPlan;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles & Permissions (Call existing seeder if it exists)
        $this->call(RolesAndPermissionsSeeder::class);

        if (User::where('email', 'admin@clinicsaas.com')->exists()) {
            return;
        }

        // 2. Super Admin User
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@clinicsaas.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);
        $superAdmin->assignRole('super_admin');

        // 3. Subscription Plans
        $basic = SubscriptionPlan::create([
            'name' => 'Basic',
            'price' => 29.00,
            'interval' => 'month',
            'features' => ['max_doctors' => 2, 'max_patients' => 100],
        ]);

        $pro = SubscriptionPlan::create([
            'name' => 'Pro',
            'price' => 99.00,
            'interval' => 'month',
            'features' => ['max_doctors' => 10, 'max_patients' => 1000, 'reports' => true],
        ]);

        $enterprise = SubscriptionPlan::create([
            'name' => 'Enterprise',
            'price' => 299.00,
            'interval' => 'month',
            'features' => ['max_doctors' => 99, 'max_patients' => 99999, 'api_access' => true],
        ]);

        // 4. Demo Clinics & Nested Data
        $demoData = [
            ['name' => 'City Care Clinic', 'subdomain' => 'citycare', 'email' => 'contact@citycare.com'],
            ['name' => 'Wellness Center', 'subdomain' => 'wellness', 'email' => 'info@wellness.com'],
            ['name' => 'Family Dental', 'subdomain' => 'dental', 'email' => 'hello@familydental.com'],
            ['name' => 'Health Hub', 'subdomain' => 'healthhub', 'email' => 'hub@health.com'],
            ['name' => 'Elite Ortho', 'subdomain' => 'eliteortho', 'email' => 'elite@ortho.com'],
        ];

        foreach ($demoData as $index => $data) {
            $clinic = Clinic::create(array_merge($data, [
                'status' => 'active',
                'trial_ends_at' => now()->addDays(14),
                'owner_name' => 'Owner ' . $clinicName = $data['name'],
                'owner_email' => 'owner' . ($index + 1) . '@example.com',
            ]));

            // Clinic Admin
            $owner = User::create([
                'name' => $clinic->owner_name,
                'email' => $clinic->owner_email,
                'password' => Hash::make('password'),
                'role' => 'clinic_admin',
                'status' => 'active',
                'clinic_id' => $clinic->id,
            ]);
            $owner->assignRole('clinic_admin');

            // Subscription
            Subscription::create([
                'clinic_id' => $clinic->id,
                'subscription_plan_id' => ($index % 2 === 0) ? $pro->id : $basic->id,
                'status' => 'active',
                'starts_at' => now()->subDays(30),
                'ends_at' => now()->addDays(30),
            ]);

            // Doctors
            $doctorNames = ['Dr. John Smith', 'Dr. Sarah Jane', 'Dr. Mike Ross'];
            foreach ($doctorNames as $docName) {
                Doctor::create([
                    'clinic_id' => $clinic->id,
                    'name' => $docName,
                    'specialization' => 'General Physician',
                ]);
            }

            // Patients
            for ($i = 1; $i <= 5; $i++) {
                $patient = Patient::create([
                    'clinic_id' => $clinic->id,
                    'name' => 'Patient ' . $i . ' at ' . $clinic->name,
                    'email' => 'patient' . $i . '_' . $clinic->id . '@example.com',
                ]);

                // Appointments
                Appointment::create([
                    'clinic_id' => $clinic->id,
                    'doctor_id' => Doctor::where('clinic_id', $clinic->id)->first()->id,
                    'patient_id' => $patient->id,
                    'appointment_date' => now()->addDays(rand(1, 10)),
                    'status' => 'pending',
                ]);
            }

            // Payments (Past 3 months)
            for ($m = 0; $m < 3; $m++) {
                Payment::create([
                    'clinic_id' => $clinic->id,
                    'amount' => rand(29, 299),
                    'status' => 'completed',
                    'gateway' => 'stripe',
                    'gateway_transaction_id' => 'tx_' . Str::random(10),
                    'created_at' => now()->subMonths($m),
                ]);
            }
        }
    }
}
