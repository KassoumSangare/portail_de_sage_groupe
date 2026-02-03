@extends('frontend.layouts.base')

@section('title', 'Sages Groupe | Portail d\'Excellence')

@section('content')

<!-- HEADER -->
<header class="ux-header">
    <img src="{{ asset('assets/images/logo-sages-groupe.png') }}"
        width="auto"
        height="60"
        alt="Logo Sages Groupe">

    <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
        <i class="bi bi-list"></i>
    </button>

    <nav>
        <ul class="nav-links">
            <li><a href="#accueil">Accueil</a></li>
            <li><a href="#presentation">Présentation</a></li>
            <li class="dropdown">
                <a href="#services" aria-haspopup="true" aria-expanded="false">
                    Services <span class="dropdown-arrow">▾</span>
                </a>
                <div class="dropdown-menu" role="menu">
                    <a href="https://sageshome.ci/" role="menuitem">Sage Home</a>
                    <a href="" role="menuitem">Sage Voyage</a>
                    <a href="https://scisages.ci/" role="menuitem">Sage Construction</a>
                </div>
            </li>
          
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>
</header>

<!-- HERO SLIDER -->
<section class="hero-ux" id="accueil" aria-label="Bannière principale">
    <div class="slides-container">
        <div class="slide active">
            <img src="{{ asset('assets/images/immeuble.jpg') }}"
                alt="Immeubles Sages Groupe"
                loading="eager"
                width="1920"
                height="1080">
        </div>
        <div class="slide">
            <img src="{{ asset('assets/images/sageHome.jpg') }}"
                alt="Services Sage Home"
                loading="lazy"
                width="1920"
                height="1080">
        </div>
        <div class="slide">
            <img src="{{ asset('assets/images/construction.jpg') }}"
                alt="Services Sage Construction"
                loading="lazy"
                width="1920"
                height="1080">
        </div>
    </div>

    <div class="hero-overlay">
        <div class="reveal hero-content">
            <h1 class="section-title">Sages Groupe</h1>
            <p class="hero-subtitle">L'excellence réunie dans un seul temple</p>
            <a href="#services" class="btn-main btn-hero">Découvrir nos services</a>
        </div>
    </div>

    <!-- Indicateurs de slides -->
    <div class="slide-indicators" role="tablist" aria-label="Sélecteur de slides">
        <button class="indicator active" aria-label="Slide 1" data-slide="0"></button>
        <button class="indicator" aria-label="Slide 2" data-slide="1"></button>
    </div>
</section>

<!-- SERVICES -->
<section id="services" class="services-ux">
    <div class="container">
        <h2 class="section-title reveal">Nos Services</h2>
        <p class="section-subtitle reveal">Des solutions adaptées à tous vos besoins</p>

        <div class="services-grid">
            <article class="card reveal" data-delay="0">
                <div class="card-icon">
                    <i class="bi bi-house-heart icon-gold" aria-hidden="true"></i>
                </div>
                <h3>Sage Home</h3>
                <p>Vivez l'expérience du confort raffiné, au cœur de nos résidences sélectionnées avec soin.</p>
                <a href="https://sageshome.ci/" class="btn-main" target="_blank">
                    Découvrir <i class="bi bi-arrow-right"></i>
                </a>
            </article>

            <article class="card reveal" data-delay="100">
                <div class="card-icon">
                    <i class="bi bi-airplane icon-gold" aria-hidden="true"></i>
                </div>
                <h3>Sage Voyage</h3>
                <p>Voyagez sans stress avec nos services de conciergerie voyage.</p>
                <a href="" class="btn-main" target="_blank">
                    Découvrir <i class="bi bi-arrow-right"></i>
                </a>
            </article>

            <article class="card reveal" data-delay="200">
                <div class="card-icon">
                    <i class="bi bi-buildings icon-gold" aria-hidden="true"></i>
                </div>
                <h3>Sage Construction</h3>
                <p>Bâtir avec excellence grâce à notre expertise en construction.</p>
                <a href="https://scisages.ci/" class="btn-main" target="_blank">
                    Découvrir <i class="bi bi-arrow-right"></i>
                </a>
            </article>
        </div>
    </div>
</section>

<!-- PRESENTATION -->
<section id="presentation" class="presentation-section">
    <div class="container split">
        <div class="split-content reveal">
            <h2 class="section-title">Qui Sommes-Nous ?</h2>
            <p class="lead">Sages Groupe réunit trois pôles d'excellence pour répondre à tous vos besoins avec professionnalisme et engagement.</p>
            <ul class="features-list">
                <li><i class="bi bi-check-circle-fill"></i> Plus de 10 ans d'expérience</li>
                <li><i class="bi bi-check-circle-fill"></i> Équipe d'experts qualifiés</li>
                <li><i class="bi bi-check-circle-fill"></i> Service client personnalisé</li>
                <li><i class="bi bi-check-circle-fill"></i> Satisfaction garantie</li>
            </ul>
            <a href="#contact" class="btn-main">Nous contacter</a>
        </div>
        <div class="split-image reveal">
            <img src="{{ asset('assets/images/presentation.jpg') }}"
                alt="Présentation Sages Groupe"
                loading="lazy"
                width="600"
                height="400">
        </div>
    </div>
</section>

<!-- ENGAGEMENTS -->
<section class="engagements">
    <div class="container">
        <h2 class="section-title reveal">Nos Engagements</h2>
        <p class="section-subtitle reveal">Les valeurs qui nous guident au quotidien</p>

        <div class="engagement-grid">
            <article class="engagement-card reveal" data-delay="0">
                <div class="engagement-icon">
                    <i class="bi bi-star-fill"></i>
                </div>
                <h3>Excellence</h3>
                <p>Qualité supérieure garantie dans chacun de nos services et prestations.</p>
            </article>

            <article class="engagement-card reveal" data-delay="100">
                <div class="engagement-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h3>Transparence</h3>
                <p>Une relation basée sur la confiance et la communication claire.</p>
            </article>

            <article class="engagement-card reveal" data-delay="200">
                <div class="engagement-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3>Accompagnement</h3>
                <p>À vos côtés à chaque étape de votre projet, de A à Z.</p>
            </article>
        </div>
    </div>
</section>

<!-- STATISTIQUES (Nouvelle section) -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">

            <div class="stat-item reveal">
                <div class="stat-number" data-target="98">0</div>
                <div class="stat-label">% de satisfaction</div>
            </div>
            <div class="stat-item reveal">
                <div class="stat-number" data-target="10">0</div>
                <div class="stat-label">Ans d'expérience</div>
            </div>
            <div class="stat-item reveal">
                <div class="stat-number" data-target="50">0</div>
                <div class="stat-label">Experts qualifiés</div>
            </div>
        </div>
    </div>
</section>


<!-- CONTACT -->

<section id="contact" class="contact">
    <div class="container">
        <h2 class="section-title reveal">Contactez-nous</h2>
        <p class="section-subtitle reveal">Nous sommes à votre écoute pour répondre à toutes vos questions</p>

        <div class="contact-grid reveal">
            <!-- Carte Localisation -->
            <a href="https://maps.google.com/?q=Cocody,Abidjan" target="_blank" class="contact-card">
                <div class="contact-card-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <h3>Notre Adresse</h3>
                <p>Cocody, Abidjan</p>
                <p class="contact-detail">Côte d'Ivoire</p>
                <span class="contact-action">
                    Voir sur la carte <i class="bi bi-arrow-right"></i>
                </span>
            </a>

            <!-- Carte Téléphone -->
            <a href="tel:+225XXXXXXXXXX" class="contact-card">
                <div class="contact-card-icon">
                    <i class="bi bi-telephone-fill"></i>
                </div>
                <h3>Appelez-nous</h3>
                <p class="contact-number">+225 XX XX XX XX XX</p>
                <p class="contact-detail">Lun - Ven: 8h - 18h</p>
                <span class="contact-action">
                    Appeler maintenant <i class="bi bi-arrow-right"></i>
                </span>
            </a>

            <!-- Carte Email -->
            <a href="mailto:contact@sagesgroupe.com" class="contact-card">
                <div class="contact-card-icon">
                    <i class="bi bi-envelope-fill"></i>
                </div>
                <h3>Écrivez-nous</h3>
                <p>contact@sagesgroupe.com</p>
                <p class="contact-detail">Réponse sous 24h</p>
                <span class="contact-action">
                    Envoyer un email <i class="bi bi-arrow-right"></i>
                </span>
            </a>

            <!-- Carte WhatsApp -->
            <a href="https://wa.me/225XXXXXXXXXX" target="_blank" class="contact-card whatsapp">
                <div class="contact-card-icon">
                    <i class="bi bi-whatsapp"></i>
                </div>
                <h3>WhatsApp</h3>
                <p>Messagerie instantanée</p>
                <p class="contact-detail">Disponible 7j/7</p>
                <span class="contact-action">
                    Chatter maintenant <i class="bi bi-arrow-right"></i>
                </span>
            </a>
        </div>

        <!-- CTA supplémentaires -->
        <div class="contact-cta reveal">
            <div class="cta-box">
                <i class="bi bi-clock-fill"></i>
                <div>
                    <h4>Horaires d'ouverture</h4>
                    <p>Lundi - Vendredi: 8h00 - 17h00</p>
                    <p>Samedi: 9h00 - 13h00</p>
                </div>
            </div>
            <div class="cta-box">
                <i class="bi bi-headset"></i>
                <div>
                    <h4>Support client</h4>
                    <p>Une équipe dédiée à votre service</p>
                    <p>Assistance personnalisée</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="ux-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <img src="{{ asset('assets/images/logo-sages-groupe.png') }}"
                    alt="Logo Sages Groupe"
                    height="50"
                    loading="lazy">
                <p>L'excellence réunie dans un seul temple</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Nos Services</h4>
                <ul>
                    <li><a href="https://sageshome.ci/">Sage Home</a></li>
                    <li><a href="">Sage Voyage</a></li>
                    <li><a href="https://scisages.ci/">Sage Construction</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Liens Utiles</h4>
                <ul>
                    <li><a href="#presentation">À propos</a></li>
                    <li><a href="#references">Références</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="">Mentions légales</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Newsletter</h4>
                <p>Restez informé de nos actualités</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Votre email" required>
                    <button type="submit" class="btn-main">
                        <i class="bi bi-send"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Sages Groupe. Tous droits réservés |
                developed by <a href="https://www.ticafrique.ci/" target="_blank"
                    class="text-reset text-decoration-underline">Ticafrique</a>.</p>
        </div>
    </div>
</footer>

<!-- Bouton retour en haut -->
<button id="scrollToTop" class="scroll-to-top" aria-label="Retour en haut">
    <i class="bi bi-arrow-up"></i>
</button>

@endsection

@push('scripts')
<script src="{{ asset('js/main.js') }}" defer></script>
@endpush