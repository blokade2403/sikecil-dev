<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Kecelakaan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            border-bottom: 1px solid rgb(255, 255, 255);
            font-size: 12px;
        }

        .kop {
            width: 100%;
            border-bottom: 1px solid black;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .kop table {
            width: 100%;
        }

        .kop img {
            width: 80px;
        }

        .judul {
            text-align: center;
        }

        .judul h2,
        .judul h3,
        .judul p {
            margin: 2px;
        }

        .judul-laporan {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 25px;
            text-decoration: underline;
            font-size: 14px;
        }

        h3 {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
            vertical-align: top;
        }

        .section-title {
            background-color: #eaeaea;
            font-weight: bold;
        }

        .no-border td {
            border: none;
        }

        .signature {
            width: 100%;
            margin-top: 20px;
            text-align: right;
        }
    </style>
</head>

<body>

    {{-- KOP RS --}}
    <div>
        <table width="100%">
            <tr>

                {{-- LOGO KIRI --}}
                <td width="15%" align="left">
                    @if ($logoKiri)
                        <img src="{{ $logoKiri }}" style="width:100px;">
                    @endif

                </td>

                {{-- TENGAH --}}
                <td width="70%" align="center">
                    <div style="font-size:14px; font-weight:bold;">
                        {{ $judulHeader->header1 ?? '-' }}
                    </div>
                    <div style="font-size:14px; font-weight:bold;">
                        {{ $judulHeader->header4 ?? '-' }}
                    </div>
                    <div style="font-size:16px; font-weight:bold;">
                        {{ strtoupper($judulHeader->nama_rs ?? '-') }}
                    </div>
                    <div style="font-size:12px;">
                        {{ $judulHeader->alamat_rs ?? '-' }}
                    </div>
                </td>
                {{-- 
                <td width="50%" align="center">
                    <div style="font-size:16px; font-weight:bold;">
                        LAPORAN HASIL PEMERIKSAAN KESEHATAN PEGAWAI
                    </div>
                </td> --}}

                {{-- LOGO KANAN --}}
                <td width="15%" align="Right">
                    @if ($logoKanan)
                        <img src="{{ $logoKanan }}" style="width:60px;">
                    @endif
                </td>


        </table>

    </div>

    <h3 style="text-align: center; margin-bottom: 5px;">
        LAPORAN KECELAKAAN INSIDEN DAN KETIDAKSESUAIAN
    </h3>

    {{-- I. INFORMASI --}}
    <table>
        <tr class="section-title">
            <td colspan="2">I. INFORMASI KEJADIAN</td>
        </tr>
        <tr>
            <td width="30%">Unit</td>
            <td>{{ $data->unit->nama_unit ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tempat</td>
            <td>{{ $data->tempat }}</td>
        </tr>
        <tr>
            <td>Tanggal / Jam</td>
            <td>{{ $data->tanggal }} / {{ $data->jam }}</td>
        </tr>
        <tr>
            <td>Pelapor</td>
            <td>{{ $data->reporter->name ?? '-' }}</td>
        </tr>
    </table>

    {{-- II. DATA KORBAN --}}
    {{-- II. DATA KORBAN --}}
    <table>
        <tr class="section-title">
            <td colspan="4">II. DATA KORBAN</td>
        </tr>

        <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Tingkat Cedera</th>
            <th>Keterangan Cedera</th>
        </tr>

        @forelse($data->employees as $emp)
            <tr>
                <td>{{ $emp->nama }}</td>

                {{-- AMBIL LANGSUNG DARI TABEL EMPLOYEES --}}
                <td>
                    {{ $emp->umur ?? '-' }}
                </td>

                <td>
                    {{ ucfirst($emp->pivot->severity ?? '-') }}
                </td>

                <td>
                    {{ $emp->pivot->injury_description ?? '-' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" align="center">
                    Tidak ada korban
                </td>
            </tr>
        @endforelse
    </table>

    <table>
        <tr class="section-title">
            <td colspan="2">REKAP AKIBAT KEJADIAN</td>
        </tr>

        <tr>
            <td>Meninggal</td>
            <td>{{ $mati }} Orang</td>
        </tr>

        <tr>
            <td>Luka Berat</td>
            <td>{{ $berat }} Orang</td>
        </tr>

        <tr>
            <td>Luka Ringan</td>
            <td>{{ $ringan }} Orang</td>
        </tr>

        <tr>
            <td><strong>Total Korban</strong></td>
            <td>
                <strong>
                    {{ $mati + $berat + $ringan }} Orang
                </strong>
            </td>
        </tr>
    </table>

    {{-- III --}}
    <table>
        <tr class="section-title">
            <td>III. URAIAN TERJADINYA KEJADIAN</td>
        </tr>
        <tr>
            <td>{{ $data->uraian }}</td>
        </tr>
    </table>

    {{-- IV --}}
    <table>
        <tr class="section-title">
            <td>IV. SUMBER KEJADIAN</td>
        </tr>
        <tr>
            <td>{{ $data->sumber_kecelakaan ?? '-' }}</td>
        </tr>
    </table>

    {{-- V --}}
    <table>
        <tr class="section-title">
            <td>V. TIPE KEJADIAN</td>
        </tr>
        <tr>
            <td>{{ strtoupper($data->tipe) }}</td>
        </tr>
    </table>

    {{-- VI --}}
    <table>
        <tr class="section-title">
            <td>VI. TINDAK LANJUT</td>
        </tr>
        <tr>
            <td>{{ $data->tindak_lanjut ?? '-' }}</td>
        </tr>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="signature">
        <p>
            Jakarta,  {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }} <br><img src="{{ $qrCode }}" width="70"><br>
            ____________________<br>
            {{ $namaPetugas }}
        </p>
    </div>

</body>

</html>
