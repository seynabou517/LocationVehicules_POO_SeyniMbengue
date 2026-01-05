<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Véhicule - Location Véhicules</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Mêmes styles que create.php mais adapté pour l'édition */
        :root {
            --primary-color: #87CEEB;
            --primary-dark: #4682B4;
            --secondary-color: #FFFFFF;
            --accent-color: #F0F8FF;
            --text-color: #333333;
            --text-light: #666666;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --border-color: #e0e0e0;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; color: var(--text-color); }
        
        .container { display: flex; min-height: 100vh; }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, var(--primary-color), var(--primary-dark));
            color: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header { padding: 25px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .logo { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
        .logo i { font-size: 28px; color: white; }
        .logo h2 { font-size: 20px; font-weight: 600; }
        .tagline { font-size: 12px; opacity: 0.8; margin-top: 5px; }
        
        .nav-menu { padding: 20px 0; }
        .nav-menu ul { list-style: none; }
        .nav-item { margin: 5px 15px; }
        .nav-item a {
            display: flex; align-items: center; gap: 15px; padding: 12px 20px;
            color: rgba(255, 255, 255, 0.9); text-decoration: none; border-radius: 8px;
            transition: var(--transition);
        }
        .nav-item a:hover { background-color: rgba(255, 255, 255, 0.1); color: white; }
        .nav-item.active a { background-color: rgba(255, 255, 255, 0.15); color: white; border-left: 4px solid white; }
        
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .main-header {
            background-color: white; padding: 20px 30px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .main-header h1 { font-size: 24px; font-weight: 600; color: var(--primary-dark); }
        
        .content-wrapper { flex: 1; padding: 30px; overflow-y: auto; }
        
        .form-container {
            max-width: 800px; margin: 0 auto; background-color: white;
            border-radius: 12px; padding: 40px; box-shadow: var(--shadow);
        }
        
        .form-header { margin-bottom: 30px; text-align: center; }
        .form-header h2 { font-size: 28px; color: var(--primary-dark); margin-bottom: 10px; }
        .form-header p { color: var(--text-light); font-size: 14px; }
        
        .form-group { margin-bottom: 25px; }
        .form-row {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px; margin-bottom: 25px;
        }
        
        label { display: block; margin-bottom: 8px; font-weight: 500; color: var(--primary-dark); }
        .required::after { content: " *"; color: var(--danger-color); }
        
        input, select, textarea {
            width: 100%; padding: 12px 15px; border: 1px solid var(--border-color);
            border-radius: 8px; font-family: 'Poppins', sans-serif; font-size: 14px;
            transition: var(--transition);
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none; border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(135, 206, 235, 0.2);
        }
        
        .form-actions {
            display: flex; justify-content: flex-end; gap: 15px;
            margin-top: 40px; padding-top: 25px; border-top: 1px solid var(--border-color);
        }
        
        .btn {
            padding: 12px 25px; border: none; border-radius: 8px; cursor: pointer;
            font-weight: 500; transition: var(--transition); text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px; font-size: 14px;
            min-width: 120px; justify-content: center;
        }
        
        .btn-primary { background-color: var(--primary-color); color: white; }
        .btn-primary:hover { background-color: var(--primary-dark); transform: translateY(-2px); }
        .btn-secondary { background-color: #f8f9fa; color: var(--text-color); border: 1px solid var(--border-color); }
        .btn-secondary:hover { background-color: #e9ecef; }
        .btn-danger { background-color: var(--danger-color); color: white; }
        
        @media (max-width: 768px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; height: auto; }
            .nav-menu ul { display: flex; overflow-x: auto; padding: 10px 0; }
            .nav-item { margin: 0 10px; }
            .main-header { flex-direction: column; gap: 15px; text-align: center; }
            .form-row { grid-template-columns: 1fr; }
            .form-actions { flex-direction: column; }
            .btn { width: 100%; }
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
                    <li class="nav-item">
                        <a href="index.php?page=dashboard">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Tableau de bord</span>
                        </a>
                    </li>
                    
                    <li class="nav-item active">
                        <a href="index.php?page=vehicules">
                            <i class="fas fa-car"></i>
                            <span>Véhicules</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=clients">
                            <i class="fas fa-users"></i>
                            <span>Clients</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=locations">
                            <i class="fas fa-key"></i>
                            <span>Locations</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="index.php?page=locations&action=historique">
                            <i class="fas fa-history"></i>
                            <span>Historique</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <h1>Modifier le Véhicule</h1>
                </div>
                <div class="header-right">
                    <a href="index.php?page=vehicules" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
                </div>
            </header>
            
            <div class="content-wrapper">
                <div class="form-container">
                    <div class="form-header">
                        <h2><i class="fas fa-edit"></i> Modifier le Véhicule</h2>
                        <p>Modifiez les informations du véhicule ci-dessous</p>
                    </div>
                    
                    <?php 
                    // Récupérer les données du véhicule depuis la session
                    
                    $vehicule = null;
                    if (isset($_SESSION['vehicules'])) {
                        foreach ($_SESSION['vehicules'] as $v) {
                            if ($v['id'] == $_GET['id']) {
                                $vehicule = $v;
                                break;
                            }
                        }
                    }
                    
                    if (!$vehicule): ?>
                    <div style="text-align: center; padding: 40px;">
                        <i class="fas fa-exclamation-triangle fa-3x" style="color: var(--danger-color); margin-bottom: 20px;"></i>
                        <h3 style="color: var(--danger-color); margin-bottom: 10px;">Véhicule non trouvé</h3>
                        <p>Le véhicule que vous essayez de modifier n'existe pas.</p>
                        <a href="index.php?page=vehicules" class="btn btn-primary" style="margin-top: 20px;">
                            <i class="fas fa-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                    <?php else: ?>
                    
                    <form action="index.php?page=vehicules&action=update&id=<?php echo $vehicule['id']; ?>" method="POST">
                        <div class="form-row">
                            <input type="hidden" name="id" value="<?= $vehicule['id'] ?>">

                            <div class="form-group">
                                <label for="marque" class="required">Marque</label>
                                <select id="marque" name="marque" required>
                                    <option value="">Sélectionnez une marque</option>
                                    <option value="Toyota" <?php echo $vehicule['marque'] == 'Toyota' ? 'selected' : ''; ?>>Toyota</option>
                                    <option value="Renault" <?php echo $vehicule['marque'] == 'Renault' ? 'selected' : ''; ?>>Renault</option>
                                    <option value="Peugeot" <?php echo $vehicule['marque'] == 'Peugeot' ? 'selected' : ''; ?>>Peugeot</option>
                                    <option value="BMW" <?php echo $vehicule['marque'] == 'BMW' ? 'selected' : ''; ?>>BMW</option>
                                    <option value="Mercedes" <?php echo $vehicule['marque'] == 'Mercedes' ? 'selected' : ''; ?>>Mercedes</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="modele" class="required">Modèle</label>
                                <input type="text" id="modele" name="modele" required 
                                       value="<?php echo htmlspecialchars($vehicule['modele']); ?>"
                                       placeholder="Ex: RAV4, Clio, 508">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="type" class="required">Type de véhicule</label>
                                <select id="type" name="type" required>
                                    <option value="">Sélectionnez un type</option>
                                    <option value="SUV" <?php echo $vehicule['type'] == 'SUV' ? 'selected' : ''; ?>>SUV</option>
                                    <option value="Citadine" <?php echo $vehicule['type'] == 'Citadine' ? 'selected' : ''; ?>>Citadine</option>
                                    <option value="Berline" <?php echo $vehicule['type'] == 'Berline' ? 'selected' : ''; ?>>Berline</option>
                                    <option value="Utilitaire" <?php echo $vehicule['type'] == 'Utilitaire' ? 'selected' : ''; ?>>Utilitaire</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="immatriculation" class="required">Immatriculation</label>
                                <input type="text" id="immatriculation" name="immatriculation" required 
                                       value="<?php echo htmlspecialchars($vehicule['immatriculation']); ?>"
                                       placeholder="Ex: AB-123-CD" style="text-transform: uppercase;">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="annee" class="required">Année</label>
                                <select id="annee" name="annee" required>
                                    <option value="">Sélectionnez l'année</option>
                                    <?php for($i = date('Y'); $i >= 2010; $i--): ?>
                                    <option value="<?php echo $i; ?>" <?php echo $vehicule['annee'] == $i ? 'selected' : ''; ?>>
                                        <?php echo $i; ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="couleur" class="required">Couleur</label>
                                <select id="couleur" name="couleur" required>
                                    <option value="">Sélectionnez une couleur</option>
                                    <option value="Blanc" <?php echo $vehicule['couleur'] == 'Blanc' ? 'selected' : ''; ?>>Blanc</option>
                                    <option value="Noir" <?php echo $vehicule['couleur'] == 'Noir' ? 'selected' : ''; ?>>Noir</option>
                                    <option value="Gris" <?php echo $vehicule['couleur'] == 'Gris' ? 'selected' : ''; ?>>Gris</option>
                                    <option value="Argent" <?php echo $vehicule['couleur'] == 'Argent' ? 'selected' : ''; ?>>Argent</option>
                                    <option value="Bleu" <?php echo $vehicule['couleur'] == 'Bleu' ? 'selected' : ''; ?>>Bleu</option>
                                    <option value="Rouge" <?php echo $vehicule['couleur'] == 'Rouge' ? 'selected' : ''; ?>>Rouge</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="prix_location_jour" class="required">Prix journalier (€)</label>
                                <input type="number" id="prix_location_jour"name="prix_location_jour"required value="<?php echo $vehicule['prix_location_jour']; ?>"placeholder="Ex: 45"min="10"max="500"step="0.01">
                            </div>
                            
                            <div class="form-group">
                                <label for="disponible">Disponibilité</label>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <input type="checkbox" id="disponible" name="disponible" 
                                           <?php echo $vehicule['disponible'] ? 'checked' : ''; ?> style="width: auto;">
                                    <label for="disponible" style="margin-bottom: 0;">Véhicule disponible</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-danger" onclick="deleteVehicule()">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                    
                    <?php endif; ?>
                </div>
            </div>
            
            <footer class="main-footer">
                <p>&copy; <?php echo date('Y'); ?> Location Véhicules - Tous droits réservés</p>
                <p>Projet P00 - Application PHP Orientée Objet</p>
            </footer>
        </main>
    </div>

    <script>
        function deleteVehicule() {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?')) {
                window.location.href = 'index.php?page=vehicules&action=delete&id=<?php echo $vehicule['id']; ?>';
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Animation d'entrée
            document.querySelector('.form-container').style.opacity = '0';
            document.querySelector('.form-container').style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                document.querySelector('.form-container').style.opacity = '1';
                document.querySelector('.form-container').style.transform = 'translateY(0)';
                document.querySelector('.form-container').style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            }, 100);
        });
    </script>
</body>
</html>