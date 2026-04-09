<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicPatients extends Component
{
    public function render()
    {
        return view('clinic-admin.patients')
            ->layout('layouts.clinic-admin', ['title' => 'Patients Database']);
    }
}
