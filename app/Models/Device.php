<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DeviceStatusEnum;
use Database\Factories\DeviceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name'])]
#[Hidden(['token_hash'])]
class Device extends Model
{
    /** @use HasFactory<DeviceFactory> */
    use HasFactory;


    /*
     * The attributes that should be cast.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => DeviceStatusEnum::Offline,
        'is_active' => true,
    ];

    /**
     * Get the user that owns the device.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'uuid' => 'string',
            'token_hash' => 'string',
            'is_active' => 'boolean',
            'last_seen_at' => 'datetime',
            'status' => DeviceStatusEnum::class,
        ];
    }
}
