<?php
// views/locations/show.php
$title = 'Détails de la Location';

// Données d'exemple
$location = isset($location) ? $location : [
    'id' => 1,
    'code' => 'LOC-001',
    'vehicule' => [
        'id' => 1,
        'marque' => 'Toyota',
        'modele' => 'RAV4',
        'immatriculation' => 'AB-123-CD',
        'annee' => '2024',
        'type' => 'SUV',
        'carburant' => 'Diesel',
        'prix_journalier' => 65.00
    ],
    'client' => [
        'id' => 1,
        'nom' => 'Aniston',
        'prenom' => 'John',
        'email' => 'john@email.com',
        'telephone' => '0120-4537',
        'permis_numero' => '1234567890'
    ],
    'date_debut' => '2024-06-01',
    'date_fin' => '2024-06-10',
    'date_retour' => null,
    'montant_total' => 650.00,
    'statut' => 'en_cours',
    'jours_location' => 10,
    'created_at' => '2024-05-28 14:30:00'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Location - Location Véhicules</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
    /* STYLES GÉNÉRAUX */
    :root {
        --primary-color: #2C3E50;
        --secondary-color: #3498DB;
        --accent-color: #2980B9;
        --light-color: #ECF0F1;
        --dark-color: #2C3E50;
        --success-color: #27AE60;
        --warning-color: #F39C12;
        --danger-color: #E74C3C;
        --border-color: #BDC3C7;
        --text-color: #34495E;
        --text-light: #7F8C8D;
    }

    body {
        background-color: #F5F7FA;
        font-family: 'Segoe UI', Arial, sans-serif;
        color: var(--text-color);
        margin: 0;
        padding: 0;
    }

    .container-fluid {
        display: flex;
        min-height: 100vh;
    }

    /* SIDEBAR (Même partout) */
    .sidebar {
        width: 250px;
        background-color: var(--primary-color);
        color: white;
        padding: 20px 0;
        position: fixed;
        height: 100vh;
        overflow-y: auto;
    }

    .sidebar-header {
        padding: 0 20px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        margin-bottom: 20px;
    }

    .sidebar-header h2 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .nav-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .nav-menu li {
        margin-bottom: 5px;
    }

    .nav-menu a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        transition: all 0.3s ease;
        gap: 12px;
        font-weight: 500;
    }

    .nav-menu a:hover {
        background-color: rgba(52, 152, 219, 0.2);
        color: white;
        border-left: 4px solid var(--secondary-color);
    }

    .nav-menu a.active {
        background-color: rgba(52, 152, 219, 0.3);
        color: white;
        border-left: 4px solid var(--secondary-color);
    }

    /* MAIN CONTENT */
    .main-content {
        flex: 1;
        margin-left: 250px;
        padding: 20px;
    }

    /* HEADER (Même partout) */
    .page-header {
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border-color);
    }

    .page-header h1 {
        color: var(--primary-color);
        margin: 0 0 5px 0;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .page-header p {
        color: var(--text-light);
        margin: 0;
    }

    /* CARTES */
    .card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border-color);
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.3rem;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* BOUTONS (Même partout) */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        border: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: var(--secondary-color);
        color: white;
    }

    .btn-primary:hover {
        background-color: var(--accent-color);
        transform: translateY(-2px);
    }

    .btn-outline {
        background-color: transparent;
        border: 2px solid var(--secondary-color);
        color: var(--secondary-color);
    }

    .btn-outline:hover {
        background-color: var(--secondary-color);
        color: white;
    }

    .btn-danger {
        background-color: var(--danger-color);
        color: white;
    }

    .btn-warning {
        background-color: var(--warning-color);
        color: white;
    }

    .btn-success {
        background-color: var(--success-color);
        color: white;
    }

    .btn-sm {
        padding: 8px 15px;
        font-size: 0.9rem;
    }

    /* INFOS CLIENT ET VÉHICULE */
    .info-box {
        background-color: var(--light-color);
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .info-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        color: var(--primary-color);
    }

    .info-header i {
        font-size: 1.2rem;
    }

    .client-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.2rem;
    }

    .vehicle-icon {
        width: 50px;
        height: 50px;
        background-color: rgba(52, 152, 219, 0.1);
        color: var(--secondary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .info-content {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .info-details h4 {
        margin: 0 0 5px 0;
        color: var(--text-color);
    }

    .info-details p {
        margin: 5px 0;
        color: var(--text-light);
        font-size: 0.95rem;
    }

    .info-details i {
        color: var(--secondary-color);
        width: 20px;
    }

    /* TABLEAU D'INFORMATIONS */
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    .info-table th {
        text-align: left;
        padding: 12px 15px;
        font-weight: 600;
        color: var(--primary-color);
        width: 40%;
        border-bottom: 1px solid var(--border-color);
    }

    .info-table td {
        padding: 12px 15px;
        border-bottom: 1px solid var(--border-color);
    }

    .info-table tr:last-child th,
    .info-table tr:last-child td {
        border-bottom: none;
    }

    /* BADGES */
    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-warning {
        background-color: rgba(243, 156, 18, 0.1);
        color: var(--warning-color);
        border: 1px solid rgba(243, 156, 18, 0.2);
    }

    .badge-success {
        background-color: rgba(39, 174, 96, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(39, 174, 96, 0.2);
    }

    .badge-danger {
        background-color: rgba(231, 76, 60, 0.1);
        color: var(--danger-color);
        border: 1px solid rgba(231, 76, 60, 0.2);
    }

    /* MONTANT */
    .montant-total {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--success-color);
    }

    /* TIMELINE */
    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--border-color);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-icon {
        position: absolute;
        left: -30px;
        top: 0;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: white;
        border: 2px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-light);
    }

    .timeline-item.active .timeline-icon {
        border-color: var(--secondary-color);
        background: var(--secondary-color);
        color: white;
    }

    .timeline-item.completed .timeline-icon {
        border-color: var(--success-color);
        background: var(--success-color);
        color: white;
    }

    .timeline-content h6 {
        margin: 0 0 5px 0;
        color: var(--text-color);
        font-size: 0.95rem;
    }

    .timeline-content p {
        margin: 0;
        color: var(--text-light);
        font-size: 0.85rem;
    }

    /* GRID */
    .row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -10px;
    }

    .col-8, .col-4 {
        padding: 0 10px;
    }

    .col-8 { width: 66.66%; }
    .col-4 { width: 33.33%; }

    /* ACTIONS */
    .actions-grid {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .sidebar {
            width: 60px;
            padding: 20px 0;
        }
        .sidebar-header h2 span,
        .nav-menu a span {
            display: none;
        }
        .main-content {
            margin-left: 60px;
        }
        .col-8, .col-4 {
            width: 100%;
            margin-bottom: 20px;
        }
    }
    </style>
</head>
<body>
<div class="container-fluid">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2><i class="bi bi-car-front"></i> <span>Agence</span></h2>
        </div>
        <ul class="nav-menu">
            <li><a href="/dashboard"><i class="bi bi-speedometer2"></i> <span>Tableau de bord</span></a></li>
            <li><a href="/vehicules"><i class="bi bi-car-front"></i> <span>Véhicules</span></a></li>
            <li><a href="/clients"><i class="bi bi-people"></i> <span>Clients</span></a></li>
            <li><a href="/locations" class="active"><i class="bi bi-calendar-check"></i> <span>Locations</span></a></li>
            <li><a href="/historique"><i class="bi bi-clock-history"></i> <span>Historique</span></a></li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- HEADER -->
        <div class="page-header">
            <h1><i class="bi bi-calendar-check"></i> Détails de la location</h1>
            <p>Location #<?php echo htmlspecialchars($location['code']); ?> - <?php echo htmlspecialchars($location['client']['prenom'] . ' ' . $location['client']['nom']); ?></p>
        </div>

        <div class="row">
            <!-- COLONNE GAUCHE -->
            <div class="col-8">
                <!-- INFORMATIONS GÉNÉRALES -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-info-circle"></i> Informations de location</h3>
                        <div>
                            <a href="/locations" class="btn btn-outline btn-sm">
                                <i class="bi bi-arrow-left"></i> Retour
                            </a>
                        </div>
                    </div>

                    <!-- CLIENT -->
                    <div class="info-box">
                        <div class="info-header">
                            <i class="bi bi-person"></i>
                            <h4>Client</h4>
                        </div>
                        <div class="info-content">
                            <div class="client-avatar">
                                <?php echo strtoupper(substr($location['client']['prenom'], 0, 1) . substr($location['client']['nom'], 0, 1)); ?>
                            </div>
                            <div class="info-details">
                                <h4><?php echo htmlspecialchars($location['client']['prenom'] . ' ' . $location['client']['nom']); ?></h4>
                                <p><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($location['client']['email']); ?></p>
                                <p><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($location['client']['telephone']); ?></p>
                                <p><i class="bi bi-card-text"></i> Permis: <?php echo htmlspecialchars($location['client']['permis_numero']); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- VÉHICULE -->
                    <div class="info-box">
                        <div class="info-header">
                            <i class="bi bi-car-front"></i>
                            <h4>Véhicule</h4>
                        </div>
                        <div class="info-content">
                            <div class="vehicle-icon">
                                <i class="bi bi-car-front"></i>
                            </div>
                            <div class="info-details">
                                <h4><?php echo htmlspecialchars($location['vehicule']['marque'] . ' ' . $location['vehicule']['modele']); ?></h4>
                                <p><i class="bi bi-tag"></i> <?php echo htmlspecialchars($location['vehicule']['immatriculation']); ?></p>
                                <p><i class="bi bi-calendar"></i> Année: <?php echo htmlspecialchars($location['vehicule']['annee']); ?></p>
                                <p><i class="bi bi-fuel-pump"></i> <?php echo htmlspecialchars($location['vehicule']['carburant']); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- DÉTAILS -->
                    <table class="info-table">
                        <tr>
                            <th>Date de début</th>
                            <td><strong><?php echo htmlspecialchars($location['date_debut']); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Date de fin</th>
                            <td><strong><?php echo htmlspecialchars($location['date_fin']); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Date de retour</th>
                            <td>
                                <?php if ($location['date_retour']): ?>
                                    <strong class="text-success"><?php echo htmlspecialchars($location['date_retour']); ?></strong>
                                <?php else: ?>
                                    <span class="text-muted">À venir</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Durée</th>
                            <td><strong><?php echo $location['jours_location']; ?> jours</strong></td>
                        </tr>
                        <tr>
                            <th>Prix journalier</th>
                            <td><strong><?php echo number_format($location['vehicule']['prix_journalier'], 2, ',', ' '); ?> €</strong></td>
                        </tr>
                        <tr>
                            <th>Montant total</th>
                            <td class="montant-total"><?php echo number_format($location['montant_total'], 2, ',', ' '); ?> €</td>
                        </tr>
                    </table>

                    <!-- STATUT -->
                    <div style="margin-top: 20px;">
                        <div class="info-header">
                            <i class="bi bi-info-circle"></i>
                            <h4>Statut</h4>
                        </div>
                        <?php if ($location['statut'] === 'en_cours'): ?>
                            <span class="badge badge-warning">
                                <i class="bi bi-clock"></i> EN COURS
                            </span>
                            <?php
                            $today = new DateTime();
                            $dateFin = new DateTime($location['date_fin']);
                            $joursRestants = $today->diff($dateFin)->days;
                            ?>
                            <p style="margin-top: 10px; color: var(--warning-color);">
                                <i class="bi bi-info-circle"></i> 
                                <?php echo $joursRestants; ?> jour(s) restant(s)
                            </p>
                        <?php elseif ($location['statut'] === 'termine'): ?>
                            <span class="badge badge-success">
                                <i class="bi bi-check-circle"></i> TERMINÉ
                            </span>
                        <?php else: ?>
                            <span class="badge badge-danger">
                                <i class="bi bi-x-circle"></i> ANNULÉ
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- COLONNE DROITE -->
            <div class="col-4">
                <!-- ACTIONS -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-lightning"></i> Actions</h3>
                    </div>
                    <div class="actions-grid">
                        <?php if ($location['statut'] === 'en_cours'): ?>
                            <a href="/locations/retour/<?php echo $location['id']; ?>" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Enregistrer retour
                            </a>
                        <?php endif; ?>
                        
                        <a href="/locations/edit/<?php echo $location['id']; ?>" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Modifier
                        </a>
                        
                        <a href="/vehicules/<?php echo $location['vehicule']['id']; ?>" class="btn btn-outline">
                            <i class="bi bi-car-front"></i> Voir véhicule
                        </a>
                        
                        <a href="/clients/<?php echo $location['client']['id']; ?>" class="btn btn-outline">
                            <i class="bi bi-person"></i> Voir client
                        </a>
                        
                        <a href="/locations/delete/<?php echo $location['id']; ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Supprimer cette location ?')">
                            <i class="bi bi-trash"></i> Supprimer
                        </a>
                    </div>
                </div>

                <!-- HISTORIQUE -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-clock-history"></i> Historique</h3>
                    </div>
                    <div class="timeline">
                        <div class="timeline-item completed">
                            <div class="timeline-icon">
                                <i class="bi bi-calendar-plus"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Création</h6>
                                <p><?php echo date('d/m/Y H:i', strtotime($location['created_at'])); ?></p>
                            </div>
                        </div>
                        
                        <div class="timeline-item <?php echo $location['statut'] !== 'en_cours' ? 'completed' : 'active'; ?>">
                            <div class="timeline-icon">
                                <i class="bi bi-play-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Début location</h6>
                                <p><?php echo $location['date_debut']; ?></p>
                            </div>
                        </div>
                        
                        <?php if ($location['statut'] === 'termine'): ?>
                        <div class="timeline-item completed">
                            <div class="timeline-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Retour</h6>
                                <p><?php echo $location['date_retour']; ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>