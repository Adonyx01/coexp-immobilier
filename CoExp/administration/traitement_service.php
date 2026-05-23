<?php
// connexion BDD
$conn = new mysqli("localhost", "root", "", "exprocons");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$message = "";

// traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_service = $_POST['nom_service'];
    $description = $_POST['description'];
    $date = date("Y-m-d");
    $heure = date("H:i:s");
    $icon=$_POST['icone'];
    // dossier uploads
    $upload_dir = "uploads/services/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Pour image de fond
    $image_bg = ""; // initialisation
    if (!empty($_FILES['image_bg']['name'])) {
        $image_bg = time() . "_" . basename($_FILES['image_bg']['name']);
        move_uploaded_file($_FILES['image_bg']['tmp_name'], $upload_dir . $image_bg);
    }

    
    // insertion BDD
    $stmt = $conn->prepare("INSERT INTO services (nom_service, description, image_bg, icon, date_creation, heure_creation) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nom_service, $description, $image_bg, $icon, $date, $heure);

    if ($stmt->execute()) {
        $message = "✅ Service ajouté avec succès !";
    } else {
        $message = "❌ Erreur : " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

// redirection avec message (GET)
header("Location: ajout_services.html?msg=" . urlencode($message));
exit();
?>
