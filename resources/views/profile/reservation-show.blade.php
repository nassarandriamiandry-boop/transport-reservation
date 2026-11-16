<x-app-layout>

    <style>

        .reservation-detail-page {
            min-height: 100vh;
            background: #111;
            color: #fff;
            padding: 40px 20px;
        }

        .reservation-container {
            max-width: 900px;
            margin: auto;
        }

        .reservation-card {
            background: #181818;
            border: 1px solid #2b2b2b;
            border-radius: 18px;
            overflow: hidden;
        }

        /* =========================
           HEADER
        ========================= */

        .reservation-header {
            padding: 25px;
            border-bottom: 1px solid #2b2b2b;

            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 15px;
        }

        .reservation-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }

        /* =========================
           STATUS
        ========================= */

        .status {
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .status-confirmed {
            background: rgba(25, 135, 84, .18);
            color: #42d392;
        }

        .status-pending {
            background: rgba(255, 193, 7, .15);
            color: #ffc107;
        }

        .status-cancelled {
            background: rgba(220, 53, 69, .18);
            color: #ff6b7a;
        }

        /* =========================
           TRAJET
        ========================= */

        .route-box {
            padding: 30px 25px;
            background: #202020;
        }

        .route-label {
            color: #888;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .route {
            font-size: 24px;
            font-weight: 700;
        }

        .route-arrow {
            color: #ffc107;
            margin: 0 12px;
        }

        /* =========================
           INFORMATIONS
        ========================= */

        .reservation-info {
            padding: 25px;
        }

        .info-box {
            background: #202020;
            border: 1px solid #292929;
            border-radius: 12px;
            padding: 17px;
            margin-bottom: 15px;
        }

        .info-label {
            color: #888;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .info-value {
            color: #fff;
            font-weight: 600;
        }

        .total {
            color: #ffc107 !important;
            font-size: 20px;
        }

        /* =========================
           PAIEMENT
        ========================= */

        .payment-box {
            margin: 0 25px 25px;
            padding: 25px;

            background: linear-gradient(
                135deg,
                #202020,
                #181818
            );

            border: 1px solid #3a3a3a;
            border-radius: 16px;

            display: flex;
            align-items: center;
            gap: 20px;
        }

        .payment-icon {
            width: 65px;
            height: 65px;

            flex-shrink: 0;

            border-radius: 16px;

            background: rgba(255, 193, 7, .12);
            border: 1px solid rgba(255, 193, 7, .25);

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 30px;
        }

        .payment-content {
            flex: 1;
        }

        .payment-content h3 {
            margin: 0 0 7px;
            color: #fff;
            font-size: 20px;
            font-weight: 700;
        }

        .payment-content p {
            margin: 0 0 15px;
            color: #999;
            font-size: 14px;
        }

        .payment-amount {
            color: #ffc107;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .btn-payment {
            display: inline-block;

            padding: 12px 22px;

            background: #ffc107;
            color: #111;

            border-radius: 10px;

            text-decoration: none;

            font-weight: 700;

            transition: .3s;
        }

        .btn-payment:hover {
            background: #ffca2c;
            color: #111;
            transform: translateY(-2px);
        }

        /* Paiement effectué */

        .payment-success {
            display: inline-block;

            padding: 10px 16px;

            border-radius: 10px;

            background: rgba(25, 135, 84, .18);
            color: #42d392;

            font-weight: 700;
        }

        /* =========================
           FOOTER
        ========================= */

        .reservation-footer {
            padding: 20px 25px;
            border-top: 1px solid #2b2b2b;
        }

        .btn-back {
            display: inline-block;

            text-decoration: none;

            background: #ffc107;
            color: #111;

            padding: 11px 20px;

            border-radius: 10px;

            font-weight: 700;

            transition: .3s;
        }

        .btn-back:hover {
            background: #ffca2c;
            color: #111;
            transform: translateY(-2px);
        }

        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 576px) {

            .reservation-detail-page {
                padding: 25px 15px;
            }

            .reservation-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .reservation-header h2 {
                font-size: 21px;
            }

            .route {
                font-size: 19px;
            }

            .payment-box {
                flex-direction: column;
                align-items: flex-start;
                margin: 0 15px 20px;
            }

            .payment-icon {
                width: 55px;
                height: 55px;
                font-size: 25px;
            }

            .btn-payment {
                width: 100%;
                text-align: center;
            }
        }

    </style>


    <div class="reservation-detail-page">

        <div class="reservation-container">

            <div class="reservation-card">


                <div class="reservation-header">

                    <h2>
                        Réservation #{{ $reservation->id }}
                    </h2>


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

                        {{ $reservation->trajet->depart ?? '-' }}

                        <span class="route-arrow">
                            →
                        </span>

                        {{ $reservation->trajet->destination ?? '-' }}

                    </div>

                </div>


                <div class="reservation-info">

                    <div class="row">


                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Date de départ
                                </div>

                                <div class="info-value">
                                    {{ $reservation->trajet->date_depart ?? '-' }}
                                </div>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Heure de départ
                                </div>

                                <div class="info-value">
                                    {{ $reservation->trajet->heure_depart ?? '-' }}
                                </div>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Nombre de places
                                </div>

                                <div class="info-value">
                                    {{ $reservation->nombre_places }}
                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Places choisies
                                </div>

                                <div class="info-value">

                                    @php

                                        $places = $reservation->places;

                                        if (is_string($places)) {
                                            $places = json_decode($places, true);
                                        }

                                    @endphp


                                    @if(is_array($places))

                                        {{ implode(', ', $places) }}

                                    @else

                                        {{ $places ?? '-' }}

                                    @endif

                                </div>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Téléphone
                                </div>

                                <div class="info-value">
                                    {{ $reservation->telephone ?? '-' }}
                                </div>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Assurance
                                </div>

                                <div class="info-value">

                                    @if($reservation->assurance)
                                        Oui
                                    @else
                                        Non
                                    @endif

                                </div>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Bagage
                                </div>

                                <div class="info-value">

                                    @if($reservation->bagage)
                                        Oui
                                    @else
                                        Non
                                    @endif

                                </div>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Montant total
                                </div>

                                <div class="info-value total">

                                    {{ number_format(
                                        $reservation->montant_total,
                                        0,
                                        ',',
                                        ' '
                                    ) }}

                                    Ar

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                @if($reservation->status === 'confirmed')

                    <div class="payment-box">

                        <div class="payment-icon">
                            💳
                        </div>


                        <div class="payment-content">

                            <h3>
                                Réservation confirmée
                            </h3>

                            @if($reservation->payment_status === 'paid')

                                <p>
                                    Le paiement de cette réservation a été effectué.
                                </p>

                                <div class="payment-success">
                                    ✓ Paiement effectué
                                </div>

                            @else

                                <p>
                                    Votre réservation est confirmée.
                                    Vous pouvez maintenant procéder au paiement.
                                </p>

                                <div class="payment-amount">

                                    {{ number_format(
                                        $reservation->montant_total,
                                        0,
                                        ',',
                                        ' '
                                    ) }}

                                    Ar

                                </div>


                                <a href="{{ route('payment.show', $reservation) }}"
                                   class="btn-payment">

                                    💳 Procéder au paiement

                                </a>

                            @endif

                        </div>

                    </div>

                @endif



                <div class="reservation-footer">

                    <a href="{{ route('reservations.client') }}"
                       class="btn-back">

                        ← Retour à mes réservations

                    </a>

                </div>


            </div>

        </div>

    </div>

</x-app-layout>
