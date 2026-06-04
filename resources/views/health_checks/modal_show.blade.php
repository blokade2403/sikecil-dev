<div class="modal fade" id="modalDetailHealthCheck" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h2 class="fw-bolder">
                    Detail Health Check
                </h2>

                <div class="btn btn-icon btn-sm btn-active-icon-primary"
                    data-bs-dismiss="modal">

                    <span class="svg-icon svg-icon-1">
                        <svg width="24" height="24" viewBox="0 0 24 24"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6 18L18 6M6 6L18 18"
                                stroke="black"
                                stroke-width="2"
                                stroke-linecap="round" />
                        </svg>
                    </span>

                </div>
            </div>

            <div class="modal-body">

                <div class="row">

                    {{-- PROFILE --}}
                    <div class="col-lg-4">

                        <div class="card card-flush border">

                            <div class="card-body text-center">

                                <div class="symbol symbol-100px symbol-circle mb-5">
                                    <span
                                        class="symbol-label bg-light-primary text-primary fw-bold fs-1">
                                        HC
                                    </span>
                                </div>

                                <h3 id="detail_nama"
                                    class="fw-bolder mb-2">
                                </h3>

                                <div id="detail_nip"
                                    class="text-muted mb-3">
                                </div>

                                <span
                                    id="detail_unit_badge"
                                    class="badge badge-light-primary fs-7">
                                </span>

                                <div class="separator my-5"></div>

                                <div class="d-flex flex-stack mb-3">
                                    <span class="text-muted">Tanggal Test</span>
                                    <span id="detail_tanggal"
                                        class="fw-bold"></span>
                                </div>

                                <div class="d-flex flex-stack mb-3">
                                    <span class="text-muted">Umur</span>
                                    <span id="detail_umur"
                                        class="fw-bold"></span>
                                </div>

                                <div class="d-flex flex-stack">
                                    <span class="text-muted">Jenis Kelamin</span>
                                    <span id="detail_jk"
                                        class="fw-bold"></span>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- DATA KESEHATAN --}}
                    <div class="col-lg-8">

                        <div class="row g-5">

                            <div class="col-md-4">
                                <div class="card card-flush border">
                                    <div class="card-body text-center">

                                        <div class="text-gray-400 mb-2">
                                            Tinggi Badan
                                        </div>

                                        <div id="detail_tb"
                                            class="fs-2 fw-bolder text-primary">
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card card-flush border">
                                    <div class="card-body text-center">

                                        <div class="text-gray-400 mb-2">
                                            Berat Badan
                                        </div>

                                        <div id="detail_bb"
                                            class="fs-2 fw-bolder text-success">
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card card-flush border">
                                    <div class="card-body text-center">

                                        <div class="text-gray-400 mb-2">
                                            IMT
                                        </div>

                                        <div id="detail_imt"
                                            class="fs-2 fw-bolder text-warning">
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="card mt-5 border">

                            <div class="card-header">
                                <div class="card-title">
                                    Status Gizi
                                </div>
                            </div>

                            <div class="card-body">

                                <div class="text-center">

                                    <span id="detail_kategori"
                                        class="badge badge-light-success fs-2 px-8 py-4">
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>