{{-- <script src="{{ asset('public/assets/js/jquery.js') }}"></script> --}}
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="{{ asset('public/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('public/assets/vendors/apexcharts/apexcharts.js') }}"></script>
<script src="{{ asset('public/assets/js/pages/dashboard.js') }}"></script>
<script src="{{ asset('public/assets/vendors/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('public/assets/vendors/simple-datatables/simple-datatables.js') }}"></script>
<script src="{{ asset('public/assets/js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('public/assets/js/moment/moment.js') }}"></script>
<script src="{{ asset('public/assets/js/moment/id.min.js') }}"></script>
<script src="{{ asset('public/assets/vendors/summernote/summernote-lite.min.js') }}"></script>
<script src="{{ asset('public/assets/vendors/choices.js/choices.min.js') }}"></script>
<script src="{{ asset('public/assets/vendors/fontawesome/all.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
{{-- <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.bootstrap5.js"></script>

<script type="text/javascript">
    moment.locale('id');
    var lablesDataTables = {
        placeholder: "Cari...",
        searchTitle: "Cari data",
        pageTitle: "Halaman {page}",
        perPage: "{select}",
        noRows: "Tidak ada data yang tersedia pada tabel",
        info: "Menampilkan {start} ke {end} dari {rows} entri",
        noResults: "Tidak ada hasil yang cocok dengan permintaan pencarian Anda",
    }

    var languageDataTables = {
        language: {
            lengthMenu: "Tampilkan _MENU_ entri per halaman",
            zeroRecords: "Tidak ada data yang ditemukan",
            info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
            infoEmpty: "Tidak ada data tersedia",
            infoFiltered: "(difilter dari _MAX_ total entri)",
            search: "",
            searchPlaceholder: "Cari...",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Berikutnya",
                previous: "Sebelumnya"
            }
        }
    }

    function Validation(params) {
        $('#' + params.id).validate({
            rules: params.rules,
            messages: params.messages,
            // errorClass: 'invalid-feedback text-danger fw-light',
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid').addClass('is-valid');
            },
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback text-danger fw-light');
                if (element.hasClass("select2-hidden-accessible")) {
                    error.insertAfter(element.next(".select2"));
                } else {
                    if (element.hasClass("input-group-prepend")) {
                        error.insertAfter(element.next(".btn"));
                    } else {
                        error.insertAfter(element);
                    }
                }
            }
        });
    }

    const alertLoading = (message = 'Tunggu Sebentar') => {
        return Swal.fire({
            text: `${message}`,
            icon: 'info',
            title: "Sedang memuat",
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading()
            }
        })
    }

    const alertSuccess = (message) => {
        return Swal.fire({
            text: message,
            icon: 'success',
            title: 'Berhasil!',
            buttonsStyling: false,
            confirmButtonText: "Ya",
            customClass: {
                confirmButton: 'btn btn-dark text-white',
            }
        })
    }

    const alertBerhasil = (message) => {
        return Swal.fire({
            text: message,
            icon: 'success',
            title: 'Berhasil!',
            customClass: {
                confirmButton: 'btn',
            }
        })
    }

    const alertGagal = (message) => {
        return Swal.fire({
            text: message,
            icon: 'error',
            title: 'Gagal!',
            customClass: {
                confirmButton: 'btn',
            }
        })
    }

    const alertLengkapiData = (message = 'Lengkapi Data!') => {
        return Swal.fire({
            text: `${message}`,
            icon: 'error',
            title: 'Gagal!',
            customClass: {
                confirmButton: 'btn',
            }
        })
    }

    const alertError = (message) => {
        return Swal.fire({
            text: message,
            icon: 'error',
            title: 'Gagal!',
            buttonsStyling: false,
            confirmButtonText: "Ya",
            customClass: {
                confirmButton: 'btn btn-dark text-white ',
            }
        })
    }

    const alertWarning = (message) => {
        return Swal.fire({
            text: message,
            icon: 'warning',
            title: 'Perhatian!',
            buttonsStyling: false,
            confirmButtonText: "Keluar",
            customClass: {
                confirmButton: 'btn btn-dark text-white ',
            }
        })
    }

    const alertKonfirmasi = (message) => {
        return Swal.fire({
            text: message,
            icon: 'question',
            title: 'Perhatian!',
            buttonsStyling: false,
            confirmButtonText: "Ya",
            showCancelButton: true,
            reverseButtons: true,
            cancelButtonText: "Batal",
            customClass: {
                confirmButton: 'btn btn-info ms-2 ',
                cancelButton: 'btn btn-secondary border border-secondary '
            }
        })
    }

    const alertConfirm = (message) => {
        return Swal.fire({
            text: message,
            icon: 'warning',
            title: 'Perhatian!',
            buttonsStyling: false,
            confirmButtonText: "Ya",
            showCancelButton: true,
            cancelButtonText: "Batal",
            customClass: {
                confirmButton: 'btn btn-success text-white ',
                cancelButton: 'btn btn-danger ms-2',
            }
        })
    }

    const alertConfirmDelete = (message) => {
        return Swal.fire({
            title: 'Yakin Ingin Hapus?',
            text: message,
            icon: 'question',
            showCancelButton: true,
            cancelButtonText: "Batal",
            confirmButtonText: 'Hapus',
            reverseButtons: true,
            confirmButtonColor: 'red',
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-danger ms-2',
                cancelButton: 'btn btn-secondary'
            }
        })
    }

    const alertInternalError = () => {
        return Swal.fire({
            text: "Terjadi kesalahan saat mengirim data!",
            icon: 'error',
            title: 'Gagal!',
            buttonsStyling: false,
            confirmButtonText: "Ya",
            customClass: {
                confirmButton: 'btn btn-dark text-white ',
            }
        })
    }

    const select2Validate = () => {
        // validate select 2
        var selects = $('.select-2-form');
        selects.each(function() {
            var is_val = $(this).val();
            if (!is_val) {
                $(this).siblings('.select2-container').addClass('error');
            } else {
                $(this).siblings('.select2-container').removeClass('error');
            }
        });
    }

</script>

@yield('script')
<script src="{{ asset('public/assets/js/main.js') }}"></script>
<script type="text/javascript">
    // $(document).ready(function() {
    //     let titlePerPage = document.querySelector('.dataTable-top');
    //     titlePerPage.children[0].children[1].textContent = 'entri per halaman';
    //     var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    //     var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
    //         return new bootstrap.Tooltip(tooltipTriggerEl)
    //     });
    // });

    $('.logout').click(function() {
        Swal.fire({
            title: 'Anda Yakin?',
            text: "Anda akan logout!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Logout!',
            cancelButtonText: 'Tidak',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('logout') }}"
            }
        })
    });

    $(document).ready(function() {

        let currentUrl = "{{ url('/') }}" + window.location.pathname;
        $('.menu .sidebar-item').each(function() {
            let menuUrl = $(this).children('.sidebar-link').attr('href');
            if (currentUrl == menuUrl) {
                $(this).addClass('active');
            }
        });

    });

    $(document).on('change', '.select-2-form', function(e) {
        e.preventDefault();
        let is_val = $(this).val();
        if (is_val) {
            $(this).siblings('.select2-container').addClass('valid');
            $('#' + $(this).attr('id') + '-error').remove();
        }
    })

    $('#basic-modal').on('shown.bs.modal', function() {
        $(this).find('input:first').focus();
        const submitButton = $(this).find('#btn-simpan-modal');
        $(this).find('input').keypress(function(e) {
            if (e.which === 13) {
                e.preventDefault();
                submitButton.click();
            }
        });
    });

    $('#defaultSize').on('shown.bs.modal', function() {
        $(this).find('input:first').focus();
        const submitButton = $(this).find('#btn-accept-default-modal');
        $(this).find('input').keypress(function(e) {
            if (e.which === 13) {
                e.preventDefault();
                submitButton.click();
            }
        });
    });

    $('#xlarge-modal').on('shown.bs.modal', function() {
        $(this).find('input:first').focus();
        const submitButton = $(this).find('#btn-accept-extra-lg-modal');
        $(this).find('input').keypress(function(e) {
            if (e.which === 13) {
                e.preventDefault();
                submitButton.click();
            }
        });
    });

</script>

</html>
