<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TransitGo · Réservation transport</title>
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <script src="{{ asset('assets/sweatAlert/sweat.js') }}"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #080c15;
            color: #e8eff8;
            min-height: 100vh;
            line-height: 1.6;
        }
        a {
            text-decoration: none;
            color: inherit;
        }
        .app {
            max-width: 1450px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .flex{
            display: flex;
            gap: 1.3rem;
            align-items: center
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        @keyframes float {
            0%,
            100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
        }
        @keyframes glowPulse {
            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(255, 180, 0, 0.2);
            }
            50% {
                box-shadow: 0 0 0 20px rgba(255, 180, 0, 0);
            }
        }
        .anim-fade {
            animation: fadeUp 0.7s ease forwards;
            opacity: 0;
        }
        .anim-scale {
            animation: scaleIn 0.6s ease forwards;
            opacity: 0;
        }
        .delay-1 {
            animation-delay: 0.05s;
        }
        .delay-2 {
            animation-delay: 0.15s;
        }
        .delay-3 {
            animation-delay: 0.3s;
        }
        .delay-4 {
            animation-delay: 0.45s;
        }
        .delay-5 {
            animation-delay: 0.6s;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 5px;
            background: #080c15;
        }
        ::-webkit-scrollbar-thumb {
            background: #1a2a40;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #2a3a5a;
        }

        /* ===== HEADER / NAV ===== */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            flex-wrap: wrap;
            gap: 0.8rem;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 1.8rem;
            font-weight: 800;
            color: #f0f6ff;
        }
        .logo i {
            color: #ffb400;
            font-size: 2rem;
        }
        .logo span {
            background: linear-gradient(135deg, #ffd900be, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
            font-weight: 500;
            font-size: 0.95rem;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #8fa3c4;
            transition: color 0.2s;
            padding: 0.3rem 0;
            border-bottom: 2px solid transparent;
            position: relative;
        }
        .nav-links ::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #0098ff, #ff9000);
            transition: width 0.3s ease;
        }
        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }
        .nav-links:hover,
        .nav-links  {
            /* color: #ffd700; */
        }
        .btn-ghost {
            background: rgba(255, 180, 0, 0.08);
            border: 1px solid rgba(255, 180, 0, 0.15);
            color: #ffb400;
            padding: 0.4rem 1.6rem;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.2s;
            cursor: pointer;
            display: inline-block;
        }
        .btn-ghost:hover {
            background: rgba(255, 180, 0, 0.15);
        }
        .btn-primary {
            background: linear-gradient(135deg, #ffb300a9, #f59e00);
            border: none;
            color: #080c15;
            padding: 0.5rem 2rem;
            border-radius: 30px;
            font-weight: 700;
            transition: 0.2s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(255, 180, 0, 0.3);
        }
        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 24px rgba(255, 180, 0, 0.25);
        }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            color: #b0c4dd;
            padding: 0.5rem 1.8rem;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.2s;
            cursor: pointer;
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        /* ===== HERO ===== */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            padding: 2.5rem 0 3rem;
        }
        .hero-content h1 {
            font-size: clamp(2.5rem, 5.5vw, 3.8rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.02em;
        }
        .hero-content h1 .highlight {
            background: linear-gradient(135deg, #00e5ff, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-content p {
            font-size: 1.1rem;
            color: #95aacf;
            margin: 1.2rem 0 1.8rem;
            max-width: 90%;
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
            gap: 0.4rem;
            font-size: 0.85rem;
            color: #8fa3c4;
            background: rgba(16, 28, 44, 0.5);
            padding: 0.3rem 1rem;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.03);
        }
        .hero-badges span i {
            color: #ffb400;
        }

        /* ===== IMAGE PLACEHOLDER (avec effet visuel) ===== */
        .hero-image {
            width: 100%;
            max-width: 420px;
            aspect-ratio: 1/0.9;
            border-radius: 30px;
            background: linear-gradient(145deg, #1a2a3a, #0d1a2a);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border: 1px solid rgba(255, 180, 0, 0.06);
            box-shadow: inset 0 0 60px rgba(255, 180, 0, 0.02), 0 20px 40px rgba(0, 0, 0, 0.5);
            overflow: hidden;
        }
        .hero-image .image-content {
            text-align: center;
            padding: 1.5rem;
        }
        .hero-image .image-content i {
            font-size: 6rem;
            color: #ffb400;
            filter: drop-shadow(0 8px 30px rgba(255, 180, 0, 0.2));
            display: block;
            margin-bottom: 0.5rem;
        }
        .hero-image .image-content .tag {
            display: inline-block;
            background: rgba(255, 180, 0, 0.1);
            padding: 0.3rem 1.2rem;
            border-radius: 30px;
            font-size: 0.8rem;
            color: #ffb400;
            border: 1px solid rgba(255, 180, 0, 0.05);
        }
        .hero-image .image-badge {
            position: absolute;
            background: rgba(14, 24, 40, 0.85);
            backdrop-filter: blur(6px);
            padding: 0.4rem 1.2rem;
            border-radius: 30px;
            border: 1px solid rgba(255, 180, 0, 0.06);
            color: #b8ceec;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .hero-image .image-badge i {
            color: #ffb400;
            font-size: 0.9rem;
        }
        .badge-top {
            top: 5%;
            left: -2%;
        }
        .badge-bottom {
            bottom: 8%;
            right: -2%;
        }

        /* ===== SEARCH SECTION ===== */
        .search-section {
            padding: 1rem 0 2.5rem;
        }
        .search-card {
            background: rgba(16, 28, 44, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 2rem;
            border: 1px solid rgba(255, 180, 0, 0.06);
            box-shadow: 0 20px 40px -16px rgba(0, 0, 0, 0.6);
        }
        .search-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }
        .search-card .form-group label {
            display: block;
            font-size: 0.75rem;
            color: #8fa3c4;
            margin-bottom: 0.3rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .search-card .form-control {
            width: 100%;
            padding: 0.7rem 1rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(0, 0, 0, 0.3);
            color: #e8eff8;
            font-size: 0.95rem;
            transition: 0.2s;
        }
        .search-card .form-control:focus {
            outline: none;
            border-color: #ffb400;
            box-shadow: 0 0 0 3px rgba(255, 180, 0, 0.06);
        }
        .search-card .form-control::placeholder {
            color: #5a6f8e;
        }
        .search-card .btn-primary {
            padding: 0.7rem 2rem;
            animation: glowPulse 3s infinite;
            height: 100%;
        }

        /* ===== STATS ===== */
        .stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 1.5rem;
            padding: 2rem 0 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.03);
        }
        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: #b8ceec;
            font-weight: 500;
        }
        .stat-item i {
            color: #ffb400;
            font-size: 1.6rem;
        }
        .stat-item strong {
            font-size: 1.6rem;
            color: #f0f6ff;
            font-weight: 800;
        }

        /* ===== SERVICES ===== */
        .services {
            padding: 2.5rem 0 2rem;
        }
        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.8rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .section-title i {
            color: #ffb400;
        }
        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        .service-card {
            background: rgba(16, 28, 44, 0.4);
            border-radius: 20px;
            padding: 1.8rem 1.2rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.02);
            transition: 0.25s;
            position: relative;
            overflow: hidden;
        }
        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #ffb400, #ffd700);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .service-card:hover::before {
            opacity: 1;
        }
        .service-card:hover {
            transform: translateY(-6px);
            border-color: rgba(255, 180, 0, 0.06);
            background: rgba(16, 28, 44, 0.6);
        }
        .service-card .icon-wrapper {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: rgba(255, 180, 0, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.8rem;
            transition: 0.2s;
        }
        .service-card:hover .icon-wrapper {
            background: rgba(255, 180, 0, 0.12);
        }
        .service-card .icon-wrapper i {
            font-size: 2.2rem;
            color: #ffb400;
        }
        .service-card h3 {
            font-size: 1.1rem;
            margin-bottom: 0.2rem;
        }
        .service-card p {
            color: #7a90b2;
            font-size: 0.85rem;
        }
        .service-card .badge {
            display: inline-block;
            padding: 0.15rem 0.8rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }
        .badge-gold {
            background: rgba(255, 180, 0, 0.12);
            color: #ffb400;
        }
        .badge-blue {
            background: rgba(0, 150, 255, 0.12);
            color: #00b4ff;
        }

        /* ===== IMAGE CARDS (avec visuels) ===== */
        .image-cards {
            padding: 2rem 0 2.5rem;
        }
        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.8rem;
        }
        .image-card {
            border-radius: 20px;
            overflow: hidden;
            background: rgba(16, 28, 44, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.02);
            transition: 0.25s;
        }
        .image-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 180, 0, 0.06);
        }
        .image-card .img-placeholder {
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #ffb400;
            position: relative;
        }
        .image-card .img-placeholder .overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1rem;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.5));
        }
        .image-card .img-placeholder .overlay span {
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .image-card .card-body {
            padding: 1.2rem 1.5rem 1.5rem;
        }
        .image-card .card-body h4 {
            font-size: 1.1rem;
            margin-bottom: 0.3rem;
        }
        .image-card .card-body p {
            color: #7a90b2;
            font-size: 0.9rem;
        }

        /* ===== PRICING ===== */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 1.5rem;
            padding: 0.5rem 0 1rem;
        }
        .pricing-card {
            background: rgba(16, 28, 44, 0.4);
            border-radius: 20px;
            padding: 2rem 1.5rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.02);
            transition: 0.25s;
            position: relative;
        }
        .pricing-card:hover {
            border-color: rgba(255, 180, 0, 0.08);
        }
        .pricing-card.popular {
            border-color: rgba(255, 180, 0, 0.12);
            background: rgba(16, 28, 44, 0.6);
        }
        .pricing-card.popular::before {
            content: '⭐ Populaire';
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #ffb400, #f59e00);
            color: #080c15;
            padding: 0.2rem 1.2rem;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        .pricing-card .price {
            font-size: 2.5rem;
            font-weight: 800;
            color: #ffb400;
        }
        .pricing-card .price small {
            font-size: 1rem;
            color: #8fa3c4;
        }
        .pricing-card ul {
            list-style: none;
            margin: 1.2rem 0;
            text-align: left;
        }
        .pricing-card ul li {
            padding: 0.3rem 0;
            color: #b8ceec;
            font-size: 0.9rem;
        }
        .pricing-card ul li i {
            color: #ffb400;
            margin-right: 0.5rem;
            width: 1.2rem;
        }

        /* ===== CHAUFFEURS ===== */
        .chauffeur-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }
        .chauffeur-card {
            background: rgba(16, 28, 44, 0.4);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.02);
            transition: 0.25s;
        }
        .chauffeur-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 180, 0, 0.06);
        }
        .chauffeur-card .avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a2a3a, #0d1a2a);
            border: 2px solid rgba(255, 180, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.8rem;
            font-size: 1.8rem;
            color: #ffb400;
        }
        .chauffeur-card h4 {
            font-size: 1.1rem;
        }
        .chauffeur-card .rating {
            color: #ffb400;
            font-size: 0.9rem;
        }
        .chauffeur-card .status {
            display: inline-block;
            padding: 0.15rem 0.8rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-top: 0.3rem;
        }
        .status-online {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
        }
        .status-offline {
            background: rgba(255, 107, 107, 0.15);
            color: #ff6b6b;
        }

        /* ===== TESTIMONIALS ===== */
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }
        .testimonial {
            background: rgba(16, 28, 44, 0.4);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.02);
        }
        .testimonial .stars {
            color: #ffb400;
            margin-bottom: 0.5rem;
        }
        .testimonial .text {
            font-style: italic;
            color: #b8ceec;
        }
        .testimonial .author {
            margin-top: 0.8rem;
            font-weight: 600;
            color: #e8eff8;
        }

        /* ===== CTA ===== */
        .cta-section {
            background: linear-gradient(145deg, #0d1f30, #0a1628);
            border-radius: 30px;
            padding: 3rem 2.5rem;
            margin: 2rem 0 2.5rem;
            text-align: center;
            border: 1px solid rgba(255, 180, 0, 0.04);
        }
        .cta-section h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .cta-section p {
            color: #95aacf;
            max-width: 500px;
            margin: 0 auto 1.8rem;
        }

        /* ===== FOOTER ===== */
        .footer {
            padding: 2.5rem 0 1.2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.03);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }
        .footer h4 {
            color: #f0f6ff;
            margin-bottom: 1rem;
            font-size: 1rem;
        }
        .footer p,
        .footer a {
            color: #7a90b2;
            font-size: 0.9rem;
            line-height: 2;
        }
        .footer a:hover {
            color: #ffb400;
        }
        .footer .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        .footer .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            border: 1px solid rgba(255, 255, 255, 0.03);
        }
        .footer .social-links a:hover {
            background: rgba(255, 180, 0, 0.1);
            border-color: rgba(255, 180, 0, 0.1);
            color: #ffb400;
        }
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.8rem;
            padding-top: 1.2rem;
            color: #5a6f8e;
            font-size: 0.85rem;
        }
        .footer-bottom .legal {
            display: flex;
            gap: 1.5rem;
        }
        .footer-bottom .legal a {
            color: #5a6f8e;
            transition: 0.2s;
        }
        .footer-bottom .legal a:hover {
            color: #ffb400;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 950px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 1.5rem 0 2rem;
                gap: 1.5rem;
            }
            .hero-content p {
                max-width: 100%;
                margin-left: auto;
                margin-right: auto;
            }
            .hero-badges {
                justify-content: center;
            }
            .hero-image {
                max-width: 280px;
                margin: 0 auto;
            }
            .hero-image .image-content i {
                font-size: 4.5rem;
            }
            .search-row {
                grid-template-columns: 1fr 1fr;
            }
            .search-row .btn-primary {
                grid-column: span 2;
            }
            .navbar {
                flex-direction: column;
                align-items: center;
            }
            .nav-links {
                justify-content: center;
                gap: 1.2rem;
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
            .stats {
                justify-content: center;
            }
            .badge-top,
            .badge-bottom {
                display: none;
            }
        }
        @media (max-width: 550px) {
            .app {
                padding: 0 1rem;
            }
            .search-row {
                grid-template-columns: 1fr;
            }
            .search-row .btn-primary {
                grid-column: span 1;
            }
            .service-grid {
                grid-template-columns: 1fr 1fr;
                gap: 0.8rem;
            }
            .service-card {
                padding: 1rem 0.5rem;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .footer .social-links {
                justify-content: center;
            }
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
            .pricing-grid {
                grid-template-columns: 1fr;
            }
            .chauffeur-grid {
                grid-template-columns: 1fr 1fr;
            }
            .image-grid {
                grid-template-columns: 1fr;
            }
            .hero-image {
                max-width: 220px;
            }
            .hero-image .image-content i {
                font-size: 3.5rem;
            }
            .cta-section {
                padding: 2rem 1.2rem;
            }
            .cta-section h2 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="app">
        <!-- ===== HEADER / NAV ===== -->
        <header class="navbar">
            <div class="logo">
                <i class="fas fa-bolt"></i>
                <span>TransitGo</span>
            </div>
            <nav class="nav-links">
                <a href="{{ route('accueil') }}" class="active">Accueil</a>
                {{-- <a href="{{ route('reservation') }}">Réservation</a> --}}
                <a href="{{ route('tarif') }}">Tarifs</a>
                <a href="{{ route('trajets') }}">Trajets</a>
                <a href="{{ route('vehicules.index') }}">Vehicule</a>
                <a href="{{ route('notifications.index') }}" style="position: relative;">

                    Notifications

                    @php
                        $unreadNotifications = auth()->user()
                            ? auth()->user()->unreadNotifications()->count()
                            : 0;
                    @endphp

                    @if($unreadNotifications > 0)
                        <span style="
                            position: absolute;
                            top: -8px;
                            right: -12px;
                            background: #dc3545;
                            color: white;
                            min-width: 20px;
                            height: 20px;
                            padding: 2px 6px;
                            border-radius: 50px;
                            font-size: 11px;
                            font-weight: 700;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        ">
                            {{ $unreadNotifications }}
                        </span>
                    @endif

                </a>
            </nav>
            <div>


                @guest
                    <a href="{{ route('login') }}" class="btn-primary" style="margin-left:0.5rem;">
                        <i class="fas fa-right-to-bracket"></i> Se connecter
                    </a>
                @endguest

                @auth
                <div class="flex">
                    <a href="{{ route('profil') }}" class="btn-ghost"><i class="fa-solid fa-user"></i> {{ Auth::user()->name }}</a>
                     <form action="{{ route('logout') }}" method="post">
                    @csrf
                    @method('POST')
                    <button type="submit" class="btn-ghost"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
                </form>

                </div>

                @endauth
            </div>
        </header>


    <div>
        {{ $slot }}
    </div>

            <!-- ===== FOOTER ===== -->
        <footer class="footer">
            <div class="footer-grid">
                <div>
                    <div class="logo" style="font-size:1.5rem;margin-bottom:0.5rem;">
                        <i class="fas fa-bolt"></i>
                        <span>TransitGo</span>
                    </div>
                    <p style="max-width:300px;">Plateforme de réservation de transport. Voyagez sereinement avec des chauffeurs de confiance.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div>
                    <h4>Navigation</h4>
                    <a href="#">Accueil</a><br />
                    <a href="#">Réservation</a><br />
                    <a href="#">Tarifs</a><br />
                    <a href="#">Chauffeurs</a><br />
                    <a href="#">Contact</a>
                </div>
                <div>
                    <h4>Services</h4>
                    <a href="#">Bus</a><br />
                    <a href="#">VTC / Taxi</a><br />
                    <a href="#">Train</a><br />
                    <a href="#">Mobilité douce</a><br />
                    <a href="#">Location</a>
                </div>
                <div>
                    <h4>Contact</h4>
                    <p><i class="fas fa-phone" style="color:#ffb400;width:1.2rem;"></i> +33 1 23 45 67 89</p>
                    <p><i class="fas fa-envelope" style="color:#ffb400;width:1.2rem;"></i> contact@transitgo.fr</p>
                    <p><i class="fas fa-map-marker-alt" style="color:#ffb400;width:1.2rem;"></i> 12 Rue de Paris, 75001</p>
                    <p style="font-size:0.8rem;color:#5a6f8e;"><i class="fas fa-clock" style="color:#ffb400;width:1.2rem;"></i> Support 24h/24, 7j/7</p>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; 2026 TransitGo. Tous droits réservés.</span>
                <div class="legal">
                    <a href="#">Mentions légales</a>
                    <a href="#">Confidentialité</a>
                    <a href="#">CGU</a>
                    <a href="#">Cookies</a>
                </div>
            </div>
        </footer>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    </body>
</html>

