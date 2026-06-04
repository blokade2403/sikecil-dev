<?php

namespace App\Models;

use App\Models\EmployeeMedicalCheck;
use App\Models\MasterBackend\SettingUser\Position;
use App\Models\MasterBackend\SettingUser\Unit;
use App\Models\MasterBackend\UserProfil\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_id',
        'nip',
        'nik',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'unit_id',
        'position_id',
        'status_kepegawaian',
        'tanggal_masuk',
        'telepon',
        'email',
        'golongan_darah',
        'agama',
        'alamat',
        'status_aktif'
    ];

    public $incrementing = false;

    protected $keyType = 'string';

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_masuk' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function medicalChecks()
    {
        return $this->hasMany(EmployeeMedicalCheck::class);
    }

    public function fitnessPrograms()
    {
        return $this->hasManyThrough(
            EmployeeFitnessProgram::class,
            EmployeeHealthCheck::class,
            'employee_id',
            'health_check_id',
            'id',
            'id'
        );
    }
}
