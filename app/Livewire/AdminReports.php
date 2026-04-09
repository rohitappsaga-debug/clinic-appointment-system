<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Payment;
use App\Models\Clinic;
use App\Models\User;
use App\Models\Appointment;
use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class AdminReports extends Component
{
    use WithPagination;

    public $dateFrom;
    public $dateTo;

    public function mount()
    {
        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    public function exportClinics(ReportingService $service)
    {
        return $service->generateClinicsCsv();
    }

    public function exportRevenue(ReportingService $service)
    {
        return $service->generateRevenueCsv($this->dateFrom, $this->dateTo);
    }

    public function render()
    {
        $lastMonth = now()->subMonth();
        
        $stats = [
            'totalRevenue' => Payment::where('status', 'completed')->sum('amount'),
            'revenueGrowth' => $this->calculateGrowth(
                Payment::where('status', 'completed')->whereBetween('created_at', [now()->subMonth(), now()])->sum('amount'),
                Payment::where('status', 'completed')->whereBetween('created_at', [now()->subMonths(2), now()->subMonth()])->sum('amount')
            ),
            'newClinics' => Clinic::where('created_at', '>=', $lastMonth)->count(),
            'clinicGrowth' => $this->calculateGrowth(
                Clinic::where('created_at', '>=', $lastMonth)->count(),
                Clinic::whereBetween('created_at', [now()->subMonths(2), now()->subMonth()])->count()
            ),
            'activeUsers' => User::where('status', 'active')->count(),
            'userGrowth' => $this->calculateGrowth(
                User::where('status', 'active')->where('created_at', '>=', $lastMonth)->count(),
                User::where('status', 'active')->whereBetween('created_at', [now()->subMonths(2), now()->subMonth()])->count()
            ),
            'avgAppointments' => Appointment::count(), 
            'apptGrowth' => $this->calculateGrowth(
                Appointment::where('created_at', '>=', $lastMonth)->count(),
                Appointment::whereBetween('created_at', [now()->subMonths(2), now()->subMonth()])->count()
            ),
        ];

        $signupTrends = collect(range(6, 0))->map(function($i) {
            $date = now()->subDays($i);
            return [
                'day' => $date->format('D'),
                'count' => Clinic::whereDate('created_at', $date->toDateString())->count()
            ];
        });

        $clinics = Clinic::withCount(['payments as total_revenue' => function($query) {
            $query->select(DB::raw('sum(amount)'))->where('status', 'completed');
        }, 'appointments'])->latest()->paginate(10);

        return view('super-admin.reports', [
            'stats' => $stats,
            'clinics' => $clinics,
            'signupTrends' => $signupTrends,
            'dateRangeLabel' => Carbon::parse($this->dateFrom)->format('M j, Y') . ' - ' . Carbon::parse($this->dateTo)->format('M j, Y'),
        ])->layout('layouts.super-admin');
    }

    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return round((($current - $previous) / $previous) * 100, 1);
    }
}
