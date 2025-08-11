@extends('landingpage.template')
@section('content')
  <main class="main">
    <section id="event" class="features section mt-5">
      <div class="container">
        <div class="tab-content" data-aos="fade-up" data-aos-delay="200">
            <div class="tab-pane fade active show">
                <div class="row">
                <div class="col-lg order-2 order-lg-1 mt-3 mt-lg-0 d-flex flex-column justify-content-center">
                    <h3>{{ $event->nama_perlombaan }}</h3>
                </div>
                </div>
            </div><!-- End tab content item -->
            <div class="row feature-list-wrapper">
                <div class="col-md-12">
                    <div class="card mb-3">
                        <div class="row g-0">
                            <div class="col-md-4 d-flex justify-content-center align-items-center">
                                <img src="{{ $event->file_images ? asset('public/assets/file_image_event/' . $event->file_images) : asset('public/assets/images/logo/logo_01.png') }}" class="img-fluid rounded-start" alt="..." style="max-width: 400px; height: 300px;">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $event->nama_perlombaan }}</h5>
                                    <p class="card-text">{!! $event->deskripsi !!}</p>
                                    <p class="card-text">Tanggal Mulai : {{ date('d/m/Y', strtotime($event->tanggal_mulai)) }}</p>
                                    <a href="#" class="btn btn-back btn-primary" onclick="history.go(-1); return false;">Kembali</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

      </div>

    </section>
  </main>
@endsection

