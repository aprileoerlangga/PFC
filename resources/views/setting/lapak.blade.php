@extends('layout.main')

@section('content')
    <style>
        /* Force hide sidebar on this page */
        .setting-lapak-page #sidebar {
            display: none !important;
        }

        /* Force main content to full width */
        .setting-lapak-page #main {
            margin-left: 0 !important;
            width: 100% !important;
        }

        /* === TAMBAHKAN BLOK CSS INI UNTUK FUNGSI TOOLTIP === */

        .tooltip-container {
            position: relative;
            /* Penting untuk posisi tooltip */
            display: inline-block;
        }

        .tooltip-text {
            cursor: pointer;
            /* Anda bisa hapus 'color' dan 'text-decoration' jika tidak ingin nomornya biru dan bergaris bawah */
            /* color: #007bff; */
            /* text-decoration: underline; */
        }

        .tooltip {
            visibility: hidden;
            width: 150px;
            /* Lebar bisa disesuaikan */
            background-color: #333;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px;
            position: absolute;
            z-index: 10;
            bottom: 110%;
            /* Posisi tooltip di atas angka */
            left: 50%;
            margin-left: -75px;
            /* Setengah dari width agar posisinya di tengah */
            opacity: 0;
            transition: opacity 0.3s;
        }

        /* Selector ini akan memunculkan .tooltip saat .tooltip-text di-hover */
        .tooltip-text:hover .tooltip {
            visibility: visible;
            opacity: 1;
        }

        /* === AKHIR BLOK CSS TOOLTIP === */
        /* Scope styles to this page only to avoid affecting sidebar */
        .setting-lapak-page {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
            position: relative;
            height: auto;
            min-height: 100% !important;
        }

        /* Full screen layout adjustments */
        .setting-lapak-page #main {
            margin-left: 0 !important;
            width: 100% !important;
        }

        .denah-container {
            width: fit-content;
            margin: 0 auto;
        }

        .setting-lapak-page .title {
            position: relative;
            text-align: center;
            margin-bottom: 50px;
            font-size: 30px;
            font-weight: bold;
        }

        .setting-lapak-page .kolam-container {
            position: relative;
            width: 2300px;
            margin: 50px;
            top: 1rem;
            zoom: 50%;
            margin: 0 auto;
        }

        .setting-lapak-page .number-box {
            width: 40px;
            height: 40px;
            border: 1px solid black;
            text-align: center;
            line-height: 40px;
            font-size: 12px;
            font-weight: bold;
            background-color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .setting-lapak-page .kolam-label {
            position: absolute;
            top: 50%;
            left: 30%;
            transform: translate(-50%, -50%);
            font-size: 40px;
            font-weight: bold;
            text-align: center;
        }

        .setting-lapak-page .number-container {
            position: absolute;
        }

        /* Nomor di sisi atas */
        .setting-lapak-page .top-row {
            top: -50px;
            left: 0;
            display: flex;
            gap: 2px;
        }

        /* Nomor di sisi kanan */
        .setting-lapak-page .right-column {
            right: 32%;
            top: 465px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        /* Nomor di sisi bawah */
        .setting-lapak-page .bottom-row {
            top: 420px;
            left: 67%;
            display: flex;
            gap: 2px;
        }

        /* Nomor di sisi kiri */
        .setting-lapak-page .left-column {
            left: -50px;
            bottom: 1%;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        /* === PERUBAHAN CSS DIMULAI DI SINI === */

        /* Styling untuk lapak setting (AKTIF) */
        .setting-lapak-page .col-md-3 h4,
        .setting-lapak-page .bg-danger.text-white h4,
        .setting-lapak-page .card-body.text-center h4 {
            color: white;
        }

        .setting-lapak-page .lapak-setting-box.active {
            background-color: white;
            /* Diubah dari hijau ke putih */
            color: black;
            /* Diubah dari putih ke hitam */
            border-color: black;
        }

        /* Styling untuk lapak setting (NONAKTIF/DISABLED) */
        .setting-lapak-page .lapak-setting-box.disabled {
            background-color: #929699;
            /* Diubah dari merah ke abu-abu */
            color: white;
            /* Warna angka putih untuk kontras yang baik */
            border-color: #7a7d7f;
            opacity: 0.8;
        }

        .setting-lapak-page .lapak-setting-box:hover {
            transform: scale(1.1);
            transition: transform 0.2s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .setting-lapak-page .lapak-setting-box.disabled:hover {
            background-color: #7a7d7f !important;
            /* Warna hover abu-abu tua */
            opacity: 1;
        }

        .setting-lapak-page .lapak-setting-box.active:hover {
            background-color: #e9ecef !important;
            /* Warna hover putih keabuan */
        }

        /* === PERUBAHAN CSS SELESAI === */


        /* Responsif untuk zoom - adjusted for full screen */
        @media (max-width: 1400px) {
            .setting-lapak-page .kolam-container {
                zoom: 50%;
            }
        }

        @media (max-width: 1200px) {
            .setting-lapak-page .kolam-container {
                zoom: 45%;
            }
        }

        @media (max-width: 992px) {
            .setting-lapak-page .kolam-container {
                zoom: 40%;
            }
        }

        @media (max-width: 768px) {
            .setting-lapak-page .kolam-container {
                zoom: 35%;
            }
        }
    </style>
    <div class="page-heading setting-lapak-page">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                                <i class="bi bi-arrow-left"></i>
                            </a>
                            <h4 class="card-title mb-0">Konfigurasi Default Lapak</h4>
                        </div>
                        <div class="btn-group">
                            <button type="button" class="btn btn-success btn-sm" onclick="enableAll()">
                                <i class="bi bi-check-all"></i> Enable All
                            </button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="disableAll()">
                                <i class="bi bi-x-circle"></i> Disable All
                            </button>
                            <button type="button" class="btn btn-primary btn-sm" onclick="saveConfiguration()">
                                <i class="bi bi-save"></i> Simpan Konfigurasi
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Info:</strong> Konfigurasi ini akan menjadi default untuk semua event baru.
                        Lapak yang di-disable di sini tidak akan tersedia di semua event.
                    </div>

                    <div class="denah-container">
                        <div class="title">
                            DENAH KOLAM PANCING<br>PETROKIMIA GRESIK
                        </div>

                        {{-- Keterangan Warna Baru --}}
                        <div class="mb-3">
                            <div class="d-flex justify-content-center align-items-center gap-3">
                                <span class="d-flex align-items-center">
                                    <span class="ms-2">Keterangan :</span>
                                </span>
                                <span class="d-flex align-items-center">
                                    <span
                                        style="width: 20px; height: 20px; background-color: white; border: 1px solid black; display: inline-block;"></span>
                                    <span class="ms-2">Enable <span
                                            id="active-count">{{ $configurations->where('is_active', true)->count() ?: 138 }}</span></span>
                                </span>
                                <span class="d-flex align-items-center">
                                    <span
                                        style="width: 20px; height: 20px; background-color: #929699; border: 1px solid #7a7d7f; display: inline-block;"></span>
                                    <span class="ms-2">Disable <span
                                            id="disabled-count">{{ $configurations->where('is_active', false)->count() ?: 0 }}</span></span>
                                </span>
                            </div>
                        </div>


                        <div class="kolam-container" style="transform: scale(0.8); transform-origin: top center;">
                            {{-- svg bentuk kolam --}}
                            <svg width="2300" height="1650" xmlns="http://www.w3.org/2000/svg"
                                style="display: block; margin: 0 auto;">
                                <polygon points="0,0 2300,0 2300,400 1500,400 1500,1650 0,1650" fill="#f0f0f0"
                                    stroke="black" stroke-width="4" />
                            </svg>

                            <div class="kolam-label">KOLAM UTAMA</div>

                            <div class="number-container top-row">
                                @for ($i = 23; $i >= 1; $i--)
                                    @php
                                        $config = $configurations->firstWhere('no_lapak', $i);
                                        $isActive = $config ? $config->is_active : true;
                                    @endphp
                                    <div class="text-center number-box lapak-setting-box tooltip-container tooltip-text {{ $isActive ? 'active' : 'disabled' }}"
                                        data-lapak="{{ $i }}" onclick="toggleLapak({{ $i }})">

                                        <span>{{ $i }}
                                            <div class="tooltip">
                                                <span
                                                    style="font-size: 50px; padding: 10px; display: inline-block;">{{ $i }}</span>
                                            </div>
                                        </span>

                                        <input type="checkbox" id="lapak_{{ $i }}"
                                            name="lapaks[{{ $i }}]" value="1"
                                            {{ $isActive ? 'checked' : '' }} style="display: none;">
                                    </div>
                                @endfor
                                <div style="margin-left: 10px"></div>
                                @for ($i = 138; $i >= 131; $i--)
                                    @php
                                        $config = $configurations->firstWhere('no_lapak', $i);
                                        $isActive = $config ? $config->is_active : true;
                                    @endphp
                                    <div class="text-center number-box lapak-setting-box tooltip-container tooltip-text {{ $isActive ? 'active' : 'disabled' }}"
                                        data-lapak="{{ $i }}" onclick="toggleLapak({{ $i }})">

                                        <span>{{ $i }}
                                            <div class="tooltip">
                                                <span
                                                    style="font-size: 50px; padding: 10px; display: inline-block;">{{ $i }}</span>
                                            </div>
                                        </span>

                                        <input type="checkbox" id="lapak_{{ $i }}"
                                            name="lapaks[{{ $i }}]" value="1"
                                            {{ $isActive ? 'checked' : '' }} style="display: none;">
                                    </div>
                                @endfor
                                <div style="margin-left: 10px"></div>
                                @for ($i = 130; $i >= 108; $i--)
                                    @php
                                        $config = $configurations->firstWhere('no_lapak', $i);
                                        $isActive = $config ? $config->is_active : true;
                                    @endphp
                                    <div class="text-center number-box lapak-setting-box tooltip-container tooltip-text {{ $isActive ? 'active' : 'disabled' }}"
                                        data-lapak="{{ $i }}" onclick="toggleLapak({{ $i }})">

                                        <span>{{ $i }}
                                            <div class="tooltip">
                                                <span
                                                    style="font-size: 50px; padding: 10px; display: inline-block;">{{ $i }}</span>
                                            </div>
                                        </span>

                                        <input type="checkbox" id="lapak_{{ $i }}"
                                            name="lapaks[{{ $i }}]" value="1"
                                            {{ $isActive ? 'checked' : '' }} style="display: none;">
                                    </div>
                                @endfor
                            </div>
                            <div class="number-container right-column">
                                @for ($i = 90; $i >= 63; $i--)
                                    @php
                                        $config = $configurations->firstWhere('no_lapak', $i);
                                        $isActive = $config ? $config->is_active : true;
                                    @endphp
                                    <div class="text-center number-box lapak-setting-box tooltip-container tooltip-text {{ $isActive ? 'active' : 'disabled' }}"
                                        data-lapak="{{ $i }}" onclick="toggleLapak({{ $i }})">

                                        <span>{{ $i }}
                                            <div class="tooltip">
                                                <span
                                                    style="font-size: 50px; padding: 10px; display: inline-block;">{{ $i }}</span>
                                            </div>
                                        </span>

                                        <input type="checkbox" id="lapak_{{ $i }}"
                                            name="lapaks[{{ $i }}]" value="1"
                                            {{ $isActive ? 'checked' : '' }} style="display: none;">
                                    </div>
                                @endfor
                            </div>
                            <div class="number-container bottom-row">
                                @for ($i = 91; $i <= 107; $i++)
                                    @php
                                        $config = $configurations->firstWhere('no_lapak', $i);
                                        $isActive = $config ? $config->is_active : true;
                                    @endphp
                                    <div class="text-center number-box lapak-setting-box tooltip-container tooltip-text {{ $isActive ? 'active' : 'disabled' }}"
                                        data-lapak="{{ $i }}" onclick="toggleLapak({{ $i }})">

                                        <span>{{ $i }}
                                            <div class="tooltip">
                                                <span
                                                    style="font-size: 50px; padding: 10px; display: inline-block;">{{ $i }}</span>
                                            </div>
                                        </span>

                                        <input type="checkbox" id="lapak_{{ $i }}"
                                            name="lapaks[{{ $i }}]" value="1"
                                            {{ $isActive ? 'checked' : '' }} style="display: none;">
                                    </div>
                                @endfor
                            </div>
                            <div class="number-container left-column">
                                @for ($i = 24; $i <= 62; $i++)
                                    @php
                                        $config = $configurations->firstWhere('no_lapak', $i);
                                        $isActive = $config ? $config->is_active : true;
                                    @endphp
                                    <div class="text-center number-box lapak-setting-box tooltip-container tooltip-text {{ $isActive ? 'active' : 'disabled' }}"
                                        data-lapak="{{ $i }}" onclick="toggleLapak({{ $i }})">

                                        <span>{{ $i }}
                                            <div class="tooltip">
                                                <span
                                                    style="font-size: 50px; padding: 10px; display: inline-block;">{{ $i }}</span>
                                            </div>
                                        </span>

                                        <input type="checkbox" id="lapak_{{ $i }}"
                                            name="lapaks[{{ $i }}]" value="1"
                                            {{ $isActive ? 'checked' : '' }} style="display: none;">
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Statistik Lapak</h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card bg-success text-white">
                                        <div class="card-body text-center">
                                            <h4 id="active-count-card">
                                                {{ $configurations->where('is_active', true)->count() ?: 138 }}</h4>
                                            <small>Lapak Aktif</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-danger text-white">
                                        <div class="card-body text-center">
                                            <h4 id="disabled-count-card">
                                                {{ $configurations->where('is_active', false)->count() ?: 0 }}</h4>
                                            <small>Lapak Disabled</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body text-center">
                                            <h4>138</h4>
                                            <small>Total Lapak</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-info text-white">
                                        <div class="card-body text-center">
                                            <h4 id="percentage">
                                                {{ $configurations->isNotEmpty() ? round(($configurations->where('is_active', true)->count() / 138) * 100, 1) : 100 }}%
                                            </h4>
                                            <small>Persentase Aktif</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>



    {{-- SCRIPT TETAP SAMA, TIDAK ADA PERUBAHAN FUNGSIONALITAS --}}
    <script>
        // Function to force hide sidebar
        function forcehideSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main');

            if (sidebar) {
                sidebar.style.display = 'none';
                sidebar.style.visibility = 'hidden';
                sidebar.classList.remove('active');
            }

            if (mainContent) {
                mainContent.style.marginLeft = '0';
                mainContent.style.width = '100%';
            }
        }

        // Hide sidebar and make content full screen when page loads
        document.addEventListener('DOMContentLoaded', function() {
            forcehideSidebar();
            updateStatistics();

            // Keep checking every 100ms to ensure sidebar stays hidden
            setInterval(forcehideSidebar, 100);
        });

        // Also force hide on window load (backup)
        window.addEventListener('load', function() {
            forcehideSidebar();
        });

        // Show sidebar when leaving the page
        window.addEventListener('beforeunload', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main');

            if (sidebar) {
                sidebar.style.display = '';
                sidebar.style.visibility = '';
                sidebar.classList.add('active');
            }

            if (mainContent) {
                mainContent.style.marginLeft = '';
                mainContent.style.width = '';
            }
        });

        function toggleLapak(lapakNumber) {
            const box = document.querySelector(`[data-lapak="${lapakNumber}"]`);
            const checkbox = document.getElementById(`lapak_${lapakNumber}`);

            if (box.classList.contains('active')) {
                box.classList.remove('active');
                box.classList.add('disabled');
                checkbox.checked = false;
            } else {
                box.classList.remove('disabled');
                box.classList.add('active');
                checkbox.checked = true;
            }

            updateStatistics();
        }

        function enableAll() {
            for (let i = 1; i <= 138; i++) {
                const box = document.querySelector(`[data-lapak="${i}"]`);
                const checkbox = document.getElementById(`lapak_${i}`);

                box.classList.remove('disabled');
                box.classList.add('active');
                checkbox.checked = true;
            }
            updateStatistics();
        }

        function disableAll() {
            for (let i = 1; i <= 138; i++) {
                const box = document.querySelector(`[data-lapak="${i}"]`);
                const checkbox = document.getElementById(`lapak_${i}`);

                box.classList.remove('active');
                box.classList.add('disabled');
                checkbox.checked = false;
            }
            updateStatistics();
        }

        function updateStatistics() {
            const activeCount = document.querySelectorAll('.lapak-setting-box.active').length;
            const disabledCount = 138 - activeCount;
            const percentage = Math.round((activeCount / 138) * 100 * 10) / 10;

            // Update badge counts di atas denah
            document.getElementById('active-count').textContent = activeCount;
            document.getElementById('disabled-count').textContent = disabledCount;

            // Update card counts di bawah
            document.getElementById('active-count-card').textContent = activeCount;
            document.getElementById('disabled-count-card').textContent = disabledCount;
            document.getElementById('percentage').textContent = percentage + '%';
        }

        function saveConfiguration() {
            const formData = new FormData();
            const lapaks = {};

            // Collect all lapak states
            for (let i = 1; i <= 138; i++) {
                const checkbox = document.getElementById(`lapak_${i}`);
                lapaks[i] = checkbox.checked ? 1 : 0;
            }

            // Show loading
            Swal.fire({
                title: 'Menyimpan...',
                text: 'Sedang menyimpan konfigurasi lapak',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            // Send AJAX request
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: "{{ route('lapak.setting.update') }}",
                method: 'POST',
                data: {
                    lapaks: lapaks
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Konfigurasi lapak berhasil disimpan',
                        confirmButtonText: 'OK'
                    });
                },
                error: function(xhr) {
                    let errorMessage = 'Gagal menyimpan konfigurasi';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: errorMessage,
                        confirmButtonText: 'OK'
                    });
                }
            });
        }

        // Initialize statistics on page load
        // Note: Statistics initialization is already called in the main DOMContentLoaded event above
    </script>
@endsection
