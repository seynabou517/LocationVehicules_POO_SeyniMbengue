<?php
require_once __DIR__ . '/../config/Database.php';
require_once '../models/Voiture.php';

class VehiculeController {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index() {

        $vehicules = $this->db->fetchAll("SELECT * FROM vehicules");

        $stats = [
            'total' => count($vehicules),
            'disponibles' => 0,
            'indisponibles' => 0
        ];

        foreach ($vehicules as $v) {
            if ($v['disponible']) $stats['disponibles']++;
            else $stats['indisponibles']++;
        }

        require_once __DIR__ . '/../views/Vehicules/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../views/Vehicules/create_vehicule.php';
    }

// VehiculesController.php
public function store() {
    $pdo = Database::getInstance()->getConnection(); // utiliser singleton

    // Générer un code unique
    $codeVehicule = $this->generateUniqueCode($pdo);

    // Préparer les données
    $data = [
        'code_vehicule' => $codeVehicule,
        'type' => $_POST['type'] ?? '',
        'marque' => $_POST['marque'] ?? '',
        'modele' => $_POST['modele'] ?? '',
        'immatriculation' => $_POST['immatriculation'] ?? '',
        'annee' => $_POST['annee'] ?? '',
        'couleur' => $_POST['couleur'] ?? '',
        'prix_location_jour' => $_POST['prix_journalier'] ?? 0,
        'carburant' => $_POST['carburant'] ?? '',
    ];

    // Insérer en base
    $stmt = $pdo->prepare("INSERT INTO vehicules (code_vehicule, type, marque, modele, immatriculation, annee, couleur, prix_jourNALIER, carburant) VALUES (:code_vehicule, :type, :marque, :modele, :immatriculation, :annee, :couleur, :prix_location_jour, :carburant)");
    $stmt->execute($data);

    header('Location: index.php?page=vehicules');
    exit();
}

private function generateUniqueCode($pdo) {
    do {
        $code = 'VEH' . date('YmdHis') . rand(100,999);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM vehicules WHERE code_vehicule = ?");
        $stmt->execute([$code]);
        $count = $stmt->fetchColumn();
    } while($count > 0);
    return $code;
}

// Méthode générant le code


    public function delete($id) {
        $this->db->delete("vehicules", "id = ?", [$id]);
        header("Location: index.php?page=vehicules");
        exit();
    }
public function edit()
{
    $id = $_GET['id'];

    $vehiculeModel = new Voiture();
    $vehiculeData = $vehiculeModel->find($id);

    $vehicule = new Voiture($vehiculeData);

    require '../views/vehicules/edit.php';
}
public function update()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $sql = "UPDATE vehicules SET
            marque = ?,
            modele = ?,
            type = ?,
            immatriculation = ?,
            annee = ?,
            couleur = ?,
            prix_journalier = ?
            WHERE id = ?";

        $this->db->query($sql, [
            $_POST['marque'],
            $_POST['modele'],
            $_POST['type'],
            $_POST['immatriculation'],
            $_POST['annee'],
            $_POST['couleur'],
            $_POST['prix_journalier'],
            $_POST['id']
        ]);

        header('Location: index.php?page=vehicules');
        exit;
    }
}



}