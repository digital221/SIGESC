<?php

namespace Tests\Feature\Listeners;

use App\Events\CitizenCreated;
use App\Events\CitizenDeleted;
use App\Events\CitizenStatusChanged;
use App\Events\CitizenUpdated;
use App\Listeners\NotifyCitizenCreated;
use App\Listeners\NotifyCitizenDeleted;
use App\Listeners\NotifyCitizenStatusChanged;
use App\Listeners\NotifyCitizenUpdated;
use App\Models\Citizen;
use App\Models\Consulate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CitizenListenersTest extends TestCase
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

    public function test_notify_citizen_created_listener_sends_notifications()
    {
        Notification::fake();

        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id
        ]);

        $event = new CitizenCreated($citizen);
        $listener = new NotifyCitizenCreated();

        $listener->handle($event);

        Notification::assertSentTo(
            [$this->admin, $this->staff],
            \App\Notifications\CitizenCreated::class,
            function ($notification, $channels) use ($citizen) {
                return $notification->citizen->id === $citizen->id;
            }
        );
    }

    public function test_notify_citizen_updated_listener_sends_notifications()
    {
        Notification::fake();

        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id
        ]);

        $event = new CitizenUpdated($citizen);
        $listener = new NotifyCitizenUpdated();

        $listener->handle($event);

        Notification::assertSentTo(
            [$this->admin, $this->staff],
            \App\Notifications\CitizenUpdated::class,
            function ($notification, $channels) use ($citizen) {
                return $notification->citizen->id === $citizen->id;
            }
        );
    }

    public function test_notify_citizen_deleted_listener_sends_notifications()
    {
        Notification::fake();

        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id
        ]);

        $event = new CitizenDeleted($citizen);
        $listener = new NotifyCitizenDeleted();

        $listener->handle($event);

        Notification::assertSentTo(
            [$this->admin, $this->staff],
            \App\Notifications\CitizenDeleted::class,
            function ($notification, $channels) use ($citizen) {
                return $notification->citizen->id === $citizen->id;
            }
        );
    }

    public function test_notify_citizen_status_changed_listener_sends_notifications()
    {
        Notification::fake();

        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id,
            'is_active' => true
        ]);

        $event = new CitizenStatusChanged($citizen);
        $listener = new NotifyCitizenStatusChanged();

        $listener->handle($event);

        Notification::assertSentTo(
            [$this->admin, $this->staff],
            \App\Notifications\CitizenStatusChanged::class,
            function ($notification, $channels) use ($citizen) {
                return $notification->citizen->id === $citizen->id;
            }
        );
    }

    public function test_listeners_only_notify_relevant_staff()
    {
        Notification::fake();

        // Create another consulate and staff
        $otherConsulate = Consulate::factory()->create();
        $otherStaff = User::factory()->create(['consulate_id' => $otherConsulate->id]);
        $otherStaff->assignRole('consulate_staff');

        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id
        ]);

        $event = new CitizenCreated($citizen);
        $listener = new NotifyCitizenCreated();

        $listener->handle($event);

        Notification::assertSentTo(
            [$this->admin, $this->staff],
            \App\Notifications\CitizenCreated::class
        );

        Notification::assertNotSentTo(
            [$otherStaff],
            \App\Notifications\CitizenCreated::class
        );
    }

    public function test_listeners_log_notification_events()
    {
        $citizen = Citizen::factory()->create([
            'consulate_id' => $this->consulate->id
        ]);

        $event = new CitizenCreated($citizen);
        $listener = new NotifyCitizenCreated();

        $listener->handle($event);

        $this->assertDatabaseHas('notifications', [
            'type' => \App\Notifications\CitizenCreated::class,
            'notifiable_type' => User::class,
            'notifiable_id' => $this->admin->id,
        ]);

        $this->assertDatabaseHas('notifications', [
            'type' => \App\Notifications\CitizenCreated::class,
            'notifiable_type' => User::class,
            'notifiable_id' => $this->staff->id,
        ]);
    }
}
