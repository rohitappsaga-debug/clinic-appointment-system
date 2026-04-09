<?php

namespace App\Livewire;

use Livewire\Component;

class ClinicQueue extends Component
{
    public function render()
    {
        return view('clinic-admin.queue')
            ->layout('layouts.clinic-admin', ['title' => 'Queue Management']);
    }
}
