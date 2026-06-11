<!DOCTYPE html>
<html>
<head>

    <title>Kasir App</title>

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

    body{
        background:#f5f6fa;
        overflow-x:hidden;
    }

    .sidebar{

        width:280px;
        min-height:100vh;
        background:#111827;
        color:white;
        position:fixed;
        left:0;
        top:0;
        padding:25px;
        display:flex;
        flex-direction:column;
    }

        .brand{

            font-size:28px;
            font-weight:bold;
            margin-bottom:20px;
        }

        .menu-link{

            display:flex;
            align-items:center;
            gap:12px;

            color:#d1d5db;
            text-decoration:none;

            padding:14px 18px;
            border-radius:14px;

            transition:all .3s ease;

            margin-bottom:8px;
        }

        .menu-link:hover{

            background:#2563eb;
            color:white;

            transform:translateX(6px);
        }

        .menu-active{

            background:#2563eb;
            color:white !important;
        }

        .content{

            margin-left:280px;
            padding:30px;
        }

        .logout-box{

            margin-top:auto;
        }

        .logout-btn{

            width:100%;
            border:none;
            border-radius:14px;
            padding:14px;
            background:#dc2626;
            color:white;
            font-weight:bold;

            transition:.3s;
        }

        .logout-btn:hover{

            background:#b91c1c;
            transform:scale(1.03);
        }

        @media(max-width:768px){

            .sidebar{

                width:90px;
                padding:15px;
            }

            .brand{

                font-size:18px;
                text-align:center;
            }

            .menu-text{

                display:none;
            }

            .content{

                margin-left:90px;
            }
        }

.submenu-riwayat{
    margin-left: 58px;
    margin-top: 10px;
    margin-bottom: 14px;

    display:flex;
    flex-direction:column;
    gap:10px;
}

.submenu-riwayat a{
    color:#94a3b8;
    text-decoration:none;
    font-size:14px;

    padding-left:16px;
    border-left:2px solid rgba(255,255,255,.08);

    transition:.2s ease;
}

.submenu-riwayat a:hover{
    color: white;
    transform: translateX(4px);
}

.active-submenu{
    color:#60a5fa !important;
    font-weight:700;
    border-left:2px solid #60a5fa !important;
}

.submenu-riwayat{
    margin-left: 45px;
    margin-top: -4px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.submenu-riwayat a{
    text-decoration: none;
    color: #9ca3af;
    font-size: 14px;
    padding: 8px 12px;
    border-radius: 10px;
    transition: .2s ease;
}

.submenu-riwayat a:hover{
    background: rgba(37,99,235,.15);
    color: white;
}

.active-submenu{
    background: #2563eb;
    color: white !important;
    font-weight: 600;
}

.submenu-riwayat{
    max-height: 0;
    overflow: hidden;
    transition: .3s ease;
    padding-left: 20px;
}

.show-submenu{
    max-height: 220px;
    margin-top: 6px;
}

.submenu-riwayat a{
    display:block;
    color:#9ca3af;
    text-decoration:none;
    padding:10px 16px;
    border-radius:12px;
    margin:4px 0;
    font-size:14px;
    transition:.2s ease;
}

.submenu-riwayat a:hover{
    background:rgba(37,99,235,.15);
    color:#fff;
    transform:translateX(4px);
}

.active-submenu{
    background:#2563eb;
    color:white !important;
}

.transition-arrow{
    transition:.3s ease;
}

.rotate-arrow{
    transform: rotate(90deg);
}
</style>

</head>
<body>

<div class="sidebar">

    <div class="brand">

        Kasir App

    </div>

    <a href="/dashboard"
       class="menu-link {{ request()->is('dashboard') ? 'menu-active' : '' }}">

        <i class="bi bi-speedometer2"></i>

        <span class="menu-text">
            Dashboard
        </span>

    </a>

    <a href="/produk"
       class="menu-link {{ request()->is('produk*') ? 'menu-active' : '' }}">

        <i class="bi bi-box-seam"></i>

        <span class="menu-text">
            Produk
        </span>

    </a>

    <a href="/kasir"
       class="menu-link {{ request()->is('kasir*') ? 'menu-active' : '' }}">

        <i class="bi bi-cart3"></i>

        <span class="menu-text">
            Kasir
        </span>

    </a>

<div class="menu-dropdown">

    <a href="#"
       class="menu-link d-flex justify-content-between align-items-center
       {{ request()->is('riwayat*') ? 'menu-active' : '' }}"
       id="transactionToggle">

        <div class="d-flex align-items-center gap-2">

            <i class="bi bi-cart3"></i>

            <span class="menu-text">
                Transaction Center
            </span>

        </div>

        <i class="bi bi-chevron-right transition-arrow"
        id="transactionArrow"></i>

    </a>

    <div class="submenu-riwayat
        {{ request()->is('riwayat*') ? 'show-submenu' : '' }}"
         id="transactionSubmenu">

        <a href="/riwayat"
           class="{{ request('filter') == null ? 'active-submenu' : '' }}">

            Semua

        </a>

        <a href="/riwayat?filter=mingguan"
           class="{{ request('filter') == 'mingguan' ? 'active-submenu' : '' }}">

            Mingguan

        </a>

        <a href="/riwayat?filter=bulanan"
           class="{{ request('filter') == 'bulanan' ? 'active-submenu' : '' }}">

            Bulanan

        </a>

        <a href="/riwayat?filter=tahunan"
           class="{{ request('filter') == 'tahunan' ? 'active-submenu' : '' }}">

            Tahunan

        </a>

    </div>

</div>

    <!-- LOGOUT -->

    <div class="logout-box">

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button class="logout-btn">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </button>

        </form>

    </div>

</div>

<!-- CONTENT -->

<div class="content">

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

const toggle =
document.getElementById('transactionToggle');

const submenu =
document.getElementById('transactionSubmenu');

const arrow =
document.getElementById('transactionArrow');

toggle?.addEventListener('click', function(e){

    e.preventDefault();

    submenu.classList.toggle('show-submenu');

    arrow.classList.toggle('rotate-arrow');

});

</script>
</body>
</html>