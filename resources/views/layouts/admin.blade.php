<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir App</title>

    <!-- SB ADMIN CSS -->
    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
.sidebar .nav-item .nav-link{
    padding: 14px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar .nav-item .nav-link i{
    width: 20px;
    text-align: center;
}

.sidebar-heading{
    margin-top: 15px;
    font-size: 12px;
    font-weight: 700;
    color: rgba(255,255,255,.45) !important;
}

.collapse-inner{
    background: transparent !important;
    padding-left: 20px;
}

.collapse-inner .collapse-item{
    color: rgba(255,255,255,.75);
    border-radius: 12px;
    margin-bottom: 8px;
    padding: 10px 16px;
    transition: .2s;
}

.collapse-inner .collapse-item:hover{
    background: rgba(255,255,255,.12);
    color: white;
}

.collapse-inner .collapse-item.active{
    background: rgba(255,255,255,.18);
    color: white;
    font-weight: 600;
}

.sidebar hr{
    border-color: rgba(255,255,255,.15);
}
</style>

<style>
.nav-item.active > .nav-link{
    font-weight: 700;
}

.sidebar .collapse{
    margin-top: -5px;
}

.sidebar .collapse-inner{
    margin-left: 10px;
}

.sidebar .collapse-item{
    font-size: 14px;
}

.sidebar .nav-link span{
    font-size: 15px;
}

#sidebarToggle{
    background: rgba(255,255,255,.15);
}

#sidebarToggle:hover{
    background: rgba(255,255,255,.25);
}

.sidebar-arrow{
    font-size: 12px;
    opacity: .7;
    transition: .2s ease;
}

.nav-link[aria-expanded="true"] .sidebar-arrow{
    transform: rotate(90deg);
}

.collapse-inner .collapse-item.active{
    background: #1cc88a !important;
    color: white !important;
    font-weight: 700;
    border-radius: 12px;
}

.collapse-inner .collapse-item.active:hover{
    background: #17a673 !important;
}

/* ===== SIDEBAR FIXED ===== */
.sidebar{
    position: fixed !important;
    top: 0;
    left: 0;
    height: 100vh;
    width: 224px !important;
    overflow-y: auto;
    z-index: 100;
}

/* ===== CONTENT MENYESUAIKAN SIDEBAR ===== */
#content-wrapper{
    margin-left: 224px;
    min-height: 100vh;
    overflow-x: hidden;
}

/* ===== TOPBAR FULL WIDTH ===== */
.topbar{
    position: sticky;
    top: 0;
    z-index: 100;
}

/* ===== AGAR CONTAINER TIDAK NEMPEL ===== */
.container-fluid{
    padding-left: 25px;
    padding-right: 25px;
}

/* ===== RESPONSIVE MOBILE ===== */
@media(max-width:768px){

    .sidebar{
        left: -224px;
    }

    .sidebar.toggled{
        left: 0;
    }

    #content-wrapper{
        margin-left: 0 !important;
        width: 100% !important;
    }
}

/* DESKTOP */
@media(min-width:769px){

    .sidebar{
        position: fixed !important;
        top: 0;
        left: 0;
        height: 100vh;
        width: 224px !important;
        overflow-y: auto;
        z-index: 100;
    }

    #content-wrapper{
        margin-left: 224px;
        min-height: 100vh;
        overflow-x: hidden;
    }

}
</style>

</head>

<body id="page-top">

<div id="wrapper">

    <!-- SIDEBAR -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion d-flex flex-column"
    id="accordionSidebar">

        <!-- BRAND -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/redirect">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-cash-register"></i>
            </div>
            <div class="sidebar-brand-text mx-3">Kasir App</div>
        </a>

        @if(Auth::check() && Auth::user()->role == 'admin')
        <!-- DASHBOARD -->
        <li class="nav-item {{ Request::is('dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="/dashboard">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- PRODUK -->
        <li class="nav-item {{ Request::is('produk*') ? 'active' : '' }}">
            <a class="nav-link" href="/produk">
                <i class="fas fa-fw fa-box"></i>
                <span>Produk</span>
            </a>
        </li>
        @endif

        <!-- KASIR -->
        <li class="nav-item {{ Request::is('kasir*') ? 'active' : '' }}">
            <a class="nav-link" href="/kasir">
                <i class="fas fa-fw fa-shopping-cart"></i>
                <span>Kasir (POS)</span>
            </a>
        </li>

        <!-- TRANSACTION CENTER -->
        <li class="nav-item">
            <a class="nav-link {{ Request::is('riwayat*') || Request::is('transaksi*') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseRiwayat" aria-expanded="{{ Request::is('riwayat*') || Request::is('transaksi*') ? 'true' : 'false' }}" aria-controls="collapseRiwayat">
                <i class="fas fa-fw fa-receipt"></i>
                <span class="d-flex justify-content-between align-items-center w-100">
                    Transaksi Center
                    <i class="fas fa-chevron-right small sidebar-arrow"></i>
                </span>
            </a>
            <div id="collapseRiwayat" class="collapse {{ Request::is('riwayat*') || Request::is('transaksi*') ? 'show' : '' }}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="collapse-inner rounded py-2">
                    <a class="collapse-item {{ !request()->has('filter') && Request::is('riwayat') ? 'active' : '' }}" href="/riwayat">Semua</a>
                    <a class="collapse-item {{ request('filter') == 'mingguan' ? 'active' : '' }}" href="/riwayat?filter=mingguan">Mingguan</a>
                    <a class="collapse-item {{ request('filter') == 'bulanan' ? 'active' : '' }}" href="/riwayat?filter=bulanan">Bulanan</a>
                    <a class="collapse-item {{ request('filter') == 'tahunan' ? 'active' : '' }}" href="/riwayat?filter=tahunan">Tahunan</a>
                </div>
            </div>
        </li>

        <div class="mt-auto">

    <hr class="sidebar-divider d-none d-md-block">

    <!-- LOGOUT -->
    <li class="nav-item">
        <a class="nav-link"
           href="#"
           data-toggle="modal"
           data-target="#logoutModal">

            <i class="fas fa-fw fa-sign-out-alt text-white-50"></i>
            <span>Logout</span>

        </a>
    </li>
</div>

    </ul>

    <!-- CONTENT -->
    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

            <!-- TOPBAR -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">

                <!-- Sidebar Toggle (Topbar) -->
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <h4 class="mb-0 text-gray-800 d-none d-sm-inline-block">
                    Kasir Management
                </h4>

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ml-auto">

                    <div class="topbar-divider d-none d-sm-block"></div>

                    @if(Auth::check())
                    <!-- Nav Item - User Information -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</span>
                            <img class="img-profile rounded-circle" src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_profile.svg" width="32" height="32">
                        </a>
                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="/profile">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>
                    @endif

                </ul>

            </nav>

            <div class="container-fluid">
                @yield('content')
            </div>

        </div>

    </div>

</div>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Yakin ingin keluar?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Pilih "Logout" di bawah jika Anda ingin mengakhiri sesi saat ini.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SB ADMIN JS -->
<script src="{{ asset('sbadmin/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('sbadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('sbadmin/js/sb-admin-2.min.js') }}"></script>

</body>
</html>