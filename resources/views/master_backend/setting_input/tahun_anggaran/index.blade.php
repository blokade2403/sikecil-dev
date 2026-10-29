@extends('layouts.main')

@section('content')
    <style>
        .tahun-anggaran-page .tahun-hero { padding: 1.5rem; border-radius: 16px; }
        .tahun-anggaran-page .tahun-kpi { border: 1px solid rgba(255,255,255,.25); border-radius: 14px; background: rgba(255,255,255,.1); }
        .tahun-anggaran-page .tahun-card { overflow: hidden; border: 1px solid #edf0f4; border-radius: 16px; }
        .tahun-anggaran-page .tahun-table thead th {
            padding-top: 15px; padding-bottom: 15px; border-bottom: 1px solid #edf0f4;
            background: #f8fafc; color: #697586; font-size: 11px; font-weight: 700;
            letter-spacing: .05em; text-transform: uppercase; white-space: nowrap;
        }
        .tahun-anggaran-page .tahun-table tbody td { padding-top: 16px; padding-bottom: 16px; vertical-align: middle; }
        @media (max-width: 575.98px) { .tahun-anggaran-page .tahun-hero { padding: 1rem; } }
    </style>

    @php
        $totalAktif = $tahun_anggarans->where('status', 'aktif')->count();
        $totalNonaktif = $tahun_anggarans->where('status', 'nonaktif')->count();
    @endphp

    <div class="tahun-anggaran-page">
        <section class="standard-page-hero tahun-hero mb-6">
            <div class="d-flex align-items-start justify-content-between gap-4 flex-wrap">
                <div>
                    <span class="badge badge-light-warning fw-bold mb-3">PENGATURAN</span>
                    <h1 class="text-white fw-bolder fs-2x mb-2">Tahun Anggaran</h1>
                    <p class="text-white-50 fs-5 mb-0">Kelola tahun anggaran dan status yang digunakan sistem.</p>
                </div>
                <button type="button" class="btn btn-light-primary fw-bold px-5 py-3"
                    data-bs-toggle="modal" data-bs-target="#kt_modal_new_target">
                    <i class="fas fa-plus me-2"></i>Tambah Tahun
                </button>
            </div>
            <div class="row g-3 mt-4">
                <div class="col-4 col-xl-4">
                    <div class="tahun-kpi p-4 h-100"><div class="text-white-50 fs-8 text-uppercase fw-bold">Total tahun</div><div class="text-white fs-2 fw-bolder">{{ $tahun_anggarans->count() }}</div></div>
                </div>
                <div class="col-4 col-xl-4">
                    <div class="tahun-kpi p-4 h-100"><div class="text-white-50 fs-8 text-uppercase fw-bold">Aktif</div><div class="text-white fs-2 fw-bolder">{{ $totalAktif }}</div></div>
                </div>
                <div class="col-4 col-xl-4">
                    <div class="tahun-kpi p-4 h-100"><div class="text-white-50 fs-8 text-uppercase fw-bold">Nonaktif</div><div class="text-white fs-2 fw-bolder">{{ $totalNonaktif }}</div></div>
                </div>
            </div>
        </section>

        @include('master_backend.setting_input.tahun_anggaran.modal_add')

        <section class="tahun-card card mb-6">
            <div class="card-header border-0 pt-6">
                <div>
                    <h2 class="card-title text-gray-900 fw-bolder fs-3 mb-1">Daftar Tahun Anggaran</h2>
                    <span class="text-muted fs-7">Daftar tahun anggaran yang tersedia</span>
                </div>
            </div>
            <div class="card-body pt-3">
                @include('components.partials.table.showentrysearch')
                <div class="table-responsive">
                    <table id="kt_customers_table" class="tahun-table table table-hover align-middle gs-0 gy-4" style="min-width:800px">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tahun anggaran</th>
                                <th>Status</th>
                                <th>Dibuat</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tahun_anggarans as $item)
                                <tr>
                                    <td class="text-muted fw-bold">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="symbol symbol-45px symbol-circle bg-light-primary">
                                                <span class="symbol-label text-primary"><i class="fas fa-calendar-alt fs-3"></i></span>
                                            </span>
                                            <div>
                                                <div class="text-gray-900 fw-bolder fs-5">{{ $item->nama_tahun_anggaran }}</div>
                                                <div class="text-muted fs-8">ID: {{ $item->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $item->status === 'aktif' ? 'badge-light-success' : 'badge-light-secondary' }}">
                                            {{ $item->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="text-muted">{{ $item->created_at?->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-light btn-active-light-primary btn-icon btn-sm"
                                                title="Edit tahun anggaran" aria-label="Edit tahun anggaran"
                                                data-bs-toggle="modal" data-bs-target="#modal_edit_tahun_anggaran_{{ $item->id }}">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <form action="{{ route('tahun_anggarans.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus tahun anggaran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-light btn-active-light-danger btn-icon btn-sm"
                                                    title="Hapus tahun anggaran" aria-label="Hapus tahun anggaran">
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
                @if ($tahun_anggarans->isEmpty())
                    <div class="text-center py-10">
                        <div class="text-gray-400 mb-3"><i class="fas fa-calendar-alt fs-2x"></i></div>
                        <div class="text-gray-800 fw-bold mb-1">Belum ada tahun anggaran</div>
                        <div class="text-muted fs-7">Gunakan tombol “Tambah Tahun” untuk membuat data.</div>
                    </div>
                @endif
                @include('master_backend.setting_input.tahun_anggaran.modal_edit')
            </div>
        </section>
    </div>
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const context = @json(old('_modal_context'));
                const modalId = context === 'edit'
                    ? 'modal_edit_tahun_anggaran_' + @json(old('_tahun_anggaran_id'))
                    : 'kt_modal_new_target';
                const modalElement = document.getElementById(modalId);
                if (modalElement && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif
@endsection
