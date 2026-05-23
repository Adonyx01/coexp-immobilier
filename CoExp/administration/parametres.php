<?php

  require('utiles/head.php');

  $classe = $_SESSION['classe'];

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
        <h1 class="mb-2 mb-lg-0">Données du compte</h1>
      </div>
    </div>
    <!-- End Page Title -->

    <section id="tabs" class="tabs section skills">

      <div class="container">

        <div class="row">

          <div class="col-lg-8 skills">

            <ul class="nav nav-tabs row d-flex aos-init aos-animate" data-aos="fade-up" data-aos-delay="100" role="tablist">

              <li class="nav-item col-4" role="presentation">
                <a class="nav-link show active" data-bs-toggle="tab" data-bs-target="#tabs-tab-1" aria-selected="true" role="tab">
                  <i class="bi bi-person-circle"></i>
                  <h4 class="d-none d-lg-block">Informations</h4>
                </a>
              </li>

              <li class="nav-item col-4" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tabs-tab-2" aria-selected="false" role="tab" tabindex="-1">
                  <i class="bi bi-backpack2"></i>
                  <h4 class="d-none d-lg-block">Programme</h4>
                </a>
              </li>

              <li class="nav-item col-4" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tabs-tab-3" aria-selected="false" role="tab" tabindex="-1">
                  <i class="bi bi-pencil-square"></i>
                  <h4 class="d-none d-lg-block">Modifications</h4>
                </a>
              </li>

            </ul><!-- End Tab Nav -->

            <div class="tab-content aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">

              <div class="tab-pane fade active show" id="tabs-tab-1" role="tabpanel">
                
                <div class="row g-3" data-aos="fade-up" data-aos-delay="100">
                  
                  <h3>Données du compte</h3>

                  <div class="col-lg-4 col-md-4 course-categories">

                    <div class="categorofill">
                      <span><i class="bi-door-open"></i></span>
                      <h3>Niveau</h3>
                      <p>2 <sup>eme</sup> année</p>
                    </div>

                  </div>

                  <div class="col-lg-4 col-md-4 course-categories">

                    <div class="categorofill">
                      <span><i class="bi bi-person-standing"></i></span>
                      <h3>Genre</h3>
                      <p>homme</p>
                    </div>

                  </div>

                  <div class="col-lg-4 col-md-4 course-categories">

                    <div class="categorofill">
                      <span><i class="bi bi-calendar-week"></i></span>
                      <h3>Âge</h3>
                      <p>7 ans</p>
                    </div>

                  </div>

                  <div class="col-lg-12 course-categories">

                    <div class="identite row g-4">

                      <div class="col-lg-6 col-md-6">

                        <div class="categorofill statik">
                          <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="0" class="purecounter">232</span>
                          <p>Total de connexions</p>
                        </div>

                      </div>

                      <div class="col-lg-6 col-md-6">

                        <div class="categorofill statik">
                        
                          <span>SOND1561</span>
                          <p>ID personnel</p>

                        </div>

                      </div>

                      <div class="col-lg-6 col-md-6">

                        <div class="categorofill statik">
                        
                          <span>21</span>
                          <p>Leçons</p>

                        </div>

                      </div>

                      <div class="col-lg-6 col-md-6">

                        <div class="categorofill statik">
                        
                          <span>255</span>
                          <p>Points obtenus</p>

                        </div>

                      </div>

                    </div>

                  </div>
                  
                </div>

              </div>
              <!-- End Tab Content Item -->

              <div class="tab-pane fade" id="tabs-tab-2" role="tabpanel">
                
                <!-- Website Traffic -->
                <div class="carte">
        
                  <h3>Matières au Programme</h3>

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
                          <div class="col-xl-4 col-md-4 aos-init" data-aos="zoom-in" data-aos-delay="'.$delay.'">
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
              
              </div><!-- End Tab Content Item -->

              <div class="tab-pane fade" id="tabs-tab-3" role="tabpanel">
                <div class="row">
                  <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                    <h3>Voluptatibus commodi ut accusamus ea repudiandae ut autem dolor ut assumenda</h3>
                    <p>
                      Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
                      velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
                      culpa qui officia deserunt mollit anim id est laborum
                    </p>
                    <ul>
                      <li><i class="bi bi-check2-all"></i> <span>Ullamco laboris nisi ut aliquip ex ea commodo consequat.</span></li>
                      <li><i class="bi bi-check2-all"></i> <span>Duis aute irure dolor in reprehenderit in voluptate velit.</span></li>
                      <li><i class="bi bi-check2-all"></i> <span>Provident mollitia neque rerum asperiores dolores quos qui a. Ipsum neque dolor voluptate nisi sed.</span></li>
                    </ul>
                    <p class="fst-italic">
                      Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                      magna aliqua.
                    </p>
                  </div>
                  <div class="col-lg-6 order-1 order-lg-2 text-center">
                    <img src="assets/img/working-3.jpg" alt="" class="img-fluid">
                  </div>
                </div>
              </div><!-- End Tab Content Item -->

            </div>
          
          </div>

          <!-- End Right side columns -->

          <div class="col-lg-4">

            <!-- Recent Activity -->
            <div class="carte">

              <div class="skills-category" data-aos="fade-up" data-aos-delay="200">

                <div class="maphoto">
                  <div class="contenu">
                    <img src="../media/9blle.jpg" alt="">
                  </div>
                  <p>*Photo de profil par défaut</p>
                </div>

                <div class="personel resume-item">

                  <h5>A propos de l'élève</h5>

                  <ul>

                    <li>ONDO ESSONO</li>
                    <li>Sei Orel</li>


                  </ul>

                </div>

                <div class="personel resume-item">

                  <h5>A propos du tuteur</h5>

                  <ul>

                    <li>ONDO ESSONO</li>
                    <li>Sei Orel</li>
                    

                  </ul>

                </div>

              </div>

            </div>
            <!-- End Recent Activity -->

          </div>

        </div>

      </div>

      

    </section>

    

  </main>

  <?php
    require('utiles/pied.php');
  ?>

</body>

</html>