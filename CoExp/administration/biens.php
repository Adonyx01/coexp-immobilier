<?php
// biens.php

// --- Connexion à la base de données ---
$host = "localhost";
$user = "root";   // Mets ton utilisateur MySQL
$pass = "";       // Mets ton mot de passe MySQL
$db   = "consulting_db";  // Nom de ta base

$conn = new mysqli($host, $user, $pass, $db);

// Vérifie la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// --- Traitement du formulaire ---
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom          = $conn->real_escape_string($_POST['nom']);
    $description  = $conn->real_escape_string($_POST['description']);
    $localisation = $conn->real_escape_string($_POST['localisation']);
    $prix         = $conn->real_escape_string($_POST['prix']);

    // Upload de l'image
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "assets/img/"; // Dossier des images
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $image = basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $image;

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $message = "❌ Erreur lors du téléchargement de l'image.";
        }
    }

    // Insertion dans la table
    if ($message === "") {
        $sql = "INSERT INTO biens (nom, description, localisation, prix, image) 
                VALUES ('$nom', '$description', '$localisation', '$prix', '$image')";

        if ($conn->query($sql) === TRUE) {
            $message = "✅ Bien ajouté avec succès !";
        } else {
            $message = "❌ Erreur : " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Bien</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4fa;
            padding: 40px;
        }
        .form-container {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 6px 15px rgba(0,0,0,0.15);
            width: 420px;
            margin: auto;
            border-top: 6px solid #1e3c72; /* Bleu profond */
        }
        h2 {
            text-align: center;
            color: #1e3c72; /* Bleu */
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
            color: #1e3c72;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
            transition: 0.3s;
        }
        input:focus, textarea:focus {
            border-color: #d4af37; /* Doré */
            outline: none;
            box-shadow: 0px 0px 5px rgba(212,175,55,0.6);
        }
        button {
            background: #1e3c72; /* Bleu */
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 6px;
            margin-top: 18px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }
        button:hover {
            background: #d4af37; /* Doré */
            color: #1e3c72;
        }
        .message {
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
            color: #1e3c72;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Ajouter un Bien</h2>
        <div class="card-buttons"> 
    <a href="index.php" style="display:inline-block; padding:8px 16px; background:#3498db; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">Retour</a> 
</div>

        <?php if($message) echo "<p class='message'>$message</p>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <label for="nom">Nom du bien</label>
            <input type="text" name="nom" required>

            <label for="description">Description</label>
            <textarea name="description" required></textarea>

            <label for="localisation">Localisation</label>
            <input type="text" name="localisation" required>

            <label for="prix">Prix</label>
            <input type="number" name="prix" required>

            <label for="image">Image</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit">Ajouter</button>
        </form>
    </div>
</body>
</html>
