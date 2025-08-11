<body>
    <div id="app">
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo mx-auto">
                            <a href="index.html">
                                <img src="{{ asset('public/assets/images/logo/logo_01.png') }}" alt="Logo" srcset=""
                                    style="height: 5.2rem;" class="mx-auto">
                            </a>
                            <span class="label-name-app">{{ config('app.name') }}</span>
                        </div>
                        <div class="toggler">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i
                                    class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>

                {{-- sidebar-menu --}}
                @include('layout.sidebar')
                {{-- end sidebar --}}
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>

            </div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            {{-- content --}}
            @yield('content')
            {{-- end content --}}

            {{-- footer --}}
            @include('layout.footer.footer')
            {{-- end footer --}}
        </div>
    </div>
</body>
