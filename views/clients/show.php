<?php
// views/clients/show.php
$title = 'Détails du Client';

// Données d'exemple
$client = isset($client) ? $client : [
    'id' => 1,
    'nom' => 'Aniston',
    'prenom' => 'John',
    'email' => 'john@email.com',
    'telephone' => '0120-4537',
    'date_naissance' => '1990',
    'permis_numero' => '1234567890',
    'permis_date' => '2010-06-20',
    'adresse' => "123 Avenue des Champs\n75008 Paris",
    'created_at' => '2023-01-10 14:30:00'
];

$statistiques = isset($statistiques) ? $statistiques : [
    'total_locations' => 12,
    'locations_en_cours' => 2,
    'locations_terminees' => 10,
    'total_depense' => 4250.50
];

$locations = isset($locations) ? $locations : [
    [
        'id' => 1,
        'date_debut' => '2024-06-01',
        'date_fin' => '2024-06-10',
        'vehicule' => [
            'marque' => 'Toyota',
            'modele' => 'RAV4',
            'immatriculation' => 'AB-123-CD',
            'type' => 'SUV'
        ],
        'jours_location' => 10,
        'montant_total' => 650.00,
        'statut' => 'termine'
    ],
    [
        'id' => 2,
        'date_debut' => '2024-05-15',
        'date_fin' => '2024-05-25',
        'vehicule' => [
            'marque' => 'Renault',
            'modele' => 'Clio',
            'immatriculation' => 'EF-456-GH',
            'type' => 'Citadine'
        ],
        'jours_location' => 10,
        'montant_total' => 350.00,
        'statut' => 'en_cours'
    ]
];

// Calcul de l'âge
 if (!empty($locations)): ?>
    <?php foreach ($locations as $location): ?>

        <?php
        $dateDebut = new DateTime($location['date_debut']);
        $dateFin = clone $dateDebut;
        $dateFin->modify('+' . (int)$location['jours_prevus'] . ' days');
        ?>

        <tr>
            <td><?= $location['marque'] ?> <?= $location['modele'] ?></td>
            <td><?= $dateDebut->format('d/m/Y') ?></td>
            <td><?= $dateFin->format('d/m/Y') ?></td>
            <td><?= $location['montant_total'] ?></td>
            <td><?= $location['statut'] ?></td>
        </tr>

    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="5">Aucune location pour ce client</td>
    </tr>
<?php endif; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Client - Location Véhicules</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
    /* STYLES GÉNÉRAUX */
    :root {
        --primary-color: #6bb2f8ff;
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

    /* SIDEBAR */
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

    /* HEADER */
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

    /* AVATAR CLIENT */
    .client-avatar {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 2.5rem;
        margin: 0 auto 20px;
    }

    /* INFO TABLE */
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

    /* ADRESSE */
    .address-box {
        background-color: var(--light-color);
        padding: 20px;
        border-radius: 8px;
        margin-top: 20px;
        border-left: 4px solid var(--secondary-color);
    }

    .address-box h4 {
        margin: 0 0 10px 0;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* STATISTIQUES */
    .stats-big {
        text-align: center;
        margin-bottom: 25px;
    }

    .stats-number {
        font-size: 3rem;
        font-weight: 700;
        color: var(--secondary-color);
        line-height: 1;
    }

    .stats-label {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-top: 5px;
    }

    .stats-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .stats-list li {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid var(--border-color);
    }

    .stats-list li:last-child {
        border-bottom: none;
    }

    /* BOUTONS */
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

    .btn-sm {
        padding: 8px 15px;
        font-size: 0.9rem;
    }

    /* TABLEAU LOCATIONS */
    .table-container {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background-color: var(--light-color);
    }

    .data-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        color: var(--primary-color);
        border-bottom: 2px solid var(--border-color);
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .data-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    .data-table tbody tr:hover {
        background-color: rgba(52, 152, 219, 0.04);
    }

    /* BADGES */
    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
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

    .badge-secondary {
        background-color: rgba(189, 195, 199, 0.1);
        color: var(--text-light);
        border: 1px solid rgba(189, 195, 199, 0.2);
    }

    /* VÉHICULE ICON */
    .vehicle-icon {
        width: 40px;
        height: 40px;
        background-color: rgba(52, 152, 219, 0.1);
        color: var(--secondary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
    }

    .vehicle-info {
        display: flex;
        align-items: center;
    }

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-light);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.3;
    }

    .empty-state h4 {
        margin-bottom: 10px;
        color: var(--text-color);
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
        .client-avatar {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }
        .stats-number {
            font-size: 2.5rem;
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
                <li><a href="index.php?page=dashboard">
                    <i class="bi bi-speedometer2"></i> <span>Tableau de bord</span>
                </a></li>

                <li><a href="index.php?page=vehicules">
                    <i class="bi bi-car-front"></i> <span>Véhicules</span>
                </a></li>

                <li><a href="index.php?page=clients" class="active">
                    <i class="bi bi-people"></i> <span>Clients</span>
                </a></li>

                <li><a href="index.php?page=locations">
                    <i class="bi bi-calendar-check"></i> <span>Locations</span>
                </a></li>

                <li><a href="index.php?page=historique">
                    <i class="bi bi-clock-history"></i> <span>Historique</span>
                </a></li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- HEADER -->
        <div class="page-header">
            <h1><i class="bi bi-person-circle"></i> Détails du client</h1>
            <p>Informations complètes et historique des locations</p>
        </div>

        <div class="row">
            <!-- INFORMATIONS CLIENT -->
            <div class="col-8">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-person-badge"></i> Informations du client</h3>
                        <div>
                            <a href="/clients/edit/<?php echo $client['id']; ?>" class="btn btn-outline btn-sm">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            <a href="/locations/create?client=<?php echo $client['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-calendar-plus"></i> Nouvelle location
                            </a>
                        </div>
                    </div>

                    <!-- AVATAR ET NOM -->
                    <div style="text-align: center; margin-bottom: 30px;">
                        <div class="client-avatar">
                            <?php echo strtoupper(substr($client['prenom'], 0, 1) . substr($client['nom'], 0, 1)); ?>
                        </div>
                        <h2 style="color: var(--primary-color); margin-bottom: 5px;">
                            <?php echo htmlspecialchars($client['prenom'] . ' ' . $client['nom']); ?>
                        </h2>
                        <?php if ($locations): ?>
                            <p style="color: var(--text-light);"><?php echo $locations; ?> ans</p>
                        <?php endif; ?>
                    </div>

                    <!-- INFORMATIONS DÉTAILLÉES -->
                    <table class="info-table">
                        <tr>
                            <th>Email</th>
                            <td>
                                <a href="mailto:<?php echo htmlspecialchars($client['email']); ?>" style="text-decoration: none; color: var(--secondary-color);">
                                    <?php echo htmlspecialchars($client['email']); ?>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Téléphone</th>
                            <td>
                                <?php if ($client['telephone']): ?>
                                    <a href="tel:<?php echo htmlspecialchars($client['telephone']); ?>" style="text-decoration: none; color: var(--text-color);">
                                        <?php echo htmlspecialchars($client['telephone']); ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color: var(--text-light);">Non renseigné</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>date_naissance</th>
                            <td>
                                <?php echo $client['date_naissance'] ? htmlspecialchars($client['date_naissance']) : '<span style="color: var(--text-light);">Non renseigné</span>'; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Numéro de permis</th>
                            <td>
                                <?php if ($client['permis_numero']): ?>
                                    <strong><?php echo htmlspecialchars($client['permis_numero']); ?></strong><br>
                                    <small style="color: var(--text-light);">
                                        Délivré le <?php echo htmlspecialchars($client['permis_date']); ?>
                                    </small>
                                <?php else: ?>
                                    <span style="color: var(--text-light);">Non renseigné</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Client depuis</th>
                            <td><?php echo date('d/m/Y', strtotime($client['created_at'])); ?></td>
                        </tr>
                    </table>

                    <!-- ADRESSE -->
                    <?php if ($client['adresse']): ?>
                    <div class="address-box">
                        <h4><i class="bi bi-geo-alt"></i> Adresse</h4>
                        <p style="margin: 0; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($client['adresse'])); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

       
        </div>

        <!-- HISTORIQUE DES LOCATIONS -->
        <?php if (!empty($locations)): ?>
        <div class="row" style="margin-top: 25px;">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-clock-history"></i> Historique des locations</h3>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Véhicule</th>
                                    <th>Durée</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($locations as $location): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($location['date_debut']); ?> 
                                        au <?php echo htmlspecialchars($location['date_fin_prevue']); ?>
                                    </td>
                                    <td>
                                        <div class="vehicle-info">
                                            <div class="vehicle-icon">
                                                <i class="bi bi-car-front"></i>
                                            </div>
                                            <div>
                                                <strong><?php echo htmlspecialchars($location['marque'] . ' ' . $location['modele']); ?></strong><br>
                                                <small style="color: var(--text-light);"><?php echo htmlspecialchars($location['immatriculation']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo $location['jours_prevus']; ?> jours</td>
                                    <td><strong style="color: var(--success-color);"><?php echo number_format($location['montant_total'], 2, ',', ' '); ?> €</strong></td>
                                    <td>
                                        <?php if ($location['statut'] === 'en_cours'): ?>
                                            <span class="badge badge-warning">En cours</span>
                                        <?php elseif ($location['statut'] === 'termine'): ?>
                                            <span class="badge badge-success">Terminé</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Annulé</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="index.php?page=locations&action=show&id=<?= $l['id'] ?>"class="btn btn-outline btn-sm">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="row" style="margin-top: 25px;">
            <div class="col-12">
                <div class="card">
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <h4>Aucune location</h4>
                        <p>Ce client n'a pas encore effectué de location</p>
                        <a href="/locations/create?client=<?php echo $client['id']; ?>" class="btn btn-primary" style="margin-top: 10px;">
                            <i class="bi bi-calendar-plus"></i> Créer une location
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>