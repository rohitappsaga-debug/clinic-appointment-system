<?php

namespace App\View\Components\Sidebar;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Request;

class ReceptionistSidebar extends Component
{
    public array $menu;

    public function __construct()
    {
        $this->menu = [
            [
                'label' => 'Dashboard',
                'icon' => 'dashboard',
                'route' => 'receptionist.dashboard',
                'active' => 'receptionist.dashboard',
            ],
            [
                'label' => 'Appointments',
                'icon' => 'event_available',
                'route' => 'receptionist.appointments',
                'active' => 'receptionist.appointments*',
            ],
            [
                'label' => 'Patients',
                'icon' => 'group',
                'route' => 'receptionist.patients',
                'active' => 'receptionist.patients*',
            ],
            [
                'label' => 'Tokens/Queue',
                'icon' => 'confirmation_number',
                'route' => 'receptionist.queue',
                'active' => 'receptionist.queue*',
            ],
            [
                'label' => 'Billing',
                'icon' => 'payments',
                'route' => 'receptionist.billing',
                'active' => 'receptionist.billing*',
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
        return view('components.sidebar.receptionist.sidebar');
    }
}
