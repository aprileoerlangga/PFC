@php
    use App\Models\Event;
@endphp
@extends('layout.main')
@section('title', 'Detail Event/Lomba')
@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Detail Event/Lomba</h3>
                    <p class="text-subtitle text-muted">Halaman detail event/lomba</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('daftar.event') }}">Event/Lomba</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detail Event/Lomba</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex bd-highlight">
                    <h4 class="card-title me-auto p-2 bd-highlight">Detail Event/Lomba</h4>
                    <a href="{{ route('denah.lapak', $eventModel->id_perlombaan) }}" target="blank" class="btn btn-primary p-2 bd-highlight mx-2 btn-detail-event">
                        <div class="d-flex flex-row bd-highlight">
                            <span class="fa-fw select-all fas mt-1 mx-1"></span>
                            <span class="d-none d-sm-block">Info Lapak</span>
                        </div>
                    </a>
                    @if ($eventModel->status_publish === Event::STATUS_PUBLISH['Draft'])
                        @if ($eventModel->tanggal_mulai >= $dateNow)
                            <button data-id="{{ $eventModel->id_perlombaan }}"
                                class="btn btn-warning btn-sm btn-publish-event me-1 btn-detail-event" id="btn-publish-event">
                                <div class="d-flex flex-row bd-highlight">
                                    <span class="fa-fw select-all fas mt-1 mx-1"></span>
                                    <span class="d-none d-sm-block">Publish Event</span>
                                </div>
                            </button>
                        @endif
                    @else
                        @if ($eventModel->tanggal_mulai >= $dateNow && $eventModel->status_live != 2)
                            <button class="btn btn-success p-2 bd-highlight btn-daftar-event btn-detail-event" id="btn-daftar-event"
                                data-event="{{ $eventModel }}">
                                <div class="d-flex flex-row bd-highlight">
                                    <span class="d-none d-sm-block">Daftar Member</span>
                                    <span class="fa-fw select-all fas fas mt-1 mx-1"></span>

                                </div>
                                </button>
                        @else
                            @if (!is_null($eventModel->start_at))
                                <a href="{{ route('laporanPDF.strike.list', $eventModel->id_perlombaan)}}" target="blank" class="btn btn-info p-2 bd-highlight me-2 btn-detail-event">
                                    <div class="d-flex flex-row bd-highlight">
                                        <span class="fa-fw select-all fas mt-1 mx-1"></span>
                                        <span class="d-none d-sm-block">Cetak PDF</span>
                                    </div>
                                </a>
                                <a href="{{ route('strike.list', ['id_perlombaan' => $eventModel->id_perlombaan])}}" class="btn btn-warning p-2 bd-highlight btn-detail-event">
                                    <div class="d-flex flex-row bd-highlight">
                                        <i class="bi bi-view-list mx-1" style="position: relative; top: 2px;"></i>
                                        <span class="d-none d-sm-block">Strike List</span>
                                    </div>
                                </a>
                            @endif
                        @endif
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="card border mb-3">
                    <div class="card-body detail-event">
                        <div class="float-end">
                            @if ($eventModel->status_publish === Event::STATUS_PUBLISH['Draft'])
                                @if ($eventModel->tanggal_mulai >= $dateNow)
                                    <button disabled type="button" class="btn btn-sm btn-danger">
                                        {{ Event::STATUS_LIVE[0] }} <span class="badge bg-transparent"></span>
                                    </button>
                                @else
                                    <button disabled type="button" class="btn btn-sm btn-primary">
                                        {{ Event::STATUS_LIVE[2] }} <span class="badge bg-transparent"></span>
                                    </button>
                                @endif
                            @else
                                @if ($eventModel->tanggal_mulai == $dateNow)
                                    @if ($eventModel->status_live == 0)
                                        <button type="button" data-event="{{ $eventModel }}"
                                            class="btn btn-sm btn-success btn-event-start" id="btn-event-start">
                                            {{ Event::STATUS_LIVE[1] }} <span class="badge bg-transparent"></span>
                                        </button>
                                    @elseif ($eventModel->status_live == 1)
                                        <button type="button" data-event="{{ $eventModel }}"
                                            class="btn btn-sm btn-danger btn-event-end" id="btn-event-end">
                                            {{ Event::STATUS_LIVE[3] }} <span class="badge bg-transparent"></span>
                                        </button>
                                    @else
                                        <button disabled type="button" class="btn btn-sm btn-primary d-block">
                                            {{ Event::STATUS_LIVE[2] }} <span class="badge bg-transparent"></span>
                                        </button>
                                    @endif
                                @else
                                    @if ($eventModel->tanggal_mulai >= $dateNow)
                                        <button disabled type="button" class="btn btn-sm btn-danger">
                                            {{ Event::STATUS_LIVE[0] }} <span class="badge bg-transparent"></span>
                                        </button>
                                    @else

                                        @if (is_null($eventModel->start_at) && is_null($eventModel->end_at))
                                            <button disabled type="button" class="btn btn-sm btn-danger d-block">
                                                {{ Event::STATUS_LIVE[4] }} <span class="badge bg-transparent"></span>
                                            </button>
                                        @else
                                            <button disabled type="button" class="btn btn-sm btn-primary d-block">
                                                {{ Event::STATUS_LIVE[2] }} <span class="badge bg-transparent"></span>
                                            </button>
                                        @endif

                                    @endif
                                @endif
                            @endif
                        </div>
                        <table class="table table-borderless table-detail-event">
                            <tbody>
                              <tr>
                                <td scope="row" style="width: 20%; vertical-align: top;">Nama Event</td>
                                <td class="space" style="vertical-align: top;">:</td>
                                <td>{{ $eventModel->nama_perlombaan }}</td>
                              </tr>
                              <tr>
                                <td scope="row" style="vertical-align: top;">Pengurus PFC</td>
                                <td class="space" style="vertical-align: top;">:</td>
                                <td>{{ $eventModel->getPetugasPFC->id_member }} -
                                    {{ $eventModel->getPetugasPFC->nama_member }}</td>
                              </tr>
                              <tr>
                                <td scope="row" style="vertical-align: top;">Jenis</td>
                                <td class="space" style="vertical-align: top;">:</td>
                                <td>{{ $eventModel->getJenisLomba->nama_lomba }}</td>
                              </tr>
                              <tr>
                                <td scope="row" style="vertical-align: top;">Status</td>
                                <td class="space" style="vertical-align: top;">:</td>
                                <td>{!! $eventModel->status_publish == 1
                                    ? '<span class="badge bg-primary">Draft</span>'
                                    : '<span class="badge bg-success">Publish</span>' !!}</td>
                              </tr>
                              <tr>
                                <td scope="row" style="vertical-align: top;">Jumlah Peserta</td>
                                <td class="space" style="vertical-align: top;">:</td>
                                <td style="vertical-align: top;">{{ count($eventModel->getPendaftarans) }}</td>
                              </tr>
                              <tr>
                                <td scope="row" style="vertical-align: top;">Tanggal Pelaksanaan</td>
                                <td class="space" style="vertical-align: top;">:</td>
                                <td style="vertical-align: top;"><span class="d-block text-tanggal-mulai">{{ $eventModel->tanggal_mulai }}</span></td>
                              </tr>
                              <tr>
                                <td scope="row" style="vertical-align: top;">Deskripsi</td>
                                <td class="space" style="vertical-align: top;">:</td>
                                <td><div class="me-2" style="vertical-align: top;">
                                    {!! $eventModel->deskripsi !!}
                                </div></td>
                              </tr>
                            </tbody>
                          </table>
                    </div>
                </div>
                <div class="table-responsive mt-4">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th rowspan="2" class="d-none">Created At</th>
                                <th rowspan="2">No</th>
                                <th rowspan="2">Nama</th>
                                <th rowspan="2">No Telepon</th>
                                <th rowspan="2">Jenis</th>
                                <th rowspan="2">Tanggal</th>
                                <th rowspan="2">Lapak</th>
                                <th colspan="2" class="text-center">Strike</th>
                                <th rowspan="2">Aksi</th>
                            </tr>
                            <tr>
                                <th class="text-center">Akumulasi (Kg)</th>
                                <th class="text-center">Terberat (Kg)</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('modal.modal-clasik')
    @include('modal.extra-large-modal')
    @include('modal.default-modal')

@endsection
@section('script')
    <script>


        var map_lapak_v2 = @json($map_lapak_v2);
        var tipe_pendaftaran = @json($tipe_pendaftaran);
        var dataEvent = @json($eventModel);
        var reqUrlTambah = @json(app('request')->input('tambah') ?? false);
        var reqIsPage = @json(app('request')->input('page') ?? false);


        function initializeDataTable(tableSelector) {
            let table2 = document.querySelector(tableSelector);
            let dataTable1 = new simpleDatatables.DataTable(table2, {
                labels: lablesDataTables,
                perPage: 5,
            });
            return dataTable1; // Kembalikan instance
        }

        $(document).ready(function() {
            var token = $("meta[name='csrf-token']").attr("content");

            var idEvent = dataEvent.id_perlombaan;
            var detailUrl = "{{ route('show.event', '') }}" + "/" + idEvent;

            var table = $('#table1').DataTable({
                language: languageDataTables.language,
                processing: true,
                serverSide: true,
                destroy: true,
                searchDelay: 1000,
                scrollX: true,
                ajax: {
                    url: detailUrl,
                    type: 'GET',
                    dataType: "json",
                    data: {
                        '_token' : token
                    }
                },
                columns: [
                    {
                        data: 'tanggal_pendaftaran',
                        className: 'text-center align-middle d-none',
                    },
                    {
                        data: 'row_number',
                        className: 'text-center align-middle',
                    },
                    {
                        data: 'get_member.nama_member',
                        render: function (data, type, row, meta) {
                            // Check if this is a tanpa peserta entry
                            var isTanpaPeserta = false;
                            if (row.get_lis_no_lapak && row.get_lis_no_lapak.length > 0) {
                                for (var i = 0; i < row.get_lis_no_lapak.length; i++) {
                                    if (row.get_lis_no_lapak[i].status_lapak == 3) {
                                        isTanpaPeserta = true;
                                        break;
                                    }
                                }
                            }

                            if (isTanpaPeserta) {
                                return data + ' <span class="badge bg-warning text-dark ms-1">Tanpa Peserta</span>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'get_member.no_telpon',
                        className: 'text-start align-middle',
                        render: function (data, type, row, meta) {
                            if (data !== '0') {
                                return data;
                            }else{
                                return '-';
                            }
                        }
                    },
                    {
                        data: 'tipe',
                        render: function (data, type, row, meta) {
                            if (data == 1) {
                                return 'Individu';
                            }else{
                                return 'Tim';
                            }
                        }
                    },
                    { data: 'row.tanggal_pendaftaran', className:'text-nowrap' },
                    {
                        data: 'row.lapak',
                        className: 'text-center align-middle',
                        render: function (data, type, row, meta) {
                            return data;
                        }
                    },
                    {
                        data: 'akumulasi',
                        className: 'text-center align-middle',
                        // orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'terberat',
                        className: 'text-center align-middle',
                        // orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'row.aksi',
                        className: 'text-center align-middle',
                        orderable: false,
                        searchable: false,
                    },
                ],
                columnDefs: [
                    {
                        target: 0,
                        visible: false,
                        searchable: false
                    }
                ],
                initComplete:function(){
                    if (reqUrlTambah != false) {
                        this.api().page('last').draw('page');
                    }else{
                        if (reqIsPage != false) {
                            let numberPage = Number(reqIsPage) - 1;
                            this.api().page(numberPage).draw('page');
                        }
                    }
                }
            });

            let isPage = 0;
            $('#table1').on( 'page.dt', function () {
                var info = table.page.info();
                isPage = info.page + 1;
            } );

            var reqValiation = {
                'id': 'form-input',
                'rules': {
                    // validasi pendaftaran
                    id_member_daftar: {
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
                    },
                    jumlah_berat: {
                        required: true
                    }
                },
                'messages': {
                    // validasi pendaftaran
                    id_member_daftar: {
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
                    jumlah_berat: {
                        required: 'Jumlah Berat harus diisi',
                    },
                    jumlah_kelompok:{
                        min: 'Jumlah Tim tidak boleh kurang dari 1',
                    }
                }
            };

            $('.btn-daftar-event').on('click', function(e) {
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
            // Handler untuk edit peserta - REMOVED (tidak digunakan)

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
                            <select class="choices form-select w-100 select-2-form js-data-example-ajax-daftar" id="id_member_daftar" nama="id_member_daftar" data-label="ID Member/No Telepon/Nama Member" required></select>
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
                // <div class="form-input-pendaftaran"></div>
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

            function formDaftarTanpaPesertaDetail(request) {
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
                    <input type="hidden" value="" class="form-control" id="id_event_tanpa_peserta_detail" name="id_event_tanpa_peserta_detail">
                    <div class="form-group">
                        <label for="jumlah_anggota_tanpa_peserta_detail" class="form-label">Jumlah Anggota*</label>
                        <select class="form-select w-100" id="jumlah_anggota_tanpa_peserta_detail" name="jumlah_anggota_tanpa_peserta_detail" required>
                            <option value="">Pilih Jumlah Anggota</option>
                            <option value="1">1 (Individu)</option>
                            <option value="2">2 (Tim)</option>
                            <option value="3">3 (Tim)</option>
                            <option value="4">4 (Tim)</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group d-none" id="jumlah_anggota_custom_container_detail">
                        <label for="jumlah_anggota_custom_detail" class="form-label">Masukkan Jumlah Anggota*</label>
                        <input type="number" min="1" max="52" class="form-control" id="jumlah_anggota_custom_detail" name="jumlah_anggota_custom_detail" placeholder="Jumlah Anggota">
                    </div>
                    <div class="form-group">
                        <label for="nama_optional_tanpa_peserta_detail" class="form-label">Nama Peserta (Optional)</label>
                        <input type="text" class="form-control" id="nama_optional_tanpa_peserta_detail" name="nama_optional_tanpa_peserta_detail" placeholder="Nama identifikasi peserta (opsional)">
                    </div>
                    <div class="form-group">
                        <button type="button" class="btn btn-primary" id="btn-random-tanpa-peserta-detail" disabled>Random Lapak</button>
                    </div>
                    <div class="form-group d-none" id="hasil_random_container_detail">
                        <label class="form-label">Hasil Random Lapak:</label>
                        <div class="border rounded p-3 bg-light">
                            <div id="hasil_random_lapak_detail"></div>
                            <div class="mt-2">
                                <small class="text-muted">Nomor lapak yang akan didaftarkan</small>
                            </div>
                        </div>
                    </div>
                `;
                $('#basic-modal').find('.is-form-input').empty().append(html);

                // Handle dropdown change
                $('#jumlah_anggota_tanpa_peserta_detail').on('change', function() {
                    var value = $(this).val();
                    if (value === 'other') {
                        $('#jumlah_anggota_custom_container_detail').removeClass('d-none');
                        $('#btn-random-tanpa-peserta-detail').prop('disabled', true);
                    } else if (value !== '') {
                        $('#jumlah_anggota_custom_container_detail').addClass('d-none');
                        $('#btn-random-tanpa-peserta-detail').prop('disabled', false);
                    } else {
                        $('#jumlah_anggota_custom_container_detail').addClass('d-none');
                        $('#btn-random-tanpa-peserta-detail').prop('disabled', true);
                    }
                    $('#hasil_random_container_detail').addClass('d-none');
                });

                // Handle custom number input
                $('#jumlah_anggota_custom_detail').on('input', function() {
                    var value = $(this).val();
                    if (value && value >= 1 && value <= 52) {
                        $('#btn-random-tanpa-peserta-detail').prop('disabled', false);
                    } else {
                        $('#btn-random-tanpa-peserta-detail').prop('disabled', true);
                    }
                    $('#hasil_random_container_detail').addClass('d-none');
                });

                // Handle random button
                $('#btn-random-tanpa-peserta-detail').on('click', function() {
                    var jumlahAnggota;
                    var selectedValue = $('#jumlah_anggota_tanpa_peserta_detail').val();

                    if (selectedValue === 'other') {
                        jumlahAnggota = $('#jumlah_anggota_custom_detail').val();
                    } else {
                        jumlahAnggota = selectedValue;
                    }

                    var namaOptional = $('#nama_optional_tanpa_peserta_detail').val();
                    var idEvent = $('#id_event_tanpa_peserta_detail').val();

                    $.ajax({
                        url: "{{ route('random.lapak') }}",
                        method: "POST",
                        dataType: "JSON",
                        data: {
                            'action': 'get_random_numbers',
                            'jumlah_anggota': jumlahAnggota,
                            'id_event': idEvent,
                            'nama_optional': namaOptional,
                            '_token': token
                        },
                        beforeSend: function() {
                            $('#btn-random-tanpa-peserta-detail').prop('disabled', true).text('Sedang Random...');
                        },
                        success: function(data) {
                            $('#btn-random-tanpa-peserta-detail').prop('disabled', false).text('Random Ulang');
                            if (data.status === 200) {
                                var lapakNumbers = data.lapak_numbers; // Updated property name
                                var html = '<div class="d-flex flex-wrap justify-content-center gap-3">';
                                lapakNumbers.forEach(function(number, index) {
                                    html += '<div class="text-center">';
                                    html += '<div class="badge bg-primary fs-4 fw-bold px-3 py-2" style="min-width: 50px;">' + number + '</div>';
                                    html += '<div><small class="text-muted">Lapak ' + (index + 1) + '</small></div>';
                                    html += '</div>';
                                });
                                html += '</div>';
                                $('#hasil_random_lapak_detail').html(html);
                                $('#hasil_random_container_detail').removeClass('d-none');

                                // Store data for saving
                                $('#basic-modal').data('lapak-numbers', lapakNumbers);
                                $('#basic-modal').data('jumlah-anggota', jumlahAnggota);
                                $('#basic-modal').data('nama-optional', namaOptional);
                            } else {
                                alertWarning(data.message);
                            }
                        },
                        error: function(data) {
                            $('#btn-random-tanpa-peserta-detail').prop('disabled', false).text('Random Lapak');
                            console.log(data);
                            alertWarning('Terjadi kesalahan saat random lapak');
                        }
                    });
                });
            }

            function addInputFormPendaftaran() {

                var formatTanggal = moment().format('YYYY-MM-DD');
                $('#tanggal_pendaftaran').val(formatTanggal);

                $("#tipe_pendaftaran").empty();
                // $('#tipe_pendaftaran').select2({
                //     placeholder: "Pilih Tipe Pendaftaran",
                //     allowClear: true,
                // });

                for (var key of Object.keys(tipe_pendaftaran)) {
                    let newOption = new Option(key, tipe_pendaftaran[key], false, false);
                    $("#tipe_pendaftaran").append(newOption);
                }

                $("#tipe_pendaftaran").trigger("change");
                $('#tipe_pendaftaran').on('change', function() {
                    var tipe_pendaftaran = $(this).val();
                    var form_input_jumlah_tim = '';
                    if (tipe_pendaftaran == 1) { // individu
                        $('#basic-modal').find('.form-input-random-lapak').empty();
                    } else {

                        form_input_jumlah_tim = `
                            <div class="form-group">
                                <label for="jumlah_kelompok" class="d-block">Jumlah Tim*</label>
                                <div class="input-group mb-3">
                                    <input type="number" id="jumlah_kelompok" name="jumlah_kelompok" min="1" class="form-control input-group-prepend" placeholder="Jumlah Tim" aria-label="Jumlah Tim" aria-describedby="button-addon2">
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
                                                <div class="form-group">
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

            Validation(reqValiation);

            $('.btn-simpan-modal').on('click', function(e) {
                e.preventDefault();
                $(this).submit();
                var modalTipe = $('#basic-modal').find('.modal-title').text();
                if (modalTipe === 'Daftar Event/Lomba') {
                    $('#basic-modal').find('.btn-simpan-modal').removeAttr('data-is-table');
                    $('#basic-modal').find('.btn-simpan-modal').removeAttr('data-is-tipe');
                    $('#basic-modal').find('.btn-simpan-modal').removeAttr('data-is-member');
                    Pendaftaran();
                } else if (modalTipe === 'Pendaftaran Tanpa Peserta') {
                    PendaftaranTanpaPesertaDetail();
                } else if (modalTipe == 'Input Strike List') {
                    var istable = $(this).data('isTable');
                    var istipe = $(this).data('isTipe');
                    var ismember = $(this).data('isMember');
                    var closestRow = $(this).data('isClosestRow');
                    var closestRowParentTable = $(this).data('isClosestRowParentTable');
                    simpanStrikeList(istable, istipe, ismember, closestRow, closestRowParentTable);
                }
            });

            function Pendaftaran() {
                let token = $("meta[name='csrf-token']").attr("content");
                var idMember = $('#id_member_daftar').val();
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

                    // costum error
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
                }                $.ajax({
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
                        $('#basic-modal').modal('hide');
                        if (data.status == 200) {
                            alertBerhasil(data.message).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        "{{ route('show.event', '') }}" + "/" + idEvent + "?tambah=true";
                                } else {
                                    window.location.href =
                                        "{{ route('show.event', '') }}" + "/" + idEvent + "?tambah=true";
                                }
                            });
                        } else {
                            alertWarning(data.message);
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
            }

            function PendaftaranTanpaPesertaDetail() {
                let token = $("meta[name='csrf-token']").attr("content");
                var lapakNumbers = $('#basic-modal').data('lapak-numbers');
                var idEvent = $('#id_event_tanpa_peserta_detail').val();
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
                        'nama_optional': namaOptional,
                        '_token': token
                    },
                    beforeSend: function() {
                        alertLoading();
                    },
                    success: function(data) {
                        $('#basic-modal').modal('hide');
                        if (data.status == 200) {
                            alertBerhasil(data.message).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('show.event', '') }}" + "/" + idEvent + "?tambah=true";
                                } else {
                                    window.location.href = "{{ route('show.event', '') }}" + "/" + idEvent + "?tambah=true";
                                }
                            });
                        } else {
                            alertWarning(data.message);
                        }
                    },
                    error: function(data) {
                        console.log(data);
                        alertWarning('Terjadi kesalahan saat menyimpan data');
                    }
                });
            }

            function simpanStrikeList(istable, istipe, ismember, closestRow = null, closestRowParentTable = null) {

                let token = $("meta[name='csrf-token']").attr("content");
                var idMember = $('#id_member_strike_list').val();
                var idEvent = $('#id_event_strike_list').val();
                var tanggal_waktu = $('#tanggal-input-strike').val();
                var id_strike = $('#id_strike_list').val() ?? '';
                var alias = $('#alias').val() ?? null;
                var lapak = 0;
                var no_lapak = 0;
                var berat = [];

                if (id_strike.length == 0) {
                    id_strike = null;
                }

                $('.lapak').each(function() {
                    if ($(this).is(':checked')) {
                        lapak = $(this).val();
                        no_lapak = $(this).data('noLapak');
                    }
                })

                $('.jumlah_berat').each(function() {
                    if ($(this).val() != '') {
                        berat.push($(this).val());
                    }
                })

                var form = $('#form-input').valid();
                if (!form) {
                    // costum error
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

                if (lapak == 0) {
                    alertWarning('Lapak harus diisi');
                    return false;
                }

                var fmData = new FormData();
                fmData.append('id_member', idMember);
                fmData.append('id_event', idEvent);
                fmData.append('id_lapak', lapak);
                fmData.append('berat', JSON.stringify(berat));
                fmData.append('tanggal_waktu', tanggal_waktu);
                fmData.append('id_strike', id_strike);
                fmData.append('alias', alias);
                fmData.append('_token', token);

                var isData = [];

                $.ajax({
                    url: "{{ route('create.strike.list') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: fmData,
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
                                            "{{ route('show.event', '') }}" +
                                            "/" + idEvent + '?page=' + isPage;
                                } else {
                                    window.location.href =
                                            "{{ route('show.event', '') }}" +
                                            "/" + idEvent + '?page=' + isPage;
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
                // getEvenSrike(idEvent, ismember, false, closestRowParentTable);
            }

            // random lapak
            $(document).on('click', '.btn-random-lapak', function(e) {
                e.preventDefault();
                var list_data = $(this).data('listData');
                var idMember = list_data.id_member;
                var idEvent = list_data.id_perlombaan;
                var tipePendaftaran = list_data.tipe;
                var jumlahAnggota = 0;
                var noLapak = [];
                var max = 138;
                $('#xlarge-modal').modal('show');
                $('#xlarge-modal').find('.btn-accept-extra-lg-modal').removeClass('d-none');
                $('#xlarge-modal').find('.btn-accept-extra-lg-modal').addClass('d-block');
                $('#xlarge-modal').find('.btn-accept-extra-lg-modal').text('Simpan');
                $('#xlarge-modal').find('.btn-close-extra-lg-modal').text('Keluar');

                $('#xlarge-modal').find('.modal-dialog').removeClass('modal-xl');
                $('#xlarge-modal').find('.modal-dialog').addClass('modal-full');

                $('#xlarge-modal').find('.modal-title').text('Random Lapak');

                var html = '';
                if (list_data.tipe == 1) { // jika individu
                    html += `
                        <div class="mx-auto mb-2 mt-2 div-random">
                            <span class="number-random">0</span>
                            <button class="btn-start btn-random btn-success">Start</button>
                            <button class="btn-stop btn-random btn-success d-none">Stop</button>
                        </div>
                        <div class="form-group text-center mx-auto no-lapak-individu">
                            <input type="text" class="form-control text-center" id="no_lapak" name="no_lapak" required placeholder="No Lapak" readonly autofocus>
                        </div>
                    `;
                    $('#xlarge-modal .modal-body').empty().append(html);
                } else {
                    html += `
                        <div class="mx-auto mb-4 mt-2 div-random">
                            <div class="div-number-random">
                                <span class="number-random mx-2" style="display:unset;">0</span>
                            </div>
                            <button disabled class="btn-start btn-random btn-success">Start</button>
                            <button disabled class="btn-stop btn-random btn-success d-none">Stop</button>
                        </div>
                    `;

                    html += '<div class="container mx-auto">';
                    html += '<div class="row mx-auto">';
                    var no = 0;
                    for (let index = 1; index <= list_data.jumlah_kelompok; index++) {
                        html += `
                            <div class="col text-center border rounded mx-2 p-4">
                                <span class="d-block">Tim ${index}</span>
                        `;

                        no = 0;
                        list_data.get_lis_no_lapak.forEach((item, key) => {
                            if (item.no_kelompok == index) {
                                no += 1;
                                html += `
                                    <input type="text" class="form-control text-center mb-2 mt-2 no_lapak" data-id-lapak="${item.id_penentuan_lapak}" id="no_lapak_${index}_${no - 1}" name="no_lapak" required placeholder="No Lapak" readonly autofocus>
                                `;
                            }
                        });

                        html += `<button data-tim="${index}" type="button" id="btn-mulai-${index}" class="mx-auto btn btn-primary btn-sm btn-mulai d-block">
                                    Mulai Random
                                </button>
                            </div>
                        `;
                    }
                    html += '</div>';
                    html += '</div>';
                    $('#xlarge-modal .modal-body').empty().append(html);
                }

                $('#btn-accept-extra-lg-modal').data('list-data', list_data);

                var anggota = [];
                var isTim = null;

                $(document).on('click', '.btn-mulai', function(e) {
                    e.preventDefault();
                    isTim = $(this).data('tim');
                    $('#btn-mulai-' + isTim).text('Process Random');
                    $('#btn-mulai-' + isTim).attr('disabled', true);

                    var html = '';
                    anggota = [];
                    list_data.get_lis_no_lapak.forEach((item, key) => {
                        if (item.no_kelompok == isTim) {
                            anggota.push(key);
                            html += `
                                <span class="number-random mx-2" style="display:unset;">0</span>
                            `;
                        }
                    });
                    $('.div-number-random').empty().append(html);
                    $('.btn-start').attr('disabled', false);
                    $('.btn-stop').attr('disabled', false);
                    $('.btn-start').removeClass('d-none');
                    $('.btn-stop').addClass('d-none');
                });

                var numberEl = $('.number-random');
                const startBtn = document.querySelector('.btn-start')
                const stopBtn = document.querySelector('.btn-stop')

                let interval = null

                function random(max) {
                    return Math.floor(Math.random() * max)
                }

                startBtn.addEventListener('click', () => {
                    interval = setInterval(() => {
                        numberEl = $('.number-random');
                        numberEl.each(function() {
                            $(this).text(random(max));
                        });
                    }, 75);
                    $('.btn-start').attr('disabled', true);
                    $('.btn-start').addClass('btn-secondary');
                    $('.btn-start').addClass('d-none');
                    $('.btn-stop').removeClass('d-none');
                })

                stopBtn.addEventListener('click', () => {
                    $('.btn-stop').attr('disabled', true);
                    $('.btn-stop').addClass('btn-secondary');

                    if (tipePendaftaran == tipe_pendaftaran['Individu']) {
                        $('.btn-stop').attr('disabled', false);
                    }

                    if (list_data.tipe === 2) {
                        jumlahAnggota = anggota.length;
                        classNoLapak = $('.no_lapak');
                        classNoLapak.each(function(e) {
                            if ($(this).val() != '') {
                                var val = $(this).val();
                                noLapak.push(val);
                            }
                        });

                        noLapak = noLapak.filter((item, index) => noLapak.indexOf(item) === index);
                    }

                    $.ajax({
                        url: "{{ route('random.lapak') }}",
                        method: "POST",
                        dataType: "JSON",
                        data: {
                            'id_member': idMember,
                            'id_event': idEvent,
                            'tipe_pendaftaran': tipePendaftaran,
                            'jumlah_anggota': jumlahAnggota,
                            'noLapak': noLapak,
                            '_token': token
                        },
                        success: function(data) {
                            clearInterval(interval);
                            swal.close();
                            if (data.status === 200) {
                                if (tipePendaftaran == tipe_pendaftaran['Individu']) {
                                    numberEl[0].innerHTML = data.data;
                                    $('#no_lapak').val(data.data);
                                    $('.btn-start').attr('disabled', false);
                                    $('.btn-start').addClass('btn-secondary');
                                    $('.btn-start').removeClass('d-none');
                                    $('.btn-stop').addClass('d-none');
                                    $('.btn-stop').removeClass('d-block');
                                } else {
                                    data.data.forEach((item, key) => {
                                        $('#no_lapak_' + isTim + '_' + key).val(
                                            item);
                                        numberEl[key].innerHTML = item;
                                    });
                                    $('#btn-mulai-' + isTim).text('Random Ulang');
                                    $('#btn-mulai-' + isTim).attr('disabled', false);
                                }
                            } else {
                                alertWarning(data.message);
                                numberEl = $('.number-random');
                                numberEl.each(function() {
                                    $(this).text('0');
                                });
                            }
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    });
                });

                simpanRandomLapak();
            });

            function simpanRandomLapak() {
                $('#btn-accept-extra-lg-modal').on('click', function(e) {
                    e.preventDefault();

                    var list_data = $(this).data('listData');
                    var idEvent = list_data.id_perlombaan;
                    var no_lapak = null;
                    var id_pendaftaran = null;

                    if (list_data.tipe == 2) {

                        no_lapak = [];
                        classNoLapak = $('.no_lapak');
                        classNoLapak.each(function(e) {
                            var idLapak = $(this).data('idLapak');
                            var val = $(this).val();
                            if (val != '') {
                                no_lapak.push({
                                    id: idLapak,
                                    no_lapak: val
                                });
                            }
                        });

                        id_pendaftaran = null;
                        if (no_lapak.length != list_data.jumlah_stik_pancing) {
                            alertWarning('Lengkapi data terlebih dahulu.');
                            return false;
                        }

                    } else {
                        no_lapak = $('#no_lapak').val();
                        id_pendaftaran = list_data.id_pendaftaran_perlombaan;
                        if (no_lapak == '') {
                            alertWarning('Lengkapi data terlebih dahulu.');
                            return false;
                        }
                    }

                    $.ajax({
                        url: "{{ route('update.lapak') }}",
                        method: "POST",
                        dataType: "JSON",
                        data: {
                            'id_pendaftaran': id_pendaftaran,
                            'tipe': list_data.tipe,
                            'no_lapak': no_lapak,
                            '_token': token
                        },
                        beforeSend: function() {
                            alertLoading();
                        },
                        success: function(data) {
                            swal.close();
                            if (data.status == 200) {
                                $('#xlarge-modal').modal('hide');
                                alertBerhasil(data.message).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href =
                                            "{{ route('show.event', '') }}" +
                                            "/" + idEvent + '?page=' + isPage;
                                    } else {
                                        window.location.href =
                                            "{{ route('show.event', '') }}" +
                                            "/" + idEvent + '?page=' + isPage;
                                    }
                                });
                            } else {
                                alertWarning(data.message);
                            }
                        },
                        error: function(data) {
                            console.log(data);
                        }
                    });
                })
            }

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
                                                "{{ route('show.event', '') }}" +
                                                "/" + Id;
                                        } else {
                                            window.location.href =
                                                "{{ route('show.event', '') }}" +
                                                "/" + Id;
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

            $(document).on('change', '#check-jenis-daftar', function(e) {
                var html = '';
                addInputFormPendaftaran();

                // Clear validation states when toggling
                $('.btn-simpan-modal').prop('disabled', false);
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                if ($(this).is(':checked')) {
                    $('#label-jenis-daftar').text('On');
                    $('#tipe_pendaftaran').val(1);
                    $('#tipe_pendaftaran').attr('disabled', true);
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
                            <select class="choices form-select w-100 select-2-form js-data-example-ajax-daftar" id="id_member_daftar" nama="id_member_daftar" data-label="ID Member/No Telepon/Nama Member" required></select>
                        </div>
                    `;
                    $('.is-form-input-id-member').empty().append(html);
                    select2IdMember();
                }
            });

            function select2IdMember() {
                // cari member v2 select 2
                var token = $("meta[name='csrf-token']").attr("content");
                $('.js-data-example-ajax-daftar').each(function () {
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
                            },
                            cache: true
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
                                                if (data.data.jenis_member == 3) {
                                                    addInputFormPendaftaran();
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
                                                $(".js-data-example-ajax-daftar")
                                                    .empty().trigger('change');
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

            $(document).on('click', '#btn-event-start', function(e) {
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

            $(document).on('click', '#btn-event-end', function(e) {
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

            $(document).on('click', '.btn-strike-list', function(e) {
                e.preventDefault();

                $('#basic-modal').modal('show');
                $('#basic-modal').find('.btn-simpan-modal').removeClass('d-none');
                $('#basic-modal').find('.btn-simpan-modal').addClass('d-block');
                $('#basic-modal').find('.modal-title').text('Input Strike List');

                var event = $(this).data('event');
                var member = $(this).data('isData');
                var id = $(this).data('id');
                formInputStrikeList(event, member);
            })

            function formInputStrikeList(event, member) {
                var html = '';
                html += `
                    <div class="accordion accordion-flush mb-3" id="accordionFlushExample">
                        <div class="accordion-item">
                            <h6 class="accordion-header" id="flush-headingOne">
                                <button class="accordion-button acr-btn-show-detail w-100 text-start btn border collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                    Detail Even/Lomba & Member
                                </button>
                            </h6>
                            <div id="flush-collapseOne" class="d-none accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="card border mb-2">
                                        <div class="card-body">
                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td scope="row" style="width: 25%; vertical-align: top;">Nama Event</td>
                                                        <td class="space" style="vertical-align: top;">:</td>
                                                        <td style="vertical-align: top;">${event.nama_perlombaan}</td>
                                                    </tr>
                                                    <tr>
                                                        <td scope="row" style="vertical-align: top;">Pengurus PFC</td>
                                                        <td class="space" style="vertical-align: top;">:</td>
                                                        <td style="vertical-align: top;">${event.get_petugas_p_f_c.id_member} - ${event.get_petugas_p_f_c.nama_member}</td>
                                                    </tr>
                                                    <tr>
                                                        <td scope="row" style="vertical-align: top;">Jenis</td>
                                                        <td class="space" style="vertical-align: top;">:</td>
                                                        <td style="vertical-align: top;">${event.get_jenis_lomba.nama_lomba}</td>
                                                    </tr>
                                                    <tr>
                                                        <td scope="row" style="vertical-align: top;">Tanggal Pelaksanaan</td>
                                                        <td class="space" style="vertical-align: top;">:</td>
                                                        <td style="vertical-align: top;">${moment(event.tanggal_mulai).format('LL')}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="card border mb-2">
                                        <div class="card-body">
                                            <table class="table table-borderless" id="table-data-member">
                                                <tbody>
                                                    <tr>
                                                        <td scope="row" class="column-pertama">ID Member</td>
                                                        <td style="vertical-align: top; width:1px;">:</td>
                                                        <td style="vertical-align: top;">${member.get_member.id_member}</td>
                                                    </tr>
                                                    <tr>
                                                        <td scope="row" class="column-pertama">Nama Member</td>
                                                        <td style="vertical-align: top; width:1px;">:</td>
                                                        <td style="vertical-align: top;">${member.get_member.nama_member}</td>
                                                    </tr>
                                                    <tr>
                                                        <td scope="row" class="column-pertama">No Telepon</td>
                                                        <td style="vertical-align: top; width:1px;">:</td>
                                                        <td style="vertical-align: top;">${member.get_member.no_telpon === '0' ? '-' : member.get_member.no_telpon}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                // table strike list
                html += `
                    <div class="table-responsive mb-2">
                        <h6>Data Strike List</h6>
                        <table class="table table-striped table-bordered table-strike-list" id="table-strike-list">
                            <thead>
                                <tr class="text-center">
                                    <th scope="col" class="text-center ${member.tipe == 1 ? 'd-none' : ''}" style=>Tim</th>
                                    <th scope="col" class="text-center">Lapak</th>
                                    <th scope="col" class="text-center">Berat (Kg)</th>
                                    <th scope="col" class="text-center">Jam</th>
                                    <th scope="col" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                `;

                html += `
                    <input class="form-control id_member_strike_list" type="hidden" value="${member.get_member.id_member}" id="id_member_strike_list" name="id_member_strike_list">
                    <input class="form-control id_event_strike_list" type="hidden" value="${event.id_perlombaan}" id="id_event_strike_list" name="id_event_strike_list">
                    <div class="form-group">
                        <label for="tanggal-input-strike">Tanggal*</label>
                        <input type="date" class="form-control" id="tanggal-input-strike" name="tanggal-input-strike" required readonly>
                    </div>
                `;

                if (member.tipe == 1) {
                    html += `
                        <div class="mb-2 mt-2 form-group">
                            <label for="no_lapak">No Lapak*</label>
                            <div class="form-check ms-2">
                                <input class="form-check-input lapak" type="checkbox" value="${member.get_lis_no_lapak[0].id_penentuan_lapak}" id="lapak-${member.get_lis_no_lapak[0].no_lapak}">
                                <label class="form-check-label" for="flexCheckDefault">
                                    ${member.get_lis_no_lapak[0].no_lapak}
                                </label>
                            </div>
                        </div>
                        <div class="form-group mb-2 mt-2">
                            <label for="jumlah_berat">Berat (Kg)*</label>
                            <div class="input-group mb-3">
                                <input type="hidden" class="form-control input-group-prepend id_strike_list" placeholder="Berat" id="id_strike_list" name="id_strike_list">
                                <input type="number" min="0.0001" class="form-control input-group-prepend jumlah_berat" placeholder="Berat" id="jumlah_berat" name="jumlah_berat" required>
                                <button class="btn btn-secondary btn-sm btn-add-form-jumlah-berat" type="button" id="btn-add-form-jumlah-berat">
                                    <span class="fa-fw select-all fas"></span>
                                </button>
                                <button data-member-tipe="${member.tipe}" class="btn btn-primary btn-sm btn-show-berat d-none" type="button" id="btn-show-berat">
                                    <span class="fa-fw select-all fas"></span>
                                </button>
                            </div>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="mb-2 mt-2 form-group">
                            <label for="no_lapak" class="d-block">No Lapak*</label>
                    `;
                    member.get_lis_no_lapak.sort((a, b) => a.no_lapak - b.no_lapak);
                    member.get_lis_no_lapak.forEach((item, key) => {
                        html += `
                                <div class="form-check ms-2" style="display: inline-table;">
                                    <input class="form-check-input lapak" type="checkbox" data-alias="${item.alias}" data-no-lapak="${item.no_lapak}" value="${item.id_penentuan_lapak}" id="lapak-${key}">
                                    <label class="form-check-label" for="flexCheckDefault">
                                        ${item.no_lapak}
                                    </label>
                                </div>
                        `;
                    })
                    html +=`</div>`;
                    html += `
                        <div class="form-group">
                            <label class="form-label" for="alias">Alias</label>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <input type="text" id="alias" name="alias" class="form-control" placeholder="Alias">
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    html += `
                        <div class="form-group mb-2 mt-2">
                            <label for="jumlah_berat">Berat (Kg)*</label>
                            <div class="input-group mb-3">
                                <input type="hidden" class="form-control input-group-prepend id_strike_list" placeholder="Berat" id="id_strike_list" name="id_strike_list">
                                <input min="0.0001" type="number" class="form-control input-group-prepend jumlah_berat" placeholder="Berat" id="jumlah_berat" name="jumlah_berat" required>
                                <button class="btn btn-secondary btn-sm btn-add-form-jumlah-berat" type="button" id="btn-add-form-jumlah-berat">
                                    <span class="fa-fw select-all fas"></span>
                                </button>
                                <button data-member-tipe="${member.tipe}" class="btn btn-primary btn-sm btn-show-berat d-none" type="button" id="btn-show-berat">
                                    <span class="fa-fw select-all fas"></span>
                                </button>
                            </div>
                        </div>
                    `;
                }

                html += `
                    <div class="add-form-jumlah-berat"></div>
                `;

                $('#basic-modal').find('.is-form-input').empty().append(html);
                $('#basic-modal').find('.add-form-jumlah-berat').empty();

                $('#jumlah_berat').rules('add', {
                    required: true,
                    messages: {
                        required: 'Berat harus diisi',
                        min: 'Berat tidak boleh kurang dari 0.0001',
                    }
                });

                tableBodyStrike(member);
                var table = initializeDataTable('#table-strike-list');

                var formatTanggal = moment().format('YYYY-MM-DD');
                $('#tanggal-input-strike').val(formatTanggal);

                if (member.tipe == 1) {
                    $('.lapak').prop('checked', true);
                    $('.lapak').attr('disabled', true);
                }

                $('.lapak').on('change', function(e) {
                    e.preventDefault();
                    var alias = $(this).data('alias');
                    if (member.tipe == 2) {
                        if ($(this).is(':checked')) {
                            $(this).prop('checked', true);
                            $('.lapak').attr('disabled', true);
                            $('#alias').val(alias);
                        } else {
                            $(this).prop('checked', false);
                            $('.lapak').attr('disabled', false);
                            $('#alias').val('');
                        }
                        $(this).attr('disabled', false);
                    }else{
                        $(this).prop('checked', true);
                        $(this).attr('disabled', true);
                    }
                })

                var count_form_jumlah_berat = 0;
                $('.btn-add-form-jumlah-berat').on('click', function(e) {
                    e.preventDefault();
                    count_form_jumlah_berat++;
                    var addFormJumlahBerat = '';
                    addFormJumlahBerat += `
                        <div class="input-group parent-error-label mb-3 form-jumlah-berat-${count_form_jumlah_berat}">
                            <input min="0.0001" type="number" data-label="Jumlah Berat" class="form-control input-group-prepend jumlah_berat jumlah_berat_add" placeholder="Berat" id="jumlah_berat_${count_form_jumlah_berat}" name="jumlah_berat_${count_form_jumlah_berat}" required>
                            <button class="btn btn-danger btn-sm btn-remove-form-jumlah-berat" data-id="${count_form_jumlah_berat}" type="button" id="btn-remove-form-jumlah-berat">
                            <span class="fa-fw select-all fas"></span>
                            </button>
                        </div>
                    `;
                    $('#basic-modal').find('.add-form-jumlah-berat').append(addFormJumlahBerat);
                    $('#jumlah_berat_' + count_form_jumlah_berat).rules('add', {
                        required: true,
                        messages: {
                            required: 'Berat harus diisi',
                            min: 'Berat tidak boleh kurang dari 0.0001',
                        }
                    });
                });

                $(document).on('click', '.btn-remove-form-jumlah-berat', function(e) {
                    e.preventDefault();
                    var id = $(this).data('id');
                    $('.form-jumlah-berat-' + id).remove();
                })

                function tableBodyStrike() {
                    var table_html = '';
                    member.get_lis_no_lapak.forEach(items => {
                        if (items.get_strike_list.length > 0) {
                            items.get_strike_list.map((item) => {
                                table_html += `
                                     <tr class="text-center" id="${item.id_strike_list}">
                                        <td scope="col" class="${member.tipe == 1 ? 'd-none' : ''}"> Tim ${items.no_kelompok}</td>
                                        <td scope="col">${items.no_lapak}</td>
                                        <td scope="col">${item.berat}</td>
                                        <td scope="col">${moment(item.tanggal_waktu_input).format("H:mm:ss")}</td>
                                        <td scope="col">
                                            <a href="#" data-id="${item.id_strike_list}" data-berat="${item.berat}" data-lapak="${items.id_penentuan_lapak}" class="badge bg-primary btn-edit-strike" id="btn-edit-strike">Edit</a>
                                            <a href="#" data-id="${item.id_strike_list}" class="badge bg-danger btn-hapus-strike" id="btn-hapus-strike">Hapus</a>
                                        </td>
                                    </tr>
                                `;
                            });
                        }
                    });
                    $('#table-strike-list tbody').empty().append(table_html);
                }

                $(document).on('click', '.btn-hapus-strike', function(e){
                    e.preventDefault();
                    var id = $(this).data('id');
                    var token = $("meta[name='csrf-token']").attr("content");

                    alertConfirm('Apakah anda yakin ingin menghapus data ini?', 'warning').then((
                        result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                            url: "{{ route('destroy.strike.list') }}",
                            method: "POST",
                            dataType: "JSON",
                            data: {
                                'id': id,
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
                                            "{{ route('show.event', '') }}" +
                                            "/" + idEvent + '?page=' + isPage;
                                        } else {
                                            window.location.href =
                                            "{{ route('show.event', '') }}" +
                                            "/" + idEvent + '?page=' + isPage;
                                        }
                                        $('#basic-modal').modal('hide');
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
                })

                $(document).on('click', '.btn-edit-strike', function(e){
                    e.preventDefault();
                    var id = $(this).data('id');
                    var berat = $(this).data('berat');
                    var lapak = $(this).data('lapak');

                    $('.lapak').each(function() {
                        $(this).prop('checked', false);
                        $(this).attr('disabled', true);
                        if (lapak == $(this).val()) {
                            $(this).prop('checked', true);
                            $(this).attr('disabled', false);
                        }
                    })

                    $('#jumlah_berat').val(berat);
                    $('#id_strike_list').val(id);

                    $('#btn-show-berat').removeClass('d-none');
                    $('#btn-show-berat').addClass('d-block');
                    $('#btn-add-form-jumlah-berat').removeClass('d-block');
                    $('#btn-add-form-jumlah-berat').addClass('d-none');
                    $('#basic-modal').find('.add-form-jumlah-berat').empty();
                });

                $('#btn-simpan-modal').data('is-table', table);
                $('#btn-simpan-modal').data('is-tipe', member.tipe);
                $('#btn-simpan-modal').data('is-member', member);

                table.on('datatable.page', function(page) {
                    $('#table-strike-list tbody tr td').addClass('text-center');
                });

            }

            $(document).on('click', '.acr-btn-show-detail', function(e){
                e.preventDefault();
                let bodyAccordion = $('#flush-collapseOne').hasClass('d-none');
                if (bodyAccordion) {
                    $('#flush-collapseOne').removeClass('d-none');
                    $('#flush-collapseOne').addClass('d-block');
                } else {
                    $('#flush-collapseOne').removeClass('d-block');
                    $('#flush-collapseOne').addClass('d-none');
                }
            });

            $(document).on('click', '.list-lapak', function(e){

                e.preventDefault();
                $('#defaultSize').modal('show');
                $('#defaultSize').find('.btn-accept-default-modal').addClass('d-none');
                $('#defaultSize').find('.btn-accept-default-modal').removeClass('d-block');
                $('#defaultSize').find('.btn-close-default-modal').text('Keluar');
                $('#defaultSize').find('.modal-title').text('Lapak Tim');

                var member = $(this).data('member');

                var lapak = [];
                var html = '';
                html += `
                    <div class="card border mt-0 mb-0">
                        <ul class="list-group list-group-flush">`;

                for (let index = 1; index <= member.jumlah_kelompok; index++){
                    lapak = [];
                    member.get_lis_no_lapak.forEach((item, key) => {
                        if (item.no_kelompok === index) {
                            lapak.push(item.no_lapak);
                        }
                    });
                    lapak.sort();
                    html += `
                        <li class="list-group-item">
                            Tim ${index} : ${lapak.length > 1 ? lapak.join(', ') : lapak}
                        </li>
                    `;
                }

                html += `
                        </ul>
                    </div>
                `;
                $('#defaultSize').find('.modal-body').empty().append(html);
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

            $(document).on('click', '.btn-show-berat', function(e){
                e.preventDefault();
                $(this).addClass('d-none');
                $(this).removeClass('d-block');
                $('#btn-add-form-jumlah-berat').addClass('d-block');
                $('#btn-add-form-jumlah-berat').removeClass('d-none');
                $('#id_strike_list').val('');
                $('#jumlah_berat').val('');
                var memberTipe = $(this).data('memberTipe');

                if (memberTipe == 2) {
                    $('.lapak').each(function() {
                        $(this).prop('checked', false);
                        $(this).attr('disabled', false);
                    })
                }
                $('#basic-modal').find('.add-form-jumlah-berat').empty();
            })

            $(document).on('click', '.btn-hapus-peserta', function(e){
                e.preventDefault();
                var id = $(this).data('id');
                var token = $("meta[name='csrf-token']").attr("content");
                alertConfirm('Apakah anda yakin ingin menghapus member ini?', 'warning').then((
                        result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route('destroy.daftar.member') }}",
                                method: "POST",
                                dataType: "JSON",
                                data: {
                                    'id': id,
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
                                                    "{{ route('show.event', '') }}" +
                                                    "/" + idEvent + '?page=' + isPage;
                                            } else {
                                                window.location.href =
                                                    "{{ route('show.event', '') }}" +
                                                    "/" + idEvent + '?page=' + isPage;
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
            })

            // Edit Tanpa Peserta functionality
            $(document).on('click', '.btn-edit-tanpa-peserta', function(e) {
                e.preventDefault();
                var pendaftaranData = $(this).data('pendaftaran');
                var eventData = $(this).data('event');
                console.log('Pendaftaran Data:', pendaftaranData);

                // Create the edit popup with member search
                Swal.fire({
                    title: 'Edit Pendaftaran Tanpa Peserta',
                    html: `
                        <div class="form-group text-start mb-3">
                            <label for="id_member_edit_tanpa_peserta" class="form-label">ID Member/No Telepon/Nama Member*</label>
                            <select class="form-select w-100" id="id_member_edit_tanpa_peserta" name="id_member_edit_tanpa_peserta" required>
                                <option value="">Pilih Member...</option>
                            </select>
                            <div class="form-text">Cari berdasarkan ID Member, No Telepon, atau Nama Member (tidak boleh VIP)</div>
                        </div>
                        <div class="form-group text-start mb-3">
                            <label class="form-label">Nomor Lapak:</label>
                            <div id="lapak-numbers-display" class="form-control bg-light">
                                ${pendaftaranData.get_lis_no_lapak.map(lapak => lapak.no_lapak).join(', ')}
                            </div>
                        </div>
                        <input type="hidden" id="selected-member-id-tanpa-peserta" value="">
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Update',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#dc3545',
                    width: '600px',
                    didOpen: () => {
                        // Initialize Select2 for member search
                        $('#id_member_edit_tanpa_peserta').select2({
                            placeholder: "ID Member/No Telepon/Nama Member",
                            allowClear: true,
                            dropdownParent: $('.swal2-popup'),
                            width: '100%',
                            ajax: {
                                url: "{{ route('cari.peserta') }}",
                                method: "POST",
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    return {
                                        id_member: params.term,
                                        _token: $("meta[name='csrf-token']").attr("content")
                                    };
                                },
                                processResults: function(data) {
                                    return {
                                        results: $.map(data.data, function(item) {
                                            // Allow all members for tanpa peserta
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
                            // Member selected, no auto-fill needed
                        });
                    },
                    preConfirm: () => {
                        const idMember = document.getElementById('id_member_edit_tanpa_peserta').value;

                        if (!idMember) {
                            Swal.showValidationMessage('Pilih member terlebih dahulu');
                            return false;
                        }

                        // Get id_event from eventData or pendaftaranData
                        var idEvent = null;
                        if (eventData && eventData.id_perlombaan) {
                            idEvent = eventData.id_perlombaan;
                        } else if (pendaftaranData && pendaftaranData.id_perlombaan) {
                            idEvent = pendaftaranData.id_perlombaan;
                        }

                        console.log('PreConfirm - Debug Values:');
                        console.log('ID Event from eventData:', eventData ? eventData.id_perlombaan : 'not found');
                        console.log('ID Event from pendaftaranData:', pendaftaranData ? pendaftaranData.id_perlombaan : 'not found');
                        console.log('Final ID Event:', idEvent);
                        console.log('ID Pendaftaran:', pendaftaranData ? pendaftaranData.id_pendaftaran_perlombaan : 'not found');
                        console.log('Jumlah Stik Pancing:', pendaftaranData ? pendaftaranData.jumlah_stik_pancing : 'not found');

                        return {
                            id_pendaftaran: pendaftaranData.id_pendaftaran_perlombaan,
                            id_event: idEvent,
                            id_member: idMember,
                            jumlah_anggota: pendaftaranData.jumlah_stik_pancing || 1,
                            tanggal_pendaftaran: pendaftaranData.tanggal_pendaftaran || new Date().toISOString().split('T')[0],
                            status_pendaftaran: pendaftaranData.status_pendaftaran || 1
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        // idMember di sini adalah ID member LAMA (tanpa peserta)
                        // result.value.id_member adalah ID member BARU yang dipilih
                        updateTanpaPeserta(result.value, pendaftaranData.id_member);
                    } else if (result.isDismissed) {
                        // Clear data when modal is dismissed/cancelled
                        clearUpdateTanpaPesertaData();
                        console.log('Edit Tanpa Peserta modal cancelled - data cleared');
                    }
                });
            });


            // Select member for tanpa peserta
            $(document).on('click', '.member-item-tanpa-peserta', function(e) {
                e.preventDefault();

                const memberId = $(this).data('id');
                const memberNama = $(this).data('nama');
                const memberTelp = $(this).data('telp');
                const memberJenis = $(this).data('jenis');

                // Set selected member
                $('#selected-member-id-tanpa-peserta').val(memberId);

                // Show selected member info
                $('#selected-member-info-tanpa-peserta').html(`
                    <div><strong>ID:</strong> ${memberId}</div>
                    <div><strong>Nama:</strong> ${memberNama}</div>
                    <div><strong>No. Telepon:</strong> ${memberTelp}</div>
                    <div><strong>Jenis:</strong> ${memberJenis}</div>
                `);

                $('#selected-member-tanpa-peserta').show();
                $('#search-results-tanpa-peserta').hide();
                $('#search-member-tanpa-peserta').val('');

                // Clear manual name input
                $('#edit-nama-peserta-manual').val('').prop('disabled', true);
            });

            // Clear selected member for tanpa peserta
            function clearSelectedMemberTanpaPeserta() {
                $('#selected-member-id-tanpa-peserta').val('');
                $('#selected-member-tanpa-peserta').hide();
                $('#edit-nama-peserta-manual').prop('disabled', false);
            }

            // Function to update tanpa peserta data
            function updateTanpaPeserta(data, oldMemberId) {
                var token = $("meta[name='csrf-token']").attr("content");

                console.log('Update Debug Info:');
                console.log('Old Member ID (to be deleted):', oldMemberId);
                console.log('New Member ID (selected):', data.id_member);

                $.ajax({
                    url: "{{ route('daftar') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'action': 'update_tanpa_peserta',
                        'id_pendaftaran': data.id_pendaftaran,
                        'id_event': data.id_event,
                        'id_member': data.id_member,
                        'id_tanpa_peserta': oldMemberId,  // ID member lama yang akan dihapus
                        'no_telepon': data.no_telepon,
                        'jumlah_anggota': data.jumlah_anggota,
                        'tanggal_pendaftaran': data.tanggal_pendaftaran,
                        'status_pendaftaran': data.status_pendaftaran,
                        '_token': token
                    },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Updating...',
                            text: 'Sedang memperbarui data peserta',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            // Clear all form data and selected values
                            clearUpdateTanpaPesertaData();

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating tanpa peserta:', error);
                        console.error('Response:', xhr.responseText);

                        // Clear data even on error to prevent stale data
                        clearUpdateTanpaPesertaData();

                        let errorMessage = 'Terjadi kesalahan saat memperbarui data';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: errorMessage,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }

            // Function to clear all update tanpa peserta data
            function clearUpdateTanpaPesertaData() {
                // Clear Select2 selections
                if ($('#id_member_edit_tanpa_peserta').length) {
                    $('#id_member_edit_tanpa_peserta').val(null).trigger('change');
                }

                // Clear hidden inputs
                $('#selected-member-id-tanpa-peserta').val('');

                // Clear any stored data in modal
                $('.swal2-popup').removeData();

                // Clear any temporary variables
                if (typeof window.updateTanpaPesertaData !== 'undefined') {
                    delete window.updateTanpaPesertaData;
                }

                console.log('Update Tanpa Peserta data cleared successfully');
            }

            function generateUniqueId(length = 8) {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                let result = 'BKG-';
                for (let i = 0; i < length; i++) {
                    result += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                return result + '-' + moment().format("YY");
            }

            changeFormatValue();            function changeFormatValue() {

                // format tanggal
                var tanggalInputText = $('.text-tanggal-mulai').text();
                $('.text-tanggal-mulai').text(moment(tanggalInputText).format('LL'));
                var tanggaldaftarText = $('.text-tanggal-pendaftaran');
                for (var key of Object.keys(tanggaldaftarText)) {
                    var date = new Date(tanggaldaftarText[key].data);
                    if (date != 'Invalid Date') {
                        tanggaldaftarText[key].innerText = moment(date).format('DD-MM-YYYY');
                    }
                }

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

            $(document).on('keypress', '.jumlah_berat_add', function(e) {
                var charCode = (e.which) ? e.which : e.keyCode;
                const submitButton = $(document).find('#btn-simpan-modal');
                if (charCode === 13) {
                    e.preventDefault();
                    submitButton.click();
                }
            });

            $(document).keypress('#btn-accept-extra-lg-modal', function(event){
                if ($('#xlarge-modal').hasClass('show')) {
                    var keycode = (event.keyCode ? event.keyCode : event.which);
                    const submitButton = $(this).find('#btn-accept-extra-lg-modal');
                    if(keycode == '13'){
                        event.preventDefault();
                        submitButton.click();
                    }
                }
            });

        });
    </script>
@endsection
