<x-app-layout>
<style>
    body {
        background: #0b1120;
    }

    .detail-container {
        max-width: 1100px;
        margin: 50px auto;
        padding: 20px;
    }

    .detail-card {
        background: #131c2b;
        border: 1px solid rgba(255, 176, 0, .25);
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0,0,0,.3);
    }

    .detail-header {
        padding: 35px;
        background: linear-gradient(
            135deg,
            #1a2744,
            #131c2b
        );
        border-bottom: 1px solid rgba(255,255,255,.05);
    }

    .detail-header h1 {
        color: #ffb000;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .detail-header p {
        color: #bfc7d5;
        margin: 0;
    }

    .route-box {
        padding: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 35px;
        flex-wrap: wrap;
    }

    .city {
        text-align: center;
    }

    .city-icon {
        width: 70px;
        height: 70px;
        margin: auto auto 12px;
        border-radius: 50%;
        background: rgba(255,176,0,.12);
        color: #ffb000;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .city h3 {
        color: white;
        font-weight: 700;
        margin: 0;
    }

    .city small {
        color: #9aa3b8;
    }

    .route-arrow {
        color: #ffb000;
        font-size: 30px;
    }

    .map-section {
        margin: 0 35px 30px;
        background: #1a2744;
        border: 1px solid rgba(255,255,255,.05);
        border-radius: 18px;
        overflow: hidden;
    }

    .map-header {
        padding: 20px 25px;
    }

    .map-header h3 {
        color: white;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .map-header h3 i {
        color: #ffb000;
        margin-right: 8px;
    }

    .map-header p {
        color: #9aa3b8;
        margin: 0;
    }

    .btn-itinerary {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 20px;
        background: #ffb000;
        color: #111;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 700;
        transition: .3s;
    }

    .btn-itinerary:hover {
        background: #ffc107;
        color: #111;
        transform: translateY(-2px);
    }

    .map-container {
        width: 100%;
        height: 400px;
    }

    .map-container iframe {
        display: block;
        width: 100%;
        height: 100%;
        border: 0;
    }

    .info-grid {
        padding: 0 35px 35px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .info-box {
        background: #1a2744;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid rgba(255,255,255,.05);
    }

    .info-box i {
        color: #ffb000;
        font-size: 22px;
        margin-right: 8px;
    }

    .info-label {
        color: #9aa3b8;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .info-value {
        color: white;
        font-size: 18px;
        font-weight: 700;
    }

    .price-box {
        margin: 0 35px 30px;
        padding: 20px;
        background: rgba(255,176,0,.08);
        border: 1px solid rgba(255,176,0,.2);
        border-radius: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .price-label {
        color: #bfc7d5;
    }

    .price {
        color: #ffb000;
        font-size: 28px;
        font-weight: 800;
    }

    .detail-actions {
        padding: 0 35px 35px;
        display: flex;
        justify-content: space-between;
        gap: 15px;
    }

    .btn-back {
        border: 1px solid #555;
        color: #ddd;
        padding: 12px 25px;
        border-radius: 50px;
        text-decoration: none;
    }

    .btn-back:hover {
        color: white;
        background: #222;
    }

    .btn-reserver {
        background: linear-gradient(
            135deg,
            #ff99007f,
            #ffc107
        );
        color: #111;
        padding: 13px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 800;
        transition: .3s;
    }

    .btn-reserver:hover {
        color: #111;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255,176,0,.3);
    }

    @media(max-width: 768px) {

        .detail-container {
            margin: 20px auto;
        }

        .route-box {
            gap: 20px;
        }

        .map-section {
            margin: 0 20px 25px;
        }

        .map-container {
            height: 300px;
        }

        .info-grid {
            grid-template-columns: 1fr;
            padding: 0 20px 25px;
        }

        .detail-header {
            padding: 25px 20px;
        }

        .price-box {
            margin: 0 20px 25px;
        }

        .detail-actions {
            padding: 0 20px 25px;
            flex-direction: column;
        }

        .btn-back,
        .btn-reserver {
            text-align: center;
        }
    }
</style>


<div class="detail-container">

    <div class="detail-card">

        <div class="detail-header">

            <h1>
                <i class="fas fa-bus"></i>
                Détails du trajet
            </h1>

            <p>
                Consultez les informations avant de réserver votre billet.
            </p>

        </div>


        <div class="route-box">

            <div class="city">

                <div class="city-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>

                <h3>
                    {{ $trajet->depart }}
                </h3>

                <small>
                    Départ
                </small>

            </div>


            <div class="route-arrow">

                <i class="fas fa-arrow-right"></i>

            </div>


            <div class="city">

                <div class="city-icon">
                    <i class="fas fa-location-dot"></i>
                </div>

                <h3>
                    {{ $trajet->destination }}
                </h3>

                <small>
                    Destination
                </small>

            </div>

        </div>


        <div class="map-section">

            <div class="map-header">

                <h3>
                    <i class="fas fa-map"></i>
                    Itinéraire du trajet
                </h3>

                <p>
                    {{ $trajet->depart }} → {{ $trajet->destination }}
                </p>

                {{-- <a
                    href="https://www.google.com/maps/dir/?api=1&origin={{ urlencode($trajet->depart . ', Madagascar') }}&destination={{ urlencode($trajet->destination . ', Madagascar') }}&travelmode=driving"
                    target="_blank"
                    class="btn-itinerary"
                >
                    <i class="fas fa-route"></i>
                    Voir l'itinéraire sur Google Maps
                </a> --}}

            </div>


            <div class="map-container">

                <iframe
                    src="https://www.google.com/maps?q={{ urlencode($trajet->depart . ' Madagascar') }}%20to%20{{ urlencode($trajet->destination . ' Madagascar') }}&output=embed"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>

            </div>

        </div>


        <div class="info-grid">

            <div class="info-box">

                <div class="info-label">
                    <i class="fas fa-calendar-alt"></i>
                    Date de départ
                </div>

                <div class="info-value">
                    {{ \Carbon\Carbon::parse($trajet->date_depart)->format('d/m/Y') }}
                </div>

            </div>


            <div class="info-box">

                <div class="info-label">
                    <i class="fas fa-clock"></i>
                    Heure de départ
                </div>

                <div class="info-value">
                    {{ $trajet->heure_depart }}
                </div>

            </div>


            <div class="info-box">

                <div class="info-label">
                    <i class="fas fa-ticket-alt"></i>
                    Tarif
                </div>

                <div class="info-value">
                    {{ number_format($trajet->prix, 0, ',', ' ') }} Ar
                </div>

            </div>

        </div>


        <div class="price-box">

            <span class="price-label">
                Prix par personne
            </span>

            <span class="price">
                {{ number_format($trajet->prix, 0, ',', ' ') }} Ar
            </span>

        </div>


        <div class="detail-actions">

            <a
                href="{{ route('trajets') }}"
                class="btn-back"
            >
                <i class="fas fa-arrow-left"></i>
                Retour aux trajets
            </a>


            <a
                href="{{ route('reservation', $trajet->id) }}"
                class="btn-reserver"
            >
                <i class="fas fa-ticket-alt"></i>
                Réserver ce trajet
            </a>

        </div>

    </div>

</div>
</x-app-layout>
