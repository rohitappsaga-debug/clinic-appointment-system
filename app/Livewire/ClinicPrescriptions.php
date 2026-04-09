<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicPrescriptions extends Component
{
    public function render()
    {
        return view('clinic-admin.prescriptions')
            ->layout('layouts.clinic-admin', ['title' => 'Manage Prescriptions']);
    }
}
