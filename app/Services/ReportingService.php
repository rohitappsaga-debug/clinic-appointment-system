<?php

namespace App\Services;

use App\Models\Clinic;
use App\Models\Payment;
use Illuminate\Support\Facades\Response;

class ReportingService
{
    public function generateClinicsCsv()
    {
        $clinics = Clinic::withCount(['doctors', 'patients'])->get();
        
        $filename = "clinics_report_" . now()->format('Ymd') . ".csv";
        $handle = fopen('php://output', 'w');
        
        // Headers
        fputcsv($handle, ['ID', 'Name', 'Email', 'Status', 'Doctors', 'Patients', 'Created At']);
        
        foreach ($clinics as $clinic) {
            fputcsv($handle, [
                $clinic->id,
                $clinic->name,
                $clinic->email,
                $clinic->status,
                $clinic->doctors_count,
                $clinic->patients_count,
                $clinic->created_at->toDateTimeString(),
            ]);
        }
        
        fclose($handle);
        
        return Response::streamDownload(function() use ($handle) {
            // Already outputted
        }, $filename);
    }

    public function generateRevenueCsv($dateFrom = null, $dateTo = null)
    {
        $payments = Payment::with('clinic')
            ->when($dateFrom, fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->get();
            
        $filename = "revenue_report_" . now()->format('Ymd') . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Clinic', 'Amount', 'Status', 'Gateway', 'Transaction ID', 'Date']);

            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->id,
                    $payment->clinic->name ?? 'N/A',
                    $payment->amount,
                    $payment->status,
                    $payment->gateway,
                    $payment->transaction_id,
                    $payment->created_at->toDateTimeString(),
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
