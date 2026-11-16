<x-auth-layout title="Inscription">

    <div class="register-card">

        <div class="register-header">
            <h2>
                <i class="fa-solid fa-star"></i>
                Créer un compte
            </h2>

            <p>Inscrivez-vous pour accéder à nos services</p>

            <div class="star-decoration">🚐</div>
        </div>

        <x-success-message key="success"/>

        @session('success')
            <script>
                swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Ajout avec succès",
                    showConfirmButton: false,
                    timer: 1500
                })
            </script>
        @endsession

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-row">

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user"></i>

                        <input
                            type="text"
                            name="name"
                            id="nom"
                            class="form-input"
                            placeholder=" "
                            value="{{ old('name') }}"
                        >

                        <label for="nom" class="form-label">
                            Nom
                        </label>
                    </div>

                    <x-error-input name="name"/>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user"></i>

                        <input
                            type="text"
                            name="firstname"
                            id="prenom"
                            class="form-input"
                            placeholder=" "
                            value="{{ old('firstname') }}"
                        >

                        <label for="prenom" class="form-label">
                            Prénom
                        </label>
                    </div>

                    <x-error-input name="firstname"/>
                </div>

            </div>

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

            <div class="password-hint">
                <i class="fa-solid fa-circle-info"></i>
                Minimum 6 caractères
            </div>

            <div class="form-group">
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="confirmPassword"
                        class="form-input"
                        placeholder=" "
                    >

                    <label for="confirmPassword" class="form-label">
                        Confirmer le mot de passe
                    </label>
                </div>
            </div>

            <div class="terms">
                <input
                    type="checkbox"
                    id="terms"
                    required
                >

                <label for="terms">
                    J'accepte les
                    <a href="#">conditions générales</a>
                </label>
            </div>

            <button type="submit" class="btn-register">
                <i class="fa-solid fa-user-plus"></i>
                S'inscrire
            </button>

        </form>

        <div class="login-link">
            Vous avez déjà un compte ?
            <a href="{{ route('login') }}">
                Se connecter
            </a>
        </div>

    </div>

</x-auth-layout>
