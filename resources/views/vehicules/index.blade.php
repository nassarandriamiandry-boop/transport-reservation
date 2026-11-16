<x-app-layout>

    <style>
        .fleet-page {
            min-height: 100vh;
            background: #080d18;
            padding: 70px 0 90px;
        }

        .fleet-header {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 50px;
        }

        .fleet-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #f5b400;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
        }

        .fleet-header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 42px;
            font-weight: 800;
            line-height: 1.2;
        }

        .fleet-header p {
            margin: 18px auto 0;
            color: #9ca8bb;
            font-size: 16px;
            line-height: 1.7;
            max-width: 620px;
        }

        .fleet-grid {
            max-width: 1200px;
            margin: auto;
        }

        .vehicle-card {
            height: 100%;
            background: #101827;
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
        }

        .vehicle-card:hover {
            transform: translateY(-7px);
            border-color: rgba(245, 180, 0, 0.45);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.3);
        }

        .vehicle-image {
            height: 210px;
            position: relative;
            overflow: hidden;
            background: #151e2e;
        }

        .vehicle-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #151e2e;
            transition: transform 0.5s ease;
        }

        .vehicle-card:hover .vehicle-image img {
            transform: scale(1.06);
        }

        .vehicle-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #526176;
        }

        .vehicle-placeholder i {
            font-size: 60px;
        }

        .status-badge {
            position: absolute;
            top: 14px;
            right: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            backdrop-filter: blur(8px);
        }

        .status-available {
            background: rgba(34, 197, 94, 0.95);
            color: #ffffff;
        }

        .status-service {
            background: rgba(37, 99, 235, 0.95);
            color: #ffffff;
        }

        .status-maintenance {
            background: rgba(220, 38, 38, 0.95);
            color: #ffffff;
        }

        .vehicle-content {
            padding: 22px;
        }

        .vehicle-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
        }

        .vehicle-name h3 {
            margin: 0 0 5px;
            color: #ffffff;
            font-size: 19px;
            font-weight: 800;
        }

        .vehicle-name span {
            color: #7f8da3;
            font-size: 13px;
        }

        .vehicle-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(245, 180, 0, 0.1);
            color: #f5b400;
            font-size: 17px;
        }

        .vehicle-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
            padding: 10px;
            border-radius: 10px;
            background: #151f30;
            color: #a9b4c5;
            font-size: 12px;
        }

        .info-item i {
            color: #f5b400;
            width: 15px;
            text-align: center;
        }

        .info-item span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .vehicle-button {
            width: 100%;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 11px;
            background: #f5b400;
            color: #101010;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
            transition: all 0.25s ease;
        }

        .vehicle-button:hover {
            background: #ffca28;
            color: #101010;
            transform: translateY(-2px);
        }

        .vehicle-button.disabled {
            background: #202b3c;
            color: #718096;
            cursor: not-allowed;
        }

        .empty-vehicles {
            max-width: 650px;
            margin: auto;
            padding: 60px 30px;
            text-align: center;
            background: #101827;
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 18px;
        }

        .empty-vehicles i {
            color: #f5b400;
            font-size: 50px;
            margin-bottom: 20px;
        }

        .empty-vehicles h3 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .empty-vehicles p {
            color: #7f8da3;
            margin: 0;
        }

        @media (max-width: 992px) {
            .fleet-header h1 {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .fleet-page {
                padding: 50px 15px 70px;
            }

            .fleet-header {
                margin-bottom: 35px;
            }

            .fleet-header h1 {
                font-size: 30px;
            }

            .fleet-header p {
                font-size: 14px;
            }

            .vehicle-image {
                height: 220px;
            }
        }
    </style>

    <div class="fleet-page">

        <div class="container">

            <div class="fleet-header">

                <div class="fleet-label">
                    <i class="fa-solid fa-car-side"></i>
                    Notre flotte
                </div>

                <h1>Découvrez nos véhicules</h1>

                <p>
                    Une flotte adaptée à vos déplacements,
                    avec confort, sécurité et disponibilité.
                </p>

            </div>

            <div class="fleet-grid">

                <div class="row g-4">

                    @forelse($vehicules as $vehicule)

                        <div class="col-md-6 col-lg-4">

                            <div class="vehicle-card">

                                <div class="vehicle-image">

                                    @if($vehicule->photo)

                                        <img
                                            src="{{ asset('storage/' . $vehicule->photo) }}"
                                            alt="{{ $vehicule->marque }} {{ $vehicule->modele }}"
                                        >

                                    @else

                                        <div class="vehicle-placeholder">
                                            <i class="fa-solid fa-car"></i>
                                        </div>

                                    @endif

                                    @if($vehicule->statut === 'disponible')

                                        <div class="status-badge status-available">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Disponible
                                        </div>

                                    @elseif($vehicule->statut === 'en_service')

                                        <div class="status-badge status-service">
                                            <i class="fa-solid fa-road"></i>
                                            En service
                                        </div>

                                    @else

                                        <div class="status-badge status-maintenance">
                                            <i class="fa-solid fa-screwdriver-wrench"></i>
                                            Maintenance
                                        </div>

                                    @endif

                                </div>

                                <div class="vehicle-content">

                                    <div class="vehicle-top">

                                        <div class="vehicle-name">

                                            <h3>
                                                {{ $vehicule->marque }}
                                                {{ $vehicule->modele }}
                                            </h3>

                                            <span>
                                                Véhicule TransitGo
                                            </span>

                                        </div>

                                        <div class="vehicle-icon">
                                            <i class="fa-solid fa-car-side"></i>
                                        </div>

                                    </div>

                                    <div class="vehicle-info">

                                        <div class="info-item">
                                            <i class="fa-solid fa-users"></i>

                                            <span>
                                                {{ $vehicule->nombre_places }} places
                                            </span>
                                        </div>

                                        <div class="info-item">
                                            <i class="fa-solid fa-palette"></i>

                                            <span>
                                                {{ $vehicule->couleur ?? 'Non précisée' }}
                                            </span>
                                        </div>

                                        <div class="info-item">
                                            <i class="fa-solid fa-id-card"></i>

                                            <span>
                                                {{ $vehicule->immatriculation }}
                                            </span>
                                        </div>

                                        <div class="info-item">
                                            <i class="fa-solid fa-shield-halved"></i>

                                            <span>
                                                Sécurisé
                                            </span>
                                        </div>

                                    </div>

                                    @if($vehicule->statut === 'disponible')

                                        <a href="#" class="vehicle-button">
                                            <i class="fa-solid fa-calendar-check"></i>
                                            Réserver ce véhicule
                                        </a>

                                    @else

                                        <span class="vehicle-button disabled">
                                            <i class="fa-solid fa-ban"></i>
                                            Véhicule indisponible
                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="empty-vehicles">

                                <i class="fa-solid fa-car-side"></i>

                                <h3>Aucun véhicule disponible</h3>

                                <p>
                                    Aucun véhicule n'est actuellement disponible
                                    dans notre flotte.
                                </p>

                            </div>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
