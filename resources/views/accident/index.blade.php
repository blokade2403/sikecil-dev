@extends('layouts.main')

@section('content')
    <style>
        .accident-page .accident-hero {
            position: relative;
            overflow: hidden;
            border: 0;
            border-radius: 16px;
            background: linear-gradient(120deg, #173b68 0%, #2469a8 58%, #3f91c7 100%);
            color: #fff;
        }
        .accident-page .accident-hero::after {
            position: absolute;
            top: -90px;
            right: -35px;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 50%;
            box-shadow: 0 0 0 35px rgba(255,255,255,.04), 0 0 0 75px rgba(255,255,255,.035);
            content: '';
            pointer-events: none;
        }
        .accident-page .accident-hero-content { position: relative; z-index: 1; }
        .accident-page .accident-hero .text-white-50 { color: rgba(255,255,255,.76) !important; }
        .accident-page .accident-stat {
            min-width: 150px;
            padding: 12px 16px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 12px;
            background: rgba(255,255,255,.1);
            backdrop-filter: blur(4px);
        }
        .accident-page .accident-table-card { overflow: hidden; border: 1px solid #edf0f4; border-radius: 16px; }
        .accident-page .accident-table thead th {
            padding-top: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #edf0f4;
            background: #f8fafc;
            color: #697586;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .055em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .accident-page .accident-table tbody td { padding-top: 18px; padding-bottom: 18px; vertical-align: top; }
        .accident-page .report-photo {
            width: 68px;
            height: 68px;
            flex: 0 0 68px;
            border: 1px solid #edf0f4;
            border-radius: 12px;
            background: #f3f6f9;
            object-fit: cover;
        }
        .accident-page .report-description { display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 4; }
        .accident-page .report-victim { display: block; margin-bottom: 4px; color: #344054; }
        .accident-page .report-actions .btn { width: 36px; height: 36px; }
        .accident-page .report-date { white-space: nowrap; }
        @media (max-width: 767.98px) {
            .accident-page .accident-hero-content { align-items: flex-start !important; flex-direction: column; }
            .accident-page .accident-stat { min-width: 0; }
        }
    </style>

    <div class="accident-page">
        <section class="card accident-hero mb-6">
            <div class="card-body p-7 p-lg-9">
                <div class="accident-hero-content d-flex align-items-center justify-content-between gap-6 flex-wrap">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge badge-light-warning fw-bold">KESELAMATAN KERJA</span>
                            <span class="text-white-50 fs-7">Laporan dan tindak lanjut kejadian</span>
                        </div>
                        <h1 class="text-white fw-bolder fs-2x mb-2">Halaman Laporan Kecelakaan</h1>
                        <p class="text-white-50 fs-5 mb-0">Pantau kejadian, korban, dan tindak lanjut dalam satu halaman.</p>
                    </div>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="accident-stat">
                            <div class="text-white-50 fs-8 fw-bold text-uppercase mb-1">Total laporan</div>
                            <div class="text-white fs-2 fw-bolder">{{ $data->count() }}</div>
                        </div>
                        <button type="button" class="btn btn-light-primary fw-bold px-5 py-3"
                            data-bs-toggle="modal" data-bs-target="#kt_modal_new_target">
                            <i class="fas fa-plus me-2"></i>Tambah Laporan
                        </button>
                    </div>
                </div>
            </div>
        </section>

        @include('accident.modal_add')

        <section class="card accident-table-card mb-6">
            <div class="card-header border-0 pt-6 pb-2">
                <div class="d-flex flex-column">
                    <h2 class="card-title text-gray-900 fw-bolder fs-3 mb-1">Daftar Laporan</h2>
                    <span class="text-muted fs-7">Informasi kejadian yang telah dicatat</span>
                </div>
            </div>
            <div class="card-body pt-3">
                @include('components.partials.table.showentrysearch')

                <div class="table-responsive">
                    <table id="kt_customers_table" class="table table-hover align-middle gs-0 gy-4 accident-table"
                        style="table-layout:fixed; min-width:1120px">
                        <colgroup>
                            <col style="width:5%"><col style="width:21%"><col style="width:29%">
                            <col style="width:18%"><col style="width:15%"><col style="width:12%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Pelapor &amp; Kejadian</th>
                                <th>Korban &amp; Uraian</th>
                                <th>Tindak lanjut</th>
                                <th>Waktu &amp; Jenis</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $d)
                                <tr>
                                    <td class="text-muted fw-bold">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-start gap-3">
                                            @if ($d->foto)
                                                <img src="{{ asset($d->foto) }}" class="report-photo" alt="Foto kejadian">
                                            @else
                                                <img src="{{ asset('assets/images/dashboard-9/user/1.png') }}" class="report-photo" alt="Tidak ada foto">
                                            @endif
                                            <div class="min-w-0">
                                                <div class="text-gray-900 fw-bold mb-1">{{ $d->reporter->nama ?? 'Pelapor tidak diketahui' }}</div>
                                                <div class="text-muted fs-7 mb-2">{{ $d->tempat ?: 'Tempat tidak dicantumkan' }}</div>
                                                <div class="text-gray-500 fs-8">
                                                    {{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}
                                                    @if ($d->jam) · {{ \Carbon\Carbon::parse($d->jam)->format('H:i') }} @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="mb-3">
                                            <div class="text-muted fs-8 fw-bold text-uppercase mb-1">Korban</div>
                                            @forelse ($d->employees as $emp)
                                                <span class="report-victim">
                                                    <i class="fas fa-user-injured text-warning me-1"></i>
                                                    {{ $emp->nama }}
                                                    @if ($emp->pivot->severity)
                                                        <span class="text-muted">· {{ ucfirst($emp->pivot->severity) }}</span>
                                                    @endif
                                                </span>
                                            @empty
                                                <span class="text-muted">Belum ada korban tercatat</span>
                                            @endforelse
                                        </div>
                                        <div class="border-top pt-3">
                                            <div class="text-muted fs-8 fw-bold text-uppercase mb-1">Uraian kejadian</div>
                                            <div class="text-gray-700 report-description">{{ $d->uraian ?: '-' }}</div>
                                        </div>
                                    </td>
                                    <td class="text-gray-700">{{ $d->tindak_lanjut ?: 'Belum ada tindak lanjut' }}</td>
                                    <td>
                                        <div class="report-date text-gray-800 fw-bold mb-2">
                                            {{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}
                                        </div>
                                        @php
                                            $typeBadge = match ($d->tipe) {
                                                'accident' => 'badge-light-danger',
                                                'incident' => 'badge-light-warning',
                                                default => 'badge-light-info',
                                            };
                                        @endphp
                                        <span class="badge {{ $typeBadge }} mb-2">{{ str_replace('_', ' ', strtoupper($d->tipe)) }}</span>
                                        <div class="text-muted fs-7">{{ $d->employees->count() }} korban</div>
                                    </td>
                                    <td>
                                        <div class="report-actions d-flex justify-content-end gap-2">
                                            <a href="{{ route('exportPdf.pdf', $d->id) }}" target="_blank" rel="noopener"
                                                title="Unduh PDF" aria-label="Unduh PDF"
                                                class="btn btn-light-danger btn-icon btn-sm">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <form action="{{ route('accidents.destroy', $d->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus laporan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus laporan" aria-label="Hapus laporan"
                                                    class="btn btn-light btn-active-light-danger btn-icon btn-sm">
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
                @if ($data->isEmpty())
                    <div class="text-center py-10">
                        <div class="text-gray-400 mb-3"><i class="fas fa-clipboard-list fs-2x"></i></div>
                        <div class="text-gray-800 fw-bold mb-1">Belum ada laporan</div>
                        <div class="text-muted fs-7">Gunakan tombol “Tambah Laporan” untuk mencatat kejadian.</div>
                    </div>
                @endif
            </div>
        </section>
    </div>

    @include('components.partials.calender')
@endsection
