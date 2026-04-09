<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicAppointments;
use Livewire\Livewire;

class ClinicAppointmentsTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_appointments_component()
    {
        $this->get(route('clinic.appointments'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicAppointments::class);
    }

    /** @test */
    public function it_displays_appointments_content()
    {
        $this->get(route('clinic.appointments'))
            ->assertSee('Weekly Overview')
            ->assertSee('New Appointment')
            ->assertSee('Appointment List')
            ->assertSee('Schedule Appointment');
    }
}
