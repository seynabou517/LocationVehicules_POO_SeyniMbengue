<?php

class LocationController{

    private $conn;

    public function __construct()
    {
        $this->conn = mysqli_connect("localhost","root","","location_vehicules");

        if(!$this->conn){
            die("Erreur connexion BD");
        }
    }


    // ===================== LISTE DES LOCATIONS =====================
   public function index()
{
    // Charger les locations
    $locations = mysqli_query($this->conn,
        "SELECT * FROM locations ORDER BY id DESC"
    );
    $locations = mysqli_fetch_all($locations, MYSQLI_ASSOC);

    // Charger les clients
    $clients = mysqli_query($this->conn,
        "SELECT * FROM clients"
    );
    $clients = mysqli_fetch_all($clients, MYSQLI_ASSOC);

    // Charger les véhicules
    $vehicules = mysqli_query($this->conn,
        "SELECT * FROM vehicules"
    );
    $vehicules = mysqli_fetch_all($vehicules, MYSQLI_ASSOC);

    // IMPORTANT → mettre dans session
    $_SESSION['locations']  = $locations;
    $_SESSION['clients']    = array_column($clients, null, 'id');
    $_SESSION['vehicules']  = array_column($vehicules, null, 'id');

    include __DIR__ . "/../views/locations/index.php";
}


    // ===================== FORMULAIRE AJOUT =====================
    public function create()
    {
        // récupérer les clients
        $clients = mysqli_query($this->conn,
            "SELECT id, nom, prenom FROM clients ORDER BY nom ASC"
        );
        $clients = mysqli_fetch_all($clients, MYSQLI_ASSOC);

        // récupérer véhicules disponibles
        $vehicules = mysqli_query($this->conn,
            "SELECT id, marque, modele 
             FROM vehicules 
             WHERE statut='disponible'
             ORDER BY marque ASC"
        );
        $vehicules = mysqli_fetch_all($vehicules, MYSQLI_ASSOC);

        include __DIR__ . "/../views/locations/create_location.php";
    }


    // ===================== SAUVEGARDE =====================
    public function store()
    {
        extract($_POST);

        $req = "INSERT INTO locations(
                    client_id, vehicule_id,
                    date_debut, date_fin_prevue,
                    montant_total, statut, commentaire
                )
                VALUES(
                    '$client_id','$vehicule_id',
                    '$date_debut','$date_fin',
                    '$montant','$statut','$commentaire'
                )";

        mysqli_query($this->conn,$req);

        // mettre véhicule en location
        mysqli_query($this->conn,
            "UPDATE vehicules SET statut='en_location'
             WHERE id='$vehicule_id'"
        );

        header("Location:index.php?page=locations");
        exit();
    }
    public function historique()
{
    // Récupérer toutes les anciennes locations
    $result = mysqli_query($this->conn,
        "SELECT l.*, 
                c.nom, c.prenom,
                v.marque, v.modele
         FROM locations l
         INNER JOIN clients c ON l.client_id = c.id
         INNER JOIN vehicules v ON l.vehicule_id = v.id
         WHERE l.statut = 'Terminée'
         ORDER BY l.date_fin_prevue DESC"
    );

    $locations = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // charger la vue historique
  include __DIR__ . "/../views/locations/historique.php";
}

}