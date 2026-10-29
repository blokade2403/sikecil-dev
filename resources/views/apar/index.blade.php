@extends('layouts.main')

@section('content')
    <style>
        .apar-page .apar-hero { padding: 1.5rem; border-radius: 16px; }
        .apar-page .apar-kpi { border: 1px solid rgba(255,255,255,.25); border-radius: 14px; background: rgba(255,255,255,.1); }
        .apar-page .apar-card { overflow: hidden; border: 1px solid #edf0f4; border-radius: 16px; }
        .apar-page .apar-table thead th {
            padding-top: 15px; padding-bottom: 15px; border-bottom: 1px solid #edf0f4;
            background: #f8fafc; color: #697586; font-size: 11px; font-weight: 700;
            letter-spacing: .05em; text-transform: uppercase; white-space: nowrap;
        }
        .apar-page .apar-table tbody td { padding-top: 16px; padding-bottom: 16px; vertical-align: middle; }
        .apar-page .apar-qr { width: 76px; height: 76px; border: 1px solid #edf0f4; border-radius: 10px; object-fit: cover; }
        @media (max-width: 575.98px) { .apar-page .apar-hero { padding: 1rem; } }
    </style>

    <div class="apar-page">
        <section class="standard-page-hero apar-hero mb-6">
            <div class="d-flex align-items-start justify-content-between gap-4 flex-wrap">
                <div>
                    <span class="badge badge-light-warning fw-bold mb-3">KESELAMATAN KEBAKARAN</span>
                    <h1 class="text-white fw-bolder fs-2x mb-2">{{ $title }}</h1>
                    <p class="text-white-50 fs-5 mb-0">Pantau inventaris, kondisi, lokasi, dan masa berlaku APAR.</p>
                </div>
                <a href="#kt_modal_new_target" class="btn btn-light-primary fw-bold px-5 py-3"
                    data-bs-toggle="modal" data-bs-target="#kt_modal_new_target">
                    <i class="fas fa-plus me-2"></i>Tambah APAR
                </a>
            </div>

            <div class="row g-3 mt-4">
                <div class="col-6 col-xl-3">
                    <div class="apar-kpi p-4 h-100">
                        <div class="text-white-50 fs-8 text-uppercase fw-bold">Total APAR</div>
                        <div class="text-white fs-2 fw-bolder">{{ $totalApar }}</div>
                        <div class="text-white-50 fs-7">Seluruh APAR terdaftar</div>
                    </div>
                </div>
                @php
                    $persenBaik = $totalApar > 0 ? round(($totalBaik / $totalApar) * 100) : 0;
                    $persenRusak = $totalApar > 0 ? round(($totalRusak / $totalApar) * 100) : 0;
                    $persenHabis = $totalApar > 0 ? round(($totalHabis / $totalApar) * 100) : 0;
                @endphp
                <div class="col-6 col-xl-3">
                    <div class="apar-kpi p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center"><div class="text-white-50 fs-8 text-uppercase fw-bold">Kondisi baik</div><i class="fas fa-check-circle text-white-50"></i></div>
                        <div class="text-white fs-2 fw-bolder">{{ $totalBaik }} <span class="fs-7 fw-semibold">({{ $persenBaik }}%)</span></div>
                        <div class="progress h-5px mt-2 bg-white bg-opacity-25"><div class="progress-bar bg-success" style="width: {{ $persenBaik }}%"></div></div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="apar-kpi p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center"><div class="text-white-50 fs-8 text-uppercase fw-bold">Kondisi rusak</div><i class="fas fa-tools text-white-50"></i></div>
                        <div class="text-white fs-2 fw-bolder">{{ $totalRusak }} <span class="fs-7 fw-semibold">({{ $persenRusak }}%)</span></div>
                        <div class="progress h-5px mt-2 bg-white bg-opacity-25"><div class="progress-bar bg-danger" style="width: {{ $persenRusak }}%"></div></div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="apar-kpi p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center"><div class="text-white-50 fs-8 text-uppercase fw-bold">Kondisi habis</div><i class="fas fa-exclamation-triangle text-white-50"></i></div>
                        <div class="text-white fs-2 fw-bolder">{{ $totalHabis }} <span class="fs-7 fw-semibold">({{ $persenHabis }}%)</span></div>
                        <div class="progress h-5px mt-2 bg-white bg-opacity-25"><div class="progress-bar bg-warning" style="width: {{ $persenHabis }}%"></div></div>
                    </div>
                </div>
            </div>
        </section>

        @include('apar.modal_add')

        <section class="apar-card card mb-6">
            <div class="card-header border-0 pt-6">
                <div>
                    <h2 class="card-title text-gray-900 fw-bolder fs-3 mb-1">Daftar APAR</h2>
                    <span class="text-muted fs-7">Kode QR, kondisi, dan informasi lokasi setiap unit</span>
                </div>
            </div>
            <div class="card-body pt-3">
                @include('components.partials.table.showentrysearch')
                <div class="table-responsive">
                    <table id="kt_customers_table" class="apar-table table table-hover align-middle gs-0 gy-4"
                        style="min-width:1000px">
                        <thead>
                            <tr>
                                <th class="w-25px"><input class="form-check-input" type="checkbox" value="1" data-kt-check="true" data-kt-check-target=".widget-9-check" aria-label="Pilih semua"></th>
                                <th>No.</th>
                                <th>Identitas APAR</th>
                                <th>Lokasi</th>
                                <th>Masa berlaku</th>
                                <th>Kondisi</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($apars as $item)
                                @php
                                    $conditionClass = match ($item->kondisi) {
                                        'Baik' => 'badge-light-success',
                                        'Rusak' => 'badge-light-danger',
                                        'Habis' => 'badge-light-warning',
                                        default => 'badge-light-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td><input class="form-check-input widget-9-check" type="checkbox" value="{{ $item->id }}" aria-label="Pilih APAR"></td>
                                    <td class="text-muted fw-bold">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img class="apar-qr" src="https://quickchart.io/qr?text={{ urlencode($item->qr_url) }}" alt="QR APAR {{ $item->kode_qr }}" loading="lazy">
                                            <div>
                                                <div class="text-gray-900 fw-bolder">{{ $item->kode_qr }}</div>
                                                <div class="text-muted fs-7">{{ $item->jenis_apar }} · {{ $item->ukuran }}</div>
                                                <div class="text-gray-400 fs-8 mt-1">ID: {{ $item->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-gray-800 fw-semibold">{{ $item->lokasi }}</div>
                                        <div class="text-muted fs-8 mt-1">Ditambahkan {{ $item->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td>
                                        <div class="text-gray-800 fw-semibold">{{ $item->expire_date?->format('d M Y') ?? '-' }}</div>
                                        @if ($item->expire_date)
                                            <div class="text-muted fs-8 mt-1">{{ $item->expire_date->isPast() ? 'Sudah kedaluwarsa' : 'Tanggal kedaluwarsa' }}</div>
                                        @endif
                                    </td>
                                    <td><span class="badge {{ $conditionClass }} fs-7">{{ $item->kondisi ?: 'Belum diisi' }}</span></td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" title="Detail APAR" aria-label="Detail APAR"
                                                class="btn btn-light-primary btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#aparModal{{ $item->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" title="Edit APAR" aria-label="Edit APAR"
                                                class="btn btn-light btn-active-light-primary btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#editAparModal{{ $item->id }}">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <form action="{{ route('apar.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data APAR ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus APAR" aria-label="Hapus APAR" class="btn btn-light btn-active-light-danger btn-icon btn-sm">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($apars->isEmpty())
                    <div class="text-center py-10">
                        <div class="text-gray-400 mb-3"><i class="fas fa-fire-extinguisher fs-2x"></i></div>
                        <div class="text-gray-800 fw-bold mb-1">Belum ada data APAR</div>
                        <div class="text-muted fs-7">Tambahkan APAR untuk mulai mengelola inventaris keselamatan.</div>
                    </div>
                @endif
                @include('apar.modal_detail')
                @include('apar.modal_edit')
            </div>
        </section>
    </div>

    @include('components.partials.calender')
@endsection
