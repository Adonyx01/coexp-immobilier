<?php
$bdd = new pdo('mysql:host=localhost;dbname=exprocons;charset=utf8mb4','root','');
?>

<?php
  require('utiles/head.php');
?>

<?php
  require('utiles/head.php');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nos Services</title>
<link rel="stylesheet" href="services.css">
<link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" 
rel="stylesheet"> 
<style>
/* ------------------ Base ------------------ */
body {
    font-family: 'Roboto', Arial, sans-serif;
    background: #f5f6f8;
    margin: 0;
    padding: 0;
}

h1 {
    text-align: center;
    color: #06518e;
    margin: 30px 0;
}

/* ------------------ Bouton Ajouter ------------------ */
.add-service-btn {
    display: inline-block;
    padding: 12px 25px;
    background: #06518e;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s ease;
}
.add-service-btn:hover {
    background: #e69720;
    transform: translateY(-2px);
}

/* ------------------ Container ------------------ */
.services-container {
    display: flex;
    flex-direction: column;
    gap: 25px;
    padding: 40px;
    max-width: 1000px;
    margin: auto;
}
.service-card {
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    color: white;
    background-size: cover;
    background-position: center;
    padding: 25px;
    /* min-height: 350px;  ❌ on supprime */
    height:1000px;          /* ✅ prend la taille du contenu */
}


/* Overlay sombre */
.service-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.45);
}

/* Contenu */
.service-content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

/* Ligne logo + titre */
.service-header {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* Icône */
.service-icon {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: rgba(255,255,255,0.85);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    flex-shrink: 0;
    color: #06518e;
}

/* Nom */
.service-header h3 {
    margin: 0;
    font-size: 22px;
    color: #f8f9fa;
}

/* Description */
.service-content p {
    margin: 0;
    font-size: 30px;
    line-height: 1.5;
    color: #e0e0e0;
}


/* Ligne logo + titre */
.service-header {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* Icône */
.service-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: white;
    padding: 8px;
    object-fit: contain;
    flex-shrink: 0;
    transition: transform 0.3s ease;
}
.service-card:hover .service-icon {
    transform: scale(1.1);
}

/* Nom du service */
.service-info h3 {
    margin: 0;
    font-size: 50px;
    color: #f8f9fa;
}

/* Description */
.service-info p {
    margin: 0;
    font-size: 15px;
    line-height: 1.4;
    color: #e0e0e0;
}

/* Boutons Modifier / Supprimer */
.card-buttons {
    position: absolute;
    top: 15px;
    right: 15px;
    display: flex;
    gap: 10px;
    z-index: 3;
}
.card-buttons a {
    padding: 6px 12px;
    background: rgba(255,255,255,0.85);
    color: #06518e;
    border-radius: 6px;
    font-size: 14px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s ease;
}
.card-buttons a:hover {
    background: #e69720;
    color:white;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
    .service-header {
        flex-direction: column;
        text-align: center;
    }
    .service-info p {
        text-align: center;
    }
}


</style>
</head>
<body>

<h1>Nos Services </h1>
 <div class="card-buttons"> 
        <a href="index.php">Retour </a> 
    </div> 


                                    <?php 
                     
                    $stmt_recup = $bdd->prepare("SELECT * FROM services"); 
                    $stmt_recup->execute(); 
             
                    $stock = $stmt_recup->fetchAll(); 
             
                    if(!empty($stock)){ 
                     
                    foreach($stock as $Donne_stock ){
                    $bg=$Donne_stock['image_bg'] 
         
                        ?> 
                             <div class="service-card" style="background-image: url('uploads/services/<?= $bg ?>');"> 
    <div class="service-overlay"></div> 

    <!-- Boutons Modifier / Supprimer --> 
    <div class="card-buttons"> 
        <a href="ajout_services.html?id=<?= ($Donne_stock['id']) ?>">ajouter</a> 
        <a href="edit_services.php?id=<?= ($Donne_stock['id']) ?>">Modifier</a> 
        <a href="delete_services.php?id=<?= ($Donne_stock['id']) ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce service ?');">Supprimer</a>
    </div> 

    <div class="service-content"> 
        <div class="service-header">
            <!-- Logo (icon) -->
            <div class="service-icon">
                <?= ($Donne_stock['icon']) ?>
            </div>

            <!-- Nom du service -->
            <h3><?= htmlspecialchars($Donne_stock['nom_service']) ?></h3>
        </div>

        <!-- Description -->
        <p><?= htmlspecialchars($Donne_stock['description']) ?></p> 
    </div> 
</div>

                    </div> 
                    <?php  
 
                    } 
         
                }else{ 
                    echo "Aucun service"; 
                } 
 
 
 
                 ?> 
</div>
<?php
    require('utiles/footer.php');
  ?>
</body>
</html>
