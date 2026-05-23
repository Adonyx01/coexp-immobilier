<?php
  require('utiles/head.php');
?>

<body class="appointment-page">

  <?php
    require('utiles/header.php');
  ?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Accueil</a></li>
            <li class="breadcrumb-item active current">Rendez-vous</li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1>Prendre rendez-vous</h1>
        <p>Planifiez une consultation avec nos experts en quelques clics.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- Appointmnet Section -->
    <section id="appointmnet" class="appointmnet section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <!-- Appointment Info -->
          <div class="col-lg-6">
            <div class="appointment-info">
              <h3>Simple et rapide</h3>
              <p class="mb-4">
                Nous mettons à votre disposition un système de prise de rendez-vous
                en ligne pour vous
                offrir plus de flexibilité et vous éviter les files d’attente.
              </p>

              <div class="info-items">

                <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="200">
                  <div class="icon-wrapper me-3">
                    <i class="bi bi-person"></i>
                  </div>
                  <div>
                    <h5>Remplir vos informations</h5>
                    <p class="mb-0">
                      Fournissez vos informations personnelles et sélectionnez le service souhaité.
                    </p>
                  </div>
                </div><!-- End Info Item -->

                <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="250">
                  <div class="icon-wrapper me-3">
                    <i class="bi bi-calendar-check"></i>
                  </div>
                  <div>
                    <h5>Choisir la date</h5>
                    <p class="mb-0">
                      Sélectionnez la date et le créneau horaire qui vous conviennent.
                    </p>
                  </div>
                </div><!-- End Info Item -->

                <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="300">
                  <div class="icon-wrapper me-3">
                    <i class="bi bi-check-circle"></i>
                  </div>
                  <div>
                    <h5>Confirmation</h5>
                    <p class="mb-0">
                      Recevez la confirmation de votre rendez-vous par e-mail, avec les détails nécessaires.
                    </p>
                  </div>
                </div><!-- End Info Item -->

                <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="300">
                  <div class="icon-wrapper me-3">
                    <i class="bi bi-building-down"></i>
                  </div>
                  <div>
                    <h5>Rendez-vous au cabinet</h5>
                    <p class="mb-0">
                      Enfin, présentez-vous au cabinet Consulting Expro à la date et l’heure prévues.
                    </p>
                  </div>
                </div><!-- End Info Item -->

              </div>

            </div>
          </div><!-- End Appointment Info -->

          <!-- Appointment Form -->
          <div class="col-lg-6">
            <div class="appointment-form-wrapper" data-aos="fade-up" data-aos-delay="200">
              <form action="forms/appointment.php" method="post" class="appointment-form php-email-form">
                <div class="row gy-3">

                  <div class="col-md-6">
                    <input type="text" name="name" class="form-control" placeholder="Nom complet" required="">
                  </div>

                  <div class="col-md-6">
                    <input type="email" name="email" class="form-control" placeholder="Votre Email" required="">
                  </div>

                  <div class="col-md-6">
                    <input type="tel" name="phone" class="form-control" placeholder="Votre numéro de téléphone" required="">
                  </div>

                  <div class="col-md-6">
                    <select name="department" class="form-select" required="">
                      <option value="">Objet du rendez-vous</option>
                      <option value="consultation juridique">consultation juridique</option>
                      <option value="assurance">assurance</option>
                      <option value="formation">formation</option>
                      <option value="suivi de projet">suivi de projet</option>
                      <option value="gestion d’entreprise">gestion d’entreprise</option>
                      
                    </select>
                  </div>

                  <div class="col-md-6">
                    <input type="date" name="date" class="form-control" required="">
                  </div>

                  <div class="col-md-6">
                    <select name="doctor" class="form-select" required="">
                      <option value="">Créneaux horaires disponibles</option>
                      <option value="10 heures">10 heures</option>
                      <option value="11 heures">11 heures</option>
                      <option value="12 heures">12 heures</option>
                      <option value="13 heures">13 heures</option>
                      <option value="14 heures">14 heures</option>
                    </select>
                  </div>

                  <div class="col-12">
                    <textarea class="form-control" name="message" rows="5" placeholder="Vous pouvez ajouter les détails de votre visite ici (optionel)"></textarea>
                  </div>

                  <div class="col-12">
                    <div class="loading">Loading</div>
                    <div class="error-message"></div>
                    <div class="sent-message">Your appointment request has been sent successfully. We will contact you shortly!</div>

                    <button type="submit" class="btn btn-appointment w-100">
                      <i class="bi bi-calendar-plus me-2"></i>Réserver maintenant
                    </button>
                  </div>

                </div>
              </form>
            </div>
          </div><!-- End Appointment Form -->

        </div>

      </div>

    </section><!-- /Appointmnet Section -->

    <section id="emergency-info" class="emergency-info rendez section">
      
      <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-8 col-md-10 mx-auto">

            <!-- Emergency Alert Banner -->
            <div class="emergency-alert aos-init aos-animate" data-aos="zoom-in" data-aos-delay="100">
              <div class="alert-icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
              </div>
              <div class="alert-content">
                <h3>Pour une urgence</h3>
                <p>
                  Notre équipe est disponible 24h/24 et 7j/7 pour répondre à
                  toutes vos urgences. N’hésitez pas à nous
                  contacter immédiatement pour toute assistance urgente.
                </p>
              </div>
              <div class="alert-action">
                <a href="tel:911" class="btn btn-emergency">
                  <i class="bi bi-telephone-fill"></i>
                  241 77692484
                </a>
              </div>
            </div>
            <!-- End Emergency Alert -->

          </div>
        </div>

      </div>

    </section>

  </main>

  <?php
    require('utiles/footer.php');
  ?>

</body>

</html>