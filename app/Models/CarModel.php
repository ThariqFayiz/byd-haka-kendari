<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CarModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'short_description',
        'description',
        'thumbnail',
        'range_km',
        'battery_capacity',
        'acceleration',
        'charging_time',
        'meta_title',
        'meta_description',
        'status',
        'order',
    ];

    protected static function booted(): void
    {
        static::saving(function (CarModel $model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function variants(): HasMany
    {
        return $this->hasMany(CarModelVariant::class)->orderBy('order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Harga termurah dari semua varian — dipakai untuk
     * teks "Mulai dari Rp X" di kartu model.
     */
    public function getStartingPriceAttribute(): ?float
    {
        return $this->variants->min('price');
    }

    public function getFormattedStartingPriceAttribute(): ?string
    {
        $price = $this->starting_price;

        return $price ? 'Rp '.number_format($price, 0, ',', '.') : null;
    }

    /**
     * Label tipe kendaraan untuk badge (EV / Hybrid).
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'phev' => 'Plug-in Hybrid',
            'hybrid' => 'Hybrid',
            default => '100% Listrik',
        };
    }

    /**
     * Warna aksen badge sesuai tipe kendaraan.
     */
    public function getTypeColorAttribute(): string
    {
        return match ($this->type) {
            'phev', 'hybrid' => '#5c5c66',
            default => '#0d0d0f',
        };
    }

    public function getSeoTitleAttribute(): string
    {
        return $this->meta_title ?: $this->name;
    }

    public function getSeoDescriptionAttribute(): string
    {
        $source = $this->meta_description ?: $this->short_description;

        return Str::limit(strip_tags((string) $source), 155);
    }
}