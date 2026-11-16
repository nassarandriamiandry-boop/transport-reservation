<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | {{ $title }}</title>

    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">

    <script src="{{ asset('assets/sweatAlert/sweat.js') }}"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #0f0c29;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .auth-container {
            width: 100%;
            max-width: 520px;
        }

        .register-card {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
            background: #1a1a2e;
            padding: 35px 40px;
            border: 1px solid rgba(255, 215, 0, 0.15);
            transition: transform 0.2s ease;
        }

        .register-card:hover {
            transform: translateY(-5px);
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h2 {
            margin-bottom: 10px;
            font-weight: 700;
            color: #ffd700;
            text-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
        }

        .register-header h2 i {
            color: #ffd700;
            margin-right: 6px;
        }

        .register-header p {
            color: #aaa;
            font-size: 0.95rem;
        }

        .star-decoration {
            color: #ffd700;
            font-size: 0.9rem;
            margin-top: 10px;
            letter-spacing: 2px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #ffd700;
            z-index: 2;
        }

        .form-input {
            width: 100%;
            height: 58px;
            padding: 20px 15px 5px 45px;
            border-radius: 10px;
            background: #16213e;
            border: 1px solid #2a3a5e;
            color: #ffffff;
            outline: none;
            font-size: 15px;
            transition: 0.2s ease;
        }

        .form-input:focus {
            border-color: #ffd700;
            box-shadow: 0 0 25px rgba(255, 215, 0, 0.1);
            background: #1a2744;
        }

        .form-label {
            position: absolute;
            left: 45px;
            top: 50%;
            transform: translateY(-50%);
            color: #8a9bb5;
            font-size: 15px;
            pointer-events: none;
            transition: 0.2s ease;
        }

        .form-input:focus + .form-label,
        .form-input:not(:placeholder-shown) + .form-label {
            top: 9px;
            transform: translateY(0);
            font-size: 11px;
            color: #ffd700;
        }

        .error-message {
            margin-top: 5px;
            color: #ff6b6b;
            font-size: 13px;
        }

        .password-hint {
            font-size: 0.8rem;
            color: #6c7a9a;
            margin-top: -8px;
            margin-bottom: 12px;
        }

        .password-hint i {
            color: #ffd700;
            margin-right: 4px;
        }

        .terms {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 5px 0 18px;
            color: #8a9bb5;
            font-size: 0.9rem;
        }

        .terms input {
            width: 16px;
            height: 16px;
            accent-color: #ffd700;
            cursor: pointer;
        }

        .terms a {
            color: #ffd700;
            text-decoration: none;
        }

        .terms a:hover {
            color: #fff3a0;
            text-decoration: underline;
        }

        .btn-register {
            width: 100%;
            border: none;
            padding: 13px;
            font-weight: 700;
            font-size: 1.1rem;
            border-radius: 50px;
            color: #1a1a2e;
            background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-register i {
            margin-right: 7px;
        }

        .btn-register:hover {
            opacity: 0.85;
            transform: scale(1.02);
            box-shadow: 0 8px 30px rgba(255, 215, 0, 0.4);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #8a9bb5;
        }

        .login-link a {
            color: #ffd700;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            color: #fff3a0;
            text-decoration: underline;
        }

        .success-message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #1a1a2e;
        }

        ::-webkit-scrollbar-thumb {
            background: #ffd700;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #f7971e;
        }

        @media (max-width: 576px) {
            body {
                padding: 12px;
            }

            .register-card {
                padding: 25px 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body>

    <main class="auth-container">
        {{ $slot }}
    </main>

</body>
</html>
