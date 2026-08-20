<x-app-layout>

    <style>
        :root {
            --gold: #ffc107;
            --gold-light: #ffd54f;
            --dark: #0b0f19;
            --card: #151b29;
            --card-light: #1c2435;
            --border: rgba(255, 193, 7, 0.18);
            --muted: #9ca6b8;
        }

        .reservations-page {
            min-height: 100vh;
            background: var(--dark);
            color: #fff;
            padding: 45px 20px 70px;
        }

        .reservations-container {
            max-width: 1150px;
            margin: auto;
        }

        /* HEADER */
        .reservations-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-icon {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 193, 7, 0.12);
            color: var(--gold);
            font-size: 25px;
            border: 1px solid var(--border);
        }

        .header-title h1 {
            margin: 0;
            font-size: 30px;
            font-weight: 800;
            color: #fff;
        }

        .header-title p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 12px;
            color: var(--gold);
            border: 1px solid rgba(255, 193, 7, 0.35);
            background: rgba(255, 193, 7, 0.06);
            text-decoration: none;
            font-weight: 600;
            transition: .25s ease;
        }

        .btn-back:hover {
            color: #111;
            background: var(--gold);
            transform: translateY(-2px);
        }

        /* RESERVATION CARD */
        .reservation-card {
            background: var(--card);
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 20px;
            margin-bottom: 20px;
            overflow: hidden;
            transition: .25s ease;
        }

        .reservation-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 193, 7, .25);
            box-shadow: 0 12px 35px rgba(0,0,0,.25);
        }

        /* CARD HEADER */
        .reservation-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 20px 24px;
            background: linear-gradient(
                135deg,
                rgba(255,193,7,.10),
                rgba(255,193,7,.02)
            );
            border-bottom: 1px solid rgba(255,255,255,.06);
        }

        .route {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 800;
        }

        .route .city {
            color: #fff;
        }

        .route .arrow {
            color: var(--gold);
            font-size: 22px;
        }

        .reservation-number {
            color: var(--muted);
            font-size: 13px;
        }

        /* BODY */
        .reservation-body {
            padding: 22px 24px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .info-item {
            background: rgba(255,255,255,.035);
            border: 1px solid rgba(255,255,255,.05);
            border-radius: 14px;
            padding: 15px;
        }

        .info-label {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 7px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .info-label i {
            color: var(--gold);
            font-size: 14px;
        }

        .info-value {
            color: #fff;
            font-size: 15px;
            font-weight: 700;
        }

        /* SEATS */
        .places-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .place-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            padding: 5px 9px;
            border-radius: 8px;
            background: rgba(255,193,7,.12);
            color: var(--gold);
            border: 1px solid rgba(255,193,7,.25);
            font-size: 12px;
            font-weight: 800;
        }

        /* BOTTOM */
        .reservation-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 17px 24px;
            border-top: 1px solid rgba(255,255,255,.06);
        }

        .total-label {
            color: var(--muted);
            font-size: 13px;
        }

        .total-price {
            color: var(--gold);
            font-size: 22px;
            font-weight: 900;
        }

        /* STATUS */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .status.pending {
            color: #ffc107;
            background: rgba(255,193,7,.12);
            border: 1px solid rgba(255,193,7,.2);
        }

        .status.confirmed {
            color: #20c997;
            background: rgba(32,201,151,.12);
            border: 1px solid rgba(32,201,151,.2);
        }

        .status.cancelled {
            color: #ff6b6b;
            background: rgba(255,107,107,.12);
            border: 1px solid rgba(255,107,107,.2);
        }

        /* EMPTY */
        .empty-state {
            text-align: center;
            padding: 70px 20px;
            background: var(--card);
            border-radius: 20px;
            border: 1px dashed rgba(255,255,255,.1);
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,193,7,.1);
            color: var(--gold);
            font-size: 32px;
        }

        .empty-state h3 {
            margin-bottom: 8px;
            font-weight: 800;
        }

        .empty-state p {
            color: var(--muted);
            margin-bottom: 22px;
        }

        .btn-trajets {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--gold);
            color: #111;
            padding: 11px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 800;
            transition: .25s;
        }

        .btn-trajets:hover {
            color: #111;
            background: var(--gold-light);
            transform: translateY(-2px);
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .reservations-page {
                padding: 30px 12px 50px;
            }

            .reservations-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-title h1 {
                font-size: 24px;
            }

            .btn-back {
                width: 100%;
                justify-content: center;
            }

            .reservation-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .route {
                font-size: 17px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .reservation-bottom {
                align-items: flex-start;
                flex-direction: column;
            }

            .total-price {
                font-size: 20px;
            }
        }
    </style>


    <div class="reservations-page">

        <div class="reservations-container">

            {{-- HEADER --}}
            <div class="reservations-header">

                <div class="header-title">

                    <div class="header-icon">
                        <i class="bi bi-ticket-perforated-fill"></i>
                    </div>

                    <div>
                        <h1>Mes réservations</h1>
                        <p>Retrouvez ici toutes vos réservations de trajets</p>
                    </div>

                </div>

                <a href="{{ route('profil') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Retour au profil
                </a>

            </div>


            {{-- LISTE --}}
            @if($reservations->count() > 0)

                @foreach($reservations as $reservation)

                    <div class="reservation-card">

                        {{-- TOP --}}
                        <div class="reservation-top">

                            <div>

                                <div class="route">

                                    <span class="city">
                                        {{ $reservation->trajet->depart }}
                                    </span>

                                    <span class="arrow">
                                        <i class="bi bi-arrow-right"></i>
                                    </span>

                                    <span class="city">
                                        {{ $reservation->trajet->destination }}
                                    </span>

                                </div>

                                <div class="reservation-number">
                                    Réservation #{{ $reservation->id }}
                                </div>

                            </div>


                            {{-- STATUT --}}
                            @if($reservation->statut === 'en_attente')

                                <span class="status pending">
                                    <i class="bi bi-clock"></i>
                                    En attente
                                </span>

                            @elseif($reservation->statut === 'confirmee')

                                <span class="status confirmed">
                                    <i class="bi bi-check-circle"></i>
                                    Confirmée
                                </span>

                            @else

                                <span class="status cancelled">
                                    <i class="bi bi-x-circle"></i>
                                    Annulée
                                </span>

                            @endif

                        </div>


                        {{-- BODY --}}
                        <div class="reservation-body">

                            <div class="info-grid">

                                {{-- DATE --}}
                                <div class="info-item">

                                    <div class="info-label">
                                        <i class="bi bi-calendar-event"></i>
                                        Date
                                    </div>

                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($reservation->trajet->date_depart)->format('d/m/Y') }}
                                    </div>

                                </div>


                                {{-- HEURE --}}
                                <div class="info-item">

                                    <div class="info-label">
                                        <i class="bi bi-clock"></i>
                                        Heure
                                    </div>

                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($reservation->trajet->heure_depart)->format('H:i') }}
                                    </div>

                                </div>


                                {{-- PLACES --}}
                                <div class="info-item">

                                    <div class="info-label">
                                        <i class="bi bi-grid-3x3-gap"></i>
                                        Places
                                    </div>

                                    <div class="places-list">

                                        @php
                                            $places = json_decode($reservation->places, true) ?? [];
                                        @endphp

                                        @foreach($places as $place)

                                            <span class="place-badge">
                                                {{ $place }}
                                            </span>

                                        @endforeach

                                    </div>

                                </div>


                                {{-- TELEPHONE --}}
                                <div class="info-item">

                                    <div class="info-label">
                                        <i class="bi bi-telephone"></i>
                                        Téléphone
                                    </div>

                                    <div class="info-value">
                                        {{ $reservation->telephone }}
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- BOTTOM --}}
                        <div class="reservation-bottom">

                            <div>

                                <div class="total-label">
                                    Montant total
                                </div>

                                <div class="total-price">
                                    {{ number_format($reservation->montant_total, 0, ',', ' ') }}
                                    Ar
                                </div>

                            </div>

                            <div class="text-muted small">

                                <i class="bi bi-shield-check text-warning"></i>

                                Réservation sécurisée

                            </div>

                        </div>

                    </div>

                @endforeach

            @else

                {{-- AUCUNE RESERVATION --}}
                <div class="empty-state">

                    <div class="empty-icon">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>

                    <h3>Aucune réservation</h3>

                    <p>
                        Vous n'avez pas encore effectué de réservation.
                    </p>

                    <a href="{{ route('trajets') }}" class="btn-trajets">
                        <i class="bi bi-search"></i>
                        Voir les trajets
                    </a>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
