<?php

namespace App\Livewire;

use Livewire\Component;

class DoctorAppointments extends Component
{
    public $activeTab = 'today';

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.doctor-appointments')
            ->layout('layouts.doctor');
    }
}
