<style>
    .fitness-program-modal { overflow: hidden; border: 0; border-radius: 18px; box-shadow: 0 24px 70px rgba(16,24,40,.2); }
    .fitness-program-modal .modal-header {
        padding: 1.5rem 1.75rem; border: 0;
        background: linear-gradient(115deg, #173b68 0%, #2469a8 60%, #3f91c7 100%);
    }
    .fitness-program-modal .modal-header h2 { color: #fff; }
    .fitness-program-modal .modal-header p { color: rgba(255,255,255,.75); }
    .fitness-program-modal .fitness-profile,
    .fitness-program-modal .fitness-result,
    .fitness-program-modal .fitness-recommendation { border: 1px solid #edf0f4; border-radius: 14px; }
    .fitness-program-modal .fitness-profile { background: #f8fafc; }
    .fitness-program-modal .fitness-result { height: 100%; }
</style>

<div class="modal fade" id="modalProgramLatihan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content fitness-program-modal">
            <form action="{{ route('fitness-program.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <div>
                        <span class="badge badge-light-warning fw-bold mb-2">KEBUGARAN PEGAWAI</span>
                        <h2 class="fw-bolder mb-1">Program Latihan Kebugaran</h2>
                        <p class="mb-0">Masukkan hasil tes Rockport untuk menghitung rekomendasi latihan.</p>
                    </div>
                    <button type="button" class="btn btn-icon btn-sm btn-active-light-primary text-white"
                        data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="fas fa-times fs-3"></i>
                    </button>
                </div>

                <div class="modal-body p-5 p-lg-8">
                    <input type="hidden" name="health_check_id" id="health_check_id">

                    <div class="fitness-profile p-5 mb-6">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span class="symbol symbol-50px symbol-circle bg-light-primary">
                                <span class="symbol-label text-primary"><i class="fas fa-user fs-2"></i></span>
                            </span>
                            <div>
                                <div class="text-gray-900 fw-bolder">Data pegawai</div>
                                <div class="text-muted fs-7">Pemeriksaan yang akan dibuatkan program</div>
                            </div>
                        </div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="pegawai_nama" class="form-label text-muted">Nama pegawai</label>
                                <input type="text" id="pegawai_nama" class="form-control form-control-solid" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="pegawai_umur" class="form-label text-muted">Umur</label>
                                <input type="text" id="pegawai_umur" class="form-control form-control-solid" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="pegawai_imt" class="form-label text-muted">IMT</label>
                                <input type="text" id="pegawai_imt" class="form-control form-control-solid" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <h3 class="text-gray-900 fw-bolder fs-4 mb-1">Hasil tes</h3>
                        <span class="text-muted fs-7">Lengkapi waktu dan denyut nadi untuk melihat hasil perhitungan.</span>
                    </div>
                    <div class="row g-4 mb-6">
                        <div class="col-md-6">
                            <label for="waktu_rockport" class="required form-label">Waktu Rockport (menit)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" name="waktu_rockport" id="waktu_rockport"
                                    class="form-control" placeholder="Contoh: 15.5">
                                <span class="input-group-text">menit</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="nadi" class="required form-label">Denyut nadi</label>
                            <div class="input-group">
                                <input type="number" min="1" name="nadi" id="nadi" class="form-control"
                                    placeholder="Masukkan denyut nadi">
                                <span class="input-group-text">bpm</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                        <div>
                            <h3 class="text-gray-900 fw-bolder fs-4 mb-1">Hasil dan rekomendasi</h3>
                            <span class="text-muted fs-7">Nilai akan diperbarui setelah hasil tes diisi.</span>
                        </div>
                        <i class="fas fa-heartbeat text-primary fs-2x"></i>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="fitness-result card card-flush bg-light-primary">
                                <div class="card-body p-5">
                                    <div class="text-muted fs-7 mb-2">VO₂ Max</div>
                                    <div id="vo2max" class="text-primary fw-bolder fs-2x">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fitness-result card card-flush bg-light-success">
                                <div class="card-body p-5">
                                    <div class="text-muted fs-7 mb-2">Status kebugaran</div>
                                    <div id="status" class="text-success fw-bolder fs-2x">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="fitness-result card card-flush bg-light-warning">
                                <div class="card-body p-5">
                                    <div class="text-muted fs-7 mb-2">Zona nadi</div>
                                    <div id="zona_nadi" class="text-warning fw-bolder fs-2x">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="fitness-recommendation p-5 mt-5">
                        <h4 class="text-gray-900 fw-bolder mb-4">Rencana latihan yang disarankan</h4>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="text-muted fs-8 fw-bold text-uppercase mb-1">Frekuensi</div>
                                <div id="frekuensi_view" class="text-gray-800 fw-bold">-</div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted fs-8 fw-bold text-uppercase mb-1">Durasi</div>
                                <div id="durasi_view" class="text-gray-800 fw-bold">-</div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted fs-8 fw-bold text-uppercase mb-1">Jenis latihan</div>
                                <div id="tipe_view" class="text-gray-800 fw-bold">-</div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="vo2_max" id="vo2_max_input">
                    <input type="hidden" name="status" id="status_input">
                    <input type="hidden" name="zona_nadi" id="zona_input">
                    <input type="hidden" name="frekuensi" id="frekuensi_input">
                    <input type="hidden" name="durasi" id="durasi_input">
                    <input type="hidden" name="tipe_latihan" id="tipe_input">
                </div>

                <div class="modal-footer px-5 px-lg-8 pb-5 border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary px-6">Simpan Program</button>
                </div>
            </form>
        </div>
    </div>
</div>
