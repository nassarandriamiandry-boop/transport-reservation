<x-dash-layout>

       <style>

        .dashboard-container {
            width: 100%;
            padding: 10px 0 30px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .dashboard-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            color: #172554;
        }

        .dashboard-header h1 i {
            margin-right: 10px;
            color: #2563eb;
        }

        .dashboard-header p {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 14px;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-add:hover {
            background: #1d4ed8;
            color: white;
            transform: translateY(-2px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 15px rgba(15, 23, 42, .05);
            transition: .25s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, .09);
        }

        .stat-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .stat-card span {
            display: block;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .stat-card h2 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 30px;
            font-weight: 700;
        }

        .stat-card small {
            color: #94a3b8;
            font-size: 12px;
        }

        .stat-card small i {
            margin-right: 4px;
        }

        .stat-icon,
        .quick-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            font-size: 21px;
        }

        .blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .green {
            background: #ecfdf5;
            color: #059669;
        }

        .orange {
            background: #fff7ed;
            color: #ea580c;
        }

        .red {
            background: #fef2f2;
            color: #dc2626;
        }

        .purple {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .section-header {
            margin-bottom: 18px;
        }

        .section-header h3 {
            margin: 0;
            color: #0f172a;
            font-size: 20px;
            font-weight: 700;
        }

        .section-header p {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 13px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 35px;
        }

        .quick-card {
            display: flex;
            align-items: center;
            gap: 14px;
            background: white;
            padding: 18px;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            text-decoration: none;
            transition: .25s;
        }

        .quick-card:hover {
            transform: translateY(-3px);
            border-color: #bfdbfe;
            box-shadow: 0 8px 20px rgba(15, 23, 42, .07);
        }

        .quick-icon {
            width: 45px;
            height: 45px;
            border-radius: 11px;
            font-size: 17px;
        }

        .quick-card h4 {
            margin: 0 0 4px;
            color: #0f172a;
            font-size: 14px;
            font-weight: 700;
        }

        .quick-card p {
            margin: 0;
            color: #94a3b8;
            font-size: 12px;
        }

        .arrow {
            margin-left: auto;
            color: #94a3b8;
            font-size: 13px;
        }

        .table-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(15, 23, 42, .05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        .table-header h3 {
            margin: 0;
            color: #0f172a;
            font-size: 18px;
            font-weight: 700;
        }

        .table-header h3 i {
            color: #2563eb;
            margin-right: 7px;
        }

        .table-header p {
            margin: 5px 0 0;
            color: #94a3b8;
            font-size: 12px;
        }

        .view-all {
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .view-all i {
            margin-left: 5px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table-card table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-card th {
            padding: 14px 24px;
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
        }

        .table-card td {
            padding: 16px 24px;
            border-top: 1px solid #f1f5f9;
            color: #334155;
            font-size: 13px;
            white-space: nowrap;
        }

        .table-card tbody tr {
            transition: .2s;
        }

        .table-card tbody tr:hover {
            background: #f8fafc;
        }

        .location {
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: 600;
        }

        .location-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .departure {
            background: #ecfdf5;
            color: #059669;
        }

        .destination {
            background: #fef2f2;
            color: #dc2626;
        }

        .date,
        .time {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475569;
        }

        .date i {
            color: #2563eb;
        }

        .time i {
            color: #f59e0b;
        }

        .price {
            color: #059669;
            font-weight: 700;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
        }

        .empty-state > i {
            font-size: 40px;
            color: #cbd5e1;
            margin-bottom: 15px;
        }

        .empty-state h4 {
            margin: 0 0 7px;
            color: #334155;
        }

        .empty-state p {
            margin: 0 0 18px;
            color: #94a3b8;
        }

        .empty-state a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        @media (max-width: 1100px) {

            .stats-grid,
            .quick-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 768px) {

            .dashboard-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .btn-add {
                width: 100%;
                justify-content: center;
            }

            .stats-grid,
            .quick-grid {
                grid-template-columns: 1fr;
            }

            .table-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

        }

    </style>

    <div class="dashboard-container">

        <div class="dashboard-header">

            <div>
                <h1>
                    <i class="fa-solid fa-chart-line"></i>
                    Tableau de bord
                </h1>

                <p>
                    Vue générale de votre plateforme de transport
                </p>
            </div>

            <a href="{{ route('trajets.create') }}" class="btn-add">
                <i class="fa-solid fa-plus"></i>
                Nouveau trajet
            </a>

        </div>


        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-content">

                    <div>
                        <span>Total Trajets</span>
                        <h2>{{ $totalTrajets }}</h2>
                        <small>
                            <i class="fa-solid fa-route"></i>
                            Trajets disponibles
                        </small>
                    </div>

                    <div class="stat-icon blue">
                        <i class="fa-solid fa-route"></i>
                    </div>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-content">

                    <div>
                        <span>Réservations</span>
                        <h2>{{ $totalReservations }}</h2>
                        <small>
                            <i class="fa-solid fa-ticket"></i>
                            Réservations enregistrées
                        </small>
                    </div>

                    <div class="stat-icon green">
                        <i class="fa-solid fa-ticket"></i>
                    </div>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-content">

                    <div>
                        <span>Clients</span>
                        <h2>{{ $totalClients }}</h2>
                        <small>
                            <i class="fa-solid fa-users"></i>
                            Clients inscrits
                        </small>
                    </div>

                    <div class="stat-icon orange">
                        <i class="fa-solid fa-users"></i>
                    </div>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-content">

                    <div>
                        <span>Véhicules</span>
                        <h2>{{ $totalVehicules }}</h2>
                        <small>
                            <i class="fa-solid fa-car"></i>
                            Véhicules enregistrés
                        </small>
                    </div>

                    <div class="stat-icon red">
                        <i class="fa-solid fa-car"></i>
                    </div>

                </div>

            </div>

        </div>


        <div class="section-header">

            <div>
                <h3>
                    Actions rapides
                </h3>

                <p>
                    Accédez rapidement aux fonctionnalités principales
                </p>
            </div>

        </div>


        <div class="quick-grid">

            <a href="{{ route('trajets.create') }}" class="quick-card">

                <div class="quick-icon blue">
                    <i class="fa-solid fa-plus"></i>
                </div>

                <div>
                    <h4>Ajouter un trajet</h4>
                    <p>Créer un nouveau trajet</p>
                </div>

                <i class="fa-solid fa-arrow-right arrow"></i>

            </a>


            <a href="{{ route('trajets.index') }}" class="quick-card">

                <div class="quick-icon green">
                    <i class="fa-solid fa-route"></i>
                </div>

                <div>
                    <h4>Liste des trajets</h4>
                    <p>Voir tous les trajets</p>
                </div>

                <i class="fa-solid fa-arrow-right arrow"></i>

            </a>


            <a href="{{ route('admin.vehicules.index') }}" class="quick-card">

                <div class="quick-icon orange">
                    <i class="fa-solid fa-car"></i>
                </div>

                <div>
                    <h4>Véhicules</h4>
                    <p>Gérer les véhicules</p>
                </div>

                <i class="fa-solid fa-arrow-right arrow"></i>

            </a>


            <a href="{{ route('admin.chauffeurs.index') }}" class="quick-card">

                <div class="quick-icon purple">
                    <i class="fa-solid fa-id-card"></i>
                </div>

                <div>
                    <h4>Chauffeurs</h4>
                    <p>Gérer les chauffeurs</p>
                </div>

                <i class="fa-solid fa-arrow-right arrow"></i>

            </a>

        </div>


        <div class="table-card">

            <div class="table-header">

                <div>

                    <h3>
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Derniers trajets
                    </h3>

                    <p>
                        Les derniers trajets enregistrés
                    </p>

                </div>

                <a href="{{ route('trajets.index') }}" class="view-all">
                    Voir tout
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <div class="table-responsive">

                <table>

                    <thead>

                    <tr>

                        <th>Départ</th>
                        <th>Destination</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Prix</th>

                    </tr>

                    </thead>


                    <tbody>

                    @forelse($derniersTrajets as $trajet)

                        <tr>

                            <td>

                                <div class="location">

                                    <span class="location-icon departure">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </span>

                                    <span>
                                        {{ $trajet->depart }}
                                    </span>

                                </div>

                            </td>


                            <td>

                                <div class="location">

                                    <span class="location-icon destination">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </span>

                                    <span>
                                        {{ $trajet->destination }}
                                    </span>

                                </div>

                            </td>


                            <td>

                                <span class="date">

                                    <i class="fa-solid fa-calendar-day"></i>

                                    {{ $trajet->date_depart }}

                                </span>

                            </td>


                            <td>

                                <span class="time">

                                    <i class="fa-solid fa-clock"></i>

                                    {{ $trajet->heure_depart }}

                                </span>

                            </td>


                            <td>

                                <strong class="price">

                                    {{ number_format($trajet->prix, 0, ',', ' ') }} Ar

                                </strong>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5">

                                <div class="empty-state">

                                    <i class="fa-solid fa-route"></i>

                                    <h4>Aucun trajet trouvé</h4>

                                    <p>
                                        Aucun trajet n'a encore été enregistré.
                                    </p>

                                    <a href="{{ route('trajets.create') }}">
                                        <i class="fa-solid fa-plus"></i>
                                        Ajouter un trajet
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


</x-dash-layout>
