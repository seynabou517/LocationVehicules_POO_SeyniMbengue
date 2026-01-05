<?php
// views/vehicules/create.php
require_once __DIR__ . '/../../models/Vehicules.php';

// Générer un code véhicule unique
$codeVehicule = 'VEH' . date('YmdHis'); // ex: VEH20260102153045
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ajouter un Véhicule - Location Véhicules</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: #87CEEB;
    --primary-dark: #4682B4;
    --border-color: #e0e0e0;
    --shadow: 0 4px 6px rgba(0,0,0,0.1);
    --text-color: #333;
    --text-light: #666;
    --accent-color: #F0F8FF;
}

/* Reset */
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Poppins', sans-serif; background:#f8f9fa; color:var(--text-color); }
.container { display:flex; min-height:100vh; }

/* Sidebar */
.sidebar { width:250px; background:linear-gradient(180deg,var(--primary-color),var(--primary-dark)); color:white; box-shadow:2px 0 10px rgba(0,0,0,0.1);}
.sidebar-header { padding:25px 20px; border-bottom:1px solid rgba(255,255,255,0.1);}
.logo { display:flex; align-items:center; gap:12px; margin-bottom:10px; }
.logo i { font-size:28px; }
.nav-menu ul { list-style:none; padding:20px 0; }
.nav-item { margin:5px 15px; }
.nav-item a { color:white; text-decoration:none; display:flex; align-items:center; gap:10px; padding:10px 15px; border-radius:8px; transition:0.3s; }
.nav-item.active a { background: rgba(255,255,255,0.15); border-left:4px solid white; }
.nav-item a:hover { background: rgba(255,255,255,0.1); }

/* Main content */
.main-content { flex:1; display:flex; flex-direction:column; }
.main-header { background:white; padding:20px 30px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 4px rgba(0,0,0,0.05); border-radius:8px; margin-bottom:20px; }
.main-header h1 { font-size:24px; color:var(--primary-dark); }
.content-wrapper { flex:1; padding:30px; overflow-y:auto; }

/* Form container */
.form-container { max-width:900px; margin:0 auto; background:white; padding:40px; border-radius:12px; box-shadow:var(--shadow); }

/* Labels & inputs */
label { display:block; margin-bottom:8px; font-weight:500; color:var(--primary-dark); }
.required::after { content:" *"; color:red; }
input, select, textarea { width:100%; padding:12px; border:1px solid var(--border-color); border-radius:8px; margin-bottom:20px; font-family:'Poppins',sans-serif; font-size:14px; }

/* Grid 2 colonnes */
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
.form-row .form-group { margin-bottom:0; }

/* Boutons */
.btn { padding:12px 25px; border:none; border-radius:8px; cursor:pointer; font-weight:500; display:inline-flex; align-items:center; gap:8px; font-size:14px; transition:0.3s; text-decoration:none; }
.btn-primary { background:var(--primary-color); color:white; }
.btn-primary:hover { background:var(--primary-dark); transform:translateY(-2px); }
.btn-secondary { background:#f8f9fa; color:var(--text-color); border:1px solid var(--border-color); }
.btn-secondary:hover { background:#e9ecef; }

/* Form actions */
.form-actions { display:flex; justify-content:flex-end; gap:15px; margin-top:20px; }

/* Type cards */
.type-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:15px; margin-bottom:30px;}
.type-card { border:2px solid var(--border-color); border-radius:8px; padding:25px; text-align:center; cursor:pointer; transition:0.3s; background:white; }
.type-card:hover, .type-card.selected { border-color:var(--primary-color); background:var(--accent-color);}
.type-icon { font-size:40px; color:var(--primary-color); margin-bottom:12px;}
.type-label { font-weight:600; color:var(--primary-dark); font-size:16px; }

/* Footer */
.main-footer { background:white; padding:20px 30px; text-align:center; color:var(--text-light); border-top:1px solid var(--border-color); }

/* Responsive */
@media(max-width:768px) {
    .container{ flex-direction:column; }
    .form-container{ padding:25px; }
    .form-row { grid-template-columns:1fr; }
    .type-cards{ grid-template-columns:repeat(auto-fit,minmax(120px,1fr)); }
}
</style>
</head>
<body>
<div class="container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo"><i class="fas fa-car"></i><h2>Agence Location</h2></div>
            <p class="tagline">Gestion professionnelle de véhicules</p>
        </div>
        <nav class="nav-menu">
            <ul>
                <li class="nav-item"><a href="index.php?page=dashboard"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
                <li class="nav-item active"><a href="index.php?page=vehicules"><i class="fas fa-car"></i> Véhicules</a></li>
                <li class="nav-item"><a href="index.php?page=clients"><i class="fas fa-users"></i> Clients</a></li>
                <li class="nav-item"><a href="index.php?page=locations"><i class="fas fa-key"></i> Locations</a></li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <header class="main-header">
            <h1>Ajouter un Véhicule</h1>
            <a href="index.php?page=vehicules" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </header>

        <div class="content-wrapper">
            <div class="form-container">
                <form action="index.php?page=vehicules&action=store" method="POST">

                    <!-- Code véhicule (hidden) -->
                    <input type="hidden" name="code_vehicule" value="<?= $codeVehicule ?>">

                    <!-- Type véhicule -->
                    <label class="required">Type de véhicule</label>
                    <div class="type-cards">
                        <div class="type-card selected" onclick="selectType(this,'voiture')">
                            <div class="type-icon"><i class="fas fa-car"></i></div>
                            <div class="type-label">Voiture</div>
                        </div>
                        <div class="type-card" onclick="selectType(this,'suv')">
                            <div class="type-icon"><i class="fas fa-truck"></i></div>
                            <div class="type-label">SUV</div>
                        </div>
                        <div class="type-card" onclick="selectType(this,'utilitaire')">
                            <div class="type-icon"><i class="fas fa-truck-pickup"></i></div>
                            <div class="type-label">Utilitaire</div>
                        </div>
                    </div>
                    <input type="hidden" name="type" id="type_vehicule" value="voiture">

                    <!-- Formulaire 2 colonnes -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Marque</label>
                            <select name="marque">
                                <option value="">Sélectionnez</option>
                                <option value="Toyota">Toyota</option>
                                <option value="Renault">Renault</option>
                                <option value="Peugeot">Peugeot</option>
                                <option value="BMW">BMW</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="required">Modèle</label>
                            <input type="text" name="modele">
                        </div>
                        <div class="form-group">
                            <label>Immatriculation</label>
                            <input type="text" name="immatriculation">
                        </div>
                        <div class="form-group">
                            <label>Année</label>
                            <select name="annee">
                                <?php for($i=date('Y'); $i>=2010; $i--): ?>
                                <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Couleur</label>
                            <input type="text" name="couleur">
                        </div>
                        <div class="form-group">
                            <label class="required">Prix journalier (€)</label>
                            <input type="number" name="prix_journalier" step="0.01">
                        </div>
                        <div class="form-group">
                            <label>Carburant</label>
                            <select name="carburant">
                                <option value="">Sélectionnez</option>
                                <option value="Essence">Essence</option>
                                <option value="Diesel">Diesel</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                        <a href="index.php?page=vehicules" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Annuler</a>
                    </div>
                </form>
            </div>
        </div>

        <footer class="main-footer">
            &copy; <?= date('Y') ?> Location Véhicules
        </footer>
    </main>
</div>

<script>
function selectType(el,value){
    document.getElementById('type_vehicule').value=value;
    document.querySelectorAll('.type-card').forEach(c=>c.classList.remove('selected'));
    el.classList.add('selected');
}
</script>
</body>
</html>