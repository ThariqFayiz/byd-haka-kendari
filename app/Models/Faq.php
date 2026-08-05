<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'answer',
        'group',
        'status',
        'order',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function getGroupLabelAttribute(): string
    {
        return match ($this->group) {
            'harga' => 'Harga & Pembelian',
            'baterai' => 'Baterai & Charging',
            'servis' => 'Servis & Garansi',
            default => 'Umum',
        };
    }
}