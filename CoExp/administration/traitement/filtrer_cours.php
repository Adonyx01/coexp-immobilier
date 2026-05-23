<?php
    session_start();
    require('../../conecfile/bdd.php');

    $classe = $_SESSION['classe'] ?? 1;
    $matiere = $_POST['matiere'] ?? '';

    $sql = "SELECT * FROM les_cours
            WHERE classe_id = ? AND TRIM(SUBSTRING_INDEX(matiere, '>', 1)) = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$classe, $matiere]);
    $cours = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<div class="row">
    <?php foreach ($cours as $c): ?>
        <div class="col-lg-6 aos-init aos-animate" data-aos="fade-left" data-aos-delay="400">
            <a href="cours.php?c=<?= htmlspecialchars($c['slug']) ?>" class="program-item">
                <div class="item-content">
                    <h4><?= htmlspecialchars($c['titre']) ?></h4>
                    <div class="meta-info"><span><?= htmlspecialchars($c['matiere']) ?></span></div>
                </div>
                <div class="item-arrow"><i class="bi bi-arrow-right"></i></div>
            </a>
        </div>
    <?php endforeach; ?>
</div>