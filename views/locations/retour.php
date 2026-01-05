<?php
// views/locations/retour.php
$title = 'Retour de Location';

// Données d'exemple
$location = isset($location) ? $location : [
    'id' => 1,
    'vehicule' => [
        'id' => 1,
        'marque' => 'Toyota',
        'modele' => 'RAV4',
        'immatriculation' => 'AB-123-CD',
        'type' => 'voiture',
        'prix_journalier' => 65.00
    ],
    'client' => [
        'id' => 1,
        'nom' => 'Aniston',
        'prenom' => 'John',
        'email' => 'john@email.com'
    ],
    'date_debut' => '2024-06-01',
    'date_fin' => '2024-06-10',
    'jours_location' => 10,
    'montant_total' => 650.00
];

// Calcul du retard
$today = new DateTime();
$dateFin = new DateTime($location['date_fin']);
$joursRetard = 0;
$estEnRetard = false;

if ($today > $dateFin) {
    $estEnRetard = true;
    $joursRetard = $today->diff($dateFin)->days;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retour Location - Location Véhicules</title>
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
        height: 100%;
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

    /* INFOS */
    .info-section {
        margin-bottom: 25px;
    }

    .info-title {
        font-size: 1.1rem;
        color: var(--primary-color);
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 8px;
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

    .info-row {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        gap: 15px;
    }

    .info-content h4 {
        margin: 0 0 5px 0;
        color: var(--text-color);
    }

    .info-content p {
        margin: 5px 0;
        color: var(--text-light);
        font-size: 0.95rem;
    }

    .info-content i {
        color: var(--secondary-color);
        width: 20px;
    }

    /* TABLEAU */
    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }

    .info-table th {
        text-align: left;
        padding: 10px 15px;
        font-weight: 600;
        color: var(--primary-color);
        width: 50%;
    }

    .info-table td {
        padding: 10px 15px;
    }

    /* ALERTS */
    .alert {
        padding: 15px;
        border-radius: 6px;
        margin: 15px 0;
        border-left: 4px solid;
    }

    .alert-danger {
        background-color: rgba(231, 76, 60, 0.1);
        color: var(--danger-color);
        border-left-color: var(--danger-color);
    }

    .alert-success {
        background-color: rgba(39, 174, 96, 0.1);
        color: var(--success-color);
        border-left-color: var(--success-color);
    }

    .alert-warning {
        background-color: rgba(243, 156, 18, 0.1);
        color: var(--warning-color);
        border-left-color: var(--warning-color);
    }

    /* FORMULAIRES */
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-color);
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid var(--border-color);
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        outline: none;
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .form-text {
        font-size: 0.85rem;
        color: var(--text-light);
        margin-top: 5px;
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

    .btn-success {
        background-color: var(--success-color);
        color: white;
    }

    /* SUPPLEMENT */
    .supplement {
        background-color: var(--light-color);
        padding: 15px;
        border-radius: 6px;
        margin: 20px 0;
    }

    .supplement h4 {
        margin: 0 0 10px 0;
        color: var(--warning-color);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* GRID */
    .row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -10px;
    }

    .col-6 {
        padding: 0 10px;
        width: 50%;
    }

    /* ACTIONS */
    .form-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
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
        .col-6 {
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
            <h1><i class="bi bi-check-circle"></i> Retour de location</h1>
            <p>Enregistrer le retour d'un véhicule loué</p>
        </div>

        <div class="row">
            <!-- INFORMATIONS -->
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-info-circle"></i> Détails de la location</h3>
                    </div>
                    
                    <!-- CLIENT -->
                    <div class="info-section">
                        <div class="info-title">
                            <i class="bi bi-person"></i> Client
                        </div>
                        <div class="info-row">
                            <div class="client-avatar">
                                <?php echo strtoupper(substr($location['client']['prenom'], 0, 1) . substr($location['client']['nom'], 0, 1)); ?>
                            </div>
                            <div class="info-content">
                                <h4><?php echo htmlspecialchars($location['client']['prenom'] . ' ' . $location['client']['nom']); ?></h4>
                                <p><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($location['client']['email']); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- VÉHICULE -->
                    <div class="info-section">
                        <div class="info-title">
                            <i class="bi bi-car-front"></i> Véhicule
                        </div>
                        <div class="info-row">
                            <div class="vehicle-icon">
                                <i class="bi bi-car-front"></i>
                            </div>
                            <div class="info-content">
                                <h4><?php echo htmlspecialchars($location['vehicule']['marque'] . ' ' . $location['vehicule']['modele']); ?></h4>
                                <p><i class="bi bi-tag"></i> <?php echo htmlspecialchars($location['vehicule']['immatriculation']); ?></p>
                                <p><i class="bi bi-cash"></i> <?php echo number_format($location['vehicule']['prix_journalier'], 2, ',', ' '); ?> €/jour</p>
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
                            <th>Date de fin prévue</th>
                            <td><strong><?php echo htmlspecialchars($location['date_fin']); ?></strong></td>
                        </tr>
                        <tr>
                            <th>Durée</th>
                            <td><strong><?php echo $location['jours_location']; ?> jours</strong></td>
                        </tr>
                        <tr>
                            <th>Montant total</th>
                            <td><strong class="text-success"><?php echo number_format($location['montant_total'], 2, ',', ' '); ?> €</strong></td>
                        </tr>
                    </table>

                    <!-- STATUT RETARD -->
                    <?php if ($estEnRetard): ?>
                    <div class="alert alert-danger">
                        <h4><i class="bi bi-exclamation-triangle"></i> Retard détecté</h4>
                        <p><strong>Retard de <?php echo $joursRetard; ?> jour(s)</strong></p>
                        <p>La location aurait dû se terminer le <?php echo htmlspecialchars($location['date_fin']); ?></p>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-success">
                        <h4><i class="bi bi-check-circle"></i> Retour dans les délais</h4>
                        <p>La location se termine aujourd'hui</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- FORMULAIRE -->
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-check-square"></i> Enregistrement du retour</h3>
                    </div>
                    
                    <form method="POST" action="/locations/process-retour/<?php echo $location['id']; ?>">
                        <div class="form-group">
                            <label class="form-label">Date de retour *</label>
                            <input type="date" name="date_retour" class="form-control" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                            <div class="form-text">Date à laquelle le véhicule a été rendu</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">État du véhicule</label>
                            <select name="etat_vehicule" class="form-control">
                                <option value="bon" selected>Bon état</option>
                                <option value="leger">Légères rayures</option>
                                <option value="endommage">Endommagé</option>
                                <option value="sale">Très sale</option>
                            </select>
                            <div class="form-text">État dans lequel le véhicule a été rendu</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kilométrage final</label>
                            <input type="number" name="kilometrage" class="form-control" 
                                   placeholder="Optionnel">
                            <div class="form-text">Kilométrage du véhicule au retour</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Observations</label>
                            <textarea name="observations" class="form-control" rows="3" 
                                      placeholder="Notes éventuelles sur le retour..."></textarea>
                        </div>

                        <!-- SUPPLEMENT RETARD -->
                        <?php if ($estEnRetard): ?>
                        <div class="supplement">
                            <h4><i class="bi bi-clock-history"></i> Supplément pour retard</h4>
                            <p>Retard de <?php echo $joursRetard; ?> jour(s)</p>
                            <p>
                                <strong>Supplément à appliquer: 
                                <?php 
                                $supplement = $location['vehicule']['prix_journalier'] * $joursRetard;
                                echo number_format($supplement, 2, ',', ' ') . ' €';
                                ?>
                                </strong>
                            </p>
                        </div>
                        <?php endif; ?>

                        <!-- ACTIONS -->
                        <div class="form-actions">
                            <a href="/locations" class="btn btn-outline">
                                <i class="bi bi-x-circle"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Enregistrer le retour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>