<?php
require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../models/Clients.php";

// Connexion à la base
$db = Database::getInstance()->getConnection();
if (!$db) {
    die("Erreur : connexion à la base invalide");
}

// Initialisation du modèle
$clientModel = new Client($db);

// Récupérer le code client depuis l'URL
$code_client = $_GET['code_client'] ?? null;
if (!$code_client) {
    die("Code client introuvable ou invalide");
}

// Récupérer le client
$client = $clientModel->findByCode($code_client);
if (!$client) {
    die("Client introuvable ou code client invalide");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Client</title>

<!-- Font Awesome & Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
/* ===== GLOBAL ===== */
body{
    margin:0;
    font-family:Poppins, Arial, sans-serif;
    background:#f8f9fa;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:250px;
    height:100vh;
    background: linear-gradient(180deg,#87CEEB,#4682B4);
    position:fixed;
    padding:20px;
    color:white;
}

.sidebar .logo{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:35px;
}

.sidebar .logo i{
    font-size:28px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px;
    margin-bottom:10px;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:600;
}

.sidebar a:hover,
.sidebar a.active{
    background:rgba(255,255,255,0.25);
}

/* ===== CONTENT ===== */
.main{
    margin-left:270px;
    padding:40px;
}

/* ===== CARD ===== */
.card{
    max-width:900px;
    margin:auto;
    background:white;
    padding:45px;
    border-radius:16px;
    box-shadow:0 12px 28px rgba(0,0,0,.12);
}

.card h2{
    text-align:center;
    color:#1c78c0;
    margin-bottom:8px;
}

.card p{
    text-align:center;
    color:#666;
    margin-bottom:35px;
}

/* ===== FORM ===== */
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:35px 45px;
}

label{
    font-weight:700;
    color:#1c78c0;
    margin-bottom:8px;
    display:block;
}

.form-control{
    width:100%;
    padding:13px;
    border-radius:10px;
    border:1.6px solid #cfe6ff;
    font-size:14px;
}

.form-control:focus{
    outline:none;
    border-color:#1c78c0;
    box-shadow:0 0 6px rgba(28,120,192,.35);
}

/* ===== ACTIONS ===== */
.actions{
    margin-top:40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.btn-back{
    background:#e6f2ff;
    border:1px solid #a8d0ff;
    padding:10px 20px;
    border-radius:8px;
    color:#1c78c0;
    text-decoration:none;
    font-weight:700;
}

.btn-save{
    background:#1c78c0;
    color:white;
    border:none;
    padding:12px 28px;
    border-radius:8px;
    font-weight:800;
    cursor:pointer;
}

.btn-save:hover{
    background:#155c96;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">
        <i class="fas fa-car"></i>
        <h2>Agence Location</h2>
    </div>

    <a href="index.php?page=dashboard"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
    <a href="index.php?page=vehicules"><i class="fas fa-car"></i> Véhicules</a>
    <a class="active" href="index.php?page=clients"><i class="fas fa-users"></i> Clients</a>
    <a href="index.php?page=locations"><i class="fas fa-key"></i> Locations</a>
    <a href="index.php?page=historique"><i class="fas fa-history"></i> Historique</a>
</div>

<!-- CONTENT -->
<div class="main">

    <div class="card">
        <h2><i class="fas fa-pencil-alt"></i> Modifier le client</h2>
        <p>Modifiez les informations du client ci-dessous</p>

        <form method="POST" action="index.php?page=clients&action=update&code_client=<?= htmlspecialchars($client['code_client']) ?>">

            <div class="form-grid">

                <div>
                    <label>Nom *</label>
                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($client['nom']) ?>" required>
                </div>

                <div>
                    <label>Prénom *</label>
                    <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($client['prenom']) ?>" required>
                </div>

                <div>
                    <label>Téléphone *</label>
                    <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($client['telephone']) ?>" required>
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($client['email']) ?>">
                </div>

                <div>
                    <label>Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control" value="<?= htmlspecialchars($client['date_naissance']) ?>">
                </div>

                <div>
                    <label>Adresse</label>
                    <input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($client['adresse']) ?>">
                </div>

            </div>

            <div class="actions">
                <a href="index.php?page=clients" class="btn-back">← Retour</a>
                <button type="submit" class="btn-save">✔ Enregistrer</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>