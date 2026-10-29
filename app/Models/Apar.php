<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apar extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'apars';
    protected $casts = [
        'expire_date' => 'date',
    ];
    protected $fillable = [
        'kode_qr',
        'jenis_apar',
        'lokasi',
        'ukuran',
        'kondisi',
        'expire_date'
    ];

    public function checks()
    {
        return $this->hasMany(AparCheck::class);
    }

    public function getQrUrlAttribute(): string
    {
        $baseUrl = rtrim(config('services.apar_qr_base_url') ?: config('app.url'), '/');

        return $baseUrl . route('apar.detail.qr', $this->kode_qr, false);
    }
}
