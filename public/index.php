<?php
session_start();
// Routeur principal
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Inclure les contrôleurs
require_once __DIR__ . '/../controllers/DashboardController.php';
require_once __DIR__ . '/../controllers/VehiculesController.php';
require_once __DIR__ . '/../controllers/ClientsController.php';
require_once __DIR__ . '/../controllers/LocationController.php';

switch($page) {

    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'vehicules':
        $controller = new VehiculeController();
        switch($action) {
            case 'create':  $controller->create(); break;
            case 'store':   $controller->store(); break;
            case 'edit':    $controller->edit($id); break;
            case 'update':  $controller->update($id); break;
            case 'delete':  $controller->delete($id); break;
            default:        $controller->index();
        }
        break;

    case 'clients':
    $controller = new ClientsController();
    switch($action) {
        case 'show':   $controller->show($id); break;
        case 'create': $controller->create(); break;
        case 'store':  $controller->store(); break;
        case 'edit':   $controller->edit($id); break;
        case 'update': $controller->update($id); break;
        case 'delete': $controller->delete($id); break;
        default:       $controller->index();
    }
    break;

    case 'locations':
        $controller = new LocationController();
        switch($action) {
            case 'create':     $controller->create(); break;
            case 'store':      $controller->store(); break;
            case 'historique': $controller->historique(); break;
            case 'retour':     $controller->retour($id); break;
            case 'annuler':    $controller->annuler($id); break;
            default:           $controller->index();
        }
        break;

    default:
        $controller = new DashboardController();
        $controller->index();
}