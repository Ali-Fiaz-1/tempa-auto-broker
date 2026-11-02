<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Inquiry extends Model
{
    protected $fillable = [
        'reference', 'vehicle_id', 'dealer_id', 'service_type',
        'full_name', 'email', 'phone', 'zip', 'preferred_contact', 'contact_time',
        'make', 'model', 'year_min', 'year_max', 'body_type', 'mileage_max',
        'transmission', 'fuel_type', 'color', 'budget_min', 'budget_max',
        'financing', 'buy_here_pay_here', 'lease', 'credit_restoration', 'trade_in',
        'trade_in_details', 'employment_status', 'monthly_income', 'credit_band',
        'down_payment', 'timeframe', 'message', 'auto_filled', 'needs_review',
        'review_notes', 'status', 'reviewed_by', 'finalized_at', 'ip', 'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'auto_filled' => 'array',
            'needs_review' => 'array',
            'financing' => 'boolean',
            'buy_here_pay_here' => 'boolean',
            'lease' => 'boolean',
            'credit_restoration' => 'boolean',
            'trade_in' => 'boolean',
            'budget_min' => 'decimal:2',
            'budget_max' => 'decimal:2',
            'monthly_income' => 'decimal:2',
            'down_payment' => 'decimal:2',
            'finalized_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Inquiry $inquiry) {
            if (blank($inquiry->reference)) {
                $inquiry->reference = 'TAB-'.strtoupper(Str::random(8));
            }
        });
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function dealer(): BelongsTo
    {
        return $this->belongsTo(Dealer::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(InquiryMessage::class)->orderBy('created_at');
    }

    public function statusLabel(): string
    {
        return [
            'new' => 'New',
            'enriched' => 'Auto-filled',
            'in_review' => 'In review',
            'contacted' => 'Contacted',
            'negotiating' => 'Negotiating',
            'won' => 'Closed. Won',
            'lost' => 'Closed. Lost',
        ][$this->status] ?? ucfirst($this->status);
    }
}
