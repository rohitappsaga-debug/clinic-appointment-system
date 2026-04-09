<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Clinic;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Support\Carbon;

class AdminDashboard extends Component
{
    public function loadData()
    {
        // Triggered by wire:init — no-op since render() handles everything
    }

    public function render()
    {
        // ─── 1. TOP STATS ────────────────────────────────────────────────
        $totalClinics       = Clinic::count();
        $totalDoctors       = Doctor::count();
        $totalPatients      = Patient::count();
        $totalAppointments  = Appointment::count();
        $activeSubscriptions = Subscription::where('status', 'active')->count();
        $totalRevenue       = Payment::where('status', 'completed')->sum('amount');

        // ─── 2. GROWTH CALCULATIONS ──────────────────────────────────────
        $lastMonthStart = now()->subMonth()->startOfMonth();
        $lastMonthEnd   = now()->subMonth()->endOfMonth();
        $thisMonthStart = now()->startOfMonth();

        $lastMonthClinics  = Clinic::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
        $thisMonthClinics  = Clinic::where('created_at', '>=', $thisMonthStart)->count();
        $clinicsGrowth     = $lastMonthClinics > 0
            ? round((($thisMonthClinics - $lastMonthClinics) / $lastMonthClinics) * 100, 1) . '%'
            : ($thisMonthClinics > 0 ? '+∞%' : '0%');

        $lastMonthSubs = Subscription::where('status', 'active')
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
        $thisMonthSubs = Subscription::where('status', 'active')
            ->where('created_at', '>=', $thisMonthStart)->count();
        $subsGrowth = $lastMonthSubs > 0
            ? round((($thisMonthSubs - $lastMonthSubs) / $lastMonthSubs) * 100, 1) . '%'
            : ($thisMonthSubs > 0 ? '+∞%' : '0%');

        $lastMonthRevenue = Payment::where('status', 'completed')
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->sum('amount');
        $thisMonthRevenue = Payment::where('status', 'completed')
            ->where('created_at', '>=', $thisMonthStart)->sum('amount');
        $revGrowth = $lastMonthRevenue > 0
            ? round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) . '%'
            : ($thisMonthRevenue > 0 ? '+∞%' : '0%');

        // ─── 3. REVENUE CHART (Last 6 Months) ───────────────────────────
        $revenueData = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            $revenue = Payment::where('status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount');
            return [
                'month'  => $date->format('M'),
                'amount' => (float) ($revenue ?? 0),
            ];
        });

        // ─── 4. APPOINTMENT TRENDS CHART (Last 7 Days) ──────────────────
        $appointmentData = collect(range(6, 0))->map(function ($i) {
            $date = now()->subDays($i)->toDateString();
            return [
                'day'   => Carbon::parse($date)->format('D'),
                'count' => (int) Appointment::whereDate('appointment_date', $date)->count(),
            ];
        });

        // ─── 5. CLINIC GROWTH CHART (Last 4 Weeks) ──────────────────────
        $growthData = collect(range(3, 0))->map(function ($i) {
            $weekStart = now()->subWeeks($i)->startOfWeek()->toDateTimeString();
            $weekEnd   = now()->subWeeks($i)->endOfWeek()->toDateTimeString();
            return [
                'week'  => 'W' . (4 - $i),
                'count' => (int) Clinic::whereBetween('created_at', [$weekStart, $weekEnd])->count(),
            ];
        });

        // ─── 6. RECENT CLINICS (with appointment count + city as location) ─
        $recentClinics = Clinic::withCount('appointments')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($clinic) {
                // Provide a unified "location" field from city/address
                $clinic->location = $clinic->city ?? $clinic->address ?? null;
                return $clinic;
            });

        // ─── 7. RECENT PAYMENTS (with clinic relationship) ───────────────
        $recentPayments = Payment::with('clinic')
            ->latest()
            ->take(5)
            ->get();

        return view('super-admin.dashboard', [
            // Stats
            'totalClinics'        => $totalClinics,
            'totalDoctors'        => $totalDoctors,
            'totalPatients'       => $totalPatients,
            'totalAppointments'   => $totalAppointments,
            'activeSubscriptions' => $activeSubscriptions,
            'totalRevenue'        => $totalRevenue,

            // Growth
            'clinicsGrowth' => $clinicsGrowth,
            'subsGrowth'    => $subsGrowth,
            'revGrowth'     => $revGrowth,

            // Tables
            'recentClinics'  => $recentClinics,
            'recentPayments' => $recentPayments,

            // Charts
            'charts' => [
                'revenue' => [
                    'labels' => $revenueData->pluck('month')->toArray(),
                    'data'   => $revenueData->pluck('amount')->toArray(),
                ],
                'appointments' => [
                    'labels' => $appointmentData->pluck('day')->toArray(),
                    'data'   => $appointmentData->pluck('count')->toArray(),
                ],
                'growth' => [
                    'labels' => $growthData->pluck('week')->toArray(),
                    'data'   => $growthData->pluck('count')->toArray(),
                ],
            ],
        ])->layout('layouts.super-admin');
    }
}
