<?php

namespace App\Repositories;

use App\Models\Payment;

class PaymentRepository
{
    public function getAllPaged($search = '', $status = '', $dateFrom = null, $dateTo = null, $perPage = 10)
    {
        return Payment::query()
            ->with('clinic')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('clinic', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                })->orWhere('transaction_id', 'like', '%' . $search . '%');
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($dateFrom, function ($query) use ($dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query) use ($dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            })
            ->latest()
            ->paginate($perPage);
    }

    public function getSummary()
    {
        return [
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'this_month_revenue' => Payment::where('status', 'completed')->whereMonth('created_at', now()->month)->sum('amount'),
            'pending_count' => Payment::where('status', 'pending')->count(),
        ];
    }
}
