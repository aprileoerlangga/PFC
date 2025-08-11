@extends('layout.main')
@section('title', 'Dashboard')
@section('content')
    <div class="page-heading">
        <h3>Dashboard</h3>
    </div>
    <div class="page-content">
        <section class="row">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon purple">
                                            <i class="bi bi-people-fill w-auto h-80"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">Member</h6>
                                        <h6 class="font-extrabold mb-0">{{ $data['countMember'] }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon blue">
                                            <i class="bi bi-person-lines-fill w-auto h-80"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">Petugas</h6>
                                        <h6 class="font-extrabold mb-0">{{ $data['countPetugas'] }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="stats-icon green">
                                            <i class="bi bi-calendar4-event w-auto h-80"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <h6 class="text-muted font-semibold">Event/Lomba</h6>
                                        <h6 class="font-extrabold mb-0">{{ $data['countEvent'] }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Latest Completed Events Section -->
                {{-- HAPUS blok "Latest Completed Events" LAMA ANDA --}}
                {{-- DAN GANTI DENGAN KODE BARU DI BAWAH INI --}}

                @if ($event)
                    {{-- JIKA ADA EVENT BERJALAN, TAMPILKAN BLOK INI --}}
                    <div class="card mt-4">
                        <div class="card-header">
                            <h4>Strike Leaderboard</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <img src="{{ $event->file_images ? asset('public/assets/file_image_event/' . $event->file_images) : asset('public/assets/images/logo/logo_01.png') }}"
                                    onerror="this.onerror=null; this.src='{{ asset('public/assets/images/logo/default.webp') }}';"
                                    class="rounded" alt="Event Image" style="width: 80px; height: 80px; object-fit: cover;">

                                <div class="ms-4">
                                    <span class="badge bg-success">Event Berlangsung</span>
                                    <h4 class="mt-2 mb-1">{{ $event->nama_perlombaan }}</h4>
                                    <p class="text-muted">{!! Str::limit($event->deskripsi, 80) !!}</p>
                                </div>
                            </div>

                            <div class="mb-2 mt-3 ">
                                <div class="card-body rounded shadow-sm w-50 mx-auto py-3">
                                    <h2 class="text-center align-middle mb-0" id="hours">00:00:00</h2>
                                </div>
                            </div>

                            <!-- Strike Leaderboard Section -->
                            <div class="leaderboard"></div>
                            <div class="loading text-center mx-auto mb-4 mt-4 d-none"
                                style="margin-top: 2rem !important; margin-bottom: 2rem !important;">
                                <img src="{{ asset('public/assets/vendors/svg-loaders/ball-triangle.svg') }}"
                                    class="me-0 mb-2" style="width: 3rem" alt="loading">
                                <p>Mengambil Data...</p>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- JIKA TIDAK ADA EVENT BERJALAN, TAMPILKAN BLOK INI --}}
                    <div class="card mt-4">
                        <div class="card-header">
                            <h4><i class="fa fa-trophy" aria-hidden="true"></i> Juara dari 3 Event Terakhir yang Selesai
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @if (isset($latestCompletedEvents) && count($latestCompletedEvents) > 0)
                                    @foreach ($latestCompletedEvents as $completedEvent)
                                        <div class="col-lg-4 col-md-6 mb-3">
                                            <div class="card h-100"
                                                style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); border: 1px solid #e9ecef;">
                                                <div class="card-body d-flex align-items-center">
                                                    <div class="me-3">
                                                        <img src="{{ $completedEvent->file_images ? asset('public/assets/file_image_event/' . $completedEvent->file_images) : asset('public/assets/images/logo/logo_01.png') }}"
                                                            onerror="this.onerror=null; this.src='{{ asset('public/assets/images/logo/default.webp') }}';"
                                                            class="rounded" alt="Event Image"
                                                            style="width: 80px; height: 80px; object-fit: cover;">
                                                    </div>
                                                    <div class="flex-grow-1" style="min-width: 0; overflow: hidden;">
                                                        <h6 class="card-title mb-1"
                                                            style="word-wrap: break-word; overflow-wrap: break-word; hyphens: auto;">
                                                            {{ Str::limit($completedEvent->nama_perlombaan, 25) }}
                                                        </h6>
                                                        <p class="card-text small text-muted mb-2">
                                                            Selesai:
                                                            {{ $completedEvent->end_at ? date('d M Y', strtotime($completedEvent->end_at)) : date('d M Y', strtotime($completedEvent->tanggal_mulai)) }}
                                                        </p>
                                                        <div class="d-flex align-items-center">
                                                            <i class="fa fa-trophy text-warning me-2 flex-shrink-0"></i>
                                                            <span class="fw-bold"
                                                                style="word-wrap: break-word; overflow-wrap: break-word; hyphens: auto; min-width: 0;">
                                                                @if ($completedEvent->winner)
                                                                    {{ Str::limit($completedEvent->winner->ismember->nama_member ?? 'Data Juara Tidak Lengkap', 20) }}
                                                                @else
                                                                    {{-- Jika tidak ada data pemenang untuk event ini --}}
                                                                    -
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-center text-muted mb-0">Belum ada event yang selesai.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
@section('script')
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        // Memeriksa apakah ada event yang berjalan sebelum menjalankan script
        @if ($event)
            var pusher_app_key = @json($pusher_app_key);
            const startCountDownDate = new Date(@json($event->start_at)).getTime();
            const x = setInterval(function() {
                const now = new Date().getTime();
                const distance = now - startCountDownDate;
                var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((distance % (1000 * 60)) / 1000);

                hours = (hours < 10 ? "0" : "") + hours;

                minutes = (minutes < 10 ? "0" : "") + minutes;
                seconds = (seconds < 10 ? "0" : "") + seconds;

                document.getElementById("hours").innerHTML = hours + " : " +
                    minutes + " : " + seconds;
            }, 1000);

            $(document).ready(function() {

                var pusher = new Pusher(pusher_app_key, {
                    cluster: 'mt1',
                });

                var channel = pusher.subscribe('strike-channel');

                channel.bind('strike', function(data) {
                    getLeaderboard();
                });

                getLeaderboard();

                function getLeaderboard() {
                    $('.loading').removeClass('d-none');
                    $('.loading').addClass('d-block');
                    $.ajax({
                        url: "{{ route('dashboard.leaderboard') }}",
                        method: "GET",
                        dataType: "JSON",
                        success: function(data) {
                            if (data.status == 200) {
                                var html = '';
                                data.data.map((value, key) => {
                                    html += `
                                    <ul class="list-group mb-2 shadow-sm">
                                        <li class="list-group-item border-0">
                                            <div class="d-flex bd-highlight">
                                                <p class="p-2 bd-highlight my-auto">
                                                    <span class="badge bg-primary" style="font-size:1rem; padding: 15px; border-radius: 2.25rem !important; width: 48px;">${ key + 1 }</span>
                                                </p>
                                                <div class="p-2 bd-highlight my-auto" style="position: relative; top: 13px;">
                                                    <p><span class="mt-2 mx-auto fa-fw select-all fas"></span> ${ value.ismember?.nama_member } ${value.lapak.alias ? (' | ' + value.lapak.alias) : ''}
                                                    </p>
                                                    <p style="position: relative; top: -16px;">
                                                        <span class="fa-fw select-all fas"></span> ${ value.lapak.no_lapak } |
                                                        <span class="fa-fw select-all fas"></span> ${moment(value.tanggal_waktu_input).format("H:mm")}
                                                        <span class="d-sm-block d-md-none d-lg-none">
                                                            | <span class="fa-fw select-all fas"></span> ${ value.berat } (Kg)
                                                        </span>
                                                    </p>
                                                </div>
                                                <div class="d-none d-md-block d-lg-block ms-auto p-2 bd-highlight my-auto mt-3" style="position: relative; top: 13px;">
                                                    ${ value.berat } (Kg)
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                `;
                                });
                                setTimeout(() => {
                                    $('.loading').removeClass('d-block');
                                    $('.loading').addClass('d-none');
                                    $('.leaderboard').empty().append(html);
                                }, 1000);

                            } else {
                                alertWarning(data.message);
                            }
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    });
                }
            });
        @endif
    </script>
@endsection
