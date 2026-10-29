<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail APAR {{ $apar->kode_qr }}</title>
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: #f3f6f9; }
        .scan-page { max-width: 760px; margin: 0 auto; padding: 24px 16px 48px; }
        .scan-hero { padding: 24px; color: #fff; border-radius: 20px; background: linear-gradient(115deg,#173b68,#2469a8 60%,#3f91c7); }
        .scan-card { border: 1px solid #edf0f4; border-radius: 18px; box-shadow: 0 10px 28px rgba(16,24,40,.06); }
        .scan-label { color: #98a2b3; font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        @media (max-width: 575px) { .scan-page { padding: 14px 12px 32px; } .scan-hero { padding: 20px; } }
    </style>
</head>
<body>
    <main class="scan-page">
        <section class="scan-hero mb-5">
            <span class="badge badge-light-warning fw-bold mb-3">SIKECIL · KESELAMATAN KEBAKARAN</span>
            <h1 class="text-white fw-bolder mb-2">Detail APAR</h1>
            <p class="text-white-50 mb-0">Informasi unit dan checklist pemeriksaan melalui pemindaian QR.</p>
        </section>

        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center mb-5">{{ session('success') }}</div>
        @endif

        <section class="scan-card card mb-5">
            <div class="card-body p-5 p-md-7">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-5">
                    <div>
                        <div class="scan-label mb-1">Kode APAR</div>
                        <h2 class="text-gray-900 fw-bolder mb-1">{{ $apar->kode_qr }}</h2>
                        <div class="text-muted">{{ $apar->jenis_apar }} · {{ $apar->ukuran }}</div>
                    </div>
                    @php
                        $conditionClass = match ($apar->kondisi) {
                            'Baik' => 'badge-light-success',
                            'Rusak' => 'badge-light-danger',
                            'Habis' => 'badge-light-warning',
                            default => 'badge-light-secondary',
                        };
                    @endphp
                    <span class="badge {{ $conditionClass }} fs-6">{{ $apar->kondisi ?: 'Belum dicatat' }}</span>
                </div>
                <div class="row g-4">
                    <div class="col-6">
                        <div class="scan-label mb-1">Lokasi</div>
                        <div class="text-gray-800 fw-bold">{{ $apar->lokasi }}</div>
                    </div>
                    <div class="col-6">
                        <div class="scan-label mb-1">Ukuran tabung</div>
                        <div class="text-gray-800 fw-bold">{{ $apar->ukuran }}</div>
                    </div>
                    <div class="col-6">
                        <div class="scan-label mb-1">Jenis APAR</div>
                        <div class="text-gray-800 fw-bold">{{ $apar->jenis_apar }}</div>
                    </div>
                    <div class="col-6">
                        <div class="scan-label mb-1">Kedaluwarsa</div>
                        <div class="text-gray-800 fw-bold">{{ $apar->expire_date?->format('d M Y') ?? 'Belum diatur' }}</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="scan-card card mb-5">
            <div class="card-body p-5 p-md-7">
                <div class="d-flex align-items-start gap-3 mb-4">
                    <span class="symbol symbol-45px symbol-circle bg-light-primary">
                        <span class="symbol-label text-primary"><i class="fas fa-clipboard-check fs-2"></i></span>
                    </span>
                    <div>
                        <h2 class="text-gray-900 fw-bolder fs-4 mb-1">Checklist APAR</h2>
                        <p class="text-muted mb-0">Tahun pemeriksaan {{ $sessionYear }}.</p>
                    </div>
                </div>
                @if ($latestCheck)
                    <div class="alert alert-light d-flex flex-column mb-4">
                        <span class="fw-bold text-gray-800">Pemeriksaan terakhir: {{ $latestCheck->created_at?->format('d M Y, H:i') }}</span>
                        <span class="text-muted">Oleh {{ $latestCheck->user->nama ?? 'Petugas' }}</span>
                    </div>
                @else
                    <p class="text-muted mb-4">Belum ada pemeriksaan pada tahun ini.</p>
                @endif
                <a href="{{ route('apar.check.create', $apar->id) }}" class="btn btn-primary w-100 py-3">
                    <i class="fas fa-check-circle me-2"></i>Mulai Checklist APAR
                </a>
                <p class="text-muted fs-8 text-center mt-3 mb-0">Silakan masuk dengan akun SiKecil untuk menyimpan pemeriksaan.</p>
            </div>
        </section>
        <p class="text-muted fs-8 text-center">SiKecil · Sistem Kesehatan Cilincing</p>
    </main>
</body>
</html>
