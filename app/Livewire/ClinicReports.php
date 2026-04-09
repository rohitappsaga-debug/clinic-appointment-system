<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicReports extends Component
{
    public function render()
    {
        return view('clinic-admin.reports')
            ->layout('layouts.clinic-admin', ['title' => 'Reports & Analytics']);
    }
}
