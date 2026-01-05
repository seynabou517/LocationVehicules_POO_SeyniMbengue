<?php

// Connexion
$conn = mysqli_connect("localhost", "root", "", "location_vehicules");

// VÉHICULES
$v_total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM vehicules"))[0];
$v_disp = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM vehicules WHERE disponible = 1"))[0];

// CLIENTS  
$c_total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM clients"))[0];

// LOCATIONS EN COURS
$l_en_cours = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM locations WHERE statut = 'en_cours'"))[0];

// CHIFFRE D'AFFAIRES
$ca = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(montant_total), 0) FROM locations WHERE statut = 'terminee'"))[0];

/*** DERNIERES LOCATIONS ***/
$locations = mysqli_query($conn,"
SELECT l.code_location,
       c.nom, c.prenom,
       v.marque, v.modele,
       l.date_debut, l.date_fin_prevue,
       l.montant_total, l.statut
FROM locations l
LEFT JOIN clients c ON l.client_id = c.id
LEFT JOIN vehicules v ON l.vehicule_id = v.id
ORDER BY l.id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de bord</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{margin:0;font-family:Poppins,Arial;background:#f6f7fb}
.container{display:flex;min-height:100vh}

/******** SIDEBAR COMME PAGE AJOUT ********/
.sidebar{
 width:270px;
 background:#6CA6FF;
 color:white;
 padding:25px 0;
 display:flex;
 flex-direction:column;
 justify-content:space-between;
}

.sidebar h2{
 text-align:center;
 margin:0 0 20px 0;
 font-size:20px;
}

.sidebar ul{list-style:none;padding:0;margin-top:20px}
.sidebar li{margin:10px 0}
.sidebar a{
 color:white;text-decoration:none;
 padding:12px 20px;
 display:flex;
 gap:10px;
 align-items:center;
 border-radius:6px;
 transition:0.3s;
}
.sidebar a:hover,.sidebar li.active a{
 background:rgba(255,255,255,0.15);
}
.sidebar i{width:20px;text-align:center;font-size:18px}

/******** MAIN ********/
.main{flex:1}
.header{
 background:white;padding:18px 25px;
 border-bottom:1px solid #e5e5e5;
 font-size:20px;color:#6CA6FF;
}
.content{padding:25px}

/***** CARDS *****/
.stats{
 display:grid;
 grid-template-columns:repeat(4,1fr);
 gap:20px;
}
.card{
 background:white;
 padding:15px 20px;
 border-radius:10px;
 box-shadow:0 5px 12px rgba(0,0,0,0.1);
}
.card h3{margin:0;color:#777;font-size:14px}
.card big{font-size:28px;color:#6CA6FF}
.badge{font-size:11px;padding:3px 6px;border-radius:5px;background:#e7f4ff;color:#6CA6FF}

/***** BOX *****/
.box{
 background:white;
 padding:20px;
 border-radius:10px;
 margin-top:25px;
 box-shadow:0 5px 12px rgba(0,0,0,0.1);
}

.box-title{
 display:flex;
 justify-content:space-between;
 align-items:center;
 margin-bottom:10px;
}
.btn-small{
 background:#6CA6FF;
 color:white;
 padding:6px 10px;
 border-radius:6px;
 text-decoration:none;
 font-size:13px;
}

/***** TABLE *****/
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd}
th{background:#eef5ff;text-align:left;color:#6CA6FF}

/***** ACTIONS *****/
.actions{
 display:flex;
 gap:15px;
 margin-top:18px;
}
.btn{
 background:#6CA6FF;
 color:white;
 padding:10px 15px;
 border-radius:8px;
 text-decoration:none;
}
.logout{
 padding:20px;
}
</style>
</head>

<body>

<div class="container">

<!-- SIDEBAR -->
<aside class="sidebar">
 <div>
  <h2><i class="fa fa-car"></i> Agence Location</h2>
  <ul>
   <li class="active"><a href="#"><i class="fa fa-gauge"></i> Tableau de bord</a></li>
   <li><a href="index.php?page=vehicules"><i class="fa fa-car"></i> Véhicules</a></li>
   <li><a href="index.php?page=clients"><i class="fa fa-users"></i> Clients</a></li>
   <li><a href="index.php?page=locations"><i class="fa fa-key"></i> Locations</a></li>
   <li><a href="index.php?page=location&view=historique"><i class="fa fa-history"></i> Historique</a></li>
  </ul>
 </div>

 <!-- Déconnexion reste inchangée -->
 <div class="logout">
  <a href="../deconnexion.php" style="
   color:white;
   text-decoration:none;
   padding:12px 20px;
   display:flex;
   gap:10px;
   align-items:center;">
   <i class="fa fa-sign-out"></i> Déconnexion
  </a>
 </div>
</aside>

<!-- MAIN -->
<div class="main">

<div class="header">
 Tableau de bord
</div>

<div class="content">

<!-- STATS -->
<div class="stats">

<div class="card">
 <h3>Véhicules</h3>
 <big><?= $v_total ?></big>
 <div class="badge"><?= $v_disp ?> DISPONIBLES</div>
</div>

<div class="card">
 <h3>Clients</h3>
 <big><?= $c_total ?></big>
 <div class="badge">ACTIFS</div>
</div>

<div class="card">
 <h3>Locations en cours</h3>
 <big><?= $l_en_cours ?></big>
 <div class="badge">EN COURS</div>
</div>

<div class="card">
 <h3>Chiffre d'affaires</h3>
 <big><?= number_format($ca,0,',',' ') ?> Fcfa</big>
 <div class="badge">TOTAL</div>
</div>

</div>

<!-- DERNIERES LOCATIONS -->
<div class="box">
<div class="box-title">
 <h3><i class="fa fa-key"></i> Dernières Locations</h3>
 <a class="btn-small" href="index.php?page=locations">Voir toutes</a>
</div>

<table>
<tr>
<th>Code</th>
<th>Véhicule</th>
<th>Client</th>
<th>Date début</th>
<th>Date fin</th>
<th>Montant</th>
<th>Statut</th>
</tr>

<?php while($l=mysqli_fetch_assoc($locations)){ ?>
<tr>
<td><?= $l['code_location'] ?></td>
<td><?= $l['marque']." ".$l['modele'] ?></td>
<td><?= $l['nom']." ".$l['prenom'] ?></td>
<td><?= $l['date_debut'] ?></td>
<td><?= $l['date_fin_prevue'] ?></td>
<td><?= $l['montant_total'] ?> Fcfa</td>
<td><?= $l['statut'] ?></td>
</tr>
<?php } ?>

</table>
</div>

<!-- ACTIONS -->
<div class="box">
<h3>⚡ Actions Rapides</h3>

<div class="actions">
<a class="btn" href="index.php?page=vehicules&action=create">+ Ajouter Véhicule</a>
<a class="btn" href="index.php?page=clients&action=create">+ Ajouter Client</a>
<a class="btn" href="index.php?page=locations&action=create">+ Nouvelle Location</a>
<a class="btn" href="#">📊 Statistiques</a>
</div>

</div>

</div>
</div>

</div>
</body>
</html>