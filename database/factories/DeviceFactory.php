<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DeviceStatusEnum;
use App\Models\Device;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Device>
 */
class DeviceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->unique()->word(),
            'uuid' => fake()->uuid(),
            'token_hash' => fake()->unique()->sha256(),
            'is_active' => true,
            'last_seen_at' => null,
            'status' => DeviceStatusEnum::Offline,
        ];
    }
}
