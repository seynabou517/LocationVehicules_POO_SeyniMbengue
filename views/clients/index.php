<?php
// $clients vient du controller
// ex : $clients = $clientModel->all();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des Clients - Location Véhicules</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: #87CEEB;
    --primary-dark: #4682B4;
    --accent-color: #F0F8FF;
    --text-color: #333333;
    --text-light: #666666;
    --success-color: #28a745;
    --warning-color: #ffc107;
    --danger-color: #dc3545;
    --info-color: #17a2b8;
    --border-color: #e0e0e0;
    --shadow: 0 4px 6px rgba(0,0,0,0.1);
    --transition: all 0.3s ease;
}

*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Poppins',sans-serif;background:#f8f9fa;color:var(--text-color);}
.container{display:flex;min-height:100vh;}

/* ===== SIDEBAR ===== */
.sidebar{width:250px;background:linear-gradient(180deg,var(--primary-color),var(--primary-dark));color:white;box-shadow:2px 0 10px rgba(0,0,0,0.1);}
.sidebar-header{padding:25px 20px;border-bottom:1px solid rgba(255,255,255,0.1);}
.logo{display:flex;align-items:center;gap:12px;margin-bottom:10px;}
.logo i{font-size:28px;color:white;}
.logo h2{font-size:20px;font-weight:600;}
.tagline{font-size:12px;opacity:.8;margin-top:5px;}
.nav-menu{padding:20px 0;}
.nav-menu ul{list-style:none;}
.nav-item{margin:5px 15px;}
.nav-item a{display:flex;align-items:center;gap:15px;padding:12px 20px;color:rgba(255,255,255,.9);text-decoration:none;border-radius:8px;transition:var(--transition);}
.nav-item a:hover{background-color:rgba(255,255,255,.1);color:white;}
.nav-item.active a{background-color:rgba(255,255,255,.15);color:white;border-left:4px solid white;}
.nav-item i{width:20px;text-align:center;font-size:18px;}

/* ===== MAIN CONTENT ===== */
.main-content{flex:1;display:flex;flex-direction:column;}
.main-header{background:white;padding:20px 30px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 4px rgba(0,0,0,.05);}
.header-left{display:flex;align-items:center;gap:20px;}
.main-header h1{font-size:24px;font-weight:600;color:var(--primary-dark);}

/* ===== BUTTON AJOUTER CLIENT ===== */
.main-header .btn-primary{
    background-color: var(--primary-color);
    color: white;
    padding: 12px 25px;
    font-size: 16px;
    border-radius: 8px;
    font-weight: 600;
    transition: 0.3s;
}
.main-header .btn-primary:hover{
    background-color: var(--primary-dark);
    transform: translateY(-2px);
}

/* ===== CONTENT ===== */
.content-wrapper{flex:1;padding:30px;overflow-y:auto;}
.table-container{background:white;border-radius:12px;padding:25px;box-shadow:var(--shadow);margin-bottom:30px;}
.table-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;}
.table-header h2{font-size:20px;color:var(--primary-dark);display:flex;align-items:center;gap:10px;}
.btn{padding:10px 20px;border:none;border-radius:8px;cursor:pointer;font-weight:500;transition:var(--transition);text-decoration:none;display:inline-flex;align-items:center;gap:8px;font-size:14px;}
.btn-primary{background-color:var(--primary-color);color:white;}
.btn-primary:hover{background-color:var(--primary-dark);transform:translateY(-2px);}
.btn-success{background-color:var(--success-color);color:white;}
.btn-danger{background-color:var(--danger-color);color:white;}
.btn-sm{padding:5px 10px;font-size:12px;}

/* ===== TABLE ===== */
table{width:100%;border-collapse:collapse;}
th{background-color:var(--accent-color);color:var(--primary-dark);padding:15px;text-align:left;font-weight:600;border-bottom:2px solid var(--border-color);}
td{padding:15px;border-bottom:1px solid var(--border-color);}
tr:hover{background-color:rgba(135,206,235,0.05);}

/* ===== ACTIONS ===== */
.actions{display:flex;gap:8px;}
.action-btn{padding:6px 12px;border:none;border-radius:6px;cursor:pointer;font-size:12px;font-weight:500;transition:var(--transition);display:inline-flex;align-items:center;gap:5px;text-decoration:none;}
.action-edit{background-color:rgba(135,206,235,0.1);color:var(--primary-dark);border:1px solid var(--primary-color);}
.action-edit:hover{background-color:var(--primary-color);color:white;}
.action-delete{background-color:rgba(220,53,69,0.1);color:var(--danger-color);border:1px solid var(--danger-color);}
.action-delete:hover{background-color:var(--danger-color);color:white;}
.action-view{background-color:rgba(23,162,184,0.1);color:var(--info-color);border:1px solid var(--info-color);}
.action-view:hover{background-color:var(--info-color);color:white;}

/* ===== FILTRES ===== */
.filters{background-color:var(--accent-color);padding:20px;border-radius:8px;margin-bottom:20px;}
.filter-group{display:flex;gap:15px;flex-wrap:wrap;}
.filter-item{flex:1;min-width:200px;}
.filter-item input, .filter-item select{
    width:100%;
    padding:10px;
    border:1px solid var(--border-color);
    border-radius:6px;
    font-family:'Poppins',sans-serif;
    background:white; /* Fond blanc pour recherche */
}

/* ===== FOOTER ===== */
.main-footer{background:white;padding:20px 30px;text-align:center;color:var(--text-light);border-top:1px solid var(--border-color);}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
    .container{flex-direction:column;}
    .sidebar{width:100%;height:auto;}
    .nav-menu ul{display:flex;overflow-x:auto;padding:10px 0;}
    .nav-item{margin:0 10px;}
    .main-header{flex-direction:column;gap:15px;text-align:center;}
    .table-header{flex-direction:column;gap:15px;text-align:center;}
    .filter-group{flex-direction:column;}
    .filter-item{min-width:100%;}
    table{display:block;overflow-x:auto;}
}
</style>
</head>
<body>
<div class="container">
<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-car"></i>
            <h2>Agence Location</h2>
        </div>
        <p class="tagline">Gestion professionnelle de véhicules</p>
    </div>
    <nav class="nav-menu">
        <ul>
            <li class="nav-item"><a href="index.php?page=dashboard"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
            <li class="nav-item"><a href="index.php?page=vehicules"><i class="fas fa-car"></i> Véhicules</a></li>
            <li class="nav-item active"><a href="index.php?page=clients"><i class="fas fa-users"></i> Clients</a></li>
            <li class="nav-item"><a href="index.php?page=locations"><i class="fas fa-key"></i> Locations</a></li>
            <li class="nav-item"><a href="index.php?page=locations&action=historique"><i class="fas fa-history"></i> Historique</a></li>
        </ul>
    </nav>
</aside>

<!-- Main Content -->
<main class="main-content">
<header class="main-header">
    <div class="header-left"><h1>Gestion des Clients</h1></div>
    <div class="header-right">
        <a href="index.php?page=clients&action=create" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter Client</a>
    </div>
</header>

<div class="content-wrapper">
    <!-- Filtres -->
    <div class="filters">
        <h3 style="margin-bottom: 15px; color: var(--primary-dark);"><i class="fas fa-filter"></i> Recherche Clients</h3>
        <div class="filter-group">
            <div class="filter-item">
                <label for="nom">Nom</label>
                <input type="text" id="nom" placeholder="Rechercher par nom...">
            </div>
            <div class="filter-item">
                <label for="email">Email</label>
                <input type="email" id="email" placeholder="Rechercher par email...">
            </div>
            <div class="filter-item">
                <label for="telephone">Téléphone</label>
                <input type="text" id="telephone" placeholder="Rechercher par téléphone...">
            </div>
            <div class="filter-item" style="align-self: flex-end;">
                <button class="btn btn-primary" style="width:100%;" onclick="filterClients()"><i class="fas fa-search"></i> Rechercher</button>
            </div>
        </div>
    </div>

    <!-- Tableau clients -->
    <div class="table-container">
        <div class="table-header">
            <h2><i class="fas fa-users"></i> Liste des Clients</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NOM</th>
                    <th>PRÉNOM</th>
                    <th>EMAIL</th>
                    <th>TÉLÉPHONE</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($clients)): ?>
                    <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['code_client']); ?></td>
                        <td><?= htmlspecialchars($client['nom']); ?></td>
                        <td><?= htmlspecialchars($client['prenom']); ?></td>
                        <td><?= htmlspecialchars($client['email']); ?></td>
                        <td><?= htmlspecialchars($client['telephone']); ?></td>
   <td>
    <div class="actions">
        <!-- Modifier -->
        <a href="index.php?page=clients&action=edit&id=<?= $client['code_client']; ?>" class="action-btn action-edit">
            <i class="fas fa-edit"></i> Modifier
        </a>

        <!-- Supprimer -->
        <a href="index.php?page=clients&action=delete&id=<?= $client['code_client']; ?>" 
           class="action-btn action-delete"
           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');">
            <i class="fas fa-trash"></i> Supprimer
        </a>

        <!-- Voir -->
      <a href="index.php?page=clients&action=show&id=<?= $client['id']; ?>" class="action-btn action-view">
    <i class="fas fa-eye"></i> Voir
</a>
</a>
    </div>
</td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">Aucun client trouvé</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<footer class="main-footer">
    <p>&copy; <?= date('Y'); ?> Location Véhicules - Tous droits réservés</p>
</footer>
</main>
</div>

<script>
function filterClients() {
    const nom = document.getElementById('nom').value.toLowerCase();
    const email = document.getElementById('email').value.toLowerCase();
    const telephone = document.getElementById('telephone').value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const nomCell = row.cells[1].textContent.toLowerCase();
        const emailCell = row.cells[3].textContent.toLowerCase();
        const telCell = row.cells[4].textContent.toLowerCase();
        let visible = true;
        if(nom && !nomCell.includes(nom)) visible=false;
        if(email && !emailCell.includes(email)) visible=false;
        if(telephone && !telCell.includes(telephone)) visible=false;
        row.style.display = visible ? '' : 'none';
    });
}
</script>
</body>
</html>