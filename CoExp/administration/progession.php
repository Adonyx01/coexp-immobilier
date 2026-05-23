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
        <h1 class="mb-2 mb-lg-0">Rapport des résultats</h1>
      </div>
    </div>
    <!-- End Page Title -->

    <section class="section skills">

      <div class="container">
        
        <div class="row">

          <div class="col-lg-4 col-md-4">

            <!-- Recent Activity -->
            <div class="carte">

              <div class="skills-category" data-aos="fade-up" data-aos-delay="300">

                <div class="skills-animation">

                  <div class="skill-item">
                    <div class="d-flex justify-content-between align-items-center">
                      <h4>Mathématiques</h4>
                      <span class="skill-percentage">75%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>

                </div>

              </div>

            </div>
            <!-- End Recent Activity -->

          </div>

          <div class="col-lg-4 col-md-4">

            <!-- Recent Activity -->
            <div class="carte">

              <div class="skills-category" data-aos="fade-up" data-aos-delay="300">

                <div class="skills-animation">

                  <div class="skill-item">
                    <div class="d-flex justify-content-between align-items-center">
                      <h4>Mathématiques</h4>
                      <span class="skill-percentage">75%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>

                </div>

              </div>

            </div>
            <!-- End Recent Activity -->

          </div>

          <div class="col-lg-4 col-md-4">

            <!-- Recent Activity -->
            <div class="carte">

              <div class="skills-category" data-aos="fade-up" data-aos-delay="300">

                <div class="skills-animation">

                  <div class="skill-item">
                    <div class="d-flex justify-content-between align-items-center">
                      <h4>Mathématiques</h4>
                      <span class="skill-percentage">75%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>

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