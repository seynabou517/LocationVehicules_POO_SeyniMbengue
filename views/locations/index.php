<?php


// Initialiser les données seulement si elles n'existent pas
if(!isset($_SESSION['locations'])){
    $_SESSION['locations'] = [
        [
            'id' => 1,
            'code_location' => 'LOC-001',
            'vehicule_id' => 1,
            'client_id' => 1,
            'date_debut' => '2026-01-01',
            'date_fin_prevue' => '2026-01-05',
            'montant_total' => 300,
            'statut' => 'en_cours'
        ],
        [
            'id' => 2,
            'code_location' => 'LOC-002',
            'vehicule_id' => 2,
            'client_id' => 2,
            'date_debut' => '2026-01-02',
            'date_fin_prevue' => '2026-01-06',
            'montant_total' => 450,
            'statut' => 'en_cours'
        ]
    ];
}

if(!isset($_SESSION['vehicules'])){
    $_SESSION['vehicules'] = [
        ['id' => 1, 'marque' => 'Toyota', 'modele' => 'Corolla', 'immatriculation' => 'ABC-123'],
        ['id' => 2, 'marque' => 'Honda', 'modele' => 'Civic', 'immatriculation' => 'DEF-456']
    ];
}

if(!isset($_SESSION['clients'])){
    $_SESSION['clients'] = [
        ['id' => 1, 'prenom' => 'Seynabou', 'nom' => 'Mbengue', 'telephone' => '77 123 45 67'],
        ['id' => 2, 'prenom' => 'Jean', 'nom' => 'Dubois', 'telephone' => '77 987 65 43']
    ];
}

// Récupérer les données
$locations = $_SESSION['locations'];
$vehicules = $_SESSION['vehicules'];
$clients = $_SESSION['clients'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Locations - Location Véhicules</title>
    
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
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; color: var(--text-color); line-height: 1.6; }
        
        .container { display: flex; min-height: 100vh; }
        
        /* ===== SIDEBAR ===== */
        .sidebar { width: 250px; background: linear-gradient(180deg, var(--primary-color), var(--primary-dark)); color: white; transition: var(--transition); box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1); z-index: 1000; }
        .sidebar-header { padding: 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .logo { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
        .logo i { font-size: 28px; color: white; }
        .logo h2 { font-size: 20px; font-weight: 600; }
        .tagline { font-size: 12px; opacity: 0.8; margin-top: 5px; }
        .nav-menu { padding: 20px 0; }
        .nav-menu ul { list-style: none; }
        .nav-item { margin: 5px 15px; }
        .nav-item a { display: flex; align-items: center; gap: 15px; padding: 12px 20px; color: rgba(255,255,255,0.9); text-decoration: none; border-radius: 8px; transition: var(--transition); }
        .nav-item a:hover { background-color: rgba(255,255,255,0.1); color: white; }
        .nav-item.active a { background-color: rgba(255,255,255,0.15); color: white; border-left: 4px solid white; }
        .nav-item i { width: 20px; text-align: center; font-size: 18px; }
        
        /* ===== MAIN CONTENT ===== */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .main-header { background-color: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .header-left { display: flex; align-items: center; gap: 20px; }
        .main-header h1 { font-size: 24px; font-weight: 600; color: var(--primary-dark); }
        
        .content-wrapper { flex: 1; padding: 30px; overflow-y: auto; }
        
        .table-container { background-color: white; border-radius: 12px; padding: 25px; box-shadow: var(--shadow); margin-bottom: 30px; }
        .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .table-header h2 { font-size: 20px; color: var(--primary-dark); display: flex; align-items: center; gap: 10px; }
        
        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; transition: var(--transition); text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 14px; }
        .btn-primary { background-color: var(--primary-color); color: white; }
        .btn-primary:hover { background-color: var(--primary-dark); transform: translateY(-2px); }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { background-color: var(--accent-color); color: var(--primary-dark); padding: 15px; text-align: left; font-weight: 600; border-bottom: 2px solid var(--border-color); }
        td { padding: 15px; border-bottom: 1px solid var(--border-color); }
        tr:hover { background-color: rgba(135,206,235,0.05); }
        
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .badge-success { background-color: rgba(40,167,69,0.1); color: var(--success-color); }
        .badge-warning { background-color: rgba(255,193,7,0.1); color: var(--warning-color); }
        .badge-danger { background-color: rgba(220,53,69,0.1); color: var(--danger-color); }
        .badge-info { background-color: rgba(23,162,184,0.1); color: var(--info-color); }
        
        .actions { display: flex; gap: 8px; }
        .action-btn { padding: 6px 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 500; transition: var(--transition); display: inline-flex; align-items: center; gap: 5px; }
        .action-retour { background-color: rgba(40,167,69,0.1); color: var(--success-color); border: 1px solid var(--success-color); }
        .action-retour:hover { background-color: var(--success-color); color: white; }
        .action-annuler { background-color: rgba(220,53,69,0.1); color: var(--danger-color); border: 1px solid var(--danger-color); }
        .action-annuler:hover { background-color: var(--danger-color); color: white; }
        .action-view { background-color: rgba(23,162,184,0.1); color: var(--info-color); border: 1px solid var(--info-color); }
        .action-view:hover { background-color: var(--info-color); color: white; }
        
        .location-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap: 15px; margin-bottom: 20px; }
        .stat-item { background-color: white; padding: 15px; border-radius: 8px; border-left: 4px solid var(--primary-color); box-shadow: var(--shadow); }
        .stat-value { font-size: 24px; font-weight: 700; color: var(--primary-dark); margin-bottom: 5px; }
        .stat-label { font-size: 14px; color: var(--text-light); }
        .progress-container { margin-top: 10px; }
        .progress-bar { height: 6px; background-color: var(--border-color); border-radius: 3px; overflow: hidden; }
        .progress-fill { height: 100%; background-color: var(--primary-color); transition: width 0.3s ease; }
        
        .main-footer { background-color: white; padding: 20px 30px; text-align: center; color: var(--text-light); border-top: 1px solid var(--border-color); }
        
        @media (max-width: 768px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; height: auto; }
            .nav-menu ul { display: flex; overflow-x: auto; padding: 10px 0; }
            .nav-item { margin: 0 10px; }
            .main-header { flex-direction: column; gap: 15px; text-align: center; }
            .table-header { flex-direction: column; gap: 15px; text-align: center; }
            table { display: block; overflow-x: auto; }
            .location-stats { grid-template-columns: 1fr; }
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
                    <li class="nav-item"><a href="index.php?page=clients"><i class="fas fa-users"></i> Clients</a></li>
                    <li class="nav-item active"><a href="index.php?page=locations"><i class="fas fa-key"></i> Locations</a></li>
                    <li class="nav-item"><a href="index.php?page=locations&action=historique"><i class="fas fa-history"></i> Historique</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header"><div class="header-left"><h1>Gestion des Locations</h1></div></header>
            
            <div class="content-wrapper">
                <!-- Statistiques -->
                <div class="location-stats">
                    <?php
                    $en_cours = array_filter($locations, fn($l)=>$l['statut']=='en_cours');
                    $terminees = array_filter($locations, fn($l)=>$l['statut']=='terminée');
                    $total_revenu = array_sum(array_column($locations,'montant_total'));
                    $moyenne_revenu = count($locations)>0 ? round($total_revenu/count($locations),0) : 0;
                    ?>
                    <div class="stat-item"><div class="stat-value"><?=count($en_cours)?></div><div class="stat-label">Locations en cours</div></div>
                    <div class="stat-item"><div class="stat-value"><?=count($terminees)?></div><div class="stat-label">Locations terminées</div></div>
                    <div class="stat-item"><div class="stat-value"><?=number_format($total_revenu,0,',',' ')?> €</div><div class="stat-label">Revenu total</div></div>
                    <div class="stat-item"><div class="stat-value"><?=number_format($moyenne_revenu,0,',',' ')?> €</div><div class="stat-label">Moyenne par location</div></div>
                </div>
                
                <!-- Tableau Locations Actives -->
                <div class="table-container">
                    <div class="table-header">
                        <h2><i class="fas fa-key"></i> Locations Actives</h2>
                        <div style="display:flex;gap:10px;">
                            <span class="badge badge-warning"><?=count($en_cours)?> en cours</span>
                            <a href="index.php?page=locations&action=historique" class="btn btn-primary btn-sm"><i class="fas fa-history"></i> Voir historique</a>
                        </div>
                    </div>
                    
                    <table>
                        <thead>
                            <tr>
                                <th>CODE</th>
                                <th>VÉHICULE</th>
                                <th>CLIENT</th>
                                <th>DATE DÉBUT</th>
                                <th>DATE RETOUR</th>
                                <th>MONTANT</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($locations as $location): 
                                if($location['statut']!='en_cours') continue;
                                $vehicule = current(array_filter($vehicules, fn($v)=>$v['id']==$location['vehicule_id']));
                                $client = current(array_filter($clients, fn($c)=>$c['id']==$location['client_id']));
                                $date_fin_prevue = new DateTime($location['date_fin_prevue']);
                                $aujourdhui = new DateTime();
                                $jours_restants = max(0, $aujourdhui->diff($date_fin_prevue)->days);
                            ?>
                            <tr>
                                <td><strong><?=$location['code_location']?></strong></td>
                                <td><?= $vehicule ? $vehicule['marque'].' '.$vehicule['modele'].' ('.$vehicule['immatriculation'].')' : 'N/A' ?></td>
                                <td><?= $client ? $client['prenom'].' '.$client['nom'].' ('.$client['telephone'].')' : 'N/A' ?></td>
                                <td><?= date('d/m/Y',strtotime($location['date_debut'])) ?></td>
                                <td>
                                    <?= date('d/m/Y',strtotime($location['date_fin_prevue'])) ?><br>
                                    <small class="<?= $jours_restants<=2 ? 'badge badge-danger' : 'badge badge-info' ?>" style="margin-top:5px;"><?= $jours_restants ?> jours restants</small>
                                </td>
                                <td><?= number_format($location['montant_total'],2,',',' ') ?> €</td>
                                <td>
                                    <div class="actions">
                                        <button class="action-btn action-retour" onclick="retourVehicule(<?=$location['id']?>)"><i class="fas fa-undo"></i> Retour</button>
                                        <button class="action-btn action-annuler" onclick="annulerLocation(<?=$location['id']?>)"><i class="fas fa-times"></i> Annuler</button>
                                        <button class="action-btn action-view" onclick="viewLocation(<?=$location['id']?>)"><i class="fas fa-eye"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <footer class="main-footer">
                <p>&copy; <?=date('Y')?> Location Véhicules - Tous droits réservés</p>
                <p>Projet POO - Application PHP Orientée Objet</p>
            </footer>
        </main>
    </div>

    <script>
        function viewLocation(id){ alert('Visualisation location ID: '+id); }
        function retourVehicule(id){ alert('Retour du véhicule ID: '+id); }
        function annulerLocation(id){ alert('Annulation location ID: '+id); }
    </script>
</body>
</html>