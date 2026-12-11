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

    /*
     * No desktop a sidebar fica fixa (não desliza), mas o Filament mantém
     * `translate: 0` nela — isso vira o "containing block" de elementos
     * position:fixed e desloca o dropdown do usuário pela altura da topbar.
     */
    @media (min-width: 64rem) {
        .fi-sidebar.fi-main-sidebar {
            translate: none;
        }
    }

    /* Menu do usuário no rodapé da sidebar (padrão SaaS) */
    .jc-sidebar-user {
        padding: .75rem 1rem 1rem;
        border-top: 1px solid var(--gray-200);
    }

    .dark .jc-sidebar-user {
        border-top-color: rgb(255 255 255 / .08);
    }

    .jc-sidebar-user .fi-dropdown,
    .jc-sidebar-user .fi-dropdown-trigger {
        display: block;
        width: 100%;
    }

    .jc-sidebar-user-trigger {
        display: flex;
        align-items: center;
        gap: .75rem;
        width: 100%;
        padding: .5rem .625rem;
        border-radius: .625rem;
        text-align: left;
        transition: background-color .15s ease;
    }

    .jc-sidebar-user-trigger:hover,
    .jc-sidebar-user-trigger:focus-visible {
        background-color: var(--gray-100);
        outline: none;
    }

    .dark .jc-sidebar-user-trigger:hover,
    .dark .jc-sidebar-user-trigger:focus-visible {
        background-color: rgb(255 255 255 / .05);
    }

    .jc-sidebar-user-trigger .fi-avatar {
        flex-shrink: 0;
        box-shadow: 0 0 0 2px var(--primary-500);
    }

    .jc-sidebar-user-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
        flex: 1;
        line-height: 1.25;
    }

    .jc-sidebar-user-name {
        font-size: .875rem;
        font-weight: 600;
        color: var(--gray-950);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .jc-sidebar-user-email {
        font-size: .75rem;
        color: var(--gray-500);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dark .jc-sidebar-user-name {
        color: #fff;
    }

    .dark .jc-sidebar-user-email {
        color: var(--gray-400);
    }

    /*
     * Mesma largura do cartão do usuário (sidebar menos o padding).
     * O max-width do Filament é `!important` dentro de @layer (não dá para
     * sobrescrever daqui), então usamos width="xs" (máx. 20rem) e só
     * ajustamos o `width`, que não é !important.
     */
    .jc-sidebar-user .fi-dropdown-panel {
        width: min(18rem, calc(100vw - 2rem));
    }

    .jc-sidebar-user-chevron {
        width: 1.25rem;
        height: 1.25rem;
        flex-shrink: 0;
        color: var(--gray-400);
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
