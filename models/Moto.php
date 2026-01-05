<?php
require_once 'Vehicule.php';

class Moto extends Vehicule
{
    private $id_moto;
    private $cylindree;
    private $type_moto; // 'sport', 'custom', 'trail', 'roadster', 'scooter'
    private $puissance;
    private $poids;
    private $hauteur_selle;
    private $equipements_moto; // JSON ou sérialisé

    public function __construct($data = [])
    {
        parent::__construct($data);
        $this->type = 'moto';
    }

    public function getTypeVehicule()
    {
        return 'Moto';
    }

    protected function hydrate($data)
    {
        parent::hydrate($data);
        
        foreach ($data as $key => $value) {
            $method = 'set' . str_replace('_', '', ucwords($key, '_'));
            if (method_exists($this, $method)) {
                $this->$method($value);
            }
        }
    }

    // Méthodes spécifiques aux motos
    public function getDetailsSpecifiques()
    {
        return [
            'cylindree' => $this->cylindree . 'cc',
            'type_moto' => $this->type_moto,
            'puissance' => $this->puissance . 'ch',
            'poids' => $this->poids . 'kg',
            'hauteur_selle' => $this->hauteur_selle . 'cm'
        ];
    }

    public function calculerPrixLocation($jours)
    {
        $prixBase = parent::calculerPrixLocation($jours);
        
        // Majoration pour cylindrée supérieure à 1000cc
        if ($this->cylindree > 1000) {
            $prixBase += ($jours * 10);
        }
        
        // Majoration pour motos sport
        if ($this->type_moto == 'sport') {
            $prixBase += ($jours * 8);
        }
        
        return $prixBase;
    }

    // Getters spécifiques
    public function getIdMoto() { return $this->id_moto; }
    public function getCylindree() { return $this->cylindree; }
    public function getTypeMoto() { return $this->type_moto; }
    public function getPuissance() { return $this->puissance; }
    public function getPoids() { return $this->poids; }
    public function getHauteurSelle() { return $this->hauteur_selle; }
    public function getEquipementsMoto() { return $this->equipements_moto; }

    // Setters spécifiques
    public function setIdMoto($id) { $this->id_moto = $id; }
    public function setCylindree($cylindree) { $this->cylindree = $cylindree; }
    public function setTypeMoto($type) { $this->type_moto = $type; }
    public function setPuissance($puissance) { $this->puissance = $puissance; }
    public function setPoids($poids) { $this->poids = $poids; }
    public function setHauteurSelle($hauteur) { $this->hauteur_selle = $hauteur; }
    public function setEquipementsMoto($equipements) { $this->equipements_moto = $equipements; }
}