<?php include 'config.php';
$produit_id = isset($_GET['produit']) ? (int)$_GET['produit'] : 0;
$produit = null;
if ($produit_id) {
  $r = mysqli_query($conn, "SELECT * FROM produits WHERE id=$produit_id");
  $produit = mysqli_fetch_assoc($r);
}
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom = mysqli_real_escape_string($conn, $_POST['nom']);
  $tel = mysqli_real_escape_string($conn, $_POST['telephone']);
  $adresse = mysqli_real_escape_string($conn, $_POST['adresse']);
  $pid = (int)$_POST['produit_id'];
  $qte = (int)$_POST['quantite'];
  $r2 = mysqli_query($conn, "SELECT prix FROM produits WHERE id=$pid");
  $pr = mysqli_fetch_assoc($r2);
  $total = $pr['prix'] * $qte;
  mysqli_query($conn, "INSERT INTO commandes (client_nom, client_telephone, client_adresse, produit_id, quantite, total) VALUES ('$nom','$tel','$adresse',$pid,$qte,$total)");
  $success = true;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Commander - SenShop Boutique</title>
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

<div class="form-container">
  <h2>&#128222; Passer une Commande</h2>
  <?php if ($success): ?>
    <div class="alert-success">&#10003; Commande envoyée ! Nous vous contacterons sur WhatsApp très bientôt.</div>
  <?php endif; ?>
  <form method="POST">
    <div class="form-group">
      <label>Produit</label>
      <select name="produit_id" required>
        <?php
        $tous = mysqli_query($conn, "SELECT * FROM produits ORDER BY categorie");
        while ($p = mysqli_fetch_assoc($tous)) {
          $sel = ($produit && $produit['id'] == $p['id']) ? 'selected' : '';
          echo "<option value='{$p['id']}' $sel>{$p['nom']} — ".number_format($p['prix'],0,',',' ')." FCFA</option>";
        }
        ?>
      </select>
    </div>
    <div class="form-group">
      <label>Quantité</label>
      <input type="number" name="quantite" value="1" min="1" required>
    </div>
    <div class="form-group">
      <label>Votre nom complet</label>
      <input type="text" name="nom" placeholder="Ex: Fatou Diallo" required>
    </div>
    <div class="form-group">
      <label>Numéro WhatsApp</label>
      <input type="text" name="telephone" placeholder="Ex: +221 77 XXX XX XX" required>
    </div>
    <div class="form-group">
      <label>Adresse de livraison</label>
      <textarea name="adresse" rows="3" placeholder="Ex: Quartier, Rue, Dakar" required></textarea>
    </div>
    <button type="submit" class="btn-submit">&#9989; Confirmer ma commande</button>
  </form>
</div>

<footer>
  <p>&#128205; Dakar, Sénégal &nbsp;|&nbsp; &#128222; WhatsApp : +221 XX XXX XX XX &nbsp;|&nbsp; <span>SenShop Boutique</span> &copy; 2025</p>
</footer>
</body>
</html>
