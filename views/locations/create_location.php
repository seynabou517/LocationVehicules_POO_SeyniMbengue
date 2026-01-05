<?php


// Récupérer clients et véhicules depuis session
$clients = $_SESSION['clients'] ?? [];
$vehicules = $_SESSION['vehicules'] ?? [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nouvelle Location</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
 --primary-color: #87CEEB;
 --primary-dark: #4682B4;
 --accent-color: #F0F8FF;
 --white: #fff;
 --text-color: #333;
 --text-light: #666;
 --border-color: #e0e0e0;
 --shadow: 0 4px 6px rgba(0,0,0,0.1);
 --transition: all 0.3s ease;
}

* { margin:0; padding:0; box-sizing:border-box; }

body{
 font-family:'Poppins', sans-serif;
 background:#f8f9fa;
 color: var(--text-color);
 line-height:1.6;
}

.container{
 display:flex;
 min-height:100vh;
}

/* ===== SIDEBAR ===== */
.sidebar{
 width:250px;
 background: linear-gradient(180deg, var(--primary-color), var(--primary-dark));
 color:white;
 transition: var(--transition);
 box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar-header{
 padding:25px 20px;
 border-bottom:1px solid rgba(255,255,255,0.1);
}

.logo{
 display:flex;
 align-items:center;
 gap:12px;
 margin-bottom:10px;
}

.logo i{
 font-size:28px;
 color:white;
}

.logo h2{
 font-size:20px;
 font-weight:600;
}

.nav-menu{
 padding:20px 0;
}

.nav-menu ul{
 list-style:none;
}

.nav-item{
 margin:5px 15px;
}

.nav-item a{
 display:flex;
 align-items:center;
 gap:12px;
 padding:12px 20px;
 color: rgba(255,255,255,0.9);
 text-decoration:none;
 border-radius:8px;
 transition: var(--transition);
}

.nav-item a:hover{
 background-color: rgba(255,255,255,0.1);
 color:white;
}

.nav-item.active a{
 background-color: rgba(255,255,255,0.15);
 color:white;
 border-left: 4px solid white;
}

.nav-item i{
 width:20px;
 text-align:center;
 font-size:18px;
}

/* ===== MAIN ===== */
.main-content{
 flex:1;
 display:flex;
 flex-direction:column;
}

.main-header{
 background:white;
 padding:20px 30px;
 display:flex;
 align-items:center;
 gap:10px;
 box-shadow:0 2px 4px rgba(0,0,0,0.05);
}

.main-header h1{
 font-size:24px;
 font-weight:600;
 color:var(--primary-dark);
}

.content-wrapper{
 flex:1;
 padding:30px;
 overflow-y:auto;
}

/* FORM BOX */
.box{
 background:white;
 padding:30px;
 border-radius:12px;
 box-shadow: var(--shadow);
 max-width:900px;
 margin:auto;
}

.box h2{
 margin-top:0;
 color:var(--primary-dark);
 display:flex;
 align-items:center;
 gap:10px;
}

.form-row{
 display:grid;
 grid-template-columns: repeat(2,1fr);
 gap:20px;
 margin-top:20px;
}

label{
 font-weight:600;
 color:var(--primary-dark);
 margin-bottom:6px;
 display:block;
}

select,
input,
textarea{
 width:100%;
 padding:12px;
 border-radius:8px;
 border:1px solid var(--border-color);
 font-size:14px;
}

textarea{
 resize:none;
}

.actions{
 text-align:right;
 margin-top:25px;
}

.btn{
 padding:10px 18px;
 border-radius:8px;
 border:none;
 cursor:pointer;
 font-weight:500;
 transition: var(--transition);
}

.btn-secondary{
 background:#ddd;
 color:#333;
}

.btn-secondary:hover{
 background:#ccc;
}

.btn-primary{
 background: var(--primary-color);
 color:white;
}

.btn-primary:hover{
 background: var(--primary-dark);
}

/* Responsive */
@media(max-width:768px){
 .form-row{
   grid-template-columns: 1fr;
 }
 .sidebar{
   width:100%;
   height:auto;
 }
 .container{
   flex-direction:column;
 }
}
</style>
</head>

<body>
<div class="container">
<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo"><i class="fas fa-car"></i><h2>Agence Location</h2></div>
    </div>
    <nav class="nav-menu">
        <ul>
            <li class="nav-item"><a href="index.php?page=dashboard"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
            <li class="nav-item"><a href="index.php?page=vehicules"><i class="fas fa-car"></i> Véhicules</a></li>
            <li class="nav-item"><a href="index.php?page=clients"><i class="fas fa-users"></i> Clients</a></li>
            <li class="nav-item active"><a href="index.php?page=locations"><i class="fas fa-key"></i> Locations</a></li>
            <li class="nav-item"><a href="index.php?page=locations&action=historique"><i class="fas fa-history"></i> Historique</a></li>
        </ul>
    </nav>
</aside>

<!-- MAIN -->
<main class="main-content">

<div class="main-header">
    <h1><i class="fas fa-plus-circle"></i> Nouvelle Location</h1>
</div>

<div class="content-wrapper">

<div class="box">
<h2>Ajouter une Location</h2>

<form method="POST" action="index.php?page=locations&action=store">

<div class="form-row">
    <div>
        <label>Client *</label>
        <select name="client_id" required>
            <option value="">Sélectionner un client</option>
            <?php foreach($clients as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= $c['nom']." ".$c['prenom'] ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Véhicule *</label>
        <select name="vehicule_id" required>
            <option value="">Sélectionner un véhicule</option>
            <?php foreach($vehicules as $v): ?>
            <option value="<?= $v['id'] ?>">
                <?= $v['marque']." ".$v['modele'] ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="form-row">
    <div>
        <label>Date Début *</label>
        <input type="date" name="date_debut" required>
    </div>
    <div>
        <label>Date Fin *</label>
        <input type="date" name="date_fin" required>
    </div>
</div>

<div class="form-row">
    <div>
        <label>Montant *</label>
        <input type="number" name="montant" placeholder="Ex: 50000" required>
    </div>
    <div>
        <label>Statut *</label>
        <select name="statut" required>
            <option value="en_cours">En cours</option>
            <option value="terminée">Terminée</option>
            <option value="annulée">Annulée</option>
        </select>
    </div>
</div>

<div style="margin-top:15px;">
<label>Commentaire</label>
<textarea name="commentaire" rows="3"></textarea>
</div>

<div class="actions">
    <a href="index.php?page=locations" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</div>

</form>
</div>

</div>
</main>
</div>
</body>
</html>