<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des Locations - Location Véhicules</title>
    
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
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .container {
            display: flex;
            min-height: 100vh;
        }
        
        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, var(--primary-color), var(--primary-dark));
            color: white;
            transition: var(--transition);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }
        
        .logo i {
            font-size: 28px;
            color: white;
        }
        
        .logo h2 {
            font-size: 20px;
            font-weight: 600;
        }
        
        .tagline {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 5px;
        }
        
        /* Navigation */
        .nav-menu {
            padding: 20px 0;
        }
        
        .nav-menu ul {
            list-style: none;
        }
        
        .nav-item {
            margin: 5px 15px;
        }
        
        .nav-item a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .nav-item a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .nav-item.active a {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 4px solid white;
        }
        
        .nav-item i {
            width: 20px;
            text-align: center;
            font-size: 18px;
        }
        
        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .main-header {
            background-color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .main-header h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-dark);
        }
        
        /* ===== CONTENT ===== */
        .content-wrapper {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }
        
        /* Table container */
        .table-container {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .table-header h2 {
            font-size: 20px;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn-success {
            background-color: var(--success-color);
            color: white;
        }
        
        .btn-warning {
            background-color: var(--warning-color);
            color: #333;
        }
        
        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        
        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background-color: var(--accent-color);
            color: var(--primary-dark);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid var(--border-color);
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        tr:hover {
            background-color: rgba(135, 206, 235, 0.05);
        }
        
        /* Badges */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .badge-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }
        
        .badge-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }
        
        .badge-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger-color);
        }
        
        .badge-info {
            background-color: rgba(23, 162, 184, 0.1);
            color: var(--info-color);
        }
        
        /* Filters */
        .filters {
            background-color: var(--accent-color);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .filter-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        
        .filter-item {
            flex: 1;
            min-width: 200px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--primary-dark);
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
        }
        
        /* Charts section */
        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--shadow);
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-header h3 {
            font-size: 18px;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Chart visualization */
        .chart-visual {
            height: 200px;
            display: flex;
            align-items: flex-end;
            gap: 10px;
            padding: 20px 0;
        }
        
        .chart-bar {
            flex: 1;
            background-color: var(--primary-color);
            border-radius: 4px 4px 0 0;
            position: relative;
            transition: var(--transition);
        }
        
        .chart-bar:hover {
            background-color: var(--primary-dark);
        }
        
        .chart-label {
            position: absolute;
            bottom: -25px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 12px;
            color: var(--text-light);
        }
        
        .chart-value {
            position: absolute;
            top: -25px;
            left: 0;
            right: 0;
            text-align: center;
            font-weight: 600;
            color: var(--primary-dark);
        }
        
        /* Stats summary */
        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-item {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid var(--primary-color);
            box-shadow: var(--shadow);
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: var(--text-light);
        }
        
        /* ===== FOOTER ===== */
        .main-footer {
            background-color: white;
            padding: 20px 30px;
            text-align: center;
            color: var(--text-light);
            border-top: 1px solid var(--border-color);
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
            }
            
            .nav-menu ul {
                display: flex;
                overflow-x: auto;
                padding: 10px 0;
            }
            
            .nav-item {
                margin: 0 10px;
            }
            
            .main-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .table-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .filter-group {
                flex-direction: column;
            }
            
            .filter-item {
                min-width: 100%;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .charts-container {
                grid-template-columns: 1fr;
            }
            
            .stats-summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-car"></i>
                    <h2>Agence Location</h2>
                </div>
                <p class="tagline">Gestion professionnelle de véhicules</p>
            </div>
            
            <nav class="nav-menu">
                <ul>
                    <li class="nav-item">
                        <a href="index.php?page=dashboard">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Tableau de bord</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=vehicules">
                            <i class="fas fa-car"></i>
                            <span>Véhicules</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=clients">
                            <i class="fas fa-users"></i>
                            <span>Clients</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=locations">
                            <i class="fas fa-key"></i>
                            <span>Locations</span>
                        </a>
                    </li>
                    
                    <li class="nav-item active">
                        <a href="index.php?page=locations&action=historique">
                            <i class="fas fa-history"></i>
                            <span>Historique</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <h1>Historique des Locations</h1>
                </div>
                <div class="header-right">
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="fas fa-print"></i> Imprimer
                    </button>
                </div>
            </header>
            
            <div class="content-wrapper">
                <!-- Statistiques résumé -->
                <div class="stats-summary">
                    <div class="stat-item">
                        <div class="stat-value"><?php echo count($_SESSION['locations']); ?></div>
                        <div class="stat-label">Total Locations</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">
                            <?php 
                            $total_revenu = 0;
                            foreach($_SESSION['locations'] as $location) {
                                $total_revenu += $location['montant_total'];
                            }
                            echo number_format($total_revenu, 0, ',', ' ') . ' €';
                            ?>
                        </div>
                        <div class="stat-label">Revenu Total</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">
                            <?php 
                            $terminees = array_filter($_SESSION['locations'], function($l) {
                                return $l['statut'] == 'terminée';
                            });
                            echo count($terminees);
                            ?>
                        </div>
                        <div class="stat-label">Terminées</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">
                            <?php 
                            $moyenne = count($_SESSION['locations']) > 0 ? 
                                round($total_revenu / count($_SESSION['locations']), 0) : 0;
                            echo number_format($moyenne, 0, ',', ' ') . ' €';
                            ?>
                        </div>
                        <div class="stat-label">Moyenne/Location</div>
                    </div>
                </div>
                
                <!-- Filtres -->
                <div class="filters">
                    <h3 style="margin-bottom: 15px; color: var(--primary-dark);">
                        <i class="fas fa-filter"></i> Filtres Historique
                    </h3>
                    <div class="filter-group">
                        <div class="filter-item">
                            <label for="date_debut">Date début</label>
                            <input type="date" id="date_debut" value="<?php echo date('Y-m-01'); ?>">
                        </div>
                        <div class="filter-item">
                            <label for="date_fin">Date fin</label>
                            <input type="date" id="date_fin" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="filter-item">
                            <label for="statut">Statut</label>
                            <select id="statut">
                                <option value="">Tous les statuts</option>
                                <option value="en cours">En cours</option>
                                <option value="terminée">Terminée</option>
                                <option value="annulée">Annulée</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label for="client">Client</label>
                            <input type="text" id="client" placeholder="Nom du client...">
                        </div>
                        <div class="filter-item" style="align-self: flex-end;">
                            <button class="btn btn-primary" style="width: 100%;" onclick="filterHistorique()">
                                <i class="fas fa-search"></i> Filtrer
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Graphiques -->
                <div class="charts-container">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3><i class="fas fa-chart-bar"></i> Répartition par statut</h3>
                        </div>
                        <div class="chart-visual" id="chartStatut">
                            <!-- Chart will be generated by JavaScript -->
                        </div>
                    </div>
                    
                    <div class="chart-card">
                        <div class="chart-header">
                            <h3><i class="fas fa-chart-line"></i> Revenus par mois</h3>
                        </div>
                        <div class="chart-visual" id="chartRevenus">
                            <!-- Chart will be generated by JavaScript -->
                        </div>
                    </div>
                </div>
                
                <!-- Tableau historique -->
                <div class="table-container">
                    <div class="table-header">
                        <h2><i class="fas fa-history"></i> Historique Complet</h2>
                        <span class="badge badge-info">
                            <?php echo count($_SESSION['locations']); ?> locations
                        </span>
                    </div>
                    
                    <table>
                        <thead>
                            <tr>
                                <th>CODE</th>
                                <th>VÉHICULE</th>
                                <th>CLIENT</th>
                                <th>DATE DÉBUT</th>
                                <th>DATE FIN</th>
                                <th>JOURS</th>
                                <th>MONTANT</th>
                                <th>STATUT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Trier les locations par date (les plus récentes d'abord)
                            $locations_triees = $_SESSION['locations'];
                            usort($locations_triees, function($a, $b) {
                                return strtotime($b['date_debut']) - strtotime($a['date_debut']);
                            });
                            
                            foreach($locations_triees as $location): 
                                $vehicule = null;
                                foreach($_SESSION['vehicules'] as $v) {
                                    if ($v['id'] == $location['vehicule_id']) {
                                        $vehicule = $v;
                                        break;
                                    }
                                }
                                
                                $client = null;
                                foreach($_SESSION['clients'] as $c) {
                                    if ($c['id'] == $location['client_id']) {
                                        $client = $c;
                                        break;
                                    }
                                }
                                
                                // Calculer la durée
                                $date_debut = new DateTime($location['date_debut']);
                                $date_fin = new DateTime($location['date_fin_prevue']);
                                $duree = $date_debut->diff($date_fin)->days;
                            ?>
                            <tr class="location-row" 
                                data-statut="<?php echo $location['statut']; ?>"
                                data-client="<?php echo $client ? $client['nom'] . ' ' . $client['prenom'] : ''; ?>"
                                data-date="<?php echo $location['date_debut']; ?>">
                                <td><strong><?php echo $location['code_location']; ?></strong></td>
                                <td>
                                    <?php if($vehicule): ?>
                                    <?php echo $vehicule['marque'] . ' ' . $vehicule['modele']; ?>
                                    <small style="color: var(--text-light); display: block;"><?php echo $vehicule['immatriculation']; ?></small>
                                    <?php else: ?>
                                    N/A
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($client): ?>
                                    <?php echo $client['prenom'] . ' ' . $client['nom']; ?>
                                    <small style="color: var(--text-light); display: block;"><?php echo $client['telephone']; ?></small>
                                    <?php else: ?>
                                    N/A
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($location['date_debut'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($location['date_fin_prevue'])); ?></td>
                                <td><?php echo $duree; ?> jours</td>
                                <td><strong><?php echo number_format($location['montant_total'], 2, ',', ' ') . ' €'; ?></strong></td>
                                <td>
                                    <?php if($location['statut'] == 'en cours'): ?>
                                    <span class="badge badge-warning">En cours</span>
                                    <?php elseif($location['statut'] == 'terminée'): ?>
                                    <span class="badge badge-success">Terminée</span>
                                    <?php else: ?>
                                    <span class="badge badge-danger">Annulée</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <!-- Résumé financier -->
                    <div style="margin-top: 20px; padding: 15px; background-color: var(--accent-color); border-radius: 8px;">
                        <h3 style="color: var(--primary-dark); margin-bottom: 10px; font-size: 16px;">
                            <i class="fas fa-calculator"></i> Résumé Financier
                        </h3>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                            <div>
                                <div style="font-size: 14px; color: var(--text-light);">Revenu total:</div>
                                <div style="font-size: 20px; font-weight: 700; color: var(--success-color);">
                                    <?php echo number_format($total_revenu, 2, ',', ' ') . ' €'; ?>
                                </div>
                            </div>
                            <div>
                                <div style="font-size: 14px; color: var(--text-light);">Moyenne par location:</div>
                                <div style="font-size: 20px; font-weight: 700; color: var(--primary-dark);">
                                    <?php 
                                    $moyenne = count($_SESSION['locations']) > 0 ? 
                                        round($total_revenu / count($_SESSION['locations']), 2) : 0;
                                    echo number_format($moyenne, 2, ',', ' ') . ' €';
                                    ?>
                                </div>
                            </div>
                            <div>
                                <div style="font-size: 14px; color: var(--text-light);">Moyenne par jour:</div>
                                <div style="font-size: 20px; font-weight: 700; color: var(--info-color);">
                                    <?php 
                                    $total_jours = 0;
                                    foreach($_SESSION['locations'] as $loc) {
                                        $debut = new DateTime($loc['date_debut']);
                                        $fin = new DateTime($loc['date_fin_prevue']);
                                        $total_jours += $debut->diff($fin)->days;
                                    }
                                    $moyenne_jour = $total_jours > 0 ? round($total_revenu / $total_jours, 2) : 0;
                                    echo number_format($moyenne_jour, 2, ',', ' ') . ' €/jour';
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <footer class="main-footer">
                <p>&copy; <?php echo date('Y'); ?> Location Véhicules - Tous droits réservés</p>
                <p>Projet P00 - Application PHP Orientée Objet</p>
            </footer>
        </main>
    </div>

    <script>
        // Données pour les graphiques
        const locationsData = <?php echo json_encode($_SESSION['locations']); ?>;
        
        // Générer le graphique de répartition par statut
        function generateStatutChart() {
            const statutCounts = {
                'en cours': 0,
                'terminée': 0,
                'annulée': 0
            };
            
            locationsData.forEach(location => {
                if (statutCounts[location.statut] !== undefined) {
                    statutCounts[location.statut]++;
                }
            });
            
            const container = document.getElementById('chartStatut');
            container.innerHTML = '';
            
            const maxCount = Math.max(...Object.values(statutCounts));
            const colors = {
                'en cours': 'var(--warning-color)',
                'terminée': 'var(--success-color)',
                'annulée': 'var(--danger-color)'
            };
            
            Object.entries(statutCounts).forEach(([statut, count]) => {
                if (count > 0) {
                    const height = maxCount > 0 ? (count / maxCount * 150) : 0;
                    const bar = document.createElement('div');
                    bar.className = 'chart-bar';
                    bar.style.height = height + 'px';
                    bar.style.backgroundColor = colors[statut];
                    bar.innerHTML = `
                        <div class="chart-value">${count}</div>
                        <div class="chart-label">${statut}</div>
                    `;
                    container.appendChild(bar);
                }
            });
        }
        
        // Générer le graphique de revenus par mois
        function generateRevenusChart() {
            const moisLabels = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
            const revenusMois = new Array(12).fill(0);
            
            locationsData.forEach(location => {
                const mois = new Date(location.date_debut).getMonth();
                revenusMois[mois] += location.montant_total;
            });
            
            const container = document.getElementById('chartRevenus');
            container.innerHTML = '';
            
            const maxRevenu = Math.max(...revenusMois);
            
            revenusMois.forEach((revenu, index) => {
                const height = maxRevenu > 0 ? (revenu / maxRevenu * 150) : 0;
                const bar = document.createElement('div');
                bar.className = 'chart-bar';
                bar.style.height = height + 'px';
                bar.innerHTML = `
                    <div class="chart-value">${revenu > 0 ? Math.round(revenu/100)/10 + 'k' : '0'}</div>
                    <div class="chart-label">${moisLabels[index]}</div>
                `;
                container.appendChild(bar);
            });
        }
        
        // Filtrer l'historique
        function filterHistorique() {
            const dateDebut = document.getElementById('date_debut').value;
            const dateFin = document.getElementById('date_fin').value;
            const statut = document.getElementById('statut').value;
            const client = document.getElementById('client').value.toLowerCase();
            
            const rows = document.querySelectorAll('.location-row');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const rowDate = row.getAttribute('data-date');
                const rowStatut = row.getAttribute('data-statut');
                const rowClient = row.getAttribute('data-client').toLowerCase();
                
                let visible = true;
                
                // Filtre par date
                if (dateDebut && rowDate < dateDebut) {
                    visible = false;
                }
                if (dateFin && rowDate > dateFin) {
                    visible = false;
                }
                
                // Filtre par statut
                if (statut && rowStatut !== statut) {
                    visible = false;
                }
                
                // Filtre par client
                if (client && !rowClient.includes(client)) {
                    visible = false;
                }
                
                row.style.display = visible ? '' : 'none';
                if (visible) visibleCount++;
            });
            
            // Mettre à jour le badge
            const badge = document.querySelector('.badge-info');
            if (badge) {
                badge.textContent = visibleCount + ' locations';
            }
        }
        
        // Animation des lignes du tableau
        document.addEventListener('DOMContentLoaded', function() {
            // Générer les graphiques
            generateStatutChart();
            generateRevenusChart();
            
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach((row, index) => {
                setTimeout(() => {
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, index * 30);
            });
            
            // Ajouter des styles initiaux
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(10px)';
                row.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            });
            
            // Exporter les données
            document.querySelector('.btn-primary[onclick="window.print()"]').addEventListener('click', function(e) {
                if (!confirm('Exporter l\'historique au format PDF ?')) {
                    return;
                }
                
                // Simuler l'export PDF
                alert('Export PDF en cours...\n\n' + 
                      'Total locations: ' + locationsData.length + '\n' +
                      'Revenu total: ' + <?php echo $total_revenu; ?> + ' €\n' +
                      'Période: ' + document.getElementById('date_debut').value + ' au ' + 
                      document.getElementById('date_fin').value);
            });
        });
    </script>
</body>
</html>