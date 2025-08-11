<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denah Kolam Pancing</title>
    <link rel="shortcut icon" href="{{ asset('public/assets/images/favicon.ico') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/sweetalert2/sweetalert2.min.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
            position: relative;
            height: auto;
            min-height: 100% !important;
        }

        .denah-container {
            width: fit-content;
        }

        .title {
            position: relative;
            text-align: center;
            margin-bottom: 50px;
            font-size: 30px;
            font-weight: bold;
        }

        .kolam-container {
            position: relative;
            width: 2300px;
            margin: 50px;
            top: 1rem;
            zoom: 59%;
        }

        .number-box {
            width: 40px;
            height: 40px;
            border: 1px solid black;
            text-align: center;
            line-height: 40px;
            font-size: 12px;
            font-weight: bold;
            background-color: white;
        }

        .kolam-label {
            position: absolute;
            top: 50%;
            left: 30%;
            transform: translate(-50%, -50%);
            font-size: 40px;
            font-weight: bold;
            text-align: center;
        }

        .number-container {
            position: absolute;
        }

        /* Nomor di sisi atas */
        .top-row {
            top: -50px;
            left: 0;
            display: flex;
            gap: 2px;
        }

        /* Nomor di sisi kanan */
        .right-column {
            right: 32%;
            top: 465px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        /* Nomor di sisi bawah */
        .bottom-row {
            top: 420px;
            left: 67%;
            display: flex;
            gap: 2px;
        }

        /* Nomor di sisi kiri */
        .left-column {
            left: -50px;
            bottom: 1%;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .color-default{
            background-color: white;
            color: white;
        }

        .red-color{
            background-color: red;
            color: white;
        }

        .gray-color{
            background-color: #929699;
            color: white;
            opacity: 0.7;
        }

        .disabled-slot {
            background-color: #cccccc !important;
            color: #666666 !important;
            opacity: 0.6 !important;
            cursor: no-drop !important;
            border-color: #999999 !important;
        }

        /* Add hover effect for clickable lapaks (admin only) */
        @if($isAdmin)
        .number-box:hover {
            transform: scale(1.1);
            transition: transform 0.2s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .number-box.gray-color:hover {
            background-color: #7a7d7f !important;
        }
        @endif

        /* Add visual indicator for admin */
        @if($isAdmin)
        .number-box::before {
            content: '';
            position: absolute;
            top: -2px;
            right: -2px;
            width: 8px;
            height: 8px;
            background: #007bff;
            border-radius: 50%;
            display: none;
        }

        .number-box:hover::before {
            display: block;
        }
        @endif

        .vip-color{
            background-color: rgb(78, 151, 8);
            color: white;
        }

        .CellWithComment {
            position: relative;
        }

        .CellComment {
            display: none;
            position: absolute;
            z-index: 100;
            border: 1px;
            background-color: white;
            border-style: solid;
            border-width: 1px;
            border-color: #dce7f1;
            padding: 3px;
            color: #607080;
            top: 20px;
            left: 20px;
            width: 250px;
            border-radius: 10px;
        }

        .CellWithComment:hover span.CellComment {
            display: block;
        }

        .select2-container--default .select2-selection--single {
            background-color: #fff;
            border: 0px !important;
            border-radius: 4px;
            height: 2rem;
            width: 25rem;
            box-shadow: 2px 2px 1px 0px #aaa;
        }

        /* Sidebar Styles */
        .sidebar-config {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background: white;
            box-shadow: -2px 0 5px rgba(0,0,0,0.1);
            transition: right 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-config.open {
            right: 0;
        }

        .sidebar-header {
            padding: 20px;
            background: #007bff;
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .sidebar-content {
            padding: 20px;
        }

        .lapak-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #f8f9fa;
        }

        .lapak-item.inactive {
            background: #ffe6e6;
            border-color: #ff9999;
        }

        .toggle-sidebar-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1001;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        /* Toast notification styles */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 100px;
            z-index: 1050;
        }

        .custom-toast {
            min-width: 300px;
            max-width: 500px;
        }

        .toggle-sidebar-btn:hover {
            background: #0056b3;
        }

        .zone-group {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
        }

        .zone-header {
            font-weight: bold;
            margin-bottom: 10px;
            color: #007bff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .zone-toggle-all {
            font-size: 12px;
            padding: 2px 8px;
        }

    </style>
</head>
<body>
    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <div class="denah-container">
        <div class="title">
            DENAH KOLAM PANCING<br>PETROKIMIA GRESIK
        </div>
        <div class="mb-2 mt-2">
            <div class="card mx-auto shadow-sm rounded border-0" style="width: 60%;">
                <div class="card-body">
                    <div class="d-flex justify-content-start">
                        <div class="p-2 bd-highlight" style="width: 35%;">
                            <img src="{{ $eventModel->file_images ? asset('public/assets/file_image_event/' . $eventModel->file_images) : asset('public/assets/images/logo/logo_01.png') }}" class="img-thumbnail shadow-sm bg-body rounded" alt="Hero Image">
                        </div>
                        <div class="p-2 bd-highlight">
                            <span class="d-block">
                                <h3>{{ $eventModel->nama_perlombaan }}</h3>
                            </span>
                            <p>{!! $eventModel->deskripsi !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex bd-highlight">
            <div class="me-auto p-2 bd-highlight">
                <div class="form-group">
                    <select class="choices form-select select-2-form js-data-example-ajax" id="id_member" name="id_member"></select>
                </div>
            </div>
            <div class="p-2 bd-highlight show-keterangan"></div>
        </div>

        <div class="kolam-container">
            {{-- svg bentuk kolam --}}
            <svg width="2300" height="1650" xmlns="http://www.w3.org/2000/svg" style="display: block; margin: 0 auto;">
                <polygon points="0,0 2300,0 2300,400 1500,400 1500,1650 0,1650"
                        fill="#f0f0f0" stroke="black" stroke-width="4" />
            </svg>

            <div class="kolam-label">KOLAM UTAMA</div>
            <!-- Nomor-nomor di sekitar kolam -->
            <div class="number-container top-row">
                @for ($i = 23; $i >= 1; $i--)
                    <div class="CellWithComment text-center number-box box-id-{{ $i }}"
                         data-lapak="{{ $i }}">
                        {{ $i }}
                        <div class="CellComment-{{ $i }}"></div>
                    </div>
                @endfor
                <div style="margin-left: 10px"></div>
                @for ($i = 138; $i >= 131; $i--)
                    <div class="CellWithComment text-center number-box box-id-{{ $i }}"
                         data-lapak="{{ $i }}">
                        {{ $i }}
                        <div class="CellComment-{{ $i }}"></div>
                    </div>
                @endfor
                <div style="margin-left: 10px"></div>
                @for ($i = 130; $i >= 108; $i--)
                    <div class="CellWithComment text-center number-box box-id-{{ $i }}"
                         data-lapak="{{ $i }}">
                        {{ $i }}
                        <div class="CellComment-{{ $i }}"></div>
                    </div>
                @endfor
            </div>
            <div class="number-container right-column">
                @for ($i = 90; $i >= 63; $i--)
                    <div class="CellWithComment text-center number-box box-id-{{ $i }}"
                         data-lapak="{{ $i }}">
                        {{ $i }}
                        <div class="CellComment-{{ $i }}"></div>
                    </div>
                @endfor
            </div>
            <div class="number-container bottom-row">
                @for ($i = 91; $i <= 107; $i++)
                    <div class="CellWithComment text-center number-box box-id-{{ $i }}"
                         data-lapak="{{ $i }}">
                        {{ $i }}
                        <div class="CellComment-{{ $i }}"></div>
                    </div>
                @endfor
            </div>
            <div class="number-container left-column">
                @for ($i = 24; $i <= 62; $i++)
                    <div class="CellWithComment text-center number-box box-id-{{ $i }}"
                         data-lapak="{{ $i }}">
                        {{ $i }}
                        <div class="CellComment-{{ $i }}"></div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</body>
<script src="{{ asset('public/assets/js/jquery.js') }}"></script>
<script src="{{ asset('public/assets/vendors/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    var id_perlombaan = @json($id);
    var event = @json($eventModel);
    var pusher_app_key = @json($pusher_app_key);
    var isAdmin = @json($isAdmin);
    var notRandomLapak = @json($notRandomLapak);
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

    const NoTelpon = (data) => {
            if (!isAdmin) {
                let countString = data.length - 4;
                let lastFour = data?.slice(-4);
                let first = data.substring(0, countString);
                let result = first.replace(/./g, "x");
                return result + lastFour;
            }else{
                return data;
            }
        }

    $(document).ready(function(){
        var token = $("meta[name='csrf-token']").attr("content");
        var list_pendaftaran = event.get_pendaftarans;
        let listNoLapak = [];

        showPeserta();

        // Pusher.logToConsole = true;
        var pusher = new Pusher(pusher_app_key, {
            cluster: 'mt1',
        });

        var channel = pusher.subscribe('lapak-channel');
        channel.bind('lapak', function(data) {
            showPeserta();
        });

        $('.js-data-example-ajax').select2({
            width: '100%',
            placeholder: "ID Member/No Telepon/Nama Member",
            allowClear: true,
            "language": {
                "noResults": function(){
                    return "Tidak Ada Hasil yang Ditemukan";
                },
                "searching": function() {
                    return "Mencari Data...";
                }
            },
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
                    if (data.data.length > 0) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.id_member,
                                    text: `${item.no_telpon !== '0' ? item.nama_member + ' - ' + NoTelpon(item.no_telpon) : item.nama_member}`
                                };
                            })
                        };
                    } else {
                        return {
                            results: []
                        };
                    }
                },
                cache: true
            }
        }).on('change', function(e) {
            e.preventDefault();
            var idMember = $(this).val();
            var idEvent = id_perlombaan;
            $.ajax({
                url: "{{ route('daftar.member') }}",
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
                    setTimeout(() => {
                        swal.close();
                        showPesertaSearch(data, idMember);
                    }, 2000);
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });

        function showPesertaSearch(res, id_member){
            var isData = res.data;
            if (isData && isData.get_lis_no_lapak) {
                $('.number-box').removeClass('red-color');
                $('.number-box').removeClass('vip-color');
                $('.number-box').addClass('color-default');
                isData.get_lis_no_lapak.map((item) => {
                    var no_lapak = item.no_lapak;
                    if (no_lapak != null) {
                        if (item.status_lapak === 1 || item.status_lapak === 3) {
                            $(`.box-id-${no_lapak}`)
                                .removeClass('color-default')
                                .addClass('red-color');
                        } else {
                            $(`.box-id-${no_lapak}`)
                            .removeClass('color-default')
                            .addClass('vip-color');
                        }
                        $(`.box-id-${no_lapak}`).css({
                            'cursor' : 'pointer'
                        })
                        $('.CellComment-' + no_lapak).empty().append(
                            `<span class="CellComment">
                                <span class="d-block" style="position: relative; top: 0.5rem; font-size: 16px;">
                                    ${isData.get_member.nama_member}
                                </span>
                                <span class="d-block" style="position: relative;bottom: 0.5rem; font-size: 14px;">
                                    ${isData.get_member.no_telpon === '0' ? '-' : NoTelpon(isData.get_member.no_telpon)}
                                </span>
                            </span>`
                        );
                    }else{
                        alertWarning('Data tidak ditemukan');
                        showPeserta();
                    }
                });
            }else{
                if (isData == null && id_member != null) {
                    alertWarning('Data tidak ditemukan');
                }
                showPeserta();
            }
        }

        function showPeserta(){
            var max = 138;
            var terisi = [];
            var booking = [];
            var tersedia = 0;
            var html = '';
            $('.number-box').removeClass('color-default');
            var isUrl = "{{ route('denah.lapak', '') }}" + "/" + id_perlombaan;
            $.ajax({
                url: isUrl,
                method: "GET",
                dataType: "JSON",
                success: function(data) {
                    if (data.status == 200) {
                        terisi = [];
                        booking = [];
                        list_pendaftaran = data.data.get_pendaftarans;

                        // Check if event should disable empty slots based on status and time
                        var shouldDisableEmptySlots = checkEventStatusForDisabling(data.data);

                        // Reset styling slot (TIDAK menghapus comment untuk preserve info)
                        for (let i = 1; i <= max; i++) {
                            $(`.box-id-${i}`).removeClass('red-color vip-color disabled-slot color-default');
                            $(`.box-id-${i}`).css({
                                'cursor': 'pointer',
                                'opacity': '1',
                                'background-color': '',
                                'color': ''
                            });
                            $(`.box-id-${i}`).removeAttr('title');
                            // JANGAN hapus comment di sini: $('.CellComment-' + i).empty();
                        }

                        list_pendaftaran.map((items, index) => {
                            items.get_lis_no_lapak.map((item) => {
                                var no_lapak = item.no_lapak;
                                if (no_lapak != null) {
                                    if (item.status_lapak === 1 || item.status_lapak === 3) {
                                        terisi.push(item.no_lapak);
                                        $(`.box-id-${no_lapak}`).addClass('red-color');
                                    } else {
                                        booking.push(item.no_lapak);
                                        $(`.box-id-${no_lapak}`).addClass('vip-color');
                                    }

                                    // Pastikan slot terisi selalu clickable dan visible
                                    $(`.box-id-${no_lapak}`).css({
                                        'cursor': 'pointer',
                                        'opacity': '1'
                                    });
                                    $(`.box-id-${no_lapak}`).removeAttr('title');
                                }

                                // Update comment info hanya untuk slot yang memiliki data
                                $('.CellComment-' + no_lapak).empty().append(
                                    `<span class="CellComment">
                                        <span class="d-block" style="position: relative; top: 0.5rem; font-size: 16px;">
                                            ${items.get_member.nama_member}
                                        </span>
                                        <span class="d-block" style="position: relative;bottom: 0.5rem; font-size: 14px;">
                                            ${items.get_member.no_telpon === '0' ? '-' : NoTelpon(items.get_member.no_telpon)}
                                        </span>
                                    </span>`
                                );
                            });
                        });

                        // Proses notRandomLapak setelah slot terisi
                        const LapakNotShow = showNotRandomLapak(list_pendaftaran);

                        // Clear comment info untuk slot yang tidak terisi untuk menghindari data lama
                        var occupiedSlots = [...terisi, ...booking];
                        for (let i = 1; i <= max; i++) {
                            if (!occupiedSlots.includes(i)) {
                                $('.CellComment-' + i).empty();
                            }
                        }

                        // Apply disable styling to empty slots if needed (setelah semua slot terisi diproses)
                        if (shouldDisableEmptySlots) {
                            var occupiedSlots = [...terisi, ...booking];
                            for (let i = 1; i <= max; i++) {
                                // Hanya disable slot yang KOSONG dan ADA di notRandomLapak (disable di setting) dan TIDAK terisi
                                if (!occupiedSlots.includes(i) && notRandomLapak.includes(i)) {
                                    $(`.box-id-${i}`).addClass('disabled-slot');
                                    $(`.box-id-${i}`).css({
                                        'cursor': 'no-drop',
                                        'opacity': '0.5',
                                        'background-color': '#cccccc',
                                        'color': '#666666'
                                    });
                                    $(`.box-id-${i}`).attr('title', 'Slot tidak tersedia - Event sudah berjalan/selesai');
                                }
                            }
                        }

                        tersedia = (max - terisi.length) - booking.length;
                        if (LapakNotShow) {
                            tersedia = (tersedia - notRandomLapak.length);
                        }

                        // Adjust available count if slots are disabled
                        var disabledSlots = 0;
                        if (shouldDisableEmptySlots) {
                            var occupiedSlots = [...terisi, ...booking];
                            for (let i = 1; i <= max; i++) {
                                if (!occupiedSlots.includes(i) && notRandomLapak.includes(i)) {
                                    disabledSlots++;
                                }
                            }
                            tersedia = tersedia - disabledSlots;
                        }

                        html += `
                            <span class="d-block" style="position: relative; top: 10px; right: 15px;">
                                Keterangan :&ensp;&ensp;&ensp;
                                <span class="badge badge-primary badge-pill"
                                    style="background-color: red; padding: 0px; border: 1px solid #090909;">&ensp;
                                    &ensp;</span> Terisi ${terisi.length} <span class="mx-2"></span>
                                <span class="badge badge-primary badge-pill"
                                    style="background-color: #4e9708; padding: 0px; border: 1px solid #090909;">&ensp;
                                    &ensp;</span> VIP ${booking.length} <span class="mx-2"></span>
                                <span class="badge badge-primary badge-pill"
                                    style="background-color: #ffffff; padding: 0px; border: 1px solid #090909;">&ensp;
                                    &ensp;</span> Tersedia ${tersedia} <span class="mx-2"></span>
                        `;

                        if (disabledSlots > 0) {
                            html += `
                                <span class="badge badge-primary badge-pill"
                                    style="background-color: #cccccc; padding: 0px; border: 1px solid #090909;">&ensp;
                                    &ensp;</span> Tidak Dapat Diisi ${disabledSlots} <span class="mx-2"></span>
                            `;
                        }

                        if (LapakNotShow) {
                            html += `
                                <span class="badge badge-primary badge-pill"
                                    style="background-color: #929699; padding: 0px; border: 1px solid #090909;">&ensp;
                                    &ensp;</span> Tidak Tersedia ${notRandomLapak.length} <span class="mx-2"></span>
                            `;
                        }

                        html += '</span>';


                        $('.show-keterangan').empty().append(html);

                    } else {
                        alertWarning('data tidak ditemukan');
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        // Function to check if empty slots should be disabled based on event status
        function checkEventStatusForDisabling(eventData) {
            // =================== KONFIGURASI EVENT DISABLE ===================
            // Event mana saja yang akan diberlakukan aturan disable slot kosong
            // Cara menggunakan:
            // 1. Untuk disable hanya event saat ini: gunakan parseInt(id_perlombaan)
            // 2. Untuk disable event tertentu: tambahkan ID event di array
            // 3. Untuk disable semua event: ubah kondisi menjadi return true

            var specificEventIds = [
                parseInt(id_perlombaan) // Event saat ini - hapus baris ini jika tidak ingin auto-apply
                // 15, // Contoh: Event ID 15
                // 20, // Contoh: Event ID 20
            ];

            var isSpecificEvent = specificEventIds.includes(eventData.id_perlombaan);

            // Jika bukan event yang ditentukan, tidak apply disable rule
            if (!isSpecificEvent) {
                return false;
            }

            // =================== KONDISI DISABLE ===================

            // 1. Event sudah selesai/berhenti/expired
            if ([2, 3, 4].includes(eventData.status_live)) {
                return true;
            }

            // 2. Event berjalan lebih dari waktu tertentu
            if (eventData.status_live === 1 && eventData.start_at) {
                var startTime = new Date(eventData.start_at);
                var currentTime = new Date();
                var runningHours = (currentTime - startTime) / (1000 * 60 * 60);

                // KONFIGURASI: Ubah angka 2 sesuai kebutuhan (dalam jam)
                if (runningHours > 2) {
                    return true;
                }
            }

            return false;
        }        function showNotRandomLapak(list_data){
            list_pendaftaran.map((items, index) => {
                items.get_lis_no_lapak.map((item) => {
                    let no_lapak = item.no_lapak;
                    const filteredNumbers = notRandomLapak.filter(num => num === no_lapak);
                    if (filteredNumbers.length > 0) {
                        listNoLapak.push(filteredNumbers[0]);
                    }
                });
            });

            if (listNoLapak.length <= 0) {
                notRandomLapak.forEach(element => {
                    $(`.box-id-${element}`).addClass('gray-color');
                    $(`.box-id-${element}`).css({
                        'cursor' : 'no-drop'
                    })
                });
                return true;
            }
            return false;
        }

        // Load lapak configurations on page load
        @if($isAdmin)
        loadLapakConfigurations();
        @endif
    });

    // Sidebar Management Functions
    @if($isAdmin)
    let lapakConfigs = [];

    function toggleSidebar() {
        const sidebar = document.getElementById('configSidebar');
        sidebar.classList.toggle('open');
    }

    function loadLapakConfigurations() {
        $.ajax({
            url: "{{ route('lapak.configuration.get') }}",
            method: "GET",
            success: function(response) {
                if (response.status === 200) {
                    lapakConfigs = response.data;
                    renderLapakConfigurations();
                    updateDenahView();
                }
            },
            error: function(xhr) {
                console.error('Error loading configurations:', xhr);
            }
        });
    }

    function renderLapakConfigurations() {
        const zoneMapping = {
            'A': { start: 1, end: 23 },
            'B': { start: 24, end: 62 },
            'C': { start: 63, end: 90 },
            'D': { start: 91, end: 107 },
            'E': { start: 108, end: 130 },
            'F': { start: 131, end: 138 }
        };

        Object.keys(zoneMapping).forEach(zone => {
            const zoneElement = document.getElementById(`zone-${zone}`);
            zoneElement.innerHTML = '';

            const { start, end } = zoneMapping[zone];
            for (let i = start; i <= end; i++) {
                const config = lapakConfigs.find(c => c.no_lapak === i) || { no_lapak: i, is_active: true };
                const lapakItem = createLapakItem(config);
                zoneElement.appendChild(lapakItem);
            }
        });
    }

    function createLapakItem(config) {
        const div = document.createElement('div');
        div.className = `lapak-item ${!config.is_active ? 'inactive' : ''}`;
        div.innerHTML = `
            <span>Lapak ${config.no_lapak}</span>
            <div class="d-flex align-items-center">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox"
                           ${config.is_active ? 'checked' : ''}
                           onchange="toggleLapak(${config.no_lapak}, this.checked)">
                </div>
                <small class="text-muted ms-2">${config.is_active ? 'Aktif' : 'Non-aktif'}</small>
            </div>
        `;
        return div;
    }

    function toggleLapak(noLapak, isActive) {
        const token = $("meta[name='csrf-token']").attr("content");

        // Ensure proper data types
        const booleanActive = Boolean(isActive);

        $.ajax({
            url: "{{ route('lapak.configuration.toggle') }}",
            method: "POST",
            dataType: "JSON",
            contentType: "application/x-www-form-urlencoded; charset=UTF-8",
            data: {
                no_lapak: parseInt(noLapak),
                is_active: booleanActive ? 1 : 0, // Send as integer for Laravel validation
                _token: token
            },
            success: function(response) {
                if (response.status === 200) {
                    // Update local config
                    const configIndex = lapakConfigs.findIndex(c => c.no_lapak === noLapak);
                    if (configIndex !== -1) {
                        lapakConfigs[configIndex].is_active = booleanActive;
                    } else {
                        lapakConfigs.push({ no_lapak: noLapak, is_active: booleanActive });
                    }

                    updateDenahView();
                    renderLapakConfigurations();

                    // Update global notRandomLapak array
                    updateNotRandomLapak();
                } else {
                    // Revert checkbox state
                    const checkbox = document.querySelector(`input[onchange*="${noLapak}"]`);
                    if (checkbox) checkbox.checked = !booleanActive;

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: response.message || 'Gagal mengubah konfigurasi lapak',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr) {
                console.error('Error toggling lapak:', xhr);
                // Revert checkbox state
                const checkbox = document.querySelector(`input[onchange*="${noLapak}"]`);
                if (checkbox) checkbox.checked = !booleanActive;

                let errorMessage = 'Gagal mengubah konfigurasi lapak';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.status === 500) {
                    errorMessage = 'Terjadi kesalahan server. Silakan coba lagi.';
                } else if (xhr.status === 403) {
                    errorMessage = 'Anda tidak memiliki akses untuk mengubah konfigurasi lapak.';
                } else if (xhr.status === 422) {
                    errorMessage = 'Data yang dikirim tidak valid.';
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMessage,
                    confirmButtonText: 'OK'
                });
            }
        });
    }    function toggleZone(zone, isActive) {
        const zoneMapping = {
            'A': { start: 1, end: 23 },
            'B': { start: 24, end: 62 },
            'C': { start: 63, end: 90 },
            'D': { start: 91, end: 107 },
            'E': { start: 108, end: 130 },
            'F': { start: 131, end: 138 }
        };

        const { start, end } = zoneMapping[zone];
        const lapaks = [];

        for (let i = start; i <= end; i++) {
            lapaks.push({
                no_lapak: i,
                is_active: isActive,
                keterangan: null
            });
        }

        bulkToggleLapaks(lapaks);
    }

    function enableAllLapaks() {
        const lapaks = [];
        for (let i = 1; i <= 138; i++) {
            lapaks.push({
                no_lapak: i,
                is_active: true,
                keterangan: null
            });
        }
        bulkToggleLapaks(lapaks);
    }

    function disableAllLapaks() {
        const lapaks = [];
        for (let i = 1; i <= 138; i++) {
            lapaks.push({
                no_lapak: i,
                is_active: false,
                keterangan: null
            });
        }
        bulkToggleLapaks(lapaks);
    }

    function resetToDefault() {
        const token = $("meta[name='csrf-token']").attr("content");

        Swal.fire({
            title: 'Reset ke Default?',
            text: 'Semua lapak akan diaktifkan kembali',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Reset',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('lapak.configuration.reset') }}",
                    method: "POST",
                    data: { _token: token },
                    success: function(response) {
                        if (response.status === 200) {
                            loadLapakConfigurations();
                            Swal.fire('Berhasil!', 'Konfigurasi berhasil direset', 'success');
                        }
                    },
                    error: function(xhr) {
                        console.error('Error resetting:', xhr);
                        Swal.fire('Error!', 'Gagal mereset konfigurasi', 'error');
                    }
                });
            }
        });
    }

    function bulkToggleLapaks(lapaks) {
        const token = $("meta[name='csrf-token']").attr("content");

        $.ajax({
            url: "{{ route('lapak.configuration.bulk') }}",
            method: "POST",
            data: {
                lapaks: lapaks,
                _token: token
            },
            success: function(response) {
                if (response.status === 200) {
                    loadLapakConfigurations();
                }
            },
            error: function(xhr) {
                console.error('Error bulk toggling:', xhr);
            }
        });
    }

    function updateDenahView() {
        // Reset all lapak styles
        $('.number-box').removeClass('gray-color');
        $('.number-box').css('cursor', 'pointer');

        // Apply inactive style to disabled lapaks
        lapakConfigs.forEach(config => {
            if (!config.is_active) {
                $(`.box-id-${config.no_lapak}`).addClass('gray-color');
                $(`.box-id-${config.no_lapak}`).css('cursor', 'no-drop');
            }
        });
    }

    function updateNotRandomLapak() {
        // Update the global notRandomLapak array
        notRandomLapak = lapakConfigs.filter(c => !c.is_active).map(c => c.no_lapak);
    }

    // Helper function to show toast notifications
    function showToast(type, title, message, duration = 3000) {
        const toastContainer = document.getElementById('toastContainer');
        const toastId = 'toast_' + Date.now();

        const iconMap = {
            'success': 'bi-check-circle-fill text-success',
            'error': 'bi-x-circle-fill text-danger',
            'warning': 'bi-exclamation-triangle-fill text-warning',
            'info': 'bi-info-circle-fill text-info'
        };

        const toast = document.createElement('div');
        toast.id = toastId;
        toast.className = 'toast custom-toast show';
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="toast-header">
                <i class="bi ${iconMap[type] || iconMap.info} me-2"></i>
                <strong class="me-auto">${title}</strong>
                <button type="button" class="btn-close" onclick="removeToast('${toastId}')"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        `;

        toastContainer.appendChild(toast);

        // Auto remove after duration
        setTimeout(() => {
            removeToast(toastId);
        }, duration);
    }

    function removeToast(toastId) {
        const toast = document.getElementById(toastId);
        if (toast) {
            toast.classList.add('fade');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }
    }

    // Handle click on lapak number for direct toggle
    function handleLapakClick(noLapak) {
        // Find current status
        const config = lapakConfigs.find(c => c.no_lapak === noLapak);
        const currentStatus = config ? config.is_active : true;

        // Show confirmation dialog
        Swal.fire({
            title: `Lapak ${noLapak}`,
            text: `Lapak saat ini ${currentStatus ? 'AKTIF' : 'NON-AKTIF'}. Apakah Anda ingin ${currentStatus ? 'menonaktifkan' : 'mengaktifkan'}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: currentStatus ? '#d33' : '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: currentStatus ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Toggle the status
                toggleLapakDirect(noLapak, !currentStatus);
            }
        });
    }

    // Direct toggle function with better error handling
    function toggleLapakDirect(noLapak, isActive) {
        const token = $("meta[name='csrf-token']").attr("content");

        // Ensure proper data types
        const booleanActive = Boolean(isActive);
        const intLapak = parseInt(noLapak);

        // Show loading toast
        const loadingToastId = 'loading_' + Date.now();
        showToast('info', 'Memproses...', `Mengubah konfigurasi lapak ${intLapak}`, 10000);

        $.ajax({
            url: "{{ route('lapak.configuration.toggle') }}",
            method: "POST",
            dataType: "JSON",
            contentType: "application/x-www-form-urlencoded; charset=UTF-8",
            data: {
                no_lapak: intLapak,
                is_active: booleanActive ? 1 : 0, // Send as integer for Laravel validation
                _token: token
            },
            success: function(response) {
                // Remove loading toast
                removeToast(loadingToastId);

                console.log('Response:', response);

                if (response.status === 200) {
                    // Update local config
                    const configIndex = lapakConfigs.findIndex(c => c.no_lapak === intLapak);
                    if (configIndex !== -1) {
                        lapakConfigs[configIndex].is_active = booleanActive;
                    } else {
                        lapakConfigs.push({ no_lapak: intLapak, is_active: booleanActive });
                    }

                    updateDenahView();
                    renderLapakConfigurations();
                    updateNotRandomLapak();

                    // Success toast
                    showToast('success', 'Berhasil!', `Lapak ${intLapak} berhasil di${booleanActive ? 'aktifkan' : 'nonaktifkan'}`);
                } else {
                    // Handle error cases
                    let errorMessage = response.message || 'Gagal mengubah konfigurasi lapak';
                    showToast('error', 'Gagal!', errorMessage);
                }
            },
            error: function(xhr) {
                // Remove loading toast
                removeToast(loadingToastId);

                console.error('AJAX Error:', xhr);
                console.error('Response Text:', xhr.responseText);

                let errorMessage = 'Gagal mengubah konfigurasi lapak';

                if (xhr.responseJSON) {
                    errorMessage = xhr.responseJSON.message || errorMessage;
                }

                if (xhr.status === 500) {
                    errorMessage = 'Terjadi kesalahan server. Silakan coba lagi.';
                } else if (xhr.status === 403) {
                    errorMessage = 'Anda tidak memiliki akses untuk mengubah konfigurasi lapak.';
                } else if (xhr.status === 422) {
                    errorMessage = 'Data yang dikirim tidak valid.';
                }

                showToast('error', 'Error!', errorMessage);
            }
        });
    }    function updateDenahView() {
        // Reset all lapak styles first
        $('.number-box').removeClass('gray-color');

        @if($isAdmin)
        $('.number-box').css('cursor', 'pointer');
        @endif

        // Apply inactive style to disabled lapaks
        lapakConfigs.forEach(config => {
            if (!config.is_active) {
                $(`.box-id-${config.no_lapak}`).addClass('gray-color');
                @if($isAdmin)
                $(`.box-id-${config.no_lapak}`).css('cursor', 'pointer'); // Still clickable for toggle
                @else
                $(`.box-id-${config.no_lapak}`).css('cursor', 'no-drop');
                @endif

                // Add visual indicator for disabled state
                $(`.box-id-${config.no_lapak}`).attr('title', 'Lapak Nonaktif - Klik untuk mengaktifkan');
            } else {
                $(`.box-id-${config.no_lapak}`).attr('title', 'Lapak Aktif - Klik untuk menonaktifkan');
            }
        });
    }

    function updateNotRandomLapak() {
        // Update the global notRandomLapak array
        notRandomLapak = lapakConfigs.filter(c => !c.is_active).map(c => c.no_lapak);
    }
    @endif

</script>
</html>
