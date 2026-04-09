<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicSettings extends Component
{
    public function render()
    {
        return view('clinic-admin.settings')
            ->layout('layouts.clinic-admin', ['title' => 'Clinic Settings']);
    }
}
