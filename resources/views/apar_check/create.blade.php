<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checklist APAR {{ $apar->kode_qr }}</title>
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: #f3f6f9; }
        .check-page { max-width: 760px; margin: 0 auto; padding: 24px 16px 48px; }
        .check-hero { padding: 24px; color: #fff; border-radius: 20px; background: linear-gradient(115deg,#173b68,#2469a8 60%,#3f91c7); }
        .check-card { border: 1px solid #edf0f4; border-radius: 18px; box-shadow: 0 10px 28px rgba(16,24,40,.06); }
        @media (max-width: 575px) { .check-page { padding: 14px 12px 32px; } .check-hero { padding: 20px; } }
    </style>
</head>
<body>
    <main class="check-page">
        <section class="check-hero mb-5">
            <span class="badge badge-light-warning fw-bold mb-3">INSPEKSI · TAHUN {{ $sessionYear }}</span>
            <h1 class="text-white fw-bolder mb-2">Checklist APAR</h1>
            <p class="text-white-50 mb-0">{{ $apar->kode_qr }} · {{ $apar->lokasi }}</p>
        </section>
        <form action="{{ route('apar.check.store') }}" method="POST" class="check-card card">
            @csrf
            <input type="hidden" name="apar_id" value="{{ $apar->id }}">
            <div class="card-body p-5 p-md-7">
                @if ($errors->any())
                    <div class="alert alert-danger">Periksa kembali data checklist yang diisi.</div>
                @endif
                <div class="row g-4">
                    @foreach ([
                        'selang' => ['Selang', 'Baik', 'Rusak'],
                        'pengunci' => ['Pengunci dan segel', 'Baik', 'Rusak'],
                        'isi_tabung' => ['Isi tabung', 'Penuh', 'Kosong'],
                        'kondisi_fisik' => ['Kondisi fisik', 'Baik', 'Rusak'],
                    ] as $field => [$label, $good, $bad])
                        <div class="col-12 col-sm-6">
                            <label for="{{ $field }}" class="form-label fw-bold">{{ $label }} <span class="text-danger">*</span></label>
                            <select id="{{ $field }}" name="{{ $field }}" class="form-select form-select-solid @error($field) is-invalid @enderror" required>
                                <option value="1" @selected(old($field, '1') === '1')>{{ $good }}</option>
                                <option value="0" @selected(old($field) === '0')>{{ $bad }}</option>
                            </select>
                            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label for="catatan" class="form-label fw-bold">Catatan inspeksi</label>
                        <textarea id="catatan" name="catatan" rows="4" maxlength="2000" class="form-control form-control-solid @error('catatan') is-invalid @enderror" placeholder="Catat kondisi atau tindak lanjut yang diperlukan">{{ old('catatan') }}</textarea>
                        @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="d-flex flex-column flex-sm-row justify-content-end gap-3 mt-6">
                    <a href="{{ route('apar.detail.qr', $apar->kode_qr) }}" class="btn btn-light">Kembali ke Detail APAR</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check me-2"></i>Simpan Checklist</button>
                </div>
            </div>
        </form>
    </main>
</body>
</html>
