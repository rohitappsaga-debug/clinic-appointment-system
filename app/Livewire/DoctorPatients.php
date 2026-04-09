<?php

namespace App\Livewire;

use Livewire\Component;

class DoctorPatients extends Component
{
    public function render()
    {
        return view('livewire.doctor-patients')
            ->layout('layouts.doctor');
    }
}
