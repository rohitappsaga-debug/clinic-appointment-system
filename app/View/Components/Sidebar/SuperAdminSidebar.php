<?php

namespace App\View\Components\Sidebar;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Request;

class SuperAdminSidebar extends Component
{
    public array $menu;

    public function __construct()
    {
        $this->menu = [
            [
                'label' => 'Dashboard',
                'icon' => 'grid_view',
                'route' => 'admin.dashboard',
                'active' => 'admin.dashboard',
            ],
            [
                'label' => 'Clinics',
                'icon' => 'medical_services',
                'route' => 'admin.clinics',
                'active' => 'admin.clinics*',
            ],
            [
                'label' => 'Payments',
                'icon' => 'payments',
                'route' => 'admin.payments',
                'active' => 'admin.payments*',
            ],
            [
                'label' => 'Users',
                'icon' => 'group',
                'route' => 'admin.users',
                'active' => 'admin.users*',
            ],
            [
                'label' => 'Monitoring',
                'icon' => 'monitoring',
                'route' => 'admin.monitoring',
                'active' => 'admin.monitoring*',
            ],
            [
                'label' => 'Reports',
                'icon' => 'assessment',
                'route' => 'admin.reports',
                'active' => 'admin.reports*',
            ],
            [
                'label' => 'Settings',
                'icon' => 'settings',
                'route' => 'admin.settings',
                'active' => 'admin.settings*',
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
        return view('components.sidebar.super-admin.sidebar');
    }
}
