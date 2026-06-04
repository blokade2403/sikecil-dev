<div class="modal fade"
    id="modalProgramLatihan"
    tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form action="{{ route('fitness-program.store') }}"
                method="POST">

                @csrf

                <div class="modal-header">

                    <h2>Program Latihan Kebugaran</h2>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <input type="hidden"
                        name="health_check_id"
                        id="health_check_id">

                    <div class="row mb-5">

                        <div class="col-md-6">

                            <label class="form-label">
                                Nama Pegawai
                            </label>

                            <input type="text"
                                id="pegawai_nama"
                                class="form-control"
                                readonly>

                        </div>

                        <div class="col-md-3">

                            <label class="form-label">
                                Umur
                            </label>

                            <input type="text"
                                id="pegawai_umur"
                                class="form-control"
                                readonly>

                        </div>

                        <div class="col-md-3">

                            <label class="form-label">
                                IMT
                            </label>

                            <input type="text"
                                id="pegawai_imt"
                                class="form-control"
                                readonly>

                        </div>

                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6">

                            <label class="required form-label">
                                Waktu Rockport (Menit)
                            </label>

                            <input type="number"
                                step="0.01"
                                name="waktu_rockport"
                                id="waktu_rockport"
                                class="form-control">

                        </div>

                        <div class="col-md-6">

                            <label class="required form-label">
                                Denyut Nadi
                            </label>

                            <input type="number"
                                name="nadi"
                                id="nadi"
                                class="form-control">

                        </div>

                    </div>

                    <hr>

                    <div class="row mt-5">

                        <div class="col-md-4">

                            <div class="card bg-light-primary">

                                <div class="card-body text-center">

                                    <h5>VO2 Max</h5>

                                    <h2 id="vo2max">
                                        -
                                    </h2>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="card bg-light-success">

                                <div class="card-body text-center">

                                    <h5>Status</h5>

                                    <h2 id="status">
                                        -
                                    </h2>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="card bg-light-warning">

                                <div class="card-body text-center">

                                    <h5>Zona Nadi</h5>

                                    <h2 id="zona_nadi">
                                        -
                                    </h2>

                                </div>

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

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">

                        Tutup

                    </button>

                    <button type="submit"
                        class="btn btn-primary">

                        Simpan Program

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>