<?php
  require('utiles/head.php');
?>

<body class="index-page">

  
  <?php
    require('utiles/header.php');
  ?>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div class="container-fluid p-0">

        <div class="hero-wrapper">

          <video autoplay="" muted="" loop="" playsinline="" class="video-background">
            <source src="media/111840x2160.mp4" type="video/mp4">
          </video>
          <div class="video-over"></div>

          <div class="hero-content">

            <div class="container">

              <div class="row">
                <div class="col-lg-7 col-md-10" data-aos="fade-right" data-aos-delay="100">
                  <div class="content-box">
                    <h1 data-aos="fade-up" data-aos-delay="200">Connectez-vous.</h1>
                    <p data-aos="fade-up" data-aos-delay="250">
                      Cabinet Consulting Expro — assistance juridique, conseil en assurance, formations
                      et accompagnement opérationnel pour entreprises et porteurs de projet.
                    </p>

                    <div class="cta-group" data-aos="fade-up" data-aos-delay="300">

                      <a href="appointment.html" class="btn btn-primary">Revenir à l'accueil</a>
                   
                    </div>

                    <div class="info-badges" data-aos="fade-up" data-aos-delay="350">
                      
                      <div class="badge-item">
                        <i class="bi bi-telephone-fill"></i>
                        <div class="badge-content">
                          <span>Appel direct</span>
                          <strong>+24177692484</strong>
                        </div>
                      </div>

                      <div class="badge-item">
                        <i class="bi bi-clock-fill"></i>
                        <div class="badge-content">
                          <span>Assistance</span>
                          <strong>Lun-Ven: 8H à 18H</strong>
                        </div>
                      </div>

                    </div>

                  </div>
                </div>

                <div class="col-lg-5" data-aos="zoom-out" data-aos-delay="200">
                  <div class="stats-card">

                    <form action="" id="login-form" class="form">

                      <div class="manto row">

                        <!-- Champ Email -->
                        <div class="col-md-12 sm">
                          <div class="form-input">
                            <input type="text" name="identifiant" id="email" autocomplete="off" required>
                            <label for="email" class="label">Identifiant</label>
                            <div class="icon"><i class="bi bi-person"></i></div>
                          </div>
                        </div>

                        <!-- Champ Mot de passe -->
                        <div class="col-md-12">
                          <div class="form-input">
                            <input type="password" name="securite" id="securite" autocomplete="none" required>
                            <label for="securite" class="label">Mot de passe</label>
                            <div class="icon"><i class="bi bi-shield-lock"></i></div>
                          </div>
                        </div>

                        <!-- Bouton -->
                        <div class="kob con">
                          <button type="submit">
                            <span class="btn-text">Connexion</span>
                            <div class="loading spinner-border spinner-border-sm" id="connect_Load" style="display:none;" role="status"></div>
                          </button>
                        </div>

                        <!-- Lien mot de passe oublié -->
                        <div class="col-md-12 fogot">
                          <a href="#" class="forgot">Mot de passe oublié ?</a>
                        </div>

                      </div>

                    </form>

                    <div id="alertes" class="alertes">
                      <p class="retour"></p>
                    </div>

                    <script>
                      const loginForm = document.getElementById('login-form');
                      const alertesDiv = document.getElementById('alertes');
                      const loader = document.getElementById('connect_Load');
                      const loginButton = document.querySelector('.con button');
                      const messageBox = alertesDiv.querySelector('.retour');

                      // Fonction pour afficher les alertes
                      function showAlert(message, type) {
                        messageBox.textContent = message;
                        alertesDiv.classList.remove('success', 'error');
                        alertesDiv.classList.add(type);
                        alertesDiv.style.display = 'flex';
                      }

                      // Gestionnaire de soumission
                      loginForm.addEventListener('submit', (e) => {
                        e.preventDefault(); 

                        const formData = new FormData(loginForm);

                        // Activer le loader et désactiver le bouton
                        loader.style.display = 'inline-block';
                        loginButton.disabled = true;

                        fetch('traitement/connexion.php', {
                          method: 'POST',
                          body: formData,
                        })
                        .then((response) => response.json())
                        .then((data) => {
                          loader.style.display = 'none';
                          loginButton.disabled = false;

                          if (data.success) {
                            showAlert(data.message, 'success');
                            setTimeout(() => {
                              window.location.href = data.redirect_url;
                            }, 1500);
                          } else {
                            showAlert(data.errors.join(", "), 'error');
                          }
                        })
                        .catch((error) => {
                          loader.style.display = 'none';
                          loginButton.disabled = false;
                          console.error('Erreur:', error);
                          showAlert("Une erreur est survenue. Veuillez réessayer.", 'error'); 
                        });
                      });

                    </script>

                  </div>
                </div>

              </div>

            </div>
          </div>
        </div>

      </div>

    </section>
    <!-- /Hero Section -->

  </main>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>


  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>