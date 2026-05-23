<?php
session_start();
require('../conecfile/bdd.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des champs du formulaire
    $login = htmlspecialchars(trim($_POST['identifiant'] ?? '')); // peut être email ou identifiant
    $motDePasse = $_POST['securite'] ?? '';

    // Vérification des champs vides
    if (empty($login) || empty($motDePasse)) {
        echo json_encode([
            'success' => false,
            'errors' => ['Tous les champs sont obligatoires.']
        ]);
        exit();
    }
 
    $stmt = $bdd->prepare("SELECT * FROM personnels WHERE identifiants = ?");
    $stmt->execute([$login]);
    

    if ($stmt->rowCount() === 0) {
        echo json_encode([
            'success' => false,
            'errors' => ['Identifiant ou mot de passe incorrect.']
        ]);
        exit();
    }

    $user = $stmt->fetch();

    // Vérification du mot de passe
    if (!password_verify($motDePasse, $user['mo_passe'])) {
        echo json_encode([
            'success' => false,
            'errors' => ['Identifiant ou mot de passe incorrect.']
        ]);
        exit();
    }

    // Connexion réussie → création de session
    $_SESSION['user_id'] = $user['identifiants'];

    $redirect_url = 'administration/?u=' . $_SESSION['user_id'];

    echo json_encode([
        'success' => true,
        'message' => 'Bienvenue ' . htmlspecialchars($user['nom']) . '.',
        'redirect_url' => $redirect_url,
        'identifiant' => $user['identifiants']
    ]);
    exit();

} else {
    echo json_encode([
        'success' => false,
        'errors' => ['Méthode non autorisée.']
    ]);
    exit();
}

?>
