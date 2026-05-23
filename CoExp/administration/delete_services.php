<?php
$conn = new mysqli("localhost", "root", "", "exprocons");
if ($conn->connect_error) die("Erreur connexion: " . $conn->connect_error);

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("DELETE FROM services WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: services.php");
exit;
