<?php

namespace App\View\Components\Sidebar;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Request;

class ClinicAdminSidebar extends Component
{
    public array $menu;

    public function __construct()
    {
        $this->menu = [
            [
                'label' => 'Dashboard',
                'icon' => 'dashboard',
                'route' => 'clinic.dashboard',
                'active' => 'clinic.dashboard',
            ],
            [
                'label' => 'Appointments',
                'icon' => 'calendar_today',
                'route' => 'clinic.appointments',
                'active' => 'clinic.appointments*',
            ],
            [
                'label' => 'Patients',
                'icon' => 'group',
                'route' => 'clinic.patients',
                'active' => 'clinic.patients*',
            ],
            [
                'label' => 'Doctors',
                'icon' => 'medical_services',
                'route' => 'clinic.doctors',
                'active' => 'clinic.doctors*',
            ],
            [
                'label' => 'Staff Management',
                'icon' => 'badge',
                'route' => 'clinic.staff',
                'active' => 'clinic.staff*',
            ],
            [
                'label' => 'Queue Management',
                'icon' => 'view_list',
                'route' => 'clinic.queue',
                'active' => 'clinic.queue*',
            ],
            [
                'label' => 'Prescriptions',
                'icon' => 'description',
                'route' => 'clinic.prescriptions',
                'active' => 'clinic.prescriptions*',
            ],
            [
                'label' => 'Billing',
                'icon' => 'payments',
                'route' => 'clinic.billing',
                'active' => 'clinic.billing*',
            ],
            [
                'label' => 'Reports',
                'icon' => 'bar_chart',
                'route' => 'clinic.reports',
                'active' => 'clinic.reports*',
            ],
            [
                'label' => 'Notifications',
                'icon' => 'campaign',
                'route' => 'clinic.notifications',
                'active' => 'clinic.notifications*',
            ],
            [
                'label' => 'Clinic Settings',
                'icon' => 'settings',
                'route' => 'clinic.settings',
                'active' => 'clinic.settings*',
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

        if (isset($item['children'])) {
            foreach ($item['children'] as $child) {
                if ($this->isActive($child)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function render(): View|Closure|string
    {
        return view('components.sidebar.clinic-admin.sidebar');
    }
}
