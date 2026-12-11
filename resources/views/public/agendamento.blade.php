@php
    $whatsappNumero = '5512983125237';
    $whatsappExibicao = '(12) 98312-5237';
    $endereco = 'R. Newton Câmara Leal Barros, 381 - Centro, Taubaté - SP, 12080-320';
    $enderecoUrl = rawurlencode($endereco);
    $wazeUrl = 'https://waze.com/ul?q=' . $enderecoUrl . '&navigate=yes';
    $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . $enderecoUrl;
    $formatarPreco = fn ($valor) => number_format((float) $valor, fmod((float) $valor, 1) ? 2 : 0, ',', '.');
@endphp
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JC Barbers | Barbearia em Taubaté</title>
    <meta name="description" content="JC Barbers - Cortes modernos, barba, planos mensais e agendamento online no centro de Taubaté.">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/jc-barbers-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Paleta JC Barbers (noir + azure + silver) */
            --background: 0 0% 5%;
            --foreground: 0 0% 98%;
            --card: 0 0% 8%;
            --primary: 205 39% 41%;
            --primary-foreground: 0 0% 98%;
            --secondary: 207 12% 13%;
            --muted: 207 10% 16%;
            --muted-foreground: 210 10% 68%;
            --border: 207 12% 20%;
            --azure: 205 39% 41%;
            --azure-glow: 204 39% 58%;
            --azure-deep: 207 42% 28%;
            --silver: 207 22% 81%;
            --destructive: 0 84% 60%;
            --success: 142 60% 45%;
            --radius: .5rem;

            --gradient-azure: linear-gradient(135deg, hsl(var(--azure)), hsl(var(--azure-deep)));
            --gradient-noir: linear-gradient(180deg, hsl(0 0% 5%), hsl(0 0% 3%));
            --shadow-azure: 0 0 40px hsl(var(--azure) / .4);
            --shadow-glow: 0 0 60px hsl(var(--azure) / .3);
            --shadow-card: 0 25px 50px -12px rgba(0, 0, 0, .5);
            --font-display: "Bebas Neue", Impact, sans-serif;
            --font-body: "Inter", "Segoe UI", Roboto, Arial, sans-serif;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; scroll-padding-top: 80px; }

        body {
            margin: 0;
            font-family: var(--font-body);
            background: hsl(var(--background));
            color: hsl(var(--foreground));
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            line-height: 1.5;
            overflow-x: hidden;
        }

        h1, h2, h3, h4 {
            font-family: var(--font-display);
            font-weight: 400;
            letter-spacing: .02em;
            margin: 0;
            line-height: 1;
        }

        p { margin: 0; }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }

        .container {
            width: min(1180px, 100% - 2rem);
            margin-inline: auto;
        }

        .text-azure { color: hsl(var(--azure-glow)); }
        .text-silver { color: hsl(var(--silver)); }
        .text-muted { color: hsl(var(--muted-foreground)); }

        /* ---------- Botões ---------- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            border-radius: var(--radius);
            padding: .95rem 1.75rem;
            font-family: var(--font-body);
            font-weight: 600;
            font-size: .95rem;
            letter-spacing: .04em;
            text-transform: uppercase;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background-color .25s ease, border-color .25s ease, box-shadow .3s ease, transform .1s ease, color .25s ease;
            white-space: nowrap;
        }

        .btn:active { transform: translateY(1px); }
        .btn svg { width: 18px; height: 18px; flex-shrink: 0; }

        .btn-primary {
            background: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
        }

        .btn-primary:hover {
            background: hsl(var(--primary) / .9);
            box-shadow: 0 0 50px hsl(var(--azure) / .5);
        }

        .btn-outline {
            background: transparent;
            border-color: hsl(var(--border));
            color: hsl(var(--foreground));
        }

        .btn-outline:hover {
            border-color: hsl(var(--foreground));
            background: hsl(var(--foreground) / .1);
        }

        .btn-soft {
            background: hsl(var(--primary) / .2);
            border-color: hsl(var(--primary) / .5);
            color: hsl(var(--foreground));
        }

        .btn-soft:hover {
            background: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
        }

        .btn-sm { padding: .6rem 1.1rem; font-size: .8rem; }
        .btn-block { width: 100%; }

        /* ---------- Navbar ---------- */
        .navbar {
            position: fixed;
            inset: 0 0 auto 0;
            z-index: 50;
            background: hsl(var(--background) / .75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid hsl(var(--border) / .5);
        }

        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            height: 72px;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: .7rem;
        }

        .nav-brand img {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            box-shadow: 0 0 20px hsl(var(--azure) / .35);
        }

        .nav-brand span {
            font-family: var(--font-display);
            font-size: 1.6rem;
            letter-spacing: .06em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links a {
            font-size: .85rem;
            font-weight: 500;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: hsl(var(--muted-foreground));
            transition: color .2s ease;
        }

        .nav-links a:hover { color: hsl(var(--foreground)); }

        @media (max-width: 860px) {
            .nav-links { display: none; }
            .nav-brand span { font-size: 1.35rem; }
        }

        /* ---------- Hero ---------- */
        .hero {
            position: relative;
            min-height: min(100vh, 960px);
            display: flex;
            align-items: center;
            padding: 110px 0 70px;
            background:
                radial-gradient(ellipse 60% 50% at 75% 40%, hsl(var(--azure) / .22), transparent 70%),
                radial-gradient(ellipse 50% 40% at 10% 90%, hsl(var(--azure-deep) / .25), transparent 70%),
                var(--gradient-noir);
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: auto 0 0 0;
            height: 140px;
            background: linear-gradient(to bottom, transparent, hsl(var(--background)));
            pointer-events: none;
        }

        .hero-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 3rem;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            color: hsl(var(--azure-glow));
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .25em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 32px;
            height: 1px;
            background: hsl(var(--azure-glow));
        }

        .hero h1 {
            font-size: clamp(3.6rem, 10vw, 7.5rem);
            margin: 1.1rem 0 1.4rem;
            line-height: .9;
        }

        .hero h1 .amp { color: hsl(var(--azure-glow)); }

        .hero h1 .outline {
            display: block;
            background: linear-gradient(135deg, hsl(var(--silver)), hsl(var(--azure-glow)));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-text {
            color: hsl(var(--muted-foreground));
            font-size: clamp(1rem, 1.6vw, 1.15rem);
            font-weight: 300;
            max-width: 30rem;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .9rem;
            margin-top: 2.2rem;
        }

        .hero-stats {
            display: flex;
            gap: 2.5rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid hsl(var(--border) / .6);
        }

        .hero-stats strong {
            display: block;
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 400;
            line-height: 1;
            color: hsl(var(--foreground));
        }

        .hero-stats span {
            font-size: .75rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: hsl(var(--muted-foreground));
        }

        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
        }

        .hero-visual::before {
            content: "";
            position: absolute;
            inset: 10%;
            border-radius: 50%;
            background: hsl(var(--azure) / .35);
            filter: blur(70px);
            animation: glow-pulse 3s ease-in-out infinite;
        }

        .hero-visual img {
            position: relative;
            width: min(420px, 100%);
            border-radius: 50%;
            box-shadow: var(--shadow-glow), var(--shadow-card);
            animation: float 6s ease-in-out infinite;
        }

        @media (max-width: 900px) {
            .hero { text-align: center; min-height: auto; }
            .hero-grid { grid-template-columns: 1fr; gap: 2.5rem; }
            .hero-visual { order: -1; }
            .hero-visual img { width: min(240px, 70%); }
            .hero-text { margin-inline: auto; }
            .hero-actions, .hero-stats { justify-content: center; }
            .hero .eyebrow::before { display: none; }
        }

        @media (max-width: 520px) {
            .hero-actions .btn { width: 100%; }
            .hero-stats { gap: 1.5rem; }
        }

        /* ---------- Seções ---------- */
        .section { padding: 6rem 0; position: relative; }
        .section-alt { background: hsl(var(--card)); }

        .section-head {
            text-align: center;
            max-width: 640px;
            margin: 0 auto 3.5rem;
        }

        .section-head .eyebrow::after {
            content: "";
            width: 32px;
            height: 1px;
            background: hsl(var(--azure-glow));
        }

        .section-head h2 {
            font-size: clamp(2.6rem, 6vw, 4.2rem);
            margin: .9rem 0 .8rem;
        }

        .section-head p {
            color: hsl(var(--muted-foreground));
            font-weight: 300;
        }

        .glass-card {
            border-radius: var(--radius);
            border: 1px solid hsl(var(--border) / .6);
            background: hsl(var(--card) / .55);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 0 30px hsl(var(--azure) / .12), inset 0 1px rgba(255, 255, 255, .06);
        }

        /* ---------- Serviços ---------- */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
        }

        .service-card {
            padding: 2rem 1.6rem;
            display: flex;
            flex-direction: column;
            gap: .9rem;
            transition: transform .3s ease, border-color .3s ease, box-shadow .3s ease;
        }

        .service-card:hover {
            transform: translateY(-6px);
            border-color: hsl(var(--azure) / .7);
            box-shadow: 0 0 50px hsl(var(--azure) / .3);
        }

        .service-icon {
            width: 52px;
            height: 52px;
            border-radius: var(--radius);
            display: grid;
            place-items: center;
            background: var(--gradient-azure);
            box-shadow: var(--shadow-azure);
        }

        .service-icon svg { width: 24px; height: 24px; }

        .service-card h3 { font-size: 1.9rem; }

        .service-card p {
            color: hsl(var(--muted-foreground));
            font-size: .92rem;
            flex: 1;
        }

        .price {
            display: flex;
            align-items: baseline;
            gap: .35rem;
            padding-top: 1rem;
            border-top: 1px solid hsl(var(--border) / .6);
        }

        .price small {
            font-size: .85rem;
            color: hsl(var(--muted-foreground));
        }

        .price strong {
            font-family: var(--font-display);
            font-weight: 400;
            font-size: 2.6rem;
            line-height: 1;
            color: hsl(var(--azure-glow));
        }

        .price-meta {
            font-size: .75rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: hsl(var(--muted-foreground));
        }

        .empty-state {
            text-align: center;
            padding: 2.5rem;
            color: hsl(var(--muted-foreground));
        }

        /* ---------- Planos ---------- */
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 360px));
            justify-content: center;
            gap: 1.5rem;
        }

        .plan-card {
            position: relative;
            padding: 2.5rem 2rem 2rem;
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
            border-color: hsl(var(--azure) / .5);
            box-shadow: var(--shadow-glow);
        }

        .plan-card h3 { font-size: 2rem; }

        .plan-card .price { border-top: 0; padding-top: 0; }
        .plan-card .price strong { font-size: 3.4rem; color: hsl(var(--foreground)); }

        .plan-features {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: .7rem;
            flex: 1;
        }

        .plan-features li {
            display: flex;
            gap: .65rem;
            align-items: flex-start;
            font-size: .95rem;
            color: hsl(var(--silver));
        }

        .plan-features svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: .15rem;
            color: hsl(var(--azure-glow));
        }

        .fine-print {
            text-align: center;
            font-size: .78rem;
            color: hsl(var(--muted-foreground));
        }

        /* ---------- Agendamento ---------- */
        .booking-wrap {
            max-width: 820px;
            margin: 0 auto;
        }

        .booking-card {
            padding: 2rem;
            border-color: hsl(var(--azure) / .35);
        }

        .booking-highlights {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: .6rem 1.6rem;
            margin-bottom: 1.8rem;
            font-size: .8rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: hsl(var(--muted-foreground));
        }

        .booking-highlights span {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
        }

        .booking-highlights svg {
            width: 16px;
            height: 16px;
            color: hsl(var(--azure-glow));
        }

        .grid {
            display: grid;
            gap: 1.1rem;
            grid-template-columns: repeat(1, minmax(0, 1fr));
        }

        @media (min-width: 760px) {
            .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .full { grid-column: 1 / -1; }
        }

        @media (max-width: 560px) {
            .booking-card { padding: 1.3rem; }
        }

        .field label {
            display: block;
            margin-bottom: .45rem;
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: hsl(var(--silver));
        }

        .hint {
            color: hsl(var(--muted-foreground));
            font-size: .78rem;
            margin-top: .35rem;
        }

        input, select, textarea {
            width: 100%;
            border-radius: var(--radius);
            border: 1px solid hsl(var(--border));
            background: hsl(var(--background) / .8);
            color: hsl(var(--foreground));
            padding: .85rem .95rem;
            font-family: var(--font-body);
            font-size: .96rem;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        input::placeholder, textarea::placeholder { color: hsl(var(--muted-foreground) / .6); }

        select option { background: hsl(var(--card)); }

        input:focus, select:focus, textarea:focus, .picker-trigger:focus-visible {
            border-color: hsl(var(--azure));
            box-shadow: 0 0 0 3px hsl(var(--azure) / .25);
        }

        input[type="date"] { color-scheme: dark; }

        textarea { min-height: 110px; resize: vertical; }

        .actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }

        @media (max-width: 560px) {
            .actions .btn { width: 100%; }
        }

        .alert {
            margin-bottom: 1.25rem;
            border-radius: var(--radius);
            padding: .9rem 1rem;
            border: 1px solid transparent;
            font-size: .92rem;
        }

        .alert-ok {
            background: hsl(var(--success) / .12);
            border-color: hsl(var(--success) / .4);
            color: hsl(142 70% 75%);
        }

        .alert-error {
            background: hsl(var(--destructive) / .12);
            border-color: hsl(var(--destructive) / .4);
            color: hsl(0 90% 82%);
        }

        .error {
            margin-top: .4rem;
            color: hsl(var(--destructive));
            font-size: .78rem;
        }

        .picker-trigger {
            width: 100%;
            text-align: left;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            border-radius: var(--radius);
            border: 1px solid hsl(var(--border));
            background: hsl(var(--background) / .8);
            color: hsl(var(--foreground));
            padding: .85rem .95rem;
            font-family: var(--font-body);
            font-size: .96rem;
            font-weight: 600;
            cursor: pointer;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .picker-trigger:hover { border-color: hsl(var(--azure) / .7); }
        .picker-trigger .muted { color: hsl(var(--muted-foreground)); font-weight: 400; }
        .picker-trigger svg { width: 20px; height: 20px; color: hsl(var(--azure-glow)); }

        /* ---------- Modal ---------- */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .7);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            display: flex;
            opacity: 0;
            visibility: hidden;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1rem;
            transition: opacity .22s ease, visibility .22s ease;
        }

        .modal-backdrop.open {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            width: min(500px, 100%);
            background: hsl(var(--card));
            border: 1px solid hsl(var(--azure) / .35);
            border-radius: calc(var(--radius) * 2);
            padding: 1.5rem;
            box-shadow: var(--shadow-glow), var(--shadow-card);
            transform: translateY(10px) scale(.985);
            transition: transform .22s ease;
        }

        .modal-backdrop.open .modal { transform: translateY(0) scale(1); }

        .modal h2 { font-size: 2rem; margin-bottom: .35rem; }

        .modal > p {
            margin: 0 0 1.2rem;
            color: hsl(var(--muted-foreground));
            font-size: .9rem;
        }

        .modal-grid { display: grid; gap: 1rem; }

        .modal-actions {
            margin-top: 1.3rem;
            display: flex;
            gap: .65rem;
            justify-content: flex-end;
        }

        .modal-actions .btn { flex: 1; }

        .slots {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .5rem;
            max-height: 230px;
            overflow-y: auto;
            padding-right: .15rem;
        }

        @media (max-width: 560px) {
            .slots { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        .slot-btn {
            padding: .55rem .4rem;
            border-radius: var(--radius);
            border: 1px solid hsl(var(--border));
            background: hsl(var(--secondary));
            color: hsl(var(--foreground));
            font-family: var(--font-body);
            font-size: .85rem;
            cursor: pointer;
            transition: border-color .15s ease, background-color .15s ease;
        }

        .slot-btn:hover { border-color: hsl(var(--azure)); }

        .slot-btn.selected {
            background: hsl(var(--primary));
            border-color: hsl(var(--azure-glow));
            color: hsl(var(--primary-foreground));
            font-weight: 700;
            box-shadow: 0 0 20px hsl(var(--azure) / .45);
        }

        .slot-btn.occupied,
        .slot-btn.past {
            background: hsl(var(--background));
            color: hsl(var(--muted-foreground) / .45);
            border-color: hsl(var(--border) / .5);
            cursor: not-allowed;
            text-decoration: line-through;
        }

        .slots-legend {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: .7rem;
            color: hsl(var(--muted-foreground));
            font-size: .75rem;
        }

        .slots-legend span { display: inline-flex; align-items: center; gap: .4rem; }

        .slots-legend i {
            width: 10px;
            height: 10px;
            border-radius: 3px;
            border: 1px solid hsl(var(--border));
            background: hsl(var(--secondary));
        }

        .slots-legend i.sel { background: hsl(var(--primary)); border-color: hsl(var(--azure-glow)); }
        .slots-legend i.off { background: hsl(var(--background)); border-color: hsl(var(--border) / .5); }

        .modal-feedback {
            margin-top: .5rem;
            color: hsl(var(--muted-foreground));
            font-size: .82rem;
        }

        /* ---------- Localização ---------- */
        .location-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            align-items: stretch;
        }

        @media (max-width: 860px) {
            .location-grid { grid-template-columns: 1fr; }
        }

        .location-info {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .location-info h3 { font-size: 2.4rem; }

        .location-info .tagline {
            font-size: .78rem;
            letter-spacing: .25em;
            text-transform: uppercase;
            color: hsl(var(--azure-glow));
            margin-top: .3rem;
        }

        .info-item {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }

        .info-item .icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: var(--radius);
            display: grid;
            place-items: center;
            background: hsl(var(--primary) / .15);
            border: 1px solid hsl(var(--primary) / .4);
            color: hsl(var(--azure-glow));
        }

        .info-item .icon svg { width: 20px; height: 20px; }

        .info-item strong {
            display: block;
            font-size: .75rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: hsl(var(--muted-foreground));
            margin-bottom: .2rem;
            font-weight: 600;
        }

        .info-item p { color: hsl(var(--foreground)); font-size: .95rem; }

        .location-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .75rem;
            margin-top: auto;
        }

        @media (max-width: 420px) {
            .location-actions { grid-template-columns: 1fr; }
        }

        .map-frame {
            min-height: 360px;
            overflow: hidden;
            padding: 0;
        }

        .map-frame iframe {
            width: 100%;
            height: 100%;
            min-height: 360px;
            border: 0;
            display: block;
            filter: grayscale(1) invert(.92) hue-rotate(180deg) contrast(.9);
        }

        /* ---------- Footer ---------- */
        .footer {
            border-top: 1px solid hsl(var(--border) / .6);
            background: var(--gradient-noir);
            padding: 4rem 0 2rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 2.5rem;
        }

        @media (max-width: 860px) {
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 520px) {
            .footer-grid { grid-template-columns: 1fr; }
        }

        .footer h4 {
            font-size: 1.35rem;
            letter-spacing: .06em;
            margin-bottom: 1rem;
        }

        .footer p, .footer li {
            color: hsl(var(--muted-foreground));
            font-size: .9rem;
        }

        .footer ul { list-style: none; margin: 0; padding: 0; display: grid; gap: .55rem; }
        .footer a:hover { color: hsl(var(--azure-glow)); }

        .footer-brand img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            margin-bottom: 1rem;
            box-shadow: 0 0 25px hsl(var(--azure) / .35);
        }

        .footer-bottom {
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid hsl(var(--border) / .5);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 1rem;
            font-size: .8rem;
            color: hsl(var(--muted-foreground));
        }

        /* ---------- WhatsApp flutuante ---------- */
        .whatsapp-fab {
            position: fixed;
            right: 1.25rem;
            bottom: 1.25rem;
            z-index: 60;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--gradient-azure);
            color: #fff;
            box-shadow: var(--shadow-azure);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .whatsapp-fab:hover { transform: scale(1.07); box-shadow: 0 0 50px hsl(var(--azure) / .6); }
        .whatsapp-fab svg { width: 26px; height: 26px; }

        /* ---------- Animações ---------- */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-14px); }
        }

        @keyframes glow-pulse {
            0%, 100% { opacity: .55; }
            50% { opacity: 1; }
        }

        @keyframes fade-up {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-up { animation: fade-up .7s ease both; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="container">
        <a href="#inicio" class="nav-brand" aria-label="JC Barbers - início">
            <img src="{{ asset('images/jc-barbers-logo.jpg') }}" alt="Logo JC Barbers">
            <span>JC BARBERS</span>
        </a>
        <ul class="nav-links">
            <li><a href="#inicio">Início</a></li>
            <li><a href="#servicos">Serviços</a></li>
            @if ($planos->isNotEmpty())
                <li><a href="#planos">Planos</a></li>
            @endif
            <li><a href="#localizacao">Localização</a></li>
        </ul>
        <a href="#agendar" class="btn btn-primary btn-sm">Agendar</a>
    </div>
</header>

<main>
    {{-- HERO --}}
    <section id="inicio" class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow fade-up">Atendimento Completo</span>
                <h1 class="fade-up" style="animation-delay:.15s">
                    ATITUDE <span class="amp">&amp;</span>
                    <span class="outline">ESTILO</span>
                </h1>
                <p class="hero-text fade-up" style="animation-delay:.3s">
                    Onde a precisão encontra o estilo. Cortes que definem tendências, experiência que transforma.
                </p>
                <div class="hero-actions fade-up" style="animation-delay:.45s">
                    <a href="#agendar" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        Agendar agora
                    </a>
                    <a href="#servicos" class="btn btn-outline">Ver serviços</a>
                    <a href="{{ $wazeUrl }}" target="_blank" rel="noopener" class="btn btn-soft">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        Como chegar
                    </a>
                </div>
                <div class="hero-stats fade-up" style="animation-delay:.6s">
                    <div><strong>{{ $servicos->count() }}</strong><span>Serviços</span></div>
                    <div><strong>Seg–Sáb</strong><span>08h às 20h</span></div>
                    <div><strong>Centro</strong><span>Taubaté - SP</span></div>
                </div>
            </div>
            <div class="hero-visual">
                <img src="{{ asset('images/jc-barbers-logo.jpg') }}" alt="JC Barbers">
            </div>
        </div>
    </section>

    {{-- SERVIÇOS --}}
    <section id="servicos" class="section">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Nossos Serviços</span>
                <h2>EXPERTISE <span class="text-azure">PREMIUM</span></h2>
                <p>Atendimento completo, do corte à barba, com acabamento de quem leva estilo a sério.</p>
            </div>

            @if ($servicos->isEmpty())
                <div class="glass-card empty-state">Nenhum serviço disponível no momento.</div>
            @else
                <div class="services-grid">
                    @foreach ($servicos as $servico)
                        <article class="glass-card service-card">
                            <div class="service-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M20 4 8.12 15.88M14.47 14.48 20 20M8.12 8.12 12 12"/></svg>
                            </div>
                            <h3>{{ mb_strtoupper($servico->nome) }}</h3>
                            <p>{{ $servico->descricao ?: 'Serviço profissional com o padrão JC Barbers.' }}</p>
                            <div>
                                <div class="price">
                                    <small>R$</small>
                                    <strong>{{ $formatarPreco($servico->preco) }}</strong>
                                </div>
                                <div class="price-meta">por sessão · {{ $servico->duracao_estimada }} min</div>
                            </div>
                            <a href="#agendar" class="btn btn-soft btn-sm btn-block" data-servico="{{ $servico->id }}">Agendar este serviço</a>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- PLANOS --}}
    @if ($planos->isNotEmpty())
        <section id="planos" class="section section-alt">
            <div class="container">
                <div class="section-head">
                    <span class="eyebrow">Economia Garantida</span>
                    <h2>NOSSOS <span class="text-azure">PLANOS</span></h2>
                    <p>Assine e tenha vantagens exclusivas todos os meses.</p>
                </div>

                <div class="plans-grid">
                    @foreach ($planos as $plano)
                        <article class="glass-card plan-card">
                            <h3>{{ mb_strtoupper($plano->nome) }}</h3>
                            <div class="price">
                                <small>R$</small>
                                <strong>{{ $formatarPreco($plano->valor) }}</strong>
                                <small>/{{ (int) $plano->duracao_dias === 30 || ! $plano->duracao_dias ? 'mês' : $plano->duracao_dias . ' dias' }}</small>
                            </div>
                            <ul class="plan-features">
                                @if ($plano->descricao)
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                        {{ $plano->descricao }}
                                    </li>
                                @endif
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                    {{ $plano->limite_mensal ? $plano->limite_mensal . ' atendimentos por mês' : 'Atendimentos ilimitados' }}
                                </li>
                                @if ($plano->duracao_dias)
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                        Validade de {{ $plano->duracao_dias }} dias
                                    </li>
                                @endif
                            </ul>
                            <a href="https://wa.me/{{ $whatsappNumero }}?text={{ rawurlencode('Olá! Tenho interesse no ' . $plano->nome . '.') }}" target="_blank" rel="noopener" class="btn btn-primary btn-block">Assinar agora</a>
                            <p class="fine-print">Assinatura feita direto com a barbearia pelo WhatsApp</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- AGENDAMENTO --}}
    <section id="agendar" class="section">
        <div class="container booking-wrap">
            <div class="section-head">
                <span class="eyebrow">Agendamento Online</span>
                <h2>RESERVE SEU <span class="text-azure">HORÁRIO</span></h2>
                <p>Garanta seu estilo sem espera. Leva menos de 1 minuto.</p>
            </div>

            <div class="glass-card booking-card">
                <div class="booking-highlights">
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        Seg a Sáb · 08h às 20h
                    </span>
                    <span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        Confirmação imediata
                    </span>
                </div>

                @if (session('success'))
                    <div class="alert alert-ok" data-scroll-here>{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" data-scroll-here>
                        Verifique os dados informados e tente novamente.
                    </div>
                @endif

                <form method="POST" action="{{ route('agendamento.publico.store') }}">
                    @csrf

                    <div class="grid">
                        <div class="field">
                            <label for="nome">Nome completo</label>
                            <input id="nome" name="nome" type="text" required value="{{ old('nome') }}" placeholder="Ex.: Guilherme Almeida" autocomplete="name">
                            @error('nome')<div class="error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field">
                            <label for="telefone">Telefone / WhatsApp</label>
                            <input id="telefone" name="telefone" type="tel" required value="{{ old('telefone') }}" placeholder="(12) 99999-9999" autocomplete="tel">
                            <div class="hint">Usamos o WhatsApp para contato rápido.</div>
                            @error('telefone')<div class="error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field">
                            <label for="email">E-mail (opcional)</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="voce@email.com" autocomplete="email">
                            @error('email')<div class="error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field">
                            <label for="servico_id">Serviço</label>
                            <select id="servico_id" name="servico_id" required>
                                <option value="">Selecione</option>
                                @foreach($servicos as $servico)
                                    <option value="{{ $servico->id }}" @selected((string) old('servico_id') === (string) $servico->id)>
                                        {{ $servico->nome }} - R$ {{ number_format((float) $servico->preco, 2, ',', '.') }}
                                        ({{ $servico->duracao_estimada }} min)
                                    </option>
                                @endforeach
                            </select>
                            @error('servico_id')<div class="error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field full">
                            <label for="openDateTimeModal">Data e horário</label>
                            <input id="data_hora" name="data_hora" type="hidden" required value="{{ old('data_hora') }}">
                            <button id="openDateTimeModal" type="button" class="picker-trigger">
                                <span id="selectedDateTimeText" class="muted">Selecionar data e horário</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            </button>
                            @error('data_hora')<div class="error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field full">
                            <label for="observacoes">Observações (opcional)</label>
                            <textarea id="observacoes" name="observacoes" placeholder="Ex.: preferência de música, detalhes do corte...">{{ old('observacoes') }}</textarea>
                            @error('observacoes')<div class="error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="actions">
                        <button class="btn btn-primary" type="submit">Confirmar agendamento</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- LOCALIZAÇÃO --}}
    <section id="localizacao" class="section section-alt">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Estamos te esperando</span>
                <h2>SEU ESTILO TEM <span class="text-azure">ENDEREÇO</span></h2>
            </div>

            <div class="location-grid">
                <div class="glass-card location-info">
                    <div>
                        <h3>JC BARBERS</h3>
                        <p class="tagline">No coração de Taubaté</p>
                    </div>

                    <div class="info-item">
                        <div class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <strong>Endereço</strong>
                            <p>R. Newton Câmara Leal Barros, 381<br>Centro, Taubaté - SP · CEP 12080-320</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        </div>
                        <div>
                            <strong>Horário</strong>
                            <p>Segunda a sábado · 08:00 às 20:00<br>Domingo fechado</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                        </div>
                        <div>
                            <strong>Telefone / WhatsApp</strong>
                            <p><a href="https://wa.me/{{ $whatsappNumero }}" target="_blank" rel="noopener">{{ $whatsappExibicao }}</a></p>
                        </div>
                    </div>

                    <div class="location-actions">
                        <a href="{{ $wazeUrl }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Abrir no Waze</a>
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Google Maps</a>
                    </div>
                </div>

                <div class="glass-card map-frame">
                    <iframe
                        title="Mapa JC Barbers"
                        src="https://www.google.com/maps?q={{ $enderecoUrl }}&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="{{ asset('images/jc-barbers-logo.jpg') }}" alt="Logo JC Barbers">
                <p>Transformando estilos e elevando a autoestima masculina com atendimento diferenciado.</p>
            </div>
            <div>
                <h4>NAVEGAÇÃO</h4>
                <ul>
                    <li><a href="#inicio">Início</a></li>
                    <li><a href="#servicos">Serviços</a></li>
                    @if ($planos->isNotEmpty())
                        <li><a href="#planos">Planos</a></li>
                    @endif
                    <li><a href="#agendar">Agendar</a></li>
                    <li><a href="#localizacao">Localização</a></li>
                </ul>
            </div>
            <div>
                <h4>CONTATO</h4>
                <ul>
                    <li>R. Newton Câmara Leal Barros, 381<br>Centro, Taubaté - SP</li>
                    <li><a href="https://wa.me/{{ $whatsappNumero }}" target="_blank" rel="noopener">{{ $whatsappExibicao }}</a></li>
                </ul>
            </div>
            <div>
                <h4>HORÁRIOS</h4>
                <ul>
                    <li>Segunda a sábado<br><span class="text-silver">08:00 às 20:00</span></li>
                    <li>Domingo<br><span class="text-silver">Fechado</span></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} JC Barbers. Todos os direitos reservados.</span>
            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener">Ver localização</a>
        </div>
    </div>
</footer>

<a href="https://wa.me/{{ $whatsappNumero }}" target="_blank" rel="noopener" class="whatsapp-fab" aria-label="Falar no WhatsApp">
    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88m8.41-18.3A11.81 11.81 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.16-3.48-8.41"/></svg>
</a>

<div id="dateTimeModal" class="modal-backdrop" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="dateTimeModalTitle">
        <h2 id="dateTimeModalTitle">ESCOLHA DATA E <span class="text-azure">HORÁRIO</span></h2>
        <p>Selecione um horário disponível para seu atendimento.</p>

        <div class="modal-grid">
            <div class="field">
                <label for="modalData">Data</label>
                <input id="modalData" type="date">
                <div class="hint">Atendimento de segunda a sábado, das 08:00 às 20:00.</div>
            </div>
            <div class="field">
                <label>Horários</label>
                <div id="slots" class="slots"></div>
                <div class="slots-legend">
                    <span><i></i>Disponível</span>
                    <span><i class="sel"></i>Selecionado</span>
                    <span><i class="off"></i>Indisponível</span>
                </div>
                <div id="modalFeedback" class="modal-feedback"></div>
            </div>
        </div>

        <div class="modal-actions">
            <button id="cancelDateTimeModal" type="button" class="btn btn-outline btn-sm">Cancelar</button>
            <button id="confirmDateTimeModal" type="button" class="btn btn-primary btn-sm">Confirmar</button>
        </div>
    </div>
</div>

<script>
    (function () {
        const hiddenInput = document.getElementById('data_hora');
        const openBtn = document.getElementById('openDateTimeModal');
        const modal = document.getElementById('dateTimeModal');
        const cancelBtn = document.getElementById('cancelDateTimeModal');
        const confirmBtn = document.getElementById('confirmDateTimeModal');
        const modalData = document.getElementById('modalData');
        const slotsContainer = document.getElementById('slots');
        const feedback = document.getElementById('modalFeedback');
        const selectedText = document.getElementById('selectedDateTimeText');
        const servicoSelect = document.getElementById('servico_id');
        const horariosEndpoint = "{{ route('agendamento.publico.horarios') }}";

        const minDateTime = "{{ $minDateTime }}";
        const [minDate, minTime] = minDateTime.split('T');
        const minDateObj = new Date(minDateTime);
        let selectedTime = null;

        modalData.min = minDate;

        // Botões "Agendar este serviço" já selecionam o serviço no formulário
        document.querySelectorAll('[data-servico]').forEach((link) => {
            link.addEventListener('click', () => {
                servicoSelect.value = link.dataset.servico;
            });
        });

        // Após enviar o formulário, rola até o aviso de sucesso/erro
        const alertEl = document.querySelector('[data-scroll-here]');
        if (alertEl) {
            requestAnimationFrame(() => alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' }));
        }

        const updateLabel = (value) => {
            if (!value || !value.includes('T')) {
                selectedText.textContent = 'Selecionar data e horário';
                selectedText.classList.add('muted');
                return;
            }

            const [datePart, timePart] = value.split('T');
            const [year, month, day] = datePart.split('-');
            selectedText.textContent = `${day}/${month}/${year} às ${timePart}`;
            selectedText.classList.remove('muted');
        };

        const isPastSlot = (date, time) => {
            const candidate = new Date(`${date}T${time}`);
            return candidate < minDateObj;
        };

        const renderSlots = async (date) => {
            slotsContainer.innerHTML = '<span class="hint">Carregando horários...</span>';
            feedback.textContent = '';

            try {
                const response = await fetch(`${horariosEndpoint}?data=${encodeURIComponent(date)}`);
                const payload = await response.json();
                const slots = payload.slots || [];
                const ocupados = new Set(payload.ocupados || []);

                if (payload.fechado) {
                    slotsContainer.innerHTML = '<span class="hint">Sem horários para este dia.</span>';
                    feedback.textContent = payload.mensagem || 'Dia indisponível para agendamento.';
                    selectedTime = null;
                    return;
                }

                slotsContainer.innerHTML = '';

                slots.forEach((slot) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'slot-btn';
                    button.textContent = slot;
                    button.dataset.time = slot;

                    const past = isPastSlot(date, slot);
                    const occupied = ocupados.has(slot);

                    if (past) {
                        button.classList.add('past');
                        button.disabled = true;
                    } else if (occupied) {
                        button.classList.add('occupied');
                        button.disabled = true;
                    }

                    if (selectedTime === slot && !button.disabled) {
                        button.classList.add('selected');
                    }

                    button.addEventListener('click', () => {
                        if (button.disabled) return;
                        selectedTime = slot;

                        slotsContainer.querySelectorAll('.slot-btn').forEach((el) => {
                            el.classList.remove('selected');
                        });
                        button.classList.add('selected');
                    });

                    slotsContainer.appendChild(button);
                });
            } catch (e) {
                slotsContainer.innerHTML = '<span class="hint">Não foi possível carregar os horários agora.</span>';
                feedback.textContent = 'Tente novamente em instantes.';
            }
        };

        const openModal = () => {
            if (hiddenInput.value && hiddenInput.value.includes('T')) {
                const [datePart, timePart] = hiddenInput.value.split('T');
                modalData.value = datePart;
                selectedTime = timePart;
            } else {
                modalData.value = minDate;
                selectedTime = minTime;
            }

            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            renderSlots(modalData.value);
        };

        const closeModal = () => {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
        };

        openBtn.addEventListener('click', openModal);
        cancelBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
        });
        modalData.addEventListener('change', () => {
            selectedTime = null;
            renderSlots(modalData.value);
        });

        confirmBtn.addEventListener('click', () => {
            if (!modalData.value || !selectedTime) {
                return;
            }

            const selected = `${modalData.value}T${selectedTime}`;

            if (selected < minDateTime) {
                modalData.value = minDate;
                selectedTime = minTime;
                hiddenInput.value = minDateTime;
            } else {
                hiddenInput.value = selected;
            }

            updateLabel(hiddenInput.value);
            closeModal();
        });

        updateLabel(hiddenInput.value);
    })();
</script>
</body>
</html>
