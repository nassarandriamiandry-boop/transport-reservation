<x-app-layout>

    <style>
        .payment-page {
            min-height: 100vh;
            background: #111;
            color: #fff;
            padding: 50px 20px;
        }

        .payment-container {
            max-width: 700px;
            margin: auto;
        }

        .payment-card {
            background: #181818;
            border: 1px solid #2b2b2b;
            border-radius: 20px;
            overflow: hidden;
        }

        .payment-header {
            padding: 25px;
            border-bottom: 1px solid #2b2b2b;
        }

        .payment-header h2 {
            margin: 0 0 8px;
            font-size: 25px;
            font-weight: 700;
        }

        .payment-header p {
            margin: 0;
            color: #888;
        }

        .payment-summary {
            padding: 25px;
            background: #202020;
        }

        .summary-label {
            color: #888;
            font-size: 13px;
        }

        .summary-route {
            margin-top: 8px;
            font-size: 20px;
            font-weight: 700;
        }

        .summary-amount {
            margin-top: 15px;
            color: #ffc107;
            font-size: 26px;
            font-weight: 800;
        }

        .payment-body {
            padding: 25px;
        }

        .payment-body h3 {
            margin: 0 0 20px;
            font-size: 18px;
        }

        .payment-option {
            display: block;
            padding: 18px;
            margin-bottom: 12px;
            background: #202020;
            border: 1px solid #303030;
            border-radius: 12px;
            cursor: pointer;
            transition: .3s;
        }

        .payment-option:hover {
            border-color: #ffc107;
            transform: translateY(-2px);
        }

        .payment-option input {
            margin-right: 10px;
        }

        .payment-option strong {
            font-size: 15px;
        }

        .payment-option small {
            display: block;
            margin-top: 6px;
            margin-left: 25px;
            color: #888;
        }

        .btn-continue {
            width: 100%;
            margin-top: 15px;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #ffc107;
            color: #111;
            font-weight: 700;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-continue:hover {
            background: #ffca2c;
        }

        .btn-back {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #aaa;
        }

        .btn-back:hover {
            color: #ffc107;
        }

        .error-message {
            color: #ff6b7a;
            font-size: 13px;
            margin-top: 8px;
        }
    </style>

    <div class="payment-page">

        <div class="payment-container">

            <div class="payment-card">

                <div class="payment-header">

                    <h2>
                        💳 Paiement
                    </h2>

                    <p>
                        Réservation #{{ $reservation->id }}
                    </p>

                </div>

                <div class="payment-summary">

                    <div class="summary-label">
                        Trajet
                    </div>

                    <div class="summary-route">

                        {{ $reservation->trajet->depart ?? '-' }}

                        <span style="color:#ffc107;">
                            →
                        </span>

                        {{ $reservation->trajet->destination ?? '-' }}

                    </div>


                    <div
                        class="summary-label"
                        style="margin-top:20px;"
                    >
                        Montant à payer
                    </div>

                    <div class="summary-amount">

                        {{ number_format(
                            $reservation->montant_total,
                            0,
                            ',',
                            ' '
                        ) }}

                        Ar

                    </div>

                </div>

                <div class="payment-body">

                    <h3>
                        Choisissez votre moyen de paiement
                    </h3>

                    <form
                        method="POST"
                        action="{{ route('payment.process', ['reservation' => $reservation->id]) }}"
                    >

                        @csrf


                        <label class="payment-option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="orange_money"
                                {{ old('payment_method') === 'orange_money' ? 'checked' : '' }}
                                required
                            >

                            <strong>
                                <img src="{{ asset('assets/images/Orange.jpg') }}" alt="" style="width: 100px; height: auto;">
                            </strong>

                            <small>
                                Paiement avec Orange Money
                            </small>

                        </label>


                        <label class="payment-option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="mvola"
                                {{ old('payment_method') === 'mvola' ? 'checked' : '' }}
                            >

                            <strong>
                                <img src="{{ asset('assets/images/Yas.jpg') }}" alt="" style="width: 100px; height: auto;">
                            </strong>

                            <small>
                                Paiement avec MVola
                            </small>

                        </label>


                        <label class="payment-option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="airtel_money"
                                {{ old('payment_method') === 'airtel_money' ? 'checked' : '' }}
                            >

                            <strong>
                                <img src="{{ asset('assets/images/Airtel.jpg') }}" alt="" style="width: 100px; height: auto;">
                            </strong>

                            <small>
                                Paiement avec Airtel Money
                            </small>

                        </label>


                        @error('payment_method')

                            <div class="error-message">
                                {{ $message }}
                            </div>

                        @enderror


                        <button
                            type="submit"
                            class="btn-continue"
                        >
                            Continuer le paiement →
                        </button>

                    </form>


                    <a
                        href="{{ route('reservations.show', $reservation) }}"
                        class="btn-back"
                    >
                        ← Retour à la réservation
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
