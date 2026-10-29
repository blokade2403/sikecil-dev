<?php

namespace App\Http\Controllers;

use App\Models\Apar;
use App\Models\AparCheck;
use Illuminate\Http\Request;

class AparCheckController extends Controller
{
    public function create($apar_id)
    {
        $apar = Apar::findOrFail($apar_id);
        preg_match('/(?:19|20)\\d{2}/', (string) session('tahun_anggaran'), $sessionYearMatch);
        $sessionYear = isset($sessionYearMatch[0]) ? (int) $sessionYearMatch[0] : (int) now()->format('Y');
        return view('apar_check.create', compact('apar', 'sessionYear'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'apar_id' => 'required|exists:apars,id',
            'selang' => 'required|boolean',
            'pengunci' => 'required|boolean',
            'isi_tabung' => 'required|boolean',
            'kondisi_fisik' => 'required|boolean',
            'catatan' => 'nullable|string|max:2000',
        ]);

        preg_match('/(?:19|20)\\d{2}/', (string) session('tahun_anggaran'), $sessionYearMatch);
        $sessionYear = isset($sessionYearMatch[0]) ? (int) $sessionYearMatch[0] : (int) now()->format('Y');

        AparCheck::create([
            'apar_id' => $request->apar_id,
            'user_id' => auth()->id(),
            'tahun_anggaran' => $sessionYear,
            'selang' => $request->selang,
            'pengunci' => $request->pengunci,
            'isi_tabung' => $request->isi_tabung,
            'kondisi_fisik' => $request->kondisi_fisik,
            'catatan' => $request->catatan,
        ]);

        $apar = Apar::findOrFail($validated['apar_id']);

        return redirect()
            ->route('apar.detail.qr', $apar->kode_qr)
            ->with('success', 'Checklist APAR berhasil disimpan.');
    }
}
