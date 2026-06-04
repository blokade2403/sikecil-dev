 @foreach ($employees as $item)
     <div class="modal fade" id="kt_modal_edit_user_{{ $item->id }}" tabindex="-1" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered mw-650px">
             <div class="modal-content rounded">

                 <!--begin::Modal header-->
                 <div class="modal-header pb-0 border-0 justify-content-end">
                     <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">

                         <span class="svg-icon svg-icon-1">
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none">

                                 <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                     transform="rotate(-45 6 17.3137)" fill="black" />

                                 <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                     transform="rotate(45 7.41422 6)" fill="black" />
                             </svg>
                         </span>
                     </div>
                 </div>
                 <!--end::Modal header-->

                 <!--begin::Modal body-->
                 <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                     <form action="{{ route('employees.update', $item->id) }}" method="POST" class="form">
                         @csrf
                         @method('PUT')
                         <!--begin::Heading-->
                         <div class="mb-13 text-center">
                             <h1 class="mb-3">Edit Employee</h1>

                             <div class="text-muted fw-bold fs-5">
                                 Silahkan ubah data karyawan sesuai kebutuhan
                             </div>
                         </div>
                         <!--end::Heading-->

                         <!-- Nama -->
                         <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Nama</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nama Pegawai sesuai dengan data kepegawaian"
                                 aria-label="Nama Pegawai sesuai dengan data kepegawaian"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter Nama Pegawai"
                             name="nama" value="{{ old('nama', $item->nama) }}" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">NIP Pegawai</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nomor Induk Pegawai atau NRK Pegawai"
                                 aria-label="Nomor Induk Pegawai atau NRK Pegawai"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter NIP Pegawai"
                             name="nip" value="{{ old('nip', $item->nip) }}" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                      <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">NIK</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nomor Induk Penduduk atau NRK Pegawai"
                                 aria-label="Nomor Induk Penduduk atau NRK Pegawai"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter NIK"
                             name="nik" value="{{ old('nik', $item->nik) }}" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                       <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Tanggal Lahir</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Tanggal Lahir Pegawai"
                                 aria-label="Tanggal Lahir Pegawai"></i>
                         </label>
                         <input type="date" class="form-control form-control-solid" placeholder="Enter Tanggal Lahir"
                             name="tanggal_lahir" value="{{ old('tanggal_lahir', $item->tanggal_lahir?->format('Y-m-d')) }}" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>

                      <div class="row g-9 mb-8">
                         <!--begin::Col-->
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Telepon</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Tanggal Lahir Pegawai"
                                 aria-label="Tanggal Lahir Pegawai"></i>
                         </label>
                         <input type="number" class="form-control form-control-solid" placeholder="Enter Telepon"
                             name="telepon" value="{{ old('telepon', $item->telepon) }}" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="col-md-6 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Email</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Tanggal Lahir Pegawai"
                                 aria-label="Tanggal Lahir Pegawai"></i>
                         </label>
                         <input type="email" class="form-control form-control-solid" placeholder="Enter Email"
                             name="email" value="{{ old('email', $item->email) }}" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     </div>
                      <div class="row g-9 mb-8">
                         <!--begin::Col-->
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Golongan Darah</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Tanggal Lahir Pegawai"
                                 aria-label="Tanggal Lahir Pegawai"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter Golongan Darah"
                             name="golongan_darah" value="{{ old('golongan_darah', $item->golongan_darah) }}" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="col-md-6 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Agama</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Tanggal Lahir Pegawai"
                                 aria-label="Tanggal Lahir Pegawai"></i>
                         </label>
                       <select class="form-select" name="agama" data-control="select2"
    data-placeholder="Pilih Agama">

    <option value="">Pilih Agama</option>

    <option value="Islam"
        {{ old('agama', $item->agama) == 'Islam' ? 'selected' : '' }}>
        Islam
    </option>

    <option value="Kristen"
        {{ old('agama', $item->agama) == 'Kristen' ? 'selected' : '' }}>
        Kristen
    </option>

    <option value="Katolik"
        {{ old('agama', $item->agama) == 'Katolik' ? 'selected' : '' }}>
        Katolik
    </option>

    <option value="Hindu"
        {{ old('agama', $item->agama) == 'Hindu' ? 'selected' : '' }}>
        Hindu
    </option>

    <option value="Buddha"
        {{ old('agama', $item->agama) == 'Buddha' ? 'selected' : '' }}>
        Buddha
    </option>

    <option value="Konghucu"
        {{ old('agama', $item->agama) == 'Konghucu' ? 'selected' : '' }}>
        Konghucu
    </option>

</select>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     </div>

                      <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Alamat</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Alamat sesuai dengan data kepegawaian"
                                 aria-label="Alamat sesuai dengan data kepegawaian"></i>
                         </label>
                         <textarea class="form-control form-control-solid" placeholder="Enter Alamat"
                             name="alamat" required>{{ $item->alamat }}</textarea>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                       <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Tanggal Masuk</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Tanggal Masuk Pegawai"
                                 aria-label="Tanggal Masuk Pegawai"></i>
                         </label>
                         <input type="date" class="form-control form-control-solid" placeholder="Enter Tanggal Masuk"
                             name="tanggal_masuk" value="{{ old('tanggal_masuk', $item->tanggal_masuk) }}" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="row g-9 mb-8">
                         <!--begin::Col-->
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                             <label class="required fs-6 fw-bold mb-2">Jenis Kelamin</label>
                             <select class="form-select" name="jenis_kelamin" data-control="select2"
                                 data-placeholder="Select an option">
                                 <option value="" data-select2-id="select2-data-63-6qoa">Select user...
                                 </option>
                                     <option value="L"
                                         {{ old('jenis_kelamin', $item->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                                         Laki-laki
                                     </option>
                                     <option value="P"
                                         {{ old('jenis_kelamin', $item->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                                         Perempuan
                                     </option>
                             </select>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <!--end::Col-->
                         <!--begin::Col-->
                          <div class="col-md-6 fv-row">
                             <label class="required fs-6 fw-bold mb-2">Unit</label>
                             <select class="form-select" name="unit_id" data-control="select2"
                                 data-placeholder="Select an option">
                                 <option value="" data-select2-id="select2-data-63-6qoa">Select user...
                                 </option>
                                 @foreach ($units as $unit)
                                     <option value="{{ $unit->id }}"
                                         {{ old('unit_id', $item->unit_id) == $unit->id ? 'selected' : '' }}>
                                         {{ $unit->nama_unit }}
                                     </option>
                                 @endforeach
                             </select>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-6 fv-row">
                             <label class="required fs-6 fw-bold mb-2">Jabatan</label>
                             <select class="form-select" name="position_id" data-control="select2"
                                 data-placeholder="Select an option">
                                 <option value="" data-select2-id="select2-data-63-6qoa">Select user...
                                 </option>
                                 @foreach ($positions as $position)
                                     <option value="{{ $position->id }}"
                                         {{ old('position_id', $item->position_id) == $position->id ? 'selected' : '' }}>
                                         {{ $position->nama_jabatan }}
                                     </option>
                                 @endforeach
                             </select>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                          <div class="col-md-6 fv-row">
                             <label class="required fs-6 fw-bold mb-2">Status Kepegawaian</label>
                             <select class="form-select" name="status_kepegawaian" data-control="select2"
                                 data-placeholder="Select an option">
                                 <option value="" data-select2-id="select2-data-63-6qoa">Select user...
                                 </option>
                                 <option value="Tetap"
                                     {{ old('status_kepegawaian', $item->status_kepegawaian) == 'Tetap' ? 'selected' : '' }}>
                                     Tetap
                                 </option>
                                 <option value="Kontrak"
                                     {{ old('status_kepegawaian', $item->status_kepegawaian) == 'Kontrak' ? 'selected' : '' }}>
                                     Kontrak
                                 </option>
                                 <option value="Magang"
                                     {{ old('status_kepegawaian', $item->status_kepegawaian) == 'Magang' ? 'selected' : '' }}>
                                     Magang
                                 </option>
                                 <option value="Outsourcing"
                                     {{ old('status_kepegawaian', $item->status_kepegawaian) == 'Outsourcing' ? 'selected' : '' }}>
                                     Outsourcing
                                 </option>
                             </select>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <!--end::Col-->
                     </div>
                     <div class="d-flex flex-stack mb-8">
                         <!--begin::Label-->
                         <div class="me-5">
                             <label class="fs-6 fw-bold">Status Aktif User</label>
                             <div class="fs-7 fw-bold text-muted">
                                 Status aktif untuk login
                             </div>
                         </div>
                         <!--end::Label-->

                         <!--begin::Switch-->
                         <label class="form-check form-switch form-check-custom form-check-solid">
                             <input class="form-check-input" type="checkbox" name="status_aktif" value="Aktif"
                                 {{ old('status_aktif', $item->status_aktif) == 'Aktif' ? 'checked' : '' }}>
                             <span class="form-check-label fw-bold text-muted">
                                 Aktif
                             </span>
                         </label>
                         <!--end::Switch-->
                     </div>
                     <!--end::Input group-->
                     <!--begin::Actions-->
                     <div class="text-center">
                         <button type="reset" id="kt_modal_new_target_cancel"
                             class="btn btn-light me-3">Cancel</button>
                         <button type="submit" id="kt_modal_new_target_submit" class="btn btn-primary">
                             <span class="indicator-label">Submit</span>
                             <span class="indicator-progress">Please wait...
                                 <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                         </button>
                     </div>
                     <!--end::Actions-->
                     <div></div>
                 </form>

                 </div>
                 <!--end::Modal body-->

             </div>
         </div>
     </div>
 @endforeach
