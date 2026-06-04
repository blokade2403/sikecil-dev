<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeMedicalCheck;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeMedicalCheckController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = EmployeeMedicalCheck::with('employee')
            ->latest()
            ->get();

        $employees = Employee::orderBy('nama')->get();

        return view(
            'employee_medical_checks.index',
            compact('data', 'employees')
        );
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'tanggal_pemeriksaan' => 'required',
            'jenis_pemeriksaan' => 'required',
            'status_kesehatan' => 'required'
        ]);

        EmployeeMedicalCheck::create([
            'id' => Str::uuid(),
            'employee_id' => $request->employee_id,
            'tanggal_pemeriksaan' => $request->tanggal_pemeriksaan,
            'jenis_pemeriksaan' => $request->jenis_pemeriksaan,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'tekanan_darah_sistolik' => $request->tekanan_darah_sistolik,
            'tekanan_darah_diastolik' => $request->tekanan_darah_diastolik,
            'gula_darah' => $request->gula_darah,
            'kolesterol' => $request->kolesterol,
            'asam_urat' => $request->asam_urat,
            'hasil_pemeriksaan' => $request->hasil_pemeriksaan,
            'status_kesehatan' => $request->status_kesehatan,
            'rekomendasi' => $request->rekomendasi,
        ]);

        return redirect()
            ->route('employee-medical-checks.index')
            ->with('success', 'Data berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
