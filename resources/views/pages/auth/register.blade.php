<x-auth-layout title="inscription">

        <div class="register-card">
            <!-- En-tête -->
            <div class="register-header">
                <h2><i class="bi bi-star-fill"></i> Créer un compte</h2>
                <p>Inscrivez-vous pour accéder à nos services</p>
                <div class="star-decoration"><= 🚐 =></div>
            </div>

            <x-success-message key="success"/>

                @session('success')
                    <script>
                        swal.fire({
                        position:"center",
                        icon:"success",
                        title:"Ajout avec success",
                        showConfirmButton: false,
                        timer: 1500
                    })
                    </script>
                @endsession

            <!-- Formulaire -->
            <form action="{{ route('register') }}" method="POST">
                @csrf
                @method('POST')
                <!-- Ligne : Nom + Prénom (2 colonnes) -->
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input
                            type="text"
                            name="name"
                            class="form-control"
                            id="nom"
                            placeholder=""
                            value="{{ old('name') ?? "" }}">
                            <label for="nom"><i class="bi bi-person"></i> Nom</label>

                            <x-error-input name="name" />

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input
                            type="text"
                            name="firstname"
                            class="form-control"
                            id="prenom"
                            placeholder=""
                            value="{{ old('firstname') ?? "" }}">
                            <label for="prenom"><i class="bi bi-person"></i> Prénom</label>

                            <x-error-input name="firstname" />

                        </div>
                    </div>
                </div>

                <!-- Adresse email -->
                <div class="form-floating">
                    <input
                    type="email"
                    name="email"
                    class="form-control"
                    id="email"
                    placeholder=""
                    value="{{ old('email') ?? "" }}">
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
                    placeholder=""
                    value="{{ old('password') ?? "" }}">
                    <label for="password"><i class="bi bi-lock"></i> Mot de passe</label>

                        <x-error-input name="password" />

                </div>
                <div class="password-hint">
                    <i class="bi bi-info-circle"></i> Minimum 6 caractères
                </div>

                <!-- Confirmation mot de passe -->
                <div class="form-floating">
                    <input
                    type="password"
                    class="form-control"
                    id="confirmPassword"
                    placeholder="" name="password_confirmation"
                    >
                    <label for="confirmPassword"><i class="bi bi-lock-fill"></i> Confirmer le mot de passe</label>
                </div>

                <!-- Conditions générales -->
                <div class="form-check mb-3 mt-2">
                    <input class="form-check-input" type="checkbox" id="terms">
                    <label class="form-check-label" for="terms">
                        J'accepte les <a href="#" class="text-decoration-none">conditions générales</a>
                    </label>
                </div>

                <!-- Bouton d'inscription -->
                <button type="submit" class="btn btn-register">
                    <i class="bi bi-person-plus"></i> S'inscrire
                </button>
            </form>

            <!-- Lien vers connexion -->
            <div class="login-link">
                Vous avez déjà un compte ? <a href="{{route('login')}}">Se connecter</a>
            </div>
        </div>

</x-auth-layout>


