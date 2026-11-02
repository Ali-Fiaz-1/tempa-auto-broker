<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VehicleImage extends Model
{
    protected $fillable = ['vehicle_id', 'path', 'disk', 'alt', 'is_primary', 'sort'];

    protected function casts(): array
    {
        return ['is_primary' => 'boolean'];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function url(): string
    {
        if (Str::startsWith($this->path, ['http://', 'https://'])) {
            return $this->path;
        }

        // "raw" == a file that ships in /public (e.g. the seeded /public/cars set).
        if (($this->disk ?: 'public') === 'raw' || Str::startsWith($this->path, '/')) {
            return public_asset(ltrim($this->path, '/'));
        }

        return Storage::disk($this->disk ?: 'public')->url($this->path);
    }
}
