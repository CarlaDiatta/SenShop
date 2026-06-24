<?php include 'config.php';
$cat = isset($_GET['cat']) ? $_GET['cat'] : '';
$where = $cat ? "WHERE categorie='$cat'" : '';
$titre = $cat ? ucfirst($cat) : 'Tous les produits';
$icons = ['vetements'=>'&#128131;','bijoux'=>'&#128142;','parfums'=>'&#128141;'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catalogue - SenShop Boutique</title>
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

<div class="section-title" style="padding-top:30px;">
  <h2><?= $cat ? $icons[$cat].' '.$titre : '&#127977; '.$titre ?></h2>
  <p>Trouvez ce qu'il vous faut parmi notre sélection</p>
</div>

<div style="text-align:center;margin-bottom:10px;">
  <a href="catalogue.php" style="margin:0 8px;color:#9c27b0;text-decoration:none;font-size:14px;">Tout</a>
  <a href="catalogue.php?cat=vetements" style="margin:0 8px;color:#e91e8c;text-decoration:none;font-size:14px;">&#128131; Vêtements</a>
  <a href="catalogue.php?cat=bijoux" style="margin:0 8px;color:#f9a825;text-decoration:none;font-size:14px;">&#128142; Bijoux</a>
  <a href="catalogue.php?cat=parfums" style="margin:0 8px;color:#9c27b0;text-decoration:none;font-size:14px;">&#128141; Parfums</a>
</div>

<div class="produits-grid">
<?php
$result = mysqli_query($conn, "SELECT * FROM produits $where ORDER BY id DESC");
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
