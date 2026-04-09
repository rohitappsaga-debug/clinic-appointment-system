<?php

namespace App\View\Components\Sidebar;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Request;

class DoctorSidebar extends Component
{
    public array $menu;

    public function __construct()
    {
        $this->menu = [
            [
                'label' => 'Dashboard',
                'icon' => 'dashboard',
                'route' => 'doctor.dashboard',
                'active' => 'doctor.dashboard',
            ],
            [
                'label' => 'My Schedule',
                'icon' => 'calendar_month',
                'route' => 'doctor.schedule',
                'active' => 'doctor.schedule*',
            ],
            [
                'label' => 'Appointments',
                'icon' => 'schedule',
                'route' => 'doctor.appointments',
                'active' => 'doctor.appointments*',
            ],
            [
                'label' => 'Patient Records',
                'icon' => 'folder_shared',
                'route' => 'doctor.patients',
                'active' => 'doctor.patients*',
            ],
            [
                'label' => 'Prescriptions',
                'icon' => 'prescriptions',
                'route' => 'doctor.prescriptions',
                'active' => 'doctor.prescriptions*',
            ],
            [
                'label' => 'Queue',
                'icon' => 'group',
                'route' => 'doctor.queue',
                'active' => 'doctor.queue*',
            ],
            [
                'label' => 'Profile',
                'icon' => 'person',
                'route' => 'doctor.profile',
                'active' => 'doctor.profile*',
                'is_footer' => true,
            ],
            [
                'label' => 'Logout',
                'icon' => 'logout',
                'route' => 'logout',
                'active' => '',
                'method' => 'POST',
                'is_footer' => true,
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
        return view('components.sidebar.doctor.sidebar');
    }
}
