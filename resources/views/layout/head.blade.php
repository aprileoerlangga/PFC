<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Petro Fishing Club')</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('public/assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/simple-datatables/style.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/summernote/summernote-lite.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendors/choices.js/choices.min.css') }}" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet" />
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css"> --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css"> --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.bootstrap5.css">
</head>
<style>

    .dataTable-input {
        padding: 6px 12px;
        width: 100%;
    }

    .dataTable-top>div:last-child,
    .dataTable-bottom>div:last-child {
        float: right;
        width: 30%;
    }

    /* select 2 style css */
    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #dce7f1;
        border-radius: 4px;
        height: 40px;
    }

    .select2-container {
        box-sizing: border-box;
        display: inline-block;
        margin: 0;
        position: relative;
        vertical-align: middle;
        width: 100% !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #8d939a transparent transparent transparent;
        border-style: solid;
        border-width: 5px 4px 0 4px;
        height: 0;
        left: 50%;
        margin-left: -4px;
        margin-top: -2px;
        position: absolute;
        top: 73%;
        width: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #6d757d;
        line-height: 28px;
        margin-top: 4px;
    }

    .select2-container--default .select2-selection--single .select2-selection__clear {
        position: relative;
        cursor: pointer;
        float: right;
        font-weight: bold;
        height: 26px;
        margin-right: 20px;
        padding-right: 0px;
        top: 7px !important;
        color: #8d939b;
    }

    .select2-container.error {
        border: 1px solid red !important;
        border-radius: 5px !important;
    }

    .select2-container.valid {
        border: 1px solid #198754 !important;
        border-radius: 5px !important;
    }

    /* App name under logo in sidebar: keep consistent across pages */
    .sidebar-header .logo { position: relative; text-align: center; }
    .label-name-app {
        display: block;
        position: static; /* avoid absolute jumps between pages */
    margin-top: .3rem;
        font-weight: 700;
        font-size: 16px !important;
        color: #25396f;
        text-align: center;
    }

    /* Normalize sidebar icon vertical alignment */
    .sidebar-link i, .sidebar-link svg { position: relative; top: -1px; }
    .sidebar-title { font-weight: 700; }

    /* Lift the menu closer to the app name (without moving logo/app name) */
    .sidebar-wrapper .sidebar-menu { margin-top: -0.125rem; }
    .sidebar-wrapper .sidebar-title { margin-top: .1rem; margin-bottom: .4rem; }
    .sidebar-menu .menu { margin-top: 0; padding-top: 0; }
    .sidebar-wrapper .sidebar-header { padding-bottom: .1rem; }

    /* Active state styling similar to screenshot */
    .sidebar-item.active > .sidebar-link {
        background: #435ebe;
        color: #fff !important;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgba(67, 94, 190, .3);
    }
    .sidebar-item.active > .sidebar-link i,
    .sidebar-item.active > .sidebar-link svg,
    .sidebar-item.active > .sidebar-link span { color: #fff !important; fill: #fff; }

    #table1-lapak {
        border-style: solid;
        border-color: #dce7f1;
        border-width: 2px
    }

    #table1-lapak td {
        border-style: solid;
        border-color: #dce7f1;
        border-width: 1px;
        padding: 3px;
    }

    .CellWithComment {
        position: relative;
    }

    .CellComment {
        display: none;
        position: absolute;
        z-index: 100;
        border: 1px;
        background-color: white;
        border-style: solid;
        border-width: 1px;
        border-color: #dce7f1;
        padding: 3px;
        color: #607080;
        top: 20px;
        left: 20px;
        width: 250px;
        border-radius: 10px;
    }

    .CellWithComment:hover span.CellComment {
        display: block;
    }

    .btn-random {
        display: inline-flex;
        border: none;
        background: #1c1c1c;
        color: #fff;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        font-family: inherit;
        font-weight: 400;
        font-size: 1rem;
        /* cursor: pointer; */
        outline: none;

        &:focus {
            box-shadow: 0 0 0 4px rgba(#1c1c1c, .2);
        }
    }

    .div-random {
        text-align: center;
        font-size: 8vw;
        .number-random {
            display: block;
            line-height: 2;
            font-weight: 700;
            margin-bottom: -4rem;
        }
    }

    table.dataTable.no-footer {
        border-bottom: 0px solid rgba(0, 0, 0, 0);
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        box-sizing: border-box;
        display: inline-block;
        min-width: 1.5em;
        padding: 6px 12px;
        margin-left: 2px;
        text-align: center;
        text-decoration: none !important;
        cursor: pointer;
        color: inherit !important;
        border: 1px solid transparent;
        border-radius: 2px;
        background: transparent;
        padding: 6px 12px !important;
        color: #fff !important;
        background-color: #435ebe;
        border-color: #435ebe;
        box-shadow: 0 2px 5px rgba(67, 94, 190, .3);
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        box-sizing: border-box;
        display: inline-block;
        min-width: 1.5em;
        padding: 6px 12px;
        margin-left: 2px;
        text-align: center;
        text-decoration: none !important;
        cursor: pointer;
        color: inherit !important;
        border: none !important;
        border-radius: 2px;
        background: transparent;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      border: none;
      background: #435ebe;
      color: white !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background-color: #435ebe !important;
        color: white !important;
        border: 0px solid rgba(0, 0, 0, 0);
        background-color: rgba(0, 0, 0, 0);
    }

</style>
