<x-app-layout>
    <!-- ===== HERO ===== -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="anim-fade delay-1">
                Voyagez <br /><span class="highlight">en toute confiance</span>
            </h1>
            <p class="anim-fade delay-2">
                Réservez votre transport en quelques clics. Choisissez parmi des milliers
                de chauffeurs et véhicules disponibles 24h/24.
            </p>
            <div class="hero-badges anim-fade delay-3">
                <span><i class="fas fa-star"></i> 4.9/5 (2 400+ avis)</span>
                <span><i class="fas fa-clock"></i> Support 24/7</span>
                <span><i class="fas fa-shield-alt"></i> Paiement sécurisé</span>
            </div>
        </div>
        <div class="hero-image anim-scale delay-4">
            <div class="image-content">
                {{-- <img src="../../public/build/ alt=""> --}}
                <img src="{{ asset('assets/images/voiture1.jfif') }}" alt="" class="">
                {{-- <i class="fas fa-car-side"></i> --}}
            </div>
            {{-- <div class="image-badge badge-top"><i class="fas fa-star"></i> 4.9 ★</div>

            <div class="image-badge badge-bottom"><i class="fas fa-clock"></i> 24/7</div> --}}
        </div>
    </section>

    <!-- ===== SEARCH ===== -->
    <section class="search-section anim-fade delay-3">
        <div class="search-card">
            <div class="search-row">
                <div class="form-group">
                    <label><i class="fas fa-map-pin"></i> Départ</label>
                    <input class="form-control" placeholder="Ville, adresse..." />
                </div>
                <div class="form-group">
                    <label><i class="fas fa-flag-checkered"></i> Arrivée</label>
                    <input class="form-control" placeholder="Ville, adresse..." />
                </div>
                <div class="form-group">
                    <label><i class="fas fa-calendar"></i> Date</label>
                    <input class="form-control" type="date" />
                </div>
                <button class="btn-primary"><i class="fas fa-search"></i> Rechercher</button>
            </div>
        </div>
    </section>

    <!-- ===== STATS ===== -->
    {{-- <div class="stats anim-fade delay-2">
        <div class="stat-item">
            <i class="fas fa-users"></i> <strong>2 400+</strong> chauffeurs
        </div>
        <div class="stat-item">
            <i class="fas fa-car"></i> <strong>3 800+</strong> véhicules
        </div>
        <div class="stat-item">
            <i class="fas fa-calendar-check"></i> <strong>15 600+</strong> trajets/mois
        </div>
        <div class="stat-item">
            <i class="fas fa-euro-sign"></i> <strong>98%</strong> satisfaction
        </div>
    </div> --}}

    <!-- ===== SERVICES ===== -->
    <section class="services anim-fade delay-2">
        <h2 class="section-title"><i class="fas fa-th-large"></i> Nos services</h2>
        <div class="service-grid">
            <div class="service-card">
                <div class="icon-wrapper"><i class="fas fa-bus"></i></div>
                <h3>Bus</h3>
                <p>Lignes Nationale</p>
                <span class="badge badge-gold">À partir de 5€</span>
            </div>
            <div class="service-card">
                <div class="icon-wrapper"><i class="fas fa-taxi"></i></div>
                <h3>Sprinter</h3>
                <p>Lignes Nationale, Regionale</p>
                <span class="badge badge-blue">Disponible 24h</span>
            </div>
            <div class="service-card">
                <div class="icon-wrapper"><i class="fas fa-taxi"></i></div>
                <h3>Crafter</h3>
                <p>Lignes Nationale, Regionale</p>
                <span class="badge badge-gold">Réservation rapide</span>
            </div>
            <div class="service-card">
                <div class="icon-wrapper"><i class="fas fa-scooter"></i></div>
                <h3>Mobilité douce</h3>
                <p></p>
                <span class="badge badge-blue">Écologique</span>
            </div>
        </div>
    </section>

    <!-- ===== IMAGE CARDS (avec visuels) ===== -->
    {{-- <section class="image-cards anim-fade delay-3">
        <h2 class="section-title"><i class="fas fa-images"></i> Découvrez nos destinations</h2>
        <div class="image-grid">
            <div class="image-card">
                <div class="img-placeholder" style="background:linear-gradient(135deg,#1a2a3a,#0d1a2a);">
                    <i class="fas fa-city"></i>
                    <div class="overlay"><span>📍 Paris</span></div>
                </div>
                <div class="card-body">
                    <h4>Paris</h4>
                    <p>130+ trajets quotidiens, 45 chauffeurs disponibles</p>
                </div>
            </div>
            <div class="image-card">
                <div class="img-placeholder" style="background:linear-gradient(135deg,#1a2a3a,#0d1a2a);">
                    <i class="fas fa-umbrella-beach"></i>
                    <div class="overlay"><span>🌴 Nice</span></div>
                </div>
                <div class="card-body">
                    <h4>Nice</h4>
                    <p>85+ trajets quotidiens, 32 chauffeurs disponibles</p>
                </div>
            </div>
            <div class="image-card">
                <div class="img-placeholder" style="background:linear-gradient(135deg,#1a2a3a,#0d1a2a);">
                    <i class="fas fa-mountain"></i>
                    <div class="overlay"><span>🏔️ Lyon</span></div>
                </div>
                <div class="card-body">
                    <h4>Lyon</h4>
                    <p>110+ trajets quotidiens, 38 chauffeurs disponibles</p>
                </div>
            </div>
        </div>
    </section> --}}

    <!-- ===== CHAUFFEURS ===== -->
    <section class="services anim-fade delay-3">
        <h2 class="section-title"><i class="fas fa-user-tie"></i> Nos chauffeurs</h2>
        <div class="chauffeur-grid">
            <div class="chauffeur-card">
                <div class="avatar"><i class="fas fa-user"></i></div>
                <h4>Marc Lefèvre</h4>
                <div class="rating"><i class="fas fa-star"></i> 4.9 (142 courses)</div>
                <span class="status status-online">Disponible</span>
            </div>
            <div class="chauffeur-card">
                <div class="avatar"><i class="fas fa-user"></i></div>
                <h4>Sophie Rivière</h4>
                <div class="rating"><i class="fas fa-star"></i> 4.8 (98 courses)</div>
                <span class="status status-online">Disponible</span>
            </div>
            <div class="chauffeur-card">
                <div class="avatar"><i class="fas fa-user"></i></div>
                <h4>Thomas Bernard</h4>
                <div class="rating"><i class="fas fa-star"></i> 4.7 (56 courses)</div>
                <span class="status status-offline">Indisponible</span>
            </div>
            <div class="chauffeur-card">
                <div class="avatar"><i class="fas fa-user"></i></div>
                <h4>Julie Petit</h4>
                <div class="rating"><i class="fas fa-star"></i> 4.9 (73 courses)</div>
                <span class="status status-online">Disponible</span>
            </div>
        </div>
    </section>

    <!-- ===== PRICING ===== -->
    <section class="services anim-fade delay-3">
        <h2 class="section-title"><i class="fas fa-tags"></i> Nos tarifs</h2>
        <div class="pricing-grid">
            <div class="pricing-card">
                <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Antsirabe
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 2h30</td>
                        <td class="prix">12 000 Ar</td>
                    </tr>
                <ul>
                    <li><i class="fas fa-check"></i> Bus standard</li>
                    <li><i class="fas fa-check"></i> Réservation en ligne</li>
                    <li><i class="fas fa-check"></i> Annulation 24h</li>
                </ul>
                <a href="#" class="btn-secondary">Choisir</a>
            </div>
            <div class="pricing-card popular">
                   <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Toamasina
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 4h30</td>
                        <td class="prix">25 000 Ar</td>
                    </tr>
                <ul>
                    <li><i class="fas fa-check"></i> VTC premium</li>
                    <li><i class="fas fa-check"></i> Chauffeur dédié</li>
                    <li><i class="fas fa-check"></i> Annulation gratuite</li>
                    <li><i class="fas fa-check"></i> Suivi en temps réel</li>
                </ul>
                <a href="#" class="btn-primary">Choisir</a>
            </div>
            <div class="pricing-card">
                <tr>
                        <td class="ville">
                            <i class="bi bi-geo-alt-fill"></i> Antananarivo → Mahajanga
                        </td>
                        <td class="duree"><i class="bi bi-clock"></i> 7h00</td>
                        <td class="prix">40 000 Ar</td>
                    </tr>
                <ul>
                    <li><i class="fas fa-check"></i> Véhicule haut de gamme</li>
                    <li><i class="fas fa-check"></i> Chauffeur expérimenté</li>
                    <li><i class="fas fa-check"></i> Priorité de réservation</li>
                    <li><i class="fas fa-check"></i> Facture fournie</li>
                </ul>
                <a href="#" class="btn-secondary">Choisir</a>
            </div>
        </div>
    </section>

    <!-- ===== TESTIMONIALS ===== -->
    <section class="services anim-fade delay-4">
        <h2 class="section-title"><i class="fas fa-quote-left"></i> Témoignages</h2>
        <div class="testimonial-grid">
            <div class="testimonial">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="text">"Service impeccable, réservation rapide et chauffeurs professionnels."</div>
                <div class="author">— Marie D.</div>
            </div>
            <div class="testimonial">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="text">"La plateforme est intuitive, je recommande vivement !"</div>
                <div class="author">— Jean P.</div>
            </div>
            <div class="testimonial">
                <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="text">"Je gère ma flotte facilement grâce à l'interface complète."</div>
                <div class="author">— Sophie R., agence</div>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <div class="cta-section anim-fade delay-5">
        <h2>Prêt à réserver ?</h2>
        <p>Rejoignez plus de 10 000 voyageurs satisfaits. Commencez dès maintenant.</p>
        <a href="{{ route('register') }}" class="btn-primary"><i class="fas fa-rocket"></i> Créer un compte</a>
    </div>

</x-app-layout>



