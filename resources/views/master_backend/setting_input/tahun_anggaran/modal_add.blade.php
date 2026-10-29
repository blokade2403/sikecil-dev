<div class="modal fade" id="kt_modal_new_target" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-3">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge badge-light-primary fw-bold mb-2">PENGATURAN</span>
                    <h2 class="modal-title fw-bolder">Tambah Tahun Anggaran</h2>
                    <div class="text-muted fs-7 mt-1">Isi nama tahun anggaran dan status yang berlaku.</div>
                </div>
                <button type="button" class="btn btn-icon btn-sm btn-light" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('tahun_anggarans.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_modal_context" value="add">
                <div class="modal-body pt-5">
                    <div class="mb-5">
                        <label for="nama_tahun_anggaran_add" class="form-label required fw-bold">Nama tahun anggaran</label>
                        <input id="nama_tahun_anggaran_add" type="text" name="nama_tahun_anggaran"
                            class="form-control form-control-solid @error('nama_tahun_anggaran') is-invalid @enderror"
                            value="{{ old('nama_tahun_anggaran') }}" placeholder="Contoh: 2026" required maxlength="100">
                        @error('nama_tahun_anggaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-5">
                        <div class="col-md-12">
                            <label for="status_add" class="form-label required fw-bold">Status</label>
                            <select id="status_add" name="status" class="form-select form-select-solid" required>
                                <option value="">Pilih status</option>
                                <option value="aktif" @selected(old('status') === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                            </select>
                            @error('status')<div class="text-danger fs-7 mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-5"><i class="fas fa-check me-2"></i>Simpan Tahun</button>
                </div>
            </form>
        </div>
    </div>
</div>
