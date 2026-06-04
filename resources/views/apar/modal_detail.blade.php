 @foreach ($apars as $apar)
<div class="modal fade" id="aparModal{{ $apar->id }}" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            {{-- Header --}}
            <div class="modal-header">
                <div>
                    <h2 class="fw-bolder mb-1">
                        Detail APAR
                    </h2>
                    <div class="text-muted fs-7">
                        {{ $apar->lokasi }} • {{ $apar->kode_qr }}
                    </div>
                </div>

                <div class="btn btn-icon btn-sm btn-active-light-primary"
                    data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-2"></i>
                </div>
            </div>

            {{-- Body --}}
            <div class="modal-body py-10 px-lg-17">

                <div class="row g-6">

                    {{-- LEFT --}}
                    <div class="col-lg-4">

                        <div class="card card-flush shadow-sm">

                            <div class="card-header">
                                <div class="card-title">
                                    <h3>Informasi APAR</h3>
                                </div>
                            </div>

                            <div class="card-body text-center">

                                <div class="mb-7">
                                    <img class="w-175px"
                                        src="https://quickchart.io/qr?text={{ urlencode(route('apar.detail.qr',$apar->kode_qr)) }}&size=250">
                                </div>

                                <div class="separator separator-dashed mb-6"></div>

                                <div class="d-flex flex-column">

                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="text-gray-600">Kode QR</span>
                                        <span class="fw-bold">
                                            {{ $apar->kode_qr }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="text-gray-600">Lokasi</span>
                                        <span class="fw-bold">
                                            {{ $apar->lokasi }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="text-gray-600">Jenis</span>
                                        <span class="fw-bold">
                                            {{ $apar->jenis_apar }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="text-gray-600">Ukuran</span>
                                        <span class="fw-bold">
                                            {{ $apar->ukuran }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="text-gray-600">Expire Date</span>
                                        <span class="fw-bold text-danger">
                                            {{ \Carbon\Carbon::parse($apar->expire_date)->format('d M Y') }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <span class="text-gray-600">Status</span>

                                        <span class="badge badge-light-success">
                                            {{ $apar->kondisi }}
                                        </span>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- RIGHT --}}
                    <div class="col-lg-8">

                        <div class="card card-flush shadow-sm">

                            <div class="card-header">
                                <div class="card-title">
                                    <h3>Checklist APAR</h3>
                                </div>
                            </div>

                            <div class="card-body">

                                <form method="POST"
                                    action="{{ route('apar.check.store') }}">
                                    @csrf

                                    <input type="hidden"
                                        name="apar_id"
                                        value="{{ $apar->id }}">

                                    <div class="row g-5">

                                        <div class="col-md-6">
                                            <label class="required form-label">
                                                Selang
                                            </label>

                                            <select name="selang"
                                                class="form-select form-select-solid">
                                                <option value="1">Baik</option>
                                                <option value="0">Rusak</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="required form-label">
                                                Pengunci
                                            </label>

                                            <select name="pengunci"
                                                class="form-select form-select-solid">
                                                <option value="1">Baik</option>
                                                <option value="0">Rusak</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="required form-label">
                                                Isi Tabung
                                            </label>

                                            <select name="isi_tabung"
                                                class="form-select form-select-solid">
                                                <option value="1">Penuh</option>
                                                <option value="0">Kosong</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="required form-label">
                                                Kondisi Fisik
                                            </label>

                                            <select name="kondisi_fisik"
                                                class="form-select form-select-solid">
                                                <option value="1">Baik</option>
                                                <option value="0">Rusak</option>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">
                                                Catatan
                                            </label>

                                            <textarea class="form-control form-control-solid"
                                                rows="4"
                                                name="catatan"></textarea>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit"
                                                class="btn btn-primary">
                                                <i class="ki-duotone ki-check fs-2"></i>
                                                Simpan Checklist
                                            </button>
                                        </div>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                    {{-- HISTORY --}}
                    <div class="col-12">

                        <div class="card card-flush shadow-sm">

                            <div class="card-header">
                                <div class="card-title">
                                    <h3>Riwayat Checklist</h3>
                                </div>

                                <div class="card-toolbar">
                                    <span class="badge badge-light-primary">
                                        {{ $apar->checks->count() }} Data
                                    </span>
                                </div>
                            </div>

                            <div class="card-body">

                                <div class="timeline-label">

                                    @forelse($apar->checks as $check)

                                        <div class="timeline-item">

                                            <div class="timeline-label fw-bold text-gray-800 fs-7">
                                                {{ $check->created_at->format('d/m/Y H:i') }}
                                            </div>

                                            <div class="timeline-badge">
                                                <i class="fa fa-genderless text-primary fs-1"></i>
                                            </div>

                                            <div class="fw-mormal timeline-content text-muted ps-3">

                                                <span class="fw-bold text-dark">
                                                    {{ $check->user->name ?? '-' }}
                                                </span>

                                                @if($check->kondisi_fisik)
                                                    <span class="badge badge-light-success ms-2">
                                                        Baik
                                                    </span>
                                                @else
                                                    <span class="badge badge-light-danger ms-2">
                                                        Rusak
                                                    </span>
                                                @endif

                                                <div class="mt-2">
                                                    {{ $check->catatan ?? '-' }}
                                                </div>

                                            </div>

                                        </div>

                                    @empty

                                        <div class="text-center py-10 text-muted">
                                            Belum ada checklist
                                        </div>

                                    @endforelse

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

 @endforeach
