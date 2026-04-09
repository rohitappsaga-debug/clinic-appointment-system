<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicSettings;
use Livewire\Livewire;

class ClinicSettingsTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_settings_component()
    {
        $this->get(route('clinic.settings'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicSettings::class);
    }

    /** @test */
    public function it_displays_settings_content()
    {
        $this->get(route('clinic.settings'))
            ->assertSee('Clinic Configuration')
            ->assertSee('Clinic Profile')
            ->assertSee('Clinic Hours')
            ->assertSee('Branding')
            ->assertSee('Cancellation Policy');
    }
}
