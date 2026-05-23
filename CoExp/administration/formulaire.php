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
        <h1 class="mb-2 mb-lg-0">Formulaire de demande</h1>
      </div>
    </div>
    <!-- End Page Title -->

    <section id="tabs" class="tabs section skills">

      <div class="container">

        <div class="row">

          <div class="col-lg-8">

            <!-- Recent Activity -->
            <div class="carte form">

              <div class="skills-category" data-aos="fade-up" data-aos-delay="300">

                <form id="multiStepForm" action="traitement_demande.php" method="POST">

                  <!-- Barre de progression -->
                  <div class="progress mb-4">
                    <div class="progress-bar" role="progressbar" style="width: 25%;" id="progressBar"></div>
                  </div>

                  <!-- Étape 1 -->
                  <div class="step active">
                    <h3 class="mb-3">1. Informations générale</h3>

                    <div class="row g-3">

                      <div class="form-floating col-md-6">
                        <input type="text" class="form-control" id="nom" name="nom" placeholder="Nom du demandeur" required>
                        <label for="nom">Nom</label>
                      </div>

                      <div class="form-floating col-md-6">
                        <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Prénom du demandeur" required>
                        <label for="prenom">Prénom</label>
                      </div>

                      <div class="form-floating col-md-6">
                        <input type="tel" class="form-control" id="telephone" name="telephone" placeholder="Téléphone" required>
                        <label for="telephone">Téléphone</label>
                      </div>

                      <div class="form-floating col-md-6">
                        <input type="number" class="form-control" id="budget" name="budget" placeholder="Votre budget">
                        <label for="budget">Budget proposé (FCFA)</label>
                      </div>

                      <h4>Selectionnez l'horaire de travail</h4>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="matin" name="heure[]" value="Matin 9h à 11h" hidden>
                          <label for="matin" class="modern-checkbox">Matin 9h à 11 h</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="midi" name="heure[]" value="Midi 12h à 14h" hidden>
                          <label for="midi" class="modern-checkbox">Midi 12h à 14h</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="soir" name="heure[]" value="Soir 15h à 17h" hidden>
                          <label for="soir" class="modern-checkbox">Soir 15h à 17h</label>
                        </div>
                      </div>

                    </div>

                    <div class="mt-4 text-end">
                      <button type="button" class="btn btn-primary next">Suivant</button>
                    </div>
                    
                  </div>

                  <!-- Étape 2 -->
                  <div class="step">
                    
                    <h3 class="mb-3">2. Matières souhaitées</h3>
                    <h4 class="mb-3">Cochez la(les) matière(s) à réviser</h4>

                    <div class="modern-checkbox-group row g-3">

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="etude_milieu" name="matieres[]" value="Etude du milieu" hidden>
                          <label for="etude_milieu" class="modern-checkbox">Etude du milieu</label>
                        </div>
                      </div>
                      
                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="mathematiques" name="matieres[]" value="Mathématiques" hidden>
                          <label for="mathematiques" class="modern-checkbox">Mathématiques</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="francais" name="matieres[]" value="Français" hidden>
                          <label for="francais" class="modern-checkbox">Français</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="histoire" name="matieres[]" value="Histoire" hidden>
                          <label for="histoire" class="modern-checkbox">Histoire</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="geographie" name="matieres[]" value="Géographie" hidden>
                          <label for="geographie" class="modern-checkbox">Géographie</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="biologie" name="matieres[]" value="Biologie" hidden>
                          <label for="biologie" class="modern-checkbox">Biologie</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="sciences_physiques" name="matieres[]" value="Sciences-Physiques" hidden>
                          <label for="sciences_physiques" class="modern-checkbox">Sciences physiques</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="technologie" name="matieres[]" value="Technologie" hidden>
                          <label for="technologie" class="modern-checkbox">Technologie</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="tic" name="matieres[]" value="TIC" hidden>
                          <label for="tic" class="modern-checkbox">TIC</label>
                        </div>
                      </div>
                      
                    </div>

                    <div class="col-lg-12 d-flex justify-content-center">
                      <div class="contib">
                        <button type="button" class="btn btn-secondary prev">Précédent</button>
                        <button type="button" class="btn btn-primary next">Suivant</button>
                    
                      </div>
                    </div>

                  </div>

                  <!-- Étape 3 -->
                  <div class="step">
                    
                    <h3 class="mb-3">2. Jours de suivi</h3>
                    <h4 class="mb-3">Cochez le(les) jour(s) de travail</h4>

                    <div class="modern-checkbox-group row g-3">

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="lundi" name="jours[]" value="Lundi" hidden>
                          <label for="lundi" class="modern-checkbox">Lundi</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="mardi" name="jours[]" value="Mardi" hidden>
                          <label for="mardi" class="modern-checkbox">Mardi</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="mercredi" name="jours[]" value="Mercredi" hidden>
                          <label for="mercredi" class="modern-checkbox">Mercredi</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="jeudi" name="jours[]" value="Jeudi" hidden>
                          <label for="jeudi" class="modern-checkbox">Jeudi</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="vendredi" name="jours[]" value="Vendredi" hidden>
                          <label for="vendredi" class="modern-checkbox">Vendredi</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="samedi" name="jours[]" value="Samedi" hidden>
                          <label for="samedi" class="modern-checkbox">Samedi</label>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <div class="form-check">
                          <input type="checkbox" id="dimanche" name="jours[]" value="Dimanche" hidden>
                          <label for="dimanche" class="modern-checkbox">Dimanche</label>
                        </div>
                      </div>
                      
                    </div>

                    <div class="col-lg-12 d-flex justify-content-center">

                      <div class="contib">
                        
                        <button type="button" class="btn btn-secondary prev">Précédent</button>
                        <button type="button" class="btn btn-primary next">Suivant</button>
                    
                      </div>
                    </div>

                  </div>

                </form>

                <script>

                  const steps = document.querySelectorAll('.step');
                  const nextBtns = document.querySelectorAll('.next');
                  const prevBtns = document.querySelectorAll('.prev');
                  const progressBar = document.getElementById('progressBar');

                  let currentStep = 0;

                  function updateStep(step) {
                    steps.forEach((el, index) => {
                      el.classList.remove('active');
                      if (index === step) el.classList.add('active');
                    });
                    const percent = ((step + 1) / steps.length) * 100;
                    progressBar.style.width = percent + '%';
                    progressBar.textContent = `Étape ${step + 1} sur ${steps.length}`;
                  }

                  nextBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                      if (currentStep < steps.length - 1) {
                        currentStep++;
                        updateStep(currentStep);
                      }
                    });
                  });

                  prevBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                      if (currentStep > 0) {
                        currentStep--;
                        updateStep(currentStep);
                      }
                    });
                  });

                  updateStep(currentStep);
                  
                </script>
                
              </div>

              <!-- <div class="erreur-inscription fade-erreur">
                <div class="erreur-contenu">
                  <button class="fermer-erreur"><i class="bi bi-x-circle"></i></button>
                  <p id="texte-erreur"></p>
                </div>
              </div> -->

            </div>
            <!-- End Recent Activity -->

            <script>

              document.querySelector(".floating-form").addEventListener("submit", function(e) {
                e.preventDefault();

                const form = e.target;
                const formData = new FormData(form);
                const button = form.querySelector(".valider");

                const submitText = button.querySelector(".submit");
                const loadingIcon = button.querySelector(".loading");
                const checkIcon = button.querySelector(".check");
                const errorIcon = button.querySelector(".error");
                const erreurDiv = document.querySelector(".erreur-inscription");
                const progressBar = button.querySelector(".progress-bare");
                const fermerBtn = document.querySelector('.fermer-erreur');
                const erreurTexte = document.getElementById('texte-erreur');


                // Masquer tout
                submitText.style.display = "none";
                checkIcon.style.display = "none";
                errorIcon.style.display = "none";
                loadingIcon.style.display = "flex"; // Afficher le loader

                // Reset bar
                progressBar.style.transition = "none";
                progressBar.style.width = "0%";

                // Lancer remplissage
                setTimeout(() => {
                  progressBar.style.transition = "width 5s linear";
                  progressBar.style.width = "100%";
                }, 50);

                // Attendre 5 sec (animation complète), puis afficher check ou continuer
                setTimeout(() => {
                  progressBar.style.transition = "none";
                  progressBar.style.width = "0%";

                  // Ajouter le contenu TinyMCE manuellement
                  const contenuHTML = tinymce.get("contenu").getContent();
                  formData.set("contenu", contenuHTML);

                  fetch("traitement/nouv_cours.php", {
                    method: "POST",
                    body: formData
                  })
                  .then(response => {
                    if (!response.ok) return response.json().then(err => { throw err });
                    return response.json();
                  })
                  .then(data => {
                    if (data.success) {
                      console.log("Succès :", data.message);
                      loadingIcon.style.display = "none";
                      checkIcon.style.display = "flex";
                    } else {
                      throw data; // Pour capturer les erreurs logiques
                    }
                  })
                  .catch(error => {
                    loadingIcon.style.display = "none";
                    errorIcon.style.display = "flex";
                    erreurTexte.textContent = error.message || "Une erreur est survenue.";
                    
                    setTimeout(() => {
                      erreurDiv.classList.add('visible');
                    }, 1000);
                    
                  });

                }, 5000);

                fermerBtn.addEventListener('click', () => {
                  // Masquer la fenêtre
                  erreurDiv.classList.remove('visible');

                  // Réactiver le bouton de soumission si désactivé
                  button.disabled = false;

                  // Remettre le texte si besoin
                  button.querySelector('.submit').style.display = 'flex';
                  button.querySelector('.loading').style.display = 'none';
                  button.querySelector('.check').style.display = 'none';
                  button.querySelector('.error').style.display = 'none';

                });

              });

            </script>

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