<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clinics = \App\Models\Clinic::all();
        $plans = \App\Models\SubscriptionPlan::all();

        if ($clinics->isEmpty()) {
            $clinics = collect([
                \App\Models\Clinic::create(['name' => 'Downtown Medical', 'subdomain' => 'downtown', 'email' => 'admin@downtown.com', 'phone' => '1234567890', 'status' => 'active']),
                \App\Models\Clinic::create(['name' => 'Westside Clinic', 'subdomain' => 'westside', 'email' => 'admin@westside.com', 'phone' => '0987654321', 'status' => 'active']),
                \App\Models\Clinic::create(['name' => 'East End Health', 'subdomain' => 'eastend', 'email' => 'admin@eastend.com', 'phone' => '1122334455', 'status' => 'active']),
                \App\Models\Clinic::create(['name' => 'City Wellness', 'subdomain' => 'city', 'email' => 'admin@city.com', 'phone' => '5544332211', 'status' => 'inactive']),
                \App\Models\Clinic::create(['name' => 'North Star Care', 'subdomain' => 'northstar', 'email' => 'admin@northstar.com', 'phone' => '9988776655', 'status' => 'active']),
            ]);
        }

        if ($plans->isEmpty()) {
            $plans = collect([
                \App\Models\SubscriptionPlan::create(['name' => 'Basic Plan', 'price' => 150, 'interval' => 'month', 'is_active' => true]),
                \App\Models\SubscriptionPlan::create(['name' => 'Standard Plan', 'price' => 300, 'interval' => 'month', 'is_active' => true]),
                \App\Models\SubscriptionPlan::create(['name' => 'Premium Plan', 'price' => 450, 'interval' => 'month', 'is_active' => true]),
            ]);
        }

        $clinics->each(function ($clinic) use ($plans) {
            $plan = $plans->random();
            $subscription = \App\Models\Subscription::create([
                'clinic_id' => $clinic->id,
                'subscription_plan_id' => $plan->id,
                'status' => 'active',
                'starts_at' => now()->subMonths(3),
                'ends_at' => now()->addMonths(9),
            ]);

            // Create some payments
            for ($i = 0; $i < 5; $i++) {
                \App\Models\Payment::create([
                    'clinic_id' => $clinic->id,
                    'subscription_id' => $subscription->id,
                    'amount' => $plan->price,
                    'currency' => 'USD',
                    'status' => collect(['completed', 'pending', 'failed'])->random(),
                    'payment_method' => 'card',
                    'gateway' => collect(['stripe', 'paypal'])->random(),
                    'gateway_transaction_id' => 'TXN-' . strtoupper(bin2hex(random_bytes(4))),
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        });
    }
}
