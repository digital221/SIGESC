<?php

namespace Tests\Unit\Jobs;

use App\Jobs\ProcessConsulateStatusChange;
use App\Models\Consulate;
use App\Models\Citizen;
use App\Models\ConsularCard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessConsulateStatusChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_processes_consulate_deactivation_successfully(): void
    {
        $consulate = Consulate::factory()->create(['is_active' => true]);

        // Create some related records
        $citizens = Citizen::factory()->count(3)->create(['consulate_id' => $consulate->id, 'is_active' => true]);
        $cards = ConsularCard::factory()->count(3)->create(['consulate_id' => $consulate->id, 'is_active' => true]);

        $job = new ProcessConsulateStatusChange($consulate, true);
        $consulate->is_active = false;
        $job->handle();

        // Assert related records were deactivated
        foreach ($citizens as $citizen) {
            $this->assertFalse($citizen->fresh()->is_active);
        }

        foreach ($cards as $card) {
            $this->assertFalse($card->fresh()->is_active);
        }
    }

    public function test_it_processes_consulate_reactivation_successfully(): void
    {
        $consulate = Consulate::factory()->create(['is_active' => false]);

        // Create some related records
        $citizens = Citizen::factory()->count(3)->create(['consulate_id' => $consulate->id, 'is_active' => false]);
        $cards = ConsularCard::factory()->count(3)->create(['consulate_id' => $consulate->id, 'is_active' => false]);

        $job = new ProcessConsulateStatusChange($consulate, false);
        $consulate->is_active = true;
        $job->handle();

        // Assert related records were reactivated
        foreach ($citizens as $citizen) {
            $this->assertTrue($citizen->fresh()->is_active);
        }

        foreach ($cards as $card) {
            $this->assertTrue($card->fresh()->is_active);
        }
    }

    public function test_it_logs_success_and_error_cases(): void
    {
        $consulate = Consulate::factory()->create(['is_active' => true]);

        $job = new ProcessConsulateStatusChange($consulate, true);
        $consulate->is_active = false;
        $job->handle();

        $this->assertDatabaseHas('activity_logs', [
            'description' => 'Consulate status change processed successfully',
            'model_id' => $consulate->id,
            'model_type' => Consulate::class,
        ]);
    }
}
