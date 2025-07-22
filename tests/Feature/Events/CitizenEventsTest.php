<?php

namespace Tests\Feature\Events;

use App\Events\CitizenCreated;
use App\Events\CitizenDeleted;
use App\Events\CitizenStatusChanged;
use App\Events\CitizenUpdated;
use App\Models\Citizen;
use App\Models\Consulate;
use App\Models\User;
use App\Notifications\CitizenCreated as CitizenCreatedNotification;
use App\Notifications\CitizenDeleted as CitizenDeletedNotification;
use App\Notifications\CitizenStatusChanged as CitizenStatusChangedNotification;
use App\Notifications\CitizenUpdated as CitizenUpdatedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CitizenEventsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected Consulate $consulate;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'consulate_staff']);

        // Create admin user
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        // Create consulate and staff
        $this->consulate = Consulate::factory()->create();
        $this->staff = User::factory()->create(['consulate_id' => $this->consulate->id]);
        $this->staff->assignRole('consulate_staff');
    }

    public function test_citizen_created_event_dispatches_notifications()
    {
        Event::fake();
        Notification::fake();

        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id
        ]);

        event(new CitizenCreated($citizen));

        Event::assertDispatched(CitizenCreated::class);
        Notification::assertSentTo(
            [$this->admin, $this->staff],
            CitizenCreatedNotification::class
        );
    }

    public function test_citizen_updated_event_dispatches_notifications()
    {
        Event::fake();
        Notification::fake();

        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id
        ]);

        event(new CitizenUpdated($citizen));

        Event::assertDispatched(CitizenUpdated::class);
        Notification::assertSentTo(
            [$this->admin, $this->staff],
            CitizenUpdatedNotification::class
        );
    }

    public function test_citizen_deleted_event_dispatches_notifications()
    {
        Event::fake();
        Notification::fake();

        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id
        ]);

        event(new CitizenDeleted($citizen));

        Event::assertDispatched(CitizenDeleted::class);
        Notification::assertSentTo(
            [$this->admin, $this->staff],
            CitizenDeletedNotification::class
        );
    }

    public function test_citizen_status_changed_event_dispatches_notifications()
    {
        Event::fake();
        Notification::fake();

        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id,
            'is_active' => true
        ]);

        event(new CitizenStatusChanged($citizen));

        Event::assertDispatched(CitizenStatusChanged::class);
        Notification::assertSentTo(
            [$this->admin, $this->staff],
            CitizenStatusChangedNotification::class
        );
    }

    public function test_citizen_events_broadcast_on_private_channel()
    {
        $citizen = Citizen::factory()->create();

        $createdEvent = new CitizenCreated($citizen);
        $updatedEvent = new CitizenUpdated($citizen);
        $deletedEvent = new CitizenDeleted($citizen);
        $statusChangedEvent = new CitizenStatusChanged($citizen);

        $this->assertEquals(
            [new \Illuminate\Broadcasting\PrivateChannel('citizens')],
            $createdEvent->broadcastOn()
        );

        $this->assertEquals(
            [new \Illuminate\Broadcasting\PrivateChannel('citizens')],
            $updatedEvent->broadcastOn()
        );

        $this->assertEquals(
            [new \Illuminate\Broadcasting\PrivateChannel('citizens')],
            $deletedEvent->broadcastOn()
        );

        $this->assertEquals(
            [new \Illuminate\Broadcasting\PrivateChannel('citizens')],
            $statusChangedEvent->broadcastOn()
        );
    }

    public function test_citizen_events_contain_correct_broadcast_data()
    {
        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id
        ]);

        $createdEvent = new CitizenCreated($citizen);
        $updatedEvent = new CitizenUpdated($citizen);
        $deletedEvent = new CitizenDeleted($citizen);
        $statusChangedEvent = new CitizenStatusChanged($citizen);

        $this->assertEquals([
            'id' => $citizen->id,
            'name' => $citizen->first_name . ' ' . $citizen->last_name,
            'citizen_code' => $citizen->citizen_code,
            'consulate' => $citizen->consulate->name,
            'created_at' => $citizen->created_at,
        ], $createdEvent->broadcastWith());

        $this->assertEquals([
            'id' => $citizen->id,
            'name' => $citizen->first_name . ' ' . $citizen->last_name,
            'citizen_code' => $citizen->citizen_code,
            'consulate' => $citizen->consulate->name,
            'updated_at' => $citizen->updated_at,
        ], $updatedEvent->broadcastWith());

        $this->assertEquals([
            'id' => $citizen->id,
            'name' => $citizen->first_name . ' ' . $citizen->last_name,
            'citizen_code' => $citizen->citizen_code,
            'consulate' => $citizen->consulate->name,
            'deleted_at' => now(),
        ], $deletedEvent->broadcastWith());

        $this->assertEquals([
            'id' => $citizen->id,
            'name' => $citizen->first_name . ' ' . $citizen->last_name,
            'citizen_code' => $citizen->citizen_code,
            'is_active' => $citizen->is_active,
            'updated_at' => $citizen->updated_at,
        ], $statusChangedEvent->broadcastWith());
    }
}
