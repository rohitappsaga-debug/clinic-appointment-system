<?php

namespace App\View\Components\Sidebar;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Request;

class PatientSidebar extends Component
{
    public array $menu;

    public function __construct()
    {
        $this->menu = [
            [
                'label' => 'Home',
                'icon' => 'home',
                'route' => 'patient.dashboard',
                'active' => 'patient.dashboard',
            ],
            [
                'label' => 'Appointments',
                'icon' => 'calendar_today',
                'route' => 'patient.appointments', // Assuming this exists or will be added
                'active' => 'patient.appointments*',
            ],
            [
                'label' => 'History',
                'icon' => 'history',
                'route' => 'patient.history', // Assuming this exists or will be added
                'active' => 'patient.history*',
            ],
            [
                'label' => 'Profile',
                'icon' => 'person',
                'route' => 'patient.profile', // Assuming this exists or will be added
                'active' => 'patient.profile*',
            ],
            [
                'label' => 'Logout',
                'icon' => 'logout',
                'route' => 'logout',
                'active' => '',
                'method' => 'POST',
            ],
        ];
    }

    public function isActive($item): bool
    {
        if (isset($item['active']) && Request::routeIs($item['active'])) {
            return true;
        }

        return false;
    }

    public function render(): View|Closure|string
    {
        return view('components.sidebar.patient.sidebar');
    }
}
