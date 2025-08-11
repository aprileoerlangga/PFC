@extends('landingpage.template')
@section('content')
  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
              <h1 class="mb-4">
                Strike Terus, <br>
                <span class="accent-text">Jangan Lepas!</span>
              </h1>

              <p class="mb-4 mb-md-5">
                Semangat dan kegembiraan dalam memancing, <br>
                Tetap bersemangat, fokus, dan tidak menyerah <br>
                saat menghadapi tantangan dalam proses memancing
              </p>

              <div class="hero-buttons">
                <a href="#strike" class="btn btn-primary me-0 me-sm-2 mx-1">Mulai</a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-image" data-aos="zoom-out" data-aos-delay="300">
              <img src="{{asset('public/assets/images/men_fishing.png')}}" alt="Hero Image" class="img-fluid">
            </div>
          </div>
        </div>
      </div>

    <!-- About Section -->
    <section id="strike" class="about section">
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
                <div class="mb-2 mt-2">
                    <a href="{{ route('denah.lapak', $event->id_perlombaan) }}" target="blank" class="btn btn-primary rounded-1 btn-sm float-end btn-sm p-2">
                        <svg class="svg-inline--fa fa-th fa-w-16 fa-fw select-all" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="th" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M149.333 56v80c0 13.255-10.745 24-24 24H24c-13.255 0-24-10.745-24-24V56c0-13.255 10.745-24 24-24h101.333c13.255 0 24 10.745 24 24zm181.334 240v-80c0-13.255-10.745-24-24-24H205.333c-13.255 0-24 10.745-24 24v80c0 13.255 10.745 24 24 24h101.333c13.256 0 24.001-10.745 24.001-24zm32-240v80c0 13.255 10.745 24 24 24H488c13.255 0 24-10.745 24-24V56c0-13.255-10.745-24-24-24H386.667c-13.255 0-24 10.745-24 24zm-32 80V56c0-13.255-10.745-24-24-24H205.333c-13.255 0-24 10.745-24 24v80c0 13.255 10.745 24 24 24h101.333c13.256 0 24.001-10.745 24.001-24zm-205.334 56H24c-13.255 0-24 10.745-24 24v80c0 13.255 10.745 24 24 24h101.333c13.255 0 24-10.745 24-24v-80c0-13.255-10.745-24-24-24zM0 376v80c0 13.255 10.745 24 24 24h101.333c13.255 0 24-10.745 24-24v-80c0-13.255-10.745-24-24-24H24c-13.255 0-24 10.745-24 24zm386.667-56H488c13.255 0 24-10.745 24-24v-80c0-13.255-10.745-24-24-24H386.667c-13.255 0-24 10.745-24 24v80c0 13.255 10.745 24 24 24zm0 160H488c13.255 0 24-10.745 24-24v-80c0-13.255-10.745-24-24-24H386.667c-13.255 0-24 10.745-24 24v80c0 13.255 10.745 24 24 24zM181.333 376v80c0 13.255 10.745 24 24 24h101.333c13.255 0 24-10.745 24-24v-80c0-13.255-10.745-24-24-24H205.333c-13.255 0-24 10.745-24 24z"></path></svg>
                        Info Lapak
                    </a>
                </div>
                <div class="col-md-6 text-center">
                    <img src="{{ $event->file_images ? asset('public/assets/file_image_event/' . $event->file_images) : asset('public/assets/images/logo/logo_01.png') }}"
     onerror="this.onerror=null; this.src='{{ asset('public/assets/images/logo/logo_01.png') }}';"
     alt="Event Image" class="img-fluid rounded" style="width: 300px; height: 200px; object-fit: cover;">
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
                <div class="col-md-12" id="table-leaderboard">
                    {{-- table leaderboard should be here --}}
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('detail.klasemen', $event->id_perlombaan) }}" class="btn btn-primary" style="width: 300px;">Lihat Selengkapnya</a>
            </div>
            @endif
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section id="event" class="features section">
      <div class="container">
        <div class="tab-content" data-aos="fade-up" data-aos-delay="200">
            <div class="tab-pane fade active show">
                <div class="row">
                  <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0 d-flex flex-column justify-content-center">
                      <h3>Event yang Akan Datang</h3>
                  </div>
                </div>
            </div><!-- End tab content item -->
            <div class="row feature-list-wrapper">
                @if (count($upcomingEvent) == 0)
                    <div class="alert alert-warning" role="alert">
                        Tidak ada event.
                    </div>
                @endif
                @foreach($upcomingEvent as $key => $value)
                <!-- Card 1 -->
                <div class="col-md-4">
                    <div class="card position-relative">
                        <div class="text-center">
                           <img src="{{ $value->file_images ? asset('public/assets/file_image_event/' . $value->file_images) : asset('public/assets/images/logo/logo_01.png') }}"
     onerror="this.onerror=null; this.src='{{ asset('public/assets/images/logo/default.webp') }}';"
     class="img-fluid rounded-start" alt="Upcoming Event" style="max-width: 300px; height: 200px; object-fit: cover;">
                        </div>
                        <div class="badge-red">SEGERA HADIR</div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $value->nama_perlombaan }}</h5>
                            <p class="card-text"><small>{{ date('d/m/Y', strtotime($value->tanggal_mulai)) }}</small></p>
                            <p class="card-text">{!! Str::limit($value->deskripsi, 20) !!}</p>
                            <a href="{{ route('incoming.detail', $value->id_perlombaan) }}" class="btn btn-primary">Baca lebih lanjut</a>
                        </div>
                    </div>
                </div>
                @endforeach
                @if (count($upcomingEvent) != 0)
                    <div class="text-center mt-3">
                        <a href="{{ route('incoming.event') }}" class="btn btn-primary" style="width: 300px;">Lihat Selengkapnya</a>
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

        function showLeaderboard() {
            $.get("{{ url('get-leaderboard') }}", {
                //params
                id_perlombaan: @json($event ? $event->id_perlombaan : null),
            }, function(data, status) {
                $('#table-leaderboard').hide();
                $('#table-leaderboard').fadeIn(1000);
                $('#table-leaderboard').html(data)
            });
        }

        // Pusher.logToConsole = true;

        var pusher = new Pusher(pusher_app_key, {
            cluster: 'mt1',
        });

        var channel = pusher.subscribe('strike-channel');
        channel.bind('strike', function(data) {
            showLeaderboard()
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
