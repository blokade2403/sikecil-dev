<?php

namespace App\Models;

use App\Models\MasterBackend\UserProfil\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AparCheck extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'apar_checks';
    protected $fillable = [
        'id',
        'apar_id',
        'user_id',
        'tahun_anggaran',
        'selang',
        'pengunci',
        'isi_tabung',
        'kondisi_fisik',
        'catatan',

        // 'apar_id',
        // 'user_id',
        // 'selang',
        // 'pengunci',
        // 'isi_tabung',
        // 'kondisi_fisik',
        // 'catatan'
    ];

    public function apar()
    {
        return $this->belongsTo(Apar::class, 'apar_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
