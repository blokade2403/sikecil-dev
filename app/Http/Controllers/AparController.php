<?php

namespace App\Http\Controllers;

use App\Models\Apar;
use Illuminate\Http\Request;

class AparController extends Controller
{
    public function index(Request $request)
    {
        preg_match('/(?:19|20)\d{2}/', (string) session('tahun_anggaran'), $sessionYearMatch);
        $sessionYear = isset($sessionYearMatch[0]) ? (int) $sessionYearMatch[0] : (int) now()->format('Y');

        $query = Apar::with([
            'checks' => function ($checks) use ($sessionYear) {
                $checks->where('tahun_anggaran', $sessionYear)
                    ->with('user')
                    ->latest();
            },
        ]);

        // FILTER
        if ($request->filled('lokasi')) {
            $query->where('lokasi', 'like', '%' . $request->lokasi . '%');
        }

        if ($request->filled('ukuran')) {
            $query->where('ukuran', $request->ukuran);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('expire_date')) {
            $query->whereDate('expire_date', $request->expire_date);
        }

        if ($request->filled('jenis_apar')) {
            $query->where('jenis_apar', $request->jenis_apar);
        }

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

        return view('apar.index', compact(
            'apars',
            'totalApar',
            'totalBaik',
            'totalRusak',
            'totalHabis',
            'sessionYear'
        ), [
            'title' => 'Halaman Data APAR',
            'title2' => 'APAR',
            'routePrefix' => 'apar',
        ]);
    }

    public function create()
    {
        return view('apar.create');
    }

    public function store(Request $request)
    {
        $apar = Apar::create([
            'kode_qr' => uniqid(),
            'jenis_apar' => $request->jenis_apar,
            'lokasi' => $request->lokasi,
            'ukuran' => $request->ukuran,
            'kondisi' => $request->kondisi,
            'expire_date' => $request->expire_date
        ]);

        return redirect()->route('apar.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $apar = Apar::findOrFail($id);

        $apar->update([
            'jenis_apar' => $request->jenis_apar,
            'lokasi' => $request->lokasi,
            'ukuran' => $request->ukuran,
            'kondisi' => $request->kondisi,
            'expire_date' => $request->expire_date,
        ]);

        return redirect()
            ->route('apar.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $apar = Apar::findOrFail($id);

        $apar->delete();

        return redirect()
            ->route('apar.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function show($id)
    {
        $apar = Apar::with('checks')->findOrFail($id);

        // generate QR
        $qr = 'https://quickchart.io/qr?text=' . urlencode($apar->qr_url) . '&size=200';

        return view('apar.show', compact('apar', 'qr'));
    }

    // halaman hasil scan QR
    public function detailQR($kode)
    {
        $apar = Apar::where('kode_qr', $kode)->firstOrFail();
        preg_match('/(?:19|20)\\d{2}/', (string) session('tahun_anggaran'), $sessionYearMatch);
        $sessionYear = isset($sessionYearMatch[0]) ? (int) $sessionYearMatch[0] : (int) now()->format('Y');
        $latestCheck = $apar->checks()
            ->where('tahun_anggaran', $sessionYear)
            ->with('user')
            ->latest()
            ->first();

        return view('apar.detail', compact('apar', 'sessionYear', 'latestCheck'));
    }
}
