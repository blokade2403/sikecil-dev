<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeHealthCheck extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'employee_id',
        'tanggal_test',
        'umur',
        'jenis_kelamin',
        'tinggi_badan',
        'berat_badan',
        'imt',
        'klasifikasi_gizi',
        'metode',
        'waktu_tempuh',
        'vo2_max',
        'hasil_kebugaran',
        'frekuensi_latihan',
        'denyut_nadi',
        'lama_latihan',
        'tipe_latihan'
    ];

    public $incrementing = false;

    protected $keyType = 'string';

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function fitnessProgram()
    {
        return $this->hasOne(
            EmployeeFitnessProgram::class,
            'health_check_id'
        );
    }

    public function fitnessPrograms()
    {
        return $this->hasMany(
            EmployeeFitnessProgram::class,
            'health_check_id'
        );
    }
}
