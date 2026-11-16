<!DOCTYPE html>

<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{
    background:#eef2f7;
    overflow-x:hidden;
}

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#172554;
    color:white;
    z-index:1000;
    overflow-y:auto;
    transition:.3s ease;
}

.logo{
    text-align:center;
    padding:30px 15px;
    border-bottom:1px solid rgba(255,255,255,.15);
}

.logo h3{
    font-weight:bold;
    margin-bottom:5px;
}

.logo p{
    margin:0;
}

.sidebar ul{
    list-style:none;
    padding:20px 0;
    margin:0;
}

.sidebar ul li{
    margin:5px 0;
}

.sidebar ul li a{
    display:block;
    color:white;
    text-decoration:none;
    padding:14px 25px;
    transition:.3s;
    border-left:4px solid transparent;
}

.sidebar ul li a:hover{
    background:#2563eb;
    border-left:4px solid white;
    padding-left:35px;
}

.sidebar ul li a i{
    width:25px;
    margin-right:8px;
}

.btn-ghost{
    width:calc(100% - 30px);
    margin:15px;
    padding:12px 20px;
    border:none;
    border-radius:10px;
    background:#dc2626;
    color:white;
    text-align:left;
    font-size:15px;
    cursor:pointer;
    transition:.3s;
}

.btn-ghost:hover{
    background:#b91c1c;
    transform:translateX(4px);
}

.btn-ghost i{
    margin-right:8px;
}

.content{
    margin-left:250px;
    padding:30px;
    min-height:100vh;
    transition:.3s ease;
}

.topbar{
    background:white;
    border-radius:15px;
    padding:18px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.user{
    display:flex;
    align-items:center;
    gap:15px;
}

.avatar{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#2563eb;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:bold;
}

.stat-card{
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.icon{
    width:60px;
    height:60px;
    border-radius:15px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:28px;
    margin-bottom:15px;
}

.blue{
    background:#dbeafe;
}

.green{
    background:#dcfce7;
}

.orange{
    background:#ffedd5;
}

.red{
    background:#fee2e2;
}

.stat-card h2{
    font-size:32px;
    margin-top:10px;
}

.table-card{
    background:white;
    border-radius:18px;
    margin-top:30px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    overflow-x:auto;
}

.quick a{
    text-decoration:none;
    color:#0d6efd;
    border:2px solid #0d6efd;
    border-radius:15px;
    padding:25px;
    display:block;
    transition:.3s;
    font-weight:bold;
}

.quick a:hover{
    background:#0d6efd;
    color:white;
}

.menu-toggle{
    display:none;
    border:none;
    background:#172554;
    color:white;
    width:45px;
    height:45px;
    border-radius:10px;
    font-size:20px;
    cursor:pointer;
}

.sidebar-overlay{
    display:none;
}

@media (max-width: 992px){

    .sidebar{
        width:220px;
    }

    .content{
        margin-left:220px;
        padding:20px;
    }

}

@media (max-width: 768px){

    .sidebar{
        width:260px;
        left:-260px;
        box-shadow:5px 0 20px rgba(0,0,0,.2);
    }

    .sidebar.active{
        left:0;
    }

    .content{
        margin-left:0;
        padding:15px;
    }

    .menu-toggle{
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .topbar{
        padding:15px;
        gap:15px;
    }

    .topbar-left{
        display:flex;
        align-items:center;
        gap:12px;
    }

    .sidebar-overlay{
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.45);
        z-index:999;
    }

    .sidebar-overlay.active{
        display:block;
    }

    .table-card{
        padding:15px;
    }

}

@media (max-width: 576px){

    .content{
        padding:10px;
    }

    .topbar{
        border-radius:10px;
        padding:12px;
    }

    .topbar h2{
        font-size:20px;
    }

    .topbar small{
        font-size:12px;
    }

    .user{
        gap:8px;
    }

    .user strong{
        display:none;
    }

    .avatar{
        width:38px;
        height:38px;
    }

    .stat-card{
        padding:20px;
    }

    .stat-card h2{
        font-size:26px;
    }

    .icon{
        width:50px;
        height:50px;
        font-size:22px;
    }

    .quick a{
        padding:18px;
    }

    .table-card{
        margin-top:20px;
        padding:12px;
    }

}

.content {
    width: calc(100% - 250px);
}

@media (max-width: 992px) {

    .content {
        width: calc(100% - 220px);
    }

}

@media (max-width: 768px) {

    .content {
        width: 100%;
        margin-left: 0;
        overflow-x: hidden;
    }

    .content > div {
        max-width: 100%;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        min-width: 650px;
    }

}

@media (max-width: 576px) {

    .content {
        padding: 10px;
    }

}

</style>

</head>

<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar" id="sidebar">

<div class="logo">

    <h3>
        <i class="fas fa-bolt"></i>
        TransitGo
    </h3>

    <p>Administration</p>

</div>

<ul>

    <li>
        <a href="{{ route('admin.dashboard') }}">
            <i class="fas fa-chart-line"></i>
            Dashboard
        </a>
    </li>

    <li>
        <a href="{{ route('trajets.index') }}">
            <i class="fas fa-route"></i>
            Trajets
        </a>
    </li>

    <li>
        <a href="{{ route('admin.vehicules.index') }}">
            <i class="fas fa-car"></i>
            Véhicules
        </a>
    </li>

    <li>
    <a href="{{ route('admin.chauffeurs.index') }}">
        <i class="fas fa-user-tie"></i>
        <span>Chauffeurs</span>
    </a>
    </li>

    <li>
        <a href="{{ route('admin.reservations.index') }}">
            <i class="fas fa-calendar-check"></i>
            Réservations
        </a>
    </li>

    <li>
        <a href="{{ route('admin.users.index') }}">
            <i class="fas fa-users"></i>
            Utilisateurs
        </a>
    </li>

    <li>
        <a href="{{ route('admin.notifications') }}">
            <i class="fas fa-bell"></i>
            Notifications

            @if(isset($unreadNotifications) && $unreadNotifications > 0)
                <span style="
                    background:#dc2626;
                    color:white;
                    font-size:11px;
                    font-weight:bold;
                    padding:3px 7px;
                    border-radius:20px;
                    margin-left:8px;
                ">
                    {{ $unreadNotifications }}
                </span>
            @endif

        </a>
    </li>

    <li>
        <a href="#">
            <i class="fas fa-cog"></i>
            Paramètres
        </a>
    </li>

    <li>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="btn-ghost">

                <i class="fas fa-right-from-bracket"></i>

                Déconnexion

            </button>

        </form>

    </li>

</ul>

</div>

<div class="content">

<div class="topbar">

    <div class="topbar-left">

        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
        >
            <i class="fas fa-bars"></i>
        </button>

        <div>

            <h2>Dashboard</h2>

            <small>Bienvenue Administrateur</small>

        </div>

    </div>

    <div class="user">

        <div class="avatar">
            A
        </div>

        <strong>Admin</strong>

    </div>

</div>

<div>
    {{ $slot }}
</div>

</div>

<script>

const menuToggle = document.getElementById('menuToggle');

const sidebar = document.getElementById('sidebar');

const sidebarOverlay = document.getElementById('sidebarOverlay');


menuToggle.addEventListener('click', function(){

    sidebar.classList.toggle('active');

    sidebarOverlay.classList.toggle('active');

});


sidebarOverlay.addEventListener('click', function(){

    sidebar.classList.remove('active');

    sidebarOverlay.classList.remove('active');

});

</script>

</body>
</html>
