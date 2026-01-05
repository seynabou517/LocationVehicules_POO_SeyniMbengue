<?php
require_once 'Model.php';

class Location extends Model
{
    protected $table = 'locations';
    
    private $id;
    private $code_location;
    private $client_id;
    private $vehicule_id;
    private $date_debut;
    private $date_fin_prevue;
    private $date_fin_reelle;
    private $jours_prevus;
    private $jours_reels;
    private $prix_jour;
    private $montant_total;
    private $caution;
    private $caution_rendue;
    private $statut; // 'reservee', 'en_cours', 'terminee', 'annulee'
    private $lieu_depart;
    private $lieu_retour;
    private $kilometrage_depart;
    private $kilometrage_retour;
    private $carburant_depart;
    private $carburant_retour;
    private $observations;
    private $frais_supplementaires;
    private $date_creation;

    public function __construct($data = [])
    {
        parent::__construct();
        if (!empty($data)) {
            $this->hydrate($data);
        }
    }
    
    protected function hydrate($data)
    {
        foreach ($data as $key => $value) {
            $method = 'set' . str_replace('_', '', ucwords($key, '_'));
            if (method_exists($this, $method)) {
                $this->$method($value);
            }
        }
    }

    // Méthodes spécifiques
    public function calculerMontantTotal()
    {
        $jours = $this->jours_prevus;
        $prixJour = $this->prix_jour;
        $this->montant_total = $jours * $prix_jour;
        return $this->montant_total;
    }

    public function calculerJoursReels()
    {
        if ($this->date_fin_reelle && $this->date_debut) {
            $debut = new DateTime($this->date_debut);
            $fin = new DateTime($this->date_fin_reelle);
            $interval = $debut->diff($fin);
            $this->jours_reels = $interval->days;
            return $this->jours_reels;
        }
        return $this->jours_prevus;
    }

    public function calculerFraisRetard()
    {
        if ($this->date_fin_reelle && $this->date_fin_prevue) {
            $finPrevue = new DateTime($this->date_fin_prevue);
            $finReelle = new DateTime($this->date_fin_reelle);
            
            if ($finReelle > $finPrevue) {
                $retard = $finPrevue->diff($finReelle);
                $joursRetard = $retard->days;
                return $joursRetard * $this->prix_jour * 1.5; // Majoration de 50%
            }
        }
        return 0;
    }

    public function calculerFraisKilometrage()
    {
        if ($this->kilometrage_retour && $this->kilometrage_depart) {
            $kilometresParcourus = $this->kilometrage_retour - $this->kilometrage_depart;
            $kilometresInclus = $this->jours_reels * 100; // 100km par jour inclus
            
            if ($kilometresParcourus > $kilometresInclus) {
                $excedent = $kilometresParcourus - $kilometresInclus;
                return $excedent * 0.50; // 0.50€ par km supplémentaire
            }
        }
        return 0;
    }

    public function terminerLocation($data)
    {
        $this->date_fin_reelle = $data['date_fin_reelle'] ?? date('Y-m-d H:i:s');
        $this->kilometrage_retour = $data['kilometrage_retour'];
        $this->carburant_retour = $data['carburant_retour'];
        $this->observations = $data['observations'] ?? '';
        
        // Calcul des frais
        $this->jours_reels = $this->calculerJoursReels();
        $fraisRetard = $this->calculerFraisRetard();
        $fraisKilometrage = $this->calculerFraisKilometrage();
        
        $this->frais_supplementaires = $fraisRetard + $fraisKilometrage;
        $this->montant_total = ($this->jours_reels * $this->prix_jour) + $this->frais_supplementaires;
        
        // Mettre à jour le statut
        $this->statut = 'terminee';
        
        return $this->save();
    }

    public function getClient()
    {
        require_once 'Client.php';
        $clientModel = new Client();
        return $clientModel->find($this->client_id);
    }

    public function getVehicule()
    {
        if ($this->vehicule_id) {
            // Déterminer le type de véhicule
            $query = "SELECT type FROM vehicules WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->execute(['id' => $this->vehicule_id]);
            $result = $stmt->fetch();
            
            if ($result) {
                $type = $result['type'];
                $modelClass = ucfirst($type);
                require_once $modelClass . '.php';
                $vehiculeModel = new $modelClass();
                return $vehiculeModel->find($this->vehicule_id);
            }
        }
        return null;
    }

    public function getDetailsComplets()
    {
        return [
            'location' => $this->toArray(),
            'client' => $this->getClient() ? $this->getClient()->toArray() : null,
            'vehicule' => $this->getVehicule() ? $this->getVehicule()->toArray() : null
        ];
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'code_location' => $this->code_location,
            'client_id' => $this->client_id,
            'vehicule_id' => $this->vehicule_id,
            'date_debut' => $this->date_debut,
            'date_fin_prevue' => $this->date_fin_prevue,
            'date_fin_reelle' => $this->date_fin_reelle,
            'jours_prevus' => $this->jours_prevus,
            'jours_reels' => $this->jours_reels,
            'prix_jour' => $this->prix_jour,
            'montant_total' => $this->montant_total,
            'caution' => $this->caution,
            'caution_rendue' => $this->caution_rendue,
            'statut' => $this->statut,
            'lieu_depart' => $this->lieu_depart,
            'lieu_retour' => $this->lieu_retour,
            'kilometrage_depart' => $this->kilometrage_depart,
            'kilometrage_retour' => $this->kilometrage_retour,
            'carburant_depart' => $this->carburant_depart,
            'carburant_retour' => $this->carburant_retour,
            'observations' => $this->observations,
            'frais_supplementaires' => $this->frais_supplementaires,
            'date_creation' => $this->date_creation
        ];
    }

    // Recherche avancée
    public function searchAdvanced($criteria = [])
    {
        $query = "SELECT l.* FROM locations l 
                  LEFT JOIN clients c ON l.client_id = c.id 
                  LEFT JOIN vehicules v ON l.vehicule_id = v.id 
                  WHERE 1=1";
        $params = [];
        
        if (!empty($criteria['client_nom'])) {
            $query .= " AND (c.nom LIKE :client_nom OR c.prenom LIKE :client_prenom)";
            $params['client_nom'] = "%{$criteria['client_nom']}%";
            $params['client_prenom'] = "%{$criteria['client_nom']}%";
        }
        
        if (!empty($criteria['statut'])) {
            $query .= " AND l.statut = :statut";
            $params['statut'] = $criteria['statut'];
        }
        
        if (!empty($criteria['date_debut'])) {
            $query .= " AND l.date_debut >= :date_debut";
            $params['date_debut'] = $criteria['date_debut'];
        }
        
        if (!empty($criteria['date_fin'])) {
            $query .= " AND l.date_fin_prevue <= :date_fin";
            $params['date_fin'] = $criteria['date_fin'];
        }
        
        if (!empty($criteria['code_location'])) {
            $query .= " AND l.code_location LIKE :code_location";
            $params['code_location'] = "%{$criteria['code_location']}%";
        }
        
        $query .= " ORDER BY l.date_creation DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Statistiques
    public function getStatistiques($periode = 'mois')
    {
        $query = "SELECT 
                    COUNT(*) as total_locations,
                    SUM(montant_total) as chiffre_affaire,
                    AVG(montant_total) as moyenne_location,
                    SUM(jours_reels) as total_jours
                  FROM locations 
                  WHERE statut = 'terminee'";
        
        if ($periode == 'mois') {
            $query .= " AND MONTH(date_creation) = MONTH(CURDATE())";
        } elseif ($periode == 'annee') {
            $query .= " AND YEAR(date_creation) = YEAR(CURDATE())";
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Génération automatique du code location
    public function genererCodeLocation()
    {
        $query = "SELECT MAX(CAST(SUBSTRING(code_location, 4) AS UNSIGNED)) as max_code FROM locations WHERE code_location LIKE 'LOC-%'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        
        $nextCode = ($result['max_code'] ?? 0) + 1;
        return 'LOC-' . str_pad($nextCode, 4, '0', STR_PAD_LEFT);
    }

    // Getters
    public function getId() { return $this->id; }
    public function getCodeLocation() { return $this->code_location; }
    public function getClientId() { return $this->client_id; }
    public function getVehiculeId() { return $this->vehicule_id; }
    public function getDateDebut() { return $this->date_debut; }
    public function getDateFinPrevue() { return $this->date_fin_prevue; }
    public function getDateFinReelle() { return $this->date_fin_reelle; }
    public function getJoursPrevus() { return $this->jours_prevus; }
    public function getJoursReels() { return $this->jours_reels; }
    public function getPrixJour() { return $this->prix_jour; }
    public function getMontantTotal() { return $this->montant_total; }
    public function getCaution() { return $this->caution; }
    public function getCautionRendue() { return $this->caution_rendue; }
    public function getStatut() { return $this->statut; }
    public function getLieuDepart() { return $this->lieu_depart; }
    public function getLieuRetour() { return $this->lieu_retour; }
    public function getKilometrageDepart() { return $this->kilometrage_depart; }
    public function getKilometrageRetour() { return $this->kilometrage_retour; }
    public function getCarburantDepart() { return $this->carburant_depart; }
    public function getCarburantRetour() { return $this->carburant_retour; }
    public function getObservations() { return $this->observations; }
    public function getFraisSupplementaires() { return $this->frais_supplementaires; }
    public function getDateCreation() { return $this->date_creation; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setCodeLocation($code) { $this->code_location = $code; }
    public function setClientId($clientId) { $this->client_id = $clientId; }
    public function setVehiculeId($vehiculeId) { $this->vehicule_id = $vehiculeId; }
    public function setDateDebut($date) { $this->date_debut = $date; }
    public function setDateFinPrevue($date) { $this->date_fin_prevue = $date; }
    public function setDateFinReelle($date) { $this->date_fin_reelle = $date; }
    public function setJoursPrevus($jours) { $this->jours_prevus = $jours; }
    public function setJoursReels($jours) { $this->jours_reels = $jours; }
    public function setPrixJour($prix) { $this->prix_jour = $prix; }
    public function setMontantTotal($montant) { $this->montant_total = $montant; }
    public function setCaution($caution) { $this->caution = $caution; }
    public function setCautionRendue($caution) { $this->caution_rendue = $caution; }
    public function setStatut($statut) { $this->statut = $statut; }
    public function setLieuDepart($lieu) { $this->lieu_depart = $lieu; }
    public function setLieuRetour($lieu) { $this->lieu_retour = $lieu; }
    public function setKilometrageDepart($km) { $this->kilometrage_depart = $km; }
    public function setKilometrageRetour($km) { $this->kilometrage_retour = $km; }
    public function setCarburantDepart($carburant) { $this->carburant_depart = $carburant; }
    public function setCarburantRetour($carburant) { $this->carburant_retour = $carburant; }
    public function setObservations($observations) { $this->observations = $observations; }
    public function setFraisSupplementaires($frais) { $this->frais_supplementaires = $frais; }
    public function setDateCreation($date) { $this->date_creation = $date; }
}