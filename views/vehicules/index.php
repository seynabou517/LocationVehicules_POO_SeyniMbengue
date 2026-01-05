<?php
// Assurez-vous que votre contrôleur fournit $vehicules
// Exemple : $vehiculeModel = new Voiture(); $vehicules = $vehiculeModel->all();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Véhicules - Location Véhicules</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ===== STYLES GLOBAUX ===== */
        :root {
            --primary-color: #87CEEB;
            --primary-dark: #4682B4;
            --secondary-color: #FFFFFF;
            --accent-color: #F0F8FF;
            --text-color: #333333;
            --text-light: #666666;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
            --border-color: #e0e0e0;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins', sans-serif; background-color:#f8f9fa; color:var(--text-color); line-height:1.6; }
        .container { display:flex; min-height:100vh; }

        /* ===== SIDEBAR ===== */
        .sidebar { width:250px; background:linear-gradient(180deg, var(--primary-color), var(--primary-dark)); color:white; transition:var(--transition); box-shadow:2px 0 10px rgba(0,0,0,0.1); z-index:1000; }
        .sidebar-header { padding:25px 20px; border-bottom:1px solid rgba(255,255,255,0.1); }
        .logo { display:flex; align-items:center; gap:12px; margin-bottom:10px; }
        .logo i { font-size:28px; color:white; }
        .logo h2 { font-size:20px; font-weight:600; }
        .tagline { font-size:12px; opacity:0.8; margin-top:5px; }
        .nav-menu { padding:20px 0; }
        .nav-menu ul { list-style:none; }
        .nav-item { margin:5px 15px; }
        .nav-item a { display:flex; align-items:center; gap:15px; padding:12px 20px; color:rgba(255,255,255,0.9); text-decoration:none; border-radius:8px; transition:var(--transition); }
        .nav-item a:hover { background-color: rgba(255,255,255,0.1); color:white; }
        .nav-item.active a { background-color: rgba(255,255,255,0.15); color:white; border-left:4px solid white; }
        .nav-item i { width:20px; text-align:center; font-size:18px; }

        /* ===== MAIN CONTENT ===== */
        .main-content { flex:1; display:flex; flex-direction:column; }
        .main-header { background-color:white; padding:20px 30px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 4px rgba(0,0,0,0.05); border-radius:8px; margin-bottom:20px; }
        .main-header h1 { font-size:24px; font-weight:600; color:var(--primary-dark); }

        /* Bouton Ajouter Véhicule */
        .btn {
            padding:10px 20px;
            border:none;
            border-radius:8px;
            cursor:pointer;
            font-weight:500;
            transition:var(--transition);
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            gap:8px;
            font-size:14px;
        }
        .btn-primary { background-color:var(--primary-color); color:white; }
        .btn-primary:hover { background-color:var(--primary-dark); transform:translateY(-2px); }
        .btn-success { background-color:var(--success-color); color:white; }
        .btn-danger { background-color:var(--danger-color); color:white; }
        .btn-sm { padding:5px 10px; font-size:12px; }

        .content-wrapper { flex:1; padding:30px; overflow-y:auto; }

        .table-container { background-color:white; border-radius:12px; padding:25px; box-shadow:var(--shadow); margin-bottom:30px; }
        .table-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; }
        .table-header h2 { font-size:20px; color:var(--primary-dark); display:flex; align-items:center; gap:10px; }

        table { width:100%; border-collapse:collapse; }
        th { background-color:var(--accent-color); color:var(--primary-dark); padding:15px; text-align:left; font-weight:600; border-bottom:2px solid var(--border-color); }
        td { padding:15px; border-bottom:1px solid var(--border-color); }
        tr:hover { background-color: rgba(135,206,235,0.05); }

        .badge { display:inline-block; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; text-transform:uppercase; }
        .badge-success { background-color: rgba(40,167,69,0.1); color:var(--success-color); }
        .badge-warning { background-color: rgba(255,193,7,0.1); color:var(--warning-color); }
        .badge-danger { background-color: rgba(220,53,69,0.1); color:var(--danger-color); }

        .actions { display:flex; gap:8px; }
        .action-btn { padding:6px 12px; border:none; border-radius:6px; cursor:pointer; font-size:12px; font-weight:500; transition:var(--transition); display:inline-flex; align-items:center; gap:5px; }
        .action-edit { background-color: rgba(135,206,235,0.1); color: var(--primary-dark); border:1px solid var(--primary-color); }
        .action-edit:hover { background-color: var(--primary-color); color:white; }
        .action-delete { background-color: rgba(220,53,69,0.1); color: var(--danger-color); border:1px solid var(--danger-color); }
        .action-delete:hover { background-color: var(--danger-color); color:white; }

        /* Filtres */
        .filters { background-color: var(--accent-color); padding:20px; border-radius:8px; margin-bottom:20px; display:flex; flex-direction:column; }
        .filter-group { display:flex; gap:15px; flex-wrap:wrap; }
        .filter-item { flex:1; min-width:200px; }
        label { display:block; margin-bottom:5px; font-weight:500; color:var(--primary-dark); }
        input, select { width:100%; padding:10px; border:1px solid var(--border-color); border-radius:6px; font-family:'Poppins', sans-serif; }

        /* Bouton Filtrer aligné */
        .filter-item button { width:100%; background-color:var(--primary-color); color:white; border:none; padding:10px; border-radius:8px; cursor:pointer; transition:var(--transition); }
        .filter-item button:hover { background-color:var(--primary-dark); transform:translateY(-2px); }

        .main-footer { background-color:white; padding:20px 30px; text-align:center; color:var(--text-light); border-top:1px solid var(--border-color); }

        @media(max-width:768px){
            .container{ flex-direction:column; }
            .sidebar{ width:100%; height:auto; }
            table{ display:block; overflow-x:auto; }
            .table-header{ flex-direction:column; gap:10px; text-align:center; }
            .filter-group{ flex-direction:column; }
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
                <li class="nav-item active"><a href="index.php?page=vehicules"><i class="fas fa-car"></i> Véhicules</a></li>
                <li class="nav-item"><a href="index.php?page=clients"><i class="fas fa-users"></i> Clients</a></li>
                <li class="nav-item"><a href="index.php?page=locations"><i class="fas fa-key"></i> Locations</a></li>
                <li class="nav-item"><a href="index.php?page=locations&action=historique"><i class="fas fa-history"></i> Historique</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="main-header">
            <h1>Gestion des Véhicules</h1>
            <a href="index.php?page=vehicules&action=create" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter Véhicule</a>
        </header>

        <div class="content-wrapper">
            <!-- Filtres -->
            <div class="filters">
                <h3 style="margin-bottom:15px; color:var(--primary-dark);"><i class="fas fa-filter"></i> Filtres</h3>
                <div class="filter-group">
                    <div class="filter-item">
                        <label for="type">Type de véhicule</label>
                        <select id="type">
                            <option value="">Tous les types</option>
                            <option value="SUV">SUV</option>
                            <option value="Citadine">Citadine</option>
                            <option value="Berline">Berline</option>
                        </select>
                    </div>
                    <div class="filter-item">
                        <label for="marque">Marque</label>
                        <input type="text" id="marque" placeholder="Rechercher par marque...">
                    </div>
                    <div class="filter-item">
                        <label for="disponibilite">Disponibilité</label>
                        <select id="disponibilite">
                            <option value="">Tous</option>
                            <option value="1">Disponible</option>
                            <option value="0">Indisponible</option>
                        </select>
                    </div>
                    <div class="filter-item" style="align-self:flex-end;">
                        <button><i class="fas fa-search"></i> Filtrer</button>
                    </div>
                </div>
            </div>

            <!-- Tableau véhicules -->
            <div class="table-container">
                <div class="table-header">
                    <h2><i class="fas fa-list"></i> Liste des Véhicules</h2>
                    <div style="display:flex; gap:10px;">
                        <?php 
                            $disponibles = array_filter($vehicules, fn($v)=>$v['disponible']==1);
                            $indisponibles = array_filter($vehicules, fn($v)=>$v['disponible']==0);
                        ?>
                        <span class="badge badge-success"><?= count($disponibles) ?> disponibles</span>
                        <span class="badge badge-warning"><?= count($indisponibles) ?> indisponibles</span>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>IMMAT</th>
                            <th>MARQUE</th>
                            <th>MODÈLE</th>
                            <th>TYPE</th>
                            <th>ANNÉE</th>
                            <th>PRIX/JOUR</th>
                            <th>STATUT</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($vehicules as $vehicule): ?>
                            <tr>
                                <td><strong><?= $vehicule['immatriculation'] ?></strong></td>
                                <td><?= $vehicule['marque'] ?></td>
                                <td><?= $vehicule['modele'] ?></td>
                                <td><?= $vehicule['type'] ?></td>
                                <td><?= $vehicule['annee'] ?></td>
                                <td><?= number_format($vehicule['prix_journalier'],2,',',' ') ?> €</td>
                                <td>
                                    <?php if($vehicule['disponible']): ?>
                                        <span class="badge badge-success">Disponible</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Indisponible</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="action-btn action-edit" onclick="window.location.href='index.php?page=vehicules&action=edit&id=<?= $vehicule['id'] ?>'">
                                            <i class="fas fa-edit"></i> Modifier
                                        </button>
                                        <button class="action-btn action-delete" onclick="deleteVehicule(<?= $vehicule['id'] ?>)">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Résumé -->
                <div style="margin-top:20px; padding-top:15px; border-top:1px solid var(--border-color);">
                    <p style="color: var(--text-light); font-size:14px;">
                        <i class="fas fa-info-circle"></i>
                        Total: <?= count($vehicules) ?> véhicules
                        | Disponibles: <?= count($disponibles) ?>
                        | Revenu journalier potentiel: 
                        <?= number_format(array_sum(array_column($disponibles,'prix_journalier')),2,',',' ') ?> €
                    </p>
                </div>
            </div>
        </div>

        <footer class="main-footer">
            <p>&copy; <?= date('Y') ?> Location Véhicules - Tous droits réservés</p>
            <p>Projet POO - Application PHP Orientée Objet</p>
        </footer>
    </main>
</div>

<script>
function deleteVehicule(id) {
    if(confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?')) {
        const row = event.target.closest('tr');
        row.style.opacity='0.5';
        setTimeout(()=>{ row.remove(); updateStats(); alert('Véhicule supprimé avec succès !'); }, 300);
    }
}

function updateStats() {
    const rows = document.querySelectorAll('tbody tr');
    const total = rows.length;
    const disponibles = Array.from(rows).filter(r=>r.querySelector('.badge-success')!==null).length;
    document.querySelectorAll('.badge-success').forEach(b=>{ if(b.textContent.includes('disponibles')) b.textContent=disponibles+' disponibles'; });
    document.querySelectorAll('.badge-warning').forEach(b=>{ if(b.textContent.includes('indisponibles')) b.textContent=(total-disponibles)+' indisponibles'; });
}
</script>
</body>
</html>