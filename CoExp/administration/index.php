<?php

  require('utiles/head.php');

?>

<body class="index-page">

  <?php
    require('utiles/rideau.php');
  ?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Cabinet Consulting Expro</h1>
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