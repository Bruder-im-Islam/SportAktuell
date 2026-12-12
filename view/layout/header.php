<!-- Laith -->

<?php
// Starte Session, falls noch nicht aktiv
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Modelle einbinden für Merkliste und Warenkorb
require_once 'model/watchlistModel.php';
require_once 'model/cartModel.php';

$uid = $_SESSION['user_id'] ?? null;
$watchlistCount = $uid ? countWatchlistItems($uid) : 0;
$cartCount = $uid ? countCartItems($uid) : 0;
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportX</title>
    <link rel="icon" type="image/png" href="img/logo.png">

    <!-- Stylesheets: jede Datei genau einmal; spätere Dateien überschreiben frühere -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700;1,800&family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/extras.css">
    <link rel="stylesheet" href="css/rating.css">
    <link rel="stylesheet" href="css/static-pages.css">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/components.css">
    <link rel="stylesheet" href="css/cookie.css">
    <link rel="stylesheet" href="css/core.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/form.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/modal.css">
    <link rel="stylesheet" href="css/product.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/themes.css">
    <link rel="stylesheet" href="css/typography.css">
    <link rel="stylesheet" href="css/variables.css">
    <link rel="stylesheet" href="css/polish.css">
    <link rel="stylesheet" href="css/theme-sport.css">
</head>

<body>
<header>
    <!-- Burger-Menü für Mobilansicht -->
    <button id="burger-menu" class="burger-menu" aria-label="Menü öffnen"><span></span><span></span><span></span></button>

    <!-- Header-Bar mit Logo, Suche, Aktionsbuttons -->
    <div class="header-bar">
        <a href="index.php" class="logo" title="zur Startseite"><span class="logo-mark" aria-hidden="true"></span>Sport<span class="logo-x">X</span></a>

        <!-- Produktsuche mit Autovervollständigung -->
        <div class="search-wrapper">
            <input type="text" id="autocomplete-shadow" readonly tabindex="-1" />
            <input type="text" id="produktsuche" placeholder="Trikots, Schuhe, Bälle …" aria-label="Produkte suchen" autocomplete="off" />
            <ul id="such-vorschlaege" class="autocomplete-liste"></ul>
        </div>

        <!-- Icons für Merkliste, Konto, Warenkorb, Darkmode -->
        <div class="action-buttons">
            <a href="index.php?page=watchlist&action=view" title="Merkliste">
                <button type="button" id="watchlist-button" class="icon-btn" aria-label="Merkliste"><span class="count"><?= $watchlistCount ?></span></button>
            </a>

            <!-- Kontomenü mit Dropdown -->
            <div class="dropdown-konto">
                <button type="button" id="account-button" class="icon-btn" aria-haspopup="true" aria-expanded="false" aria-label="Konto"></button>
                <div class="konto-popup">
                    <?php if (empty($_SESSION['user_id'])): ?>
                        <a href="index.php?page=auth&action=login" class="btn-primary">Anmelden</a>
                        <p>oder <a href="index.php?page=auth&action=register">registrieren</a></p>
                    <?php else: ?>
                        <p>Hallo, <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?> 👋</p>
                        <?php if (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                            <a href="index.php?page=admin&action=dashboard">Admin-Dashboard</a>
                            <a href="index.php?page=admin&action=manageUsers">Benutzer verwalten</a>
                            <a href="index.php?page=admin&action=addProduct">Produkt hinzufügen</a>
                            <a href="index.php?page=admin&action=manageProducts">Produkte verwalten</a>
                        <?php else: ?>
                            <a href="index.php?page=user&action=profile">Mein Profil</a>
                            <a href="index.php?page=user&action=orders">Bestellungen</a>
                        <?php endif; ?>
                        <a href="index.php?page=auth&action=logout">Abmelden</a>
                    <?php endif; ?>
                </div>
            </div>

            <a href="index.php?page=cart&action=view" title="Warenkorb">
                <button type="button" id="cart-button" class="icon-btn" aria-label="Warenkorb"><span class="count"><?= $cartCount ?></span></button>
            </a>
            <button id="theme-toggle" class="icon-btn" title="Hell/Dunkel wechseln" aria-label="Hell/Dunkel wechseln"></button>
        </div>
    </div>

    <!-- Popup-Container für Toasts, Vorschauen -->
    <div id="toast-popup" class="toast-popup"></div>
    <div id="cart-preview-popup" class="cart-preview-popup"></div>
    <div id="cart-popup" class="cart-preview-popup"></div>
    <div id="watchlist-preview-popup" class="watchlist-preview-popup"></div>
    <div id="watch-popup" class="watchlist-preview-popup"></div>
    <div id="popup-stack" class="popup-stack-container"></div>

    <!-- Navigationsmenü -->
    <nav>
        <ul class="nav-menu">
            <li class="dropdown">
                <a href="index.php?page=product&action=list&category=Sportbekleidung">Sportbekleidung</a>
                <ul class="dropdown-menu">
                    <li><a href="index.php?page=product&action=list&category=Sportbekleidung&subcategory=Trikots">Trikots</a></li>
                    <li><a href="index.php?page=product&action=list&category=Sportbekleidung&subcategory=Socken">Socken</a></li>
                    <li><a href="index.php?page=product&action=list&category=Sportbekleidung&subcategory=Handschuhe">Handschuhe</a></li>
                    <li><a href="index.php?page=product&action=list&category=Sportbekleidung&subcategory=Trainingsanzüge">Trainingsanzüge</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="index.php?page=product&action=list&category=Fußballschuhe">Fußballschuhe</a>
                <ul class="dropdown-menu">
                    <li><a href="index.php?page=product&action=list&category=Fußballschuhe&subcategory=Stollen">Stollen</a></li>
                    <li><a href="index.php?page=product&action=list&category=Fußballschuhe&subcategory=Kunstrasen">Kunstrasen</a></li>
                    <li><a href="index.php?page=product&action=list&category=Fußballschuhe&subcategory=Hallenschuhe">Hallenschuhe</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="index.php?page=product&action=list&category=Zubehör">Zubehör</a>
                <ul class="dropdown-menu">
                    <li><a href="index.php?page=product&action=list&category=Zubehör&subcategory=Schienbeinschoner">Schienbeinschoner</a></li>
                    <li><a href="index.php?page=product&action=list&category=Zubehör&subcategory=Fußbälle">Fußbälle</a></li>
                    <li><a href="index.php?page=product&action=list&category=Zubehör&subcategory=Sporttaschen">Sporttaschen</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="index.php?page=product&action=list&sale=1">Sale %</a>
                <ul class="dropdown-menu">
                    <li><a href="index.php?page=product&action=list&category=Sportbekleidung&sale=1">Sportbekleidung</a></li>
                    <li><a href="index.php?page=product&action=list&category=Fußballschuhe&sale=1">Fußballschuhe</a></li>
                    <li><a href="index.php?page=product&action=list&category=Zubehör&sale=1">Zubehör</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="nav-overlay" class="nav-overlay"></div>

    <!-- Hinweis auf Gutscheinaktion -->
    <div class="gutschein-banner">
        <p><span>Code <strong>SP_20</strong>: 20 % Rabatt</span><span>Nur für kurze Zeit</span><span>Lieferung in 2–4 Werktagen</span><span>14 Tage Rückgaberecht</span><span>Code <strong>SP_20</strong>: 20 % Rabatt</span><span>Nur für kurze Zeit</span><span>Lieferung in 2–4 Werktagen</span><span>14 Tage Rückgaberecht</span></p>
    </div>
</header>