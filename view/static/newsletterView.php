<!-- Laith -->
<?php 
include __DIR__ . '/../layout/header.php'; 
?>

<?php /* newsletterView.php */ ?>
<section class="newsletter-page">
  <div class="newsletter-container">
    <!-- Überschrift und Einleitungstext -->
    <h1>Newsletter abonnieren</h1>
    <p>
      Melde dich jetzt zu unserem Newsletter an und bleibe informiert über exklusive Angebote, 
      Produktneuheiten und aktuelle Aktionen bei SportX!
    </p>

    <!-- Newsletter-Formular -->
    <form class="newsletter-form" method="post" action="index.php?page=newsletter&action=subscribe">
      <!-- Namensfeld -->
      <label for="newsletter-name">Dein Name</label>
      <input type="text" id="newsletter-name" name="name" required placeholder="Max Mustermann">

      <!-- E-Mail-Feld -->
      <label for="newsletter-email">E-Mail-Adresse</label>
      <input type="email" id="newsletter-email" name="email" required placeholder="max@example.de">

      <!-- Datenschutz-Zustimmung -->
      <label class="checkbox-label">
        <input type="checkbox" name="privacy" required>
        Ich habe die <a href="index.php?page=static&action=datenschutz">Datenschutzerklärung</a> gelesen und stimme zu.
      </label>

      <!-- Absende-Button -->
      <button type="submit" class="newsletter-button">Jetzt abonnieren</button>
    </form>

    <!-- Hinweis zur Abmeldung -->
    <p class="disclaimer">
      Du kannst dich jederzeit mit einem Klick wieder abmelden. Wir versenden keinen Spam.
    </p>
  </div>
</section>


<?php 
include __DIR__ . '/../layout/footer.php'; 
?>