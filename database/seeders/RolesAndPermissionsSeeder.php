<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Module-based permissions
        $permissions = [
            'clinics.read', 'clinics.write', 'clinics.delete', 'clinics.export',
            'users.read', 'users.write', 'users.delete', 'users.export',
            'subscriptions.read', 'subscriptions.write', 'subscriptions.delete', 'subscriptions.export',
            'payments.read', 'payments.write', 'payments.delete', 'payments.export',
            'reports.read', 'reports.export',
            'settings.read', 'settings.write',
            'audit.read',
            // Clinic-level
            'appointments.read', 'appointments.write', 'appointments.delete',
            'patients.read', 'patients.write', 'patients.delete',
            'doctors.read', 'doctors.write',
            'billing.read', 'billing.write',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // Super Admin — all permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // Clinic Admin
        $clinicAdmin = Role::firstOrCreate(['name' => 'clinic_admin', 'guard_name' => 'web']);
        $clinicAdmin->syncPermissions([
            'clinics.read', 'clinics.write',
            'users.read', 'users.write',
            'subscriptions.read',
            'payments.read',
            'reports.read', 'reports.export',
            'appointments.read', 'appointments.write', 'appointments.delete',
            'patients.read', 'patients.write',
            'doctors.read', 'doctors.write',
            'billing.read', 'billing.write',
        ]);

        // Support
        $support = Role::firstOrCreate(['name' => 'support', 'guard_name' => 'web']);
        $support->syncPermissions([
            'clinics.read', 'users.read', 'payments.read', 'reports.read',
        ]);

        // Billing
        $billing = Role::firstOrCreate(['name' => 'billing', 'guard_name' => 'web']);
        $billing->syncPermissions([
            'payments.read', 'payments.write', 'payments.export',
            'subscriptions.read', 'subscriptions.write',
            'billing.read', 'billing.write',
        ]);

        // Auditor
        $auditor = Role::firstOrCreate(['name' => 'auditor', 'guard_name' => 'web']);
        $auditor->syncPermissions(['audit.read', 'reports.read']);

        // Ensure Super Admin user exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@clinic.com'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('password'),
                'role'     => 'super_admin',
                'status'   => 'active',
            ]
        );

        // Update role field if missing
        $admin->update(['role' => 'super_admin', 'status' => 'active']);

        if (!$admin->hasRole('super_admin')) {
            $admin->assignRole('super_admin');
        }

        $this->command->info('✅ Roles, Permissions and Super Admin user seeded!');
    }
}
