<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeHealthCheck;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeHealthCheckController extends Controller
{

    public function index()
    {
        $statistik = [
            'totalCheck' => EmployeeHealthCheck::count(),
            'totalPegawai' => Employee::count(),

            'giziNormal' => EmployeeHealthCheck::where('klasifikasi_gizi', 'N')->count(),
            'giziKurang' => EmployeeHealthCheck::whereIn('klasifikasi_gizi', ['SK', 'K'])->count(),
            'giziLebih' => EmployeeHealthCheck::whereIn('klasifikasi_gizi', ['G', 'OB'])->count(),

            'fitnessBaik' => EmployeeHealthCheck::where('hasil_kebugaran', 'Baik')->count(),
            'fitnessSedang' => EmployeeHealthCheck::where('hasil_kebugaran', 'Sedang')->count(),
            'fitnessKurang' => EmployeeHealthCheck::where('hasil_kebugaran', 'Kurang')->count(),

            'avgIMT' => round(EmployeeHealthCheck::avg('imt'), 2),
            'avgVO2' => round(EmployeeHealthCheck::avg('vo2_max'), 2),
        ];

        $employees = Employee::with([
            'unit',
            'position'
        ])
            ->orderBy('nama')
            ->get();


        $data = EmployeeHealthCheck::with([
            'employee.unit',
            'fitnessProgram'
        ])
            ->latest()
            ->get();

        return view(
            'health_checks.index',
            compact('data', 'employees', 'statistik'),
            [
                'title' => 'Health Check Employee',
            ]
        );
    }


    public function show($id)
    {
        $healthCheck = EmployeeHealthCheck::with([
            'employee.unit',
            'employee.position',
            'fitnessProgram'
        ])->findOrFail($id);

        return view(
            'health_checks.show',
            [
                'title' => 'Detail Health Check',
                'healthCheck' => $healthCheck
            ]
        );
    }

    public function store(Request $request)
    {
        $tbMeter = $request->tinggi_badan / 100;

        $imt = round(
            $request->berat_badan /
                ($tbMeter * $tbMeter),
            2
        );

        // Klasifikasi Gizi

        if ($imt < 17) {
            $kategori = 'SK';
        } elseif ($imt < 18.5) {
            $kategori = 'K';
        } elseif ($imt <= 25) {
            $kategori = 'N';
        } elseif ($imt <= 27) {
            $kategori = 'G';
        } else {
            $kategori = 'OB';
        }

        EmployeeHealthCheck::create([
            'id' => Str::uuid(),
            'employee_id' => $request->employee_id,
            'tanggal_test' => $request->tanggal_test,
            'umur' => $request->umur,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'imt' => $imt,
            'klasifikasi_gizi' => $kategori,
            'metode' => $request->metode,
            'waktu_tempuh' => $request->waktu_tempuh,
            'vo2_max' => $request->vo2_max,
            'hasil_kebugaran' => $request->hasil_kebugaran,
            'frekuensi_latihan' => $request->frekuensi_latihan,
            'denyut_nadi' => $request->denyut_nadi,
            'lama_latihan' => $request->lama_latihan,
            'tipe_latihan' => $request->tipe_latihan,
        ]);

        return redirect()
            ->route('health-checks.index')
            ->with('success', 'Data berhasil disimpan');
    }
}
