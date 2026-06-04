<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\MasterBackend\SettingUser\Position;
use App\Models\MasterBackend\SettingUser\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $units = Unit::orderBy('nama_unit')->get();
        $positions = Position::orderBy('nama_jabatan')->get();
        $employees = Employee::with([
            'unit',
            'position'
        ])
            ->latest()
            ->get();

        return view(
            'employee.index',
            compact('employees', 'units', 'positions'),
            [
                'title' => 'Data Karyawan'
            ]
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
            'nip' => 'required',
            'nama' => 'required',
            'unit_id' => 'required',
            'position_id' => 'required',
        ]);

        Employee::create([
            'id' => Str::uuid(),
            'nip' => $request->nip,
            'nik' => $request->nik,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'unit_id' => $request->unit_id,
            'position_id' => $request->position_id,
            'status_kepegawaian' => $request->status_kepegawaian,
            'tanggal_masuk' => $request->tanggal_masuk,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'golongan_darah' => $request->golongan_darah,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('employee.index')
            ->with('success', 'Data pegawai berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->update($request->all());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();

        return back()
            ->with('success', 'Data berhasil dihapus');
    }
}
