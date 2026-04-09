<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicStaffIndex extends Component
{
    public function render()
    {
        return view('clinic-admin.staff.index')
            ->layout('layouts.clinic-admin', ['title' => 'Staff Management']);
    }
}
