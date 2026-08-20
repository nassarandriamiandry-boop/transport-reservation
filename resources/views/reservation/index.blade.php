<x-app-layout>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Réservation - Transport</title>
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
            /* ============================================
               THEME & VARIABLES
            ============================================ */
            :root {
                --primary-gold: #ffd700;
                --primary-gold-dim: rgba(255, 215, 0, 0.15);
                --dark-bg: #0f1629;
                --card-bg: #1a2338;
                --card-border: rgba(255, 215, 0, 0.2);
                --seat-available: #2a3a5c;
                --seat-available-hover: #3a4e78;
                --seat-selected: #ffd700;
                --seat-reserved: #dc3545;
                --text-light: #e8e8e8;
                --text-muted: #9aa3b8;
                --danger: #ff6b6b;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                background: var(--dark-bg);
                color: var(--text-light);
                font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            /* ============================================
               LAYOUT PRINCIPAL
            ============================================ */
            .main-wrapper {
                flex: 1;
                display: flex;
                flex-direction: column;
                padding: 2rem 1rem;
            }

            .container-custom {
                max-width: 1200px;
                margin: 0 auto;
                width: 100%;
                flex: 1;
            }

            /* ============================================
               EN-TÊTE
            ============================================ */
            .page-header {
                text-align: center;
                margin-bottom: 2rem;
            }

            .page-header h1 {
                font-weight: 800;
                font-size: 2.2rem;
                color: var(--primary-gold);
                text-shadow: 0 0 40px rgba(255, 215, 0, 0.15);
            }

            .page-header h1 i {
                color: var(--primary-gold);
                margin-right: 0.5rem;
            }

            .page-header p {
                color: var(--text-muted);
                font-size: 1rem;
            }

            .divider-stars {
                color: var(--primary-gold);
                font-size: 0.8rem;
                letter-spacing: 4px;
                margin-top: 0.25rem;
            }

            /* ============================================
               CARTES
            ============================================ */
            .card-glass {
                background: var(--card-bg);
                border: 1px solid var(--card-border);
                border-radius: 20px;
                padding: 1.5rem 1.75rem;
                margin-bottom: 1.75rem;
                transition: box-shadow 0.3s ease;
            }

            .card-glass:hover {
                box-shadow: 0 8px 32px rgba(255, 215, 0, 0.06);
            }

            .card-title-custom {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                color: var(--primary-gold);
                font-size: 1.2rem;
                font-weight: 700;
                margin-bottom: 1.25rem;
            }

            .card-title-custom i {
                font-size: 1.4rem;
            }

            /* ============================================
               TRAJET
            ============================================ */
            .trip-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
                gap: 1rem;
            }

            .trip-item {
                background: rgba(255, 255, 255, 0.04);
                border-radius: 14px;
                padding: 0.9rem 1rem;
                border: 1px solid rgba(255, 255, 255, 0.06);
                text-align: center;
            }

            .trip-item small {
                display: block;
                font-size: 0.7rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: var(--text-muted);
                margin-bottom: 0.2rem;
            }

            .trip-item .value {
                font-weight: 700;
                font-size: 1.05rem;
                color: #fff;
            }

            .trip-item .value.gold {
                color: var(--primary-gold);
            }

            .trip-item .value i {
                margin-right: 0.3rem;
                font-size: 0.9rem;
            }

            /* ============================================
               DETAILS / SUMMARY - Bouton toggle natif
            ============================================ */
            details.seat-details {
                display: block;
                margin-top: 0.5rem;
            }

            details.seat-details summary {
                list-style: none;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.6rem;
                background: linear-gradient(135deg, var(--primary-gold), #f5c800);
                color: #111;
                font-weight: 700;
                padding: 0.85rem 1.5rem;
                border-radius: 14px;
                font-size: 1.05rem;
                transition: all 0.3s ease;
                box-shadow: 0 4px 16px rgba(255, 215, 0, 0.15);
                width: 100%;
                border: none;
                position: relative;
                user-select: none;
                letter-spacing: 0.3px;
            }

            details.seat-details summary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 24px rgba(255, 215, 0, 0.25);
                background: linear-gradient(135deg, #ffe033, #f5c800);
            }

            details.seat-details summary:active {
                transform: scale(0.97);
            }

            details.seat-details summary::-webkit-details-marker {
                display: none;
            }

            /* Icônes toggle */
            details.seat-details summary .summary-icon-open {
                display: inline;
            }

            details.seat-details summary .summary-icon-close {
                display: none;
            }

            details.seat-details[open] summary .summary-icon-open {
                display: none;
            }

            details.seat-details[open] summary .summary-icon-close {
                display: inline;
            }

            /* Badge compteur */
            details.seat-details summary .badge-count {
                background: rgba(0, 0, 0, 0.15);
                border-radius: 30px;
                padding: 0.1rem 0.7rem;
                font-size: 0.75rem;
                font-weight: 600;
                margin-left: auto;
            }

            /* Contenu du details - animation avec transition */
            details.seat-details .seat-details-content {
                padding-top: 1.5rem;
                animation: fadeSlideIn 0.4s ease;
            }

            @keyframes fadeSlideIn {
                from {
                    opacity: 0;
                    transform: translateY(-12px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* ============================================
               PLAN DU SPRINTER
            ============================================ */
            .seat-map-wrapper {
                max-width: 620px;
                margin: 0 auto;
            }

            .driver-badge {
                background: var(--primary-gold);
                color: #111;
                font-weight: 700;
                padding: 0.4rem 1.5rem;
                border-radius: 30px;
                display: inline-block;
                margin-bottom: 1.5rem;
                font-size: 0.9rem;
                letter-spacing: 0.5px;
            }

            .driver-badge i {
                margin-right: 0.4rem;
            }

            .seat-grid {
                display: flex;
                flex-direction: column;
                gap: 0.6rem;
                align-items: center;
            }

            .seat-row {
                display: flex;
                gap: 0.6rem;
                justify-content: center;
                flex-wrap: wrap;
            }

            .seat-row .aisle-spacer {
                width: 28px;
                flex-shrink: 0;
            }

            /* --- Boutons sièges --- */
            .seat-btn {
                width: 52px;
                height: 48px;
                border-radius: 12px 12px 6px 6px;
                border: 2px solid transparent;
                background: var(--seat-available);
                color: #b0c4de;
                font-weight: 700;
                font-size: 0.75rem;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.2s ease;
                position: relative;
                user-select: none;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            }

            .seat-btn:hover:not(.reserved):not(.disabled) {
                background: var(--seat-available-hover);
                transform: scale(1.04);
                border-color: rgba(255, 215, 0, 0.3);
            }

            .seat-btn:active:not(.reserved):not(.disabled) {
                transform: scale(0.96);
            }

            /* États */
            .seat-btn.available {
                background: var(--seat-available);
                border-color: rgba(255, 255, 255, 0.08);
            }

            .seat-btn.selected {
                background: var(--seat-selected);
                color: #111;
                border-color: #e6c200;
                box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.3), 0 4px 16px rgba(255, 215, 0, 0.15);
                transform: scale(1.02);
            }

            .seat-btn.reserved {
                background: var(--seat-reserved);
                color: rgba(255, 255, 255, 0.7);
                border-color: #b02a37;
                cursor: not-allowed;
                opacity: 0.85;
            }

            .seat-btn.reserved .lock-icon {
                position: absolute;
                top: -6px;
                right: -6px;
                font-size: 0.65rem;
                background: rgba(0, 0, 0, 0.6);
                border-radius: 50%;
                padding: 1px 4px;
                color: #fff;
            }

            .seat-btn.disabled {
                opacity: 0.4;
                cursor: not-allowed;
                transform: none !important;
            }

            /* Checkbox cachée */
            .seat-checkbox {
                position: absolute;
                opacity: 0;
                pointer-events: none;
            }

            .seat-checkbox:checked + .seat-btn {
                background: var(--seat-selected);
                color: #111;
                border-color: #e6c200;
                box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.3);
                transform: scale(1.02);
            }

            .seat-checkbox:disabled + .seat-btn {
                cursor: not-allowed;
                opacity: 0.85;
            }

            /* Dernière rangée (G1-G3) */
            .last-row .seat-btn {
                width: 56px;
            }

            /* ============================================
               LÉGENDE
            ============================================ */
            .legend {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 1.5rem 2.5rem;
                margin-top: 1.5rem;
                padding-top: 1.25rem;
                border-top: 1px solid rgba(255, 255, 255, 0.06);
            }

            .legend-item {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                color: var(--text-muted);
                font-size: 0.85rem;
            }

            .legend-dot {
                width: 20px;
                height: 20px;
                border-radius: 6px;
                flex-shrink: 0;
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .legend-dot.available {
                background: var(--seat-available);
            }
            .legend-dot.selected {
                background: var(--seat-selected);
            }
            .legend-dot.reserved {
                background: var(--seat-reserved);
            }

            .legend-hint {
                text-align: center;
                color: var(--text-muted);
                font-size: 0.8rem;
                margin-top: 0.75rem;
            }

            .legend-hint i {
                margin-right: 0.3rem;
            }

            /* ============================================
               FORMULAIRE
            ============================================ */
            .form-card {
                background: var(--card-bg);
                border: 1px solid var(--card-border);
                border-radius: 20px;
                padding: 1.75rem;
                position: sticky;
                top: 20px;
            }

            .form-card .form-title {
                color: var(--primary-gold);
                font-weight: 700;
                font-size: 1.1rem;
                margin-bottom: 1.25rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .form-control-custom {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 14px;
                padding: 0.7rem 1rem;
                color: #fff;
                transition: border-color 0.2s, box-shadow 0.2s;
                width: 100%;
            }

            .form-control-custom:focus {
                border-color: var(--primary-gold);
                box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.15);
                background: rgba(255, 255, 255, 0.07);
                color: #fff;
            }

            .form-control-custom::placeholder {
                color: var(--text-muted);
                font-size: 0.9rem;
            }

            .form-control-custom option {
                background: var(--card-bg);
                color: #fff;
            }

            .form-floating-custom {
                position: relative;
            }

            .form-floating-custom label {
                position: absolute;
                left: 1rem;
                top: 50%;
                transform: translateY(-50%);
                color: var(--text-muted);
                font-size: 0.9rem;
                pointer-events: none;
                transition: 0.2s;
                background: transparent;
                padding: 0 0.3rem;
            }

            .form-floating-custom .form-control-custom:focus + label,
            .form-floating-custom .form-control-custom:not(:placeholder-shown) + label {
                top: 0.3rem;
                transform: translateY(0);
                font-size: 0.7rem;
                color: var(--primary-gold);
                background: var(--card-bg);
                border-radius: 4px;
            }

            .form-floating-custom .form-control-custom:not(:placeholder-shown) {
                padding-top: 1.2rem;
                padding-bottom: 0.3rem;
            }

            /* Checkbox personnalisées */
            .form-check-custom {
                display: flex;
                align-items: center;
                gap: 0.6rem;
                padding: 0.4rem 0;
                color: var(--text-light);
            }

            .form-check-custom input[type="checkbox"] {
                width: 18px;
                height: 18px;
                accent-color: var(--primary-gold);
                border-radius: 4px;
                flex-shrink: 0;
            }

            .form-check-custom label {
                font-size: 0.92rem;
                cursor: pointer;
                margin: 0;
            }

            .form-check-custom .badge-option {
                font-size: 0.7rem;
                background: rgba(255, 215, 0, 0.15);
                color: var(--primary-gold);
                padding: 0.1rem 0.6rem;
                border-radius: 30px;
                margin-left: 0.3rem;
            }

            /* Total estimé */
            .total-box {
                background: rgba(255, 215, 0, 0.06);
                border: 1px solid rgba(255, 215, 0, 0.12);
                border-radius: 14px;
                padding: 0.8rem 1.2rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin: 1rem 0;
            }

            .total-box span:first-child {
                color: var(--text-muted);
                font-size: 0.9rem;
            }

            .total-box .total-price {
                color: var(--primary-gold);
                font-weight: 800;
                font-size: 1.3rem;
            }

            /* Bouton réserver */
            .btn-reserve {
                background: linear-gradient(135deg, #ffd700, #f5c800);
                border: none;
                color: #111;
                font-weight: 800;
                padding: 0.85rem 1.5rem;
                border-radius: 16px;
                width: 100%;
                font-size: 1.05rem;
                transition: all 0.3s ease;
                box-shadow: 0 4px 20px rgba(255, 215, 0, 0.2);
            }

            .btn-reserve:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 32px rgba(255, 215, 0, 0.3);
                background: linear-gradient(135deg, #ffe033, #f5c800);
                color: #111;
            }

            .btn-reserve:active {
                transform: scale(0.97);
            }

            .btn-reserve i {
                margin-right: 0.5rem;
            }

            .btn-reserve:disabled {
                opacity: 0.5;
                cursor: not-allowed;
                transform: none !important;
            }

            /* ============================================
               VALIDATION NATIVE HTML5
            ============================================ */
            .form-control-custom:user-invalid {
                border-color: var(--danger);
            }

            .form-control-custom:user-invalid + label {
                color: var(--danger);
            }

            .form-error-message {
                display: none;
                background: rgba(220, 53, 69, 0.15);
                border: 1px solid rgba(220, 53, 69, 0.3);
                border-radius: 12px;
                padding: 0.75rem 1rem;
                color: var(--danger);
                font-size: 0.9rem;
                margin-bottom: 1rem;
            }

            .form-error-message i {
                margin-right: 0.5rem;
            }

            .form-error-message.visible {
                display: block;
            }

            /* Message d'erreur pour les sièges */
            .seat-error {
                display: none;
                color: var(--danger);
                font-size: 0.85rem;
                text-align: center;
                margin-top: 0.5rem;
                padding: 0.4rem;
                background: rgba(220, 53, 69, 0.1);
                border-radius: 8px;
            }

            #reservationForm:invalid .seat-error {
                display: block;
            }

            /* Compteur de sièges */
            .selected-count-display {
                color: var(--text-muted);
                font-size: 0.85rem;
            }

            .selected-count-display .count {
                color: var(--primary-gold);
                font-weight: 700;
            }

            /* ============================================
               RESPONSIVE
            ============================================ */
            @media (max-width: 992px) {
                .trip-grid {
                    grid-template-columns: repeat(3, 1fr);
                }
                .form-card {
                    position: static;
                }
            }

            @media (max-width: 768px) {
                .main-wrapper {
                    padding: 1.5rem 0.75rem;
                }

                .card-glass {
                    padding: 1.25rem 1rem;
                }

                .page-header h1 {
                    font-size: 1.7rem;
                }

                .seat-btn {
                    width: 44px;
                    height: 42px;
                    font-size: 0.65rem;
                    border-radius: 10px 10px 5px 5px;
                }

                .seat-row .aisle-spacer {
                    width: 16px;
                }

                .seat-row {
                    gap: 0.4rem;
                }

                .last-row .seat-btn {
                    width: 48px;
                }

                .legend {
                    gap: 1rem;
                }

                .form-card {
                    padding: 1.25rem;
                }

                .trip-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                details.seat-details summary {
                    font-size: 0.9rem;
                    padding: 0.6rem 1.2rem;
                }
            }

            @media (max-width: 480px) {
                .seat-btn {
                    width: 38px;
                    height: 36px;
                    font-size: 0.6rem;
                    border-radius: 8px 8px 4px 4px;
                }

                .seat-row .aisle-spacer {
                    width: 10px;
                }

                .seat-row {
                    gap: 0.3rem;
                }

                .last-row .seat-btn {
                    width: 40px;
                }

                .driver-badge {
                    font-size: 0.75rem;
                    padding: 0.3rem 1rem;
                }

                .trip-item .value {
                    font-size: 0.9rem;
                }

                .total-box .total-price {
                    font-size: 1.1rem;
                }
            }

            /* ============================================
               FOOTER (hérité de x-app-layout)
            ============================================ */
            .main-wrapper {
                flex: 1;
            }

            .seat-checkbox:focus + .seat-btn {
                outline: 2px solid rgba(255, 215, 0, 0.5);
                outline-offset: 2px;
            }

            .seat-btn {
                transition: all 0.15s ease;
            }

            ::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            ::-webkit-scrollbar-track {
                background: var(--dark-bg);
            }
            ::-webkit-scrollbar-thumb {
                background: var(--primary-gold);
                border-radius: 10px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #e6c200;
            }
        </style>
    </head>
    <body>

        <div class="main-wrapper">
            <div class="container-custom">

                <!-- ========================= -->
                <!-- EN-TÊTE -->
                <!-- ========================= -->
                <div class="page-header">
                    <h1>
                        <i class="bi bi-ticket-perforated-fill"></i>
                        Réserver un billet
                    </h1>
                    <p>Choisissez vos sièges et finalisez votre réservation</p>
                    <div class="divider-stars">✦ ✦ ✦ ✦ ✦</div>
                </div>

                <!-- ========================= -->
                <!-- FORMULAIRE PRINCIPAL -->
                <!-- ========================= -->
                <form action="{{ route('reservations.store') }}" method="POST" id="reservationForm" novalidate>
                    @csrf
                    <input type="hidden" name="trajet_id" value="{{ $trajet->id }}">

                    <div class="row g-4">

                        <!-- ======================================== -->
                        <!-- COLONNE GAUCHE : TRAJET + PLAN SIÈGES    -->
                        <!-- ======================================== -->
                        <div class="col-lg-8">

                            <!-- ---- CARTE TRAJET ---- -->
                            <div class="card-glass">
                                <div class="card-title-custom">
                                    <i class="bi bi-bus-front-fill"></i>
                                    <span>Trajet sélectionné</span>
                                </div>
                                <div class="trip-grid">
                                    <div class="trip-item">
                                        <small><i class="bi bi-geo-alt-fill"></i> Départ</small>
                                        <div class="value">{{ $trajet->depart }}</div>
                                    </div>
                                    <div class="trip-item">
                                        <small><i class="bi bi-geo-alt-fill"></i> Destination</small>
                                        <div class="value">{{ $trajet->destination }}</div>
                                    </div>
                                    <div class="trip-item">
                                        <small><i class="bi bi-calendar3"></i> Date</small>
                                        <div class="value">{{ $trajet->date_depart }}</div>
                                    </div>
                                    <div class="trip-item">
                                        <small><i class="bi bi-clock"></i> Heure</small>
                                        <div class="value">{{ $trajet->heure_depart }}</div>
                                    </div>
                                    <div class="trip-item">
                                        <small><i class="bi bi-tag-fill"></i> Prix</small>
                                        <div class="value gold">{{ number_format($trajet->prix) }} Ar</div>
                                    </div>
                                </div>
                            </div>

                            <!-- ---- CARTE PLAN DES SIÈGES AVEC <details> ---- -->
                            <div class="card-glass">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div class="card-title-custom mb-0">
                                        <i class="bi bi-grid-3x3-gap-fill"></i>
                                        <span>Sélection des sièges</span>
                                    </div>
                                    @php
                                        $selectedSeats = old('places', session('selected_seats', []));
                                        $selectedCount = is_array($selectedSeats) ? count($selectedSeats) : 0;
                                    @endphp
                                    <span class="selected-count-display">
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                        <span class="count">{{ $selectedCount }}</span> siège(s) sélectionné(s)
                                    </span>
                                </div>

                                <!-- Balise details/summary native HTML5 -->
                                <details class="seat-details">
                                    <summary>
                                        <span class="summary-icon-open"><i class="bi bi-chevron-down"></i></span>
                                        <span class="summary-icon-close"><i class="bi bi-chevron-up"></i></span>
                                        <i class="bi bi-chair"></i>
                                        <span class="summary-text">Choisir mes sièges</span>
                                        <span class="badge-count">{{ $selectedCount }}</span>
                                    </summary>

                                    <!-- Contenu affiché lorsque details est ouvert -->
                                    <div class="seat-details-content">
                                        <div class="seat-map-wrapper">
                                            <!-- Conducteur -->
                                            <div class="text-center">
                                                <span class="driver-badge">
                                                    <i class="bi bi-person-fill"></i> Conducteur
                                                </span>
                                            </div>

                                            <!-- Grille des sièges -->
                                            <div class="seat-grid">

                                                @php
                                                    // Données simulées pour l'exemple
                                                    $reservedSeats = $placesReservees;
                                                    // Récupération des sièges sélectionnés depuis la session ou les anciennes valeurs
                                                    $selectedFromSession = session('selected_seats', []);
                                                    $oldSeats = old('places', []);
                                                    if (!empty($oldSeats)) {
                                                        $selectedFromSession = $oldSeats;
                                                    }
                                                    // Nombre maximum de sièges sélectionnables
                                                    $maxSeats = old('nombre_places', 1);
                                                    // Déterminer si on doit désactiver les sièges
                                                    $currentSelectedCount = is_array($selectedFromSession) ? count($selectedFromSession) : 0;
                                                @endphp

                                                @foreach(['A','B','C','D','E','F'] as $row)
                                                    <div class="seat-row">
                                                        @foreach([1,2,3,4] as $col)
                                                            @php
                                                                $seatId = $row . $col;
                                                                $isReserved = in_array($seatId, $reservedSeats);
                                                                $isSelected = in_array($seatId, $selectedFromSession);
                                                                $isDisabled = $isReserved || ($currentSelectedCount >= $maxSeats && !$isSelected);
                                                            @endphp

                                                            @if($col == 3)
                                                                <div class="aisle-spacer"></div>
                                                            @endif

                                                            <div style="position:relative;">
                                                                <input type="checkbox"
                                                                       class="seat-checkbox"
                                                                       id="seat_{{ $seatId }}"
                                                                       name="places[]"
                                                                       value="{{ $seatId }}"
                                                                       @if($isReserved) disabled @endif
                                                                       @if($isSelected) checked @endif
                                                                       @if($isDisabled && !$isReserved) disabled @endif>
                                                                <label class="seat-btn @if($isReserved) reserved @elseif($isSelected) selected @else available @endif"
                                                                       for="seat_{{ $seatId }}"
                                                                       data-seat="{{ $seatId }}">
                                                                    {{ $seatId }}
                                                                    @if($isReserved)
                                                                        <span class="lock-icon"><i class="bi bi-lock-fill"></i></span>
                                                                    @endif
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endforeach

                                                <!-- Dernière rangée : G1 G2 G3 -->
                                                <div class="seat-row last-row">
                                                    @foreach(['G1','G2','G3'] as $seatId)
                                                        @php
                                                            $isReserved = in_array($seatId, $reservedSeats);
                                                            $isSelected = in_array($seatId, $selectedFromSession);
                                                            $isDisabled = $isReserved || ($currentSelectedCount >= $maxSeats && !$isSelected);
                                                        @endphp
                                                        <div style="position:relative;">
                                                            <input type="checkbox"
                                                                   class="seat-checkbox"
                                                                   id="seat_{{ $seatId }}"
                                                                   name="places[]"
                                                                   value="{{ $seatId }}"
                                                                   @if($isReserved) disabled @endif
                                                                   @if($isSelected) checked @endif
                                                                   @if($isDisabled && !$isReserved) disabled @endif>
                                                            <label class="seat-btn @if($isReserved) reserved @elseif($isSelected) selected @else available @endif"
                                                                   for="seat_{{ $seatId }}"
                                                                   data-seat="{{ $seatId }}">
                                                                {{ $seatId }}
                                                                @if($isReserved)
                                                                    <span class="lock-icon"><i class="bi bi-lock-fill"></i></span>
                                                                @endif
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <!-- Message d'erreur pour les sièges -->
                                            {{-- <div class="seat-error">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                                Veuillez sélectionner au moins un siège.
                                            </div> --}}

                                            <!-- Légende -->
                                            <div class="legend">
                                                <span class="legend-item">
                                                    <span class="legend-dot available"></span>
                                                    Disponible
                                                </span>
                                                <span class="legend-item">
                                                    <span class="legend-dot selected"></span>
                                                    Sélectionnée
                                                </span>
                                                <span class="legend-item">
                                                    <span class="legend-dot reserved"></span>
                                                    Occupée
                                                </span>
                                            </div>
                                            <div class="legend-hint">
                                                <i class="bi bi-info-circle"></i>
                                                Cliquez sur un siège disponible pour le sélectionner
                                                <span class="d-block text-muted small">
                                                    Maximum : <strong>{{ $maxSeats }}</strong> siège(s)
                                                </span>
                                                <span class="d-block text-muted small mt-1">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                    Modifiez le nombre de places puis rafraîchissez la page pour mettre à jour
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </details>
                            </div>
                        </div>

                        <!-- ======================================== -->
                        <!-- COLONNE DROITE : FORMULAIRE             -->
                        <!-- ======================================== -->
                        <div class="col-lg-4">
                            <div class="form-card">

                                <div class="form-title">
                                    <i class="bi bi-pencil-square"></i>
                                    Confirmer la réservation
                                </div>

                                <!-- Message d'erreur général -->
                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                        <strong>Erreur :</strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Nombre de places -->
                                <div class="form-floating-custom mb-3">
                                    <select class="form-control-custom" id="nombre_places" name="nombre_places">
                                        @for($i = 1; $i <= 6; $i++)
                                            <option value="{{ $i }}" {{ old('nombre_places', 1) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                    <label for="nombre_places">
                                        <i class="bi bi-people-fill"></i> Nombre de places
                                    </label>
                                </div>

                                <!-- Téléphone -->
                                <div class="form-floating-custom mb-3">
                                    <input type="tel"
                                           class="form-control-custom"
                                           id="telephone"
                                           name="telephone"
                                           placeholder=" "
                                           value="{{ old('telephone') }}"
                                           pattern="[0-9+\s\-]{7,20}">
                                    <label for="telephone">
                                        <i class="bi bi-phone"></i> Téléphone
                                    </label>
                                    @error('telephone')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Options -->
                                <div class="mb-3">
                                    <div class="form-check-custom">
                                        <input type="checkbox" id="assurance" name="assurance" value="1" {{ old('assurance') ? 'checked' : '' }}>
                                        <label for="assurance">
                                            🛡 Assurance voyage
                                            <span class="badge-option">+2 000 Ar</span>
                                        </label>
                                    </div>
                                    <div class="form-check-custom">
                                        <input type="checkbox" id="bagage" name="bagage" value="1" {{ old('bagage') ? 'checked' : '' }}>
                                        <label for="bagage">
                                            🧳 Bagage supplémentaire
                                            <span class="badge-option">+1 500 Ar</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Conditions -->
                                <div class="form-check-custom mb-3">
                                    <input type="checkbox" id="terms" name="terms" value="1" required>
                                    <label for="terms">J'accepte les conditions générales</label>
                                    @error('terms')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Total estimé -->
                                <div class="total-box">
                                    <span>Total estimé</span>
                                    <span class="total-price">
                                        @php
                                            $total = $trajet->prix * (old('nombre_places', 1));
                                            if (old('assurance')) $total += 2000;
                                            if (old('bagage')) $total += 1500;
                                        @endphp
                                        {{ number_format($total) }} Ar
                                    </span>
                                </div>

                                <!-- Bouton réserver -->
                                <button type="submit" class="btn-reserve">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Réserver maintenant
                                </button>

                                <p class="text-center text-muted small mt-3 mb-0">
                                    <i class="bi bi-lock-fill me-1"></i>
                                    Paiement sécurisé
                                </p>

                            </div>
                        </div>

                    </div>
                </form>

            </div>
        </div>

    </body>
    </html>
</x-app-layout>
