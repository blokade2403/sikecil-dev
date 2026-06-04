 <div class="modal fade" id="kt_modal_new_target" tabindex="-1" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered mw-650px">
         <div class="modal-content rounded">
             <div class="modal-header pb-0 border-0 justify-content-end">
                 <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                     <span class="svg-icon svg-icon-1">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                             fill="none">
                             <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                 transform="rotate(-45 6 17.3137)" fill="black"></rect>
                             <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                 transform="rotate(45 7.41422 6)" fill="black"></rect>
                         </svg>
                     </span>
                 </div>
             </div>
             <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                 <form id="kt_modal_new_target_form" class="form fv-plugins-bootstrap5 fv-plugins-framework form-submit"
                     action="{{ route('judul_headers.store') }}" method="post" enctype="multipart/form-data">
                     @csrf
                     <div class="mb-13 text-center">
                         <h1 class="mb-3">Set First Target</h1>
                         <div class="text-muted fw-bold fs-5">If you need more info, please check
                             <a href="#" class="fw-bolder link-primary">Project Guidelines</a>.
                         </div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Nama Instansi</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nama Instansi sesuai dengan data kepegawaian"
                                 aria-label="Nama Instansi sesuai dengan data kepegawaian"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter Nama Instansi"
                             name="nama_rs" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Alamat Instansi</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Alamat Instansi sesuai dengan data kepegawaian"
                                 aria-label="Alamat Instansi sesuai dengan data kepegawaian"></i>
                         </label>
                         <textarea class="form-control form-control-solid" placeholder="Enter Alamat Instansi" name="alamat_rs" rows="3"
                             required></textarea>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="row g-9 mb-8">
                         <!--begin::Col-->
                         <div class="col-md-4 fv-row fv-plugins-icon-container">
                             <label class="required fs-6 fw-bold mb-2">Telp</label>
                             <input type="text" class="form-control form-control-solid" placeholder="Enter Telp"
                                 name="tlp_rs" required>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-4 fv-row">
                             <label class="required fs-6 fw-bold mb-2">Wilayah</label>
                             <div class="position-relative d-flex align-items-center">
                                 <input class="form-control form-control-solid" placeholder="Enter Wilayah"
                                     name="wilayah" type="text" required>
                             </div>
                             <!--end::Input-->
                         </div>
                         <div class="col-md-4 fv-row">
                             <label class="required fs-6 fw-bold mb-2">Kode Pos</label>
                             <div class="position-relative d-flex align-items-center">
                                 <input class="form-control form-control-solid" placeholder="Enter Kode Pos"
                                     name="kode_pos" type="text" required>
                             </div>
                             <!--end::Input-->
                         </div>
                         <!--end::Col-->
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Email Instansi</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Email Instansi sesuai dengan data kepegawaian"
                                 aria-label="Email Instansi sesuai dengan data kepegawaian"></i>
                         </label>
                         <input type="email" class="form-control form-control-solid"
                             placeholder="Enter Email Instansi" name="email_rs" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Header 1</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Header 1 untuk tampilan"
                                 aria-label="Header 1 untuk tampilan"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter Header 1"
                             name="header1" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Header 2</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Header 2 untuk tampilan"
                                 aria-label="Header 2 untuk tampilan"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter Header 2"
                             name="header2" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Header 3</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Header 3 untuk tampilan"
                                 aria-label="Header 3 untuk tampilan"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter Header 3"
                             name="header3" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Header 4</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Header 4 untuk tampilan"
                                 aria-label="Header 4 untuk tampilan"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter Header 4"
                             name="header4" required>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="row g-9 mb-8">
                         <!--begin::Col-->
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                             <label class="required fs-6 fw-bold mb-2">Gambar 1</label>
                             <input type="file" class="form-control form-control-solid" placeholder="Enter Foto"
                                 name="gambar1" required>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <!--end::Col-->
                         <!--begin::Col-->
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                             <label class="required fs-6 fw-bold mb-2">Gambar 2</label>
                             <input type="file" class="form-control form-control-solid" placeholder="Enter Foto"
                                 name="gambar2" required>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                             <label class="required fs-6 fw-bold mb-2">Gambar 3</label>
                             <input type="file" class="form-control form-control-solid" placeholder="Enter Foto"
                                 name="gambar3" required>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                             <label class="required fs-6 fw-bold mb-2">Gambar 4</label>
                             <input type="file" class="form-control form-control-solid" placeholder="Enter Foto"
                                 name="gambar4" required>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                     </div>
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
                 <!--end:Form-->
             </div>
             <!--end::Modal body-->
         </div>
         <!--end::Modal content-->
     </div>
     <!--end::Modal dialog-->
 </div>
