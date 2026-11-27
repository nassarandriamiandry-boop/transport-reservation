
<x-app-layout>
<style>
    .hero {
        position: relative;
        min-height: 560px;
        display: flex;
        align-items: center;
        overflow: hidden;
        border-radius: 0 0 30px 30px;
        padding: 4rem 5rem;
    }

    .hero-video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100vh;
        object-fit: cover;
        z-index: 0;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(8, 12, 21, .95) 0%,
            rgba(8, 12, 21, .75) 45%,
            rgba(8, 12, 21, .35) 100%
        );
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 700px;
    }

    .hero-content h1 {
        font-size: clamp(2.5rem, 5.5vw, 3.8rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    .hero-content h1 .highlight {
        background: linear-gradient(90deg, #ffcc0079, #ffd700);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-content p {
        font-size: 1.1rem;
        color: #d0d8e6;
        margin: 1.2rem 0 1.8rem;
        max-width: 650px;
    }

    .hero-badges {
        display: flex;
        gap: 1.2rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }

    .hero-badges span {
        display: flex;
        align-items: center;
        gap: .4rem;
        font-size: .85rem;
        color: #d6dfed;
        background: rgba(16, 28, 44, .65);
        backdrop-filter: blur(8px);
        padding: .4rem 1rem;
        border-radius: 30px;
        border: 1px solid rgba(255,255,255,.08);
    }

    .btn-primary {
        background: linear-gradient(90deg, #ffcc007c, #ffd900);
        width: 100%;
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

    .hero-badges span i {
        color: #ffb400;
    }

    .chauffeur-photo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 0 auto 15px;
}

.btn-voir-chauffeur {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 15px;
    padding: 10px 18px;
    background: linear-gradient(90deg, #ffcc007c, #ffd900);
    color: #111;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 700;
    transition: 0.3s;
}

.btn-voir-chauffeur:hover {
    background: #ffc107;
    color: #111;
    transform: translateY(-2px);
}

    @media(max-width: 950px) {
        .hero {
            min-height: 520px;
            padding: 3rem 2rem;
            text-align: center;
        }

        .hero-content {
            max-width: 100%;
            margin: auto;
        }

        .hero-content p {
            margin-left: auto;
            margin-right: auto;
        }

        .hero-badges {
            justify-content: center;
        }
    }

    @media(max-width: 550px) {
        .hero {
            min-height: 560px;
            padding: 2.5rem 1.2rem;
        }

        .hero-badges {
            gap: .6rem;
        }

        .hero-badges span {
            font-size: .75rem;
        }
    }
</style>


<section class="hero">

    <video
        class="hero-video"
        autoplay
        muted
        loop
        playsinline
    >
        <source src="{{ asset('assets/videos/transitgo4.mp4') }}" type="video/mp4"
        >
    </video>

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <h1 class="anim-fade delay-1">
            Voyagez <br>
            <span class="highlight">
                en toute confiance
            </span>
        </h1>

        <p class="anim-fade delay-2">
            Réservez votre transport en quelques clics.
            Choisissez parmi des milliers de chauffeurs
            et véhicules disponibles 24h/24.
        </p>

        <div class="hero-badges anim-fade delay-3">

            <span>
                <i class="fas fa-star"></i>
                4.9/5 (2 400+ avis)
            </span>

            <span>
                <i class="fas fa-clock"></i>
                Support 24/7
            </span>

            <span>
                <i class="fas fa-shield-alt"></i>
                Paiement sécurisé
            </span>

        </div>

    </div>

</section>



<section class="search-section anim-fade delay-3">
    <div class="search-card">

        <form action="{{ route('trajets.recherche') }}" method="GET">

            <div class="search-row">

                <div class="form-group">
                    <label>
                        <i class="fas fa-map-pin"></i>
                        ville de départ
                    </label>

                    <input
                        type="text"
                        name="depart"
                        class="form-control"
                        placeholder="Toerana iaingana..."
                        value="{{ request('depart') }}"
                    >
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-flag-checkered"></i>
                        ville de destination
                    </label>

                    <input
                        type="text"
                        name="destination"
                        class="form-control"
                        placeholder="Toerana haleha..."
                        value="{{ request('destination') }}"
                    >
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-calendar"></i>
                        date de départ
                    </label>

                    <input
                        type="date"
                        name="date_depart"
                        class="form-control"
                        min="{{ date('Y-m-d') }}"
                        value="{{ request('date_depart') }}"
                    >
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-users"></i>
                        nombre de places
                    </label>

                    <input
                        type="number"
                        name="nombre_places"
                        class="form-control"
                        min="1"
                        placeholder="Isan'ny toerana"
                        value="{{ request('nombre_places') }}"
                    >
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-search"></i>
                    Rechercher
                </button>

            </div>

        </form>

    </div>
</section>



<section class="services anim-fade delay-2">

    <h2 class="section-title">
        <i class="fas fa-th-large"></i>
        Nos services
    </h2>

    <div class="service-grid">

        <div class="service-card">

            <div class="icon-wrapper">
                <i class="fas fa-bus"></i>
            </div>

            <h3>Bus</h3>

            <p>Lignes Nationale</p>

            <span class="badge badge-gold">
                À partir de 5€
            </span>

        </div>


        <div class="service-card">

            <div class="icon-wrapper">
                <i class="fas fa-taxi"></i>
            </div>

            <h3>Sprinter</h3>

            <p>Lignes Nationale, Regionale</p>

            <span class="badge badge-blue">
                Disponible 24h
            </span>

        </div>


        <div class="service-card">

            <div class="icon-wrapper">
                <i class="fas fa-taxi"></i>
            </div>

            <h3>Crafter</h3>

            <p>Lignes Nationale, Regionale</p>

            <span class="badge badge-gold">
                Réservation rapide
            </span>

        </div>


        <div class="service-card">

            <div class="icon-wrapper">
                <i class="fas fa-bus"></i>
            </div>

            <h3>Mobilité douce</h3>

            <p></p>

            <span class="badge badge-blue">
                Écologique
            </span>

        </div>

    </div>

</section>


<section class="services anim-fade delay-3">

<h2 class="section-title">
    <i class="fas fa-user-tie"></i>
    Nos chauffeurs
</h2>

<div class="chauffeur-grid">

    @forelse($chauffeurs as $chauffeur)

        <div class="chauffeur-card">

            @if($chauffeur->photo)

                <img
                    src="{{ asset('storage/' . $chauffeur->photo) }}"
                    alt="{{ $chauffeur->nom }}"
                    class="chauffeur-photo"
                >

            @else

                <div class="avatar">
                    <i class="fas fa-user"></i>
                </div>

            @endif


            <h4>
                {{ $chauffeur->nom }}
                {{ $chauffeur->prenom }}
            </h4>


            <div class="rating">
                <i class="fas fa-star"></i>
                Chauffeur TransitGo
            </div>




            @if($chauffeur->statut === 'disponible')

                <span class="status status-online">
                    Disponible
                </span>

            @elseif($chauffeur->statut === 'en_course')

                <span class="status status-offline">
                    En course
                </span>

            @else

                <span class="status status-offline">
                    Indisponible
                </span>

            @endif

            <div>
                <a
                    href="{{ route('chauffeurs.show', $chauffeur->id) }}"
                    class="btn-voir-chauffeur"
                >
                    <i class="fas fa-eye"></i>
                    Voir profil
                </a>

            </div>



        </div>

    @empty

        <p>
            Aucun chauffeur disponible pour le moment.
        </p>

    @endforelse

</div>


</section>



<section class="services anim-fade delay-3">

    <h2 class="section-title">
        <i class="fas fa-tags"></i>
        Nos tarifs
    </h2>

    <div class="pricing-grid">

        <div class="pricing-card">

            <div class="price">
                12 000 Ar
            </div>

            <p>
                <i class="fas fa-map-marker-alt"></i>
                Antananarivo → Antsirabe
            </p>

            <p>
                <i class="fas fa-clock"></i>
                2h30
            </p>

            <ul>
                <li>
                    <i class="fas fa-check"></i>
                    Bus standard
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Réservation en ligne
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Annulation 24h
                </li>
            </ul>

            <a href="#" class="btn-secondary">
                Choisir
            </a>

        </div>


        <div class="pricing-card popular">

            <div class="price">
                25 000 Ar
            </div>

            <p>
                <i class="fas fa-map-marker-alt"></i>
                Antananarivo → Toamasina
            </p>

            <p>
                <i class="fas fa-clock"></i>
                4h30
            </p>

            <ul>
                <li>
                    <i class="fas fa-check"></i>
                    VTC premium
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Chauffeur dédié
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Annulation gratuite
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Suivi en temps réel
                </li>
            </ul>

            <a href="#" class="btn-primary">
                Choisir
            </a>

        </div>


        <div class="pricing-card">

            <div class="price">
                40 000 Ar
            </div>

            <p>
                <i class="fas fa-map-marker-alt"></i>
                Antananarivo → Mahajanga
            </p>

            <p>
                <i class="fas fa-clock"></i>
                7h00
            </p>

            <ul>
                <li>
                    <i class="fas fa-check"></i>
                    Véhicule haut de gamme
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Chauffeur expérimenté
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Priorité de réservation
                </li>

                <li>
                    <i class="fas fa-check"></i>
                    Facture fournie
                </li>
            </ul>

            <a href="#" class="btn-secondary">
                Choisir
            </a>

        </div>

    </div>

</section>


<section class="services anim-fade delay-4">

    <h2 class="section-title">
        <i class="fas fa-quote-left"></i>
        Témoignages
    </h2>

    <div class="testimonial-grid">

        <div class="testimonial">

            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>

            <div class="text">
                "Service impeccable, réservation rapide
                et chauffeurs professionnels."
            </div>

            <div class="author">
                — Marie D.
            </div>

        </div>


        <div class="testimonial">

            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>

            <div class="text">
                "La plateforme est intuitive,
                je recommande vivement !"
            </div>

            <div class="author">
                — Jean P.
            </div>

        </div>


        <div class="testimonial">

            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>

            <div class="text">
                "Je gère ma flotte facilement grâce
                à l'interface complète."
            </div>

            <div class="author">
                — Sophie R., agence
            </div>

        </div>

    </div>

</section>


<div class="cta-section anim-fade delay-5">

    <h2>
        Prêt à réserver ?
    </h2>

    <p>
        Rejoignez plus de 10 000 voyageurs satisfaits.
        Commencez dès maintenant.
    </p>

    <a
        href="{{ route('register') }}"
        class="btn-primary"
    >
        <i class="fas fa-rocket"></i>
        Créer un compte
    </a>

</div>


</x-app-layout>
