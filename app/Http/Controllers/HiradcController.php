<?php

namespace App\Http\Controllers;

use App\Models\Hiradc;
use App\Models\MasterBackend\SettingUser\Unit;
use App\Models\MasterBackend\UserProfil\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HiradcController extends Controller
{
    public function index(Request $request)
    {
        [$selectedYear, $availableYears] = $this->yearContext($request);
        $yearQuery = Hiradc::where('tahun_anggaran', $selectedYear);
        $data = (clone $yearQuery)->with('unit')->latest()->get();
        $units = Unit::all();

        $total = $data->count();
        $low = $data->where('peringkat', 'Low')->count();
        $medium = $data->where('peringkat', 'Medium')->count();
        $high = $data->where('peringkat', 'High')->count();
        $pending = $data->whereIn('status', ['submitted', 'approved_supervisor'])->count();

        // Data per unit
        $perUnit = Unit::withCount(['hiradcs' => fn ($query) => $query->where('tahun_anggaran', $selectedYear)])->get();

        $matrix = [];

        for ($i = 1; $i <= 5; $i++) {
            for ($j = 1; $j <= 5; $j++) {
                $matrix[$i][$j] = $data
                    ->where('kemungkinan', $j)
                    ->where('keparahan', $i)
                    ->count();
            }
        }

        return view('hiradc.index', compact('data', 'matrix', 'units', 'total', 'low', 'medium', 'high', 'pending', 'perUnit', 'availableYears', 'selectedYear'), [
            'title' => 'Halaman HIRADC',
            'title2' => 'Data HIRADC',
            'routePrefix' => 'hiradc',
        ]);
    }

    public function dashboard(Request $request)
    {
        [$selectedYear] = $this->yearContext($request);
        $data = Hiradc::where('tahun_anggaran', $selectedYear)->with('unit')->latest()->get();
        $units = Unit::all();
        $total = $data->count();

        $low = $data->where('peringkat', 'Low')->count();
        $medium = $data->where('peringkat', 'Medium')->count();
        $high = $data->where('peringkat', 'High')->count();

        $pending = $data->whereIn('status', ['submitted', 'approved_supervisor'])->count();

        // Data per unit
        $perUnit = Unit::withCount(['hiradcs' => fn ($query) => $query->where('tahun_anggaran', $selectedYear)])->get();
        return view('hiradc.dashboard', compact('units', 'total', 'low', 'medium', 'high', 'pending', 'perUnit'), [
            'title_header' => 'Dashboard HIRADC',
            'title2' => 'Dashboard HIRADC',
            'routePrefix' => 'hiradc',
        ]);
    }

    public function create()
    {
        $units = Unit::all();
        return view('hiradc.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_anggaran' => 'required|integer|digits:4',
            'unit_id' => 'required',
            'aktivitas' => 'required',
            'bahaya' => 'required',
            'pengendalian' => 'required',
            'kemungkinan' => 'required|integer|min:1|max:5',
            'keparahan' => 'required|integer|min:1|max:5',
        ]);

        $score = $request->kemungkinan * $request->keparahan;

        // menentukan peringkat
        if ($score <= 5) {
            $peringkat = 'Low';
        } elseif ($score <= 15) {
            $peringkat = 'Medium';
        } else {
            $peringkat = 'High';
        }

        Hiradc::create([
            'tahun_anggaran' => $request->tahun_anggaran,
            'unit_id' => $request->unit_id,
            'aktivitas' => $request->aktivitas,
            'bahaya' => $request->bahaya,
            'pengendalian' => $request->pengendalian,
            'kemungkinan' => $request->kemungkinan,
            'keparahan' => $request->keparahan,
            'score' => $score,
            'peringkat' => $peringkat,
        ]);

        return redirect()
            ->route('hiradc.index', ['tahun' => $request->tahun_anggaran])
            ->with('success', 'Data berhasil disimpan');
    }

    public function matrix(Request $request)
    {
        [$selectedYear] = $this->yearContext($request);
        $data = Hiradc::where('tahun_anggaran', $selectedYear)->get();

        $matrix = [];

        for ($i = 1; $i <= 5; $i++) {
            for ($j = 1; $j <= 5; $j++) {
                $matrix[$i][$j] = $data
                    ->where('kemungkinan', $j)
                    ->where('keparahan', $i)
                    ->count();
            }
        }

        return view('hiradc.matrix', compact('matrix'));
    }

    public function submit($id)
    {
        $hiradc = Hiradc::findOrFail($id);
        $hiradc->update(['status' => 'submitted']);

        return back();
    }

    public function approve($id)
    {
        $user = User::all();
        $hiradc = Hiradc::findOrFail($id);
        /** @var User $user */
        $user = Auth::user();

        // ADMIN bisa approve langsung final
        if ($user->hasRole('Admin')) {
            $hiradc->update([
                'status' => 'approved_k3',
                'approved_k3_by' => $user->id
            ]);
        }

        // SUPERVISOR approve tahap 1
        elseif ($user->hasRole('Supervisor')) {

            if ($hiradc->status != 'submitted') {
                return back()->with('error', 'Belum bisa di-approve supervisor');
            }

            $hiradc->update([
                'status' => 'approved_supervisor',
                'approved_supervisor_by' => $user->id
            ]);
        }

        // K3 approve final
        elseif ($user->hasRole('K3')) {

            if ($hiradc->status != 'approved_supervisor') {
                return back()->with('error', 'Harus disetujui supervisor dulu');
            }

            $hiradc->update([
                'status' => 'approved_k3',
                'approved_k3_by' => $user->id
            ]);
        }

        return back()->with('success', 'Approval berhasil');
    }

    public function reject($id)
    {
        Hiradc::findOrFail($id)->update([
            'status' => 'rejected'
        ]);

        return back();
    }

    public function exportPdf(Request $request)
    {
        [$selectedYear] = $this->yearContext($request);
        $data = Hiradc::where('tahun_anggaran', $selectedYear)->with('unit')->get();

        $pdf = Pdf::loadView('hiradc.pdf', compact('data', 'selectedYear'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan-hiradc-' . $selectedYear . '.pdf');
    }

    private function yearContext(Request $request): array
    {
        preg_match('/(?:19|20)\\d{2}/', (string) session('tahun_anggaran'), $sessionYearMatch);
        $sessionYear = isset($sessionYearMatch[0]) ? (int) $sessionYearMatch[0] : (int) now()->format('Y');
        $requestedYear = (string) $request->query('tahun', '');
        $selectedYear = preg_match('/^(19|20)\\d{2}$/', $requestedYear)
            ? (int) $requestedYear
            : $sessionYear;

        $availableYears = Hiradc::query()
            ->whereNotNull('tahun_anggaran')
            ->select('tahun_anggaran')
            ->distinct()
            ->orderByDesc('tahun_anggaran')
            ->pluck('tahun_anggaran')
            ->map(fn ($year) => (int) $year)
            ->push($sessionYear)
            ->unique()
            ->sortDesc()
            ->values();

        return [$selectedYear, $availableYears];
    }
}
