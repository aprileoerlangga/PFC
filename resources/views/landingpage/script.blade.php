<script src="{{ asset('public/assets/js/jquery.js') }}"></script>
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

    function Validation(params) {
        $('#' + params.id).validate({
            rules: params.rules,
            messages: params.messages,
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
            confirmButtonText: "Ya",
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