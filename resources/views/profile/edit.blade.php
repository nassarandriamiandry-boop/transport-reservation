     <x-app-layout>

<style>
    .profile-edit-card {
        background: #181818;
        border: 1px solid #292929;
        border-radius: 20px;
        padding: 30px;
        width: 100%;
        max-width: 750px;
        margin: 0 auto;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
    }

    .profile-edit-header {
        margin-bottom: 30px;
    }

    .profile-edit-header h2 {
        color: #fff;
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .profile-edit-header p {
        color: #999;
        margin: 0;
        font-size: 14px;
    }

    .profile-form-group {
        margin-bottom: 20px;
    }

    .profile-form-group label {
        display: block;
        color: #ddd;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .profile-form-group input {
        width: 100%;
        background: #222;
        border: 1px solid #333;
        border-radius: 12px;
        color: #fff;
        padding: 12px 15px;
        outline: none;
        transition: .3s;
    }

    .profile-form-group input:focus {
        border-color: #ffc107;
        box-shadow: 0 0 0 3px rgba(255, 193, 7, .10);
    }

    .profile-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-profile-back {
        text-decoration: none;
        color: #ddd;
        background: #2b2b2b;
        padding: 11px 20px;
        border-radius: 30px;
        transition: .3s;
    }

    .btn-profile-back:hover {
        background: #353535;
        color: #fff;
    }

    .btn-profile-save {
        border: none;
        background: #ffc107;
        color: #111;
        padding: 11px 24px;
        border-radius: 30px;
        font-weight: 700;
        transition: .3s;
    }

    .btn-profile-save:hover {
        background: #fff;
        color: #111;
    }

    .profile-alert {
        background: rgba(220, 53, 69, .12);
        border: 1px solid rgba(220, 53, 69, .25);
        color: #ff8b95;
        border-radius: 12px;
        padding: 12px 15px;
        margin-bottom: 20px;
    }

    .profile-alert ul {
        margin: 0;
        padding-left: 20px;
    }

    @media (max-width: 576px) {

        .profile-edit-card {
            padding: 20px;
        }

        .profile-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-profile-back,
        .btn-profile-save {
            text-align: center;
            width: 100%;
        }
    }
</style>

         <div class="app">

  <div class="profile-edit-card">

    <div class="profile-edit-header">

        <h2>
            Modifier mon profil
        </h2>

        <p>
            Mettez à jour vos informations personnelles.
        </p>

    </div>


    @if ($errors->any())

        <div class="profile-alert">

            <ul>

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <form action="{{ route('profil.update') }}" method="POST">

        @csrf
        @method('PUT')


        <div class="row">

            <div class="col-md-6">

                <div class="profile-form-group">

                    <label for="nom">
                        Nom
                    </label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        value="{{ old('nom', $user->name) }}"
                        required
                    >

                </div>

            </div>


            <div class="col-md-6">

                <div class="profile-form-group">

                    <label for="prenom">
                        Prénom
                    </label>

                    <input
                        type="text"
                        id="prenom"
                        name="prenom"
                        value="{{ old('prenom', $user->firstname) }}"
                        required
                    >

                </div>

            </div>

        </div>


        <div class="profile-form-group">

            <label for="email">
                Adresse email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                required
            >

        </div>


        <div class="profile-actions">

            <a
                href="{{ route('profil') }}"
                class="btn-profile-back"
            >
                <i class="fa-solid fa-arrow-left me-2"></i>
                Retour
            </a>


            <button
                type="submit"
                class="btn-profile-save"
            >
                <i class="fa-solid fa-floppy-disk me-2"></i>
                Enregistrer
            </button>

        </div>

    </form>

</div>
     </x-app-layout>
