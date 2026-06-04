<!DOCTYPE html>
<html>

<head>
    <title>Laporan Kesehatan Pegawai</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            line-height: 1.5;
            margin: 30px;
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

        .paragraph {
            text-align: justify;
            margin-bottom: 12px;
            text-indent: 35px;
        }

        /* DATA PEGAWAI */
        .table-data {
            width: 88%;
            margin-left: 65px;
            margin-top: 15px;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .table-data td {
            padding: 4px 2px;
            vertical-align: top;
            font-size: 11px;
        }

        .label {
            width: 32%;
        }

        .separator {
            width: 3%;
        }

        .value {
            width: 65%;
        }

        .hasil-box {
            border: 1px solid #000;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .ttd {
            width: 100%;
            margin-top: 60px;
        }

        .ttd td {
            text-align: center;
            vertical-align: top;
        }
    </style>
</head>

<body>

    {{-- KOP SURAT --}}
    {{-- KOP SURAT --}}
    <div class="kop">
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


    {{-- NARASI PEMBUKA --}}
    <h3 style="text-align: center; margin-bottom: 5px;">
        LAPORAN HASIL PEMERIKSAAN KESEHATAN PEGAWAI
    </h3>
    <div class="paragraph">
        Telah dilakukan pemeriksaan kesehatan pegawai pada tanggal
        <strong>
            {{ \Carbon\Carbon::parse($data->tanggal_test)->translatedFormat('d F Y') }}
        </strong>,
        dengan sebagai berikut :
    </div>

    <table class="table-data">

        <tr>
            <td class="label">Nama Pegawai</td>
            <td class="separator">:</td>
            <td class="value">{{ $data->employee->nama }}</td>
        </tr>

        <tr>
            <td class="label">Unit Kerja</td>
            <td class="separator">:</td>
            <td class="value">{{ $data->employee->unit->nama_unit ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label">Nomor Induk Pegawai</td>
            <td class="separator">:</td>
            <td class="value">{{ $data->employee->nip ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label">Umur</td>
            <td class="separator">:</td>
            <td class="value">{{ $data->umur }} Tahun</td>
        </tr>

        <tr>
            <td class="label">Tinggi Badan</td>
            <td class="separator">:</td>
            <td class="value">{{ $data->tinggi_badan ?? '-' }} cm</td>
        </tr>

        <tr>
            <td class="label">Berat Badan</td>
            <td class="separator">:</td>
            <td class="value">{{ $data->berat_badan ?? '-' }} kg</td>
        </tr>

        <tr>
            <td class="label">Indeks Massa Tubuh (IMT)</td>
            <td class="separator">:</td>
            <td class="value">{{ round($data->imt ?? 0, 2) }}</td>
        </tr>

        <tr>
            <td class="label">Kategori IMT</td>
            <td class="separator">:</td>
            <td class="value">{{ $data->klasifikasi_gizi ?? '-' }}</td>
        </tr>

        <tr>
            <td class="label">VO2 Max</td>
            <td class="separator">:</td>
            <td class="value">{{ round($data->fitnessProgram->vo2_max ?? 0, 2) }}</td>
        </tr>

        <tr>
            <td class="label">Denyut Nadi</td>
            <td class="separator">:</td>
            <td class="value">{{ $data->fitnessProgram->denyut_nadi ?? '-' }} bpm</td>
        </tr>

    </table>

    {{-- NARASI HASIL --}}

    <div class="paragraph">
        Berdasarkan hasil pemeriksaan kesehatan yang telah dilakukan,
        pegawai tersebut memperoleh hasil kebugaran dengan kategori
        <strong>
            "{{ $data->fitnessProgram->status ?? '-' }}"
        </strong>. Dari hasil kebugaran tersebut direkomendasikan program latihan fisik dengan frekuensi :
        <strong>{{ $data->fitnessProgram->frekuensi ?? '-' }} </strong>, tipe latihan :
        <strong>{{ $data->fitnessProgram->tipe_latihan ?? '-' }}</strong>.
    </div>

    <div class="paragraph">
        Hasil pemeriksaan kesehatan ini dapat digunakan sebagai bahan evaluasi
        kondisi kesehatan pegawai serta sebagai dasar dalam penyusunan program
        latihan fisik dan peningkatan kebugaran pegawai di lingkungan rumah sakit.
    </div>

    <div class="paragraph">
        Dengan adanya pemeriksaan kesehatan ini diharapkan pegawai dapat
        meningkatkan pola hidup sehat, menjaga kebugaran jasmani,
        serta mengikuti program latihan fisik secara rutin sesuai
        rekomendasi yang diberikan.
    </div>


    {{-- TTD --}}
    <table class="ttd">
        <tr>
            <td width="60%"></td>

            <td>
                Jakarta,
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}

                <br>
                Petugas Pemeriksa
                <br><br>

                <img src="{{ $qrCode }}" width="90">

                <br><br>

                <strong>{{ $namaPetugas }}</strong>
            </td>
        </tr>
    </table>

</body>

</html>
