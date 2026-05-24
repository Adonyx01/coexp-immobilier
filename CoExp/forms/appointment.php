<?php
// ================== ERREURS POUR DEBUG ==================
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ================== BDD ==================
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "consulting_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    echo "error";
    exit;
}

// ================== RÉCUPÉRATION FORM ==================
$name       = $_POST['name'] ?? '';
$email      = $_POST['email'] ?? '';
$phone      = $_POST['phone'] ?? '';
$department = $_POST['department'] ?? '';
$date       = $_POST['date'] ?? '';
$time       = $_POST['doctor'] ?? '';
$message    = $_POST['message'] ?? '';

// ================== INSERTION EN BDD ==================
$stmt = $conn->prepare("INSERT INTO appointments 
    (name, email, phone, department, appointment_date, appointment_time, message) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $name, $email, $phone, $department, $date, $time, $message);

if (!$stmt->execute()) {
    echo "error";
    exit;
}

$stmt->close();
$conn->close();

// ================== ENVOI EMAIL AVEC PHPMailer ==================
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';


$mail = new PHPMailer(true);

try {
    // Config SMTP Gmail
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'votre_email@gmail.com';         // ton compte Gmail
    $mail->Password   = 'votre_mot_de_passe_application'; // mot de passe d'application Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Destinataires
    $mail->setFrom('noreply@consulting-expro.com', 'Consulting Expro');
    $mail->addAddress($email, $name);              // client
    $mail->addBCC('votre_email@gmail.com');          // admin

    // Contenu du mail
    $mail->isHTML(false);
    $mail->Subject = 'Confirmation de votre rendez-vous';
    $mail->Body    = "
Bonjour $name,

Votre rendez-vous a bien été enregistré.
Détails :
- Objet : $department
- Date : $date
- Heure : $time

Merci de votre confiance.

Cordialement,
Consulting Expro
    ";

    $mail->send();
    echo "success";
} catch (Exception $e) {
    // si erreur
    echo "error";
}
?>
