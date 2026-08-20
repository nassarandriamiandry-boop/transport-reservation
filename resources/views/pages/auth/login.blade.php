<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: #0f0c29;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            max-width: 450px;
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
            background: #1a1a2e;
            padding: 35px 40px;
            transition: transform 0.2s;
            border: 1px solid rgba(255, 215, 0, 0.15);
        }
        .login-card:hover {
            transform: translateY(-5px);
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h2 {
            font-weight: 700;
            color: #ffd700;
            text-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
        }
        .login-header h2 i {
            color: #ffd700;
        }
        .login-header p {
            color: #aaa;
            font-size: 0.95rem;
        }
        .form-floating {
            margin-bottom: 15px;
        }
        .form-floating > .form-control {
            border-radius: 10px;
            background: #16213e;
            border: 1px solid #2a3a5e;
            color: #ffffff;
        }
        .form-floating > .form-control:focus {
            border-color: #ffd700;
            box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
            background: #1a2744;
            color: #ffffff;
        }
        .form-floating > .form-control::placeholder {
            color: #6c7a9a;
        }
        .form-floating > label {
            color: #8a9bb5;
        }
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: #ffd700;
        }
        .btn-login {
            background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
            border: none;
            padding: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            border-radius: 50px;
            width: 100%;
            color: #1a1a2e;
            transition: all 0.3s;
            margin-top: 5px;
            text-shadow: 0 1px 2px rgba(255, 215, 0, 0.3);
        }
        .btn-login:hover {
            opacity: 0.85;
            color: #1a1a2e;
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
        .form-check-input {
            background-color: #16213e;
            border: 1px solid #2a3a5e;
        }
        .form-check-input:checked {
            background-color: #ffd700;
            border-color: #ffd700;
        }
        .form-check-input:focus {
            border-color: #ffd700;
            box-shadow: 0 0 0 0.25rem rgba(255, 215, 0, 0.25);
        }
        .form-check-label {
            color: #8a9bb5;
            font-size: 0.9rem;
        }
        .form-check-label a {
            color: #ffd700;
        }
        .form-check-label a:hover {
            color: #fff3a0;
        }
        .form-floating > .form-control:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 30px #16213e inset !important;
            -webkit-text-fill-color: #ffffff !important;
        }
        .form-floating > .form-control:-webkit-autofill ~ label {
            color: #ffd700;
        }
        @media (max-width: 576px) {
            .login-card {
                padding: 20px;
            }
        }

        /* Effet de glow sur les inputs */
        .form-floating > .form-control:focus {
            border-color: #ffd700;
            box-shadow: 0 0 25px rgba(255, 215, 0, 0.1);
        }

        /* Scrollbar personnalisée */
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

        /* Icônes en jaune */
        .form-floating label i {
            color: #ffd700;
        }

        /* Décoration */
        .star-decoration {
            color: #ffd700;
            font-size: 0.8rem;
            letter-spacing: 2px;
        }

        /* Lien mot de passe oublié */
        .forgot-password {
            text-align: right;
            margin-top: -5px;
            margin-bottom: 15px;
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
    </style>
</head>
<body>

    <div class="login-card">
        <!-- En-tête -->
        <div class="login-header">
            <h2><i class="bi bi-box-arrow-in-right"></i> Connexion</h2>
            <p>Connectez-vous à votre compte</p>
            <div class="star-decoration">✦ ✦ ✦ ✦ ✦</div>
        </div>

        <!-- Formulaire -->
        <form action="" method="POST">
            @csrf
            @method('POST')
            <!-- Email -->
            <div class="form-floating">
                <input
                type="email"
                name="email"
                class="form-control"
                id="email"
                placeholder="">
                <label for="email"><i class="bi bi-envelope"></i> Adresse email</label>

                <x-error-input name="email" />

            </div>

            <!-- Mot de passe -->
            <div class="form-floating">
                <input
                type="password"
                name="password"
                class="form-control"
                id="password"
                placeholder="">
                <label for="password"><i class="bi bi-lock"></i> Mot de passe</label>

                <x-error-input name="password" />

            </div>

            <!-- Mot de passe oublié -->
            <div class="forgot-password">
                <a href="#"><i class="bi bi-question-circle"></i> Mot de passe oublié ?</a>
            </div>

            <!-- Se souvenir de moi -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember">
                <label class="form-check-label" for="remember">
                    Se souvenir de moi
                </label>
            </div>

            <!-- Bouton de connexion -->
            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Se connecter
            </button>
        </form>

        <!-- Lien vers inscription -->
        <div class="register-link">
            Pas encore de compte ? <a href="{{route('register')}}">S'inscrire</a>
        </div>
    </div>

</body>
</html>
