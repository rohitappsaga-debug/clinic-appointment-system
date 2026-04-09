<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicNotifications extends Component
{
    public function render()
    {
        return view('clinic-admin.notifications')
            ->layout('layouts.clinic-admin', ['title' => 'Notifications Management']);
    }
}
