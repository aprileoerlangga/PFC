@extends('landingpage.template')
@section('content')
  <main class="main">
    <!-- About Section -->
    <section id="strike" class="about section mt-5">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 align-items-center justify-content-between">
          <div class="col-xl-12" data-aos="fade-up" data-aos-delay="200">
            <div>
                <h2 class="about-title ">Event Berlangsung</h2>
            </div>

            <div class="row feature-list-wrapper">
                @if (!$event)
                    <div class="alert alert-warning" role="alert">
                        Tidak ada event.
                    </div>
                @else
                <div class="col-md-6 text-center">
                    <img src="{{ $event->file_images ? asset('public/assets/file_image_event/' . $event->file_images) : asset('public/assets/images/logo/logo_01.png') }}" alt="Hero Image" class="img-fluid rounded" style="width: 300px; height: 200px;">
                </div>
                <div class="col-md-6">
                    <div class="badge bg-success">Berlangsung</div>
                    <h3>{{ $event->nama_perlombaan }}</h3>
                <p>{!! ($event->deskripsi) !!}</p>
                </div>
                @endif
            </div>

            @if ($event)
            <div class="col-md-8 offset-md-2 text-center" id="clock" style="border-radius: 10px;box-shadow: 5px 7px 11px 4px rgb(0 0 0 / 10%);">
                <span id="hours" style="color: #0d83fd;"></span>
            </div>

            <div class="text-center">
                <h2 class="about-title ">Klasemen</h2>
            </div>

            <div class="row feature-list-wrapper">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Nomor Lapak / Nama Peserta" name="no_lapak" value="">
                    <button class="btn btn-outline-secondary" id="btn-reset" type="button"><i class="bi bi-x"></i></button>
                    <button class="btn btn-outline-secondary" id="btn-cari" type="button">Cari</button>
                </div>
                <div class="col-md-12" id="table-leaderboard">
                    {{-- table leaderboard should be here --}}
                </div>
            </div>
            @endif
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
@section('script')
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    var pusher_app_key = @json($pusher_app_key);
    $(document).ready(function() {
        showLeaderboard()

        $('#btn-cari').click(function() {
            no_lapak = $('input[name="no_lapak"]').val()
            showLeaderboard(no_lapak)
        })

        $('#btn-reset').click(function() {
            $('input[name="no_lapak"]').val('')
            showLeaderboard()
        })

        function showLeaderboard(no_lapak = null) {
            $.get("{{ url('get-leaderboard') }}", {
                //params
                id_perlombaan: @json($event ? $event->id_perlombaan : null),
                is_detail: true,
                no_lapak: no_lapak,
            }, function(data, status) {
                $('#table-leaderboard').hide();
                $('#table-leaderboard').fadeIn(1000);
                $('#table-leaderboard').html(data)
            });
        }

        // Pusher.logToConsole = true;

        var pusher = new Pusher(pusher_app_key, {
            cluster: 'mt1'
        });

        var channel = pusher.subscribe('strike-channel');
        channel.bind('strike', function(data) {
            no_lapak = $('input[name="no_lapak"]').val()
            showLeaderboard(no_lapak)
        });

        const startCountDownDate = new Date(@json($event ? $event->start_at : null)).getTime();
        var checkEvent = @json($event ? 'true' : 'false');
        if (checkEvent == 'true') {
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

                document.getElementById("hours").innerHTML = hours + " : "
                + minutes + " : " + seconds;
            }, 1000);
        }
    });
</script>
@endsection
