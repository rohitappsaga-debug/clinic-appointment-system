<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicBilling extends Component
{
    public function render()
    {
        return view('clinic-admin.billing')
            ->layout('layouts.clinic-admin', ['title' => 'Billing Management']);
    }
}
