<?php

namespace App\Livewire;

use Livewire\Component;

class DoctorPrescriptions extends Component
{
    public function render()
    {
        return view('livewire.doctor-prescriptions')
            ->layout('layouts.doctor');
    }
}
