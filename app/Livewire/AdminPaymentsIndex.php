<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payment;
use App\Repositories\PaymentRepository;
use App\Services\ReportingService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

class AdminPaymentsIndex extends Component
{
    use WithPagination;

    #[Layout('layouts.super-admin')]
    public $search = '';
    public $status = ''; 
    public $dateFrom = '';
    public $dateTo = '';
    public $perPage = 10;

    protected $queryString = ['search', 'status', 'dateFrom', 'dateTo'];

    public function updatingSearch() { $this->resetPage(); }
    public function updatingStatus() { $this->resetPage(); }
    public function updatingDateFrom() { $this->resetPage(); }
    public function updatingDateTo() { $this->resetPage(); }

    public function setStatus($status)
    {
        $this->status = $status;
        $this->resetPage();
    }

    public function export(ReportingService $service)
    {
        return $service->generateRevenueCsv($this->dateFrom, $this->dateTo);
    }

    public function render(PaymentRepository $repository)
    {
        $payments = $repository->getAllPaged(
            $this->search, 
            $this->status, 
            $this->dateFrom, 
            $this->dateTo, 
            $this->perPage
        );

        $thisMonthVolume = Payment::where('status', 'completed')->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount');
        $lastMonthVolume = Payment::where('status', 'completed')->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->sum('amount');
        $volumeGrowth = $lastMonthVolume > 0 ? (($thisMonthVolume - $lastMonthVolume) / $lastMonthVolume) * 100 : 0;

        $thisMonthTx = Payment::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        $lastMonthTx = Payment::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->count();
        $txGrowth = $lastMonthTx > 0 ? (($thisMonthTx - $lastMonthTx) / $lastMonthTx) * 100 : 0;

        $stats = [
            'totalVolume' => Payment::where('status', 'completed')->sum('amount'),
            'volumeGrowth' => $volumeGrowth,
            'transactions' => Payment::count(),
            'txGrowth' => $txGrowth,
            'failedRate' => Payment::count() > 0 ? (Payment::where('status', 'failed')->count() / Payment::count()) * 100 : 0,
            'pendingAmount' => Payment::where('status', 'pending')->sum('amount'),
            'pendingCount' => Payment::where('status', 'pending')->count(),
        ];

        return view('super-admin.payments', [
            'payments' => $payments,
            'stats' => $stats
        ]);
    }
}
