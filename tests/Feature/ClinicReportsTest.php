<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicReports;
use Livewire\Livewire;

class ClinicReportsTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_reports_component()
    {
        $this->get(route('clinic.reports'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicReports::class);
    }

    /** @test */
    public function it_displays_reports_content()
    {
        $this->get(route('clinic.reports'))
            ->assertSee('Reports & Analytics')
            ->assertSee('Revenue Trends')
            ->assertSee('Doctor Performance')
            ->assertSee('Detailed Revenue Log');
    }
}
