<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion</title>

    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">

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
            max-width: 450px;
        }

        .login-card {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
            background: #1a1a2e;
            padding: 35px 40px;
            border: 1px solid rgba(255, 215, 0, 0.15);
            transition: transform 0.2s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            margin-bottom: 10px;
            font-weight: 700;
            color: #ffd700;
            text-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
        }

        .login-header h2 i {
            color: #ffd700;
            margin-right: 6px;
        }

        .login-header p {
            color: #aaa;
            font-size: 0.95rem;
        }

        .star-decoration {
            color: #ffd700;
            font-size: 0.9rem;
            margin-top: 10px;
            letter-spacing: 2px;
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

        .form-input::placeholder {
            color: transparent;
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

        .forgot-password {
            text-align: right;
            margin-top: -5px;
            margin-bottom: 18px;
        }

        .forgot-password a {
            color: #8a9bb5;
            font-size: 0.85rem;
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-password a:hover {
            color: #ffd700;
        }

        .forgot-password i {
            margin-right: 4px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            color: #8a9bb5;
            font-size: 0.9rem;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: #ffd700;
            cursor: pointer;
        }

        .btn-login {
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

        .btn-login i {
            margin-right: 7px;
        }

        .btn-login:hover {
            opacity: 0.85;
            transform: scale(1.02);
            box-shadow: 0 8px 30px rgba(255, 215, 0, 0.4);
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #8a9bb5;
        }

        .register-link a {
            color: #ffd700;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }

        .register-link a:hover {
            color: #fff3a0;
            text-decoration: underline;
        }

        .login-alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: rgba(239, 68, 68, 0.15);
            color: #ff6b6b;
            font-size: 14px;
        }

        .login-alert i {
            margin-right: 5px;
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

        .form-input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 30px #16213e inset !important;
            -webkit-text-fill-color: #ffffff !important;
        }

        @media (max-width: 576px) {
            body {
                padding: 12px;
            }

            .login-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

    <main class="auth-container">

        <div class="login-card">

            <div class="login-header">

                <h2>
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Connexion
                </h2>

                <p>Connectez-vous à votre compte</p>

                <div class="star-decoration">
                    ✦ ✦ ✦ ✦ ✦
                </div>

            </div>

            @if(session('error'))
                <div class="login-alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="" method="POST">

                @csrf

                <div class="form-group">

                    <div class="input-wrapper">

                        <i class="fa-solid fa-envelope"></i>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-input"
                            placeholder=" "
                            value="{{ old('email') }}"
                        >

                        <label for="email" class="form-label">
                            Adresse email
                        </label>

                    </div>

                    <x-error-input name="email"/>

                </div>

                <div class="form-group">

                    <div class="input-wrapper">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-input"
                            placeholder=" "
                        >

                        <label for="password" class="form-label">
                            Mot de passe
                        </label>

                    </div>

                    <x-error-input name="password"/>

                </div>

                <div class="forgot-password">

                    <a href="#">
                        <i class="fa-solid fa-circle-question"></i>
                        Mot de passe oublié ?
                    </a>

                </div>

                <div class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                    >

                    <label for="remember">
                        Se souvenir de moi
                    </label>

                </div>

                <button type="submit" class="btn-login">

                    <i class="fa-solid fa-right-to-bracket"></i>
                    Se connecter

                </button>

            </form>

            <div class="register-link">

                Pas encore de compte ?

                <a href="{{ route('register') }}">
                    S'inscrire
                </a>

            </div>

        </div>

    </main>

</body>
</html>
