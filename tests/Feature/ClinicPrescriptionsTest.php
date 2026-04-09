<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicPrescriptions;
use Livewire\Livewire;

class ClinicPrescriptionsTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_prescriptions_component()
    {
        $this->get(route('clinic.prescriptions'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicPrescriptions::class);
    }

    /** @test */
    public function it_displays_prescriptions_content()
    {
        $this->get(route('clinic.prescriptions'))
            ->assertSee('Manage Prescriptions')
            ->assertSee('Create New Prescription')
            ->assertSee('Recent Issuance')
            ->assertSee('S. Mitchell');
    }
}
