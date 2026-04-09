<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicNotifications;
use Livewire\Livewire;

class ClinicNotificationsTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_notifications_component()
    {
        $this->get(route('clinic.notifications'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicNotifications::class);
    }

    /** @test */
    public function it_displays_notifications_content()
    {
        $this->get(route('clinic.notifications'))
            ->assertSee('Communication Control')
            ->assertSee('Message Templates')
            ->assertSee('Automation Triggers')
            ->assertSee('Recent Logs');
    }
}
