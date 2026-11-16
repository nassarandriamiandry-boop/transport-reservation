<x-dash-layout>
<style>

    .reservation-page {
        padding: 10px 0;
        width: 100%;
        max-width: 100%;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-weight: 700;
        margin-bottom: 5px;
        color: #172554;
    }

    .page-header p {
        margin: 0;
        color: #6b7280;
    }

    .total-badge {
        background: #2563eb;
        color: white;
        padding: 10px 16px;
        border-radius: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .reservation-card {
        background: white;
        border-radius: 18px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,.08);
        overflow: hidden;
        width: 100%;
        max-width: 100%;
    }

    .reservation-card .card-header {
        background: white;
        padding: 20px 25px;
        border-bottom: 1px solid #eee;
    }

    .reservation-card .card-header h5 {
        margin: 0;
        font-weight: 700;
        color: #172554;
    }

    .table-responsive {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .table tbody td {
        padding: 17px 16px;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    .client-name {
        font-weight: 600;
        color: #172554;
    }

    .route {
        font-weight: 600;
        color: #334155;
        white-space: nowrap;
    }

    .route-arrow {
        color: #2563eb;
        font-weight: bold;
        margin: 0 5px;
    }

    .amount {
        font-weight: 700;
        color: #172554;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-confirmed {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #842029;
    }

    .btn-view {
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 7px 13px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        transition: .2s;
        display: inline-block;
    }

    .btn-view:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-1px);
    }

    .empty-box {
        padding: 50px 20px;
        text-align: center;
        color: #64748b;
    }

    .empty-box .icon {
        font-size: 45px;
        margin-bottom: 15px;
    }


    /* =========================
       TABLET
    ========================= */

    @media (max-width: 768px) {

        .reservation-page {
            padding: 5px 0;
            overflow: hidden;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 20px;
        }

        .page-header h2 {
            font-size: 22px;
        }

        .page-header p {
            font-size: 14px;
        }

        .total-badge {
            padding: 8px 13px;
            font-size: 13px;
        }

        .reservation-card {
            border-radius: 12px;
        }

        .reservation-card .card-header {
            padding: 15px;
        }

        .table {
            min-width: 850px;
        }

        .table thead th {
            padding: 12px;
            font-size: 11px;
        }

        .table tbody td {
            padding: 13px 12px;
            font-size: 13px;
        }

    }


    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 576px) {

        .reservation-page {
            padding: 0;
        }

        .page-header h2 {
            font-size: 19px;
        }

        .page-header p {
            font-size: 13px;
            line-height: 1.5;
        }

        .reservation-card {
            border-radius: 10px;
        }

        .reservation-card .card-header {
            padding: 14px;
        }

        .reservation-card .card-header h5 {
            font-size: 15px;
        }

        .total-badge {
            width: 100%;
            text-align: center;
        }

        .table {
            min-width: 850px;
        }

        .empty-box {
            padding: 35px 15px;
        }

    }

</style>


<div class="container-fluid reservation-page">

    <div class="page-header">

        <div>

            <h2>
                Gestion des réservations
            </h2>

            <p>
                Consultez et gérez les réservations des clients.
            </p>

        </div>


        <div class="total-badge">

            {{ $reservations->count() }}
            réservation(s)

        </div>

    </div>


    @if($reservations->count() > 0)


        <div class="reservation-card">


            <div class="card-header">

                <h5>
                    Liste des réservations
                </h5>

            </div>


            <div class="table-responsive">


                <table class="table table-hover align-middle">


                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Client</th>

                            <th>Trajet</th>

                            <th>Date</th>

                            <th>Places</th>

                            <th>Téléphone</th>

                            <th>Montant</th>

                            <th>Statut</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>


                        @foreach($reservations as $reservation)


                            <tr>


                                <td>

                                    <strong>
                                        {{ $reservation->id }}
                                    </strong>

                                </td>


                                <td>

                                    <div class="client-name">

                                        {{ $reservation->user->name ?? '-' }}

                                        {{ $reservation->user->firstname ?? '' }}

                                    </div>

                                </td>


                                <td>

                                    <div class="route">

                                        {{ $reservation->trajet->depart ?? '-' }}

                                        <span class="route-arrow">
                                            →
                                        </span>

                                        {{ $reservation->trajet->destination ?? '-' }}

                                    </div>

                                </td>


                                <td>

                                    {{ $reservation->trajet->date_depart ?? '-' }}

                                </td>


                                <td>

                                    {{ $reservation->places ?? '-' }}

                                </td>


                                <td>

                                    {{ $reservation->telephone ?? '-' }}

                                </td>


                                <td>

                                    <span class="amount">

                                        {{ number_format(
                                            $reservation->montant_total ?? 0,
                                            0,
                                            ',',
                                            ' '
                                        ) }}

                                        Ar

                                    </span>

                                </td>


                                <td>


                                    @if($reservation->status === 'confirmed')


                                        <span class="status-badge status-confirmed">

                                            ✓ Confirmée

                                        </span>


                                    @elseif($reservation->status === 'cancelled')


                                        <span class="status-badge status-cancelled">

                                            ✕ Annulée

                                        </span>


                                    @else


                                        <span class="status-badge status-pending">

                                            ⏳ En attente

                                        </span>


                                    @endif


                                </td>


                                <td>


                                    <a
                                        href="{{ route('admin.reservations.show', $reservation->id) }}"
                                        class="btn-view"
                                    >

                                        👁 Voir

                                    </a>


                                </td>


                            </tr>


                        @endforeach


                    </tbody>


                </table>


            </div>


        </div>


    @else


        <div class="reservation-card">


            <div class="empty-box">


                <div class="icon">

                    📅

                </div>


                <h5>

                    Aucune réservation

                </h5>


                <p>

                    Aucune réservation client n'est disponible pour le moment.

                </p>


            </div>


        </div>


    @endif


</div>

</x-dash-layout>
