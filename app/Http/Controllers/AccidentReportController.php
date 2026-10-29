<?php

namespace App\Http\Controllers;

use App\Models\AccidentReport;
use App\Models\Employee;
use App\Models\MasterBackend\SettingInput\JudulHeader;
use App\Models\MasterBackend\SettingUser\Unit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AccidentReportController extends Controller
{
    public function index(Request $request)
    {
        $query = AccidentReport::with([
            'employees',   // korban
            'reporter',    // pembuat laporan
            'unit'         // unit kejadian
        ]);

        // FILTER TANGGAL DARI
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        // FILTER TANGGAL SAMPAI
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        // FILTER TINGKAT CEDERA
        if ($request->filled('tingkat_cedera')) {
            $query->where('tingkat_cedera', $request->tingkat_cedera);
        }

        // FILTER TIPE
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        // AMBIL DATA
        $data = $query
            ->latest()
            ->get();

        $employees = Employee::orderBy('nama')->get();

        return view('accident.index', compact('data', 'employees'), [
            'title' => 'Halaman Laporan Kecelakaan',
            'title2' => 'Laporan Kecelakaan',
            'routePrefix' => 'accident',
        ]);
    }

    public function create() {}

    public function store(Request $request)
    {
        // dd(session()->all(), $request->all());
        $request->validate([
            'tempat' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'tipe' => 'required|in:accident,incident,near_miss',
            'uraian' => 'required|string',
            'cedera' => 'nullable|string|max:255',
            'tingkat_cedera' => 'nullable|in:ringan,berat,meninggal',
            'saksi' => 'nullable|string',
            'employee_ids' => 'nullable|array',
            'employee_ids.*' => 'exists:employees,id',
            'severity' => 'nullable|array',
            'severity.*' => 'nullable|in:ringan,berat,meninggal',
            'injury_description' => 'nullable|array',
            'injury_description.*' => 'nullable|string',
            'sumber_kecelakaan' => 'nullable|string|max:255',
            'tindak_lanjut' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto
        if ($request->hasFile('foto')) {
            $uploadDirectory = public_path('uploads/accidents');
            if (! is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($uploadDirectory, $filename);
            $fotoPath = 'uploads/accidents/' . $filename;
        } else {
            $fotoPath = null;
        }

        // dd([
        //     'auth_id' => auth()->id(),
        //     'user_unit' => auth()->user()->unit_id,
        //     'employee_unit' => auth()->user()->employee->unit_id ?? null,
        // ]);
        // Simpan laporan
        $accident = AccidentReport::create([
            'unit_id' => auth()->user()->employee->unit_id ?? null,
            'user_id' => auth()->id(),
            'reported_by' => auth()->id(),
            'tempat' => $request->tempat,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'tipe' => $request->tipe,
            'saksi' => $request->saksi,
            'cedera' => $request->cedera,
            'tingkat_cedera' => $request->tingkat_cedera,
            'uraian' => $request->uraian,
            'sumber_kecelakaan' => $request->sumber_kecelakaan,
            'tindak_lanjut' => $request->tindak_lanjut,
            'foto' => $fotoPath,
        ]);

        $employeeData = [];
        foreach ($request->input('employee_ids', []) as $employeeId) {
            $employeeData[$employeeId] = [
                'severity' => $request->input("severity.$employeeId"),
                'injury_description' => $request->input("injury_description.$employeeId"),
            ];
        }
        $accident->employees()->sync($employeeData);

        return redirect()
            ->route('accidents.index')
            ->with('success', 'Laporan berhasil disimpan');
    }

    public function destroy(string $id)
    {
        $accident = AccidentReport::findOrFail($id);

        if ($accident->foto && file_exists(public_path($accident->foto))) {
            unlink(public_path($accident->foto));
        }

        $accident->employees()->detach();
        $accident->delete();

        return redirect()->route('accidents.index')->with('success', 'Laporan berhasil dihapus');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tempat' => 'required',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'jumlah_korban' => 'required|integer',
            'tipe' => 'required',
            'cedera' => 'required',
            'tingkat_cedera' => 'required',
            'saksi' => 'required',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = AccidentReport::findOrFail($id);

        // HANDLE FOTO BARU
        if ($request->hasFile('foto')) {

            // hapus foto lama jika ada
            if ($data->foto && file_exists(public_path($data->foto))) {
                unlink(public_path($data->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/accidents'), $filename);

            $data->foto = 'uploads/accidents/' . $filename;
        }

        $data->update([
            'tempat' => $request->tempat,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'saksi' => $request->saksi,
            'jumlah_korban' => $request->jumlah_korban,
            'laki_laki' => $request->laki_laki,
            'perempuan' => $request->perempuan,
            'nama_korban' => $request->nama_korban,
            'umur' => $request->umur,
            'cedera' => $request->cedera,
            'tingkat_cedera' => $request->tingkat_cedera,
            'uraian' => $request->uraian,
            'sumber_kecelakaan' => $request->sumber_kecelakaan,
            'tipe' => $request->tipe,
            'tindak_lanjut' => $request->tindak_lanjut,
        ]);

        return redirect()->back()
            ->with('success', 'Data berhasil diperbarui');
    }

    // EXPORT PDF
    public function exportPdf($id)
    {
        $data = AccidentReport::with([
            'employees',
            'reporter',
            'unit'
        ])->findOrFail($id);

        $judulHeader = JudulHeader::latest()->first();

        $logoKiri = null;
        $logoKanan = null;

        if ($judulHeader && $judulHeader->gambar1) {
            $pathKiri = storage_path('app/' . $judulHeader->gambar1);

            if (file_exists($pathKiri)) {
                $logoKiri = 'data:image/png;base64,' . base64_encode(file_get_contents($pathKiri));
            }
        }

        if ($judulHeader && $judulHeader->gambar3) {
            $pathKanan = storage_path('app/' . $judulHeader->gambar3);

            if (file_exists($pathKanan)) {
                $logoKanan = 'data:image/png;base64,' . base64_encode(file_get_contents($pathKanan));
            }
        }

        $namaPetugas = auth()->user()->nama;

        $isiQr = urlencode(
            "Petugas: {$namaPetugas}\nTanggal: " .
                now()->format('d-m-Y H:i:s')
        );

        // QR ONLINE
        $qrCode = "https://quickchart.io/qr?text={$isiQr}&size=200";

        $mati = $data->employees()
            ->wherePivot('severity', 'meninggal')
            ->count();

        $berat = $data->employees()
            ->wherePivot('severity', 'berat')
            ->count();

        $ringan = $data->employees()
            ->wherePivot('severity', 'ringan')
            ->count();


        return Pdf::loadView('accident.pdf', compact(
            'data',
            'mati',
            'berat',
            'ringan',
            'judulHeader',
            'logoKiri',
            'logoKanan',
            'qrCode',
            'namaPetugas'
        ))->setPaper('a4', 'portrait')
            ->stream();
    }
}
