<?php
require_once 'Models.php';

class Client extends Model {
    protected $table = 'clients';
    
    private $id;
    private $code_client;
    private $nom;
    private $prenom;
    private $email;
    private $telephone;
    private $adresse;
    private $type_client;
    private $permis_numero;
    private $permis_date;
    private $piece_type;
    private $piece_numero;
    private $entreprise;
    private $siret;
    private $notes;
    private $date_inscription;
    
   public function __construct($db = null) {
    if ($db) {
        $this->conn = $db;
    } else {
        $this->conn = Database::getInstance()->getConnection();
    }
}
    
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
    public function getCodeClient() { return $this->code_client; }
    public function getNom() { return $this->nom; }
    public function getPrenom() { return $this->prenom; }
    public function getEmail() { return $this->email; }
    public function getTelephone() { return $this->telephone; }
    public function getAdresse() { return $this->adresse; }
    public function getTypeClient() { return $this->type_client; }
    public function getPermisNumero() { return $this->permis_numero; }
    public function getPermisDate() { return $this->permis_date; }
    public function getPieceType() { return $this->piece_type; }
    public function getPieceNumero() { return $this->piece_numero; }
    public function getEntreprise() { return $this->entreprise; }
    public function getSiret() { return $this->siret; }
    public function getNotes() { return $this->notes; }
    public function getDateInscription() { return $this->date_inscription; }
    public function getNomComplet() { return $this->prenom . ' ' . $this->nom; }
    
    // Setters
    public function setId($id) { $this->id = $id; }
    public function setCodeClient($code) { $this->code_client = $code; }
    public function setNom($nom) { $this->nom = $nom; }
    public function setPrenom($prenom) { $this->prenom = $prenom; }
    public function setEmail($email) { $this->email = $email; }
    public function setTelephone($telephone) { $this->telephone = $telephone; }
    public function setAdresse($adresse) { $this->adresse = $adresse; }
    public function setTypeClient($type) { $this->type_client = $type; }
    public function setPermisNumero($numero) { $this->permis_numero = $numero; }
    public function setPermisDate($date) { $this->permis_date = $date; }
    public function setPieceType($type) { $this->piece_type = $type; }
    public function setPieceNumero($numero) { $this->piece_numero = $numero; }
    public function setEntreprise($entreprise) { $this->entreprise = $entreprise; }
    public function setSiret($siret) { $this->siret = $siret; }
    public function setNotes($notes) { $this->notes = $notes; }
    public function setDateInscription($date) { $this->date_inscription = $date; }
    
    // Méthodes spécifiques
    public function getLocations() {
        require_once 'Location.php';
        $locationModel = new Location();
        return $locationModel->search(['client_id' => $this->id]);
    }
    
    public function getNombreLocations() {
        $query = "SELECT COUNT(*) as total FROM locations WHERE client_id = :client_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['client_id' => $this->id]);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    public function getLocationsEnCours() {
        $query = "SELECT COUNT(*) as total FROM locations WHERE client_id = :client_id AND statut = 'en_cours'";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['client_id' => $this->id]);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    public function getMontantTotalLocations() {
        $query = "SELECT SUM(montant_total) as total FROM locations WHERE client_id = :client_id AND statut = 'terminee'";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['client_id' => $this->id]);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    public function searchAdvanced($criteria = []) {
        $query = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if (!empty($criteria['nom'])) {
            $query .= " AND (nom LIKE :nom OR prenom LIKE :prenom)";
            $params['nom'] = "%{$criteria['nom']}%";
            $params['prenom'] = "%{$criteria['nom']}%";
        }
        
        if (!empty($criteria['email'])) {
            $query .= " AND email LIKE :email";
            $params['email'] = "%{$criteria['email']}%";
        }
        
        if (!empty($criteria['type_client'])) {
            $query .= " AND type_client = :type_client";
            $params['type_client'] = $criteria['type_client'];
        }
        
        if (!empty($criteria['telephone'])) {
            $query .= " AND telephone LIKE :telephone";
            $params['telephone'] = "%{$criteria['telephone']}%";
        }

        if (!empty($criteria['adresse'])) {
            $query .= " AND adresse LIKE :adresse";
            $params['adesse'] = "%{$criteria['adresse']}%";
        }

        if (!empty($criteria['permis_numero'])) {
            $query .= " AND permis_numero LIKE :permis_numero";
            $params['permis_numero'] = "%{$criteria['permis_numero']}%";
        }

        if (!empty($criteria['permis_date'])) {
            $query .= " AND permis_date' LIKE :permis_date'";
            $params['permis_date'] = "%{$criteria['permis_date']}%";
        }

        if (!empty($criteria['notes'])) {
            $query .= " AND notes LIKE :notes";
            $params['notes'] = "%{$criteria['notes']}%";
        }
         if (!empty($criteria['piece_type'])) {
            $query .= " AND piece_type LIKE :piece_type";
            $params['piece_type'] = "%{$criteria['piece_type']}%";
        }
         if (!empty($criteria['type_client'])) {
            $query .= " AND type_client LIKE :type_client";
            $params['type_client'] = "%{$criteria['type_client']}%";
        }

        
        $query .= " ORDER BY nom, prenom";
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    // Génération automatique du code client
    public function genererCodeClient() {
        $query = "SELECT MAX(CAST(SUBSTRING(code_client, 5) AS UNSIGNED)) as max_code FROM clients WHERE code_client LIKE 'CLT-%'";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        
        $nextCode = ($result['max_code'] ?? 0) + 1;
        return 'CLT-' . str_pad($nextCode, 3, '0', STR_PAD_LEFT);
    }
 public function getAllClients()
{
    $db = Database::getInstance()->getConnection();

    $sql = "SELECT * FROM clients ORDER BY id DESC";
    $stmt = $db->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getById($id) {
    $stmt = $this->conn->prepare("SELECT * FROM clients WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function getLocationsByClient($clientId)
{
    $sql = "
        SELECT 
            l.date_debut,
            l.date_fin_prevue,
            l.jours_prevus,
            l.montant_total,
            l.statut,
            v.marque,
            v.modele,
            v.immatriculation
        FROM locations l
        JOIN vehicules v ON l.vehicule_id = v.id
        WHERE l.client_id = ?
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$clientId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function update($id, $data)
{
    $db = Database::getInstance()->getConnection();

    $sql = "UPDATE clients SET
        type_client   = :type_client,
        prenom        = :prenom,
        nom           = :nom,
        email         = :email,
        telephone     = :telephone,
        adresse       = :adresse,
        permis_numero = :permis_numero,
        permis_date   = :permis_date,
        piece_identite    = :piece_identite,
        piece_numero  = :piece_numero,
        notes         = :notes
        WHERE id = :id";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        ':type_client'   => $data['type_client'],
        ':prenom'        => $data['prenom'],
        ':nom'           => $data['nom'],
        ':email'         => $data['email'],
        ':telephone'     => $data['telephone'],
        ':adresse'       => $data['adresse'],
        ':permis_numero' => $data['permis_numero'],
        ':permis_date'   => $data['permis_date'],
        ':piece_identite'    => $data['piece_identite'],
        ':piece_numero'  => $data['piece_numero'],
        ':notes'         => $data['notes'] ?? null,
        ':id'            => $id
    ]);
}
public function store($data)
{
    $db = Database::getInstance()->getConnection();

    // Générer un code client UNIQUE
    $code_client = 'CLT-' . strtoupper(uniqid());

    $sql = "INSERT INTO clients (
        code_client,
        type_client,
        prenom,
        nom,
        email,
        telephone,
        adresse,
        permis_numero,
        permis_date,
        piece_identite,
        notes
    ) VALUES (
        :code_client,
        :type_client,
        :prenom,
        :nom,
        :email,
        :telephone,
        :adresse,
        :permis_numero,
        :permis_date,
        :piece_identite,
        :notes
    )";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        ':code_client'     => $code_client,
        ':type_client'     => $data['type_client'],
        ':prenom'          => $data['prenom'],
        ':nom'             => $data['nom'],
        ':email'           => $data['email'],
        ':telephone'       => $data['telephone'],
        ':adresse'         => $data['adresse'],
        ':permis_numero'   => $data['permis_numero'],
        ':permis_date'     => $data['permis_date'],
        ':piece_identite'  => $data['piece_identite'], // 👈 correspondance corrigée
        ':notes'           => $data['notes'] ?? null
    ]);
}
public function all() {
    $stmt = $this->conn->query("SELECT * FROM clients ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function findByCode($code_client) {
    $stmt = $this->conn->prepare("SELECT * FROM clients WHERE code_client = :code_client LIMIT 1");
    $stmt->execute(['code_client' => $code_client]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}




}

?>