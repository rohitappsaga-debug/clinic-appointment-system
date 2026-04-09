<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicDoctors extends Component
{
    public function render()
    {
        return view('clinic-admin.doctors')
            ->layout('layouts.clinic-admin', ['title' => 'Doctors Directory']);
    }
}
