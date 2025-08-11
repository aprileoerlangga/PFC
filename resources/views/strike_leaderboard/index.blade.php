@extends('layout.main')
@section('title', 'Strike Leaderboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Strike Leaderboard</h3>
                    <p class="text-subtitle text-muted">Halaman strike leaderboard</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Strike Leaderboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex bd-highlight">
                    <h4 class="card-title me-auto p-2 bd-highlight">Strike Leaderboard</h4>
                </div>
            </div>
            <div class="card-body">
                @if ($leaderboard)
                    <div class="d-flex justify-content-start">
                        <div class="p-2 bd-highlight" style="width: 35%;">
                            <img src="{{ $event->file_images ? asset('public/assets/file_image_event/' . $event->file_images) : asset('public/assets/images/logo/logo_01.png') }}"
                                class="img-thumbnail shadow-sm bg-body rounded" alt="Hero Image">
                        </div>
                        <div class="p-2 bd-highlight">
                            <span class="badge bg-success mb-2">Event Berlangsung</span>
                            <span class="d-block">
                                <h3>{{ $event->nama_perlombaan }}</h3>
                            </span>
                            <p>{!! $event->deskripsi !!}</p>
                        </div>
                    </div>

                    <div class="mb-4 mt-2 ">
                        <div class="card-body rounded shadow-sm w-50 mx-auto">
                            <h1 class="text-center align-middle mb-0" id="hours">00:00:00</h1>
                        </div>
                    </div>
                    <div class="leaderboard"></div>
                    <div class="loading text-center mx-auto mb-4 mt-4 d-block"
                        style="margin-top: 10rem !important; margin-bottom: 10rem !important;">
                        <img src="{{ asset('public/assets/vendors/svg-loaders/ball-triangle.svg') }}" class="me-0 mb-2"
                            style="width: 3rem" alt="audio">
                        <p>Mengambil Data...</p>
                    </div>
                @else
                    <p class="text-center">Tidak ada event yang berjalan</p>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        var pusher_app_key = @json($pusher_app_key);
        const startCountDownDate = new Date(@json($event ? $event->start_at : null)).getTime();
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
                cluster: 'mt1'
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
                    url: "{{ route('strike.leaderboard') }}",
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
                                                <p><span class="mt-2 mx-auto fa-fw select-all fas"></span> ${ value.ismember.nama_member } ${value.lapak.alias ? (' | ' + value.lapak.alias) : ''}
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
    </script>
@endsection
