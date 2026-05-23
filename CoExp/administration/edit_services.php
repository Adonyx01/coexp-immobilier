<?php
$conn = new mysqli("localhost", "root", "", "exprocons");
if ($conn->connect_error) die("Erreur connexion: " . $conn->connect_error);

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();
if (!$service) die("Service introuvable !");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Service</title>
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* ===============================
       Styles spécifiques au formulaire
       =============================== */
    :root {
      --background-color: #f2f2f2; 
      --default-color: #2c2d31; 
      --heading-color: #06518e; 
      --accent-color: #e69720; 
      --surface-color: #ffffff; 
      --contrast-color: #ffffff; 
    }

    body {
        font-family: Arial, sans-serif;
        background: var(--background-color);
        color: var(--default-color);
        margin: 0;
        padding: 0;
    }

    .container-form {
        max-width: 600px;
        margin: 50px auto;
        background: var(--surface-color);
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0px 6px 16px rgba(0,0,0,0.08);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: var(--heading-color);
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
        color: var(--heading-color);
    }

    input[type="text"], 
    textarea, 
    input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background: #fff;
        color: var(--default-color);
        font-size: 15px;
    }

    input[type="text"]:focus, 
    textarea:focus, 
    input[type="file"]:focus {
        outline: none;
        border-color: var(--accent-color);
        box-shadow: 0 0 5px var(--accent-color);
    }

    .btn-submit {
        background: var(--accent-color);
        color: var(--contrast-color);
        border: none;
        padding: 12px;
        border-radius: 6px;
        cursor: pointer;
        width: 100%;
        font-size: 16px;
        font-weight: bold;
        transition: background 0.3s;
    }

    .btn-submit:hover {
        background: #c87f15; /* accent-color plus foncé */
    }

    .alert {
        padding: 12px;
        margin-bottom: 20px;
        background: #fff7e6;
        border: 1px solid var(--accent-color);
        color: var(--accent-color);
        border-radius: 6px;
        font-size: 14px;
    }
  </style>
</head>

<body>
  <div class="container-form">
    <h2>Modifier le service</h2>
      <div style="margin-bottom: 20px; text-align: center;">
    <button type="button" onclick="history.back()" 
            style="background:#ccc; color:#000; border:none; padding:10px 20px; border-radius:6px; cursor:pointer;">
      🔙 Retour
    </button>
  </div>


    <form action="update_service.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $service['id'] ?>">

      <div class="form-group">
        <label>Nom du service</label>
        <input type="text" name="nom_service" value="<?= htmlspecialchars($service['nom_service'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4" required><?= htmlspecialchars($service['description'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label>Image de fond (laisser vide si inchangé)</label>
        <input type="file" name="image_bg">
      </div>

       <div class="form-group">
        <label> icone de service<i class="bi bi-person-fill"></i>
        </label>
        <input type="text" name="icone">
            </div>

      <button type="submit" class="btn-submit">💾 Enregistrer</button>
    </form>
  </div>
</body>
</html>
