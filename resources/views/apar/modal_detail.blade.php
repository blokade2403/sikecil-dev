<style>
    .apar-detail-modal { overflow: hidden; border: 0; border-radius: 18px; box-shadow: 0 24px 70px rgba(16,24,40,.2); }
    .apar-detail-modal .modal-header {
        padding: 1.5rem 1.75rem; border: 0;
        background: linear-gradient(115deg, #173b68 0%, #2469a8 60%, #3f91c7 100%);
    }
    .apar-detail-modal .modal-header h2 { color: #fff; }
    .apar-detail-modal .modal-header p { color: rgba(255,255,255,.75); }
    .apar-detail-modal .apar-detail-card,
    .apar-detail-modal .apar-check-card,
    .apar-detail-modal .apar-history-item { border: 1px solid #edf0f4; border-radius: 14px; }
    .apar-detail-modal .apar-qr-preview { width: 190px; height: 190px; max-width: 100%; border: 1px solid #edf0f4; border-radius: 14px; object-fit: contain; }
    .apar-detail-modal .apar-check-card { height: 100%; background: #f8fafc; }
    .apar-detail-modal .apar-history-item { background: #fff; }
</style>

@foreach ($apars as $apar)
    @php
        $aparConditionClass = match ($apar->kondisi) {
            'Baik' => 'badge-light-success',
            'Rusak' => 'badge-light-danger',
            'Habis' => 'badge-light-warning',
            default => 'badge-light-secondary',
        };
    @endphp
    <div class="modal fade" id="aparModal{{ $apar->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content apar-detail-modal">
                <div class="modal-header">
                    <div>
                        <span class="badge badge-light-warning fw-bold mb-2">INVENTARIS KESELAMATAN</span>
                        <h2 class="fw-bolder mb-1">Detail APAR</h2>
                        <p class="mb-0">{{ $apar->lokasi }} <span class="mx-1">·</span> {{ $apar->kode_qr }}</p>
                    </div>
                    <button type="button" class="btn btn-icon btn-sm btn-active-light-primary text-white"
                        data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="fas fa-times fs-3"></i>
                    </button>
                </div>

                <div class="modal-body p-5 p-lg-8">
                    <div class="row g-5">
                        <div class="col-lg-4">
                            <section class="apar-detail-card h-100 p-5 text-center">
                                <div class="text-muted fs-8 fw-bold text-uppercase mb-3">Identitas APAR</div>
                                <img class="apar-qr-preview mb-4"
                                    src="https://quickchart.io/qr?text={{ urlencode($apar->qr_url) }}&size=250"
                                    alt="QR code APAR {{ $apar->kode_qr }}" loading="lazy">
                                <h3 class="text-gray-900 fw-bolder fs-3 mb-1">{{ $apar->kode_qr }}</h3>
                                <div class="text-muted mb-4">{{ $apar->jenis_apar }} · {{ $apar->ukuran }}</div>
                                <span class="badge {{ $aparConditionClass }} fs-7">{{ $apar->kondisi ?: 'Kondisi belum dicatat' }}</span>

                                <div class="separator my-5"></div>
                                <div class="d-flex justify-content-between gap-3 py-2 text-start">
                                    <span class="text-muted">Lokasi</span><span class="text-gray-800 fw-bold">{{ $apar->lokasi }}</span>
                                </div>
                                <div class="d-flex justify-content-between gap-3 py-2 text-start">
                                    <span class="text-muted">Tanggal kedaluwarsa</span>
                                    <span class="text-gray-800 fw-bold">{{ $apar->expire_date?->format('d M Y') ?? '-' }}</span>
                                </div>
                                <div class="d-flex justify-content-between gap-3 py-2 text-start">
                                    <span class="text-muted">Terdaftar</span>
                                    <span class="text-gray-800 fw-bold">{{ $apar->created_at?->format('d M Y') ?? '-' }}</span>
                                </div>
                            </section>
                        </div>

                        <div class="col-lg-8">
                            <section class="apar-detail-card p-5 p-lg-6">
                                <div class="d-flex align-items-center gap-3 mb-5">
                                    <span class="symbol symbol-45px symbol-circle bg-light-primary">
                                        <span class="symbol-label text-primary"><i class="fas fa-clipboard-check fs-2"></i></span>
                                    </span>
                                    <div>
                                        <h3 class="text-gray-900 fw-bolder fs-4 mb-1">Checklist APAR</h3>
                                        <span class="text-muted fs-7">Catat kondisi komponen saat inspeksi.</span>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('apar.check.store') }}">
                                    @csrf
                                    <input type="hidden" name="apar_id" value="{{ $apar->id }}">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="apar-check-card p-4">
                                                <label for="selang{{ $apar->id }}" class="form-label fw-bold">Selang</label>
                                                <select id="selang{{ $apar->id }}" name="selang" class="form-select form-select-solid">
                                                    <option value="1">Baik</option><option value="0">Rusak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="apar-check-card p-4">
                                                <label for="pengunci{{ $apar->id }}" class="form-label fw-bold">Pengunci</label>
                                                <select id="pengunci{{ $apar->id }}" name="pengunci" class="form-select form-select-solid">
                                                    <option value="1">Baik</option><option value="0">Rusak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="apar-check-card p-4">
                                                <label for="isi_tabung{{ $apar->id }}" class="form-label fw-bold">Isi tabung</label>
                                                <select id="isi_tabung{{ $apar->id }}" name="isi_tabung" class="form-select form-select-solid">
                                                    <option value="1">Penuh</option><option value="0">Kosong</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="apar-check-card p-4">
                                                <label for="kondisi_fisik{{ $apar->id }}" class="form-label fw-bold">Kondisi fisik</label>
                                                <select id="kondisi_fisik{{ $apar->id }}" name="kondisi_fisik" class="form-select form-select-solid">
                                                    <option value="1">Baik</option><option value="0">Rusak</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label for="catatan{{ $apar->id }}" class="form-label fw-bold">Catatan inspeksi</label>
                                            <textarea id="catatan{{ $apar->id }}" name="catatan" class="form-control form-control-solid" rows="3" placeholder="Tambahkan catatan bila diperlukan"></textarea>
                                        </div>
                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary px-5">
                                                <i class="fas fa-check me-2"></i>Simpan Checklist
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </section>
                        </div>

                        <div class="col-12">
                            <section class="apar-detail-card p-5 p-lg-6">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-5">
                                    <div>
                                        <h3 class="text-gray-900 fw-bolder fs-4 mb-1">Riwayat Checklist</h3>
                                    <span class="text-muted fs-7">Catatan pemeriksaan APAR tahun {{ $sessionYear }}</span>
                                    </div>
                                    <span class="badge badge-light-primary">{{ $apar->checks->count() }} pemeriksaan</span>
                                </div>

                                <div class="row g-3">
                                    @forelse ($apar->checks as $check)
                                        <div class="col-12">
                                            <article class="apar-history-item p-4">
                                                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-3">
                                                    <div>
                                                        <div class="text-gray-900 fw-bold">{{ $check->user->nama ?? $check->user->name ?? '-' }}</div>
                                                        <div class="text-muted fs-7">{{ $check->created_at->format('d M Y · H:i') }}</div>
                                                    </div>
                                                    <span class="badge {{ $check->kondisi_fisik ? 'badge-light-success' : 'badge-light-danger' }}">
                                                        {{ $check->kondisi_fisik ? 'Kondisi fisik baik' : 'Kondisi fisik rusak' }}
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-wrap gap-2 mb-2">
                                                    <span class="badge {{ $check->selang ? 'badge-light-success' : 'badge-light-danger' }}">Selang: {{ $check->selang ? 'Baik' : 'Rusak' }}</span>
                                                    <span class="badge {{ $check->pengunci ? 'badge-light-success' : 'badge-light-danger' }}">Pengunci: {{ $check->pengunci ? 'Baik' : 'Rusak' }}</span>
                                                    <span class="badge {{ $check->isi_tabung ? 'badge-light-success' : 'badge-light-danger' }}">Isi tabung: {{ $check->isi_tabung ? 'Penuh' : 'Kosong' }}</span>
                                                </div>
                                                <div class="text-gray-600">{{ $check->catatan ?: 'Tidak ada catatan.' }}</div>
                                            </article>
                                        </div>
                                    @empty
                                        <div class="col-12 text-center py-8 text-muted">Belum ada checklist untuk APAR ini.</div>
                                    @endforelse
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
