<x-app-layout>

        <style>
        /* ===== THEME JAUNE ===== */
/* ===== PAGE TARIFS ===== */
.tarifs-page {
    background: #0f0c29;
    min-height: calc(100vh - 80px);
    padding: 40px 20px;
}


/* ===== CARTE TARIFS ===== */
.tarifs-card {
    max-width: 850px;
    width: 100%;
    margin: 0 auto;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
    background: #1a1a2e;
    padding: 35px 40px;
    border: 1px solid rgba(255, 215, 0, 0.15);
    transition: transform 0.2s;
}

.tarifs-card:hover {
    transform: translateY(-5px);
}


/* ===== HEADER ===== */
.tarifs-header {
    text-align: center;
    margin-bottom: 30px;
}

.tarifs-header h2 {
    font-weight: 700;
    color: #ffd700;
    text-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
}

.tarifs-header h2 i {
    color: #ffd700;
}

.tarifs-header p {
    color: #aaa;
    font-size: 0.95rem;
}

.star-decoration {
    color: #ffd700;
    font-size: 0.8rem;
    letter-spacing: 2px;
}


/* ===== TABLEAU ===== */
.table-tarifs {
    width: 100%;
    border-collapse: collapse;
    color: #fff;
}

.table-tarifs thead th {
    background: #16213e;
    color: #ffd700;
    font-weight: 600;
    padding: 15px 20px;
    border-bottom: 2px solid rgba(255, 215, 0, 0.2);
    text-align: center;
}

.table-tarifs thead th:first-child {
    text-align: left;
}


.table-tarifs tbody td {
    padding: 14px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    text-align:center;
    color:#ddd;
    vertical-align:middle;
}

.table-tarifs tbody td:first-child {
    text-align:left;
}


.table-tarifs tbody tr:hover {
    background:rgba(255,215,0,0.05);
}


.table-tarifs tbody tr:last-child td {
    border-bottom:none;
}


/* ===== VILLE ===== */
.table-tarifs .ville {
    color:#fff;
    font-weight:500;
}

.table-tarifs .ville i {
    color:#ffd700;
    margin-right:8px;
}


/* ===== PRIX ===== */
.table-tarifs .prix {
    color:#ffd700;
    font-weight:700;
    font-size:1.05rem;
}


/* ===== DUREE ===== */
.table-tarifs .duree {
    color:#8a9bb5;
    font-size:0.9rem;
}

.table-tarifs .duree i {
    color:#ffd700;
    margin-right:5px;
}


/* ===== TABLE RESPONSIVE ===== */
.table-responsive-custom {
    overflow-x:auto;
    border-radius:12px;
    background:#16213e;
    padding:5px;
}


/* ===== SEARCH ===== */
.search-box {
    position:relative;
    margin-bottom:25px;
}


.search-box input {
    width:100%;
    padding:14px 20px 14px 50px;
    border-radius:50px;
    background:#16213e;
    border:1px solid #2a3a5e;
    color:#fff;
    font-size:1rem;
    transition:0.3s;
}


.search-box input:focus {
    border-color:#ffd700;
    box-shadow:0 0 0 0.25rem rgba(255,215,0,0.25);
    outline:none;
    background:#1a2744;
}


.search-box input::placeholder {
    color:#6c7a9a;
}


.search-box i {
    position:absolute;
    left:20px;
    top:50%;
    transform:translateY(-50%);
    color:#ffd700;
    font-size:1.2rem;
}



/* ===== SCROLLBAR ===== */
::-webkit-scrollbar {
    width:8px;
    height:8px;
}


::-webkit-scrollbar-track {
    background:#1a1a2e;
}


::-webkit-scrollbar-thumb {
    background:#ffd700;
    border-radius:10px;
}


::-webkit-scrollbar-thumb:hover {
    background:#f7971e;
}



/* ===== RESPONSIVE ===== */
@media(max-width:768px){

    .tarifs-page {
        padding:25px 15px;
    }

    .tarifs-card {
        padding:20px;
    }

    .table-tarifs thead th,
    .table-tarifs tbody td {
        padding:10px 12px;
        font-size:0.85rem;
    }

}



@media(max-width:576px){

    .tarifs-card {
        padding:15px;
    }


    .table-tarifs thead th,
    .table-tarifs tbody td {
        padding:8px 10px;
        font-size:0.75rem;
    }


    .table-tarifs .prix {
        font-size:0.85rem;
    }

}
    </style>

    <div class="tarifs-card">

        <!-- En-tête -->
        <div class="tarifs-header">
            <h2><i class="bi bi-tags-fill"></i> Nos Tarifs</h2>
            <p>Découvrez nos prix pour vos trajets à Madagascar</p>
            <div class="star-decoration">✦ ✦ ✦ ✦ ✦</div>
        </div>

        <!-- Barre de recherche -->
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Rechercher une ville..." id="searchInput">
        </div>

        <!-- Tableau des tarifs -->
        <div class="table-responsive-custom">
            <table class="table-tarifs">
                <thead>
                    <tr>
                        <th style="width:50%;"><i class="bi bi-geo-alt"></i> Trajet</th>
                        <th style="width:25%;"><i class="bi bi-clock"></i> Durée</th>
                        <th style="width:25%;"><i class="bi bi-ticket"></i> Prix (Ar)</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Antananarivo → Toamasina -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Toamasina
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 4h30</td>
                        <td class="prix">25 000 Ar</td>
                    </tr>

                    <!-- Antananarivo → Antsirabe -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Antsirabe
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 2h30</td>
                        <td class="prix">12 000 Ar</td>
                    </tr>

                    <!-- Antananarivo → Fianarantsoa -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Fianarantsoa
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 6h00</td>
                        <td class="prix">35 000 Ar</td>
                    </tr>

                    <!-- Antananarivo → Mahajanga -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Mahajanga
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 7h00</td>
                        <td class="prix">40 000 Ar</td>
                    </tr>

                    <!-- Antananarivo → Toliara -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Toliara
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 9h00</td>
                        <td class="prix">50 000 Ar</td>
                    </tr>

                    <!-- Antananarivo → Antsiranana -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Antsiranana
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 12h00</td>
                        <td class="prix">65 000 Ar</td>
                    </tr>

                    <!-- Antananarivo → Nosy Be -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Nosy Be
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 14h00</td>
                        <td class="prix">75 000 Ar</td>
                    </tr>

                    <!-- Antananarivo → Morondava -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Morondava
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 8h00</td>
                        <td class="prix">45 000 Ar</td>
                    </tr>

                    <!-- Toamasina → Fianarantsoa -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Vatomandry
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 8h30</td>
                        <td class="prix">48 000 Ar</td>
                    </tr>

                    <!-- Fianarantsoa → Manakara -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananrivo → Manakara
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 3h00</td>
                        <td class="prix">18 000 Ar</td>
                    </tr>

                    <!-- Mahajanga → Antsiranana -->
                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Ambanja
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 9h00</td>
                        <td class="prix">50 000 Ar</td>
                    </tr>

                    <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Tolagnaro
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 9h00</td>
                        <td class="prix">50 000 Ar</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>



