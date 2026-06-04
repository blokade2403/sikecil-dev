<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeFitnessProgram extends Model
{
    use HasFactory;

    protected $table = 'employee_fitness_programs';

    protected $fillable = [
        'id',
        'health_check_id',
        'waktu_rockport',
        'nadi',
        'vo2_max',
        'status',
        'zona_nadi',
        'frekuensi',
        'durasi',
        'tipe_latihan',
    ];

    public $incrementing = false;

    protected $keyType = 'string';

    protected $casts = [
        'waktu_rockport' => 'decimal:2',
        'vo2_max' => 'decimal:2',
    ];

    /**
     * Relasi ke Health Check
     */
    public function healthCheck()
    {
        return $this->belongsTo(
            EmployeeHealthCheck::class,
            'health_check_id'
        );
    }

    /**
     * Shortcut ke Employee
     */
    public function employee()
    {
        return $this->hasOneThrough(
            Employee::class,
            EmployeeHealthCheck::class,
            'id',           // foreign key di employee_health_checks
            'id',           // foreign key di employees
            'health_check_id',
            'employee_id'
        );
    }
}
