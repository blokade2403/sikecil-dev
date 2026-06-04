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
                     action="{{ route('health-checks.store') }}" method="post">
                     @csrf
                     <div class="mb-13 text-center">
                         <h1 class="mb-3">Set First Target</h1>
                         <div class="text-muted fw-bold fs-5">If you need more info, please check
                             <a href="#" class="fw-bolder link-primary">Project Guidelines</a>.
                         </div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Nama</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nama Pegawai sesuai dengan data kepegawaian"
                                 aria-label="Nama Pegawai sesuai dengan data kepegawaian"></i>
                         </label>
                         <select name="employee_id" id="employee_id" aria-label="Select a Timezone" data-control="select2"
                             data-placeholder="Pilih Data Pegawai" class="form-select form-select-solid form-select-lg">
                             <option value="">Pilih Pegawai</option>
                             @foreach ($employees as $employee)
                                 <option value="{{ $employee->id }}"
                                     data-umur="{{ \Carbon\Carbon::parse($employee->tanggal_lahir)->age }}"
                                     data-jk="{{ $employee->jenis_kelamin }}">
                                     {{ $employee->nama }}
                                     -
                                     {{ $employee->nip }}
                                 </option>
                             @endforeach
                         </select>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Tanggal Test</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Tanggal Test Kesehatan"
                                 aria-label="Tanggal Test Kesehatan"></i>
                         </label>
                         <input type="date" class="form-control form-control-solid" placeholder="Enter Tanggal Test"
                             name="tanggal_test" value="{{ date('Y-m-d') }}">
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="row g-9 mb-8">
                         <!--begin::Col-->
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Umur</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                     data-bs-original-title="Umur Pegawai" aria-label="Umur Pegawai"></i>
                             </label>
                             <input type="number" id="umur" class="form-control form-control-solid" name="umur"
                                 readonly>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Jenis Kelamin</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                     data-bs-original-title="Jenis Kelamin Pegawai"
                                     aria-label="Jenis Kelamin Pegawai"></i>
                             </label>
                             <input type="text" id="jenis_kelamin_view" class="form-control form-control-solid"
                                 placeholder="Enter Jenis Kelamin" readonly>
                             <input type="hidden" id="jenis_kelamin" name="jenis_kelamin">
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                     </div>
                     <div class="row g-9 mb-8">
                         <!--begin::Col-->
                         <div class="col-md-4 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Tinggi Badan</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                     title="" data-bs-original-title="Tinggi Badan Pegawai"
                                     aria-label="Tinggi Badan Pegawai"></i>
                             </label>
                             <input type="number" id="tinggi_badan" step="0.01"
                                 class="form-control form-control-solid" name="tinggi_badan">
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-4 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Berat Badan</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                     title="" data-bs-original-title="Berat Badan Pegawai"
                                     aria-label="Berat Badan Pegawai"></i>
                             </label>
                             <input type="number" id="berat_badan" step="0.01"
                                 class="form-control form-control-solid" name="berat_badan">
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-4 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">IMT</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                     title="" data-bs-original-title="IMT Pegawai"
                                     aria-label="IMT Pegawai"></i>
                             </label>
                             <input type="text" id="imt" class="form-control form-control-solid"
                                 placeholder="Enter IMT" readonly>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Kategori Status Gizi</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nomor Induk Penduduk atau NRK Pegawai"
                                 aria-label="Nomor Induk Penduduk atau NRK Pegawai"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter NIK"
                             id="kategori" readonly>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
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
