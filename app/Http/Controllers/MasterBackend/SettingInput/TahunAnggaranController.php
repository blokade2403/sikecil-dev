<?php

namespace App\Http\Controllers\MasterBackend\SettingInput;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MasterBackend\SettingInput\TahunAnggaran;

class TahunAnggaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahun_anggarans = TahunAnggaran::query()
            ->orderByDesc('nama_tahun_anggaran')
            ->get();
        return view(
            'master_backend.setting_input.tahun_anggaran.index',
            compact('tahun_anggarans'),
            [
                'title' => 'Halaman Tahun Anggaran',
                'title2' => 'Tahun Anggaran',
                'routePrefix' => 'tahun_anggarans',
            ],
        );
    }

    public function create()
    {
        return redirect()->route('tahun_anggarans.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tahun_anggaran' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        TahunAnggaran::create($validated);

        return redirect()
            ->route('tahun_anggarans.index')
            ->with('success', 'Tahun anggaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TahunAnggaran $TahunAnggaran)
    {
        return redirect()->route('tahun_anggarans.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TahunAnggaran $TahunAnggaran)
    {
        return redirect()->route('tahun_anggarans.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TahunAnggaran $TahunAnggaran)
    {
        $validated = $request->validate([
            'nama_tahun_anggaran' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $TahunAnggaran->update($validated);
        return redirect()
            ->route('tahun_anggarans.index')
            ->with('success', 'Tahun anggaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TahunAnggaran $TahunAnggaran)
    {
        $TahunAnggaran->delete();

        return redirect()
            ->route('tahun_anggarans.index')
            ->with('success', 'Tahun Anggaran deleted successfully.');
    }
}
