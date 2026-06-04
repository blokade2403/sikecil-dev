 @foreach ($data as $item)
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
                     <form action="{{ route('accidents.update', $item->id) }}" method="POST" class="form">
                         @csrf
                         @method('PUT')
                         <!--begin::Heading-->
                         <div class="mb-13 text-center">
                             <h1 class="mb-3">Edit Accident Report</h1>

                             <div class="text-muted fw-bold fs-5">
                                 Silahkan ubah data laporan kecelakaan sesuai kebutuhan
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
                             name="tanggal_lahir" value="{{ old('tanggal_lahir', $item->tanggal_lahir) }}" required>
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
