<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicDoctors;
use Livewire\Livewire;

class ClinicDoctorsTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_doctors_component()
    {
        $this->get(route('clinic.doctors'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicDoctors::class);
    }

    /** @test */
    public function it_displays_doctors_content()
    {
        $this->get(route('clinic.doctors'))
            ->assertSee('Doctors Directory')
            ->assertSee('Add New Doctor')
            ->assertSee('Dr. Sarah Smith')
            ->assertSee('Schedule Preview');
    }
}
