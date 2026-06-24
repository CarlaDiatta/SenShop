<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Admin - SenShop Boutique</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .admin-wrap { max-width: 900px; margin: 30px auto; padding: 0 20px; }
    .admin-title { color: #9c27b0; font-size: 22px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.07); }
    th { background: linear-gradient(135deg, #9c27b0, #e91e8c); color: white; padding: 12px 14px; text-align: left; font-size: 13px; }
    td { padding: 11px 14px; border-bottom: 0.5px solid #f0f0f0; font-size: 13px; }
    tr:last-child td { border-bottom: none; }
    .statut { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
    .statut-en_attente { background: #FAEEDA; color: #854F0B; }
    .statut-confirmee { background: #E1F5EE; color: #0F6E56; }
    .statut-livree { background: #EEEDFE; color: #534AB7; }
  </style>
</head>
<body>
<nav class="navbar">
  <a href="index.php" class="logo">Sen<span>Shop</span> &#128718;</a>
  <nav><a href="index.php" style="color:white">&#8592; Retour au site</a></nav>
</nav>

<div class="admin-wrap">
  <h2 class="admin-title">&#128203; Tableau de bord — Commandes reçues</h2>
  <table>
    <tr>
      <th>#</th>
      <th>Cliente</th>
      <th>Téléphone</th>
      <th>Produit</th>
      <th>Qté</th>
      <th>Total</th>
      <th>Statut</th>
      <th>Date</th>
    </tr>
    <?php
    $r = mysqli_query($conn, "SELECT c.*, p.nom as produit_nom FROM commandes c LEFT JOIN produits p ON c.produit_id = p.id ORDER BY c.date_commande DESC");
    while ($c = mysqli_fetch_assoc($r)) {
      $total = number_format($c['total'], 0, ',', ' ');
      $date = date('d/m/Y H:i', strtotime($c['date_commande']));
      echo "<tr>
        <td>{$c['id']}</td>
        <td>{$c['client_nom']}</td>
        <td>{$c['client_telephone']}</td>
        <td>{$c['produit_nom']}</td>
        <td>{$c['quantite']}</td>
        <td><strong>{$total} FCFA</strong></td>
        <td><span class='statut statut-{$c['statut']}'>{$c['statut']}</span></td>
        <td>$date</td>
      </tr>";
    }
    ?>
  </table>
</div>
</body>
</html>
