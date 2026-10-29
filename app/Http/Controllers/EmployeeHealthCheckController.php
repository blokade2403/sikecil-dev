<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeHealthCheck;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeHealthCheckController extends Controller
{

    public function index(Request $request)
    {
        preg_match('/(?:19|20)\d{2}/', (string) session('tahun_anggaran'), $sessionYearMatch);
        $sessionYear = isset($sessionYearMatch[0]) ? (int) $sessionYearMatch[0] : (int) now()->format('Y');
        $requestedYear = (string) $request->query('tahun', '');
        $selectedYear = preg_match('/^(19|20)\d{2}$/', $requestedYear)
            ? (int) $requestedYear
            : $sessionYear;

        $availableYears = EmployeeHealthCheck::query()
            ->selectRaw('YEAR(tanggal_test) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn ($year) => (int) $year)
            ->push($sessionYear)
            ->unique()
            ->sortDesc()
            ->values();

        $yearChecks = EmployeeHealthCheck::query()->whereYear('tanggal_test', $selectedYear);
        $statistik = [
            'totalCheck' => (clone $yearChecks)->count(),
            'totalPegawai' => Employee::count(),

            'giziNormal' => (clone $yearChecks)->where('klasifikasi_gizi', 'N')->count(),
            'giziKurang' => (clone $yearChecks)->whereIn('klasifikasi_gizi', ['SK', 'K'])->count(),
            'giziLebih' => (clone $yearChecks)->whereIn('klasifikasi_gizi', ['G', 'OB'])->count(),

            'fitnessBaik' => (clone $yearChecks)->where('hasil_kebugaran', 'Baik')->count(),
            'fitnessSedang' => (clone $yearChecks)->where('hasil_kebugaran', 'Sedang')->count(),
            'fitnessKurang' => (clone $yearChecks)->where('hasil_kebugaran', 'Kurang')->count(),

            'avgIMT' => round((clone $yearChecks)->avg('imt') ?? 0, 2),
            'avgVO2' => round((clone $yearChecks)->avg('vo2_max') ?? 0, 2),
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
            ->whereYear('tanggal_test', $selectedYear)
            ->latest()
            ->get();

        return view(
            'health_checks.index',
            compact('data', 'employees', 'statistik', 'availableYears', 'selectedYear'),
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
            ->route('health-checks.index', ['tahun' => \Carbon\Carbon::parse($request->tanggal_test)->year])
            ->with('success', 'Data berhasil disimpan');
    }
}
