<?php

namespace App\Models;

use App\Models\MasterBackend\SettingUser\Unit;
use App\Models\MasterBackend\UserProfil\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AccidentReport extends Model
{
    use HasFactory, HasUuids;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'unit_id',
        'user_id',
        'reported_by',
        'tempat',
        'tanggal',
        'jam',
        'tipe',
        'uraian',
        'cedera',
        'tingkat_cedera',
        'saksi',
        'sumber_kecelakaan',
        'tindak_lanjut',
        'foto',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }


    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function employees()
    {
        return $this->belongsToMany(
            Employee::class,
            'accident_report_employees'
        )->withPivot('severity', 'injury_description')
            ->withTimestamps();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }
}
