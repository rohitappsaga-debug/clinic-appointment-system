<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicDashboard;
use Livewire\Livewire;

class ClinicAdminDashboardTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_admin_dashboard_component()
    {
        $this->get(route('clinic.dashboard'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicDashboard::class);
    }

    /** @test */
    public function it_displays_dashboard_overview_content()
    {
        $this->get(route('clinic.dashboard'))
            ->assertSee('Dashboard Overview')
            ->assertSee('Quick Actions')
            ->assertSee('Next Appointments')
            ->assertSee('Staff On Duty');
    }
}
