<?php

declare(strict_types=1);

namespace Feature\Device;

use App\Enums\DeviceStatusEnum;
use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeviceModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the device factory creates a device with the expected attributes
     */
    #[Test]
    public function device_factory_creates_device(): void
    {
        $device = Device::factory()->create();

        $this->assertNotNull($device);
        $this->assertNotEmpty($device->uuid);
        $this->assertSame(64, strlen($device->token_hash));
        $this->assertTrue($device->is_active);
        $this->assertNull($device->last_seen_at);
        $this->assertSame(DeviceStatusEnum::Offline, $device->status);

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'uuid' => $device->uuid,
            'status' => $device->status,
        ]);
    }

    /**
     * Test that the device have a relationship with the user
     */
    #[Test]
    public function device_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->for($user)->create();

        $this->assertSame($user->id, $device->user_id);
        $this->assertSame($user->id, $device->user->id);
        $this->assertTrue($user->devices()->where('id', $device->id)->exists());
    }

    /*
     * Test that deleting a user also deletes their devices
     *
     * @return void
     */
    #[Test]
    public function deleting_user_can_delete_devices(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->for($user)->create();

        $user->delete();

        $this->assertDatabaseMissing('devices', [
            'id' => $device->id,
        ]);
    }
}
