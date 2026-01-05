<?php
require_once __DIR__ . '/../../controllers/ClientsController.php';
$controller = new ClientsController();

if(isset($_POST['save'])){
    $controller->store(); // enregistre le client
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ajouter un Client - Location Véhicules</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: #87CEEB;
    --primary-dark: #4682B4;
    --accent-color: #F0F8FF;
    --border-color: #e0e0e0;
    --shadow: 0 4px 6px rgba(0,0,0,0.1);
    --text-color: #333;
    --text-light: #666;
}

/* Reset */
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Poppins',sans-serif; background:#f8f9fa; color:var(--text-color); }

/* Layout */
.container { display:flex; min-height:100vh; }
.sidebar { width:250px; background:linear-gradient(180deg,var(--primary-color),var(--primary-dark)); color:white; box-shadow:2px 0 10px rgba(0,0,0,0.1); }
.sidebar-header { padding:25px 20px; border-bottom:1px solid rgba(255,255,255,0.1); }
.logo { display:flex; align-items:center; gap:12px; margin-bottom:10px; }
.logo i { font-size:28px; color:white; }
.logo h2 { font-size:20px; font-weight:600; }
.tagline { font-size:12px; opacity:.8; margin-top:5px; }
.nav-menu { padding:20px 0; }
.nav-menu ul { list-style:none; }
.nav-item { margin:5px 15px; }
.nav-item a { display:flex; align-items:center; gap:15px; padding:12px 20px; color:rgba(255,255,255,.9); text-decoration:none; border-radius:8px; transition:.3s; }
.nav-item.active a { background-color:rgba(255,255,255,.15); color:white; border-left:4px solid white; }
.nav-item a:hover { background-color:rgba(255,255,255,.1); color:white; }
.nav-item i { width:20px; text-align:center; font-size:18px; }

/* Main content */
.main-content { flex:1; display:flex; flex-direction:column; }
.main-header { background:white; padding:20px 30px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 4px rgba(0,0,0,.05); border-radius:8px; margin-bottom:25px; }
.header-left h1 { font-size:24px; color:var(--primary-dark); font-weight:600; }
.header-right a { text-decoration:none; }

/* Content wrapper */
.content-wrapper { flex:1; padding:30px; overflow-y:auto; }

/* Form container */
.form-container { max-width:900px; margin:0 auto; background:white; padding:40px; border-radius:12px; box-shadow:var(--shadow); }
.form-header { margin-bottom:30px; text-align:center; }
.form-header h2 { font-size:24px; color:var(--primary-dark); margin-bottom:10px; display:flex; align-items:center; justify-content:center; gap:10px; }

/* Type client cards */
.client-type { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:20px; margin-bottom:30px; }
.type-card { border:2px solid var(--border-color); border-radius:8px; padding:25px; text-align:center; cursor:pointer; transition:all .3s; background:white; }
.type-card:hover, .type-card.selected { border-color:var(--primary-color); background:var(--accent-color); }
.type-icon { font-size:32px; color:var(--primary-color); margin-bottom:10px; }
.type-label { font-weight:600; color:var(--primary-dark); }
.type-desc { font-size:13px; color:var(--text-light); margin-top:5px; }

/* Form rows */
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:25px; }
.form-row .form-group { margin-bottom:0; }

/* Labels & inputs */
label { display:block; margin-bottom:8px; font-weight:500; color:var(--primary-dark); }
.required::after { content:" *"; color:red; }
input, select, textarea { width:100%; padding:12px 15px; border:1px solid var(--border-color); border-radius:8px; font-size:14px; }
input:focus, select:focus, textarea:focus { outline:none; border-color:var(--primary-color); box-shadow:0 0 0 3px rgba(135,206,235,.2); }

/* Buttons */
.btn { padding:12px 25px; border:none; border-radius:8px; cursor:pointer; font-weight:500; display:inline-flex; align-items:center; gap:8px; font-size:14px; min-width:120px; justify-content:center; text-decoration:none; transition:.3s; }
.btn-primary { background:var(--primary-color); color:white; }
.btn-primary:hover { background:var(--primary-dark); transform:translateY(-2px); }
.btn-secondary { background:#f8f9fa; color:var(--text-color); border:1px solid var(--border-color); }
.btn-secondary:hover { background:#e9ecef; }

/* Form actions */
.form-actions { display:flex; justify-content:flex-end; gap:15px; margin-top:30px; padding-top:20px; border-top:1px solid var(--border-color); }

/* Footer */
.main-footer { background:white; padding:20px 30px; text-align:center; color:var(--text-light); border-top:1px solid var(--border-color); }

/* Responsive */
@media(max-width:768px){
    .container { flex-direction:column; }
    .form-container { padding:25px; }
    .form-row { grid-template-columns:1fr; }
    .client-type { grid-template-columns:repeat(auto-fit,minmax(120px,1fr)); }
}
</style>
</head>
<body>
<div class="container">

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo"><i class="fas fa-car"></i><h2>Agence Location</h2></div>
        <p class="tagline">Gestion professionnelle de véhicules</p>
    </div>
    <nav class="nav-menu">
        <ul>
            <li class="nav-item"><a href="index.php?page=dashboard"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
            <li class="nav-item"><a href="index.php?page=vehicules"><i class="fas fa-car"></i> Véhicules</a></li>
            <li class="nav-item active"><a href="index.php?page=clients"><i class="fas fa-users"></i> Clients</a></li>
            <li class="nav-item"><a href="index.php?page=locations"><i class="fas fa-key"></i> Locations</a></li>
        </ul>
    </nav>
</aside>

<!-- Main content -->
<main class="main-content">
<header class="main-header">
    <div class="header-left"><h1>Ajouter un Client</h1></div>
    <div class="header-right"><a href="index.php?page=clients" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a></div>
</header>

<div class="content-wrapper">
<div class="form-container">
<div class="form-header"><h2><i class="fas fa-user-plus"></i> Nouveau Client</h2></div>

<form method="POST" action="index.php?page=clients&action=store">
    <!-- Type de client -->
    <div class="form-group">
        <label class="required">Type de client</label>
        <div class="client-type">
            <div class="type-card selected" onclick="selectClientType(this,'particulier')">
                <div class="type-icon"><i class="fas fa-user"></i></div>
                <div class="type-label">Particulier</div>
                <div class="type-desc">Client individuel</div>
            </div>
            <div class="type-card" onclick="selectClientType(this,'professionnel')">
                <div class="type-icon"><i class="fas fa-briefcase"></i></div>
                <div class="type-label">Professionnel</div>
                <div class="type-desc">Entreprise ou société</div>
            </div>
            <div class="type-card" onclick="selectClientType(this,'occasionnel')">
                <div class="type-icon"><i class="fas fa-star"></i></div>
                <div class="type-label">Occasionnel</div>
                <div class="type-desc">Location ponctuelle</div>
            </div>
        </div>
        <input type="hidden" name="type_client" id="client_type" value="particulier" required>
    </div>

    <!-- Infos perso -->
    <div class="form-row">
        <div class="form-group">
            <label for="prenom" class="required">Prénom</label>
            <input type="text" id="prenom" name="prenom" required placeholder="Ex: Jean">
        </div>
        <div class="form-group">
            <label for="nom" class="required">Nom</label>
            <input type="text" id="nom" name="nom" required placeholder="Ex: Dupont">
        </div>
    </div>

    <!-- Coordonnées -->
    <div class="form-row">
        <div class="form-group">
            <label for="email" class="required">Email</label>
            <input type="email" id="email" name="email" required placeholder="exemple@email.com">
        </div>
        <div class="form-group">
            <label for="telephone" class="required">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" required placeholder="Ex: 0123456789">
        </div>
    </div>

    <!-- Adresse -->
    <div class="form-group">
        <label for="adresse" class="required">Adresse</label>
        <textarea id="adresse" name="adresse" rows="3" required placeholder="Numéro, rue, code postal, ville..."></textarea>
    </div>

    <!-- Permis -->
    <div class="form-row">
        <div class="form-group">
            <label for="permis_numero" class="required">N° Permis de conduire</label>
            <input type="text" id="permis_numero" name="permis_numero" required placeholder="Ex: 12AB3456789">
        </div>
        <div class="form-group">
            <label for="permis_date" class="required">Date d'obtention</label>
            <input type="date" id="permis_date" name="permis_date" required max="<?= date('Y-m-d') ?>">
        </div>
    </div>

    <!-- Pièce identité -->
    <div class="form-row">
        <div class="form-group">
            <label for="piece_identite" class="required">Type de pièce</label>
            <select id="piece_identite" name="piece_identite" required>
                <option value="">Sélectionnez</option>
                <option value="Carte d'identité">Carte d'identité</option>
                <option value="Passeport">Passeport</option>
                <option value="Permis de conduire">Permis de conduire</option>
            </select>
        </div>
        <div class="form-group">
            <label for="piece_numero" class="required">Numéro de pièce</label>
            <input type="text" id="piece_numero" name="piece_numero" required placeholder="Ex: 12AB34567">
        </div>
    </div>

    <!-- Notes -->
    <div class="form-group">
        <label for="notes">Notes & observations</label>
        <textarea id="notes" name="notes" rows="3" placeholder="Informations complémentaires sur le client..."></textarea>
    </div>

    <div class="form-actions">
        <a href="index.php?page=clients" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        <button type="submit" name="save" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
    </div>
</form>
</div>
</div>
</main>
</div>

<script>
function selectClientType(el,value){
    document.getElementById('client_type').value=value;
    document.querySelectorAll('.type-card').forEach(c=>c.classList.remove('selected'));
    el.classList.add('selected');
}
</script>
</body>
</html>