<?php

namespace Tests\Unit\Notifications;

use App\Models\Citizen;
use App\Models\Consulate;
use App\Notifications\CitizenStatusChanged;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CitizenStatusChangedTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_contains_correct_data_for_activation()
    {
        $consulate = Consulate::factory()->create();
        $citizen = Citizen::factory()->create([
            'consulate_id' => $consulate->id,
            'is_active' => true
        ]);

        $notification = new CitizenStatusChanged($citizen);
        $notifiable = new \App\Models\User();

        $mail = $notification->toMail($notifiable);
        $array = $notification->toArray($notifiable);

        $this->assertEquals('Citizen Status Changed', $mail->subject);
        $this->assertStringContainsString('activated', $mail->render());
        $this->assertStringContainsString($citizen->first_name, $mail->render());
        $this->assertStringContainsString($citizen->last_name, $mail->render());
        $this->assertStringContainsString($citizen->citizen_code, $mail->render());
        $this->assertStringContainsString($consulate->name, $mail->render());

        $this->assertEquals($citizen->id, $array['citizen_id']);
        $this->assertEquals($citizen->first_name . ' ' . $citizen->last_name, $array['citizen_name']);
        $this->assertEquals($citizen->citizen_code, $array['citizen_code']);
        $this->assertTrue($array['is_active']);
        $this->assertStringContainsString('has been activated', $array['message']);
    }

    public function test_notification_contains_correct_data_for_deactivation()
    {
        $consulate = Consulate::factory()->create();
        $citizen = Citizen::factory()->create([
            'consulate_id' => $consulate->id,
            'is_active' => false
        ]);

        $notification = new CitizenStatusChanged($citizen);
        $notifiable = new \App\Models\User();

        $mail = $notification->toMail($notifiable);
        $array = $notification->toArray($notifiable);

        $this->assertEquals('Citizen Status Changed', $mail->subject);
        $this->assertStringContainsString('deactivated', $mail->render());
        $this->assertStringContainsString($citizen->first_name, $mail->render());
        $this->assertStringContainsString($citizen->last_name, $mail->render());
        $this->assertStringContainsString($citizen->citizen_code, $mail->render());
        $this->assertStringContainsString($consulate->name, $mail->render());

        $this->assertEquals($citizen->id, $array['citizen_id']);
        $this->assertEquals($citizen->first_name . ' ' . $citizen->last_name, $array['citizen_name']);
        $this->assertEquals($citizen->citizen_code, $array['citizen_code']);
        $this->assertFalse($array['is_active']);
        $this->assertStringContainsString('has been deactivated', $array['message']);
    }

    public function test_notification_is_sent_via_correct_channels()
    {
        $citizen = Citizen::factory()->create();
        $notification = new CitizenStatusChanged($citizen);
        $notifiable = new \App\Models\User();

        $channels = $notification->via($notifiable);

        $this->assertContains('mail', $channels);
        $this->assertContains('database', $channels);
    }
}
