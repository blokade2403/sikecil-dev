@foreach ($tahun_anggarans as $item)
    @php
        $isFailedEdit = old('_modal_context') === 'edit' && old('_tahun_anggaran_id') == $item->id;
    @endphp
    <div class="modal fade" id="modal_edit_tahun_anggaran_{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-3">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <span class="badge badge-light-primary fw-bold mb-2">PENGATURAN</span>
                        <h2 class="modal-title fw-bolder">Edit Tahun Anggaran</h2>
                        <div class="text-muted fs-7 mt-1">Perbarui nama dan status tahun anggaran ini.</div>
                    </div>
                    <button type="button" class="btn btn-icon btn-sm btn-light" data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form action="{{ route('tahun_anggarans.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal_context" value="edit">
                    <input type="hidden" name="_tahun_anggaran_id" value="{{ $item->id }}">
                    <div class="modal-body pt-5">
                        <div class="mb-5">
                            <label for="nama_tahun_anggaran_{{ $item->id }}" class="form-label required fw-bold">Nama tahun anggaran</label>
                            <input id="nama_tahun_anggaran_{{ $item->id }}" type="text" name="nama_tahun_anggaran"
                                class="form-control form-control-solid" value="{{ $isFailedEdit ? old('nama_tahun_anggaran', $item->nama_tahun_anggaran) : $item->nama_tahun_anggaran }}"
                                required maxlength="100">
                            @if ($isFailedEdit)
                                @error('nama_tahun_anggaran')<div class="text-danger fs-7 mt-1">{{ $message }}</div>@enderror
                            @endif
                        </div>
                        <div class="row g-5">
                            <div class="col-md-12">
                                <label for="status_{{ $item->id }}" class="form-label required fw-bold">Status</label>
                                <select id="status_{{ $item->id }}" name="status" class="form-select form-select-solid" required>
                                    <option value="aktif" @selected($isFailedEdit ? old('status', $item->status) === 'aktif' : $item->status === 'aktif')>Aktif</option>
                                    <option value="nonaktif" @selected($isFailedEdit ? old('status', $item->status) === 'nonaktif' : $item->status === 'nonaktif')>Nonaktif</option>
                                </select>
                                @if ($isFailedEdit)
                                    @error('status')<div class="text-danger fs-7 mt-1">{{ $message }}</div>@enderror
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-5"><i class="fas fa-check me-2"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
