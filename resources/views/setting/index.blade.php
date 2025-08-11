@extends('layout.main')
@section('title', 'Setting')
@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Setting</h3>
                    <p class="text-subtitle text-muted">Halaman Setting</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Setting</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header card-header-form-setting">
                <div class="d-flex bd-highlight">
                    <h4 class="card-title me-auto p-2 bd-highlight">Setting</h4>
                </div>
            </div>
            <div class="card-body card-body-form-setting">
                <form id="form-input">
                    <div class="form-group">
                        <label for="name">Nama*</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $auth->name }}" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username*</label>
                        <input type="text" class="form-control" id="username" name="username" value="{{ $auth->username }}" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password*</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="konfirm-pass">Konfirmasi Password*</label>
                        <input type="password" class="form-control" id="konfirmPass" name="konfirmPass" required>
                    </div>
                    <div class="float-end">
                        <button type="button" data-id="{{ $auth->id }}" class="btn btn-success" id="btn-simpan">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script>

        $(document).ready(function(e){

            var reqValiation = {
                'id': 'form-input',
                'rules': {
                    name: {
                        required: true,
                    },
                    username: {
                        required: true,
                    },
                    password: {
                        required: true,
                    },
                    konfirmPass: {
                        required: true,
                        equalTo: "#password"
                    },
                },
                'messages': {
                    name: {
                        required: 'Nama harus diisi',
                    },
                    username: {
                        required: 'Username harus diisi',
                    },
                    password: {
                        required: 'Password harus diisi',
                    },
                    konfirmPass: {
                        required: 'Konfirmasi Password harus diisi',
                        equalTo: 'Konfirmasi Password tidak sama dengan Password'
                    },
                }
            };

            Validation(reqValiation);

            $(document).on('click', '#btn-simpan', function(e){
                e.preventDefault();
                $(this).submit();
                var id = $(this).data('id');
                var name = $('#name').val();
                var username = $('#username').val();
                var password = $('#password').val();
                let token = $("meta[name='csrf-token']").attr("content");
                select2Validate();
                var form = $('#form-input').valid();
                if (!form) {
                    return false;
                }

                var fmData = new FormData();
                fmData.append('id', id);
                fmData.append('nama', name);
                fmData.append('username', username);
                fmData.append('password', password);
                fmData.append('_token', token);

                $.ajax({
                    url: "{{ route('setting.update.user') }}",
                    method: "POST",
                    dataType: "JSON",
                    data: fmData,
                    contentType: false,
                    processData: false,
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
                        } else {
                            alertWarning(data.message);
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                })

            });
        })
    </script>
@endsection
