<?php

namespace App\Models;

use App\Enums\RestaurantStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Restaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'address', 'description', 'logo', 'open_time', 'close_time',
        'is_open', 'is_active', 'status', 'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'is_active' => 'boolean',
            'status' => RestaurantStatus::class,
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Restoran yang boleh tampil di katalog (FR-05): disetujui, aktif, pemilik aktif. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', RestaurantStatus::Approved)
            ->where('is_active', true)
            ->whereHas('owner', fn (Builder $q) => $q->where('is_active', true));
    }

    public function isVisible(): bool
    {
        return $this->status === RestaurantStatus::Approved
            && $this->is_active
            && $this->owner?->is_active;
    }

    /** Bisa menerima pesanan: tampil di katalog dan sedang buka. */
    public function canAcceptOrders(): bool
    {
        return $this->isVisible() && $this->is_open;
    }

    public function logoUrl(): ?string
    {
        return $this->logo ? Storage::disk('public')->url($this->logo) : null;
    }

    public function hours(): string
    {
        return substr($this->open_time, 0, 5).'–'.substr($this->close_time, 0, 5);
    }
}
