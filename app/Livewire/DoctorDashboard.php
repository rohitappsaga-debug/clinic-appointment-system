<?php

namespace App\Livewire;

use Livewire\Component;

class DoctorDashboard extends Component
{
    public function render()
    {
        return view('doctor.dashboard')
            ->layout('layouts.doctor');
    }
}
