<x-app-layout>

<style>
/* ===== THEME JAUNE ===== */
body {
    background: #0b1120;
    min-height: 100vh;
}

.trajet-list {
    width: 100%;
    max-width: 1400px;
    margin: 40px auto;
    padding: 40px;
    background: #131c2b;
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,.05);
}

.trajet-item {
    background: #1a2744;
    border-radius: 18px;
    padding: 20px 25px;
    margin-bottom: 18px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    transition: .3s;
    border: 1px solid transparent;
}

.trajet-item:hover {
    transform: translateY(-5px);
    border-color: #ffb000;
    box-shadow: 0 10px 30px rgba(255,176,0,.15);
}

/* ===== INFORMATIONS TRAJET ===== */

.trajet-info {
    display: flex;
    align-items: center;
    gap: 18px;
}

.icon-ville {
    width: 55px;
    height: 55px;
    min-width: 55px;
    border-radius: 50%;

    background: #ffb00022;
    color: #ffb000;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 22px;
}

.ville-depart,
.ville-arrivee {
    color: #fff;
    font-size: 20px;
    font-weight: 700;
}

.arrow {
    color: #ffb000;
    margin: 0 10px;
}

.duree {
    color: #bfc7d5;
    display: flex;
    gap: 25px;
    margin-top: 8px;
    flex-wrap: wrap;
}

.duree i {
    color: #ffb000;
    margin-right: 5px;
}

/* ===== ACTIONS ===== */

.trajet-actions {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.prix {
    color: #ffb000;
    font-size: 24px;
    font-weight: bold;
    white-space: nowrap;
}

/* ===== BOUTON DETAIL ===== */

.btn-detail-trajet {
    background: linear-gradient(135deg, #ff990082, #ffc107);
    color: #111;

    padding: 12px 28px;
    border-radius: 50px;

    font-weight: bold;
    text-decoration: none;

    display: inline-flex;
    align-items: center;
    gap: 8px;

    transition: .3s;
}

.btn-detail-trajet:hover {
    transform: scale(1.05);
    color: #111;

    box-shadow: 0 8px 20px rgba(255,176,0,.25);
}

/* ===== RESPONSIVE ===== */

@media(max-width:768px) {

    .trajet-list {
        margin: 20px auto;
        padding: 20px;
    }

    .trajet-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }

    .trajet-info {
        width: 100%;
    }

    .trajet-actions {
        width: 100%;
        justify-content: space-between;
        gap: 1rem;
    }

    .prix {
        font-size: 20px;
    }

    .btn-detail-trajet {
        padding: 10px 20px;
    }
}

@media(max-width:480px) {

    .trajet-info {
        align-items: flex-start;
    }

    .ville-depart,
    .ville-arrivee {
        font-size: 17px;
    }

    .arrow {
        margin: 0 5px;
    }

    .trajet-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .prix {
        text-align: center;
    }

    .btn-detail-trajet {
        justify-content: center;
    }
}
</style>


<div class="trajet-list">

    @if($trajets->count() > 0)

        @foreach($trajets as $trajet)

            <div class="trajet-item">

                {{-- INFORMATIONS DU TRAJET --}}
                <div class="trajet-info">

                    <div class="icon-ville">
                        <i class="fas fa-bus"></i>
                    </div>

                    <div>

                        <div class="ville-depart">

                            {{ $trajet->depart }}

                            <span class="arrow">
                                <i class="fas fa-arrow-right"></i>
                            </span>

                            <span class="ville-arrivee">
                                {{ $trajet->destination }}
                            </span>

                        </div>


                        <div class="duree">

                            <span>
                                <i class="fas fa-calendar-alt"></i>
                                {{ \Carbon\Carbon::parse($trajet->date_depart)->format('d/m/Y') }}
                            </span>

                            <span>
                                <i class="fas fa-clock"></i>
                                {{ $trajet->heure_depart }}
                            </span>

                        </div>

                    </div>

                </div>


                {{-- PRIX + DETAIL --}}
                <div class="trajet-actions">

                    <div class="prix">
                        {{ number_format($trajet->prix, 0, ',', ' ') }} Ar
                    </div>


                    {{-- NOUVEAU : DETAIL AU LIEU DE RESERVER --}}
                    <a href="{{ route('trajets.show', $trajet->id) }}"
                       class="btn-detail-trajet">

                        <i class="fas fa-eye"></i>

                        Voir le détail

                    </a>

                </div>

            </div>

        @endforeach


    @else

        <div class="alert alert-warning text-center rounded-4">

            <i class="fas fa-exclamation-circle me-2"></i>

            Aucun trajet disponible.

        </div>

    @endif

</div>

</x-app-layout>
