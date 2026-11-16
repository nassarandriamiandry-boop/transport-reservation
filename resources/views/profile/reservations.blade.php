<x-app-layout>

    <style>
        /* ================================
           PAGE
        ================================= */

        .reservations-page {
            min-height: 100vh;
            background:
                radial-gradient(circle at top right, rgba(255,193,7,.08), transparent 35%),
                #0d0d0d;
            color: #fff;
            padding: 45px 20px 70px;
        }

        .reservations-container {
            max-width: 1150px;
            margin: auto;
        }


        /* ================================
           HEADER PAGE
        ================================= */

        .page-title {
            margin-bottom: 35px;
        }

        .page-title h1 {
            margin: 0;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .page-title h1 span {
            color: #ffc107;
        }

        .page-title p {
            margin-top: 8px;
            color: #8f8f8f;
            font-size: 15px;
        }


        /* ================================
           SUCCESS MESSAGE
        ================================= */

        .success-message {
            background: rgba(25,135,84,.12);
            border: 1px solid rgba(66,211,146,.3);
            color: #42d392;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 25px;
        }


        /* ================================
           CARD
        ================================= */

        .reservation-card {
            position: relative;
            height: 100%;
            overflow: hidden;

            background: linear-gradient(
                145deg,
                #1b1b1b,
                #141414
            );

            border: 1px solid #292929;
            border-radius: 22px;

            box-shadow:
                0 15px 40px rgba(0,0,0,.25);

            transition:
                transform .3s ease,
                border-color .3s ease,
                box-shadow .3s ease;
        }

        .reservation-card:hover {
            transform: translateY(-6px);

            border-color: rgba(255,193,7,.65);

            box-shadow:
                0 20px 50px rgba(0,0,0,.4),
                0 0 25px rgba(255,193,7,.06);
        }


        /* ================================
           TOP HEADER
        ================================= */

        .reservation-header {
            padding: 21px 22px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 15px;

            border-bottom: 1px solid #292929;
        }

        .reservation-number {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .reservation-icon {
            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;

            background: rgba(255,193,7,.12);
            color: #ffc107;

            font-size: 17px;
        }

        .reservation-header h2 {
            margin: 0;

            font-size: 17px;
            font-weight: 750;
        }


        /* ================================
           STATUS
        ================================= */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            padding: 7px 12px;

            border-radius: 30px;

            font-size: 11px;
            font-weight: 800;

            white-space: nowrap;
        }

        .status-confirmed {
            background: rgba(25,135,84,.14);
            color: #42d392;
            border: 1px solid rgba(66,211,146,.2);
        }

        .status-pending {
            background: rgba(255,193,7,.12);
            color: #ffc107;
            border: 1px solid rgba(255,193,7,.2);
        }

        .status-cancelled {
            background: rgba(220,53,69,.12);
            color: #ff6b7a;
            border: 1px solid rgba(255,107,122,.2);
        }


        /* ================================
           TRAJET
        ================================= */

        .route-box {
            padding: 24px 22px;

            background:
                linear-gradient(
                    135deg,
                    rgba(255,193,7,.08),
                    transparent
                );

            border-bottom: 1px solid #292929;
        }

        .route-label {
            display: flex;
            align-items: center;
            gap: 7px;

            color: #777;

            font-size: 10px;
            font-weight: 700;

            text-transform: uppercase;
            letter-spacing: 1px;

            margin-bottom: 12px;
        }

        .route-label::before {
            content: "";
            width: 6px;
            height: 6px;

            background: #ffc107;
            border-radius: 50%;
        }

        .route {
            display: flex;
            align-items: center;

            font-size: 20px;
            font-weight: 800;

            line-height: 1.4;
        }

        .route-city {
            max-width: 42%;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .route-arrow {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 35px;
            height: 35px;

            margin: 0 12px;

            border-radius: 50%;

            background: rgba(255,193,7,.12);
            color: #ffc107;

            font-size: 17px;
        }


        /* ================================
           INFO
        ================================= */

        .reservation-info {
            padding: 22px;
        }

        .info {
            height: 100%;

            padding: 13px 14px;

            background: #202020;

            border: 1px solid #292929;
            border-radius: 12px;

            transition: .25s;
        }

        .info:hover {
            border-color: #3a3a3a;
            background: #232323;
        }

        .info-label {
            color: #777;

            font-size: 10px;
            font-weight: 700;

            text-transform: uppercase;
            letter-spacing: .5px;

            margin-bottom: 6px;
        }

        .info-value {
            color: #f5f5f5;

            font-size: 14px;
            font-weight: 650;
        }


        /* ================================
           TOTAL
        ================================= */

        .total-box {
            background:
                linear-gradient(
                    135deg,
                    rgba(255,193,7,.13),
                    rgba(255,193,7,.04)
                );

            border-color: rgba(255,193,7,.2);
        }

        .total {
            color: #ffc107 !important;

            font-size: 19px;

            font-weight: 800;
        }


        /* ================================
           FOOTER
        ================================= */

        .reservation-footer {
            padding: 18px 22px;

            border-top: 1px solid #292929;
        }

        .btn-detail {
            position: relative;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            width: 100%;

            padding: 12px 18px;

            border-radius: 11px;

            background: #ffc107;
            color: #111;

            text-decoration: none;

            font-size: 13px;
            font-weight: 800;

            overflow: hidden;

            transition: .3s;
        }

        .btn-detail:hover {
            background: #ffca2c;
            color: #111;

            transform: translateY(-2px);

            box-shadow:
                0 8px 20px rgba(255,193,7,.15);
        }

        .btn-detail span {
            transition: transform .3s;
        }

        .btn-detail:hover span {
            transform: translateX(5px);
        }


        /* ================================
           EMPTY
        ================================= */

        .empty-box {
            padding: 70px 25px;

            text-align: center;

            background: #181818;

            border: 1px solid #292929;
            border-radius: 22px;
        }

        .empty-icon {
            width: 70px;
            height: 70px;

            margin: 0 auto 20px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 20px;

            background: rgba(255,193,7,.1);
            color: #ffc107;

            font-size: 30px;
        }

        .empty-box h3 {
            margin-bottom: 8px;

            font-size: 21px;
            font-weight: 750;
        }

        .empty-box p {
            margin: 0;

            color: #777;
        }


        /* ================================
           RESPONSIVE
        ================================= */

        @media (max-width: 767px) {

            .reservations-page {
                padding: 30px 15px 50px;
            }

            .page-title h1 {
                font-size: 28px;
            }

            .reservation-header {
                align-items: flex-start;
            }

            .route {
                font-size: 17px;
            }

            .route-arrow {
                width: 30px;
                height: 30px;

                margin: 0 7px;
            }
        }


        @media (max-width: 480px) {

            .reservation-header {
                flex-direction: column;
            }

            .status {
                align-self: flex-start;
            }

            .route-city {
                max-width: 40%;
            }

            .reservation-info {
                padding: 17px;
            }

            .reservation-footer {
                padding: 15px 17px;
            }
        }
    </style>


    <div class="reservations-page">

        <div class="reservations-container">


            <div class="page-title">

                <h1>
                    Mes <span>réservations</span>
                </h1>

                <p>
                    Retrouvez ici toutes vos réservations de transport.
                </p>

            </div>


            @if(session('success'))

                <div class="success-message">
                    ✓ {{ session('success') }}
                </div>

            @endif


            @if($reservations->isEmpty())

                <div class="empty-box">

                    <div class="empty-icon">
                        🚌
                    </div>

                    <h3>
                        Aucune réservation
                    </h3>

                    <p>
                        Vous n'avez pas encore effectué de réservation.
                    </p>

                </div>


            @else


                <div class="row g-4">

                    @foreach($reservations as $reservation)

                        <div class="col-lg-6">


                            <div class="reservation-card">

                                <div class="reservation-header">

                                    <div class="reservation-number">

                                        <div class="reservation-icon">
                                            🚌
                                        </div>

                                        <h2>
                                            Réservation #{{ $reservation->id }}
                                        </h2>

                                    </div>


                                    @if($reservation->status === 'confirmed')

                                        <span class="status status-confirmed">
                                            ✓ Confirmée
                                        </span>

                                    @elseif($reservation->status === 'cancelled')

                                        <span class="status status-cancelled">
                                            ✕ Annulée
                                        </span>

                                    @else

                                        <span class="status status-pending">
                                            ⏳ En attente
                                        </span>

                                    @endif

                                </div>

                                <div class="route-box">

                                    <div class="route-label">
                                        Trajet
                                    </div>

                                    <div class="route">

                                        <span class="route-city">
                                            {{ $reservation->trajet->depart ?? '-' }}
                                        </span>

                                        <span class="route-arrow">
                                            →
                                        </span>

                                        <span class="route-city">
                                            {{ $reservation->trajet->destination ?? '-' }}
                                        </span>

                                    </div>

                                </div>



                                <div class="reservation-info">

                                    <div class="row g-3">



                                        <div class="col-6">

                                            <div class="info">

                                                <div class="info-label">
                                                    📅 Date
                                                </div>

                                                <div class="info-value">
                                                    {{ $reservation->trajet->date_depart ?? '-' }}
                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-6">

                                            <div class="info">

                                                <div class="info-label">
                                                    🕐 Heure
                                                </div>

                                                <div class="info-value">
                                                    {{ $reservation->trajet->heure_depart ?? '-' }}
                                                </div>

                                            </div>

                                        </div>


                                        <div class="col-6">

                                            <div class="info">

                                                <div class="info-label">
                                                    💺 Places
                                                </div>

                                                <div class="info-value">
                                                    {{ $reservation->places ?? '-' }}
                                                </div>

                                            </div>

                                        </div>


                                        <div class="col-6">

                                            <div class="info">

                                                <div class="info-label">
                                                    👥 Nombre
                                                </div>

                                                <div class="info-value">
                                                    {{ $reservation->nombre_places }}
                                                </div>

                                            </div>

                                        </div>


                                        <div class="col-12">

                                            <div class="info total-box">

                                                <div class="info-label">
                                                    💰 Montant total
                                                </div>

                                                <div class="info-value total">

                                                    {{ number_format($reservation->montant_total, 0, ',', ' ') }}
                                                    Ar

                                                </div>

                                            </div>

                                        </div>


                                    </div>

                                </div>




                                <div class="reservation-footer">

                                    <a href="{{ route('reservations.show', $reservation) }}"
                                       class="btn-detail">

                                        Voir les détails

                                        <span>→</span>

                                    </a>

                                </div>


                            </div>

                        </div>

                    @endforeach

                </div>

            @endif


        </div>

    </div>

</x-app-layout>
