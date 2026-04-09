<?php

namespace App\Livewire;

use Livewire\Component;

class DoctorQueue extends Component
{
    public function render()
    {
        return view('livewire.doctor-queue')
            ->layout('layouts.doctor');
    }
}
