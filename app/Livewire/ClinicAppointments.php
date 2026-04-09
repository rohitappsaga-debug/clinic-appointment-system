<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicAppointments extends Component
{
    public function render()
    {
        return view('clinic-admin.appointments')
            ->layout('layouts.clinic-admin', ['title' => 'Appointments']);
    }
}
