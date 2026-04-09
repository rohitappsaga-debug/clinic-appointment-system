<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ActivityLog;
use App\Models\ApiLog;
use App\Models\ErrorLog;

class AdminMonitoring extends Component
{
    use WithPagination;

    public $activeTab = 'activity'; // activity, api, error
    public $search = '';
    public $severity = '';

    protected $queryString = ['activeTab', 'search', 'severity'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function render()
    {
        $logs = match($this->activeTab) {
            'api' => ApiLog::query()
                ->when($this->search, function ($q) {
                    $q->where('endpoint', 'like', '%' . $this->search . '%')
                      ->orWhere('method', 'like', '%' . $this->search . '%');
                })
                ->when($this->severity, function ($q) {
                    $q->where('severity', $this->severity);
                })
                ->latest()
                ->paginate(15),
            'error' => ErrorLog::query()
                ->when($this->search, function ($q) {
                    $q->where('message', 'like', '%' . $this->search . '%')
                      ->orWhere('file', 'like', '%' . $this->search . '%');
                })
                ->when($this->severity, function ($q) {
                    $q->where('severity', $this->severity);
                })
                ->latest()
                ->paginate(15),
            default => ActivityLog::query()
                ->when($this->search, function ($q) {
                    $q->where('event', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                })
                ->when($this->severity, function ($q) {
                    $q->where('severity', $this->severity);
                })
                ->latest()
                ->paginate(15),
        };

        return view('super-admin.monitoring', [
            'logs' => $logs,
            'stats' => [
                'totalLogs' => ActivityLog::where('created_at', '>=', now()->subDay())->count() + 
                              ApiLog::where('created_at', '>=', now()->subDay())->count() + 
                              ErrorLog::where('created_at', '>=', now()->subDay())->count(),
                'criticalIssues' => ErrorLog::where('severity', 'critical')->where('created_at', '>=', now()->subDay())->count(),
                'systemStatus' => ErrorLog::where('severity', 'critical')->where('created_at', '>=', now()->subHour())->exists() ? 'Warning' : 'Healthy',
            ]
        ])->layout('layouts.super-admin');
    }
}