<?php
$conn = new mysqli("localhost", "root", "", "exprocons");
if ($conn->connect_error) die("Erreur connexion: " . $conn->connect_error);

$id = $_POST['id'];
$nom = $_POST['nom_service'];
$desc = $_POST['description'];

$img = $_FILES['image_bg']['name'];
$icon = $_FILES['icon']['name'];

if ($img) {
    $imgPath = time() . "_" . $img;
    move_uploaded_file($_FILES['image_bg']['tmp_name'], "uploads/services/$imgPath");
    $conn->query("UPDATE services SET image_bg='$imgPath' WHERE id=$id");
}

if ($icon) {
    $iconPath = time() . "_" . $icon;
    move_uploaded_file($_FILES['icon']['tmp_name'], "uploads/services/$iconPath");
    $conn->query("UPDATE services SET icon='$iconPath' WHERE id=$id");
}

$stmt = $conn->prepare("UPDATE services SET nom_service=?, description=? WHERE id=?");
$stmt->bind_param("ssi", $nom, $desc, $id);
$stmt->execute();

header("Location: services.php");
exit;
