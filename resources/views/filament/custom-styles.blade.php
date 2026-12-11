<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
<style>
    /*
     * Mantemos apenas ajustes seguros e não intrusivos.
     * A organização principal da dashboard é controlada
     * pelas colunas/spans nos widgets (PHP), evitando conflitos
     * com o grid interno do Filament.
     */

    .fi-wi-chart canvas {
        max-width: 100%;
    }

    @media (max-width: 768px) {
        .fi-wi-chart {
            min-height: 16rem;
        }
    }

    /* Identidade visual JC Barbers (mesma do site público) */
    .fi-header-heading,
    .fi-simple-header-heading {
        font-family: "Bebas Neue", sans-serif;
        font-weight: 400;
        letter-spacing: .04em;
        font-size: 2.25rem;
        line-height: 1.1;
    }

    img.fi-logo,
    .fi-logo img {
        border-radius: 9999px;
    }

    .dark .fi-body {
        background-color: #0d0d0d;
    }

    .dark .fi-simple-layout {
        background:
            radial-gradient(ellipse 60% 45% at 50% 0%, rgb(64 111 145 / .22), transparent 70%),
            #0d0d0d;
    }

    .dark .fi-simple-main {
        box-shadow: 0 0 60px rgb(64 111 145 / .25);
        border: 1px solid rgb(64 111 145 / .35);
    }
</style>
