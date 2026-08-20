<x-app-layout>

<style>
    body {
        background: #111;
    }

    .profile-dashboard {
        min-height: 85vh;
        padding: 35px 0 60px;
        color: #fff;
    }

    /* CONTAINER PRINCIPAL */
    .dashboard-wrapper {
        display: flex;
        gap: 25px;
        align-items: stretch;
    }

    /* SIDEBAR */
    .profile-sidebar {
        width: 260px;
        flex-shrink: 0;
        background: #181818;
        border: 1px solid #292929;
        border-radius: 22px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,.35);
    }

    .profile-user {
        text-align: center;
        padding-bottom: 25px;
        border-bottom: 1px solid #2b2b2b;
    }

    .profile-avatar {
        width: 85px;
        height: 85px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #ffc107;
        color: #111;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: 700;
    }

    .profile-user h4 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }

    .profile-user p {
        margin: 5px 0 0;
        color: #999;
        font-size: 13px;
        word-break: break-word;
    }

    .profile-menu {
        margin-top: 25px;
    }

    .profile-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #ddd;
        padding: 13px 14px;
        border-radius: 12px;
        margin-bottom: 8px;
        transition: .3s;
    }

    .profile-menu a:hover,
    .profile-menu a.active {
        /* background: #ffc107; */
        color: #111;
    }

    .profile-menu i {
        width: 20px;
        text-align: center;
    }

    /* DETAILS / MAIN */
    .profile-details {
        flex: 1;
        min-width: 0;
    }

    .dashboard-title {
        margin-bottom: 25px;
    }

    .dashboard-title h2 {
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .dashboard-title p {
        color: #999;
        margin: 0;
    }

    /* STATS */
    .stats-wrapper {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
    }

    .stat-card {
        flex: 1;
        background: #181818;
        border: 1px solid #292929;
        border-radius: 18px;
        padding: 20px;
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: rgba(255,193,7,.12);
        color: #ffc107;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }

    .stat-card h3 {
        margin: 0 0 4px;
        font-size: 24px;
        font-weight: 700;
    }

    .stat-card p {
        margin: 0;
        color: #999;
        font-size: 14px;
    }

    /* CARD */
    .dashboard-card {
        background: #181818;
        border: 1px solid #292929;
        border-radius: 20px;
        padding: 23px;
        margin-bottom: 25px;
    }

    .dashboard-card-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .dashboard-card-title h5 {
        margin: 0;
        font-weight: 700;
    }

    .dashboard-card-title a {
        color: #ffc107;
        text-decoration: none;
        font-size: 14px;
    }

    /* RESERVATION */
    .next-reservation {
        background: #222;
        border-radius: 16px;
        padding: 20px;
    }

    .route-line {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .route-point {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #ffc107;
        flex-shrink: 0;
    }

    .route-separator {
        flex: 1;
        height: 1px;
        background: #444;
    }

    .route-city {
        font-weight: 700;
        white-space: nowrap;
    }

    .route-city small {
        display: block;
        color: #999;
        font-weight: 400;
        margin-top: 3px;
    }

    .reservation-info {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .info-badge {
        padding: 8px 12px;
        background: #2b2b2b;
        border-radius: 10px;
        color: #ddd;
        font-size: 13px;
    }

    .status {
        padding: 8px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-confirmed {
        background: rgba(25,135,84,.15);
        color: #4fd18b;
    }

    /* TABLE */
    .table-responsive {
        overflow-x: auto;
    }

    .table-transitgo {
        width: 100%;
        color: #fff;
        margin: 0;
    }

    .table-transitgo th {
        color: #999;
        border-bottom: 1px solid #333;
        padding: 12px;
    }

    .table-transitgo td {
        border-color: #292929;
        padding: 14px 12px;
        vertical-align: middle;
    }

    /* QUICK ACTION */
    .quick-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .quick-action {
        flex: 1;
        min-width: 200px;
        display: flex;
        align-items: center;
        gap: 12px;
        background: #222;
        border-radius: 14px;
        padding: 15px;
        text-decoration: none;
        color: #fff;
        transition: .3s;
    }

    .quick-action:hover {
        background: #292929;
        color: #fff;
    }

    .quick-action-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: rgba(255,193,7,.12);
        color: #ffc107;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .quick-action strong {
        display: block;
        font-size: 14px;
    }

    .quick-action small {
        color: #999;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {

        .dashboard-wrapper {
            flex-direction: column;
        }

        .profile-sidebar {
            width: 100%;
        }

        .profile-menu {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .profile-menu a {
            margin-bottom: 0;
        }

    }

    @media (max-width: 768px) {

        .stats-wrapper {
            flex-direction: column;
        }

        .dashboard-title h2 {
            font-size: 24px;
        }

        .route-line {
            flex-wrap: wrap;
        }

    }
</style>
      <div class="app">



    <div class="container profile-dashboard">

    <div class="dashboard-wrapper">

        {{-- SIDEBAR --}}
        <aside class="profile-sidebar">

            <div class="profile-user">

                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <h4>
                    {{ $user->firstname }} {{ $user->name }}
                </h4>

                <p>
                    {{ $user->email }}
                </p>

            </div>


            <div class="profile-menu">

                <a href="{{ route('profil') }}" class="active">
                    <i class="fa-solid fa-gauge"></i>
                    Mon espace
                </a>

                <a href="{{ route('reservations.client') }}">
                    <i class="fa-solid fa-ticket"></i>
                    Mes réservations
                </a>

                <a href="#">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Historique
                </a>

                <a href="#">
                    <i class="fa-solid fa-bell"></i>
                    Notifications
                </a>

                <a href="{{ route('profil.edit') }}">
                    <i class="fa-solid fa-user-pen"></i>
                    Modifier profil
                </a>

                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    @method('POST')
                    <button type="submit" class="btn-ghost"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
                </form>

            </div>

        </aside>


        {{-- DETAILS --}}
        <main class="profile-details">

            <div class="dashboard-title">

                <h2>
                    Bonjour {{ $user->name }}
                </h2>

                <p>
                    Bienvenue dans votre espace personnel TransitGo.
                </p>

            </div>


            {{-- STATISTIQUES --}}
            <div class="stats-wrapper">

                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fa-solid fa-ticket"></i>
                    </div>

                    <h3>8</h3>

                    <p>Réservations</p>

                </div>


                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <h3>6</h3>

                    <p>Trajets terminés</p>

                </div>


                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <h3>320 000 Ar</h3>

                    <p>Total dépensé</p>

                </div>

            </div>


            {{-- PROCHAINE RESERVATION --}}
            <div class="dashboard-card">

                <div class="dashboard-card-title">

                    <h5>
                        <i class="fa-solid fa-route text-warning me-2"></i>
                        Prochaine réservation
                    </h5>

                    <a href="#">
                        Voir détails
                    </a>

                </div>


                <div class="next-reservation">

                    <div class="route-line">

                        <div class="route-point"></div>

                        <div class="route-city">
                            Antananarivo
                            <small>08:00</small>
                        </div>

                        <div class="route-separator"></div>

                        <i class="fa-solid fa-bus text-warning"></i>

                        <div class="route-separator"></div>

                        <div class="route-city">
                            Toamasina
                            <small>16:30</small>
                        </div>

                        <div class="route-point"></div>

                    </div>


                    <div class="reservation-info">

                        <span class="info-badge">
                            <i class="fa-regular fa-calendar me-1"></i>
                            15 Août 2026
                        </span>

                        <span class="info-badge">
                            <i class="fa-solid fa-chair me-1"></i>
                            2 places
                        </span>

                        <span class="info-badge">
                            <i class="fa-solid fa-money-bill me-1"></i>
                            100 000 Ar
                        </span>

                        <span class="status status-confirmed">
                            Confirmée
                        </span>

                    </div>

                </div>

            </div>


            {{-- HISTORIQUE --}}
            <div class="dashboard-card">

                <div class="dashboard-card-title">

                    <h5>
                        <i class="fa-solid fa-clock-rotate-left text-warning me-2"></i>
                        Historique des réservations
                    </h5>

                    <a href="#">
                        Voir tout
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="table table-transitgo">

                        <thead>

                            <tr>
                                <th>Trajet</th>
                                <th>Date</th>
                                <th>Places</th>
                                <th>Montant</th>
                                <th>Statut</th>
                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>
                                    Antananarivo → Toamasina
                                </td>

                                <td>
                                    02/08/2026
                                </td>

                                <td>
                                    2
                                </td>

                                <td>
                                    100 000 Ar
                                </td>

                                <td>
                                    <span class="status status-confirmed">
                                        Terminée
                                    </span>
                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Antananarivo → Fianarantsoa
                                </td>

                                <td>
                                    25/07/2026
                                </td>

                                <td>
                                    1
                                </td>

                                <td>
                                    45 000 Ar
                                </td>

                                <td>
                                    <span class="status status-confirmed">
                                        Terminée
                                    </span>
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- ACTIONS --}}
            <div class="dashboard-card">

                <div class="dashboard-card-title">

                    <h5>
                        <i class="fa-solid fa-bolt text-warning me-2"></i>
                        Actions rapides
                    </h5>

                </div>


                <div class="quick-actions">

                    <a href="{{ route('trajets') }}" class="quick-action">

                        <div class="quick-action-icon">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>

                        <div>
                            <strong>Rechercher un trajet</strong>
                            <small>Préparer votre prochain voyage</small>
                        </div>

                    </a>


                    <a href="{{ route('profil.edit') }}" class="quick-action">

                        <div class="quick-action-icon">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>

                        <div>
                            <strong>Modifier mon profil</strong>
                            <small>Mettre à jour vos informations</small>
                        </div>

                    </a>

                </div>

            </div>

        </main>

    </div>

</div>
</x-app-layout>

