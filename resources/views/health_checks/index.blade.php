@extends('layouts.main')
@section('content')
    <style>
        .health-checks-page .standard-page-hero { align-items: flex-start; gap: 1.5rem; padding: 1.5rem; }
        .health-checks-page .health-brand {
            width: 76px; height: 76px; flex: 0 0 76px; margin: 0 !important;
            border-radius: 14px; background: rgba(255,255,255,.12) !important;
        }
        .health-checks-page .health-brand img { width: 68px; height: 68px; object-fit: contain; }
        .health-checks-page .standard-page-hero > .flex-grow-1 { min-width: 0; width: calc(100% - 100px); }
        .health-checks-page .standard-page-hero > .flex-grow-1 > .d-flex.justify-content-start,
        .health-checks-page .standard-page-hero .row { width: 100%; }
        .health-checks-page .health-stat-card { border: 1px solid rgba(255,255,255,.55); border-radius: 14px; }
        .health-checks-page .health-table-card { border: 1px solid #edf0f4; border-radius: 16px; overflow: hidden; }
        .health-checks-page .health-table thead th {
            padding-top: 15px; padding-bottom: 15px; border-bottom: 1px solid #edf0f4;
            background: #f8fafc; color: #697586; font-size: 11px; font-weight: 700;
            letter-spacing: .05em; text-transform: uppercase; white-space: nowrap;
        }
        .health-checks-page .health-table tbody td { padding-top: 16px; padding-bottom: 16px; vertical-align: middle; }
        @media (max-width: 767.98px) {
            .health-checks-page .standard-page-hero { display: block !important; padding: 1rem; }
            .health-checks-page .health-brand { margin-bottom: 1rem !important; }
            .health-checks-page .standard-page-hero > .flex-grow-1 { width: 100%; }
        }
    </style>
    <div class="health-checks-page">
        <div class="standard-page-hero d-flex flex-wrap flex-sm-nowrap mb-6">
                        <div class="health-brand d-flex flex-center flex-shrink-0">
                            <img src="{{ asset('assets/media/svg/brand-logos/Logo_kotak.png') }}" alt="Logo Sikecil">
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center mb-1">
                                        <h1 class="text-gray-800 fw-bolder fs-2x me-3 mb-0">{{ $title }}</h1>
                                        <span class="badge badge-light-warning me-auto">TAHUN {{ $selectedYear }}</span>
                                    </div>
                                    <div class="d-flex flex-wrap fw-bold mb-4 fs-5 text-gray-400">Ringkasan kondisi kesehatan dan kebugaran pegawai</div>
                                </div>
                                <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
                                    <form action="{{ route('health-checks.index') }}" method="GET"
                                        class="d-flex align-items-center gap-2">
                                        <label for="filter_tahun" class="text-white fw-bold mb-0">Tahun</label>
                                        <select id="filter_tahun" name="tahun" class="form-select form-select-solid"
                                            style="min-width:120px" aria-label="Filter tahun pemeriksaan"
                                            onchange="this.form.submit()">
                                            @foreach ($availableYears as $year)
                                                <option value="{{ $year }}" @selected($year === $selectedYear)>{{ $year }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                    <a href="#kt_modal_new_target" class="btn btn-light-primary fw-bold px-5 py-3" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_new_target">Tambah Data</a>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-start">
                                <div class="row g-4 mt-0">

                                    <!-- Total Check -->
                                    <div class="col-xl-3 col-md-6">
                                            <div class="health-stat-card card card-flush h-100 bg-light-primary hover-elevate-up shadow-sm">
                                            <div class="card-body d-flex align-items-center">
                                                <div class="symbol symbol-60px me-5">
                                                    <span class="symbol-label bg-primary">
                                                        <i class="fas fa-notes-medical text-white fs-2"></i>
                                                    </span>
                                                </div>

                                                <div>
                                                    <div class="fs-2hx fw-bold text-primary">
                                                        {{ $statistik['totalCheck'] }}
                                                    </div>
                                                    <div class="fw-semibold text-gray-600">
                                                        Total Check
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Gizi Normal -->
                                    <div class="col-xl-3 col-md-6">
                                        <div class="health-stat-card card card-flush h-100 bg-light-success hover-elevate-up shadow-sm">
                                            <div class="card-body d-flex align-items-center">
                                                <div class="symbol symbol-60px me-5">
                                                    <span class="symbol-label bg-success">
                                                        <i class="fas fa-heartbeat text-white fs-2"></i>
                                                    </span>
                                                </div>

                                                <div>
                                                    <div class="fs-2hx fw-bold text-success">
                                                        {{ $statistik['giziNormal'] }}
                                                    </div>
                                                    <div class="fw-semibold text-gray-600">
                                                        Gizi Normal
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Rata IMT -->
                                    <div class="col-xl-3 col-md-6">
                                        <div class="health-stat-card card card-flush h-100 bg-light-warning hover-elevate-up shadow-sm">
                                            <div class="card-body d-flex align-items-center">
                                                <div class="symbol symbol-60px me-5">
                                                    <span class="symbol-label bg-warning">
                                                        <i class="fas fa-weight text-white fs-2"></i>
                                                    </span>
                                                </div>

                                                <div>
                                                    <div class="fs-2hx fw-bold text-warning">
                                                        {{ number_format($statistik['avgIMT'], 1) }}
                                                    </div>
                                                    <div class="fw-semibold text-gray-600">
                                                        Rata-rata IMT
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- VO2 Max -->
                                    <div class="col-xl-3 col-md-6">
                                        <div class="health-stat-card card card-flush h-100 bg-light-info hover-elevate-up shadow-sm">
                                            <div class="card-body d-flex align-items-center">
                                                <div class="symbol symbol-60px me-5">
                                                    <span class="symbol-label bg-info">
                                                        <i class="fas fa-lungs text-white fs-2"></i>
                                                    </span>
                                                </div>

                                                <div>
                                                    <div class="fs-2hx fw-bold text-info">
                                                        {{ number_format($statistik['avgVO2'], 1) }}
                                                    </div>
                                                    <div class="fw-semibold text-gray-600">
                                                        Rata-rata VO₂ Max
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>




                            </div>
                        </div>
                    </div>
        </div>
        @include('health_checks.modal_add')
    <div class="row gy-5 g-xl-8">
        <div class="col-xl-12">
            <div class="health-table-card card card-xl-stretch mb-5 mb-xl-8">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bolder fs-3 mb-1">Riwayat Pemeriksaan Kesehatan</span>
                    </h3>
                </div>
                <div class="card-body">
                    @include('components.partials.table.showentrysearch')
                    <div class="table-responsive">
                        <table id="kt_customers_table"
                            class="health-table table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4"
                            style="min-width:1200px">
                            <thead>
                                <tr class="fw-bolder text-muted">
                                    <th class="w-25px">
                                        <div class="form-check form-check-sm form-check-custom form-check-solid">
                                            <input class="form-check-input" type="checkbox" value="1"
                                                data-kt-check="true" data-kt-check-target=".widget-9-check" />
                                        </div>
                                    </th>
                                    <th class="min-w-20px">No.</th>
                                    <th class="min-w-150px">Nama Pegawai</th>
                                    <th class="min-w-120px">Unit</th>
                                    <th class="min-w-120px">IMT</th>
                                    <th class="min-w-120px">Kategori</th>
                                    <th class="min-w-120px">VO₂ Max</th>
                                    <th class="min-w-120px">Hasil Kebugaran</th>
                                    <th class="min-w-100px text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($data as $item)
                                    <tr>
                                        <td>
                                            <div class="form-check form-check-sm form-check-custom form-check-solid">
                                                <input class="form-check-input widget-9-check" type="checkbox"
                                                    value="1" />
                                            </div>
                                        </td>
                                        <td>{{ $no++ }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="symbol symbol-45px symbol-circle bg-light-primary">
                                                    <span class="symbol-label text-primary fw-bold">
                                                        {{ \Illuminate\Support\Str::substr($item->employee->nama ?? '?', 0, 1) }}
                                                    </span>
                                                </span>
                                                <div class="d-flex flex-column">
                                                    <span class="text-gray-900 fw-bold">{{ $item->employee->nama ?? 'Pegawai tidak ditemukan' }}</span>
                                                    <span class="text-muted fs-7">Pemeriksaan {{ \Carbon\Carbon::parse($item->tanggal_test)->format('d M Y') }}</span>
                                                    <span class="text-gray-400 fs-8">ID: {{ $item->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <div class="d-flex flex-column">
                                                    <span
                                                        class="text-gray-800 fs-7 fw-normal pt-1">{{ $item->employee->unit->nama_unit ?? 'N/A' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <div class="d-flex flex-column">
                                                    <span class="badge badge-light-primary fs-7">{{ $item->imt }} IMT</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <div class="d-flex flex-column">
                                                    @switch($item->klasifikasi_gizi)
                                                        @case('SK')
                                                            <span class="badge badge-light-danger">
                                                                Sangat Kurus
                                                            </span>
                                                        @break

                                                        @case('K')
                                                            <span class="badge badge-light-warning">
                                                                Kurus
                                                            </span>
                                                        @break

                                                        @case('N')
                                                            <span class="badge badge-light-success">
                                                                Normal
                                                            </span>
                                                        @break

                                                        @case('G')
                                                            <span class="badge badge-light-info">
                                                                Gemuk
                                                            </span>
                                                        @break

                                                        @case('OB')
                                                            <span class="badge badge-light-danger">
                                                                Obesitas
                                                            </span>
                                                        @break
                                                    @endswitch
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <div class="d-flex flex-column">
                                                    <span class="text-gray-900 fw-bold">{{ $item->fitnessProgram->vo2_max ?? '-' }}</span>
                                                    <span class="text-muted fs-8">VO₂ Max</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <div class="d-flex flex-column">
                                                    @if ($item->fitnessProgram)
                                                        <span class="badge badge-light-primary">

                                                            {{ $item->fitnessProgram->status }}

                                                        </span>
                                                    @else
                                                        -
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end flex-shrink-0">

                                                <a href="#" data-bs-toggle="modal"
                                                    data-bs-target="#modalDetailHealthCheck"
                                                    data-nama="{{ $item->employee->nama }}"
                                                    data-nip="{{ $item->employee->nip }}"
                                                    data-unit="{{ $item->employee->unit->nama_unit ?? '-' }}"
                                                    data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal_test)->format('d-m-Y') }}"
                                                    data-umur="{{ $item->umur }}" data-jk="{{ $item->jenis_kelamin }}"
                                                    data-tb="{{ $item->tinggi_badan }}"
                                                    data-bb="{{ $item->berat_badan }}" data-imt="{{ $item->imt }}"
                                                    data-kategori="{{ $item->klasifikasi_gizi }}"
                                                    class="btn-detail btn btn-icon btn-light-primary btn-sm me-1"
                                                    title="Lihat detail pemeriksaan" aria-label="Lihat detail pemeriksaan">
                                                    <span class="svg-icon svg-icon-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none">
                                                            <path
                                                                d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z"
                                                                fill="black" />
                                                            <path opacity="0.3"
                                                                d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z"
                                                                fill="black" />
                                                        </svg>
                                                    </span>
                                                </a>

                                                {{-- @if (!$item->fitnessProgram)
                                                    <a href="{{ route('fitness-program.create', $item->id) }}"
                                                        class="btn btn-icon btn-bg-light btn-active-color-success btn-sm me-1"
                                                        data-bs-toggle="tooltip" title="Program Latihan">
                                                        <span class="svg-icon svg-icon-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none">
                                                                <path opacity="0.3"
                                                                    d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z"
                                                                    fill="black" />
                                                                <path
                                                                    d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z"
                                                                    fill="black" />
                                                            </svg>
                                                        </span>
                                                    </a>
                                                @else --}}
                                                <a href="" data-bs-toggle="modal"
                                                    data-bs-target="#modalProgramLatihan" data-id="{{ $item->id }}"
                                                    data-nama="{{ $item->employee->nama }}"
                                                    data-umur="{{ $item->umur }}" data-jk="{{ $item->jenis_kelamin }}"
                                                    data-imt="{{ $item->imt }}"
                                                    data-kategori="{{ $item->klasifikasi_gizi }}"
                                                    class="btn-program-latihan btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1"
                                                    data-bs-toggle="tooltip" title="Lihat Program">
                                                    <span class="svg-icon svg-icon-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none">
                                                            <path opacity="0.3"
                                                                d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z"
                                                                fill="black" />
                                                            <path
                                                                d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z"
                                                                fill="black" />
                                                        </svg>
                                                    </span>
                                                </a>
                                                {{-- @endif --}}
                                                @if ($item->fitnessProgram)
                                                    <a href="{{ route('fitness-program.pdf', $item->id) }}"
                                                        class="btn btn-icon btn-bg-light btn-active-color-success btn-sm me-1"
                                                        target="_blank">

                                                        <i class="fas fa-file-pdf text-danger"></i>

                                                    </a>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- @include('employee.modal_edit') --}}
                        @include('health_checks.modal_show')
                        @include('health_checks.modal_program_latihan')
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('components.partials.calender')
@endsection

@push('scripts')
    <script>
        $(document).on('click', '.btn-detail', function() {

            $('#detail_nama').text($(this).data('nama'));
            $('#detail_nip').text($(this).data('nip'));

            $('#detail_unit_badge').text(
                $(this).data('unit')
            );

            $('#detail_tanggal').text(
                $(this).data('tanggal')
            );

            $('#detail_umur').text(
                $(this).data('umur') + ' Tahun'
            );

            $('#detail_jk').text(
                $(this).data('jk') == 'L' ?
                'Laki-Laki' :
                'Perempuan'
            );

            $('#detail_tb').text(
                $(this).data('tb') + ' cm'
            );

            $('#detail_bb').text(
                $(this).data('bb') + ' kg'
            );

            $('#detail_imt').text(
                $(this).data('imt')
            );

            let kategori = $(this).data('kategori');

            let kategoriText = '';
            let badgeClass = '';

            switch (kategori) {
                case 'SK':
                    kategoriText = 'Sangat Kurus';
                    badgeClass = 'badge-light-danger';
                    break;

                case 'K':
                    kategoriText = 'Kurus';
                    badgeClass = 'badge-light-warning';
                    break;

                case 'N':
                    kategoriText = 'Normal';
                    badgeClass = 'badge-light-success';
                    break;

                case 'G':
                    kategoriText = 'Gemuk';
                    badgeClass = 'badge-light-info';
                    break;

                case 'OB':
                    kategoriText = 'Obesitas';
                    badgeClass = 'badge-light-danger';
                    break;
            }

            $('#detail_kategori')
                .removeClass()
                .addClass('badge fs-2 px-8 py-4 ' + badgeClass)
                .text(kategoriText);
        });
    </script>
@endpush


