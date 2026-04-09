<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicDashboard extends Component
{
    public function render()
    {
        return view('clinic-admin.dashboard')
            ->layout('layouts.clinic-admin');
    }
}
