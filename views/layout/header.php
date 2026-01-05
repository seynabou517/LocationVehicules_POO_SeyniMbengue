<?php
// views/layout/header.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Location Véhicules'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        /* DESIGN BLEU CIEL / BLANC - UNIQUE POUR TOUTE L'APPLICATION */
        :root {
            --bleu-ciel: #4dabf7;
            --bleu-ciel-clair: #e7f5ff;
            --bleu-ciel-fonce: #339af0;
            --bleu-marin: #1c7ed6;
            --blanc: #ffffff;
            --gris-clair: #f8f9fa;
            --gris: #e9ecef;
            --gris-fonce: #495057;
            --vert: #51cf66;
            --rouge: #ff6b6b;
            --orange: #ff922b;
            --ombre: 0 4px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f0f8ff 0%, #e6f2ff 100%);
            color: #333;
            min-height: 100vh;
        }

        /* NAVBAR STYLÉE */
        .navbar-app {
            background: linear-gradient(135deg, var(--bleu-ciel), var(--bleu-marin));
            box-shadow: 0 4px 20px rgba(77, 171, 247, 0.25);
            padding: 0.8rem 0;
            border-bottom: 3px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-app .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: var(--blanc);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-app .navbar-brand i {
            font-size: 1.8rem;
            background: rgba(255, 255, 255, 0.15);
            padding: 8px;
            border-radius: 10px;
        }

        /* CONTENU PRINCIPAL */
        .main-content {
            padding: 30px;
            background: transparent;
        }

        .page-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(77, 171, 247, 0.1);
        }

        .page-header h1 {
            color: var(--bleu-ciel-fonce);
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-header h1 i {
            background: var(--bleu-ciel-clair);
            padding: 12px;
            border-radius: 12px;
            color: var(--bleu-ciel);
        }

        /* CARTES DE CONTENU */
        .content-card {
            background: var(--blanc);
            border-radius: 15px;
            border: 1px solid rgba(77, 171, 247, 0.15);
            box-shadow: var(--ombre);
            overflow: hidden;
            margin-bottom: 25px;
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--bleu-ciel-clair), rgba(77, 171, 247, 0.05));
            border-bottom: 1px solid rgba(77, 171, 247, 0.1);
            padding: 20px 25px;
            color: var(--bleu-ciel-fonce);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header-custom i {
            color: var(--bleu-ciel);
            font-size: 1.3rem;
        }

        .card-body-custom {
            padding: 25px;
        }

        /* TABLEAUX STYLÉS */
        .table-modern {
            background: var(--blanc);
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(77, 171, 247, 0.1);
        }

        .table-modern thead {
            background: linear-gradient(135deg, var(--bleu-ciel-clair), rgba(77, 171, 247, 0.05));
        }

        .table-modern th {
            border: none;
            color: var(--bleu-ciel-fonce);
            font-weight: 600;
            padding: 15px;
        }

        .table-modern td {
            padding: 15px;
            border-color: rgba(77, 171, 247, 0.1);
            vertical-align: middle;
        }

        .table-modern tbody tr:hover {
            background-color: rgba(77, 171, 247, 0.05);
        }

        /* BOUTONS */
        .btn-sky {
            background: linear-gradient(135deg, var(--bleu-ciel), var(--bleu-ciel-fonce));
            border: none;
            color: var(--blanc);
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-sky:hover {
            background: linear-gradient(135deg, var(--bleu-ciel-fonce), var(--bleu-ciel));
            color: var(--blanc);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(77, 171, 247, 0.4);
        }

        .btn-outline-sky {
            border: 2px solid var(--bleu-ciel);
            color: var(--bleu-ciel);
            background: transparent;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-outline-sky:hover {
            background: var(--bleu-ciel);
            color: var(--blanc);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(77, 171, 247, 0.3);
        }

        /* BADGES */
        .badge-sky {
            background: linear-gradient(135deg, var(--bleu-ciel), var(--bleu-ciel-fonce));
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge-success {
            background: linear-gradient(135deg, var(--vert), #2f9e44);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge-warning {
            background: linear-gradient(135deg, var(--orange), #fd7e14);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge-danger {
            background: linear-gradient(135deg, var(--rouge), #e03131);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* FORMULAIRES */
        .form-control-custom {
            border: 2px solid rgba(77, 171, 247, 0.2);
            border-radius: 8px;
            padding: 10px 15px;
            transition: var(--transition);
            background: var(--blanc);
        }

        .form-control-custom:focus {
            border-color: var(--bleu-ciel);
            box-shadow: 0 0 0 0.25rem rgba(77, 171, 247, 0.25);
            background: var(--blanc);
        }

        .form-label-custom {
            color: var(--bleu-ciel-fonce);
            font-weight: 600;
            margin-bottom: 8px;
        }

        /* CARTES STATISTIQUES */
        .card-stat {
            background: var(--blanc);
            border-radius: 15px;
            border: 1px solid rgba(77, 171, 247, 0.15);
            box-shadow: var(--ombre);
            transition: var(--transition);
            padding: 25px;
            position: relative;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .card-stat::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--bleu-ciel), var(--bleu-ciel-fonce));
        }

        .card-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: var(--blanc);
            background: linear-gradient(135deg, var(--bleu-ciel), var(--bleu-ciel-fonce));
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--bleu-ciel-fonce);
            line-height: 1;
            margin: 10px 0;
        }

        .stat-text {
            color: #666;
            font-size: 0.95rem;
        }

        /* ÉTAT VIDE */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #888;
        }

        .empty-state i {
            font-size: 4rem;
            color: rgba(77, 171, 247, 0.3);
            margin-bottom: 20px;
        }

        .empty-state h4 {
            color: #666;
            margin-bottom: 10px;
        }

        /* MESSAGES D'ALERTE */
        .alert-sky {
            background: linear-gradient(135deg, rgba(77, 171, 247, 0.1), rgba(77, 171, 247, 0.05));
            border: 1px solid rgba(77, 171, 247, 0.2);
            border-left: 4px solid var(--bleu-ciel);
            color: var(--bleu-ciel-fonce);
            border-radius: 8px;
            padding: 15px 20px;
        }

        /* VÉHICULE CARD */
        .vehicle-card {
            background: var(--blanc);
            border-radius: 12px;
            border: 1px solid rgba(77, 171, 247, 0.15);
            padding: 20px;
            margin-bottom: 20px;
            transition: var(--transition);
        }

        .vehicle-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--ombre);
            border-color: rgba(77, 171, 247, 0.3);
        }

        .vehicle-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--blanc);
            margin-bottom: 15px;
        }

        .vehicle-icon.voiture {
            background: linear-gradient(135deg, var(--bleu-ciel), var(--bleu-ciel-fonce));
        }

        .vehicle-icon.moto {
            background: linear-gradient(135deg, var(--orange), #fd7e14);
        }

        /* CLIENT AVATAR */
        .client-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--bleu-ciel), var(--bleu-ciel-fonce));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .main-content {
                padding: 20px 15px;
            }
            
            .card-stat {
                margin-bottom: 20px;
            }
            
            .table-responsive {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-app">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="bi bi-car-front-fill"></i>
                <span>Location<span style="color: #a5d8ff;">Véhicules</span></span>
            </a>
            <div class="d-flex align-items-center text-white">
                <i class="bi bi-person-circle me-2"></i>
                <span>Administrateur</span>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- SIDEBAR -->
            <?php include 'views/layout/sidebar.php'; ?>

            <!-- CONTENU PRINCIPAL -->
            <div class="col-lg-10 col-md-9 main-content">