@extends('layout.main')
@section('title', 'Strike List')
@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Strike List</h3>
                    <p class="text-subtitle text-muted">Halaman strike list</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Strike List</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex bd-highlight">
                    <h4 class="card-title me-auto p-2 bd-highlight">Strike List</h4>
                </div>
                @if ($event)
                    <div class="card">
                        <div class="card-body">
                            @if (app('request')->input('id_perlombaan'))
                                <span class="text-center badge bg-primary mb-2">Selesai</span>
                            @else
                                <span class="text-center badge bg-success mb-2">Berlangsung</span>
                            @endif

                            <table class="table table-borderless">
                                <tbody>
                                  <tr>
                                    <td scope="row" style="width: 20%; vertical-align: top;">Nama Event</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td style="vertical-align: top;">{{ $event->nama_perlombaan }}</td>
                                  </tr>
                                  <tr>
                                    <td scope="row" style="vertical-align: top;">Pengurus PFC</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td style="vertical-align: top;">
                                        @if($event->getPetugasPFC)
                                            {{ $event->getPetugasPFC->id_member }} - {{ $event->getPetugasPFC->nama_member }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                  </tr>
                                  <tr>
                                    <td scope="row" style="vertical-align: top;">Jenis</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td style="vertical-align: top;">
                                        @if($event->getJenisLomba)
                                            {{ $event->getJenisLomba->nama_lomba }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                  </tr>
                                  <tr>
                                    <td scope="row" style="vertical-align: top;">Status</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td style="vertical-align: top;">{!! $event->status_publish == 1
                                        ? '<span class="badge bg-primary">Draft</span>' :
                                        '<span class="badge bg-success">Publish</span>' !!}</td>
                                  </tr>
                                  <tr>
                                    <td scope="row" style="vertical-align: top;">Jumlah Peserta</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td style="vertical-align: top;">{{ count($event->getPendaftarans) }}</td>
                                  </tr>
                                  <tr>
                                    <td scope="row" style="vertical-align: top;">Tanggal Pelaksanaan</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td style="vertical-align: top;"><span class="d-block text-tanggal-mulai">{{ $event->tanggal_mulai }}</span></td>
                                  </tr>
                                  <tr>
                                    <td scope="row" style="vertical-align: top;">Deskripsi</td>
                                    <td class="space" style="vertical-align: top;">:</td>
                                    <td style="vertical-align: top;">{!! $event->deskripsi !!}</td>
                                  </tr>
                                </tbody>
                              </table>
                        </div>
                    </div>
                @endif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Nama Peserta</th>
                                <th class="text-center">No Lapak</th>
                                <th class="text-center">Berat (Kg)</th>
                                <th>Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('modal.modal-clasik')

@endsection
@section('script')
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        var pusher_app_key = @json($pusher_app_key);
        var id_perlombaan = @json(app('request')->input('id_perlombaan'));

        $(document).ready(function(){

            tableListStirke();

            var pusher = new Pusher(pusher_app_key, {
                cluster: 'mt1'
            });

            var channel = pusher.subscribe('strike-channel');
            channel.bind('strike', function(data) {
                tableListStirke();
            });

            function tableListStirke(){
                let token = $("meta[name='csrf-token']").attr("content");
                $('#table1').DataTable({
                    language: languageDataTables.language,
                    processing: true,
                    serverSide: true,
                    destroy: true,
                    searchDelay: 1000,
                    ajax: {
                        url: "{{ route('strike.list') }}",
                        type: 'GET',
                        dataType: "json",
                        data: {
                            '_token' : token,
                            'id_perlombaan': id_perlombaan,
                            'sort': false,
                        }
                    },
                    columns: [
                        { data: 'rank', className: 'text-center align-middle' },
                        {
                            data: null,
                            render: function(data, type, row, meta){
                                return data.ismember.nama_member + (data.lapak.alias ? (' | ' + data.lapak.alias) : '');
                            }
                        },
                        { data: 'lapak.no_lapak', className: 'text-center align-middle',},
                        { data: 'berat', className: 'text-center align-middle', },
                        {
                            data: 'tanggal_waktu_input',
                            className: 'text-center align-middle',
                            render:function(data, type, row, meta){
                                return moment(data).format('H:mm:ss');
                            }
                        },
                    ]
                });
            }

            var tanggalInputText = $('.text-tanggal-mulai').text();
            $('.text-tanggal-mulai').text(moment(tanggalInputText).format('LL'));

        });
    </script>
@endsection
