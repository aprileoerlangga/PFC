@php
    use App\Models\Event;
@endphp
@extends('layout.main')
@section('title', 'Daftar Event/Lomba')
@section('content')
<style>
    .btn-group .btn {
        border-radius: 0;
    }
    .btn-group .btn:first-child {
        border-top-left-radius: 0.375rem;
        border-bottom-left-radius: 0.375rem;
    }
    .btn-group .btn:last-child {
        border-top-right-radius: 0.375rem;
        border-bottom-right-radius: 0.375rem;
    }

    /* Random Lapak Animation Styles */
    .lapak-number {
        transition: all 0.2s ease-in-out;
        transform: scale(1);
    }

    .lapak-number.pulse {
        animation: lapakPulse 0.4s ease-in-out;
    }

    @keyframes lapakPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); background-color: #ffc107; }
        100% { transform: scale(1); }
    }

    .lapak-number.reveal {
        animation: lapakReveal 0.3s ease-out;
    }

    @keyframes lapakReveal {
        0% {
            transform: scale(0.9);
            opacity: 0.8;
        }
        50% {
            transform: scale(1.05);
            opacity: 0.95;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .lapak-loading {
        animation: lapakBlink 0.8s ease-in-out infinite;
    }

    @keyframes lapakBlink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    /* Dropdown styles */
    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        z-index: 9999 !important;
        min-width: 10rem;
        padding: 0.5rem 0;
        margin: 0.125rem 0 0;
        font-size: 0.875rem;
        color: #212529;
        text-align: left;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, 0.15);
        border-radius: 0.375rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.175);
    }

    .dropdown-menu.show {
        display: block !important;
    }

    .dropdown-item {
        display: block;
        width: 100%;
        padding: 0.25rem 1rem;
        clear: both;
        font-weight: 400;
        color: #212529;
        text-align: inherit;
        text-decoration: none;
        white-space: nowrap;
        background-color: transparent;
        border: 0;
    }

    .dropdown-item:hover {
        color: #1e2125;
        background-color: #e9ecef;
    }

    .dropdown-divider {
        height: 0;
        margin: 0.5rem 0;
        overflow: hidden;
        border-top: 1px solid #e9ecef;
    }

    .dropdown-toggle::after {
        display: inline-block;
        margin-left: 0.255em;
        vertical-align: 0.255em;
        content: "";
        border-top: 0.3em solid;
        border-right: 0.3em solid transparent;
        border-bottom: 0;
        border-left: 0.3em solid transparent;
    }

    /* Table specific styles */
    .table .btn-group {
        display: flex;
        flex-wrap: nowrap;
    }

    .table .btn-group .btn {
        font-size: 0.875rem;
        padding: 0.25rem 0.5rem;
    }
</style>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Daftar Event/Lomba</h3>
                    <p class="text-subtitle text-muted">Halaman daftar event/lomba</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Daftar Event/Lomba</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex bd-highlight">
                    <h4 class="card-title me-auto p-2 bd-highlight">Daftar Event/Lomba</h4>
                    <button class="btn btn-primary p-2 bd-highlight btn-denah-lapak mx-2"><span
                            class="fa-fw select-all fas"></span> Denah Lapak</button>
                    <button class="btn btn-success p-2 bd-highlight btn-tambah-event"><span class="fa-fw select-all fas"></span> Tambah Data</button>
                </div>
            </div>
            <div class="card-body" style="overflow-x: auto">
                <div class="table">
                    <table class="table table-striped" id="table-content">
                        <thead>
                            <tr>
                                <th>Craeted At</th>
                                <th>Nama Event</th>
                                <th>Petugas Piket</th>
                                <th>Jenis</th>
                                <th>Tanggal Pelaksanaan</th>
                                <th>Status</th>
                                <th>Time Live</th>
                                <th>Jumlah Peserta</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('modal.modal-clasik')
    @include('modal.extra-large-modal')

@endsection
@section('script')
    <script>

        var event_status_publish = @json($event_status_publish);
        var petugas_pfc = @json($petugas_pfc);
        var jenis_lomba = @json($jenis_lomba);
        var tipe_pendaftaran = @json($tipe_pendaftaran);
        var map_lapak = @json($map_lapak);
        var map_lapak_v2 = @json($map_lapak_v2);
        var image_lapak = "{{ asset('public/assets/images/denah_lapak.jpg') }}";
        let token = $("meta[name='csrf-token']").attr("content");

        $(document).ready(function() {

            $('#table-content').DataTable({
                language: languageDataTables.language,
                processing: true,
                serverSide: true,
                destroy: true,
                searchDelay: 1000,
                scrollX: false,
                responsive: true,
                ajax: {
                    url: "{{ route('daftar.event') }}",
                    type: 'GET',
                    dataType: "json",
                    data: {
                        '_token' : token
                    }
                },
                columns: [
                    { data: 'created_at'},
                    { data: 'nama_perlombaan' },
                    { data: 'get_petugas_p_f_c.nama_member' },
                    { data: 'get_jenis_lomba.nama_lomba' },
                    { data: 'row.tanggal_input', className: 'text-center align-middle' },
                    { data: 'row.status', className: 'text-center align-middle' },
                    { data: 'row.status_live', className: 'text-center align-middle' },
                    { data: 'row.jumlah_peserta', className: 'text-center align-middle' },
                    { data: 'row.aksi', className: 'text-center align-middle', orderable: false,
                    searchable: false},
                ],
                columnDefs: [
                    {
                        target: 0,
                        visible: false,
                        searchable: false
                    }
                ],
                drawCallback: function() {
                    $('.dropdown-toggle').dropdown();
                    setTimeout(function() {
                        console.log('Looking for .btn-daftar-event elements');
                        $('.btn-daftar-event').each(function() {
                            var $this = $(this);
                            var eventData = $this.data('event');
                            console.log('Found btn-daftar-event with data:', eventData);
                            if (eventData && !$this.siblings('.dropdown').length) {
                                var eventCode = eventData.kd_event || 'EVT001';
                                var eventId = eventData.id_perlombaan || eventData.id_event;
                                console.log('Creating dropdown for event:', eventCode, eventId);
                                var tanpaPesertaDropdown = `
                                <div class="dropdown d-inline-block me-1">
                                    <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                        title="Pendaftaran Tanpa Peserta">
                                        <i class="fas fa-user-plus"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <h6 class="dropdown-header">Jumlah Anggota</h6>
                                        <a class="dropdown-item tanpa-peserta-option" href="#"
                                            data-event-id="${eventId}" data-jumlah="1">
                                            <i class="fas fa-user me-2"></i>1 Anggota</a>
                                        <a class="dropdown-item tanpa-peserta-option" href="#"
                                            data-event-id="${eventId}" data-jumlah="2">
                                            <i class="fas fa-users me-2"></i>2 Anggota</a>
                                        <a class="dropdown-item tanpa-peserta-option" href="#"
                                            data-event-id="${eventId}" data-jumlah="3">
                                            <i class="fas fa-users me-2"></i>3 Anggota</a>
                                        <a class="dropdown-item tanpa-peserta-option" href="#"
                                            data-event-id="${eventId}" data-jumlah="4">
                                            <i class="fas fa-users me-2"></i>4 Anggota</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item tanpa-peserta-option" href="#"
                                            data-event-id="${eventId}" data-jumlah="lainnya">
                                            <i class="fas fa-ellipsis-h me-2"></i>Lainnya</a>
                                    </div>
                                </div>`;
                                $this.before(tanpaPesertaDropdown);
                                console.log('Dropdown added successfully');
                            }
                        });

                        // Initialize tooltips
                        $('[title]').tooltip();
                    }, 100);
                }
            });

            var file_image = [];

            $('.btn-tambah-event').on('click', function(e) {
                e.preventDefault();
                $('#basic-modal').modal('show');
                $('#basic-modal').find('.btn-simpan-modal').removeClass('d-none');
                $('#basic-modal').find('.btn-simpan-modal').addClass('d-block');
                $('#basic-modal').find('.modal-title').text('Tambah Event/Lomba');
                var request = {};
                request.jenis = 'tambah';
                formInputEvent(request);
                $('.file-name-image').addClass('d-none');
                $('.file-name-image').removeClass('d-block');
            })

            $(document).on('click', '.btn-update-event', function(e) {
                e.preventDefault();
                $('#basic-modal').modal('show');
                $('#basic-modal').find('.btn-simpan-modal').removeClass('d-none');
                $('#basic-modal').find('.btn-simpan-modal').addClass('d-block');
                $('#basic-modal').find('.modal-title').text('Edit Event/Lomba');
                var data_event = $(this).data('event');
                var request = {};
                request.jenis = 'edit';
                formInputEvent(request);
                $('#id').val(data_event.id_perlombaan);
                $('#nama_lomba').val(data_event.nama_perlombaan);
                $('#id_petugas').val(data_event.id_petugas_pfc);
                $('#jenis_event').val(data_event.id_jenis_lomba);
                $('#status_publish').val(data_event.status_publish);
                var formatTanggal = moment(data_event.tanggal_mulai).format('YYYY-MM-DD');
                $('#tanggal_mulai').val(formatTanggal);
                $('#summernote').summernote('code', data_event.deskripsi);

                // file image
                if (data_event.file_images) {
                    $('.file-name-image').addClass('d-block');
                    $('.file-name-image').removeClass('d-none');
                    $('.file-name-image').text(data_event.file_images);
                }
            })

            $(document).on('click', '.btn-daftar-event', function(e) {
                e.preventDefault();
                let event = $(this).data('event');
                var max = 138;
                var terisi = [];
                var arrayNoPendaftaran = [];
                var noPendaftaran = 0;
                if (event.get_pendaftarans != null) {
                    event.get_pendaftarans.forEach((items, i) => {
                        arrayNoPendaftaran.push(items.no_pendaftaran);
                        items.get_lis_no_lapak.forEach((item, index) => {
                            if (!terisi.includes(item.no_lapak)) {
                                terisi.push(item.no_lapak);
                            }
                        })
                    })
                }

                arrayNoPendaftaran.sort((a, b) => a - b);
                noPendaftaran = arrayNoPendaftaran[arrayNoPendaftaran.length - 1] ?? 0;
                noPendaftaran += 1;
                if (noPendaftaran.toString().length == 1) {
                    noPendaftaran = '00' + noPendaftaran;
                } else if (noPendaftaran.toString().length == 2) {
                    noPendaftaran = '0' + noPendaftaran;
                } else {
                    noPendaftaran = noPendaftaran;
                }

                if (terisi.length == max) {
                    alertWarning('Lapak Sudah Tidak Tersedia!');
                    return false;
                }

                $('#basic-modal').modal('show');
                $('#basic-modal').find('.btn-simpan-modal').removeClass('d-none');
                $('#basic-modal').find('.btn-simpan-modal').addClass('d-block');
                $('#basic-modal').find('.modal-title').text('Daftar Event/Lomba');
                var request = {};
                request.jenis = 'pendaftaran';
                request.event = event;
                request.noPendaftaran = noPendaftaran;
                formDaftarEvent(request);
                $('#id_event').val(event.id_perlombaan);
            });

            // Handler untuk pendaftaran tanpa peserta
            // Handler untuk edit peserta
            $(document).on('click', '.btn-edit-peserta', function(e) {
                e.preventDefault();
                let lapakId = $(this).data('lapak-id');

                $('#basic-modal').modal('show');
                $('#basic-modal').find('.btn-simpan-modal').removeClass('d-none');
                $('#basic-modal').find('.btn-simpan-modal').addClass('d-block');
                $('#basic-modal').find('.modal-title').text('Edit Peserta Lapak');

                var request = {};
                request.jenis = 'edit-peserta';
                request.lapakId = lapakId;
                formEditPeserta(request);
            });

            // Handler untuk edit tanpa peserta
            $(document).on('click', '.btn-edit-tanpa-peserta', function(e) {
                e.preventDefault();
                let eventData = $(this).data('event');
                let pendaftaranData = $(this).data('pendaftaran');

                $('#extra-large-modal').modal('show');
                $('#extra-large-modal').find('.btn-simpan-modal').removeClass('d-none');
                $('#extra-large-modal').find('.btn-simpan-modal').addClass('d-block');
                $('#extra-large-modal').find('.modal-title').text('Edit Pendaftaran Tanpa Peserta');

                var request = {};
                request.jenis = 'edit-tanpa-peserta';
                request.event = eventData;
                request.pendaftaran = pendaftaranData;
                formEditTanpaPeserta(request);
            });

            // Handler untuk pendaftaran tanpa peserta dengan dropdown

            // Popup untuk pendaftaran tanpa peserta dengan nama dan random lapak
            function showRandomLapakPopup(eventId, jumlahAnggota) {
                Swal.fire({
                    title: 'Pendaftaran Tanpa Peserta',
                    html: `
                        <div class="text-center">
                            <div class="mb-3">
                                <label for="nama-peserta-input" class="form-label">Nama Peserta:</label>
                                <input type="text" id="nama-peserta-input" class="form-control"
                                       placeholder="Masukkan nama peserta" value="Peserta Tanpa Data">
                            </div>
                            <div class="mb-3">
                                <h5>Jumlah Anggota: ${jumlahAnggota}</h5>
                                <p class="text-muted">Nomor lapak akan muncul setelah di-random</p>
                                <div class="random-animation d-flex justify-content-center align-items-center flex-wrap" style="font-size: 2rem; font-weight: bold; color: #007bff; min-height: 80px; gap: 10px;">
                                    <span id="randomNumbers">🎲</span>
                                </div>
                            </div>
                            <div id="finalResult" style="display: none;">
                                <div class="alert alert-success">
                                    <h6>Nomor Lapak Terpilih:</h6>
                                    <div id="selectedNumbers" class="d-flex justify-content-center align-items-center flex-wrap" style="font-size: 1.5rem; font-weight: bold; gap: 15px;"></div>
                                </div>
                            </div>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-dice"></i> Mulai Random Lapak',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#007bff',
                    cancelButtonColor: '#dc3545',
                    allowOutsideClick: false,
                    preConfirm: () => {
                        const namaPeserta = document.getElementById('nama-peserta-input').value.trim();
                        const selectedNumbers = window.currentSelectedNumbers;

                        if (!namaPeserta) {
                            Swal.showValidationMessage('Nama peserta tidak boleh kosong');
                            return false;
                        }

                        if (!selectedNumbers || selectedNumbers.length === 0) {
                            // Start random process
                            startRandomLapak(eventId, jumlahAnggota, namaPeserta);
                            return false; // Prevent closing
                        }

                        return {
                            eventId: eventId,
                            lapakNumbers: selectedNumbers,
                            namaPeserta: namaPeserta,
                            jumlahAnggota: jumlahAnggota
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        simpanPendaftaranTanpaPeserta(
                            result.value.eventId,
                            result.value.jumlahAnggota,
                            result.value.lapakNumbers,
                            result.value.namaPeserta
                        );
                    }
                });
            }

            // Function untuk memulai random lapak
            function startRandomLapak(eventId, jumlahAnggota, namaPeserta) {
                const randomElement = document.getElementById('randomNumbers');
                const confirmButton = Swal.getConfirmButton();
                const finalResult = document.getElementById('finalResult');

                // Disable confirm button and change text
                confirmButton.disabled = true;
                confirmButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengacak...';

                let animationInterval;
                let animationCount = 0;
                const maxAnimations = 20; // About 3 seconds of animation

                // Start random number animation
                animationInterval = setInterval(() => {
                    // Generate random numbers for display
                    let displayNumbers = [];
                    for (let i = 0; i < jumlahAnggota; i++) {
                        displayNumbers.push(Math.floor(Math.random() * 100) + 1);
                    }
                    randomElement.textContent = displayNumbers.join(', ');

                    animationCount++;
                    if (animationCount >= maxAnimations) {
                        clearInterval(animationInterval);

                        // Get actual random numbers from backend
                        getRandomLapakNumbers(eventId, jumlahAnggota, function(actualNumbers) {
                            // Store for later use
                            window.currentSelectedNumbers = actualNumbers;

                            // Show final result with proper formatting
                            const numbersList = actualNumbers.map(num => `<span class="badge bg-primary fs-6 me-2">${num}</span>`).join('');
                            randomElement.innerHTML = numbersList;
                            finalResult.style.display = 'block';
                            document.getElementById('selectedNumbers').innerHTML = numbersList;

                            // Enable confirm button and change text
                            confirmButton.disabled = false;
                            confirmButton.innerHTML = '<i class="fas fa-save"></i> Simpan';
                        });
                    }
                }, 150); // Change numbers every 150ms
            }

            // Function untuk mendapatkan nomor lapak random dari backend

            // Function untuk menyimpan pendaftaran tanpa peserta
            function simpanPendaftaranTanpaPeserta(eventId, jumlahAnggota, lapakNumbers, namaPeserta) {
                var token = $("meta[name='csrf-token']").attr("content");

                $.ajax({
                    url: "{{ route('daftar') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'action': 'simpan_tanpa_peserta',
                        'id_event': eventId,
                        'lapak_numbers': lapakNumbers,
                        'nama_peserta': namaPeserta,
                        '_token': token
                    },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Menyimpan...',
                            text: 'Sedang menyimpan pendaftaran tanpa peserta',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(data) {
                        // Bagian ini sekarang HANYA untuk pendaftaran yang 100% berhasil
                        if (data.status == 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Reload the table to show new data
                                $('#table-content').DataTable().ajax.reload();
                            });
                        } else {
                            // Fallback jika ada pesan error tak terduga
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: data.message || 'Terjadi kesalahan saat menyimpan',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        // --- INI BAGIAN UNTUK MENANGKAP PENDAFTARAN GAGAL ---
                        Swal.close(); // Tutup loading alert

                        if (jqXHR.status === 400) {
                            let response = jqXHR.responseJSON;
                            if (response && response.lapak_status === 'penuh') {
                                // Jika error karena lapak penuh, tampilkan pop-up khusus
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Pendaftaran Gagal!',
                                    text: response.message, // Ambil pesan dari controller
                                });
                            } else {
                                // Untuk error validasi atau error 400 lainnya
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: response.message || 'Terjadi kesalahan validasi.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        } else {
                            // Untuk error server lainnya (500, dll)
                            let errorMessage = 'Terjadi kesalahan pada server. Silakan coba lagi.';
                            if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                                errorMessage = jqXHR.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: errorMessage,
                                confirmButtonText: 'OK'
                            });
                        }
                    }
                });
            }

            function formDaftarEvent(request) {
                var html = `
                    <div class="card border mb-3">
                        <div class="card-body">
                            <table class="table table-borderless table-detail-event">
                                <tbody>
                                <tr>
                                    <td scope="row" style="width: 25%; vertical-align: top;">Nama Event</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td>${request.event.nama_perlombaan}</td>
                                </tr>
                                <tr>
                                    <td scope="row" style="vertical-align: top;">Petugas Piket</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td>${request.event.get_petugas_p_f_c.id_member} - ${request.event.get_petugas_p_f_c.nama_member}</td>
                                </tr>
                                <tr>
                                    <td scope="row" style="vertical-align: top;">Jenis</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td>${request.event.get_jenis_lomba.nama_lomba}</td>
                                </tr>
                                <tr>
                                    <td scope="row" style="vertical-align: top;">Tanggal Pelaksanaan</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td style="vertical-align: top;">${moment(request.event.tanggal_mulai).format('LL')}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <input type="hidden" value="" class="form-control" id="id_event" name="id_event">
                    <div class="form-group">
                        <label for="no_pendaftaran">Member VIP <span class="fa-fw select-all fas" id="btn-info-vip" style="cursor:pointer;"></span></label>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="check-jenis-daftar">
                            <label class="form-check-label" id="label-jenis-daftar" for="flexSwitchCheckDefault">Off</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="no_pendaftaran">No Pendaftaran*</label>
                        <input value="${request.noPendaftaran}" type="text" class="form-control" id="no_pendaftaran" name="no_pendaftaran" required placeholder="No Pendaftaran" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_pendaftaran">Tanggal Pendaftaran*</label>
                        <input type="date" class="form-control" id="tanggal_pendaftaran" name="tanggal_pendaftaran" required placeholder="Tanggal Pendaftaran" readonly>
                    </div>
                    <div class="is-form-input-id-member">
                        <div class="form-group parent-error-label">
                            <select class="choices form-select w-100 select-2-form id_member" id="id_member" nama="id_member" required data-label="ID Member/No Telepon/Nama Member">
                            </select>
                        </div>
                    </div>
                    <div style="margin-top: -0.75rem; margin-bottom: 7px;" id="emailHelp" class="form-text">*Khusus member VIP hanya bisa individu</div>
                    <div class="form-group">
                        <label for="tipe_pendaftaran" class="form-label d-block">Tipe Pendaftaran*</label>
                        <select class="choices form-select js-example-basic-single w-100 select-2-form tipe_pendaftaran" name="tipe_pendaftaran" id="tipe_pendaftaran">
                            <option value="" selected disaabled>Pilih Tipe Pendaftaran</option>
                        </select>
                    </div>
                    <div class="form-input-random-lapak"></div>
                `;
                $('#basic-modal').find('.is-form-input').empty().append(html);
                var formatTanggal = moment().format('YYYY-MM-DD');
                $('#tanggal_pendaftaran').val(formatTanggal);

                // Clear any previous validation states
                setTimeout(() => {
                    $('.btn-simpan-modal').prop('disabled', false);
                    $('.is-invalid').removeClass('is-invalid');
                    $('.invalid-feedback').remove();
                }, 100);

                select2IdMember();
                addInputFormPendaftaran();
            }

            function formEditPeserta(params) {
                let html = `
                    <div class="row">
                        <div class="col-12">
                            <p class="mb-3">Edit data peserta untuk lapak ini</p>
                            <div class="mb-3">
                                <label class="form-label">Cari Member</label>
                                <input type="text" class="form-control" id="search-member-edit"
                                    placeholder="Masukkan ID Member, No Telp, atau Nama">
                                <div class="search-results-edit mt-2" style="display:none;"></div>
                            </div>

                            <div class="selected-member-edit" style="display:none;">
                                <div class="card border-success">
                                    <div class="card-body">
                                        <h6 class="card-title">Member Dipilih:</h6>
                                        <div class="member-info-edit"></div>
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="clearSelectedMemberEdit()">
                                            <i class="fas fa-times"></i> Hapus Pilihan
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" id="selected-member-id-edit" value="">
                            <input type="hidden" id="lapak-id-edit" value="${params.lapakId}">
                        </div>
                    </div>
                `;

                $('#basic-modal').find('.modal-body').html(html);
                $('#basic-modal').find('.btn-simpan-modal').attr('onclick', 'updatePesertaLapak()');

                // Setup search functionality
                $('#search-member-edit').on('input', function() {
                    const query = $(this).val();
                    if (query.length >= 2) {
                        searchMemberEdit(query);
                    } else {
                        $('.search-results-edit').hide();
                    }
                });
            }

            function searchMemberEdit(query) {
                $.ajax({
                    url: "{{ route('cari.peserta') }}",
                    method: 'POST',
                    data: {
                        search: query,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.data && response.data.length > 0) {
                            let html = '<div class="list-group">';
                            response.data.forEach(function(member) {
                                html += `
                                    <button type="button" class="list-group-item list-group-item-action"
                                        onclick="selectMemberEdit('${member.id_member}', '${member.nama}', '${member.no_telp}', '${member.asal_cabang}')">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">${member.nama}</h6>
                                            <small>${member.id_member}</small>
                                        </div>
                                        <p class="mb-1">${member.no_telp}</p>
                                        <small>${member.asal_cabang}</small>
                                    </button>
                                `;
                            });
                            html += '</div>';
                            $('.search-results-edit').html(html).show();
                        } else {
                            $('.search-results-edit').html('<div class="alert alert-info">Tidak ada member ditemukan</div>').show();
                        }
                    },
                    error: function() {
                        $('.search-results-edit').html('<div class="alert alert-danger">Error saat mencari member</div>').show();
                    }
                });
            }

            function selectMemberEdit(id, nama, noTelp, asalCabang) {
                $('#selected-member-id-edit').val(id);
                $('.member-info-edit').html(`
                    <p><strong>ID Member:</strong> ${id}</p>
                    <p><strong>Nama:</strong> ${nama}</p>
                    <p><strong>No Telp:</strong> ${noTelp}</p>
                    <p><strong>Asal Cabang:</strong> ${asalCabang}</p>
                `);
                $('.selected-member-edit').show();
                $('.search-results-edit').hide();
                $('#search-member-edit').val('');
            }

            function clearSelectedMemberEdit() {
                $('#selected-member-id-edit').val('');
                $('.selected-member-edit').hide();
                $('.member-info-edit').html('');
            }

            function updatePesertaLapak() {
                const lapakId = $('#lapak-id-edit').val();
                const memberId = $('#selected-member-id-edit').val();

                if (!memberId) {
                    alertWarning('Silakan pilih member terlebih dahulu');
                    return;
                }

                $.ajax({
                    url: "{{ route('update.lapak') }}",
                    method: 'POST',
                    data: {
                        lapak_id: lapakId,
                        member_id: memberId,
                        tanpa_peserta: true, // Flag untuk edit tanpa peserta
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            alertSuccess('Data peserta berhasil diperbarui');
                            $('#basic-modal').modal('hide');
                            dataTable.ajax.reload(); // Reload datatable
                        } else {
                            alertError(response.message || 'Terjadi kesalahan');
                        }
                    },
                    error: function(xhr) {
                        let message = 'Terjadi kesalahan';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        alertError(message);
                    }
                });
            }

            function formEditTanpaPeserta(request) {
                var eventData = request.event;
                var pendaftaranData = request.pendaftaran;
                console.log('pendaftaranData:', pendaftaranData);

                var html = `
                    <div class="card border mb-3">
                        <div class="card-body">
                            <table class="table table-borderless table-detail-event">
                                <tbody>
                                <tr>
                                    <td scope="row" style="width: 25%; vertical-align: top;">Nama Event</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td>${eventData.nama_perlombaan}</td>
                                </tr>
                                <tr>
                                    <td scope="row" style="vertical-align: top;">Petugas Piket</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td>${eventData.get_petugas_p_f_c.id_member} - ${eventData.get_petugas_p_f_c.nama_member}</td>
                                </tr>
                                <tr>
                                    <td scope="row" style="vertical-align: top;">Jenis</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td>${eventData.get_jenis_lomba.nama_lomba}</td>
                                </tr>
                                <tr>
                                    <td scope="row" style="vertical-align: top;">Tanggal Pelaksanaan</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td style="vertical-align: top;">${moment(eventData.tanggal_mulai).format('LL')}</td>
                                </tr>
                                <tr>
                                    <td scope="row" style="vertical-align: top;">Status Pendaftaran</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td><span class="badge bg-warning text-dark">Tanpa Peserta</span></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <input type="hidden" value="${eventData.id_perlombaan}" class="form-control" id="id_event_edit_tanpa_peserta" name="id_event_edit_tanpa_peserta">
                    <input type="hidden" value="${pendaftaranData.id_pendaftaran_perlombaan}" class="form-control" id="id_pendaftaran_edit_tanpa_peserta" name="id_pendaftaran_edit_tanpa_peserta">

                    <div class="form-group">
                        <label for="no_pendaftaran_edit_tanpa_peserta">No Pendaftaran*</label>
                        <input value="${pendaftaranData.no_pendaftaran}" type="text" class="form-control" id="no_pendaftaran_edit_tanpa_peserta" name="no_pendaftaran_edit_tanpa_peserta" required placeholder="No Pendaftaran" readonly>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_pendaftaran_edit_tanpa_peserta">Tanggal Pendaftaran*</label>
                        <input value="${moment(pendaftaranData.tanggal_pendaftaran).format('YYYY-MM-DD')}" type="date" class="form-control" id="tanggal_pendaftaran_edit_tanpa_peserta" name="tanggal_pendaftaran_edit_tanpa_peserta" required placeholder="Tanggal Pendaftaran">
                    </div>

                    <div class="form-group">
                        <label for="id_member_edit_tanpa_peserta" class="form-label">ID Member/No Telepon/Nama Member*</label>
                        <select class="choices form-select w-100 select-2-form" id="id_member_edit_tanpa_peserta" name="id_member_edit_tanpa_peserta" required>
                            <option value="${pendaftaranData.id_member}" selected>${pendaftaranData.get_member ? pendaftaranData.get_member.nama_member + ' - ' + pendaftaranData.get_member.id_member : 'Member tidak ditemukan'}</option>
                        </select>
                        <div class="form-text">Cari berdasarkan ID Member, No Telepon, atau Nama Member</div>
                    </div>

                    <div class="form-group">
                        <label for="no_telepon_edit_tanpa_peserta" class="form-label">No Telepon*</label>
                        <input type="text" class="form-control" id="no_telepon_edit_tanpa_peserta" name="no_telepon_edit_tanpa_peserta"
                               value="${pendaftaranData.get_member ? pendaftaranData.get_member.no_telpon : ''}"
                               placeholder="Masukkan nomor telepon" required>
                        <div class="form-text">Nomor telepon akan diupdate ke data member yang dipilih</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jumlah_anggota_edit_tanpa_peserta">Jumlah Anggota*</label>
                                <select class="form-select" id="jumlah_anggota_edit_tanpa_peserta" name="jumlah_anggota_edit_tanpa_peserta" required>
                                    <option value="">Pilih Jumlah Anggota</option>
                                    <option value="1" ${pendaftaranData.jumlah_anggota == 1 ? 'selected' : ''}>1 Anggota</option>
                                    <option value="2" ${pendaftaranData.jumlah_anggota == 2 ? 'selected' : ''}>2 Anggota</option>
                                    <option value="3" ${pendaftaranData.jumlah_anggota == 3 ? 'selected' : ''}>3 Anggota</option>
                                    <option value="4" ${pendaftaranData.jumlah_anggota == 4 ? 'selected' : ''}>4 Anggota</option>
                                    <option value="5" ${pendaftaranData.jumlah_anggota == 5 ? 'selected' : ''}>5 Anggota</option>
                                    <option value="6" ${pendaftaranData.jumlah_anggota == 6 ? 'selected' : ''}>6 Anggota</option>
                                    <option value="7" ${pendaftaranData.jumlah_anggota == 7 ? 'selected' : ''}>7 Anggota</option>
                                    <option value="8" ${pendaftaranData.jumlah_anggota == 8 ? 'selected' : ''}>8 Anggota</option>
                                    <option value="9" ${pendaftaranData.jumlah_anggota == 9 ? 'selected' : ''}>9 Anggota</option>
                                    <option value="10" ${pendaftaranData.jumlah_anggota == 10 ? 'selected' : ''}>10 Anggota</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status_pendaftaran_edit_tanpa_peserta">Status Pendaftaran*</label>
                                <select class="form-select" id="status_pendaftaran_edit_tanpa_peserta" name="status_pendaftaran_edit_tanpa_peserta" required>
                                    <option value="1" ${pendaftaranData.status_pendaftaran == 1 ? 'selected' : ''}>Aktif</option>
                                    <option value="0" ${pendaftaranData.status_pendaftaran == 0 ? 'selected' : ''}>Non-Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nomor Lapak Terdaftar</label>
                        <div class="border rounded p-3 bg-light">
                            <div class="row" id="current-lapak-numbers">
                `;

                // Display current lapak numbers
                if (pendaftaranData.get_lis_no_lapak && pendaftaranData.get_lis_no_lapak.length > 0) {
                    pendaftaranData.get_lis_no_lapak.forEach(function(lapak, index) {
                        html += `
                            <div class="col-md-3 mb-2">
                                <div class="card border-primary">
                                    <div class="card-body text-center py-2">
                                        <h6 class="card-title mb-1">Lapak ${lapak.no_lapak}</h6>
                                        <small class="text-muted">Status: ${lapak.status_lapak == 3 ? 'Tanpa Peserta' : 'Aktif'}</small>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    html += `<div class="col-12"><p class="text-muted mb-0">Tidak ada lapak terdaftar</p></div>`;
                }

                html += `
                            </div>
                        </div>
                        <div class="form-text">Lapak yang saat ini terdaftar untuk pendaftaran ini</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Edit Nomor Lapak</label>
                        <div class="border rounded p-3">
                            <div class="row">
                                <div class="col-md-8">
                                    <button type="button" class="btn btn-primary" id="btn-random-lapak-edit" onclick="randomLapakForEdit()">
                                        <i class="fas fa-dice"></i> Random Lapak Baru
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary ms-2" id="btn-manual-lapak-edit" onclick="toggleManualLapakEdit()">
                                        <i class="fas fa-edit"></i> Edit Manual
                                    </button>
                                </div>
                            </div>
                            <div id="manual-lapak-edit" style="display: none;" class="mt-3">
                                <label class="form-label">Pilih Nomor Lapak Manual</label>
                                <div class="row" id="available-lapak-numbers">
                                    <!-- Will be populated dynamically -->
                                </div>
                            </div>
                            <div id="new-lapak-preview" style="display: none;" class="mt-3">
                                <label class="form-label">Nomor Lapak Baru</label>
                                <div class="border rounded p-2 bg-success text-white" id="new-lapak-display">
                                    <!-- Will show new lapak numbers -->
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                $('#extra-large-modal').find('.is-form-input').empty().append(html);
                $('#extra-large-modal').find('.btn-simpan-modal').attr('onclick', 'updateTanpaPeserta()');

                // Initialize select2 for member search with a small delay to ensure DOM is ready
                setTimeout(function() {
                    select2IdMemberEdit();
                    console.log('Select2 initialized for edit form');

                    // Ensure all dropdowns have their values set
                    const jumlahAnggotaValue = pendaftaranData.jumlah_anggota;
                    const statusPendaftaranValue = pendaftaranData.status_pendaftaran;

                    console.log('Setting jumlah_anggota to:', jumlahAnggotaValue);
                    console.log('Setting status_pendaftaran to:', statusPendaftaranValue);

                    if (jumlahAnggotaValue) {
                        $('#jumlah_anggota_edit_tanpa_peserta').val(jumlahAnggotaValue);
                    }
                    if (statusPendaftaranValue !== undefined) {
                        $('#status_pendaftaran_edit_tanpa_peserta').val(statusPendaftaranValue);
                    }
                }, 200);
            }

            // Functions untuk edit tanpa peserta
            function randomLapakForEdit() {
                console.log('=== RANDOM LAPAK FOR EDIT DEBUG START ===');
                const eventId = $('#id_event_edit_tanpa_peserta').val();
                const jumlahAnggota = $('#jumlah_anggota_edit_tanpa_peserta').val();

                if (!jumlahAnggota) {
                    alertWarning('Pilih jumlah anggota terlebih dahulu');
                    return;
                }

                $.ajax({
                    url: "{{ route('random.lapak') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'action': 'get_random_numbers',
                        'id_event': eventId,
                        'jumlah_anggota': jumlahAnggota,
                        '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $('#btn-random-lapak-edit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Mengacak...');
                    },
                    success: function(data) {
                        if (data.status == 200 && data.lapak_numbers) {
                            let html = '<div class="row">';
                            data.lapak_numbers.forEach(function(number) {
                                html += `
                                    <div class="col-md-2 mb-2">
                                        <div class="card border-success text-center">
                                            <div class="card-body py-2">
                                                <h6 class="mb-0">${number}</h6>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                            html += '</div>';
                            $('#new-lapak-display').html(html);
                            $('#new-lapak-preview').show();

                            // Store new numbers for saving
                            window.newLapakNumbers = data.lapak_numbers;
                        } else {
                            alertError(data.message || 'Gagal mendapatkan nomor lapak');
                        }
                    },
                    error: function() {
                        alertError('Terjadi kesalahan saat mendapatkan nomor lapak');
                    },
                    complete: function() {
                        $('#btn-random-lapak-edit').prop('disabled', false).html('<i class="fas fa-dice"></i> Random Lapak Baru');
                    }
                });
            }

            function toggleManualLapakEdit() {
                const manualSection = $('#manual-lapak-edit');
                if (manualSection.is(':visible')) {
                    manualSection.hide();
                    $('#btn-manual-lapak-edit').html('<i class="fas fa-edit"></i> Edit Manual');
                } else {
                    loadAvailableLapakNumbers();
                    manualSection.show();
                    $('#btn-manual-lapak-edit').html('<i class="fas fa-eye-slash"></i> Tutup Manual');
                }
            }

            function loadAvailableLapakNumbers() {
                console.log('=== LOAD AVAILABLE LAPAK NUMBERS DEBUG START ===');
                const eventId = $('#id_event_edit_tanpa_peserta').val();

                $.ajax({
                    url: "{{ route('random.lapak') }}",
                    method: "POST",
                    data: {
                        'action': 'get_available_lapak',
                        'id_event': eventId,
                        '_token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.available_numbers) {
                            let html = '';
                            response.available_numbers.forEach(function(number) {
                                html += `
                                    <div class="col-md-2 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input manual-lapak-checkbox" type="checkbox"
                                                value="${number}" id="lapak_${number}">
                                            <label class="form-check-label" for="lapak_${number}">
                                                Lapak ${number}
                                            </label>
                                        </div>
                                    </div>
                                `;
                            });
                            $('#available-lapak-numbers').html(html);
                        }
                    },
                    error: function() {
                        alertError('Gagal memuat nomor lapak yang tersedia');
                    }
                });
            }

            function updateTanpaPeserta() {
                console.log('=== UPDATE TANPA PESERTA DEBUG START ===');

                // Check if elements exist first
                const elements = [
                    'id_event_edit_tanpa_peserta',
                    'id_pendaftaran_edit_tanpa_peserta',
                    'id_member_edit_tanpa_peserta',
                    'no_telepon_edit_tanpa_peserta',
                    'jumlah_anggota_edit_tanpa_peserta',
                    'tanggal_pendaftaran_edit_tanpa_peserta',
                    'status_pendaftaran_edit_tanpa_peserta'
                ];

                elements.forEach(id => {
                    const element = $('#' + id);
                    console.log(`Element ${id}:`, element.length > 0 ? 'EXISTS' : 'NOT FOUND', element.length > 0 ? element.val() : 'N/A');
                });

                const eventId = $('#id_event_edit_tanpa_peserta').val();
                const pendaftaranId = $('#id_pendaftaran_edit_tanpa_peserta').val();
                const idMember = $('#id_member_edit_tanpa_peserta').val();
                console.log('Select2 element:', $('#id_member_edit_tanpa_peserta'));
                console.log('Select2 data:', $('#id_member_edit_tanpa_peserta').select2('data'));
                console.log('Raw Select2 value:', $('#id_member_edit_tanpa_peserta').val());

                const noTelepon = $('#no_telepon_edit_tanpa_peserta').val().trim();
                const jumlahAnggota = $('#jumlah_anggota_edit_tanpa_peserta').val();
                const tanggalPendaftaran = $('#tanggal_pendaftaran_edit_tanpa_peserta').val();
                const statusPendaftaran = $('#status_pendaftaran_edit_tanpa_peserta').val();

                // Debug: Log all values to console
                console.log('Update Tanpa Peserta - Debug Values:');
                console.log('Event ID:', eventId, '(type:', typeof eventId, ')');
                console.log('Pendaftaran ID:', pendaftaranId, '(type:', typeof pendaftaranId, ')');
                console.log('ID Member:', idMember, '(type:', typeof idMember, ')');
                console.log('No Telepon:', noTelepon, '(type:', typeof noTelepon, ')');
                console.log('Jumlah Anggota:', jumlahAnggota, '(type:', typeof jumlahAnggota, ')');
                console.log('Tanggal Pendaftaran:', tanggalPendaftaran, '(type:', typeof tanggalPendaftaran, ')');
                console.log('Status Pendaftaran:', statusPendaftaran, '(type:', typeof statusPendaftaran, ')');

                // Check if form is in the correct modal
                const modalElement = $('#extra-large-modal');
                console.log('Modal exists:', modalElement.length > 0);
                console.log('Modal is visible:', modalElement.hasClass('show'));

                // Get selected lapak numbers (either from random or manual selection)
                let selectedLapakNumbers = [];
                if (window.newLapakNumbers && window.newLapakNumbers.length > 0) {
                    selectedLapakNumbers = window.newLapakNumbers;
                } else {
                    $('.manual-lapak-checkbox:checked').each(function() {
                        selectedLapakNumbers.push(parseInt($(this).val()));
                    });
                }

                console.log('Selected Lapak Numbers:', selectedLapakNumbers);

                // Validate required fields with more specific error messages
                if (!pendaftaranId) {
                    alertWarning('ID Pendaftaran tidak ditemukan');
                    return;
                }
                if (!eventId) {
                    alertWarning('ID Event tidak ditemukan');
                    return;
                }
                if (!idMember) {
                    alertWarning('Silakan pilih member terlebih dahulu');
                    return;
                }
                if (!noTelepon || noTelepon === '') {
                    alertWarning('Nomor telepon tidak boleh kosong');
                    return;
                }
                if (!jumlahAnggota) {
                    alertWarning('Silakan pilih jumlah anggota');
                    return;
                }
                if (!tanggalPendaftaran) {
                    alertWarning('Tanggal pendaftaran tidak boleh kosong');
                    return;
                }

                const requestData = {
                    'action': 'update_tanpa_peserta',
                    'id_pendaftaran': pendaftaranId,
                    'id_event': eventId,
                    'id_member': idMember,
                    'no_telepon': noTelepon,
                    'jumlah_anggota': parseInt(jumlahAnggota),
                    'tanggal_pendaftaran': tanggalPendaftaran,
                    'status_pendaftaran': parseInt(statusPendaftaran),
                    'lapak_numbers': selectedLapakNumbers,
                    '_token': $('meta[name="csrf-token"]').attr('content')
                };

                console.log('Request Data:', requestData);

                // Additional debugging: Check if all required fields have valid values
                const requiredFields = ['id_pendaftaran', 'id_event', 'id_member', 'no_telepon', 'jumlah_anggota'];
                const missingFields = [];

                requiredFields.forEach(field => {
                    const value = requestData[field];
                    if (!value || value === '' || value === null || value === undefined) {
                        missingFields.push(field + ': ' + value);
                    }
                });

                if (missingFields.length > 0) {
                    console.error('Missing or empty required fields:', missingFields);
                    alertWarning('Field yang kosong: ' + missingFields.join(', '));
                    return;
                }

                $.ajax({
                    url: "{{ route('daftar') }}",
                    method: 'POST',
                    data: requestData,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Menyimpan...',
                            text: 'Sedang memperbarui data pendaftaran tanpa peserta',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message || 'Data tanpa peserta berhasil diperbarui',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                $('#extra-large-modal').modal('hide');
                                $('#table-content').DataTable().ajax.reload();
                                // Clear stored numbers
                                window.newLapakNumbers = null;
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message || 'Gagal memperbarui data',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error('AJAX Error Details:');
                        console.error('Status:', xhr.status);
                        console.error('Status Text:', xhr.statusText);
                        console.error('Response Text:', xhr.responseText);
                        console.error('Response JSON:', xhr.responseJSON);

                        let errorMessage = 'Terjadi kesalahan sistem';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            try {
                                const errorResponse = JSON.parse(xhr.responseText);
                                errorMessage = errorResponse.message || errorMessage;
                            } catch (e) {
                                errorMessage = 'Error: ' + xhr.responseText.substring(0, 200);
                            }
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            html: `<p>${errorMessage}</p><small>Status: ${xhr.status}</small>`,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }

            function select2IdMemberEdit() {
                // Initialize select2 for member search in edit form
                var token = $("meta[name='csrf-token']").attr("content");
                $('#id_member_edit_tanpa_peserta').select2({
                    placeholder: "ID Member/No Telepon/Nama Member",
                    allowClear: true,
                    dropdownParent: $('#extra-large-modal'),
                    width: '100%',
                    ajax: {
                        url: "{{ route('cari.peserta') }}",
                        method: "POST",
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                id_member: params.term,
                                _token: token
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    // Allow all members for tanpa peserta registration
                                    return {
                                        id: item.id_member,
                                        text: `${item.nama_member}${item.no_telpon !== '0' ? ' - ' + item.no_telpon : ''} - ${item.id_member}`,
                                        no_telpon: item.no_telpon // Store phone number for auto-fill
                                    };
                                })
                            };
                        }
                    }
                }).on('select2:select', function(e) {
                    // Auto-fill phone number when member is selected
                    var selectedData = e.params.data;
                    if (selectedData.no_telpon && selectedData.no_telpon !== '0') {
                        $('#no_telepon_edit_tanpa_peserta').val(selectedData.no_telpon);
                    }
                });
            }

            function formInputEvent(request) {
                var html = `
                    <input type="hidden" value="" class="form-control" id="id" name="id">
                    <div class="form-group">
                        <label for="nama_lomba">Nama Event*</label>
                        <input type="text" class="form-control" id="nama_lomba" name="nama_lomba" required placeholder="Nama Event">
                    </div>
                    <div class="form-group">
                        <label for="status" class="form-label d-block">Petugas Piket*</label>
                        <select class="choices form-select petugas_pfc w-100 select-2-form" name="id_petugas" id="id_petugas">
                            <option value="" selected disaabled>Pilih Petugas Piket</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jenis_event" class="form-label d-block">Jenis Event*</label>
                        <select class="choices form-select w-100 select-2-form" name="jenis_event" id="jenis_event">
                            <option value="" selected disaabled>Pilih Jenis Event</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status" class="form-label d-block">Status*</label>
                        <select class="choices form-select js-example-basic-single w-100 select-2-form" name="status_publish" id="status_publish">
                            <option value="" selected disaabled>Pilih Status</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_mulai">Tanggal Pelaksanaan*</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required placeholder="Tanggal Pelaksanaan">
                    </div>
                    <div class="form-group">
                        <label for="dile_image" class="form-label">File Image</label>
                        <input class="form-control" type="file" id="file_image" name="file_image" placeholder="No file chosen sfdsdfs">
                        <span class="file-name-image d-none">File-Image-Name</span>
                    </div>
                    <div class="form-group">
                        <label for="nama_lomba">Deskripsi</label>
                        <div id="summernote"></div>
                    </div>
                `;

                $('#basic-modal').find('.is-form-input').empty().append(html);

                $('#summernote').summernote({
                    tabsize: 2,
                    height: 120,
                    toolbar: false,
                })

                $('.js-example-basic-single').select2({
                    placeholder: "Pilih Status",
                    allowClear: true,
                });

                $('.petugas_pfc').select2({
                    placeholder: "Pilih Petugas Piket",
                    allowClear: true,
                });

                $('#jenis_event').select2({
                    placeholder: "Pilih Jenis Event",
                    allowClear: true,
                });

                petugas_pfc.forEach(option => {
                    let newOption = new Option(`${option.nama_member} - ${option.id_member}`, option
                        .id_member,
                        false, false);
                    $(".petugas_pfc").append(newOption);
                });

                jenis_lomba.forEach(option => {
                    let newOption = new Option(option.nama_lomba, option.id_jenis_lomba, false, false);
                    $("#jenis_event").append(newOption);
                });

                for (var key of Object.keys(event_status_publish)) {
                    let newOption = new Option(key, event_status_publish[key], false, false);
                    $("#status_publish").append(newOption);
                }

                // Refresh Select2
                $(".petugas_pfc").trigger("change");
                $("#jenis_event").trigger("change");
                $("#status_publish").trigger("change");
            }

            function addInputFormPendaftaran() {

                // $('#tipe_pendaftaran').each(function(){
                //     $(this)
                //     .wrap("<div class=\"position-relative\"></div>")
                //     .select2({
                //         placeholder: "Pilih Tipe Pendaftaran",
                //         allowClear: true,
                //     });
                // })


                $("#tipe_pendaftaran").empty();
                for (var key of Object.keys(tipe_pendaftaran)) {
                    let newOption = new Option(key, tipe_pendaftaran[key], false, false);
                    $("#tipe_pendaftaran").append(newOption);
                }

                $("#tipe_pendaftaran").trigger("change");

                $('#tipe_pendaftaran').on('change', function() {
                    var tipe_pendaftaran = $(this).val();
                    var form_input_jumlah_tim = '';
                    if (tipe_pendaftaran == 1) { // Individu

                        $('#basic-modal').find('.form-input-random-lapak').empty();

                    } else if(tipe_pendaftaran == 2) { // Tim

                        form_input_jumlah_tim = `
                            <div class="form-group">
                                <label for="jumlah_kelompok" class="d-block">Jumlah Tim*</label>
                                <div class="input-group mb-3">
                                    <input min="1" type="number" id="jumlah_kelompok" name="jumlah_kelompok" class="form-control input-group-prepend" placeholder="Jumlah Tim" aria-label="Jumlah Tim" aria-describedby="button-addon2">
                                    <button class="btn btn-secondary btn-buat-form-kelompok" type="button" id="btn-buat-form-kelompok">Buat Form Anggota</button>
                                </div>
                            </div>
                            <div class="form-input-kelompok-anggota"></div>
                        `;

                        $('#basic-modal').find('.form-input-random-lapak').empty().append(
                            form_input_jumlah_tim);

                        $('#btn-buat-form-kelompok').on('click', function() {
                            var jumlah_kelompok = $('#jumlah_kelompok').val();

                            // Check if there are enough available lapak
                            var max = 138;
                            var event = $('.btn-daftar-event').data('event');
                            var terisi = [];

                            if (event && event.get_pendaftarans != null) {
                                event.get_pendaftarans.forEach((items, i) => {
                                    items.get_lis_no_lapak.forEach((item, index) => {
                                        if (!terisi.includes(item.no_lapak)) {
                                            terisi.push(item.no_lapak);
                                        }
                                    })
                                })
                            }

                            var availableLapak = max - terisi.length;

                            if (parseInt(jumlah_kelompok) > availableLapak) {
                                Swal.fire({
                                    html: 'Jumlah Anggota Tidak Tersedia Di Lapak!<br>Lapak yang tersedia : ' + availableLapak,
                                    icon: 'warning',
                                    title: 'Perhatian!',
                                    buttonsStyling: false,
                                    confirmButtonText: "Keluar",
                                    customClass: {
                                        confirmButton: 'btn btn-dark text-white ',
                                    }
                                });
                                return false;
                            }

                            var form_kelompok = '';
                            for (let i = 0; i < jumlah_kelompok; i++) {
                                form_kelompok += `
                                    <div class="form-group">
                                        <label class="form-label" for="jumlah_anggota">Jumlah Anggota Tim ${i + 1}*</label>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group parent-error-label">
                                                    <input type="number" min="1" data-label="Jumlah Anggota Tim ${i + 1}" class="form-control jumlah_anggota" id="jumlah_anggota_${i + 1}" name="jumlah_anggota_${i + 1}" required placeholder="Jumlah Anggota" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }

                            $('#basic-modal').find('.form-input-kelompok-anggota').empty().append(
                                form_kelompok);

                            $('.jumlah_anggota').each(function(index) {
                                $('#jumlah_anggota_' + (index + 1)).rules('add', {
                                    required: true,
                                    messages: {
                                        required: 'Jumlah Anggota Tim '+ (index + 1) +' harus diisi',
                                        min: 'Jumlah Anggota tidak boleh kurang dari 1',
                                    }
                                });
                            })

                        });


                    }
                });
            }

            var reqValiation = {
                'id': 'form-input',
                'rules': {
                    nama_lomba: {
                        required: true,
                    },
                    id_petugas: {
                        required: true,
                    },
                    status_publish: {
                        required: true,
                    },
                    jenis_event: {
                        required: true,
                    },
                    tanggal_mulai: {
                        required: true,
                    },

                    // validasi pendaftaran
                    id_member: {
                        required: true,
                    },
                    tanggal_pendaftaran: {
                        required: true,
                    },
                    tipe_pendaftaran: {
                        required: true,
                    },
                    no_lapak: {
                        required: true
                    },
                    nama_member: {
                        required: true
                    }
                },
                'messages': {
                    nama_lomba: {
                        required: 'Nama Event/Lomba harus diisi',
                    },
                    id_petugas: {
                        required: 'Pengurus PFC harus diisi',
                    },
                    jenis_event: {
                        required: 'Jenis event harus diisi',
                    },
                    status_publish: {
                        required: 'Status harus diisi',
                    },
                    tanggal_mulai: {
                        required: 'Tanggal Pelaksanaan harus diisi',
                    },

                    // validasi pendaftaran
                    id_member: {
                        required: 'ID Event/Lomba harus diisi',
                    },
                    tanggal_pendaftaran: {
                        required: 'Tanggal Pendaftaran harus diisi',
                    },
                    tipe_pendaftaran: {
                        required: 'Tipe Pendaftaran harus diisi',
                    },
                    no_lapak: {
                        required: 'No Lapak harus diisi',
                    },
                    nama_member: {
                        required: 'Nama Member harus diisi',
                    },
                    jumlah_kelompok:{
                        min: 'Jumlah Tim tidak boleh kurang dari 1',
                    }
                }
            };

            Validation(reqValiation);

            $(document).on('change', '#file_image', function() {
                const file = this.files[0]; // Get the first file from the files list
                file_image = file;
                $('.file-name-image').addClass('d-none');
                $('.file-name-image').removeClass('d-block');
            });

            // simpan event
            $('.btn-simpan-modal').on('click', function(e) {
                e.preventDefault();
                $(this).submit();
                var modalTipe = $('#basic-modal').find('.modal-title').text();
                if (modalTipe === 'Daftar Event/Lomba') {
                    Pendaftaran();
                } else if (modalTipe === 'Pendaftaran Tanpa Peserta') {
                    PendaftaranTanpaPeserta();
                } else {
                    simpanData();
                }
            });

            // simpan dan update data
            function simpanData() {
                var modalTipe = $('#basic-modal').find('.modal-title').text();
                var is_url = (modalTipe == 'Edit Event/Lomba') ? "{{ route('update.event') }}" :
                    "{{ route('create.event') }}";
                let token = $("meta[name='csrf-token']").attr("content");
                var namaLomba = $('#nama_lomba').val();
                var idPetugas = $('#id_petugas').val();
                var jenisEvent = $('#jenis_event').val();
                var statusPublish = $('#status_publish').val();
                var tanggalMulai = $('#tanggal_mulai').val();
                var fileImage = file_image;
                var deskripsi = $('#summernote').summernote('code');
                var id = $('#id').val();

                select2Validate();
                var form = $('#form-input').valid();
                if (!form) {
                    return false;
                }

                if (deskripsi.includes('<img')) {
                    alertWarning('Deskripsi tidak boleh mengandung tag image');
                    return false;
                }

                var formData = new FormData();
                formData.append('id', id);
                formData.append('nama_lomba', namaLomba);
                formData.append('id_petugas', idPetugas);
                formData.append('status_publish', statusPublish);
                formData.append('tanggal_mulai', tanggalMulai);
                formData.append('file_image', fileImage);
                formData.append('deskripsi', deskripsi);
                formData.append('jenis_event', jenisEvent);
                formData.append('_token', token);

                $.ajax({
                    url: is_url,
                    method: "POST",
                    dataType: "JSON",
                    data: formData,
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        alertLoading();
                    },
                    success: function(data) {
                        $('#basic-modal').modal('hide');
                        if (data.status == 200) {
                            alertBerhasil(data.message).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        "{{ route('daftar.event') }}";
                                } else {
                                    window.location.href =
                                        "{{ route('daftar.event') }}";
                                }
                            });
                        } else {
                            alertWarning(data.message);
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                })
            }

            function Pendaftaran() {
                let token = $("meta[name='csrf-token']").attr("content");
                var idMember = $('#id_member').val();
                var idEvent = $('#id_event').val();
                var tipePendaftaran = $('#tipe_pendaftaran').val();
                var tanggalPendaftaran = $('#tanggal_pendaftaran').val();
                var noPendaftaran = $('#no_pendaftaran').val();
                var jumlahKelompok = '';
                var jumlahAnggota = '';
                var max = 138;

                var noLapak = $('#no_lapak').val() ?? null;
                var nama_member = $('#nama_member').val() ?? null;
                if (nama_member != null) {
                    idMember = generateUniqueId(4);
                    noLapak = $('#no_lapak').val();
                }

                if (tipePendaftaran == 2) {
                    jumlahKelompok = $('#jumlah_kelompok').val();
                    jumlahAnggota = [];
                    $('.jumlah_anggota').each(function() {
                        jumlahAnggota.push($(this).val());
                    })
                }

                select2Validate();

                var form = $('#form-input').valid();
                if (!form) {
                    var parentErrorLabel = $('.parent-error-label');
                    parentErrorLabel.each(function() {
                        if ($(this).children().hasClass('is-invalid')) {
                            var label_name = $(this).children('input').data('label');
                            if (label_name == undefined) {
                                label_name = $(this).children('select').data('label');
                            }
                            $(this).children('label').text(label_name + ' harus diisi');
                        }
                    })
                    return false;
                }

                if (noLapak > max) {
                    alertWarning('Lapak Sudah Tidak Tersedia!');
                    return false;
                }

                // Check if specific lapak is already taken
                if (noLapak != null) {
                    var event = $('.btn-daftar-event').data('event');
                    var terisi = [];
                    if (event && event.get_pendaftarans != null) {
                        event.get_pendaftarans.forEach((items, i) => {
                            items.get_lis_no_lapak.forEach((item, index) => {
                                if (!terisi.includes(item.no_lapak)) {
                                    terisi.push(item.no_lapak);
                                }
                            })
                        })
                    }

                    if (terisi.includes(parseInt(noLapak))) {
                        alertWarning('Lapak Sudah Tidak Tersedia!');
                        return false;
                    }
                }

                // Check if there are enough available lapak for team registration
                if (tipePendaftaran == 2) {
                    var totalMembersNeeded = 0;

                    if (jumlahAnggota && jumlahAnggota.length > 0) {
                        jumlahAnggota.forEach(function(anggota) {
                            var anggotaCount = parseInt(anggota) || 0;
                            totalMembersNeeded += anggotaCount;
                        });
                    }

                    // Get real-time lapak availability via AJAX
                    var idEvent = $('#id_event').val();
                    var isValidationPassed = false;

                    $.ajax({
                        url: "{{ route('cek.lapak.tersedia') }}",
                        method: "POST",
                        async: false, // Make synchronous to block form submission
                        dataType: "JSON",
                        data: {
                            'id_event': idEvent,
                            'total_members': totalMembersNeeded,
                            '_token': token
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                var availableLapak = response.available_lapak;

                                console.log('Debug Team Registration (Real-time):');
                                console.log('Available Lapak:', availableLapak);
                                console.log('Total Members Needed:', totalMembersNeeded);
                                console.log('Is Sufficient:', response.is_sufficient);
                                console.log('Server Response:', response);

                                if (totalMembersNeeded > availableLapak) {
                                    Swal.fire({
                                        html: 'Jumlah Anggota Tidak Tersedia Di Lapak!<br>Lapak yang tersedia : ' + availableLapak,
                                        icon: 'warning',
                                        title: 'Perhatian!',
                                        buttonsStyling: false,
                                        confirmButtonText: "Keluar",
                                        customClass: {
                                            confirmButton: 'btn btn-dark text-white ',
                                        }
                                    });
                                    isValidationPassed = false;
                                } else {
                                    isValidationPassed = true;
                                }
                            } else {
                                // Show error message if server validation failed
                                Swal.fire({
                                    html: 'Gagal memvalidasi ketersediaan lapak. Silakan coba lagi.',
                                    icon: 'error',
                                    title: 'Error!',
                                    buttonsStyling: false,
                                    confirmButtonText: "Keluar",
                                    customClass: {
                                        confirmButton: 'btn btn-dark text-white ',
                                    }
                                });
                                isValidationPassed = false;
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log('AJAX Error:', error);
                            console.log('Response:', xhr.responseText);

                            // Show error message
                            Swal.fire({
                                html: 'Terjadi kesalahan saat memvalidasi lapak. Silakan coba lagi.',
                                icon: 'error',
                                title: 'Error!',
                                buttonsStyling: false,
                                confirmButtonText: "Keluar",
                                customClass: {
                                    confirmButton: 'btn btn-dark text-white ',
                                }
                            });
                            isValidationPassed = false;
                        }
                    });

                    // If validation failed, stop form submission
                    if (!isValidationPassed) {
                        return false;
                    }
                }

                // Check if there are enough available lapak for individual registration
                if (tipePendaftaran == 1) {
                    // Get real-time lapak availability via AJAX
                    var idEvent = $('#id_event').val();
                    var isValidationPassed = false;

                    $.ajax({
                        url: "{{ route('cek.lapak.tersedia') }}",
                        method: "POST",
                        async: false, // Make synchronous to block form submission
                        dataType: "JSON",
                        data: {
                            'id_event': idEvent,
                            'total_members': 1, // Individual hanya butuh 1 lapak
                            '_token': token
                        },
                        success: function(response) {
                            if (response.status == 200) {
                                var availableLapak = response.available_lapak;

                                console.log('Debug Individual Registration (Real-time):');
                                console.log('Available Lapak:', availableLapak);
                                console.log('Total Members Needed:', 1);
                                console.log('Is Sufficient:', response.is_sufficient);
                                console.log('Server Response:', response);

                                if (availableLapak < 1) {
                                    Swal.fire({
                                        html: 'Lapak sudah penuh!<br>Tidak ada lapak yang tersedia.',
                                        icon: 'warning',
                                        title: 'Perhatian!',
                                        buttonsStyling: false,
                                        confirmButtonText: "Keluar",
                                        customClass: {
                                            confirmButton: 'btn btn-dark text-white ',
                                        }
                                    });
                                    isValidationPassed = false;
                                } else {
                                    isValidationPassed = true;
                                }
                            } else {
                                // Show error message if server validation failed
                                Swal.fire({
                                    html: 'Gagal memvalidasi ketersediaan lapak. Silakan coba lagi.',
                                    icon: 'error',
                                    title: 'Error!',
                                    buttonsStyling: false,
                                    confirmButtonText: "Keluar",
                                    customClass: {
                                        confirmButton: 'btn btn-dark text-white ',
                                    }
                                });
                                isValidationPassed = false;
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log('AJAX Error:', error);
                            console.log('Response:', xhr.responseText);

                            // Show error message
                            Swal.fire({
                                html: 'Terjadi kesalahan saat memvalidasi lapak. Silakan coba lagi.',
                                icon: 'error',
                                title: 'Error!',
                                buttonsStyling: false,
                                confirmButtonText: "Keluar",
                                customClass: {
                                    confirmButton: 'btn btn-dark text-white ',
                                }
                            });
                            isValidationPassed = false;
                        }
                    });

                    // If validation failed, stop form submission
                    if (!isValidationPassed) {
                        return false;
                    }
                }

                $.ajax({
                    url: "{{ route('daftar') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'id_member': idMember,
                        'id_event': idEvent,
                        'tipe_pendaftaran': tipePendaftaran,
                        'tanggal_pendaftaran': tanggalPendaftaran,
                        'jumlah_kelompok': jumlahKelompok,
                        'jumlah_anggota': jumlahAnggota,
                        'no_pendaftaran': noPendaftaran,
                        'nama_member': nama_member,
                        'no_lapak': noLapak,
                        '_token': token
                    },
                    beforeSend: function() {
                        alertLoading();
                    },
                    success: function(data) {
                        // Bagian ini sekarang HANYA untuk pendaftaran yang 100% berhasil
                        $('#basic-modal').modal('hide');
                        if (data.status == 200) {
                            alertBerhasil(data.message).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        "{{ route('daftar.event') }}"
                                } else {
                                    window.location.href =
                                        "{{ route('daftar.event') }}"
                                }
                            });
                        } else {
                            // Fallback jika ada pesan error tak terduga
                            alertWarning(data.message);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        // --- INI BAGIAN UNTUK MENANGKAP PENDAFTARAN GAGAL ---
                        $('#basic-modal').modal('hide');
                        Swal.close(); // Tutup loading alert

                        if (jqXHR.status === 400) {
                            let response = jqXHR.responseJSON;
                            if (response && response.lapak_status === 'penuh') {
                                // Jika error karena lapak penuh, tampilkan pop-up khusus
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Pendaftaran Gagal!',
                                    text: response.message, // Ambil pesan dari controller
                                });
                            } else {
                                // Untuk error validasi atau error 400 lainnya
                                alertWarning(response.message || 'Terjadi kesalahan validasi.');
                            }
                        } else {
                            // Untuk error server lainnya (500, dll)
                            alertWarning('Terjadi kesalahan pada server. Silakan coba lagi.');
                        }
                    }
                });
            }

            function PendaftaranTanpaPeserta() {
                let token = $("meta[name='csrf-token']").attr("content");
                var lapakNumbers = $('#basic-modal').data('lapak-numbers');
                var idEvent = $('#id_event_tanpa_peserta').val();
                var namaOptional = $('#basic-modal').data('nama-optional');

                if (!lapakNumbers || lapakNumbers.length === 0) {
                    alertWarning('Silakan lakukan random lapak terlebih dahulu');
                    return false;
                }

                $.ajax({
                    url: "{{ route('daftar') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'lapak_numbers': lapakNumbers,
                        'id_event': idEvent,
                        'tanpa_peserta': true, // Flag untuk menandai ini tanpa peserta
                        'jumlah_anggota': jumlahAnggota,
                        'nama_optional': namaOptional,
                        'nama_optional': namaOptional,
                        '_token': token
                    },
                    beforeSend: function() {
                        alertLoading();
                    },
                    success: function(data) {
                        // Bagian ini sekarang HANYA untuk pendaftaran yang 100% berhasil
                        $('#basic-modal').modal('hide');
                        if (data.status == 200) {
                            alertBerhasil(data.message).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('daftar.event') }}";
                                } else {
                                    window.location.href = "{{ route('daftar.event') }}";
                                }
                            });
                        } else {
                            // Fallback jika ada pesan error tak terduga
                            alertWarning(data.message);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        // --- INI BAGIAN UNTUK MENANGKAP PENDAFTARAN GAGAL ---
                        $('#basic-modal').modal('hide');
                        Swal.close(); // Tutup loading alert

                        if (jqXHR.status === 400) {
                            let response = jqXHR.responseJSON;
                            if (response && response.lapak_status === 'penuh') {
                                // Jika error karena lapak penuh, tampilkan pop-up khusus
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Pendaftaran Gagal!',
                                    text: response.message, // Ambil pesan dari controller
                                });
                            } else {
                                // Untuk error validasi atau error 400 lainnya
                                alertWarning(response.message || 'Terjadi kesalahan validasi.');
                            }
                        } else {
                            // Untuk error server lainnya (500, dll)
                            alertWarning('Terjadi kesalahan pada server. Silakan coba lagi.');
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        // --- INI BAGIAN UNTUK MENANGKAP PENDAFTARAN GAGAL ---
                        $('#basic-modal').modal('hide');
                        Swal.close(); // Tutup loading alert

                        if (jqXHR.status === 400) {
                            let response = jqXHR.responseJSON;
                            if (response && response.lapak_status === 'penuh') {
                                // Jika error karena lapak penuh, tampilkan pop-up khusus
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Pendaftaran Gagal!',
                                    text: response.message, // Ambil pesan dari controller
                                });
                            } else {
                                // Untuk error validasi atau error 400 lainnya
                                alertWarning(response.message || 'Terjadi kesalahan validasi.');
                            }
                        } else {
                            // Untuk error server lainnya (500, dll)
                            alertWarning('Terjadi kesalahan pada server. Silakan coba lagi.');
                        }
                    }
                });
            }

            // hapus data
            $(document).on('click', '.btn-hapus-event', function(e) {
                var Id = $(this).data('id');
                var jumlahPeserta = $(this).data('jumlahPeserta');
                let evenBerlangsung = $(this).data('evenBerlangsung');
                let evenSelesai = $(this).data('evenSelesai');

                if (evenBerlangsung) {
                    alertWarning('Event sedang berjalan tidak dapat dihapus.');
                    return false;
                }

                if (evenSelesai) {
                    alertWarning('Event tidak dapat dihapus, karena sudah masuk Reporting.');
                    return false;
                }

                var token = $("meta[name='csrf-token']").attr("content");
                alertConfirm('Apakah anda yakin ingin menghapus event/lomba ini?', 'warning').then((
                    result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('destroy.event') }}",
                            method: "POST",
                            dataType: "JSON",
                            data: {
                                'id': Id,
                                '_token': token
                            },
                            beforeSend: function() {
                                alertLoading();
                            },
                            success: function(data) {
                                if (data.status == 200) {
                                    alertBerhasil(data.message).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href =
                                                "{{ route('daftar.event') }}"
                                        } else {
                                            window.location.href =
                                                "{{ route('daftar.event') }}"
                                        }
                                    });
                                } else {
                                    alertWarning(data.message);
                                }
                            },
                            error: function(data) {
                                console.log(data);
                            }
                        })
                    }
                })
            });

            // publish
            $(document).on('click', '.btn-publish-event', function(e) {
                var Id = $(this).data('id');
                var token = $("meta[name='csrf-token']").attr("content");
                alertConfirm('Apakah anda yakin ingin publish event/lomba ini?', 'warning').then((
                    result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('publish.event') }}",
                            method: "POST",
                            dataType: "JSON",
                            data: {
                                'id': Id,
                                '_token': token
                            },
                            beforeSend: function() {
                                alertLoading();
                            },
                            success: function(data) {
                                if (data.status == 200) {
                                    alertBerhasil(data.message).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href =
                                                "{{ route('daftar.event') }}"
                                        } else {
                                            window.location.href =
                                                "{{ route('daftar.event') }}"
                                        }
                                    });
                                } else {
                                    alertWarning(data.message);
                                }
                            },
                            error: function(data) {
                                console.log(data);
                            }
                        })
                    }
                })
            });

            $(document).on('click', '.btn-denah-lapak', function(e) {
                e.preventDefault();
                $('#basic-modal').modal('show');
                $('#basic-modal').find('.modal-title').text('Denah Lapak');
                $('#basic-modal').find('.btn-simpan-modal').removeClass('d-block');
                $('#basic-modal').find('.btn-simpan-modal').addClass('d-none');
                var html = `
                    <div class="text-center">
                        <img src="${image_lapak}" class="rounded" alt="..." style="width: 70%">
                    </div>
                `;
                $('#basic-modal').find('.is-form-input').empty().append(html);
            });

            $(document).on('change', '#check-jenis-daftar', function(e) {
                var html = '';
                addInputFormPendaftaran();

                // Clear validation states when toggling
                $('.btn-simpan-modal').prop('disabled', false);
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                if ($(this).is(':checked')) {
                    $('#tipe_pendaftaran').val(1);
                    $('#tipe_pendaftaran').attr('disabled', true);
                    $('#label-jenis-daftar').text('On');
                    html += `
                        <div class="form-group">
                            <label for="nama_member">Nama Member*</label>
                            <input type="text" class="form-control" id="nama_member" name="nama_member" required placeholder="Nama Member" required>
                        </div>
                        <div class="form-group">
                            <label for="no_lapak">No Lapak*</label>
                            <input type="number" min="1" max="138" class="form-control" id="no_lapak" name="no_lapak" required placeholder="No Lapak" required>
                        </div>
                    `;
                    $('.is-form-input-id-member').empty().append(html);
                    $('#basic-modal').find('.form-input-pendaftaran').empty();

                    $('#no_lapak').rules('add', {
                        required: true,
                        messages: {
                            required: 'No Lapak harus diisi',
                            min: 'No Lapak tidak boleh kurang dari 1',
                            max: 'No Lapak tidak boleh lebih dari 138',
                        }
                    });

                } else {
                    $('#tipe_pendaftaran').attr('disabled', false);
                    $('#label-jenis-daftar').text('Off');
                    html += `
                        <div class="form-group parent-error-label">
                            <select class="choices form-select w-100 select-2-form id_member" id="id_member" nama="id_member" required data-label="ID Member/No Telepon/Nama Member">
                            </select>
                        </div>
                    `;
                    $('.is-form-input-id-member').empty().append(html);
                    select2IdMember();
                }
            });

            function select2IdMember() {
                // cari member v2 select 2
                var token = $("meta[name='csrf-token']").attr("content");
                $('.id_member').each(function () {
                    $(this)
                    .wrap("<div class=\"position-relative\"></div>")
                    .select2({
                        placeholder: "ID Member/No Telepon/Nama Member",
                        allowClear: true,
                        dropdownParent: $(this).parent(),
                        width: '100%',
                        ajax: {
                            url: "{{ route('cari.peserta') }}",
                            method: "POST",
                            dataType: 'json',
                            delay: 250,
                            data: function(params) {
                                return {
                                    id_member: params.term,
                                    _token: token
                                };
                            },
                            processResults: function(data) {
                                return {
                                    results: $.map(data.data, function(item) {
                                        return {
                                            id: item.id_member,
                                            text: `${item.no_telpon !== '0' ? item.nama_member + ' - ' + item.no_telpon : item.nama_member}${item.jenis_member == 3 ? ' - VIP' : ''}`
                                        };
                                    })
                                };
                            }
                        }
                    }).on('change', function(e) {
                        e.preventDefault();
                        $('#basic-modal').find('.form-input-pendaftaran').empty();
                        $('#basic-modal').find('.btn-simpan-modal').removeClass('d-none');
                        $('#basic-modal').find('.btn-simpan-modal').addClass('d-block');
                        var idMember = $(this).val();
                        var idEvent = $('#id_event').val();

                        if (idMember === null) {
                            return false;
                        }

                        $.ajax({
                            url: "{{ route('cek.pendaftaran.peserta') }}",
                            method: "POST",
                            dataType: "JSON",
                            data: {
                                'id_event': idEvent,
                                'id_member': idMember,
                                '_token': token
                            },
                            beforeSend: function() {
                                alertLoading();
                            },
                            success: function(data) {
                                $('#basic-modal').modal('hide');
                                setTimeout(() => {
                                    swal.close();
                                    var message = '';
                                    var title = '';
                                    var icon = '';
                                    if (data.status == 200) {
                                        title = 'Berhasil!';
                                        icon = 'success';
                                        message = `
                                            <div class="text-center">
                                                <span class="d-block">ID Member : ${data.data.id_member}</span>
                                                <span class="d-block">Nama Member : ${data.data.nama_member}</span>
                                                <span class="d-block">No Telepon : ${data.data.no_telpon !== '0' ? data.data.no_telpon : '-'}</span>
                                            </div>
                                        `;

                                        Swal.fire({
                                            icon: icon,
                                            title: title,
                                            html: message,
                                            buttonsStyling: false,
                                            confirmButtonText: "Lanjutkan",
                                            customClass: {
                                                confirmButton: 'btn btn-secondary text-white ',
                                            }
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                addInputFormPendaftaran();
                                                if (data.data.jenis_member == 3) {
                                                    $('#tipe_pendaftaran').val(1);
                                                    $('#tipe_pendaftaran').attr('disabled', true);
                                                    var html = `
                                                        <div class="form-group">
                                                            <label for="no_lapak">No Lapak*</label>
                                                            <input type="number" min="1" max="138" class="form-control" id="no_lapak" name="no_lapak" required placeholder="No Lapak" required>
                                                        </div>
                                                    `;
                                                    $('.form-input-random-lapak').empty().append(html);
                                                    $('#no_lapak').rules('add', {
                                                        required: true,
                                                        messages: {
                                                            required: 'No Lapak harus diisi',
                                                            min: 'No Lapak tidak boleh kurang dari 1',
                                                            max: 'No Lapak tidak boleh lebih dari 138',
                                                        }
                                                    });
                                                }else{
                                                    $('#tipe_pendaftaran').attr('disabled', false);
                                                }
                                                $('#basic-modal').modal('show');
                                            }
                                        });

                                    } else {

                                        title = 'Perhatian!';
                                        icon = 'warning';
                                        message = `
                                            <div class="text-center">
                                                <span class="d-block">${data.message}</span>
                                            </div>
                                        `;

                                        Swal.fire({
                                            icon: icon,
                                            title: title,
                                            html: message,
                                            buttonsStyling: false,
                                            showCancelButton: data.message ==
                                                'Member tidak ditemukan' ? true :
                                                false,
                                            confirmButtonText: data.message ==
                                                'Member tidak ditemukan' ?
                                                'Daftar Member Baru' : 'Keluar',
                                            cancelButtonText: data.message ==
                                                'Member tidak ditemukan' ? 'Batal' :
                                                '',
                                            customClass: {
                                                confirmButton: 'btn btn-secondary',
                                                cancelButton: 'btn btn-danger ms-2',
                                            }
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                $(".id_member").empty().trigger(
                                                    'change');
                                                $('#basic-modal').modal('show');
                                            }
                                        });

                                    }
                                }, 2000);
                            },
                            error: function(data) {
                                console.log(data);
                            }
                        });
                    });
                });
            }

            $(document).on('click', '.btn-event-start', function(e) {
                e.preventDefault();
                var token = $("meta[name='csrf-token']").attr("content");
                var event = $(this).data('event');
                var idEvent = event.id_perlombaan;

                if (event.get_petugas_p_f_c.deleted_at) {
                    alertWarning('Petugas Saat ini tidak tersedia, silahkan pilih petugas baru!');
                    return false;
                }

                $.ajax({
                    url: "{{ route('start.stop.event') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'id_event': idEvent,
                        'start': true,
                        '_token': token
                    },
                    beforeSend: function() {
                        alertLoading();
                    },
                    success: function(data) {
                        if (data.status == 200) {
                            alertBerhasil(data.message).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                } else {
                                    location.reload();
                                }
                            });
                        }else{
                            alertWarning(data.message);
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
            })

            $(document).on('click', '.btn-event-end', function(e) {
                e.preventDefault();
                var token = $("meta[name='csrf-token']").attr("content");
                var event = $(this).data('event');
                var idEvent = event.id_perlombaan;
                $.ajax({
                    url: "{{ route('start.stop.event') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'id_event': idEvent,
                        'end': true,
                        '_token': token
                    },
                    beforeSend: function() {
                        alertLoading();
                    },
                    success: function(data) {
                        if (data.status == 200) {
                            alertBerhasil(data.message).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                } else {
                                    location.reload();
                                }
                            });
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
            })

            $(document).on('click', '#btn-info-vip', function(e){
                e.preventDefault();
                alertWarning(`
                    Member VIP yang sudah terdaftar,
                    bisa daftar melalui form default
                    tidak perlu daftar kembali.
                `);

            });

            // Real-time lapak availability check
            $(document).on('input change', '#no_lapak', function(e) {
                var noLapak = parseInt($(this).val());
                var max = 138;

                if (noLapak && noLapak > 0 && noLapak <= max) {
                    var event = $('.btn-daftar-event').data('event');
                    var terisi = [];

                    if (event && event.get_pendaftarans != null) {
                        event.get_pendaftarans.forEach((items, i) => {
                            items.get_lis_no_lapak.forEach((item, index) => {
                                if (!terisi.includes(item.no_lapak)) {
                                    terisi.push(item.no_lapak);
                                }
                            })
                        })
                    }

                    if (terisi.includes(noLapak)) {
                        $(this).addClass('is-invalid');
                        // Remove any existing error message
                        $(this).next('.invalid-feedback').remove();
                        // Add error message
                        $(this).after('<div class="invalid-feedback">Lapak Sudah Tidak Tersedia!</div>');
                        $('.btn-simpan-modal').prop('disabled', true);
                    } else {
                        $(this).removeClass('is-invalid');
                        $(this).next('.invalid-feedback').remove();
                        $('.btn-simpan-modal').prop('disabled', false);
                    }
                } else if (noLapak && noLapak > max) {
                    $(this).addClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                    $(this).after('<div class="invalid-feedback">Lapak Sudah Tidak Tersedia!</div>');
                    $('.btn-simpan-modal').prop('disabled', true);
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                    $('.btn-simpan-modal').prop('disabled', false);
                }
            });

            // Real-time team member availability check
            $(document).on('input change', '.jumlah_anggota', function(e) {
                var max = 138;
                var event = $('.btn-daftar-event').data('event');
                var terisi = [];

                // Get currently occupied lapak
                if (event && event.get_pendaftarans != null) {
                    event.get_pendaftarans.forEach((items, i) => {
                        items.get_lis_no_lapak.forEach((item, index) => {
                            if (!terisi.includes(item.no_lapak)) {
                                terisi.push(item.no_lapak);
                            }
                        })
                    })
                }

                var availableLapak = max - terisi.length;
                var totalMembersNeeded = 0;

                // Calculate total members needed from all teams
                $('.jumlah_anggota').each(function() {
                    var value = parseInt($(this).val()) || 0;
                    totalMembersNeeded += value;
                });

                // Clear all previous validation states for team member inputs
                $('.jumlah_anggota').removeClass('is-invalid');
                $('.jumlah_anggota').next('.invalid-feedback').remove();

                if (totalMembersNeeded > availableLapak) {
                    // Mark all team member inputs as invalid
                    $('.jumlah_anggota').addClass('is-invalid');
                    $(this).after('<div class="invalid-feedback">Jumlah Anggota Tidak Tersedia Di Lapak!<br>Lapak yang tersedia : ' + availableLapak + '</div>');
                    $('.btn-simpan-modal').prop('disabled', true);
                } else {
                    $('.btn-simpan-modal').prop('disabled', false);
                }
            });

            tableFormatText();
            function tableFormatText(){
                var tanggalInputText = $('.text-tanggal-mulai');
                for (var key of Object.keys(tanggalInputText)) {
                    var date = new Date(tanggalInputText[key].data);
                    if (date != 'Invalid Date') {
                        tanggalInputText[key].innerText = moment(date).format('LL');
                    }
                }
            }

            function generateUniqueId(length = 8) {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                let result = 'BKG-';
                for (let i = 0; i < length; i++) {
                    result += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                return result + '-' + moment().format("YY");
            }

            $(document).on('keypress', '#tipe_pendaftaran', function(e) {
                var charCode = (e.which) ? e.which : e.keyCode;
                const submitButton = $(document).find('#btn-simpan-modal');
                if (charCode === 13) {
                    e.preventDefault();
                    submitButton.click();
                }
            });

            $(document).on('keypress', '#no_lapak', function(e) {
                var charCode = (e.which) ? e.which : e.keyCode;
                const submitButton = $(document).find('#btn-simpan-modal');
                if (charCode === 13) {
                    e.preventDefault();
                    const new_member_vip = $(document).find('#check-jenis-daftar');
                    if (new_member_vip.is(':checked')) {
                        submitButton.click();
                    }
                }
            });

            $(document).on('keypress', '.jumlah_anggota', function(e) {
                var charCode = (e.which) ? e.which : e.keyCode;
                const submitButton = $(document).find('#btn-simpan-modal');
                if (charCode === 13) {
                    e.preventDefault();
                    submitButton.click();
                }
            });

            // Simple dropdown functionality - menggunakan cara yang sama dengan teman
            $(document).on('click', '.dropdown-toggle', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Dropdown toggle clicked!');

                var $dropdown = $(this).next('.dropdown-menu');
                console.log('Dropdown menu found:', $dropdown.length);

                if ($dropdown.length) {
                    $('.dropdown-menu').not($dropdown).removeClass('show');
                    $dropdown.toggleClass('show');
                }
            });

            // Close dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown-menu').removeClass('show');
                }
            });

            // Close dropdown when clicking on dropdown items
            $(document).on('click', '.dropdown-item', function(e) {
                var $dropdownMenu = $(this).closest('.dropdown-menu');
                if ($dropdownMenu.length) {
                    $dropdownMenu.removeClass('show');
                }
            });            // Event handler untuk pilihan dropdown Pendaftaran Tanpa Peserta
            $(document).on('click', '.tanpa-peserta-option', function(e) {
                e.preventDefault();
                e.stopPropagation();

                var eventId = $(this).data('event-id');
                var jumlahAnggota = $(this).data('jumlah');

                // Close dropdown
                $('.dropdown-menu').removeClass('show');

                if (jumlahAnggota === 'lainnya') {
                    // Show input dialog for custom amount
                    Swal.fire({
                        title: 'Masukkan Jumlah Anggota',
                        input: 'number',
                        inputAttributes: {
                            autocapitalize: 'off',
                            min: 1,

                        },
                        showCancelButton: true,
                        confirmButtonText: 'Daftar',
                        cancelButtonText: 'Batal',
                        showLoaderOnConfirm: true,
                        preConfirm: (customJumlah) => {
                            if (!customJumlah || customJumlah < 1 || customJumlah > 39) {
                                Swal.showValidationMessage('Jumlah anggota harus antara 1-39');
                                return false;
                            }
                            return customJumlah;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            showRandomLapakPopup(eventId, result.value);
                        }
                    });
                } else {
                    // Direct to random lapak popup with predefined amount
                    showRandomLapakPopup(eventId, jumlahAnggota);
                }
            });

            // Function untuk menampilkan popup random lapak
            function showRandomLapakPopup(eventId, jumlahAnggota) {
                var lapakNumbers = [];
                var lapakHtml = '';

                // Determine column size based on number of items for better alignment
                var colSize = '';
                if (jumlahAnggota <= 3) {
                    colSize = 'col-md-4 col-sm-6';
                } else if (jumlahAnggota <= 4) {
                    colSize = 'col-md-3 col-sm-6';
                } else if (jumlahAnggota <= 6) {
                    colSize = 'col-md-2 col-sm-4';
                } else {
                    colSize = 'col-md-2 col-sm-3';
                }

                // Generate lapak number displays
                for (let i = 0; i < jumlahAnggota; i++) {
                    lapakNumbers.push('???');
                    lapakHtml += `
                        <div class="${colSize} mb-3 d-flex justify-content-center">
                            <div class="card text-center shadow-sm" style="min-width: 100px; max-width: 120px;">
                                <div class="card-body py-3 px-2">
                                    <div class="d-flex justify-content-center align-items-center" style="height: 50px;">
                                        <h2 class="card-title mb-0 lapak-number fw-bold text-primary" id="lapak-${i}" style="font-size: 2.2rem;">???</h2>
                                    </div>
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">Lapak ${i + 1}</small>
                                </div>
                            </div>
                        </div>
                    `;
                }

                Swal.fire({
                    title: 'Random Lapak Tanpa Peserta',
                    html: `
                        <div class="container-fluid">
                            <div class="row mb-3">
                                <div class="col-12">
                                    <label for="nama-peserta-optional" class="form-label">Nama Peserta (Opsional)</label>
                                    <input type="text" class="form-control" id="nama-peserta-optional"
                                           placeholder="Masukkan nama peserta (opsional)">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h6>Jumlah Anggota: ${jumlahAnggota}</h6>
                                    <p class="text-muted">Nomor lapak akan muncul setelah di-random</p>
                                </div>
                            </div>
                            <div class="row justify-content-center" id="lapak-container">
                                ${lapakHtml}
                            </div>
                            <div class="row mt-3">
                                <div class="col-12 text-center">
                                    <button type="button" class="btn btn-primary btn-random-start" id="btn-random-start">
                                        <i class="fas fa-dice"></i> Mulai Random Lapak
                                    </button>
                                </div>
                            </div>
                        </div>
                    `,
                    width: jumlahAnggota > 6 ? '800px' : '600px',
                    showCancelButton: true,
                    showConfirmButton: false,
                    cancelButtonText: 'Batal',
                    allowOutsideClick: false,
                    didOpen: () => {
                        // Event handler untuk button random
                        $('#btn-random-start').on('click', function() {
                            startRandomLapak(eventId, jumlahAnggota);
                        });
                    }
                });
            }

            // Function untuk memulai animasi random lapak
            let randomInterval = null;
            let isRandoming = false;
            let finalResults = null; // Menyimpan hasil dari backend

            function startRandomLapak(eventId, jumlahAnggota) {
                if (isRandoming) return;

                isRandoming = true;
                finalResults = null;
                $('#btn-random-start').hide();

                // Show stop button
                var stopButtonHtml = `
                    <button type="button" class="btn btn-danger" id="btn-stop-random">
                        <i class="fas fa-stop"></i> Stop
                    </button>
                `;
                $('#btn-random-start').parent().append(stopButtonHtml);

                // Event handler untuk stop button
                $('#btn-stop-random').on('click', function() {
                    stopRandomAnimation(eventId, jumlahAnggota);
                });

                // Langsung hit backend untuk mendapatkan hasil sementara animasi berjalan
                getRandomLapakNumbers(eventId, jumlahAnggota);

                // Animasi random berjalan sambil menunggu hasil backend
                randomInterval = setInterval(function() {
                    for (let i = 0; i < jumlahAnggota; i++) {
                        var randomNum = Math.floor(Math.random() * 138) + 1;
                        $(`#lapak-${i}`).text(randomNum);
                    }
                }, 100);
            }

            // Function untuk stop animasi random
            function stopRandomAnimation(eventId, jumlahAnggota) {
                if (randomInterval) {
                    clearInterval(randomInterval);
                    randomInterval = null;
                }
                isRandoming = false;

                // Hide stop button
                $('#btn-stop-random').remove();

                // Jika hasil sudah ada, langsung tampilkan
                if (finalResults) {
                    displayFinalResults(finalResults, eventId, jumlahAnggota);
                } else {
                    // Jika belum ada hasil, tampilkan loading sebentar
                    for (let i = 0; i < jumlahAnggota; i++) {
                        $(`#lapak-${i}`).text('...');
                    }
                }
            }

            // Function untuk mendapatkan nomor lapak random dari backend
            function getRandomLapakNumbers(eventId, jumlahAnggota, callback) {
                console.log('Fetching random lapak numbers from backend...');
                var token = $("meta[name='csrf-token']").attr("content");

                $.ajax({
                    url: "{{ route('random.lapak') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'action': 'random_tanpa_peserta',
                        'id_event': eventId,
                        'jumlah_anggota': jumlahAnggota,
                        '_token': token
                    },
                    success: function(data) {
                        if (data.status == 200) {
                            // Ensure numbers are sorted (backend already sorts them, but extra safety)
                            var sortedNumbers = data.data || data.lapak_numbers || [];

                            console.log('Random Lapak Results:', {
                                'Original': data.lapak_numbers,
                                'Sorted': sortedNumbers,
                                'Event ID': eventId,
                                'Jumlah Anggota': jumlahAnggota
                            });

                            // Call callback if provided
                            if (typeof callback === 'function') {
                                callback(sortedNumbers);
                            } else {
                                // Legacy support - store results globally
                                window.finalResults = sortedNumbers;
                                
                                // Try to display if display function exists
                                if (typeof displayFinalResults === 'function') {
                                    displayFinalResults(sortedNumbers, eventId, jumlahAnggota);
                                }
                            }
                        } else {
                            console.error('Backend returned error:', data);
                            if (typeof callback === 'function') {
                                callback(null); // Signal error to callback
                            }
                            
                            // Show user-friendly error
                            if (typeof alertWarning === 'function') {
                                alertWarning(data.message || 'Gagal mendapatkan nomor lapak');
                            } else {
                                alert(data.message || 'Gagal mendapatkan nomor lapak');
                            }
                            
                            if (typeof showRetryButton === 'function') {
                                showRetryButton(eventId, jumlahAnggota);
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', {
                            status: xhr.status,
                            responseText: xhr.responseText,
                            error: error
                        });
                        
                        let errorMessage = 'Terjadi kesalahan saat mendapatkan nomor lapak';
                        
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.message) {
                                errorMessage = response.message;
                            }
                        } catch (e) {
                            // Use default error message
                        }
                        
                        if (typeof callback === 'function') {
                            callback(null); // Signal error to callback
                        }
                        
                        if (typeof alertWarning === 'function') {
                            alertWarning(errorMessage);
                        } else {
                            alert(errorMessage);
                        }
                        
                        if (typeof showRetryButton === 'function') {
                            showRetryButton(eventId, jumlahAnggota);
                        }
                    }
                });
            }

            // Function untuk menampilkan hasil final
            function displayFinalResults(sortedNumbers, eventId, jumlahAnggota) {
                // Langsung tampilkan hasil tanpa animasi
                sortedNumbers.forEach((lapakNum, index) => {
                    $(`#lapak-${index}`)
                        .removeClass('text-primary text-muted lapak-loading')
                        .addClass('text-success')
                        .text(lapakNum);
                });

                // Show buttons langsung
                var buttonsHtml = `
                    <button type="button" class="btn btn-warning me-2" id="btn-random-ulang">
                        <i class="fas fa-dice"></i> Random Ulang
                    </button>
                    <button type="button" class="btn btn-success" id="btn-simpan-pendaftaran">
                        <i class="fas fa-save"></i> Simpan Pendaftaran
                    </button>
                `;
                $('#btn-random-start').parent().html(buttonsHtml);

                // Event handler untuk random ulang
                $('#btn-random-ulang').on('click', function() {
                    // Reset display
                    finalResults = null;
                    for (let i = 0; i < jumlahAnggota; i++) {
                        $(`#lapak-${i}`)
                            .removeClass('text-success lapak-number reveal lapak-loading')
                            .addClass('text-primary')
                            .text('???');
                    }

                    // Show mulai random button again
                    $(this).parent().html(`
                        <button type="button" class="btn btn-primary btn-random-start" id="btn-random-start">
                            <i class="fas fa-dice"></i> Mulai Random Lapak
                        </button>
                    `);

                    $('#btn-random-start').on('click', function() {
                        startRandomLapak(eventId, jumlahAnggota);
                    });
                });

                // Event handler untuk simpan - ambil nama peserta saat tombol diklik
                $('#btn-simpan-pendaftaran').on('click', function() {
                    var namaPeserta = $('#nama-peserta-optional').val() || null; // Ambil nama saat simpan
                    simpanPendaftaranTanpaPeserta(eventId, jumlahAnggota, sortedNumbers, namaPeserta);
                });
            }            // Function untuk show retry button
            function showRetryButton(eventId, jumlahAnggota) {
                // Reset semua state
                finalResults = null;
                isRandoming = false;
                if (randomInterval) {
                    clearInterval(randomInterval);
                    randomInterval = null;
                }

                // Reset display ke keadaan awal
                for (let i = 0; i < jumlahAnggota; i++) {
                    $(`#lapak-${i}`)
                        .text('???')
                        .removeClass('text-success text-muted lapak-number reveal lapak-loading')
                        .addClass('text-primary');
                }

                $('#btn-random-start').parent().html(`
                    <button type="button" class="btn btn-primary" id="btn-random-retry">
                        <i class="fas fa-dice"></i> Coba Lagi
                    </button>
                `);

                $('#btn-random-retry').on('click', function() {
                    startRandomLapak(eventId, jumlahAnggota);
                });
            }

            // Function untuk menyimpan pendaftaran tanpa peserta
            function simpanPendaftaranTanpaPeserta(eventId, jumlahAnggota, lapakNumbers, namaPeserta) {
                var token = $("meta[name='csrf-token']").attr("content");

                $.ajax({
                    url: "{{ route('daftar') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'action': 'simpan_tanpa_peserta',
                        'id_event': eventId,
                        'lapak_numbers': lapakNumbers,
                        'nama_peserta': namaPeserta,
                        '_token': token
                    },
                    beforeSend: function() {
                        $('#btn-simpan-pendaftaran').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
                        $('#btn-random-ulang').prop('disabled', true);
                    },
                    success: function(data) {
                        // Bagian ini sekarang HANYA untuk pendaftaran yang 100% berhasil
                        Swal.close();
                        if (data.status == 200) {
                            alertBerhasil(data.message).then((result) => {
                                $('#table-content').DataTable().ajax.reload();
                            });
                        } else {
                            // Fallback jika ada pesan error tak terduga
                            alertWarning(data.message);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        // --- INI BAGIAN UNTUK MENANGKAP PENDAFTARAN GAGAL ---
                        Swal.close();

                        if (jqXHR.status === 400) {
                            let response = jqXHR.responseJSON;
                            if (response && response.lapak_status === 'penuh') {
                                // Jika error karena lapak penuh, tampilkan pop-up khusus
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Pendaftaran Gagal!',
                                    text: response.message, // Ambil pesan dari controller
                                });
                            } else {
                                // Untuk error validasi atau error 400 lainnya
                                alertWarning(response.message || 'Terjadi kesalahan validasi.');
                            }
                        } else {
                            // Untuk error server lainnya (500, dll)
                            console.log('Error:', jqXHR.responseText);
                            alertWarning('Terjadi kesalahan pada server. Silakan coba lagi.');
                        }
                    }
                });
            }

            // Function untuk mendaftar tanpa peserta (legacy - tetap ada untuk fallback)
            function daftarTanpaPeserta(eventId, jumlahAnggota) {
                var token = $("meta[name='csrf-token']").attr("content");

                $.ajax({
                    url: "{{ route('daftar') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'tanpa_peserta': true,
                        'id_event': eventId,
                        'jumlah_anggota': jumlahAnggota,
                        '_token': token
                    },
                    beforeSend: function() {
                        alertLoading();
                    },
                    success: function(data) {
                        // Bagian ini sekarang HANYA untuk pendaftaran yang 100% berhasil
                        Swal.close();
                        if (data.status == 200) {
                            alertBerhasil(data.message).then((result) => {
                                $('#table-content').DataTable().ajax.reload();
                            });
                        } else {
                            // Fallback jika ada pesan error tak terduga
                            alertWarning(data.message);
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        // --- INI BAGIAN UNTUK MENANGKAP PENDAFTARAN GAGAL ---
                        Swal.close();

                        if (jqXHR.status === 400) {
                            let response = jqXHR.responseJSON;
                            if (response && response.lapak_status === 'penuh') {
                                // Jika error karena lapak penuh, tampilkan pop-up khusus
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Pendaftaran Gagal!',
                                    text: response.message, // Ambil pesan dari controller
                                });
                            } else {
                                // Untuk error validasi atau error 400 lainnya
                                alertWarning(response.message || 'Terjadi kesalahan validasi.');
                            }
                        } else {
                            // Untuk error server lainnya (500, dll)
                            console.log('Error:', jqXHR.responseText);
                            alertWarning('Terjadi kesalahan pada server. Silakan coba lagi.');
                        }
                    }
                });
            }


        });
    </script>
@endsection
