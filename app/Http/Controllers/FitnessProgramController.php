<?php

namespace App\Http\Controllers;

use App\Models\EmployeeFitnessProgram;
use App\Models\EmployeeHealthCheck;
use App\Models\MasterBackend\SettingInput\JudulHeader;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FitnessProgramController extends Controller
{
    public function create($id)
    {
        $healthCheck = EmployeeHealthCheck::with('employee')
            ->findOrFail($id);

        return view(
            'health_checks.program_latihan',
            compact('healthCheck')
        );
    }

    public function store(Request $request)
    {
        EmployeeFitnessProgram::create([
            'id' => Str::uuid(),

            'health_check_id' => $request->health_check_id,

            'waktu_rockport' => $request->waktu_rockport,

            'nadi' => $request->nadi,

            'vo2_max' => $request->vo2_max,

            'status' => $request->status,

            'zona_nadi' => $request->zona_nadi,

            'frekuensi' => $request->frekuensi,

            'durasi' => $request->durasi,

            'tipe_latihan' => $request->tipe_latihan,
        ]);

        return redirect()
            ->route('health-checks.index')
            ->with('success', 'Program latihan berhasil dibuat');
    }

    public function downloadPdf($id)
    {
        $data = EmployeeHealthCheck::with([
            'employee.unit',
            'employee.position',
            'fitnessProgram'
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

        $pdf = Pdf::loadView(
            'health_checks.pdf_result',
            compact(
                'data',
                'judulHeader',
                'qrCode',
                'namaPetugas',
                'logoKiri',
                'logoKanan'
            )
        )->setOptions([
            'isRemoteEnabled' => true,
        ]);

        return $pdf->stream(
            'hasil-kebugaran-' . $data->employee->nama . '.pdf'
        );
    }
}
