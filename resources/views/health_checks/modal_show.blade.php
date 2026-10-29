<style>
    .health-detail-modal { overflow: hidden; border: 0; border-radius: 18px; box-shadow: 0 24px 70px rgba(16,24,40,.2); }
    .health-detail-modal .modal-header {
        padding: 1.5rem 1.75rem;
        border: 0;
        background: linear-gradient(115deg, #173b68 0%, #2469a8 60%, #3f91c7 100%);
    }
    .health-detail-modal .modal-header h2 { color: #fff; }
    .health-detail-modal .modal-header p { color: rgba(255,255,255,.75); }
    .health-detail-modal .health-detail-close { color: #fff; opacity: .85; }
    .health-detail-modal .health-profile-card,
    .health-detail-modal .health-measure-card,
    .health-detail-modal .health-status-card { border: 1px solid #edf0f4; border-radius: 14px; }
    .health-detail-modal .health-profile-card { background: #f8fafc; }
    .health-detail-modal .health-measure-card { height: 100%; }
</style>

<div class="modal fade" id="modalDetailHealthCheck" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content health-detail-modal">
            <div class="modal-header">
                <div>
                    <span class="badge badge-light-warning fw-bold mb-2">PEMERIKSAAN KESEHATAN</span>
                    <h2 class="fw-bolder mb-1">Detail Health Check</h2>
                    <p class="mb-0">Informasi identitas pegawai dan hasil pemeriksaan.</p>
                </div>
                <button type="button" class="btn btn-icon btn-sm btn-active-light-primary health-detail-close"
                    data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="fas fa-times fs-3"></i>
                </button>
            </div>

            <div class="modal-body p-5 p-lg-8">
                <div class="row g-5">
                    <div class="col-lg-4">
                        <div class="health-profile-card h-100 p-5 p-lg-6">
                            <div class="d-flex align-items-center gap-3 mb-5">
                                <span class="symbol symbol-60px symbol-circle bg-light-primary">
                                    <span class="symbol-label text-primary"><i class="fas fa-user fs-2x"></i></span>
                                </span>
                                <div>
                                    <div class="text-muted fs-8 fw-bold text-uppercase">Data pegawai</div>
                                    <span id="detail_unit_badge" class="badge badge-light-primary mt-1">-</span>
                                </div>
                            </div>

                            <h3 id="detail_nama" class="text-gray-900 fw-bolder fs-3 mb-1">-</h3>
                            <div class="text-muted mb-5">NIP <span id="detail_nip" class="text-gray-700 fw-semibold">-</span></div>

                            <div class="separator my-4"></div>
                            <div class="d-flex justify-content-between gap-3 py-2">
                                <span class="text-muted">Tanggal pemeriksaan</span>
                                <span id="detail_tanggal" class="text-gray-800 fw-bold text-end">-</span>
                            </div>
                            <div class="d-flex justify-content-between gap-3 py-2">
                                <span class="text-muted">Umur</span>
                                <span id="detail_umur" class="text-gray-800 fw-bold text-end">-</span>
                            </div>
                            <div class="d-flex justify-content-between gap-3 py-2">
                                <span class="text-muted">Jenis kelamin</span>
                                <span id="detail_jk" class="text-gray-800 fw-bold text-end">-</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <h3 class="text-gray-900 fw-bolder fs-4 mb-1">Hasil pengukuran</h3>
                                <span class="text-muted fs-7">Ringkasan indikator fisik pegawai</span>
                            </div>
                            <i class="fas fa-notes-medical text-primary fs-2x"></i>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="health-measure-card card card-flush bg-light-primary">
                                    <div class="card-body p-4 p-lg-5">
                                        <span class="text-muted fs-7">Tinggi badan</span>
                                        <div id="detail_tb" class="text-primary fw-bolder fs-2x mt-2">-</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="health-measure-card card card-flush bg-light-success">
                                    <div class="card-body p-4 p-lg-5">
                                        <span class="text-muted fs-7">Berat badan</span>
                                        <div id="detail_bb" class="text-success fw-bolder fs-2x mt-2">-</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="health-measure-card card card-flush bg-light-warning">
                                    <div class="card-body p-4 p-lg-5">
                                        <span class="text-muted fs-7">Indeks massa tubuh</span>
                                        <div id="detail_imt" class="text-warning fw-bolder fs-2x mt-2">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="health-status-card mt-5 p-5">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <div>
                                    <h4 class="text-gray-900 fw-bolder mb-1">Status gizi</h4>
                                    <span class="text-muted fs-7">Kategori berdasarkan hasil IMT</span>
                                </div>
                                <span id="detail_kategori" class="badge badge-light-success fs-3 px-5 py-3">-</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
