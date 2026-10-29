<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Apar;
use App\Models\Employee;
use App\Models\EmployeeHealthCheck;
use App\Models\Hiradc;
use App\Models\MasterBackend\SettingInput\Anggaran;
use App\Models\MasterBackend\SettingRkbu\Program;
use App\Models\MasterBackend\SettingRkbu\Rkbu;
use App\Models\MasterBackend\SettingUser\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index(Request $request)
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

        $query = EmployeeHealthCheck::with('employee.unit');

        // Filter Unit
        if ($request->filled('unit_id')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('unit_id', $request->unit_id);
            });
        }

        // Filter Tanggal
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal_test', [
                $request->from,
                $request->to
            ]);
        }

        $data = $query->get();

        $totalCheck = $data->count();

        $latest = EmployeeHealthCheck::with('employee.unit')
            ->latest('tanggal_test')
            ->take(5)
            ->get();

        // Statistik Kebugaran
        $fitnessStats = $data
            ->groupBy('hasil_kebugaran')
            ->map(function ($items, $label) {
                return [
                    'label' => $label,
                    'total' => $items->count()
                ];
            })
            ->values();

        // Statistik IMT
        $imtStats = [
            [
                'label' => 'Kurus',
                'total' => $data->where('imt', '<', 18.5)->count()
            ],
            [
                'label' => 'Normal',
                'total' => $data->filter(fn($x) => $x->imt >= 18.5 && $x->imt < 25)->count()
            ],
            [
                'label' => 'Overweight',
                'total' => $data->filter(fn($x) => $x->imt >= 25 && $x->imt < 30)->count()
            ],
            [
                'label' => 'Obesitas',
                'total' => $data->where('imt', '>=', 30)->count()
            ],
        ];

        $avgVo2 = round($data->avg('vo2_max'), 2);

        $ranking = $data
            ->sortByDesc('vo2_max')
            ->take(5);

        $obesitas = $data->filter(function ($item) {
            return $item->imt >= 30;
        });

        $query = Apar::query();

        $apars = $query->latest()->get();

        // SUMMARY
        $totalApar = $apars->count();

        $totalBaik = $apars
            ->where('kondisi', 'Baik')
            ->count();

        $totalRusak = $apars
            ->where('kondisi', 'Rusak')
            ->count();

        $totalHabis = $apars
            ->where('kondisi', 'Habis')
            ->count();

        // $data = Hiradc::with('unit')->latest()->get();
        // $units = Unit::all();
        $total = Hiradc::count();

        $low = Hiradc::where('peringkat', 'Low')->count();
        $medium = Hiradc::where('peringkat', 'Medium')->count();
        $high = Hiradc::where('peringkat', 'High')->count();

        $pending = Hiradc::whereIn('status', ['submitted', 'approved_supervisor'])->count();

        $units = Unit::all();

        return view('dashboard.dashboard_index', compact(
            'data',
            'imtStats',
            'fitnessStats',
            'avgVo2',
            'ranking',
            'obesitas',
            'units',
            'totalCheck',
            'latest',
            'statistik',
            'totalApar',
            'totalBaik',
            'totalRusak',
            'totalHabis',
            'apars',
            'total',
            'low',
            'medium',
            'high',
            'pending'
        ));
    }
}
