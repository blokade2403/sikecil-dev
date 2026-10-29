@extends('layouts.main')

@section('content')
    <style>
        .hiradc-page .hiradc-hero { padding: 1.5rem; border-radius: 16px; }
        .hiradc-page .hiradc-kpi { border: 1px solid rgba(255,255,255,.25); border-radius: 14px; background: rgba(255,255,255,.1); }
        .hiradc-page .hiradc-card { overflow: hidden; border: 1px solid #edf0f4; border-radius: 16px; }
        .hiradc-page .hiradc-matrix { min-width: 760px; }
        .hiradc-page .hiradc-matrix th { background: #f8fafc; color: #475467; }
        .hiradc-page .hiradc-matrix td, .hiradc-page .hiradc-matrix th { padding: .8rem; }
        .hiradc-page .hiradc-records thead th {
            padding-top: 15px; padding-bottom: 15px; border-bottom: 1px solid #edf0f4;
            background: #f8fafc; color: #697586; font-size: 11px; font-weight: 700;
            letter-spacing: .05em; text-transform: uppercase; white-space: nowrap;
        }
        .hiradc-page .hiradc-records tbody td { padding-top: 16px; padding-bottom: 16px; vertical-align: middle; }
        @media (max-width: 575.98px) { .hiradc-page .hiradc-hero { padding: 1rem; } }
    </style>

    <div class="hiradc-page">
        <section class="standard-page-hero hiradc-hero mb-6">
            <div class="d-flex align-items-start justify-content-between gap-4 flex-wrap">
                <div>
                    <span class="badge badge-light-warning fw-bold mb-3">MANAJEMEN RISIKO</span>
                    <h1 class="text-white fw-bolder fs-2x mb-2">{{ $title }}</h1>
                    <p class="text-white-50 fs-5 mb-0">Identifikasi bahaya, nilai risiko, dan pantau tindakan pengendalian untuk tahun {{ $selectedYear }}.</p>
                </div>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <form action="{{ route('hiradc.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <label for="hiradc_filter_tahun" class="text-white fw-bold mb-0">Tahun</label>
                        <select id="hiradc_filter_tahun" name="tahun" class="form-select form-select-solid"
                            style="min-width:120px" aria-label="Filter tahun HIRADC" onchange="this.form.submit()">
                            @foreach ($availableYears as $year)
                                <option value="{{ $year }}" @selected($year === $selectedYear)>{{ $year }}</option>
                            @endforeach
                        </select>
                    </form>
                    <a href="#kt_modal_new_target" class="btn btn-light-primary fw-bold px-5 py-3"
                        data-bs-toggle="modal" data-bs-target="#kt_modal_new_target">
                        <i class="fas fa-plus me-2"></i>Tambah HIRADC
                    </a>
                </div>
            </div>

            <div class="row g-3 mt-4">
                <div class="col-6 col-xl">
                    <div class="hiradc-kpi p-4 h-100"><div class="text-white-50 fs-8 text-uppercase fw-bold">Total risiko</div><div class="text-white fs-2 fw-bolder">{{ $total }}</div></div>
                </div>
                <div class="col-6 col-xl">
                    <div class="hiradc-kpi p-4 h-100"><div class="text-white-50 fs-8 text-uppercase fw-bold">Menunggu proses</div><div class="text-white fs-2 fw-bolder">{{ $pending }}</div></div>
                </div>
                <div class="col-4 col-xl">
                    <div class="hiradc-kpi p-4 h-100"><div class="text-white-50 fs-8 text-uppercase fw-bold">Rendah</div><div class="text-white fs-2 fw-bolder">{{ $low }}</div></div>
                </div>
                <div class="col-4 col-xl">
                    <div class="hiradc-kpi p-4 h-100"><div class="text-white-50 fs-8 text-uppercase fw-bold">Sedang</div><div class="text-white fs-2 fw-bolder">{{ $medium }}</div></div>
                </div>
                <div class="col-4 col-xl">
                    <div class="hiradc-kpi p-4 h-100"><div class="text-white-50 fs-8 text-uppercase fw-bold">Tinggi</div><div class="text-white fs-2 fw-bolder">{{ $high }}</div></div>
                </div>
            </div>
        </section>

        <section class="hiradc-card card mb-6">
            <div class="card-header border-0 pt-6">
                <div>
                    <h2 class="card-title text-gray-900 fw-bolder fs-3 mb-1">Matriks Risiko</h2>
                    <span class="text-muted fs-7">Frekuensi kejadian dibandingkan dengan tingkat dampak</span>
                </div>
            </div>
            <div class="card-body pt-2">
                <div class="table-responsive">
                    <table class="hiradc-matrix table table-bordered text-center align-middle mb-0">
                        <thead>
                            <tr>
                                <th rowspan="2">Frekuensi ↓ / Dampak →</th>
                                <th colspan="5">Tingkat Dampak</th>
                            </tr>
                            <tr>
                                <th>1<br><small>Tidak Signifikan</small></th>
                                <th>2<br><small>Minor</small></th>
                                <th>3<br><small>Moderat</small></th>
                                <th>4<br><small>Signifikan</small></th>
                                <th>5<br><small>Sangat Signifikan</small></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $likelihood = [
                                    5 => 'Hampir pasti terjadi',
                                    4 => 'Sering terjadi',
                                    3 => 'Kadang terjadi',
                                    2 => 'Jarang terjadi',
                                    1 => 'Hampir tidak terjadi',
                                ];
                            @endphp
                            @for ($i = 5; $i >= 1; $i--)
                                <tr>
                                    <th>{{ $i }}<br><small>{{ $likelihood[$i] }}</small></th>
                                    @for ($j = 1; $j <= 5; $j++)
                                        @php
                                            $score = $i * $j;
                                            $color = $score <= 2 ? '#00bcd4' : ($score <= 4 ? '#4caf50' : ($score <= 9 ? '#ffeb3b' : ($score <= 15 ? '#ff9800' : '#f44336')));
                                        @endphp
                                        <td style="background-color: {{ $color }}; font-weight:700">{{ $matrix[$i][$j] }}</td>
                                    @endfor
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        @include('hiradc.modal_add')

        <section class="hiradc-card card mb-6">
            <div class="card-header border-0 pt-6">
                <div>
                    <h2 class="card-title text-gray-900 fw-bolder fs-3 mb-1">Daftar Identifikasi Bahaya</h2>
                    <span class="text-muted fs-7">Rincian aktivitas, bahaya, penilaian, dan pengendalian risiko</span>
                </div>
            </div>
            <div class="card-body pt-3">
                @include('components.partials.table.showentrysearch')
                <div class="table-responsive">
                    <table id="kt_customers_table" class="hiradc-records table table-hover align-middle gs-0 gy-4"
                        style="min-width:1150px">
                        <thead>
                            <tr>
                                <th class="w-25px"><input class="form-check-input" type="checkbox" value="1" data-kt-check="true" data-kt-check-target=".widget-9-check" aria-label="Pilih semua"></th>
                                <th>No.</th>
                                <th>Unit &amp; penilaian</th>
                                <th>Aktivitas &amp; bahaya</th>
                                <th>Pengendalian &amp; nilai</th>
                                <th class="text-end">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                                @php
                                    $statusClass = match ($item->status) {
                                        'draft' => 'badge-light-secondary',
                                        'submitted' => 'badge-light-warning',
                                        'rejected' => 'badge-light-danger',
                                        default => 'badge-light-success',
                                    };
                                    $rankClass = match ($item->peringkat) {
                                        'High' => 'badge-light-danger',
                                        'Medium' => 'badge-light-warning',
                                        'Low' => 'badge-light-success',
                                        default => 'badge-light-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td><input class="form-check-input widget-9-check" type="checkbox" value="{{ $item->id }}" aria-label="Pilih laporan"></td>
                                    <td class="text-muted fw-bold">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-bolder text-gray-900 mb-2">{{ $item->unit->nama_unit ?? 'Unit tidak tersedia' }}</div>
                                        <span class="badge {{ $statusClass }} text-capitalize">{{ str_replace('_', ' ', $item->status) }}</span>
                                        <div class="text-muted fs-8 mt-2">ID: {{ $item->id }}</div>
                                        <div class="d-flex flex-wrap gap-2 mt-3">
                                            <span class="badge badge-light-primary">Skor {{ $item->score ?? '-' }}</span>
                                            <span class="badge {{ $rankClass }}">{{ $item->peringkat ?? 'Belum dinilai' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="mb-3"><span class="text-muted fs-8 fw-bold text-uppercase">Aktivitas</span><div class="text-gray-800">{{ $item->aktivitas ?: 'Belum dicantumkan' }}</div></div>
                                        <div><span class="text-muted fs-8 fw-bold text-uppercase">Bahaya</span><div class="text-gray-800">{{ $item->bahaya ?: 'Belum dicantumkan' }}</div></div>
                                    </td>
                                    <td>
                                        <div class="mb-3"><span class="text-muted fs-8 fw-bold text-uppercase">Pengendalian</span><div class="text-gray-800">{{ $item->pengendalian ?: 'Belum dicantumkan' }}</div></div>
                                        <div class="d-flex flex-wrap gap-2">
                                            <span class="badge badge-light">Kemungkinan {{ $item->kemungkinan ?? '-' }}</span>
                                            <span class="badge badge-light">Keparahan {{ $item->keparahan ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            @if ($item->status == 'draft')
                                                <a href="{{ route('hiradc.submit', $item->id) }}" class="btn btn-sm btn-light-primary">Kirim</a>
                                            @elseif ($item->status == 'submitted')
                                                <a href="{{ route('hiradc.approve', $item->id) }}" class="btn btn-sm btn-light-success">Setujui</a>
                                                <a href="{{ route('hiradc.reject', $item->id) }}" class="btn btn-sm btn-light-danger">Tolak</a>
                                            @elseif ($item->status == 'rejected')
                                                <span class="badge badge-light-danger">Ditolak</span>
                                            @else
                                                <span class="badge badge-light-success">{{ str_replace('_', ' ', $item->status) }}</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
