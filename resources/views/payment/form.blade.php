<x-app-layout>

    <style>
        .payment-form-page {
            min-height: 100vh;
            background: #111;
            color: #fff;
            padding: 50px 20px;
        }

        .payment-form-container {
            max-width: 600px;
            margin: auto;
        }

        .payment-form-card {
            background: #181818;
            border: 1px solid #2b2b2b;
            border-radius: 20px;
            overflow: hidden;
        }

        .payment-form-header {
            padding: 25px;
            border-bottom: 1px solid #2b2b2b;
        }

        .payment-form-header h2 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        .payment-form-header p {
            margin: 0;
            color: #888;
        }

        .payment-form-body {
            padding: 25px;
        }

        .amount {
            background: #202020;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 25px;
        }

        .amount-label {
            color: #888;
            font-size: 13px;
        }

        .amount-value {
            margin-top: 5px;
            color: #ffc107;
            font-size: 25px;
            font-weight: 800;
        }

        .payment-method {
            background: #202020;
            border: 1px solid #303030;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .payment-method small {
            display: block;
            color: #888;
            margin-bottom: 5px;
        }

        .payment-method strong {
            font-size: 17px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 13px;
            background: #202020;
            color: #fff;
            border: 1px solid #444;
            border-radius: 10px;
            outline: none;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: #ffc107;
        }

        .btn-pay {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #ffc107;
            color: #111;
            font-weight: 700;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-pay:hover {
            background: #ffca2c;
        }

        .error {
            color: #ff6b7a;
            font-size: 13px;
            margin-top: 6px;
        }

        .btn-back {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #aaa;
            text-decoration: none;
        }

        .btn-back:hover {
            color: #ffc107;
        }
    </style>


    <div class="payment-form-page">

        <div class="payment-form-container">

            <div class="payment-form-card">


                <div class="payment-form-header">

                    <h2>
                        💳 Finaliser le paiement
                    </h2>

                    <p>
                        Réservation #{{ $reservation->id }}
                    </p>

                </div>


                <div class="payment-form-body">


                    <div class="amount">

                        <div class="amount-label">
                            Montant à payer
                        </div>

                        <div class="amount-value">

                            {{ number_format(
                                $reservation->montant_total,
                                0,
                                ',',
                                ' '
                            ) }}

                            Ar

                        </div>

                    </div>


                    <div class="payment-method">

                        <small>
                            Moyen de paiement
                        </small>

                        <strong>

                            @if($payment_method === 'orange_money')

                                <img src="{{ asset('assets/images/Orange.jpg') }}" alt="" style="width: 100px; height: auto;">

                            @elseif($payment_method === 'mvola')

                                <img src="{{ asset('assets/images/Yas.jpg') }}" alt="" style="width: 100px; height: auto;">

                            @elseif($payment_method === 'airtel_money')

                                <img src="{{ asset('assets/images/Airtel.jpg') }}" alt="" style="width: 100px; height: auto;">

                            @else

                                Moyen de paiement inconnu

                            @endif

                        </strong>

                    </div>


                    <form
                        method="POST"
                        action="{{ route('payment.pay', ['reservation' => $reservation->id]) }}"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="payment_method"
                            value="{{ $payment_method }}"
                        >


                        <div class="form-group">

                            <label for="telephone">
                                Numéro de téléphone
                            </label>

                            <input
                                type="text"
                                id="telephone"
                                name="telephone"
                                class="form-control"
                                placeholder="03XXXXXXXX"
                                value="{{ old('telephone') }}"
                                required
                            >

                            @error('telephone')

                                <div class="error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        <button
                            type="submit"
                            class="btn-pay"
                        >
                            💳 Payer maintenant
                        </button>

                    </form>


                    <a
                        href="{{ route('payment.show', ['reservation' => $reservation->id]) }}"
                        class="btn-back"
                    >
                        ← Changer de moyen de paiement
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
