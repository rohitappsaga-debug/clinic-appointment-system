<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicStaffIndex;
use Livewire\Livewire;

class ClinicStaffIndexTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_staff_management_component()
    {
        $this->get(route('clinic.staff'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicStaffIndex::class);
    }

    /** @test */
    public function it_displays_staff_management_content()
    {
        $this->get(route('clinic.staff'))
            ->assertSee('Staff Management')
            ->assertSee('Add Staff')
            ->assertSee('Dr. Emily Chen')
            ->assertSee('Marcus Thorne');
    }
}
