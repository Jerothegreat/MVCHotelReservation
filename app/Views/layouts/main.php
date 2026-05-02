<!DOCTYPE html>
<html lang="en" class="dark <?= $htmlClass ?? '' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? "Jero &amp; Vonn's Six Star Hotel" ?></title>
    
    <!-- Shared Fonts & Icon Systems -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&amp;family=Cinzel+Decorative:wght@400;700;900&amp;family=Crimson+Pro:ital,wght@0,200..900;1,200..900&amp;family=Public+Sans:wght@300;400;600&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-25..0&display=swap">
    
    <!-- UI Framework: Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // The Consolidated Royal Palette
                        primary: '#c8922a',
                        'primary-container': '#c8922a',
                        'primary-fixed-dim': '#f8bc51',
                        surface: '#131316',
                        surface2: '#1e1e24',
                        background: "#0d0d0f",
                        textgold: '#c8922a',
                        textsoft: '#9a8f7e',
                        textlight: '#e8e0d0',
                        'on-surface': '#e8e0d0',
                        'on-background': '#e8e0d0',
                        'on-surface-variant': '#d4c4b0',
                        secondary: "#d1c5b2",
                        "secondary-fixed-dim": "#d1c5b2",
                    },
                    fontFamily: {
                        cinzeldec: ['Cinzel Decorative', 'serif'],
                        cinzel: ['Cinzel', 'serif'],
                        crimson: ['Crimson Pro', 'serif'],
                        headline: ["Cinzel Decorative", "serif"],
                        body: ["Crimson Pro", "serif"],
                        label: ["Cinzel", "serif"]
                    },
                    borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
                }
            }
        };
    </script>

    <!-- Global Legacy Style Support -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    
    <!-- Shared Custom Component Styles -->
    <style>
        .royal-topbar { background: #151518; z-index: 50; position: relative; }
        .royal-input { background: #131316; border: 1px solid rgba(200, 146, 42, 0.2); color: #e8e0d0; }
        .royal-input:focus { border-color: #f8bc51; outline: none; }
        .dropcap::first-letter { font-family: 'Cinzel Decorative', serif; font-size: 3.5rem; float: left; margin-right: 0.5rem; color: #c8922a; line-height: 1; }
        @keyframes riseIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Unified Admin Styling */
        .admin-label { color: #9a8f7e; font-size: 0.7rem; font-family: 'Cinzel', serif; margin-bottom: 0.25rem; display: block; }
        .admin-input-dark { background: #131316; border: 1px solid rgba(200, 146, 42, 0.3); color: #e8e0d0; padding: 0.5rem; font-family: 'Crimson Pro', serif; }
        .admin-btn-sm { padding: 0.5rem 1rem; font-size: 0.7rem; letter-spacing: 0.1em; border: 1px solid #c8922a; color: #c8922a; transition: all 0.2s; }
        .admin-btn-sm:hover { background: #c8922a; color: #131316; }
    </style>

    <?= $this->renderSection('head_extras') ?>
</head>
<body class="<?= $bodyClass ?? 'bg-background text-on-background' ?>">
<header class="royal-topbar">
    <div class="royal-topbar-inner royal-container">
        <a class="royal-brand" href="<?= base_url('/') ?>">Jero &amp; Vonn's Royal Chambers</a>
        <nav class="royal-nav" aria-label="Main Navigation">
            <a href="<?= base_url('/') ?>" class="<?= ($activePage ?? '') === 'home' ? 'nav-active' : '' ?>">Home</a>
            <a href="<?= base_url('profile') ?>" class="<?= ($activePage ?? '') === 'profile' ? 'nav-active' : '' ?>">Company's Profile</a>
            <a href="<?= base_url('reservation') ?>" class="<?= ($activePage ?? '') === 'reservation' ? 'nav-active' : '' ?>">Reservation</a>
            <a href="<?= base_url('contacts') ?>" class="<?= ($activePage ?? '') === 'contacts' ? 'nav-active' : '' ?>">Contacts</a>
            <a href="<?= base_url('admin') ?>" class="<?= ($activePage ?? '') === 'admin' ? 'nav-active' : '' ?>">Admin</a>
        </nav>
        <button class="royal-mobile-menu" type="button" aria-label="Open navigation">&#9776;</button>
    </div>
</header>

<?= $this->renderSection('content') ?>

<footer class="royal-footer">
    <div class="royal-footer-brand">Jero &amp; Vonn's Royal Chambers</div>
    <div class="royal-footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Royal Decrees</a>
    </div>
    <div class="royal-footer-copy">
        &copy; MMXXIV Jero &amp; Vonn's Royal Chambers. All rights reserved.
    </div>
</footer>
<?= $this->renderSection('footer_scripts') ?>
</body>
</html>
