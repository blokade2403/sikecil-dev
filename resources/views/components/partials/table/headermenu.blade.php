<div class="card border-0 overflow-hidden mb-6" style="border-radius:16px; background:linear-gradient(115deg,#173b68 0%,#2469a8 60%,#3f91c7 100%);">
    <div class="card-body p-6 p-lg-8">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-5">
            <div class="text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge badge-light-warning fw-bold">SIKECIL</span>
                    @if (!empty($title2))
                        <span class="text-white-50 fs-7">{{ $title2 }}</span>
                    @endif
                </div>
                <h1 class="text-white fw-bolder fs-2x mb-2">{{ $title ?? $title2 ?? 'Daftar Data' }}</h1>
                <p class="text-white-50 mb-0">Kelola dan pantau data {{ strtolower($title2 ?? 'halaman ini') }}.</p>
            </div>

            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="px-4 py-3 rounded" style="min-width:205px; border:1px solid rgba(255,255,255,.2); background:rgba(255,255,255,.1);">
                    <div class="text-white-50 fs-8 fw-bold text-uppercase mb-1">Tanggal dan waktu</div>
                    <div class="text-white fw-bold">{{ \Carbon\Carbon::now()->translatedFormat('D, d M Y · H:i') }}</div>
                </div>
                <a href="#kt_modal_new_target" class="btn btn-light-primary fw-bold px-5 py-3"
                    data-bs-toggle="modal" data-bs-target="#kt_modal_new_target">
                    <i class="fas fa-plus me-2"></i>Tambah Data
                </a>
            </div>
        </div>
    </div>
</div>
