<?php

  session_start();
  require('../../conecfile/bdd.php');

  // Sécurisation
  $matiere = isset($_GET['m']) ? urldecode(trim($_GET['m'])) : '';
  $classe = $_SESSION['classe'] ?? 1;
  $parPage = 4;
  $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
  $offset = ($page - 1) * $parPage;

  // select classe id
  $stmt_classe = $bdd->prepare("SELECT id_classes FROM classes WHERE niveau = ?");
  $stmt_classe->execute([$classe]);
  $classe_id = $stmt_classe->fetch();

  $classe_found = $classe_id['id_classes'];

  // Si aucune matière
  if (empty($matiere)) {
    echo '<div class="alert alert-warning">Aucune matière sélectionnée.</div><!--SPLIT-->';
    exit;
  }

  // Compter les cours
  $countStmt = $bdd->prepare("SELECT COUNT(*) FROM les_cours WHERE matiere = ? AND classe_id = ?");
  $countStmt->execute([$matiere, $classe_found]);
  $totalCours = $countStmt->fetchColumn();
  $totalPages = ceil($totalCours / $parPage);

  // Récupérer les cours
  $stmt = $bdd->prepare("SELECT * FROM les_cours WHERE matiere = ? AND classe_id = ? LIMIT ? OFFSET ?");
  $stmt->bindValue(1, $matiere, PDO::PARAM_STR);
  $stmt->bindValue(2, $classe_found, PDO::PARAM_STR);
  $stmt->bindValue(3, $parPage, PDO::PARAM_INT);
  $stmt->bindValue(4, $offset, PDO::PARAM_INT);
  $stmt->execute();
  $cours = $stmt->fetchAll();

  // Bloc des cours
  ob_start();

?>

<div class="row">
  <?php foreach ($cours as $c): ?>
    <div class="skill-form col-lg-6" data-aos="fade-up" data-aos-delay="200">
      <a href="etude.php?c=<?= htmlspecialchars($c['slug']) ?>" class="carte">
        <div class="cartier">
          <div class="pe_desc">
            <h5><?= htmlspecialchars($c['titre']) ?></h5>
            <p><span><?= htmlspecialchars($c['matiere']) ?></span></p>
          </div>
        </div>
        <div class="skill-item skills-animation">
          <div class="d-flex justify-content-between align-items-center">
            <h4>Ma progression</h4>
            <span class="skill-percentage">70%</span>
          </div>
          <div class="progress">
            <div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>
<?php
$coursHtml = ob_get_clean();

// Bloc de pagination
ob_start();
if ($totalPages > 1): ?>
<ul class="pagination justify-content-center mt-4">
  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
      <a class="page-link" href="#" data-page="<?= $i ?>"><?= $i ?></a>
    </li>
  <?php endfor; ?>
</ul>
<?php endif;
$paginationHtml = ob_get_clean();

echo $coursHtml . '<!--SPLIT-->' . $paginationHtml;
