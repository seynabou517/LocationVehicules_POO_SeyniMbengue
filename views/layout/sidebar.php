<?php
// views/layout/sidebar.php

// Récupérer les données pour les stats
$vehiculesDisponibles = isset($vehiculesDisponibles) ? $vehiculesDisponibles : [];
$locationsEnCours = isset($locationsEnCours) ? $locationsEnCours : [];
$clients = isset($clients) ? $clients : [];

// Déterminer la page active
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="col-lg-2 col-md-3 sidebar" style="background: var(--blanc); min-height: calc(100vh - 70px); border-right: 1px solid rgba(77, 171, 247, 0.1); box-shadow: 3px 0 15px rgba(0, 0, 0, 0.05); padding: 25px 15px;">
    <!-- Navigation -->
    <div class="mb-4">
        <div class="text-uppercase small fw-bold text-muted mb-2 px-3">
            <i class="bi bi-compass me-1"></i> Navigation
        </div>
        <a href="/" class="nav-item-sidebar <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Tableau de bord</span>
        </a>
    </div>

    <!-- Gestion -->
    <div class="mb-4">
        <div class="text-uppercase small fw-bold text-muted mb-2 px-3">
            <i class="bi bi-gear me-1"></i> Gestion
        </div>
        <a href="/vehicules" class="nav-item-sidebar <?php echo ($current_page == 'vehicules.php' || strpos($current_page, 'vehicules') !== false) ? 'active' : ''; ?>">
            <i class="bi bi-car-front"></i>
            <span>Véhicules</span>
        </a>
        <a href="/clients" class="nav-item-sidebar <?php echo ($current_page == 'clients.php' || strpos($current_page, 'clients') !== false) ? 'active' : ''; ?>">
            <i class="bi bi-people"></i>
            <span>Clients</span>
        </a>
        <a href="/locations" class="nav-item-sidebar <?php echo ($current_page == 'locations.php' || strpos($current_page, 'locations') !== false) ? 'active' : ''; ?>">
            <i class="bi bi-calendar-check"></i>
            <span>Locations</span>
        </a>
    </div>

    <!-- Actions rapides -->
    <div class="mb-4">
        <div class="text-uppercase small fw-bold text-muted mb-2 px-3">
            <i class="bi bi-plus-circle me-1"></i> Actions
        </div>
        <a href="/vehicules/create" class="nav-item-sidebar <?php echo ($current_page == 'vehicules_create.php') ? 'active' : ''; ?>">
            <i class="bi bi-plus-lg"></i>
            <span>Nouveau véhicule</span>
        </a>
        <a href="/clients/create" class="nav-item-sidebar <?php echo ($current_page == 'clients_create.php') ? 'active' : ''; ?>">
            <i class="bi bi-person-plus"></i>
            <span>Nouveau client</span>
        </a>
        <a href="/locations/create" class="nav-item-sidebar <?php echo ($current_page == 'locations_create.php') ? 'active' : ''; ?>">
            <i class="bi bi-calendar-plus"></i>
            <span>Nouvelle location</span>
        </a>
    </div>

    <!-- Statistiques rapides -->
    <div class="stats-sidebar" style="background: var(--bleu-ciel-clair); border-radius: 12px; padding: 20px; margin-top: 30px; border: 1px solid rgba(77, 171, 247, 0.2);">
        <div class="stat-item" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid rgba(77, 171, 247, 0.1);">
            <span class="stat-label" style="color: #666; font-size: 0.9rem;">Véhicules dispo</span>
            <span class="stat-value" style="color: var(--bleu-ciel-fonce); font-weight: 700; font-size: 1.1rem;">
                <?php echo count($vehiculesDisponibles); ?>
            </span>
        </div>
        <div class="stat-item" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid rgba(77, 171, 247, 0.1);">
            <span class="stat-label" style="color: #666; font-size: 0.9rem;">Locations actives</span>
            <span class="stat-value" style="color: var(--bleu-ciel-fonce); font-weight: 700; font-size: 1.1rem;">
                <?php echo count($locationsEnCours); ?>
            </span>
        </div>
        <div class="stat-item" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0;">
            <span class="stat-label" style="color: #666; font-size: 0.9rem;">Total clients</span>
            <span class="stat-value" style="color: var(--bleu-ciel-fonce); font-weight: 700; font-size: 1.1rem;">
                <?php echo count($clients); ?>
            </span>
        </div>
    </div>
</div>