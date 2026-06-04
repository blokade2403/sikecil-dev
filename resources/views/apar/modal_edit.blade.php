 @foreach ($apars as $item)
     <div class="modal fade" id="editAparModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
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
                     <form action="{{ route('apar.update', $item->id) }}" method="POST" class="form">
                         @csrf
                         @method('PUT')
                         <!--begin::Heading-->
                         <div class="mb-13 text-center">
                             <h1 class="mb-3">Edit Apar</h1>

                             <div class="text-muted fw-bold fs-5">
                                 Silahkan ubah data apar sesuai kebutuhan
                             </div>
                         </div>
                         <!--end::Heading-->

                         <!-- Nama -->
                         <div class="row g-9 mb-8">
                             <div class="col-md-6 fv-row fv-plugins-icon-container">
                                 <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                     <span class="required">Jenis Apar</span>
                                     <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                         title="" data-bs-original-title="Tanggal Lahir Pegawai"
                                         aria-label="Tanggal Lahir Pegawai"></i>
                                 </label>
                                 <select class="form-select" name="jenis_apar" data-control="select2"
                                     data-placeholder="Select an option">
                                     <option value="" data-select2-id="select2-data-63-6qoa">Select user...
                                     </option>
                                     <option value="Powder"
                                         {{ old('jenis_apar', $item->jenis_apar) == 'Powder' ? 'selected' : '' }}>Powder
                                     </option>
                                     <option value="CO2"
                                         {{ old('jenis_apar', $item->jenis_apar) == 'CO2' ? 'selected' : '' }}>CO2
                                     </option>
                                 </select>
                                 <div class="fv-plugins-message-container invalid-feedback"></div>
                             </div>
                             <div class="col-md-6 fv-row fv-plugins-icon-container">
                                 <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                     <span class="required">Kondisi Apar</span>
                                     <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                         title="" data-bs-original-title="Tanggal Lahir Pegawai"
                                         aria-label="Tanggal Lahir Pegawai"></i>
                                 </label>
                                 <select class="form-select" name="kondisi" data-control="select2"
                                     data-placeholder="Select an option">
                                     <option value="" data-select2-id="select2-data-63-6qoa">Select user...
                                     </option>
                                     <option value="Baik"
                                         {{ old('kondisi', $item->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                                     <option value="Rusak"
                                         {{ old('kondisi', $item->kondisi) == 'Rusak' ? 'selected' : '' }}>Rusak
                                     </option>
                                     <option value="Habis"
                                         {{ old('kondisi', $item->kondisi) == 'Habis' ? 'selected' : '' }}>Habis
                                     </option>
                                 </select>
                                 <div class="fv-plugins-message-container invalid-feedback"></div>
                             </div>
                         </div>
                         <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Ukuran</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                     data-bs-original-title="Nama Pegawai sesuai dengan data kepegawaian"
                                     aria-label="Nama Pegawai sesuai dengan data kepegawaian"></i>
                             </label>
                             <input type="text" class="form-control form-control-solid" placeholder="Enter Ukuran"
                                 name="ukuran" value="{{ old('ukuran', $item->ukuran) }}" required>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Tanggal Expired</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                     data-bs-original-title="Nomor Induk Pegawai atau NRK Pegawai"
                                     aria-label="Nomor Induk Pegawai atau NRK Pegawai"></i>
                             </label>
                             <input type="date" class="form-control form-control-solid" name="expire_date"
                                 value="{{ old('expire_date', $item->expire_date?->format('Y-m-d')) }}" required>
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Lokasi Apar</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                     title="" data-bs-original-title="Nomor Induk Penduduk atau NRK Pegawai"
                                     aria-label="Nomor Induk Penduduk atau NRK Pegawai"></i>
                             </label>
                             <input type="text" class="form-control form-control-solid"
                                 placeholder="Enter Lokasi Apar" name="lokasi"
                                 value="{{ old('lokasi', $item->lokasi) }}" required>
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
