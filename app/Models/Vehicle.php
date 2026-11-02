<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'dealer_id', 'created_by_user_id', 'make', 'model', 'trim', 'year', 'body_type',
        'condition', 'mileage', 'transmission', 'fuel_type', 'drivetrain', 'engine',
        'exterior_color', 'interior_color', 'vin', 'doors', 'seats', 'stock_number',
        'price', 'price_public', 'description', 'features', 'status', 'is_featured',
        'slug', 'views', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'price' => 'decimal:2',
            'price_public' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Vehicle $vehicle) {
            if (blank($vehicle->slug)) {
                $vehicle->slug = static::uniqueSlug(
                    trim("{$vehicle->year} {$vehicle->make} {$vehicle->model} {$vehicle->trim}")
                );
            }
        });
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'vehicle';
        $slug = $base;
        $i = 2;
        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function dealer(): BelongsTo
    {
        return $this->belongsTo(Dealer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class)->orderByDesc('is_primary')->orderBy('sort');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $q, $term) {
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('make', 'like', "%{$term}%")
                        ->orWhere('model', 'like', "%{$term}%")
                        ->orWhere('trim', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->when($filters['make'] ?? null, fn (Builder $q, $v) => $q->where('make', $v))
            ->when($filters['model'] ?? null, fn (Builder $q, $v) => $q->where('model', $v))
            ->when($filters['body_type'] ?? null, fn (Builder $q, $v) => $q->where('body_type', $v))
            ->when($filters['condition'] ?? null, fn (Builder $q, $v) => $q->where('condition', $v))
            ->when($filters['fuel_type'] ?? null, fn (Builder $q, $v) => $q->where('fuel_type', $v))
            ->when($filters['transmission'] ?? null, fn (Builder $q, $v) => $q->where('transmission', $v))
            ->when($filters['drivetrain'] ?? null, fn (Builder $q, $v) => $q->where('drivetrain', $v))
            ->when($filters['year_min'] ?? null, fn (Builder $q, $v) => $q->where('year', '>=', (int) $v))
            ->when($filters['year_max'] ?? null, fn (Builder $q, $v) => $q->where('year', '<=', (int) $v))
            ->when($filters['mileage_max'] ?? null, fn (Builder $q, $v) => $q->where('mileage', '<=', (int) $v))
            ->when(($filters['price_min'] ?? null), fn (Builder $q, $v) => $q->where('price_public', true)->where('price', '>=', (float) $v))
            ->when(($filters['price_max'] ?? null), fn (Builder $q, $v) => $q->where('price_public', true)->where('price', '<=', (float) $v))
            ->when($filters['category'] ?? null, fn (Builder $q, $v) => $q->whereHas('categories', fn (Builder $c) => $c->where('slug', $v)));
    }

    public function primaryImageUrl(): string
    {
        $image = $this->images->firstWhere('is_primary', true) ?? $this->images->first();

        return $image
            ? $image->url()
            : public_asset('images/placeholders/no-photo.svg');
    }

    /**
     * Buyer-safe payload. Never exposes the dealer identity.
     */
    public function toPublicArray(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title(),
            'year' => $this->year,
            'make' => $this->make,
            'model' => $this->model,
            'trim' => $this->trim,
            'body_type' => $this->body_type,
            'condition' => $this->condition,
            'mileage' => $this->mileage,
            'transmission' => $this->transmission,
            'fuel_type' => $this->fuel_type,
            'drivetrain' => $this->drivetrain,
            'exterior_color' => $this->exterior_color,
            'stock_number' => $this->stock_number,
            'price' => $this->price_public ? $this->price : null,
            'image' => $this->primaryImageUrl(),
        ];
    }

    public function title(): string
    {
        return trim("{$this->year} {$this->make} {$this->model} {$this->trim}");
    }
}
