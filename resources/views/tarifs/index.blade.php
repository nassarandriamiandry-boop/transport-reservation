<x-app-layout>

    <style>
        .tarifs-page {
            min-height: calc(100vh - 80px);
            padding: 70px 20px 90px;
            background:
                radial-gradient(circle at 15% 10%, rgba(255, 180, 0, 0.07), transparent 28%),
                radial-gradient(circle at 85% 80%, rgba(37, 99, 235, 0.06), transparent 30%),
                #080d18;
        }

        .tarifs-container {
            max-width: 1150px;
            margin: auto;
        }

        .tarifs-header {
            text-align: center;
            margin-bottom: 45px;
            animation: fadeDown 0.8s ease both;
        }

        .tarifs-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #ffb400;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .tarifs-header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 42px;
            font-weight: 900;
            line-height: 1.2;
        }

        .tarifs-header h1 span {
            color: #ffb400;
        }

        .tarifs-header p {
            max-width: 620px;
            margin: 16px auto 0;
            color: #8c9ab0;
            font-size: 16px;
            line-height: 1.7;
        }

        .tarifs-decoration {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 20px;
        }

        .tarifs-decoration span {
            display: block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #ffb400;
            animation: pulseDot 1.8s infinite;
        }

        .tarifs-decoration span:nth-child(2) {
            animation-delay: .2s;
        }

        .tarifs-decoration span:nth-child(3) {
            width: 28px;
            border-radius: 20px;
            animation-delay: .4s;
        }

        .tarifs-decoration span:nth-child(4) {
            animation-delay: .6s;
        }

        .tarifs-decoration span:nth-child(5) {
            animation-delay: .8s;
        }

        .tarifs-card {
            background: rgba(15, 24, 39, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(10px);
            animation: fadeUp 0.8s .15s ease both;
        }

        .tarifs-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .tarifs-toolbar-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tarifs-toolbar-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: rgba(255, 180, 0, 0.1);
            color: #ffb400;
        }

        .tarifs-toolbar h2 {
            margin: 0;
            color: #ffffff;
            font-size: 18px;
            font-weight: 800;
        }

        .tarifs-toolbar small {
            display: block;
            color: #65748a;
            margin-top: 3px;
            font-size: 11px;
        }

        .search-box {
            position: relative;
            width: 310px;
        }

        .search-box input {
            width: 100%;
            height: 45px;
            padding: 0 18px 0 45px;
            border-radius: 12px;
            background: #111d2d;
            border: 1px solid rgba(255, 255, 255, 0.07);
            color: #ffffff;
            outline: none;
            transition: all .3s ease;
        }

        .search-box input::placeholder {
            color: #627188;
        }

        .search-box input:focus {
            border-color: rgba(255, 180, 0, 0.6);
            box-shadow: 0 0 0 4px rgba(255, 180, 0, 0.08);
            background: #142033;
        }

        .search-box i {
            position: absolute;
            left: 17px;
            top: 50%;
            transform: translateY(-50%);
            color: #ffb400;
        }

        .table-wrapper {
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 17px;
            background: #0d1726;
        }

        .table-scroll {
            overflow-x: auto;
        }

        .table-tarifs {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        .table-tarifs thead {
            background: #131f31;
        }

        .table-tarifs thead th {
            padding: 17px 20px;
            color: #8492a8;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            text-align: center;
        }

        .table-tarifs thead th:first-child {
            text-align: left;
        }

        .table-tarifs tbody tr {
            position: relative;
            transition: all .3s ease;
            animation: rowAppear .6s ease both;
        }

        .table-tarifs tbody tr:nth-child(1) { animation-delay: .1s; }
        .table-tarifs tbody tr:nth-child(2) { animation-delay: .15s; }
        .table-tarifs tbody tr:nth-child(3) { animation-delay: .2s; }
        .table-tarifs tbody tr:nth-child(4) { animation-delay: .25s; }
        .table-tarifs tbody tr:nth-child(5) { animation-delay: .3s; }
        .table-tarifs tbody tr:nth-child(6) { animation-delay: .35s; }
        .table-tarifs tbody tr:nth-child(7) { animation-delay: .4s; }
        .table-tarifs tbody tr:nth-child(8) { animation-delay: .45s; }
        .table-tarifs tbody tr:nth-child(9) { animation-delay: .5s; }
        .table-tarifs tbody tr:nth-child(10) { animation-delay: .55s; }
        .table-tarifs tbody tr:nth-child(11) { animation-delay: .6s; }
        .table-tarifs tbody tr:nth-child(12) { animation-delay: .65s; }

        .table-tarifs tbody tr:hover {
            background: rgba(255, 180, 0, 0.045);
            transform: translateX(5px);
        }

        .table-tarifs tbody td {
            padding: 17px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.055);
            text-align: center;
            vertical-align: middle;
        }

        .table-tarifs tbody tr:last-child td {
            border-bottom: none;
        }

        .route-cell {
            display: flex;
            align-items: center;
            gap: 13px;
            text-align: left;
        }

        .route-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: rgba(255, 180, 0, 0.09);
            color: #ffb400;
            transition: all .3s ease;
        }

        .table-tarifs tbody tr:hover .route-icon {
            background: #ffb400;
            color: #101722;
            transform: rotate(-6deg) scale(1.08);
        }

        .route-name {
            color: #f1f5f9;
            font-size: 13px;
            font-weight: 700;
        }

        .route-name small {
            display: block;
            margin-top: 3px;
            color: #627188;
            font-size: 10px;
            font-weight: 500;
        }

        .duration {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 30px;
            background: #131f31;
            color: #91a0b5;
            font-size: 12px;
        }

        .duration i {
            color: #ffb400;
        }

        .price {
            color: #ffb400;
            font-size: 15px;
            font-weight: 900;
            white-space: nowrap;
        }

        .price span {
            color: #718096;
            font-size: 10px;
            font-weight: 600;
            margin-left: 3px;
        }

        .price-arrow {
            color: #536278;
            font-size: 11px;
            margin-left: 8px;
            transition: transform .3s ease;
        }

        .table-tarifs tbody tr:hover .price-arrow {
            color: #ffb400;
            transform: translateX(4px);
        }

        .tarifs-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }

        .tarifs-info {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #64748b;
            font-size: 11px;
        }

        .tarifs-info i {
            color: #22c55e;
        }

        .tarifs-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #ffb400;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            transition: all .3s ease;
        }

        .tarifs-cta:hover {
            color: #ffc52e;
            transform: translateX(4px);
        }

        .no-result {
            display: none;
            padding: 45px 20px;
            text-align: center;
            color: #65748a;
        }

        .no-result i {
            display: block;
            color: #ffb400;
            font-size: 35px;
            margin-bottom: 12px;
        }

        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(35px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes rowAppear {
            from {
                opacity: 0;
                transform: translateX(-15px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulseDot {
            0%, 100% {
                opacity: .4;
                transform: scale(.8);
            }

            50% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        @media (max-width: 768px) {
            .tarifs-page {
                padding: 45px 15px 60px;
            }

            .tarifs-header h1 {
                font-size: 31px;
            }

            .tarifs-header p {
                font-size: 14px;
            }

            .tarifs-card {
                padding: 18px;
                border-radius: 18px;
            }

            .tarifs-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search-box {
                width: 100%;
            }

            .tarifs-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .tarifs-header h1 {
                font-size: 27px;
            }

            .tarifs-toolbar h2 {
                font-size: 16px;
            }

            .table-tarifs {
                min-width: 620px;
            }
        }
    </style>

    <div class="tarifs-page">

        <div class="tarifs-container">

            <div class="tarifs-header">

                <div class="tarifs-label">
                    <i class="fas fa-tags"></i>
                    Tarifs TransitGo
                </div>

                <h1>
                    Voyagez au <span>meilleur prix</span>
                </h1>

                <p>
                    Découvrez nos tarifs pour vos trajets à Madagascar.
                    Des prix simples, transparents et sans mauvaise surprise.
                </p>

                <div class="tarifs-decoration">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

            </div>

            <div class="tarifs-card">

                <div class="tarifs-toolbar">

                    <div class="tarifs-toolbar-title">

                        <div class="tarifs-toolbar-icon">
                            <i class="fas fa-route"></i>
                        </div>

                        <div>
                            <h2>Grille tarifaire</h2>
                            <small>Consultez les prix de nos principaux trajets</small>
                        </div>

                    </div>

                    <div class="search-box">
                        <i class="fas fa-search"></i>

                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Rechercher une ville..."
                        >
                    </div>

                </div>

                <div class="table-wrapper">

                    <div class="table-scroll">

                        <table class="table-tarifs">

                            <thead>

                                <tr>

                                    <th>
                                        <i class="fas fa-location-dot"></i>
                                        Trajet
                                    </th>

                                    <th>
                                        <i class="fas fa-clock"></i>
                                        Durée
                                    </th>

                                    <th>
                                        <i class="fas fa-ticket"></i>
                                        Prix
                                    </th>

                                </tr>

                            </thead>

                            <tbody id="tarifsTable">

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Toamasina
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            4h30
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            25 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Antsirabe
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            2h30
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            12 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Fianarantsoa
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            6h00
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            35 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Mahajanga
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            7h00
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            40 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Toliara
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            9h00
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            50 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Antsiranana
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            12h00
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            65 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Nosy Be
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            14h00
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            75 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Morondava
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            8h00
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            45 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Vatomandry
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            8h30
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            48 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Manakara
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            3h00
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            18 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Ambanja
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            9h00
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            50 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="route-cell">
                                            <div class="route-icon">
                                                <i class="fas fa-route"></i>
                                            </div>

                                            <div class="route-name">
                                                Antananarivo → Tolagnaro
                                                <small>Route nationale</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="duration">
                                            <i class="fas fa-clock"></i>
                                            9h00
                                        </span>
                                    </td>

                                    <td>
                                        <span class="price">
                                            50 000 <span>Ar</span>
                                        </span>
                                        <i class="fas fa-arrow-right price-arrow"></i>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <div class="no-result" id="noResult">
                        <i class="fas fa-route"></i>
                        Aucun trajet trouvé
                    </div>

                </div>

                <div class="tarifs-footer">

                    <div class="tarifs-info">
                        <i class="fas fa-circle-check"></i>
                        Tarifs indicatifs — peuvent varier selon le trajet
                    </div>

                    <a href="{{ route('trajets') }}" class="tarifs-cta">
                        Voir les trajets
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const rows = document.querySelectorAll('#tarifsTable tr');
        const noResult = document.getElementById('noResult');

        searchInput.addEventListener('input', function () {

            const search = this.value.toLowerCase().trim();
            let visibleRows = 0;

            rows.forEach(row => {

                const text = row.textContent.toLowerCase();

                if (text.includes(search)) {
                    row.style.display = '';
                    visibleRows++;
                } else {
                    row.style.display = 'none';
                }

            });

            noResult.style.display = visibleRows === 0 ? 'block' : 'none';

        });
    </script>

</x-app-layout>
