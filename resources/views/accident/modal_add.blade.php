<div class="modal fade" id="kt_modal_new_target" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded">
            <div class="modal-header">
                <h2 class="modal-title">Tambah Laporan Kecelakaan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('accidents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label class="form-label required">Tipe laporan</label>
                            <select name="tipe" class="form-select" required>
                                <option value="">Pilih tipe</option>
                                <option value="accident" @selected(old('tipe') === 'accident')>Accident</option>
                                <option value="incident" @selected(old('tipe') === 'incident')>Incident</option>
                                <option value="near_miss" @selected(old('tipe') === 'near_miss')>Near Miss</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Tempat kejadian</label>
                            <input type="text" name="tempat" class="form-control" value="{{ old('tempat') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Waktu kejadian</label>
                            <input type="time" name="jam" class="form-control" value="{{ old('jam') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Saksi</label>
                            <textarea name="saksi" class="form-control" rows="2">{{ old('saksi') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Korban (pegawai)</label>
                            <select id="employee_select" name="employee_ids[]" class="form-select" data-control="select2" data-dropdown-parent="#kt_modal_new_target" multiple>
                                @foreach ($employees as $emp)
                                    <option value="{{ $emp->id }}" @selected(in_array($emp->id, old('employee_ids', [])))>{{ $emp->nama }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Pilih satu atau beberapa korban.</div>
                        </div>
                        <div class="col-12" id="injury_container"></div>
                        <div class="col-md-6">
                            <label class="form-label">Sumber kecelakaan</label>
                            <input type="text" name="sumber_kecelakaan" class="form-control" value="{{ old('sumber_kecelakaan') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tingkat cedera umum</label>
                            <select name="tingkat_cedera" class="form-select">
                                <option value="">Pilih tingkat</option>
                                <option value="ringan" @selected(old('tingkat_cedera') === 'ringan')>Ringan</option>
                                <option value="berat" @selected(old('tingkat_cedera') === 'berat')>Berat</option>
                                <option value="meninggal" @selected(old('tingkat_cedera') === 'meninggal')>Meninggal</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label required">Uraian kejadian</label>
                            <textarea name="uraian" class="form-control" rows="3" required>{{ old('uraian') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Cedera</label>
                            <input type="text" name="cedera" class="form-control" value="{{ old('cedera') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Tindak lanjut</label>
                            <textarea name="tindak_lanjut" class="form-control" rows="3">{{ old('tindak_lanjut') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Foto kejadian</label>
                            <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png">
                            <div class="form-text">Format JPG atau PNG, maksimal 2 MB.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const employeeSelect = document.getElementById('employee_select');
    const container = document.getElementById('injury_container');
    if (!employeeSelect || !container) return;

    employeeSelect.addEventListener('change', function () {
        const previous = new Map();
        container.querySelectorAll('[data-employee-id]').forEach((row) => {
            previous.set(row.dataset.employeeId, {
                severity: row.querySelector('[data-field="severity"]').value,
                description: row.querySelector('[data-field="description"]').value,
            });
        });

        container.innerHTML = '';
        Array.from(this.selectedOptions).forEach((option) => {
            const values = previous.get(option.value) || {};
            const row = document.createElement('div');
            row.className = 'border rounded p-4 mb-3';
            row.dataset.employeeId = option.value;
            row.innerHTML = `
                <strong></strong>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="form-label">Tingkat cedera <span class="text-muted fw-normal">(opsional)</span></label>
                        <select class="form-select" data-field="severity" name="severity[${option.value}]">
                            <option value="">Belum ditentukan</option>
                            <option value="ringan">Ringan</option>
                            <option value="berat">Berat</option>
                            <option value="meninggal">Meninggal</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Deskripsi cedera</label>
                        <input class="form-control" data-field="description" name="injury_description[${option.value}]" placeholder="Keterangan cedera">
                    </div>
                </div>`;
            row.querySelector('strong').textContent = option.text;
            row.querySelector('[data-field="severity"]').value = values.severity || '';
            row.querySelector('[data-field="description"]').value = values.description || '';
            container.appendChild(row);
        });
    });
    employeeSelect.dispatchEvent(new Event('change'));
});
</script>
