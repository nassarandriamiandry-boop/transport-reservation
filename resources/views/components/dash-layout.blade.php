<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{
    background:#eef2f7;
}

/* Sidebar */

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#172554;
    color:white;
}

.logo{
    text-align:center;
    padding:30px 15px;
    border-bottom:1px solid rgba(255,255,255,.15);
}

.logo h3{
    font-weight:bold;
}

.sidebar ul{
    list-style:none;
    padding:20px 0;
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

/* Déconnexion */

.btn-ghost{
    width:calc(70% - 30px);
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

/* Content */

.content{

    margin-left:250px;
    padding:30px;

}

/* Navbar */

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

/* Cards */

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

.blue{background:#dbeafe;}
.green{background:#dcfce7;}
.orange{background:#ffedd5;}
.red{background:#fee2e2;}

.stat-card h2{

    font-size:32px;
    margin-top:10px;

}

/* Tableau */

.table-card{

    background:white;
    border-radius:18px;
    margin-top:30px;
    padding:25px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);

}

/* Boutons */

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

</style>

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <div class="logo">

        <h3>TransitGo</h3>

        <p>Administration</p>

    </div>

    <ul>

        <li>
            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('trajets.index') }}">
                Trajets
            </a>
        </li>

        <li>
            <a href="#">
                Véhicules
            </a>
        </li>

        <li>
            <a href="#">
                Chauffeurs
            </a>
        </li>

        <li>
            <a href="#">
                Réservations
            </a>
        </li>

        <li>
            <a href="#">
                Utilisateurs
            </a>
        </li>

        <li>
            <a href="#">
                ⚙ Paramètres
            </a>
        </li>


        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="btn-ghost">

                <i class="fa-solid fa-right-from-bracket"></i>

                Déconnexion

            </button>

        </form>

    </ul>

</div>


<!-- Content -->

<div class="content">

    <div class="topbar">

        <div>

            <h2>Dashboard</h2>

            <small>Bienvenue Administrateur</small>

        </div>

        <div class="user">

            <div class="avatar">
                A
            </div>

            <strong>Admin</strong>

        </div>

    </div>


    <div>{{ $slot }}</div>

</div>


</body>
</html>
