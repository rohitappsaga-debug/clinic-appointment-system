<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicBilling;
use Livewire\Livewire;

class ClinicBillingTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_billing_component()
    {
        $this->get(route('clinic.billing'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicBilling::class);
    }

    /** @test */
    public function it_displays_billing_content()
    {
        $this->get(route('clinic.billing'))
            ->assertSee('Billing Management')
            ->assertSee('Total Revenue')
            ->assertSee('#INV-001')
            ->assertSee('Recent Refunds');
    }
}
