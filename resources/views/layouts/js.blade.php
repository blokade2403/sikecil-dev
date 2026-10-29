 <script>
     $(document).ready(function() {

         let table = $('#kt_customers_table').DataTable({
             pageLength: 5,
             searching: true,
             paging: true,
             ordering: true,
             info: true,
             lengthChange: false,

             // HILANGKAN SEARCH DEFAULT DATATABLES
             dom: 'rtip',

             language: {
                 paginate: {
                     previous: "Prev",
                     next: "Next"
                 }
             }
         });

         // Custom Search
         $('#customSearch').on('keyup', function() {
             table.search(this.value).draw();
         });

         // Custom Show Entries
         $('#customLength').on('change', function() {
             table.page.len(this.value).draw();
         });

     });
 </script>

 @if (session('success'))
     <script>
         Swal.fire({
             icon: 'success',
             title: 'Berhasil',
             text: '{{ session('success') }}',
             showConfirmButton: false,
             timer: 2500
         });
     </script>
 @endif

 @if (session('error'))
     <script>
         Swal.fire({
             icon: 'error',
             title: 'Gagal',
             text: '{{ session('error') }}',
             showConfirmButton: false,
             timer: 2500
         });
     </script>
 @endif

 @if ($errors->any())
     <script>
         Swal.fire({
             icon: 'warning',
             title: 'Validasi Error',
             html: `
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            `,
         });
     </script>
 @endif

 <script>
     document.querySelectorAll('.form-delete').forEach(form => {

         form.addEventListener('submit', function(e) {

             e.preventDefault();

             Swal.fire({
                 title: 'Yakin hapus data?',
                 text: "Data yang dihapus tidak bisa dikembalikan!",
                 icon: 'warning',
                 showCancelButton: true,
                 confirmButtonColor: '#d33',
                 cancelButtonColor: '#6c757d',
                 confirmButtonText: 'Ya, Hapus!',
                 cancelButtonText: 'Batal'
             }).then((result) => {

                 if (result.isConfirmed) {
                     form.submit();
                 }

             });

         });

     });
 </script>

 <script>
     document.querySelectorAll('.form-submit').forEach(form => {

         form.addEventListener('submit', function(e) {

             e.preventDefault();

             Swal.fire({
                 title: 'Apakah anda yakin?',
                 text: "Pastikan data yang anda input sudah benar",
                 icon: 'question',
                 showCancelButton: true,
                 confirmButtonColor: '#009ef7',
                 cancelButtonColor: '#6c757d',
                 confirmButtonText: 'Ya, Simpan!',
                 cancelButtonText: 'Batal'
             }).then((result) => {

                 if (result.isConfirmed) {

                     Swal.fire({
                         title: 'Menyimpan...',
                         text: 'Data sedang diproses',
                         allowOutsideClick: false,
                         didOpen: () => {
                             Swal.showLoading()
                         }
                     });

                     form.submit();
                 }

             });

         });

     });
 </script>

 <script>
     $('#waktu_rockport,#nadi').on('keyup change', function() {

         let waktu = parseFloat($('#waktu_rockport').val()) || 0;
         let nadi = parseFloat($('#nadi').val()) || 0;

         if (waktu > 0 && nadi > 0) {
             let vo2 = 132.853 -
                 (0.0769 * 70) -
                 (0.3877 * 40) +
                 (6.315 * 1) -
                 (3.2649 * waktu) -
                 (0.1565 * nadi);

             vo2 = vo2.toFixed(2);

             $('#vo2max').html(vo2);

             let status = '';
             let frekuensi = '';
             let durasi = '';
             let tipe = '';

             if (vo2 < 30) {
                 status = 'Kurang';

                 frekuensi = '2x/minggu';

                 durasi = '20 menit';

                 tipe = 'Latihan aerobik tipe 1';
             } else if (vo2 < 40) {
                 status = 'Cukup';

                 frekuensi = '3x/minggu';

                 durasi = '30 menit';

                 tipe = 'Latihan aerobik tipe 1 & 2';
             } else if (vo2 < 50) {
                 status = 'Baik';

                 frekuensi = '4x/minggu';

                 durasi = '40 menit';

                 tipe = 'Latihan aerobik tipe 2';
             } else {
                 status = 'Sangat Baik';

                 frekuensi = '5x/minggu';

                 durasi = '60 menit';

                 tipe = 'Intensitas tinggi';
             }

             $('#status').html(status);

             $('#zona').html('150-170 bpm');

             $('#status_input').val(status);
             $('#zona_input').val('150-170 bpm');

             $('#frekuensi_input').val(frekuensi);
             $('#durasi_input').val(durasi);
             $('#tipe_input').val(tipe);

             $('#vo2_max_input').val(vo2);
         }

     });
 </script>


<script>

$('#employee_id').change(function(){

    let selected = $(this).find(':selected');

    $('#umur').val(
        selected.data('umur')
    );

    let jk = selected.data('jk');

    $('#jenis_kelamin').val(jk);

    $('#jenis_kelamin_view').val(
        jk == 'L'
        ? 'Laki-Laki'
        : 'Perempuan'
    );

});

function hitungIMT()
{
    let tb = parseFloat(
        $('#tinggi_badan').val()
    );

    let bb = parseFloat(
        $('#berat_badan').val()
    );

    if(tb > 0 && bb > 0)
    {
        let meter = tb / 100;

        let imt = bb / (meter * meter);

        $('#imt').val(
            imt.toFixed(2)
        );

        let kategori = '';

        if(imt < 17)
        {
            kategori = 'SK - Sangat Kurus';
        }
        else if(imt < 18.5)
        {
            kategori = 'K - Kurus';
        }
        else if(imt <= 25)
        {
            kategori = 'N - Normal';
        }
        else if(imt <= 27)
        {
            kategori = 'G - Gemuk';
        }
        else
        {
            kategori = 'OB - Obesitas';
        }

        $('#kategori').val(kategori);
    }
}

$('#tinggi_badan,#berat_badan')
.on('keyup change', function(){

    hitungIMT();

});

</script>
<script>
$(document).on('click','.btn-program-latihan',function(){

    $('#waktu_rockport, #nadi').val('');
    $('#vo2max, #status, #zona_nadi').text('-');
    $('#frekuensi_view, #durasi_view, #tipe_view').text('-');
    $('#vo2_max_input, #status_input, #zona_input, #frekuensi_input, #durasi_input, #tipe_input').val('');

    $('#health_check_id').val(
        $(this).data('id')
    );

    $('#pegawai_nama').val(
        $(this).data('nama')
    );

    $('#pegawai_umur').val(
        $(this).data('umur')
    );

    $('#pegawai_imt').val(
        $(this).data('imt')
    );

});

$('#waktu_rockport,#nadi').on('keyup change', function(){

    let waktu = parseFloat(
        $('#waktu_rockport').val()
    ) || 0;

    let nadi = parseFloat(
        $('#nadi').val()
    ) || 0;

    if(waktu > 0 && nadi > 0)
    {
        let vo2 =
            132.853
            - (3.2649 * waktu)
            - (0.1565 * nadi);

        vo2 = vo2.toFixed(2);

        $('#vo2max').html(vo2);

        let status = '';

        if(vo2 < 30)
        {
            status = 'Kurang';
        }
        else if(vo2 < 40)
        {
            status = 'Cukup';
        }
        else if(vo2 < 50)
        {
            status = 'Baik';
        }
        else
        {
            status = 'Baik Sekali';
        }

        $('#status').html(status);

        $('#zona_nadi').html(
            '150-170 bpm'
        );

        $('#vo2_max_input').val(vo2);
        $('#status_input').val(status);
        $('#zona_input').val('150-170 bpm');
        $('#frekuensi_input').val('3x/minggu');
        $('#durasi_input').val('30 menit');
        $('#tipe_input').val('Aerobik');

        $('#frekuensi_view').text($('#frekuensi_input').val());
        $('#durasi_view').text($('#durasi_input').val());
        $('#tipe_view').text($('#tipe_input').val());
    } else {
        $('#vo2max, #status, #zona_nadi').text('-');
        $('#frekuensi_view, #durasi_view, #tipe_view').text('-');
        $('#vo2_max_input, #status_input, #zona_input, #frekuensi_input, #durasi_input, #tipe_input').val('');
    }

});
</script>

<script>
   $(document).on('click', '.btn-detail', function () {

    $('#detail_nama').text($(this).data('nama'));
    $('#detail_nip').text($(this).data('nip'));
    $('#detail_unit').text($(this).data('unit'));
    $('#detail_tanggal').text($(this).data('tanggal'));
    $('#detail_umur').text($(this).data('umur') + ' Tahun');

    let jk = $(this).data('jk');

    $('#detail_jk').text(
        jk == 'L' ? 'Laki-Laki' : 'Perempuan'
    );

    $('#detail_tb').text(
        $(this).data('tb') + ' cm'
    );

    $('#detail_bb').text(
        $(this).data('bb') + ' kg'
    );

    $('#detail_imt').text(
        $(this).data('imt')
    );

    $('#detail_kategori').text(
        $(this).data('kategori')
    );

});
</script>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById('giziChart');

    if (!ctx || typeof window.healthChartData === 'undefined') {
        return;
    }

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Normal', 'Kurang', 'Lebih'],
            datasets: [{
                data: [
                    window.healthChartData.normal,
                    window.healthChartData.kurang,
                    window.healthChartData.lebih
                ],
                backgroundColor: [
                    '#50CD89',
                    '#FFC700',
                    '#F1416C'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            cutout: '75%',

            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

});

</script>

<script>
$(document).on('shown.bs.modal', '.modal', function () {

    $(this).find('select[data-control="select2"]').each(function () {

        if ($(this).data('select2')) {
            $(this).select2('destroy');
        }

        $(this).select2({
            dropdownParent: $(this).closest('.modal'),
            width: '100%'
        });

    });

});
</script>

