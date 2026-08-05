<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'car_model_id',
        'message',
        'source',
        'status',
        'admin_note',
    ];

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class);
    }

    /**
     * Normalisasi nomor HP ke format 62 untuk link WhatsApp.
     */
    public function getWhatsappNumberAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string) $this->phone);

        if (str_starts_with($phone, '0')) {
            return '62'.substr($phone, 1);
        }

        if (str_starts_with($phone, '62')) {
            return $phone;
        }

        return '62'.$phone;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'contacted' => 'Sudah Dihubungi',
            'test_drive' => 'Jadwal Test Drive',
            'closed' => 'Deal / Closing',
            'lost' => 'Tidak Jadi',
            default => 'Baru Masuk',
        };
    }
}