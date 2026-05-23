<?php

  require('utiles/head.php');

  $classe = $_SESSION['classe'];
  $eleveID = $_SESSION['user_id'];

  // select classe id
  $stmt_classe = $bdd->prepare("SELECT id_classes FROM classes WHERE niveau = ?");
  $stmt_classe->execute([$classe]);
  $classe_id = $stmt_classe->fetch();

  $classe_found = $classe_id['id_classes'];

?>

<body class="index-page">

  <?php
    require('utiles/rideau.php');
  ?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Mon programme</h1>
      </div>
    </div>
    <!-- End Page Title -->

    <section class="section skills">

      <div class="container">
        
        <div class="row">

          <!-- Left side columns -->
          <div class="col-lg-12 skills">

            <div class="row">

              <!-- Website Traffic -->
              <div class="carte">
      
                <div id="course-categories" class="container course-categories">

                  <div class="row g-4 course-categories">

                    <?php

                      $sql = "SELECT *, COUNT(*) AS total
                      FROM les_cours WHERE classe_id = ?
                      GROUP BY matiere
                      ORDER BY matiere ASC";
                      $stmt = $bdd->prepare($sql);
                      $stmt->execute([$classe_found]);
                      $matieres = $stmt->fetchAll();

                      // Association matière => classe CSS

                      $styles = [

                        'Etude du milieu'      => 'category-edm',
                        'Mathématiques'        => 'category-maths',
                        'Français'             => 'category-français',
                        'Histoire'             => 'category-histoire',
                        'Géographie'           => 'category-geo',
                        'Citoyenneté'          => 'category-civics',
                        'Biologie'             => 'category-bio',
                        'Sciences-Physiques'   => 'category-physics',
                        'Technologie'          => 'category-tech',
                        'TIC'                  => 'category-tic',

                      ];

                      $delay = 100;

                      foreach ($matieres as $matiere) {
                        $nomMatiere = ($matiere['matiere']);
                        $totalCours = $matiere['total'];
                        $cssClass = $styles[$nomMatiere] ?? 'category-default';

                        echo '
                        <div class="col-lg-4 col-md-4 aos-init" data-aos="zoom-in" data-aos-delay="'.$delay.'">
                          <a href="cours.php?m='.($nomMatiere).'" class="category-card '.$cssClass.'">
                            <div class="category-icon">
                              <i class="bi bi-journal-richtext"></i>
                            </div>
                            <h5>'.($nomMatiere).'</h5>
                            <span class="course-count">'.$totalCours.' '.($totalCours > 1 ? 'Leçons' : 'Leçon').'</span>
                          </a>
                        </div>';
                        $delay += 50;
                      }

                    ?>

                  </div>

                </div>

              </div>
              <!-- End Website Traffic -->

              <script>

                document.addEventListener('DOMContentLoaded', function () {
                  function loadCours(page = 1) {
                    fetch('traitement/load-cours.php?page=' + page)
                      .then(response => response.text())
                      .then(data => {
                        const [coursHtml, paginationHtml] = data.split('<!--SPLIT-->');
                        document.getElementById('cours-container').innerHTML = coursHtml;
                        document.getElementById('pagination').innerHTML = paginationHtml;

                        // Re-binder les nouveaux liens de pagination
                        document.querySelectorAll('#pagination a').forEach(link => {
                          link.addEventListener('click', function (e) {
                            e.preventDefault();
                            const page = this.dataset.page;
                            loadCours(page);
                          });
                        });
                      });
                  }

                  // Charger la première page au départ
                  loadCours();
                });

              </script>

            </div>
           
          </div>
          <!-- End Right side columns -->

        </div>
      
      </div>

    </section>

  </main>

  <?php
    require('utiles/pied.php');
  ?>

</body>

</html>