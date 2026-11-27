<x-app-layout>


<style>
    body {
        background: #101114 !important;
    }

    .profile-dashboard {
        min-height: 85vh;
        padding: 40px 0 65px;
        color: #fff;
    }

    .dashboard-wrapper {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 25px;
        align-items: start;
    }

    /* SIDEBAR */
    .profile-sidebar {
        background: #191a1f;
        border: 1px solid #2b2c32;
        border-radius: 20px;
        padding: 25px 18px;
        position: sticky;
        top: 25px;
    }

    .profile-user {
        text-align: center;
        padding-bottom: 25px;
        border-bottom: 1px solid #303137;
    }

    .profile-avatar {
        width: 82px;
        height: 82px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ffc107, #ffdb62);
        color: #111;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: 800;
        box-shadow: 0 5px 20px rgba(255,193,7,.18);
    }

    .profile-user h4 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .profile-user p {
        font-size: 12px;
        color: #999;
        margin-top: 7px;
        overflow-wrap: anywhere;
    }

    .profile-menu {
        margin-top: 25px;
    }

    .profile-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 14px;
        border-radius: 11px;
        margin-bottom: 7px;
        color: #bcbcc3;
        text-decoration: none;
        font-size: 14px;
        transition: .25s;
    }

    .profile-menu a i {
        width: 20px;
        text-align: center;
    }

    .profile-menu a:hover,
    .profile-menu a.active {
        background: rgba(255,193,7,.13);
        color: #ffc107;
    }

    .profile-menu form {
        margin-top: 15px;
    }

    .profile-menu .btn-ghost {
        width: 100%;
        text-align: left;
        padding: 13px 14px;
        border: none;
        border-radius: 11px;
        background: transparent;
        color: #ff7777;
        font-size: 14px;
    }

    .profile-menu .btn-ghost:hover {
        background: rgba(255,80,80,.10);
    }

    /* MAIN */
    .profile-details {
        min-width: 0;
    }

    .dashboard-title {
        margin-bottom: 28px;
    }

    .dashboard-title h2 {
        font-size: 29px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .dashboard-title p {
        color: #92939a;
        margin: 0;
        font-size: 14px;
    }

    /* STATS */
    .stats-wrapper {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #191a1f;
        border: 1px solid #2b2c32;
        border-radius: 17px;
        padding: 22px;
        transition: .3s;
        min-width: 0;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        border-color: rgba(255,193,7,.5);
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: rgba(255,193,7,.12);
        color: #ffc107;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        font-size: 18px;
    }

    .stat-card h3 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 5px;
        overflow-wrap: anywhere;
    }

    .stat-card p {
        color: #92939a;
        font-size: 13px;
        margin: 0;
    }

    /* CARDS */
    .dashboard-card {
        background: #191a1f;
        border: 1px solid #2b2c32;
        border-radius: 19px;
        padding: 23px;
        margin-bottom: 24px;
    }

    .dashboard-card-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .dashboard-card-title h5 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .dashboard-card-title a {
        color: #ffc107;
        font-size: 13px;
        text-decoration: none;
        white-space: nowrap;
    }

    .dashboard-card-title a:hover {
        color: #ffe082;
    }

    /* NEXT RESERVATION */
    .next-reservation {
        background: #222329;
        border: 1px solid #303137;
        border-radius: 15px;
        padding: 23px;
    }

    .route-line {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .route-point {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #ffc107;
        box-shadow: 0 0 10px rgba(255,193,7,.4);
        flex-shrink: 0;
    }

    .route-separator {
        flex: 1;
        min-width: 15px;
        height: 1px;
        background: #55565e;
    }

    .route-city {
        font-size: 15px;
        font-weight: 700;
        white-space: nowrap;
    }

    .route-city small {
        display: block;
        font-size: 12px;
        font-weight: 400;
        color: #999;
        margin-top: 6px;
    }

    .reservation-info {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .info-badge {
        background: #303137;
        border: 1px solid #3b3c43;
        border-radius: 9px;
        padding: 9px 12px;
        font-size: 12px;
        color: #ddd;
    }

    .status {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-confirmed {
        background: rgba(25,135,84,.15);
        color: #4fd18b;
    }

    /* TABLE */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .table-transitgo {
        width: 100%;
        min-width: 570px;
        margin: 0;
        color: #eee;
        border-collapse: collapse;
    }

    .table-transitgo th {
        color: #92939a;
        font-size: 12px;
        font-weight: 600;
        padding: 14px 12px;
        border-bottom: 1px solid #35363d;
        white-space: nowrap;
    }

    .table-transitgo td {
        color: #ddd;
        font-size: 13px;
        padding: 16px 12px;
        border-bottom: 1px solid #292a30;
        vertical-align: middle;
    }

    .table-transitgo tbody tr:hover {
        background: rgba(255,255,255,.025);
    }

    .table-transitgo tbody tr:last-child td {
        border-bottom: none;
    }

    /* QUICK ACTIONS */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 17px;
        background: #222329;
        border: 1px solid #303137;
        border-radius: 14px;
        color: #fff;
        text-decoration: none;
        transition: .3s;
        min-width: 0;
    }

    .quick-action:hover {
        background: #292a30;
        border-color: #ffc107;
        color: #fff;
        transform: translateY(-3px);
    }

    .quick-action-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(255,193,7,.12);
        color: #ffc107;
    }

    .quick-action strong {
        display: block;
        font-size: 13px;
    }

    .quick-action small {
        display: block;
        margin-top: 5px;
        color: #999;
        font-size: 11px;
    }

    /* RESPONSIVE */
    @media(max-width: 1100px) {
        .dashboard-wrapper {
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 18px;
        }

        .stat-card {
            padding: 16px;
        }
    }

    @media(max-width: 850px) {
        .dashboard-wrapper {
            grid-template-columns: 1fr;
        }

        .profile-sidebar {
            position: static;
            width: 100%;
        }

        .profile-menu {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .profile-menu a {
            margin: 0;
        }

        .profile-menu form {
            width: 100%;
        }
    }

    @media(max-width: 600px) {
        .profile-dashboard {
            padding-top: 22px;
        }

        .stats-wrapper {
            grid-template-columns: 1fr;
        }

        .dashboard-title h2 {
            font-size: 23px;
        }

        .dashboard-card {
            padding: 16px;
        }

        .quick-actions {
            grid-template-columns: 1fr;
        }

        .route-line {
            gap: 8px;
        }

        .route-city {
            font-size: 12px;
        }

        .route-city small {
            font-size: 10px;
        }

        .next-reservation {
            padding: 15px;
        }
    }
</style>


<div class="app">

    <div class="container profile-dashboard">

        <div class="dashboard-wrapper">

            <aside class="profile-sidebar">

                <div class="profile-user">

                    <div class="profile-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <h4>
                        {{ $user->firstname }} {{ $user->name }}
                    </h4>

                    <p>{{ $user->email }}</p>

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

                    <a href="{{ route('reservations.client') }}">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Historique
                    </a>

                    <a href="{{ route('notifications.index') }}">
                        <i class="fa-solid fa-bell"></i>
                        Notifications
                    </a>

                    <a href="{{ route('profil.edit') }}">
                        <i class="fa-solid fa-user-pen"></i>
                        Modifier profil
                    </a>

                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="btn-ghost">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Déconnexion
                        </button>
                    </form>

                </div>

            </aside>

            <main class="profile-details">

                <div class="dashboard-title">

                    <h2>
                        Bonjour {{ $user->name }}
                    </h2>

                    <p>
                        Bienvenue dans votre espace personnel TransitGo.
                    </p>

                </div>

                <!-- STATISTIQUES -->

                <div class="stats-wrapper">

                    <div class="stat-card">

                        <div class="stat-icon">
                            <i class="fa-solid fa-ticket"></i>
                        </div>

                        <h3>{{ $totalReservations }}</h3>

                        <p>Réservations</p>

                    </div>

                    <div class="stat-card">

                        <div class="stat-icon">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>

                        <h3>{{ $trajetsTermines }}</h3>

                        <p>Trajets terminés</p>

                    </div>

                    <div class="stat-card">

                        <div class="stat-icon">
                            <i class="fa-solid fa-wallet"></i>
                        </div>

                        <h3>
                            {{ number_format($totalDepense, 0, ',', ' ') }} Ar
                        </h3>

                        <p>Total dépensé</p>

                    </div>

                </div>

                <!-- PROCHAINE RESERVATION -->

                <div class="dashboard-card">

                    <div class="dashboard-card-title">

                        <h5>
                            <i class="fa-solid fa-route text-warning me-2"></i>
                            Prochaine réservation
                        </h5>

                        <a href="{{ route('reservations.client') }}">
                            Voir détails
                        </a>

                    </div>

                    @if($nextReservation && $nextReservation->trajet)

                        <div class="next-reservation">

                            <div class="route-line">

                                <div class="route-point"></div>

                                <div class="route-city">
                                    {{ $nextReservation->trajet->ville_depart }}

                                    <small>
                                        {{ $nextReservation->trajet->heure_depart }}
                                    </small>
                                </div>

                                <div class="route-separator"></div>

                                <i class="fa-solid fa-bus text-warning"></i>

                                <div class="route-separator"></div>

                                <div class="route-city">
                                    {{ $nextReservation->trajet->destination }}

                                    <small>
                                        Arrivée
                                    </small>
                                </div>

                                <div class="route-point"></div>

                            </div>

                            <div class="reservation-info">

                                <span class="info-badge">
                                    <i class="fa-regular fa-calendar me-1"></i>

                                    {{ \Carbon\Carbon::parse($nextReservation->trajet->date_depart)->format('d/m/Y') }}
                                </span>

                                <span class="info-badge">
                                    <i class="fa-solid fa-chair me-1"></i>

                                    {{ $nextReservation->nombre_places }} places
                                </span>

                                <span class="info-badge">
                                    <i class="fa-solid fa-money-bill me-1"></i>

                                    {{ number_format($nextReservation->montant_total, 0, ',', ' ') }} Ar
                                </span>

                                <span class="status status-confirmed">
                                    {{ ucfirst($nextReservation->status ?? $nextReservation->statut ?? 'En attente') }}
                                </span>

                            </div>

                        </div>

                    @else

                        <div class="next-reservation text-center py-4">

                            <i class="fa-solid fa-bus fa-2x text-warning mb-3"></i>

                            <p class="text-secondary mb-2">
                                Vous n'avez aucune réservation à venir.
                            </p>

                            <a href="{{ route('trajets') }}" class="btn btn-warning btn-sm mt-2">
                                Rechercher un trajet
                            </a>

                        </div>

                    @endif

                </div>

                <!-- HISTORIQUE -->

                <div class="dashboard-card">

                    <div class="dashboard-card-title">

                        <h5>
                            <i class="fa-solid fa-clock-rotate-left text-warning me-2"></i>
                            Historique des réservations
                        </h5>

                        <a href="{{ route('reservations.client') }}">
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

                                @forelse($reservations as $reservation)

                                    <tr>

                                        <td>
                                            {{ $reservation->trajet->ville_depart ?? 'Non disponible' }}
                                            →
                                            {{ $reservation->trajet->destination ?? 'Non disponible' }}
                                        </td>

                                        <td>
                                            {{ $reservation->trajet?->date_depart
                                                ? \Carbon\Carbon::parse($reservation->trajet->date_depart)->format('d/m/Y')
                                                : 'Non disponible' }}
                                        </td>

                                        <td>
                                            {{ $reservation->nombre_places }}
                                        </td>

                                        <td>
                                            {{ number_format($reservation->montant_total ?? 0, 0, ',', ' ') }} Ar
                                        </td>

                                        <td>
                                            <span class="status status-confirmed">
                                                {{ ucfirst($reservation->status ?? $reservation->statut ?? 'Inconnu') }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center py-4">

                                            <i class="fa-solid fa-ticket text-warning mb-2"></i>

                                            <p class="mb-0 text-secondary">
                                                Vous n'avez pas encore effectué de réservation.
                                            </p>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- ACTIONS RAPIDES -->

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

</div>

</x-app-layout>

