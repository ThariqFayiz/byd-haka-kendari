<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarModelVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_model_id',
        'name',
        'price',
        'specs',
        'order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'specs' => 'array',
    ];

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format((float) $this->price, 0, ',', '.');
    }
}