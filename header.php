<?php
$ROOT_URL = (str_contains($_SERVER['SERVER_NAME'], "localhost")) ? "http://localhost/VibeCheckGaming/" : "https://" . $_SERVER['SERVER_NAME'] . "/";
$primary_id = 0;
if (isset($_REQUEST['id'])) {
    $primary_id = $_REQUEST['id'];
}
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VibeCheckGaming - Play Free Games Online</title>
    <meta name="description" content="Play 500+ free online games instantly. No downloads, no sign-up required.">
    <link rel="icon" type="image/x-icon" href="<?php echo $ROOT_URL; ?>Intraction.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#7c3aed',
                        'primary-light': '#8b5cf6',
                        'pink': '#ec4899',
                        'surface': '#0f0f1a',
                        'card': '#16162a',
                        'border': '#252540',
                        'muted': '#6b7280'
                    },
                    fontFamily: {
                        'outfit': ['Outfit', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <script>
        var ROOT_URL = "<?php echo $ROOT_URL; ?>";
        var gameData = <?php include 'data.json'; ?>;
        var PRIMARY_ID = '<?php echo $primary_id; ?>';
    </script>
    <script>
        window.googletag = window.googletag || { cmd: [] };
        googletag.cmd.push(() => {
            googletag.defineSlot("/22583435288/display_1", [[970, 90], [728, 90], [300, 250]], "banner-ad").addService(googletag.pubads());
            googletag.enableServices();
        });
        let anchorSlot;
        googletag.cmd.push(() => {
            anchorSlot = googletag.defineOutOfPageSlot("/22583435288/ancher_1", document.body.clientWidth <= 500 ? googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR : googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR);
            if (anchorSlot) { anchorSlot.addService(googletag.pubads()); }
            googletag.pubads().enableSingleRequest();
            googletag.enableServices();
        });
    </script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #0f0f1a;
            color: #e2e8f0;
            font-family: 'Outfit', sans-serif;
        }
        /* NAV */
        .site-nav {
            background: rgba(15, 15, 26, 0.92);
            backdrop-filter: blur(24px);
            border-bottom: 1px solid #252540;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .nav-logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #7c3aed, #ec4899);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }
        .nav-link {
            color: #94a3b8;
            font-weight: 500;
            font-size: 0.9rem;
            transition: color 0.2s;
            text-decoration: none;
        }
        .nav-link:hover { color: #a78bfa; }
        .search-bar {
            background: #16162a;
            border: 1px solid #252540;
            border-radius: 50px;
            color: #e2e8f0;
            padding: 8px 18px 8px 40px;
            font-size: 0.85rem;
            outline: none;
            transition: border-color 0.2s;
            width: 220px;
        }
        .search-bar:focus { border-color: #7c3aed; }
        .search-wrap { position: relative; }
        .search-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #6b7280; font-size: 0.85rem;
        }
        .btn-nav {
            background: linear-gradient(135deg, #7c3aed, #ec4899);
            color: white;
            border-radius: 50px;
            padding: 8px 22px;
            font-weight: 700;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.2s;
        }
        .btn-nav:hover { opacity: 0.9; transform: translateY(-1px); }

        /* HERO */
        .hero-section {
            background: #0f0f1a;
            position: relative;
            overflow: hidden;
            padding: 80px 0 60px;
        }
        .hero-section::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 50%, rgba(124,58,237,0.18) 0%, transparent 70%),
                radial-gradient(ellipse 50% 60% at 80% 30%, rgba(236,72,153,0.12) 0%, transparent 70%);
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(124,58,237,0.15);
            border: 1px solid rgba(124,58,237,0.4);
            border-radius: 50px;
            padding: 6px 16px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #a78bfa;
            letter-spacing: 0.04em;
            margin-bottom: 24px;
        }
        .hero-title {
            font-size: clamp(2.8rem, 6vw, 5rem);
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: -0.02em;
        }
        .grad-text {
            background: linear-gradient(135deg, #a78bfa 0%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-desc {
            color: #94a3b8;
            font-size: 1.1rem;
            line-height: 1.7;
            max-width: 480px;
            margin: 20px 0 36px;
        }
        .btn-play {
            background: linear-gradient(135deg, #7c3aed, #ec4899);
            color: white;
            border-radius: 50px;
            padding: 14px 36px;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 8px 30px rgba(124,58,237,0.35);
        }
        .btn-play:hover { transform: translateY(-2px); box-shadow: 0 12px 40px rgba(124,58,237,0.5); }
        .btn-outline {
            background: transparent;
            color: #a78bfa;
            border: 1.5px solid #7c3aed;
            border-radius: 50px;
            padding: 14px 36px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-outline:hover { background: rgba(124,58,237,0.1); transform: translateY(-2px); }
        .stat-card {
            background: rgba(22,22,42,0.8);
            border: 1px solid #252540;
            border-radius: 16px;
            padding: 20px 24px;
            backdrop-filter: blur(10px);
        }
        .stat-num {
            font-size: 2rem;
            font-weight: 900;
            background: linear-gradient(135deg, #a78bfa, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* CATEGORIES */
        .section-label {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(124,58,237,0.12);
            border: 1px solid rgba(124,58,237,0.3);
            border-radius: 50px;
            padding: 5px 14px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #a78bfa;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .section-title {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #f1f5f9;
        }
        .cat-pill {
            display: inline-flex; align-items: center; gap: 6px;
            background: #16162a;
            border: 1px solid #252540;
            border-radius: 50px;
            padding: 8px 20px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #94a3b8;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .cat-pill:hover { border-color: #7c3aed; color: #a78bfa; background: rgba(124,58,237,0.08); }
        .cat-pill.active {
            background: linear-gradient(135deg, #7c3aed, #ec4899);
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 15px rgba(124,58,237,0.4);
        }

        /* GAME CARDS */
        .game-card {
            background: #16162a;
            border: 1px solid #252540;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .game-card:hover {
            transform: translateY(-6px);
            border-color: #7c3aed;
            box-shadow: 0 20px 40px rgba(124,58,237,0.2);
        }
        .game-card:hover .card-img { transform: scale(1.07); }
        .card-img { transition: transform 0.4s ease; width: 100%; height: 180px; object-fit: cover; display: block; }
        .badge-new {
            background: linear-gradient(135deg, #7c3aed, #ec4899);
            color: white; font-size: 0.65rem; font-weight: 700;
            padding: 3px 10px; border-radius: 50px; letter-spacing: 0.05em;
        }
        .badge-top {
            background: rgba(251,191,36,0.15);
            border: 1px solid rgba(251,191,36,0.5);
            color: #fbbf24; font-size: 0.65rem; font-weight: 700;
            padding: 3px 10px; border-radius: 50px;
        }
        .play-btn {
            width: 100%;
            background: linear-gradient(135deg, #7c3aed, #ec4899);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px;
            font-weight: 700;
            font-size: 0.82rem;
            cursor: pointer;
            transition: all 0.2s;
            letter-spacing: 0.03em;
        }
        .play-btn:hover { opacity: 0.9; transform: translateY(-1px); }

        /* FEATURES */
        .feature-card {
            background: #16162a;
            border: 1px solid #252540;
            border-radius: 20px;
            padding: 32px;
            transition: all 0.3s;
        }
        .feature-card:hover { border-color: #7c3aed; transform: translateY(-4px); }
        .feature-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        /* CONTACT */
        .contact-input {
            width: 100%;
            background: #0f0f1a;
            border: 1px solid #252540;
            border-radius: 12px;
            color: #e2e8f0;
            padding: 14px 18px;
            font-size: 0.9rem;
            font-family: 'Outfit', sans-serif;
            outline: none;
            transition: border-color 0.2s;
        }
        .contact-input:focus { border-color: #7c3aed; }
        .contact-input::placeholder { color: #4b5563; }

        /* LOAD MORE */
        .btn-load {
            background: transparent;
            border: 1.5px solid #252540;
            color: #94a3b8;
            border-radius: 50px;
            padding: 12px 40px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-load:hover { border-color: #7c3aed; color: #a78bfa; background: rgba(124,58,237,0.06); }

        /* MOBILE MENU */
        #mobile-menu { display: none; }
        #mobile-menu.open { display: block; }
    </style>
</head>
<body>

    <nav class="site-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="<?php echo $ROOT_URL; ?>index.php" class="flex items-center gap-3">
                    <div class="nav-logo-icon">🎮</div>
                    <span style="font-size:1.2rem;font-weight:800;background:linear-gradient(135deg,#a78bfa,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">VibeCheck<span style="-webkit-text-fill-color:#a78bfa">Gaming</span></span>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <a href="<?php echo $ROOT_URL; ?>index.php" class="nav-link">Home</a>
                    <a href="<?php echo $ROOT_URL; ?>index.php#categories" class="nav-link">Games</a>
                    <a href="<?php echo $ROOT_URL; ?>index.php#about" class="nav-link">About</a>
                    <a href="<?php echo $ROOT_URL; ?>index.php#contact" class="nav-link">Contact</a>
                </div>

                <div class="flex items-center gap-3">
                    <div class="search-wrap hidden lg:block">
                        <span class="search-icon">🔍</span>
                        <input type="text" placeholder="Search games..." class="search-bar">
                    </div>
                    <button class="btn-nav">Play Free</button>
                    <button id="mobile-menu-btn" class="md:hidden p-2 text-gray-400 hover:text-white">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobile-menu" style="border-top:1px solid #252540;padding:16px 0">
                <div style="display:flex;flex-direction:column;gap:12px">
                    <a href="<?php echo $ROOT_URL; ?>index.php" class="nav-link" style="padding:6px 0">Home</a>
                    <a href="<?php echo $ROOT_URL; ?>index.php#categories" class="nav-link" style="padding:6px 0">Games</a>
                    <a href="<?php echo $ROOT_URL; ?>index.php#about" class="nav-link" style="padding:6px 0">About</a>
                    <a href="<?php echo $ROOT_URL; ?>index.php#contact" class="nav-link" style="padding:6px 0">Contact</a>
                    <input type="text" placeholder="Search games..." class="search-bar" style="width:100%;margin-top:8px">
                </div>
            </div>
        </div>
    </nav>

    <div>
