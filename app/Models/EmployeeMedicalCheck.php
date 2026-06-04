<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeMedicalCheck extends Model
{
    use HasFactory;

    protected $table = 'employee_medical_checks';

    protected $fillable = [
        'id',
        'employee_id',
        'tanggal_pemeriksaan',
        'jenis_pemeriksaan',
        'tinggi_badan',
        'berat_badan',
        'tekanan_darah_sistolik',
        'tekanan_darah_diastolik',
        'gula_darah',
        'kolesterol',
        'asam_urat',
        'hasil_pemeriksaan',
        'status_kesehatan',
        'rekomendasi',
        'dokter_pemeriksa'
    ];

    public $incrementing = false;

    protected $keyType = 'string';

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
