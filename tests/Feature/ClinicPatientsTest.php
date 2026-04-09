<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicPatients;
use Livewire\Livewire;

class ClinicPatientsTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_patients_component()
    {
        $this->get(route('clinic.patients'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicPatients::class);
    }

    /** @test */
    public function it_displays_patients_content()
    {
        $this->get(route('clinic.patients'))
            ->assertSee('Patients Database')
            ->assertSee('Add New Patient')
            ->assertSee('James Wilson')
            ->assertSee('#PT-8291');
    }
}
