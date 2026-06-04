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
                     action="{{ route('accidents.store') }}" method="post" enctype="multipart/form-data">
                     @csrf
                     <div class="mb-13 text-center">
                         <h1 class="mb-3">Set First Target</h1>
                         <div class="text-muted fw-bold fs-5">If you need more info, please check
                             <a href="#" class="fw-bolder link-primary">Project Guidelines</a>.
                         </div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Tipe Accident Report</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nama Pegawai sesuai dengan data kepegawaian"
                                 aria-label="Nama Pegawai sesuai dengan data kepegawaian"></i>
                         </label>
                          <select  name="tipe" class="form-select" data-control="select2">
                             <option value="">Pilih Tipe</option>
                             <option value="accident">Accident</option>
                             <option value="incident">Incident</option>
                             <option value="near_miss">Near Miss</option>
                         </select>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Tanggal Accident</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Tanggal Test Kesehatan"
                                 aria-label="Tanggal Test Kesehatan"></i>
                         </label>
                         <input type="date" class="form-control form-control-solid" placeholder="Enter Tanggal Test"
                             name="tanggal" value="{{ date('Y-m-d') }}">
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Tempat Accident</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Tanggal Test Kesehatan"
                                 aria-label="Tanggal Test Kesehatan"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter Tanggal Test"
                             name="tempat">
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="row g-9 mb-8">
                         <!--begin::Col-->
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Tanggal</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                     data-bs-original-title="Umur Pegawai" aria-label="Umur Pegawai"></i>
                             </label>
                             <input type="date" class="form-control form-control-solid" name="tanggal">
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-6 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Waktu Kejadian</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                     data-bs-original-title="Enter waktu Kejadian"
                                     aria-label="Enter waktu Kejadian"></i>
                             </label>
                             <input type="time" name="jam"
                                 class="form-control form-control-solid" placeholder="Enter waktu Kejadian">
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Uraian Kejadian</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nomor Induk Penduduk atau NRK Pegawai"
                                 aria-label="Nomor Induk Penduduk atau NRK Pegawai"></i>
                         </label>
                         <textarea class="form-control form-control-solid" name="uraian" rows="3" placeholder="Enter Uraian Kejadian"></textarea>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Sumber Kecelakaan</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nomor Induk Penduduk atau NRK Pegawai"
                                 aria-label="Nomor Induk Penduduk atau NRK Pegawai"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter NIK"
                             name="sumber_kecelakaan">
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="row g-9 mb-8">
                         <!--begin::Col-->
                         <div class="col-md-4 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Jumlah Korban</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                     title="" data-bs-original-title="Tinggi Badan Pegawai"
                                     aria-label="Tinggi Badan Pegawai"></i>
                             </label>
                             <input type="text" class="form-control form-control-solid" name="jumlah_korban">
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-4 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Laki-Laki</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                     title="" data-bs-original-title="Berat Badan Pegawai"
                                     aria-label="Berat Badan Pegawai"></i>
                             </label>
                             <input type="number" value="0" min="0" id="laki_laki"
                                 class="form-control form-control-solid" name="laki_laki">
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                         <div class="col-md-4 fv-row fv-plugins-icon-container">
                             <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                                 <span class="required">Perempuan</span>
                                 <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip"
                                     title="" data-bs-original-title="Berat Badan Pegawai"
                                     aria-label="Berat Badan Pegawai"></i>
                             </label>
                             <input type="number" value="0" min="0" id="perempuan"
                                 class="form-control form-control-solid" name="perempuan">
                             <div class="fv-plugins-message-container invalid-feedback"></div>
                         </div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Nama Korban (Pegawai)</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nama Pegawai sesuai dengan data kepegawaian"
                                 aria-label="Nama Pegawai sesuai dengan data kepegawaian"></i>
                         </label>
                         <select class="form-select" data-control="select2" name="employee_ids[]" required>
                             @foreach ($employees as $emp)
                                 <option value="{{ $emp->id }}">
                                     {{ $emp->nama }}
                                 </option>
                             @endforeach
                         </select>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                         <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Tingkat Cedera</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nama Pegawai sesuai dengan data kepegawaian"
                                 aria-label="Nama Pegawai sesuai dengan data kepegawaian"></i>
                         </label>
                         <select class="form-select" data-control="select2" name="tingkat_cedera" required>
                            <option value="ringan">Ringan</option>
                                 <option value="berat">Berat</option>
                                 <option value="meninggal">Meninggal</option>
                         </select>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                      <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Cedera (Bagian Tubuh)</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nomor Induk Penduduk atau NRK Pegawai"
                                 aria-label="Nomor Induk Penduduk atau NRK Pegawai"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter NIK"
                             name="cedera">
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                        <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Saksi</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nomor Induk Penduduk atau NRK Pegawai"
                                 aria-label="Nomor Induk Penduduk atau NRK Pegawai"></i>
                         </label>
                         <input type="text" class="form-control form-control-solid" placeholder="Enter NIK"
                             name="saksi">
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                   <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Tindak Lanjut</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nomor Induk Penduduk atau NRK Pegawai"
                                 aria-label="Nomor Induk Penduduk atau NRK Pegawai"></i>
                         </label>
                         <textarea class="form-control form-control-solid" name="tindak_lanjut" rows="3" placeholder="Enter Tindak Lanjut"></textarea>
                         <div class="fv-plugins-message-container invalid-feedback"></div>
                     </div>
                     <div class="d-flex flex-column mb-8 fv-row fv-plugins-icon-container">
                         <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                             <span class="required">Foto Kejadian</span>
                             <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title=""
                                 data-bs-original-title="Nomor Induk Penduduk atau NRK Pegawai"
                                 aria-label="Nomor Induk Penduduk atau NRK Pegawai"></i>
                         </label>
                         <input type="file" class="form-control form-control-solid" name="foto" accept="image/*">
                          <div class="form-text">Maksimal ukuran file 2MB. Format: JPG, PNG, JPEG.</div>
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

     <script>
     document.addEventListener('DOMContentLoaded', function() {

         const employeeSelect = document.getElementById('employee_select');
         const container = document.getElementById('injury_container');

         employeeSelect.addEventListener('change', function() {

             container.innerHTML = '';

             const selected = Array.from(this.selectedOptions)
                 .map(option => option.value);

             selected.forEach(function(employeeId) {

                 const employeeName = document.querySelector(
                     `#employee_select option[value="${employeeId}"]`
                 ).text;

                 const html = `
                <div class="border p-3 mb-3">

                    <strong>${employeeName}</strong>

                    <div class="row mt-2">

                        <div class="col-md-6">
                            <label>Tingkat Cedera</label>
                            <select name="severity[${employeeId}]"
                                    class="form-control"
                                    required>
                                <option value="">-- Pilih --</option>
                                <option value="ringan">Ringan</option>
                                <option value="berat">Berat</option>
                                <option value="meninggal">Meninggal</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Deskripsi Cedera</label>
                            <input type="text"
                                   name="injury_description[${employeeId}]"
                                   class="form-control"
                                   placeholder="Keterangan cedera">
                        </div>

                    </div>

                </div>
            `;

                 container.insertAdjacentHTML('beforeend', html);

             });

         });

     });
 </script>