@extends('layout.main')
@section('title', 'Daftar Peserta')
@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Daftar Peserta</h3>
                    <p class="text-subtitle text-muted">Halaman daftar peserta</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Daftar Peserta</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex bd-highlight">
                    <h4 class="card-title me-auto p-2 bd-highlight">Daftar Peserta</h4>
                    <button class="btn btn-success p-2 bd-highlight btn-tambah-peserta"><span class="fa-fw select-all fas"></span> Tambah Data</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table1" style="width:100%">
                        <thead>
                            <tr>
                                <th>Created At</th>
                                <th>ID Member</th>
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

            var idPeserta = '';
            var namaPeserta = '';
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
                    url: "{{ route('daftar.peserta') }}",
                    type: 'GET',
                    dataType: "json",
                    data: {
                        '_token' : token
                    }
                },
                columns: [
                    {data: 'created_at'},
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

            $('#basic-modal').find('.modal-title').text('Tambah Peserta');
            $(document).on('click', '.btn-tambah-peserta', function(e) {
                e.preventDefault();
                $('#basic-modal').modal('show');
                $('#basic-modal').find('.modal-title').text('Tambah Peserta');
                var request = {};
                request.jenis = 'tambah';
                formInputPeserta(request);
                var formatTanggal = moment().format('YYYY-MM-DD');
                $('#tanggal_input').val(formatTanggal);
            })

            $(document).on('click', '.btn-edit-peserta', function(e) {
                e.preventDefault();
                $('#basic-modal').modal('show');
                $('#basic-modal').find('.modal-title').text('Edit Peserta');
                var request = {};
                var member = $(this).data('member');
                var formatTanggal = moment(member.tanggal_input).format('YYYY-MM-DD');
                request.jenis = 'edit';
                formInputPeserta(request);
                $('#id_peserta').val(member.id_member);
                $('#nama_peserta').val(member.nama_member);
                $('#no_telpon').val(member.no_telpon);
                $('#tanggal_input').val(formatTanggal);
            })

            function formInputPeserta(request) {
                var readonly = request.jenis == 'edit' ? 'readonly' : '';
                var html = `
                    <div class="form-group">
                        <label for="id_peserta" class="${request.jenis == 'edit' ? 'd-block' : 'd-none'}">ID Peserta</label>
                        <input type="${request.jenis == 'edit' ? 'text' : 'hidden'}" class="form-control" id="id_peserta" name="id_peserta" required ${readonly}>
                    </div>
                    <div class="form-group">
                        <label for="nama_peserta">Nama Peserta*</label>
                        <input type="text" class="form-control" id="nama_peserta" name="nama_peserta" required placeholder="Nama Peserta">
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
                    nama_peserta: {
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
                    nama_peserta: {
                        required: 'Nama Peserta harus diisi',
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
                saveData();
            });

            function saveData(){
                var modalTipe = $('#basic-modal').find('.modal-title').text();
                var is_url = modalTipe == 'Edit Peserta' ? "{{ route('update.peserta') }}" :
                    "{{ route('create.peserta') }}";
                var validation = $('#form-input').valid();
                if (!validation) {
                    return false;
                }
                let token = $("meta[name='csrf-token']").attr("content");
                noTelpon = $('#no_telpon').val();
                namaPeserta = $('#nama_peserta').val();
                tanggalInput = $('#tanggal_input').val();

                idPeserta = modalTipe == 'Edit Peserta' ? $('#id_peserta').val() : null;
                if (noTelpon && idPeserta == null) {
                    idPeserta = generateUniqueId(4);
                }

                var sendForm = new FormData();
                sendForm.append('_token', token);
                sendForm.append('id_peserta', idPeserta);
                sendForm.append('nama_peserta', namaPeserta);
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
                            alertBerhasil(data.message)
                                .then(resp => {
                                    if (resp.isConfirmed) {
                                        window.location.href = "{{ route('daftar.peserta') }}";
                                    } else {
                                        window.location.href = "{{ route('daftar.peserta') }}";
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

            function generateUniqueId(length = 8) {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                let result = 'MEM-';
                for (let i = 0; i < length; i++) {
                    result += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                return result + '-' + moment().format("YY");
            }

            $(document).on('input', '#no_telpon', function(e) {
                const val = $(this).val().replace(/[^0-9]/g, '');
                $(this).val(val);
            });

            $(document).on('click', '#status_member', function(e) {
                var member = $(this).data('member');
                var status = $(this).is(':checked') ? 1 : 2;
                
                let token = $("meta[name='csrf-token']").attr("content");
                $.ajax({
                    url: "{{ route('update.status.peserta') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: {
                        'id_member': member.id_member,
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
                                        "{{ route('daftar.peserta') }}"
                                } else {
                                    window.location.href =
                                        "{{ route('daftar.peserta') }}"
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

            $(document).on('click', '.btn-hapus-peserta', function(e) {
                var IdMember = $(this).data('id');
                var token = $("meta[name='csrf-token']").attr("content");
                let isNewMessage = $(this).data('isNewMessage');

                console.log(isNewMessage);
                
                let message = 'Apakah anda yakin ingin menghapus member ini?';

                if (isNewMessage) {
                    message = "Member terdaftar didalam event yang berlangsung, Yakin Ingin Hapus?";
                }

                alertConfirm(message, 'warning').then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('destroy.peserta') }}",
                            method: "POST",
                            dataType: "JSON",
                            data: {
                                'id_member': IdMember,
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
                                                "{{ route('daftar.peserta') }}"
                                        } else {
                                            window.location.href =
                                                "{{ route('daftar.peserta') }}"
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
