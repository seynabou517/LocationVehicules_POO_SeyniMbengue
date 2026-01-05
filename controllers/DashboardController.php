<?php
class DashboardController {
    
    public function index() {

        // Charger la session si pas active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Si la variable de session n'existe pas encore, on en met une vide
        if (!isset($_SESSION['vehicules'])) {
            $_SESSION['vehicules'] = [];
        }

        // Statistiques du tableau de bord
        $stats = [
            'total_vehicules'        => count($_SESSION['vehicules']),
            'vehicules_disponibles'  => 8,
            'total_clients'          => 24,
            'locations_en_cours'     => 5,
            'locations_terminees'    => 42,
            'chiffre_affaires'       => 14850
        ];

        // Exemple d'historique des locations
        $locations = [
            [
                'code'        => 'LOC-001',
                'vehicule'    => 'Toyota RAV4 (AB-123-CD)',
                'client'      => 'John Doe',
                'date_debut'  => '2024-06-01',
                'date_fin'    => '2024-06-10',
                'statut'      => 'en cours'
            ],
            [
                'code'        => 'LOC-002',
                'vehicule'    => 'Renault Clio (EF-456-GH)',
                'client'      => 'Jane Smith',
                'date_debut'  => '2024-05-25',
                'date_fin'    => '2024-06-05',
                'statut'      => 'en cours'
            ]
        ];

        // Rendre la vue
        require_once __DIR__ . '/../views/Dashboard.php';
    }
}
?>