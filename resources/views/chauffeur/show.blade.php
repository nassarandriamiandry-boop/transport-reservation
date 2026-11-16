<x-app-layout>
<style>

    body {
        background: #0b1120;
    }

    .chauffeur-profile {
        max-width: 900px;
        margin: 50px auto;
        padding: 20px;
    }

    .profile-card {
        background: #131c2b;
        border: 1px solid rgba(255,176,0,.2);
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0,0,0,.3);
    }

    .profile-header {
        background: linear-gradient(135deg, #1a2744, #131c2b);
        padding: 40px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,.08);
    }

    .chauffeur-photo {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ffb000;
        margin-bottom: 18px;
    }

    .chauffeur-avatar {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: rgba(255,176,0,.12);
        color: #ffb000;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 55px;
        margin: 0 auto 18px;
        border: 3px solid rgba(255,176,0,.4);
    }

    .profile-header h1 {
        color: white;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .profile-header p {
        color: #9aa3b8;
        margin: 0;
    }

    .status {
        display: inline-block;
        margin-top: 15px;
        padding: 8px 18px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 14px;
    }

    .status-disponible {
        background: rgba(34,197,94,.15);
        color: #22c55e;
    }

    .status-course {
        background: rgba(255,176,0,.15);
        color: #ffb000;
    }

    .status-indisponible {
        background: rgba(239,68,68,.15);
        color: #ef4444;
    }

    .profile-content {
        padding: 35px;
    }

    .profile-content h3 {
        color: #ffb000;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .info-box {
        background: #1a2744;
        padding: 20px;
        border-radius: 15px;
        border: 1px solid rgba(255,255,255,.05);
    }

    .info-label {
        color: #9aa3b8;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .info-label i {
        color: #ffb000;
        margin-right: 7px;
    }

    .info-value {
        color: white;
        font-size: 17px;
        font-weight: 600;
    }

    .profile-actions {
        padding: 0 35px 35px;
        display: flex;
        justify-content: center;
    }

    .btn-back {
        background: transparent;
        color: #ddd;
        border: 1px solid #475569;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        transition: .3s;
    }

    .btn-back:hover {
        background: #1a2744;
        color: white;
    }

    @media (max-width: 768px) {

        .chauffeur-profile {
            margin: 20px auto;
        }

        .profile-header {
            padding: 30px 20px;
        }

        .profile-content {
            padding: 25px 20px;
        }

        .profile-actions {
            padding: 0 20px 25px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

    }

</style>


<div class="chauffeur-profile">

    <div class="profile-card">


        <div class="profile-header">

            @if($chauffeur->photo)

                <img
                    src="{{ asset('storage/' . $chauffeur->photo) }}"
                    alt="{{ $chauffeur->nom }}"
                    class="chauffeur-photo"
                >

            @else

                <div class="chauffeur-avatar">
                    <i class="fas fa-user-tie"></i>
                </div>

            @endif


            <h1>
                {{ $chauffeur->nom }}
                {{ $chauffeur->prenom }}
            </h1>


            <p>
                <i class="fas fa-user-tie"></i>
                Chauffeur TransitGo
            </p>


            @if($chauffeur->statut === 'disponible')

                <span class="status status-disponible">
                    <i class="fas fa-circle"></i>
                    Disponible
                </span>

            @elseif($chauffeur->statut === 'en_course')

                <span class="status status-course">
                    <i class="fas fa-car"></i>
                    En course
                </span>

            @else

                <span class="status status-indisponible">
                    <i class="fas fa-circle"></i>
                    Indisponible
                </span>

            @endif

        </div>


        <div class="profile-content">

            <h3>
                <i class="fas fa-user"></i>
                Informations du chauffeur
            </h3>


            <div class="info-grid">


                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-user"></i>
                        Nom complet
                    </div>

                    <div class="info-value">
                        {{ $chauffeur->nom }}
                        {{ $chauffeur->prenom }}
                    </div>

                </div>


                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-phone"></i>
                        Téléphone
                    </div>

                    <div class="info-value">
                        {{ $chauffeur->telephone ?? '-' }}
                    </div>

                </div>


                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-envelope"></i>
                        Email
                    </div>

                    <div class="info-value">
                        {{ $chauffeur->email ?? '-' }}
                    </div>

                </div>


                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-id-card"></i>
                        Permis
                    </div>

                    <div class="info-value">
                        Chauffeur certifié
                    </div>

                </div>


            </div>

        </div>


        <div class="profile-actions">

            <a
                href="{{ route('accueil') }}"
                class="btn-back"
            >
                <i class="fas fa-arrow-left"></i>
                Retour à l'accueil
            </a>

        </div>


    </div>

</div>

</x-app-layout>
