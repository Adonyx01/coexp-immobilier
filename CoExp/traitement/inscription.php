<?php
    require('../conecfile/bdd.php');
    require '../assets/vendor/PHPMailer/src/PHPMailer.php';
    require '../assets/vendor/PHPMailer/src/SMTP.php';
    require '../assets/vendor/PHPMailer/src/Exception.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    header('Content-Type: application/json');

    try {
        $pdo = $bdd;
    } catch (\PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur de connexion DB']);
        exit;
    }

    function clean($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
        exit;
    }

    try {
        
        // Champs
        $nom = clean($_POST['nom'] ?? '');
        $mail = filter_var($_POST['mail'] ?? '', FILTER_VALIDATE_EMAIL);
        $genre = clean($_POST['genre'] ?? '');
        $recherche = clean($_POST['recherche'] ?? '');
        $nationalite = clean($_POST['nationalite'] ?? '');
        $securite = $_POST['securite'] ?? '';
        $jour = (int)($_POST['jour'] ?? 0);
        $mois = (int)($_POST['mois'] ?? 0);
        $annee = (int)($_POST['annee'] ?? 0);
        $profession = clean($_POST['profession'] ?? '');
        $statut_relationnel = clean($_POST['statut_relationnel'] ?? '');
        $adresse = clean($_POST['adresse'] ?? '');
        $transactionNumber = clean($_POST['transactionNumber'] ?? '');
        $operator = clean($_POST['operator'] ?? '');

        // Validation
        $errors = [];
        if (!$nom) $errors[] = "Nom requis";
        if (!$mail) $errors[] = "Email invalide";
        if (!$genre) $errors[] = "Sexe requis";
        if (!$securite) $errors[] = "Mot de passe requis";
        if (!$jour || !$mois || !$annee) $errors[] = "Date de naissance invalide";
        if ($errors) throw new Exception(implode(', ', $errors));

        // Vérifier doublons
        $stmt_mail = $pdo->prepare("SELECT id FROM rg_inscriptions WHERE nom = :nom AND mail = :mail LIMIT 1");
        $stmt_mail->execute([':nom' => $nom, ':mail' => $mail]);
        if ($stmt_mail->fetch()) {
            echo json_encode(['success' => false, 'message' => "Nom et email déjà pris"]);
            exit;
        }

        // Générer identifiant unique
        $prefix = strtoupper(substr($nom, 0, 3));
        $random = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 5);
        $identifiant = $prefix . $random;

        $stmt_check = $pdo->prepare("SELECT id FROM rg_inscriptions WHERE identifiant = :identifiant LIMIT 1");
        $stmt_check->execute([':identifiant' => $identifiant]);
        while ($stmt_check->fetch()) {
            $random = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 5);
            $identifiant = $prefix . $random;
            $stmt_check->execute([':identifiant' => $identifiant]);
        }

        // Hash mot de passe
        $passwordHash = password_hash($securite, PASSWORD_DEFAULT);

        // Upload photo
        $photoPath = null;
        if (!empty($_FILES['photo']['name'])) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $maxSize = 5 * 1024 * 1024; // 5MB
            $fileType = $_FILES['photo']['type'];
            $fileSize = $_FILES['photo']['size'];
            if (!in_array($fileType, $allowedTypes)) throw new Exception("Format d'image non autorisé");
            if ($fileSize > $maxSize) throw new Exception("Image trop volumineuse (>3MB)");

            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photoName = uniqid('photo_') . '.' . $ext;
            $uploadDir = __DIR__ . '/../IMGprofil/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $photoPath = $uploadDir . $photoName;
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath)) {
                throw new Exception("Erreur lors de l'upload de l'image");
            }
            $photoPath = 'IMGprofil/' . $photoName;
        }

        // Insertion DB
        $stmt = $pdo->prepare("INSERT INTO rg_inscriptions
            (nom, mail, identifiant, genre, recherche, nationalite, mot_de_passe, jour, mois, annee, profession, statut_relationnel, adresse, transaction_number, operator, photo)
            VALUES
            (:nom, :mail, :identifiant, :genre, :recherche, :nationalite, :mot_de_passe, :jour, :mois, :annee , :profession, :statut_relationnel, :adresse, :transaction_number, :operator, :photo)
        ");

        $stmt->execute([
            ':nom' => $nom,
            ':mail' => $mail,
            ':identifiant' => $identifiant,
            ':genre' => $genre,
            ':recherche' => $recherche,
            ':nationalite' => $nationalite,
            ':mot_de_passe' => $passwordHash,
            ':jour' => $jour,
            ':mois' => $mois,
            ':annee' => $annee,
            ':profession' => $profession,
            ':statut_relationnel' => $statut_relationnel,
            ':adresse' => $adresse,
            ':transaction_number' => $transactionNumber,
            ':operator' => $operator,
            ':photo' => $photoPath
        ]);

        // Envoyer mail avec PHPMailer
        

        $mailer = new PHPMailer(true);
        $mailer->CharSet = 'UTF-8'; 
        $mailer->isSMTP();
        $mailer->Host = 'votre_smtp_host';
        $mailer->SMTPAuth = true;
        $mailer->Username = 'votre_email@domaine.com';
        $mailer->Password = 'votre_mot_de_passe_smtp';
        $mailer->SMTPSecure = 'ssl';
        $mailer->Port = 465;

        $mailer->setFrom('votre_email@domaine.com', 'Rencontre Gabon');
        $mailer->addAddress($mail, $nom);
        $mailer->Subject = "Confirmation d'inscription";
        $mailer->Body = "Bonjour $nom,\n\nVotre identifiant unique est : $identifiant\nConservez-le pour vous connecter.";

        $mailer->send();

        echo json_encode(['success' => true, 'message' => 'Inscription réussie, identifiant envoyé par mail']);

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
?>

