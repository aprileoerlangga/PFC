@extends('landingpage.template')
@section('content')
  <main class="main">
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
                @foreach($upcomingEvent->chunk(2) as $chunk)
                    <div class="row">
                        @foreach($chunk as $key => $value)
                        <!-- Card 1 -->
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="row g-0">
                                    <div class="col-md-4 d-flex justify-content-center align-items-center">
                                        <img src="{{ $value->file_images ? asset('public/assets/file_image_event/' . $value->file_images) : asset('public/assets/images/logo/logo_01.png') }}"
                                        onerror="this.onerror=null; this.src='{{ asset('public/assets/images/logo/default.webp') }}';"
                                        class="img-fluid rounded-start" alt="Event Image" style="max-width: 300px; height: 200px; object-fit: cover;">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $value->nama_perlombaan }}</h5>
                                            <p class="card-text"><small>{{ date('d/m/Y', strtotime($value->tanggal_mulai)) }}</small></p>
                                            <p class="card-text">{!! Str::limit($value->deskripsi, 20) !!}</p>
                                            <p class="badge-red">SEGERA HADIR</p>
                                            <a href="{{ route('incoming.detail', $value->id_perlombaan) }}" class="btn btn-primary">Baca lebih lanjut</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

      </div>

    </section>
  </main>
@endsection
