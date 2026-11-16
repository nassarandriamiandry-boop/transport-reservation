<x-app-layout>

    <style>
        .receipt-page {
            min-height: 100vh;
            background: #111;
            color: #fff;
            padding: 50px 20px;
        }

        .receipt-container {
            max-width: 700px;
            margin: auto;
        }

        .receipt-card {
            background: #181818;
            border: 1px solid #2b2b2b;
            border-radius: 20px;
            overflow: hidden;
        }

        .receipt-header {
            text-align: center;
            padding: 30px 25px;
            border-bottom: 1px solid #2b2b2b;
        }

        .receipt-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: rgba(25, 135, 84, .18);
            color: #42d392;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
        }

        .receipt-header h2 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        .receipt-header p {
            margin: 0;
            color: #888;
        }

        .receipt-body {
            padding: 25px;
        }

        .receipt-title {
            color: #ffc107;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid #2b2b2b;
        }

        .receipt-label {
            color: #888;
        }

        .receipt-value {
            font-weight: 600;
            text-align: right;
        }

        .receipt-total {
            margin-top: 20px;
            padding: 20px;
            background: #202020;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .receipt-total span:first-child {
            color: #888;
        }

        .receipt-total strong {
            color: #ffc107;
            font-size: 22px;
        }

        .receipt-footer {
            padding: 20px 25px;
            border-top: 1px solid #2b2b2b;
            display: flex;
            gap: 10px;
        }

        .btn-receipt {
            display: inline-block;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 700;
        }

        .btn-back {
            background: #ffc107;
            color: #111;
        }

        .btn-back:hover {
            background: #ffca2c;
        }

        @media (max-width: 576px) {

            .receipt-page {
                padding: 25px 15px;
            }

            .receipt-row {
                flex-direction: column;
                gap: 5px;
            }

            .receipt-value {
                text-align: left;
            }

            .receipt-total {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .receipt-footer {
                flex-direction: column;
            }

            .btn-receipt {
                width: 100%;
                text-align: center;
            }
        }
    </style>


    <div class="receipt-page">

        <div class="receipt-container">

            <div class="receipt-card">
                <div class="receipt-header">

                    <div class="receipt-icon">
                        ✓
                    </div>

                    <h2>
                        Paiement effectué
                    </h2>

                    <p>
                        Votre réservation est confirmée et payée.
                    </p>

                </div>

                <div class="receipt-body">

                    <div class="receipt-title">
                        🎫 Reçu de réservation
                    </div>


                    <div class="receipt-row">

                        <span class="receipt-label">
                            Réservation
                        </span>

                        <span class="receipt-value">
                            #{{ $reservation->id }}
                        </span>

                    </div>


                    <div class="receipt-row">

                        <span class="receipt-label">
                            Trajet
                        </span>

                        <span class="receipt-value">

                            {{ $reservation->trajet->depart ?? '-' }}

                            →

                            {{ $reservation->trajet->destination ?? '-' }}

                        </span>

                    </div>


                    <div class="receipt-row">

                        <span class="receipt-label">
                            Date de départ
                        </span>

                        <span class="receipt-value">
                            {{ $reservation->trajet->date_depart ?? '-' }}
                        </span>

                    </div>


                    <div class="receipt-row">

                        <span class="receipt-label">
                            Heure de départ
                        </span>

                        <span class="receipt-value">
                            {{ $reservation->trajet->heure_depart ?? '-' }}
                        </span>

                    </div>


                    <div class="receipt-row">

                        <span class="receipt-label">
                            Nombre de places
                        </span>

                        <span class="receipt-value">
                            {{ $reservation->nombre_places }}
                        </span>

                    </div>


                    <div class="receipt-row">

                        <span class="receipt-label">
                            Téléphone
                        </span>

                        <span class="receipt-value">
                            {{ $reservation->telephone ?? '-' }}
                        </span>

                    </div>

                    <div class="receipt-row">

                        <span class="receipt-label">
                            Moyen de paiement
                        </span>

                        <span class="receipt-value">

                            @if($reservation->payment_method === 'orange_money')
                                <div>
                                    <img src="{{ assets('assets/images/Orange.jpg') }}" alt="">
                                </div>

                            @elseif($reservation->payment_method === 'mvola')
                                <div>
                                    <img src="{{ assets('assets/images/Yas.jpg') }}" alt="">
                                </div>

                            @elseif($reservation->payment_method === 'airtel_money')
                                <div>
                                    <img src="{{ assets('assets/images/Airtel.jpg') }}" alt="">
                                </div>

                            @else
                                -
                            @endif

                        </span>

                    </div>


                    <div class="receipt-row">



                        <span class="receipt-label">
                            Statut paiement
                        </span>

                        <span class="receipt-value" style="color:#42d392;">
                            ✓ Payé
                        </span>

                    </div>

                    <div class="receipt-total">

                        <span>
                            Montant total payé
                        </span>

                        <strong>

                            {{ number_format(
                                $reservation->montant_total,
                                0,
                                ',',
                                ' '
                            ) }}

                            Ar

                        </strong>

                    </div>

                </div>

                <div class="receipt-footer">

                    <a
                        href="{{ route('reservations.show', $reservation) }}"
                        class="btn-receipt btn-back"
                    >
                        ← Retour à la réservation
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
