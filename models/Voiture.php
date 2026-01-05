<?php
require_once 'Vehicules.php';

class Voiture extends Vehicule {
    private $nombrePortes;
    private $puissance;
    private $options;
    
    public function __construct($data = []) {
        parent::__construct($data);
        $this->type_vehicule = 'voiture';
    }
    
    // Getters spécifiques
    public function getNombrePortes() { return $this->nombrePortes; }
    public function getPuissance() { return $this->puissance; }
    public function getOptions() { return $this->options; }
    
    // Setters spécifiques
    public function setNombrePortes($portes) { $this->nombrePortes = $portes; }
    public function setPuissance($puissance) { $this->puissance = $puissance; }
    public function setOptions($options) { $this->options = $options; }
    
    // Implémentation des méthodes abstraites
    public function getDetails() {
        return "Voiture {$this->marque} {$this->modele} - {$this->nombrePortes} portes - {$this->carburant} - {$this->puissance} CV";
    }
    
    // Surcharge des méthodes de Calculable
    public function calculerAssurance() {
        // Assurance voiture : 15% du prix journalier
        return $this->prix_journalier * 0.15;
    }
    
    // Méthodes spécifiques aux voitures
    public function getVoituresParCategorie() {
        $query = "SELECT * FROM {$this->table} WHERE type_vehicule = 'voiture' ORDER BY marque, modele";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>