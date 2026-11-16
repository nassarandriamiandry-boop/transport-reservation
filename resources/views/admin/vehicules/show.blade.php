<x-dash-layout>
<style>
    .detail-page {
        max-width: 1000px;
        margin: 10px auto;
    }

    .page-header {
        margin-bottom: 25px;
    }

    .page-header h2 {
        color: #172554;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .page-header p {
        color: #64748b;
        margin: 0;
    }

    .detail-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,.08);
    }

    .detail-top {
        padding: 35px;
        background: linear-gradient(135deg, #172554, #2563eb);
        color: white;
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .vehicule-photo-large {
        width: 180px;
        height: 130px;
        border-radius: 15px;
        object-fit: cover;
        border: 3px solid rgba(255,255,255,.4);
    }

    .vehicule-avatar-large {
        width: 180px;
        height: 130px;
        border-radius: 15px;
        background: rgba(255,255,255,.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 55px;
    }

    .detail-title h2 {
        color: white;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .detail-title p {
        margin: 0;
        color: rgba(255,255,255,.75);
    }

    .status-badge {
        display: inline-block;
        margin-top: 12px;
        padding: 7px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
    }

    .status-disponible {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-service {
        background: #fff3cd;
        color: #856404;
    }

    .status-maintenance {
        background: #f8d7da;
        color: #842029;
    }

    .detail-content {
        padding: 35px;
    }

    .detail-content h4 {
        color: #172554;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .info-box {
        background: #f8fafc;
        padding: 20px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
    }

    .info-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .info-label i {
        color: #2563eb;
        margin-right: 7px;
    }

    .info-value {
        color: #172554;
        font-size: 18px;
        font-weight: 700;
    }

    .detail-actions {
        padding: 0 35px 35px;
        display: flex;
        justify-content: space-between;
        gap: 12px;
    }

    .btn-back {
        background: #f1f5f9;
        color: #475569;
        padding: 11px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-edit {
        background: #2563eb;
        color: white;
        padding: 11px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-edit:hover {
        background: #1d4ed8;
        color: white;
    }

    @media (max-width: 768px) {
        .detail-top {
            flex-direction: column;
            text-align: center;
            padding: 25px 20px;
        }

        .detail-content {
            padding: 25px 20px;
        }

        .detail-actions {
            padding: 0 20px 25px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .detail-actions {
            flex-direction: column;
        }

        .btn-back,
        .btn-edit {
            text-align: center;
            width: 100%;
        }
    }
</style>


<div class="container-fluid detail-page">

    <div class="page-header">

        <h2>
            <i class="fas fa-car"></i>
            Détails du véhicule
        </h2>

        <p>
            Consultez toutes les informations du véhicule.
        </p>

    </div>


    <div class="detail-card">

        <div class="detail-top">

            @if($vehicule->photo)

                <img
                    src="{{ asset('storage/' . $vehicule->photo) }}"
                    alt="{{ $vehicule->marque }}"
                    class="vehicule-photo-large"
                >

            @else

                <div class="vehicule-avatar-large">
                    <i class="fas fa-car"></i>
                </div>

            @endif


            <div class="detail-title">

                <h2>
                    {{ $vehicule->marque }}
                    {{ $vehicule->modele }}
                </h2>

                <p>
                    <i class="fas fa-id-card"></i>
                    {{ $vehicule->immatriculation }}
                </p>


                @if($vehicule->statut === 'disponible')

                    <span class="status-badge status-disponible">
                        <i class="fas fa-check-circle"></i>
                        Disponible
                    </span>

                @elseif($vehicule->statut === 'en_service')

                    <span class="status-badge status-service">
                        <i class="fas fa-road"></i>
                        En service
                    </span>

                @else

                    <span class="status-badge status-maintenance">
                        <i class="fas fa-tools"></i>
                        En maintenance
                    </span>

                @endif

            </div>

        </div>


        <div class="detail-content">

            <h4>
                <i class="fas fa-circle-info"></i>
                Informations générales
            </h4>


            <div class="info-grid">

                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-car"></i>
                        Marque
                    </div>

                    <div class="info-value">
                        {{ $vehicule->marque }}
                    </div>

                </div>


                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-car-side"></i>
                        Modèle
                    </div>

                    <div class="info-value">
                        {{ $vehicule->modele }}
                    </div>

                </div>


                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-id-card"></i>
                        Immatriculation
                    </div>

                    <div class="info-value">
                        {{ $vehicule->immatriculation }}
                    </div>

                </div>


                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-users"></i>
                        Nombre de places
                    </div>

                    <div class="info-value">
                        {{ $vehicule->nombre_places }} places
                    </div>

                </div>


                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-palette"></i>
                        Couleur
                    </div>

                    <div class="info-value">
                        {{ $vehicule->couleur ?? '-' }}
                    </div>

                </div>


                <div class="info-box">

                    <div class="info-label">
                        <i class="fas fa-toggle-on"></i>
                        Statut
                    </div>

                    <div class="info-value">

                        @if($vehicule->statut === 'disponible')
                            Disponible
                        @elseif($vehicule->statut === 'en_service')
                            En service
                        @else
                            En maintenance
                        @endif

                    </div>

                </div>

            </div>

        </div>


        <div class="detail-actions">

            <a
                href="{{ route('admin.vehicules.index') }}"
                class="btn-back"
            >
                <i class="fas fa-arrow-left"></i>
                Retour
            </a>


            <a
                href="{{ route('admin.vehicules.edit', $vehicule->id) }}"
                class="btn-edit"
            >
                <i class="fas fa-pen"></i>
                Modifier
            </a>

        </div>

    </div>

</div>

</x-dash-layout>
