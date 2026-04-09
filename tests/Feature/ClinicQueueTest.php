<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Livewire\ClinicQueue;
use Livewire\Livewire;

class ClinicQueueTest extends TestCase
{
    /** @test */
    public function it_renders_the_clinic_queue_component()
    {
        $this->get(route('clinic.queue'))
            ->assertStatus(200)
            ->assertSeeLivewire(ClinicQueue::class);
    }

    /** @test */
    public function it_displays_queue_content()
    {
        $this->get(route('clinic.queue'))
            ->assertSee('Queue Overview')
            ->assertSee('#TK-084')
            ->assertSee('Active Waiting List')
            ->assertSee('Issue New Token');
    }
}
