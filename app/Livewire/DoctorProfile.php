<?php

namespace App\Livewire;

use Livewire\Component;

class DoctorProfile extends Component
{
    public function render()
    {
        return view('livewire.doctor-profile')
            ->layout('layouts.doctor');
    }
}
