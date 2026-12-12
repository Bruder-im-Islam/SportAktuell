<!-- Laith -->
<?php 
include 'view/layout/header.php'; 
?>

<!-- Startseite: Hero mit Hintergrundbild -->
<section class="welcome" style="background-image: url('img/hintergrund-hero.jpg');">
    <!-- Overlay für dunklere Darstellung des Hintergrunds -->
    <div class="welcome-overlay"></div>

    <div class="welcome-content">
        <span class="hero-kicker">Saison 2025/26</span>
        <h1>Dein Spiel.<br><em>Deine Ausrüstung.</em></h1>
        <p>Schuhe, Trikots und Zubehör für Rasen, Halle und Kunstrasen.</p>
        <div class="hero-actions">
            <a href="index.php?page=product&action=list" class="cta-button">Jetzt shoppen</a>
            <a href="index.php?page=product&action=list&sale=1" class="hero-link">Zum Sale</a>
        </div>
    </div>
</section>

<!-- Schnellzugriff auf die Hauptkategorien -->
<div class="category-strip" role="navigation" aria-label="Kategorien">
    <a href="index.php?page=product&action=list&category=Fußballschuhe"><span class="num">01</span><span class="label">Fußballschuhe</span><span class="sub">Stollen · Kunstrasen · Halle</span></a>
    <a href="index.php?page=product&action=list&category=Sportbekleidung"><span class="num">02</span><span class="label">Sportbekleidung</span><span class="sub">Trikots · Trainingsanzüge · Socken</span></a>
    <a href="index.php?page=product&action=list&category=Zubehör"><span class="num">03</span><span class="label">Zubehör</span><span class="sub">Bälle · Schienbeinschoner · Taschen</span></a>
</div>

<?php
// Lade die Produktdaten aus einer JSON-Datei
$produkte = json_decode(file_get_contents('data/products.json'), true)['products'] ?? [];

// Hilfsfunktion: Liefert das erste verfügbare Bild für ein Produkt
function getFirstImage($produkt)
{
    if (!empty($produkt['images'])) {
        if (is_array($produkt['images'])) {
            return $produkt['images'][0]; // Direktes Array
        }
        $decoded = json_decode($produkt['images'], true); // Versuch, JSON zu dekodieren
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && count($decoded) > 0) {
            return $decoded[0]; // Falls gültiges JSON
        }
    }
    // Fallback: Nutze andere Felder oder Placeholder
    return $produkt['imageMain'] ?? ($produkt['image_main'] ?? 'img/placeholder.svg');
}

// Sortiere Produkte nach Preiswert absteigend (Top-Produkte)
$topProdukte = $produkte;
usort($topProdukte, function ($a, $b) {
    return ($b['priceValue'] ?? 0) <=> ($a['priceValue'] ?? 0);
});
$topProdukte = array_slice($topProdukte, 0, 4); // Top 4 Produkte
?>

<!-- Abschnitt: Highlight-Produkte -->
<section class="produkte">
    <h2 class="section-title"><span>Highlights</span> der Woche</h2>
    <div class="einzelprodukt-grid">
        <!-- Zeige die ersten 5 Produkte aus der Liste -->
        <?php foreach (array_slice($produkte, 0, 5) as $produkt): ?>
            <div class="produkt">
                <!-- Produktbild mit HTML-Escaping -->
                <img src="<?= htmlspecialchars($produkt["imageMain"]) ?>" alt="<?= htmlspecialchars($produkt["name"]) ?>">

                <!-- Produktname -->
                <h3><?= htmlspecialchars($produkt["name"]) ?></h3>

                <!-- Preis -->
                <p><?= htmlspecialchars($produkt["price"]) ?></p>

                <!-- Button zum jeweiligen Produkt-Detail -->
                <button type="button" onclick="location.href='index.php?page=product&action=detail&id=<?= (int)$produkt['iid'] ?>'">
                    Zum Produkt
                </button>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Button zum Zurückscrollen -->
<button id="scrollTopBtn" title="Nach oben">⬆</button>

<?php 
include __DIR__ . '/../layout/footer.php'; 
?>