<x-dash-layout>
<style>

    .chauffeur-detail-page {
        padding: 10px 0;
        max-width: 1000px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .page-header h2 {
        font-weight: 700;
        margin-bottom: 5px;
        color: #172554;
    }

    .page-header p {
        margin: 0;
        color: #6b7280;
    }

    .btn-back {
        background: #f1f5f9;
        color: #475569;
        text-decoration: none;
        padding: 11px 18px;
        border-radius: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-back:hover {
        background: #e2e8f0;
        color: #172554;
    }

    .detail-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,.08);
        overflow: hidden;
    }

    .profile-header {
        padding: 35px;
        background: linear-gradient(135deg, #172554, #2563eb);
        color: white;
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .profile-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255,255,255,.4);
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: white;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 45px;
        font-weight: 700;
    }

    .profile-info h3 {
        margin-bottom: 8px;
        font-weight: 700;
    }

    .profile-info p {
        margin: 0;
        opacity: .85;
    }

    .detail-content {
        padding: 30px;
    }

    .section-title {
        color: #172554;
        font-weight: 700;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 20px;
    }

    .info-box {
        background: #f8fafc;
        border-radius: 12px;
        padding: 18px;
        height: 100%;
    }

    .info-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .info-label i {
        color: #2563eb;
        margin-right: 5px;
    }

    .info-value {
        color: #172554;
        font-weight: 600;
        word-break: break-word;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
    }

    .status-disponible {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-course {
        background: #fff3cd;
        color: #856404;
    }

    .status-indisponible {
        background: #f8d7da;
        color: #842029;
    }

    .detail-actions {
        padding: 25px 30px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-edit {
        background: #2563eb;
        color: white;
        text-decoration: none;
        padding: 11px 20px;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-edit:hover {
        background: #1d4ed8;
        color: white;
    }

    @media (max-width: 768px) {

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-header {
            flex-direction: column;
            text-align: center;
            padding: 30px 20px;
        }

        .detail-content {
            padding: 20px;
        }

        .detail-actions {
            padding: 20px;
        }

    }

    @media (max-width: 576px) {

        .btn-back {
            width: 100%;
            text-align: center;
        }

        .detail-actions {
            flex-direction: column;
        }

        .btn-edit {
            text-align: center;
        }

    }

</style>


<div class="container-fluid chauffeur-detail-page">


    <div class="page-header">

        <div>

            <h2>
                Détails du chauffeur
            </h2>

            <p>
                Consultez toutes les informations du chauffeur.
            </p>

        </div>


        <a
            href="{{ route('admin.chauffeurs.index') }}"
            class="btn-back"
        >

            <i class="fas fa-arrow-left"></i>
            Retour

        </a>

    </div>


    <div class="detail-card">


        <div class="profile-header">


            @if($chauffeur->photo)

                <img
                    src="{{ asset('storage/' . $chauffeur->photo) }}"
                    class="profile-photo"
                    alt="{{ $chauffeur->nom }}"
                >

            @else

                <div class="profile-avatar">

                    {{ strtoupper(substr($chauffeur->nom, 0, 1)) }}

                </div>

            @endif


            <div class="profile-info">

                <h3>

                    {{ $chauffeur->nom }}
                    {{ $chauffeur->prenom }}

                </h3>

                <p>

                    <i class="fas fa-user-tie"></i>
                    Chauffeur

                </p>

            </div>


        </div>


        <div class="detail-content">


            <h5 class="section-title">

                <i class="fas fa-user"></i>
                Informations personnelles

            </h5>


            <div class="row mb-4">


                <div class="col-md-6 mb-3">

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

                </div>


                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            <i class="fas fa-phone"></i>
                            Téléphone

                        </div>

                        <div class="info-value">

                            {{ $chauffeur->telephone }}

                        </div>

                    </div>

                </div>


                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            <i class="fas fa-envelope"></i>
                            Email

                        </div>

                        <div class="info-value">

                            {{ $chauffeur->email ?? '-' }}

                        </div>

                    </div>

                </div>


                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            <i class="fas fa-calendar"></i>
                            Date de naissance

                        </div>

                        <div class="info-value">

                            @if($chauffeur->date_naissance)

                                {{ \Carbon\Carbon::parse($chauffeur->date_naissance)->format('d/m/Y') }}

                            @else

                                -

                            @endif

                        </div>

                    </div>

                </div>


            </div>


            <h5 class="section-title">

                <i class="fas fa-id-card"></i>
                Informations du permis

            </h5>


            <div class="row mb-4">


                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            <i class="fas fa-id-card"></i>
                            Numéro de permis

                        </div>

                        <div class="info-value">

                            {{ $chauffeur->numero_permis }}

                        </div>

                    </div>

                </div>


                <div class="col-md-6 mb-3">

                    <div class="info-box">

                        <div class="info-label">

                            <i class="fas fa-circle-check"></i>
                            Statut

                        </div>

                        <div class="info-value">

                            @if($chauffeur->statut === 'disponible')

                                <span class="status-badge status-disponible">
                                    Disponible
                                </span>

                            @elseif($chauffeur->statut === 'en_course')

                                <span class="status-badge status-course">
                                    En course
                                </span>

                            @else

                                <span class="status-badge status-indisponible">
                                    Indisponible
                                </span>

                            @endif

                        </div>

                    </div>

                </div>


            </div>


            <h5 class="section-title">

                <i class="fas fa-map-marker-alt"></i>
                Adresse

            </h5>


            <div class="info-box">

                <div class="info-label">

                    <i class="fas fa-location-dot"></i>
                    Adresse complète

                </div>

                <div class="info-value">

                    {{ $chauffeur->adresse ?? '-' }}

                </div>

            </div>


        </div>


        <div class="detail-actions">

            <a
                href="{{ route('admin.chauffeurs.edit', $chauffeur->id) }}"
                class="btn-edit"
            >

                <i class="fas fa-pen"></i>
                Modifier

            </a>

        </div>


    </div>


</div>

</x-dash-layout>
