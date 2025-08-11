@extends('layout.main')
@section('title', 'Data Pengurus PFC')
@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Data Pengurus PFC</h3>
                    <p class="text-subtitle text-muted">Halaman data pengurus pfc</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Data Pengurus PFC</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex bd-highlight">
                    <h4 class="card-title me-auto p-2 bd-highlight">Data Pengurus PFC</h4>
                    <button class="btn btn-success p-2 bd-highlight btn-tambah-petugas"><span class="fa-fw select-all fas"></span> Tambah Data</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>Created At</th>
                                <th>ID Pengurus PFC</th>
                                <th>Nama</th>
                                <th class="text-start">No Telepon</th>
                                <th>Tanggal Input</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('modal.modal-clasik')
@endsection
@section('script')
    <script>
        $(document).ready(function() {

            var idPetugas = '';
            var namaPetugas = '';
            var noTelpon = '';
            var tanggalInput = '';
            let token = $("meta[name='csrf-token']").attr("content");

            $('#table1').DataTable({
                language: languageDataTables.language,
                processing: true,
                serverSide: true,
                destroy: true,
                searchDelay: 1000,
                scrollX: true,
                ajax: {
                    url: "{{ route('daftar.petugas') }}",
                    type: 'GET',
                    dataType: "json",
                    data: {
                        '_token' : token
                    }
                },
                columns: [
                    { data: 'created_at'},
                    { data: 'id_member' },
                    { data: 'nama_member' },
                    { 
                      data: 'no_telpon',
                      className: 'text-start',
                    },
                    { data: 'row.tanggal_input' },
                    { 
                        data: 'row.status',
                        orderable: false,
                        searchable: false,
                    },
                    { 
                        data: 'row.aksi',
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
                ]
            });

            $('#basic-modal').find('.modal-title').text('Tambah Pengurus PFC');
            $('.btn-tambah-petugas').click(function(e) {
                e.preventDefault();
                $('#basic-modal').modal('show');
                $('#basic-modal').find('.modal-title').text('Tambah Pengurus PFC');
                var request = {};
                request.jenis = 'tambah';
                formInputPetugas(request);
                var formatTanggal = moment().format('YYYY-MM-DD');
                $('#tanggal_input').val(formatTanggal);
            })

            $(document).on('click', '.btn-edit-petugas', function(e) {
                e.preventDefault();
                $('#basic-modal').modal('show');
                $('#basic-modal').find('.modal-title').text('Edit Pengurus PFC');
                var request = {};
                var petugas = $(this).data('petugas');
                var formatTanggal = moment(petugas.tanggal_input).format('YYYY-MM-DD');
                request.jenis = 'edit';
                formInputPetugas(request);
                $('#id_petugas').val(petugas.id_member);
                $('#nama_petugas').val(petugas.nama_member);
                $('#no_telpon').val(petugas.no_telpon);
                $('#tanggal_input').val(formatTanggal);
            })

            function formInputPetugas(request) {
                var readonly = request.jenis == 'edit' ? 'readonly' : '';
                var html = `
                    <div class="form-group">
                        <label for="id_petugas" class="${request.jenis == 'edit' ? 'd-block' : 'd-none'}">ID Petugas</label>
                        <input type="${request.jenis == 'edit' ? 'text' : 'hidden'}" class="form-control" id="id_petugas" name="id_petugas" required ${readonly}>
                    </div>
                    <div class="form-group">
                        <label for="nama_petugas">Nama Pengurus PFC*</label>
                        <input type="text" class="form-control" id="nama_petugas" name="nama_petugas" required placeholder="Nama Pengurus PFC">
                    </div>
                    <div class="form-group">
                        <label for="no_telpon">No Telepon*</label>
                        <input type="text" class="form-control" id="no_telpon" name="no_telpon" required placeholder="No Telepon">
                    </div>
                    <div class="form-group">
                        <label for="tanggal_input">Tanggal Input</label>
                        <input type="date" class="form-control" id="tanggal_input" name="tanggal_input" required placeholder="Tanggal Input" readonly>
                    </div>
                `;
                $('#basic-modal').find('.is-form-input').empty().append(html);
            }

            var reqValiation = {
                'id': 'form-input',
                'rules': {
                    nama_petugas: {
                        required: true,
                    },
                    no_telpon: {
                        required: true,
                    },
                    tanggal_input: {
                        required: true,
                    }
                },
                'messages': {
                    nama_petugas: {
                        required: 'Nama Pengurus PFC harus diisi',
                    },
                    no_telpon: {
                        required: 'No Telepon harus diisi',
                    },
                    tanggal_input: {
                        required: 'Tanggal Input harus diisi',
                    }
                }
            };

            Validation(reqValiation);

            $('.btn-simpan-modal').click(function(e) {
                e.preventDefault();
                $(this).submit();
                var modalTipe = $('#basic-modal').find('.modal-title').text();
                var is_url = modalTipe == 'Edit Pengurus PFC' ? "{{ route('update.petugas') }}" :
                    "{{ route('create.petugas') }}";
                var validation = $('#form-input').valid();
                if (!validation) {
                    return false;
                }
                let token = $("meta[name='csrf-token']").attr("content");
                noTelpon = $('#no_telpon').val();
                namaPetugas = $('#nama_petugas').val();
                tanggalInput = $('#tanggal_input').val();

                idPetugas = modalTipe == 'Edit Pengurus PFC' ? $('#id_petugas').val() : null;
                if (noTelpon && idPetugas == null) {
                    idPetugas = generateUniqueId(4);
                }

                var sendForm = new FormData();
                sendForm.append('_token', token);
                sendForm.append('id_petugas', idPetugas);
                sendForm.append('nama_petugas', namaPetugas);
                sendForm.append('no_telpon', noTelpon);
                sendForm.append('tanggal_input', tanggalInput);

                $.ajax({
                    url: is_url,
                    method: "POST",
                    dataType: "JSON",
                    data: sendForm,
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
                                        "{{ route('daftar.petugas') }}"
                                } else {
                                    window.location.href =
                                        "{{ route('daftar.petugas') }}"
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
            })

            function generateUniqueId(length = 8) {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                let result = 'PTGS-';
                for (let i = 0; i < length; i++) {
                    result += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                return result + '-' + new Date().getFullYear();
            }

            $(document).on('input', '#no_telpon', function(e) {
                const val = $(this).val().replace(/[^0-9]/g, '');
                $(this).val(val);
            });

            $(document).on('click', '#status_petugas', function(e) {
                var petugas = $(this).data('petugas');
                var status = $(this).is(':checked') ? 1 : 2;
                let token = $("meta[name='csrf-token']").attr("content");
                $.ajax({
                    url: "{{ route('update.status.petugas') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'id_petugas': petugas.id_member,
                        'status': parseInt(status),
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
                                        "{{ route('daftar.petugas') }}"
                                } else {
                                    window.location.href =
                                        "{{ route('daftar.petugas') }}"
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
            });

            $(document).on('click', '.btn-hapus-petugas', function(e) {
                var IdPetugas = $(this).data('id');
                var token = $("meta[name='csrf-token']").attr("content");
                var eventBerlangsung = $(this).data('eventBerlangsung');

                if (eventBerlangsung) {
                    alertWarning('Pengurus terdaftar dalam event yang berlangsung!');
                    return false;
                }

                alertConfirm('Apakah anda yakin ingin menghapus pengurus pfc ini?', 'warning').then((
                    result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('destroy.petugas') }}",
                            method: "POST",
                            dataType: "JSON",
                            data: {
                                'id_petugas': IdPetugas,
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
                                                "{{ route('daftar.petugas') }}"
                                        } else {
                                            window.location.href =
                                                "{{ route('daftar.petugas') }}"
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

        });
    </script>
@endsection
