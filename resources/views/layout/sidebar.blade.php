<div class="sidebar-menu">
    <ul class="menu">
        <li class="sidebar-title">Menu</li>

        <li class="sidebar-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
            <a href="{{ route('dashboard.index') }}"
                class='sidebar-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}'>
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->routeIs('daftar.peserta') ? 'active' : '' }}">
            <a href="{{ route('daftar.peserta') }}"
                class='sidebar-link {{ request()->routeIs('daftar.peserta') ? 'active' : '' }}'>
                <i class="bi bi-people-fill"></i>
                <span>Daftar Peserta</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->routeIs('daftar.petugas') ? 'active' : '' }}">
            <a href="{{ route('daftar.petugas') }}"
                class='sidebar-link {{ request()->routeIs('daftar.petugas') ? 'active' : '' }}'>
                <i class="bi bi-person-lines-fill"></i>
                <span>Pengurus PFC</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->routeIs('daftar.event') ? 'active' : '' }}">
            <a href="{{ route('daftar.event') }}"
                class='sidebar-link {{ request()->routeIs('daftar.event') ? 'active' : '' }}'>
                <i class="bi bi-calendar-event"></i>
                <span>Event/Lomba</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->routeIs('strike.list') ? 'active' : '' }}">
            <a href="{{ route('strike.list') }}"
                class='sidebar-link {{ request()->routeIs('strike.list') ? 'active' : '' }}'>
                <i class="bi bi-view-list"></i>
                <span>Strike List</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->routeIs('strike.leaderboard') ? 'active' : '' }}">
            <a href="{{ route('strike.leaderboard') }}"
                class='sidebar-link {{ request()->routeIs('strike.leaderboard') ? 'active' : '' }}'>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-clipboard2-data" viewBox="0 0 16 16">
                    <path
                        d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z" />
                    <path
                        d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z" />
                    <path
                        d="M10 7a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0zm-6 4a1 1 0 1 1 2 0v1a1 1 0 1 1-2 0zm4-3a1 1 0 0 0-1 1v3a1 1 0 1 0 2 0V9a1 1 0 0 0-1-1" />
                </svg>
                <span>Strike Leaderboard</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->routeIs('lapak.setting') ? 'active' : '' }}">
            <a href="{{ route('lapak.setting') }}"
                class='sidebar-link {{ request()->routeIs('lapak.setting') ? 'active' : '' }}'>
                <i class="bi bi-grid-3x3-gap-fill"></i>
                <span>Setting Lapak</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->routeIs('setting.user') ? 'active' : '' }}">
            <a href="{{ route('setting.user') }}"
                class='sidebar-link {{ request()->routeIs('setting.user') ? 'active' : '' }}'>
                <i class="bi bi-gear-fill"></i>
                <span>Setting</span>
            </a>
        </li>

        {{-- <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-stack"></i>
                <span>Components</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="component-alert.html">Alert</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-badge.html">Badge</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-breadcrumb.html">Breadcrumb</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-button.html">Button</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-card.html">Card</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-carousel.html">Carousel</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-dropdown.html">Dropdown</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-list-group.html">List Group</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-modal.html">Modal</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-navs.html">Navs</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-pagination.html">Pagination</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-progress.html">Progress</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-spinner.html">Spinner</a>
                </li>
                <li class="submenu-item ">
                    <a href="component-tooltip.html">Tooltip</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-collection-fill"></i>
                <span>Extra Components</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="extra-component-avatar.html">Avatar</a>
                </li>
                <li class="submenu-item ">
                    <a href="extra-component-sweetalert.html">Sweet Alert</a>
                </li>
                <li class="submenu-item ">
                    <a href="extra-component-toastify.html">Toastify</a>
                </li>
                <li class="submenu-item ">
                    <a href="extra-component-rating.html">Rating</a>
                </li>
                <li class="submenu-item ">
                    <a href="extra-component-divider.html">Divider</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Layouts</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="layout-default.html">Default Layout</a>
                </li>
                <li class="submenu-item ">
                    <a href="layout-vertical-1-column.html">1 Column</a>
                </li>
                <li class="submenu-item ">
                    <a href="layout-vertical-navbar.html">Vertical with Navbar</a>
                </li>
                <li class="submenu-item ">
                    <a href="layout-horizontal.html">Horizontal Menu</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-title">Forms &amp; Tables</li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-hexagon-fill"></i>
                <span>Form Elements</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="form-element-input.html">Input</a>
                </li>
                <li class="submenu-item ">
                    <a href="form-element-input-group.html">Input Group</a>
                </li>
                <li class="submenu-item ">
                    <a href="form-element-select.html">Select</a>
                </li>
                <li class="submenu-item ">
                    <a href="form-element-radio.html">Radio</a>
                </li>
                <li class="submenu-item ">
                    <a href="form-element-checkbox.html">Checkbox</a>
                </li>
                <li class="submenu-item ">
                    <a href="form-element-textarea.html">Textarea</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item  ">
            <a href="form-layout.html" class='sidebar-link'>
                <i class="bi bi-file-earmark-medical-fill"></i>
                <span>Form Layout</span>
            </a>
        </li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-pen-fill"></i>
                <span>Form Editor</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="form-editor-quill.html">Quill</a>
                </li>
                <li class="submenu-item ">
                    <a href="form-editor-ckeditor.html">CKEditor</a>
                </li>
                <li class="submenu-item ">
                    <a href="form-editor-summernote.html">Summernote</a>
                </li>
                <li class="submenu-item ">
                    <a href="form-editor-tinymce.html">TinyMCE</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item  ">
            <a href="table.html" class='sidebar-link'>
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Table</span>
            </a>
        </li>

        <li class="sidebar-item  ">
            <a href="table-datatable.html" class='sidebar-link'>
                <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                <span>Datatable</span>
            </a>
        </li>

        <li class="sidebar-title">Extra UI</li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-pentagon-fill"></i>
                <span>Widgets</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="ui-widgets-chatbox.html">Chatbox</a>
                </li>
                <li class="submenu-item ">
                    <a href="ui-widgets-pricing.html">Pricing</a>
                </li>
                <li class="submenu-item ">
                    <a href="ui-widgets-todolist.html">To-do List</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-egg-fill"></i>
                <span>Icons</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="ui-icons-bootstrap-icons.html">Bootstrap Icons </a>
                </li>
                <li class="submenu-item ">
                    <a href="ui-icons-fontawesome.html">Fontawesome</a>
                </li>
                <li class="submenu-item ">
                    <a href="ui-icons-dripicons.html">Dripicons</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-bar-chart-fill"></i>
                <span>Charts</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="ui-chart-chartjs.html">ChartJS</a>
                </li>
                <li class="submenu-item ">
                    <a href="ui-chart-apexcharts.html">Apexcharts</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item  ">
            <a href="ui-file-uploader.html" class='sidebar-link'>
                <i class="bi bi-cloud-arrow-up-fill"></i>
                <span>File Uploader</span>
            </a>
        </li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-map-fill"></i>
                <span>Maps</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="ui-map-google-map.html">Google Map</a>
                </li>
                <li class="submenu-item ">
                    <a href="ui-map-jsvectormap.html">JS Vector Map</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-title">Pages</li>

        <li class="sidebar-item  ">
            <a href="application-email.html" class='sidebar-link'>
                <i class="bi bi-envelope-fill"></i>
                <span>Email Application</span>
            </a>
        </li>

        <li class="sidebar-item  ">
            <a href="application-chat.html" class='sidebar-link'>
                <i class="bi bi-chat-dots-fill"></i>
                <span>Chat Application</span>
            </a>
        </li>

        <li class="sidebar-item  ">
            <a href="application-gallery.html" class='sidebar-link'>
                <i class="bi bi-image-fill"></i>
                <span>Photo Gallery</span>
            </a>
        </li>

        <li class="sidebar-item  ">
            <a href="application-checkout.html" class='sidebar-link'>
                <i class="bi bi-basket-fill"></i>
                <span>Checkout Page</span>
            </a>
        </li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-person-badge-fill"></i>
                <span>Authentication</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="auth-login.html">Login</a>
                </li>
                <li class="submenu-item ">
                    <a href="auth-register.html">Register</a>
                </li>
                <li class="submenu-item ">
                    <a href="auth-forgot-password.html">Forgot Password</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item  has-sub">
            <a href="#" class='sidebar-link'>
                <i class="bi bi-x-octagon-fill"></i>
                <span>Errors</span>
            </a>
            <ul class="submenu ">
                <li class="submenu-item ">
                    <a href="error-403.html">403</a>
                </li>
                <li class="submenu-item ">
                    <a href="error-404.html">404</a>
                </li>
                <li class="submenu-item ">
                    <a href="error-500.html">500</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-title">Raise Support</li>

        <li class="sidebar-item  ">
            <a href="https://zuramai.github.io/mazer/docs" class='sidebar-link'>
                <i class="bi bi-life-preserver"></i>
                <span>Documentation</span>
            </a>
        </li>

        <li class="sidebar-item  ">
            <a href="https://github.com/zuramai/mazer/blob/main/CONTRIBUTING.md" class='sidebar-link'>
                <i class="bi bi-puzzle"></i>
                <span>Contribute</span>
            </a>
        </li>

        <li class="sidebar-item  ">
            <a href="https://github.com/zuramai/mazer#donate" class='sidebar-link'>
                <i class="bi bi-cash"></i>
                <span>Donate</span>
            </a>
        </li> --}}

        <li class="sidebar-item">
            <a href="#" class='sidebar-link logout'>
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>
</div>
