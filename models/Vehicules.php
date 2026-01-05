<?php
require_once 'Models.php';
require_once 'interfaces/Calculable.php';

abstract class Vehicule extends Model implements Calculable {
    protected $table = 'vehicules';
    
    // Propriétés communes à tous les véhicules
    protected $id;
    protected $marque;
    protected $modele;
    protected $type_vehicule;
    protected $immatriculation;
    protected $couleur;
    protected $annee;
    protected $prix_journalier;
    protected $disponible;
    protected $carburant;
    protected $kilometrage;
    protected $date_ajout;
    
    // Constructeur
    public function __construct($data = []) {
        parent::__construct();
        if (!empty($data)) {
            $this->hydrate($data);
        }
    }
    
    // Hydratation des données
    protected function hydrate($data) {
        foreach ($data as $key => $value) {
            $method = 'set' . str_replace('_', '', ucwords($key, '_'));
            if (method_exists($this, $method)) {
                $this->$method($value);
            }
        }
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getMarque() { return $this->marque; }
    public function getModele() { return $this->modele; }
    public function getTypeVehicule() { return $this->type_vehicule; }
    public function getImmatriculation() { return $this->immatriculation; }
    public function getCouleur() { return $this->couleur; }
    public function getAnnee() { return $this->annee; }
    public function getPrixJournalier() { return $this->prix_journalier; }
    public function getDisponible() { return $this->disponible; }
    public function getCarburant() { return $this->carburant; }
    public function getKilometrage() { return $this->kilometrage; }
    public function getDateAjout() { return $this->date_ajout; }
    public function getNomComplet() { return $this->marque . ' ' . $this->modele; }
    
    // Setters
    public function setId($id) { $this->id = $id; }
    public function setMarque($marque) { $this->marque = $marque; }
    public function setModele($modele) { $this->modele = $modele; }
    public function setTypeVehicule($type) { $this->type_vehicule = $type; }
    public function setImmatriculation($immatriculation) { $this->immatriculation = $immatriculation; }
    public function setCouleur($couleur) { $this->couleur = $couleur; }
    public function setAnnee($annee) { $this->annee = $annee; }
    public function setPrixJournalier($prix) { $this->prix_journalier = $prix; }
    public function setDisponible($disponible) { $this->disponible = $disponible; }
    public function setCarburant($carburant) { $this->carburant = $carburant; }
    public function setKilometrage($kilometrage) { $this->kilometrage = $kilometrage; }
    public function setDateAjout($date) { $this->date_ajout = $date; }
    
    // Méthodes spécifiques
    public function isDisponible() {
        return $this->disponible == 1;
    }
    
    public function rendreDisponible() {
        $this->disponible = 1;
        return $this->update($this->id, ['disponible' => 1]);
    }
    
    public function rendreIndisponible() {
        $this->disponible = 0;
        return $this->update($this->id, ['disponible' => 0]);
    }
    
    // Implémentation de l'interface Calculable
    public function calculerPrixLocation($jours) {
        return $this->prix_journalier * $jours;
    }
    
    public function calculerAssurance() {
        // Assurance de base : 15% du prix journalier
        return $this->prix_journalier * 0.15;
    }
    
    public function calculerTotal($jours) {
        $prixLocation = $this->calculerPrixLocation($jours);
        $assurance = $this->calculerAssurance() * $jours;
        return $prixLocation + $assurance;
    }
    
    // Méthodes CRUD spécifiques
    public function getVehiculesDisponibles() {
        $query = "SELECT * FROM {$this->table} WHERE disponible = 1 ORDER BY marque, modele";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function searchAdvanced($criteria = []) {
        $query = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if (!empty($criteria['marque'])) {
            $query .= " AND marque LIKE :marque";
            $params['marque'] = "%{$criteria['marque']}%";
        }
        
        if (!empty($criteria['type_vehicule'])) {
            $query .= " AND type_vehicule = :type_vehicule";
            $params['type_vehicule'] = $criteria['type_vehicule'];
        }
        
        if (isset($criteria['disponible'])) {
            $query .= " AND disponible = :disponible";
            $params['disponible'] = $criteria['disponible'];
        }
        
        if (!empty($criteria['prix_min'])) {
            $query .= " AND prix_journalier >= :prix_min";
            $params['prix_min'] = $criteria['prix_min'];
        }
        
        if (!empty($criteria['prix_max'])) {
            $query .= " AND prix_journalier <= :prix_max";
            $params['prix_max'] = $criteria['prix_max'];
        }
        
        $query .= " ORDER BY marque, modele";
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Méthode abstraite pour les détails spécifiques
    abstract public function getDetails();
}
?>