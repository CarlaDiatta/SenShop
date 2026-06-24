<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SenShop Boutique - Mode, Bijoux & Parfums</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
  <a href="index.php" class="logo">Sen<span>Shop</span> &#128718;</a>
  <nav>
    <a href="catalogue.php?cat=vetements">&#128131; Vêtements</a>
    <a href="catalogue.php?cat=bijoux">&#128142; Bijoux</a>
    <a href="catalogue.php?cat=parfums">&#128141; Parfums</a>
  </nav>
  <a href="commande.php" class="panier-btn">&#128222; Commander</a>
</nav>

<div class="hero">
  <h1>&#10024; SenShop Boutique</h1>
  <p>Vêtements tendance, Bijoux élégants & Parfums envoûtants<br>Livraison à Dakar et partout au Sénégal</p>
  <a href="catalogue.php" class="hero-btn">Voir nos produits</a>
</div>

<div class="categories">
  <a href="catalogue.php?cat=vetements" class="cat-card pink">
    <div class="icon">&#128131;</div>
    <h3>Vêtements</h3>
    <p style="font-size:12px;color:#888;margin-top:4px;">Robes, ensembles...</p>
  </a>
  <a href="catalogue.php?cat=bijoux" class="cat-card gold">
    <div class="icon">&#128142;</div>
    <h3>Bijoux</h3>
    <p style="font-size:12px;color:#888;margin-top:4px;">Bracelets, colliers...</p>
  </a>
  <a href="catalogue.php?cat=parfums" class="cat-card purple">
    <div class="icon">&#128141;</div>
    <h3>Parfums</h3>
    <p style="font-size:12px;color:#888;margin-top:4px;">Senteurs féminines...</p>
  </a>
</div>

<div class="section-title">
  <h2>&#128138; Nos Nouveautés</h2>
  <p>Découvrez nos derniers articles tendance</p>
</div>

<div class="produits-grid">
<?php
$result = mysqli_query($conn, "SELECT * FROM produits ORDER BY date_ajout DESC LIMIT 6");
$icons = ['vetements' => '&#128131;', 'bijoux' => '&#128142;', 'parfums' => '&#128141;'];
while ($p = mysqli_fetch_assoc($result)) {
  $icon = $icons[$p['categorie']];
  $prix_fcfa = number_format($p['prix'], 0, ',', ' ');
  echo "
  <div class='produit-card'>
    <div class='produit-img img-{$p['categorie']}'>$icon</div>
    <div class='produit-info'>
      <span class='badge-cat badge-{$p['categorie']}'>" . ucfirst($p['categorie']) . "</span>
      <h3>{$p['nom']}</h3>
      <p class='desc'>{$p['description']}</p>
      <p class='prix'>{$prix_fcfa} FCFA</p>
      <a href='commande.php?produit={$p['id']}' class='btn-commander'>&#128222; Commander</a>
    </div>
  </div>";
}
?>
</div>

<footer>
  <p>&#128205; Dakar, Sénégal &nbsp;|&nbsp; &#128222; WhatsApp : +221 XX XXX XX XX &nbsp;|&nbsp; <span>SenShop Boutique</span> &copy; 2025</p>
</footer>

</body>
</html>
