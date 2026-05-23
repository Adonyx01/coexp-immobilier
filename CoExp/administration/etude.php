<?php
  require('utiles/head.php');
?>

<?php

  if (!empty($_GET['c'])) {
    $slug = urldecode($_GET['c']);

    $sql = "SELECT * FROM les_cours WHERE slug = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$slug]);
    $article = $stmt->fetch();

    if (!$article) {
      header('Location:index.php');
      exit();
    }else{

      $class_id = $article['classe_id'];
      $sql_classe = "SELECT * FROM classes WHERE id_classes = ?";
      $stmt_classe = $bdd->prepare($sql_classe);
      $stmt_classe->execute([$class_id]);
      $classe = $stmt_classe->fetch();
    }

  } else {
    header('Location:index.php');
    exit();
  }

?>

<body class="index-page">

  <?php
    require('utiles/rideau.php');
  ?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title cours">

      <div class="container d-lg-flex justify-content-between align-items-center">
        <h2 class="title cours">
          <?= htmlspecialchars($article['titre'])?>
        </h2>
      </div>

      <div class="titre_cours">
        <button class="view-titre">Voir le titre du cours</button>
      </div>

      <div class="cont_titre hidden">
        <h4><?= htmlspecialchars($article['titre'])?></h4>
      </div>

      <script>

        const button = document.querySelector('.view-titre');
        const contTitre = document.querySelector('.cont_titre');

        button.addEventListener('click', () => {
          if (contTitre.classList.contains('visible')) {
            contTitre.classList.remove('visible');
            setTimeout(() => {
              contTitre.classList.add('hidden');
            }, 500);
            button.textContent = 'Voir le titre du cours';
          } else {
            contTitre.classList.remove('hidden');
            setTimeout(() => {
              contTitre.classList.add('visible');
            }, 10);
            button.textContent = 'Cacher le titre du cours';
          }
        });

      </script>


    </div>
    <!-- End Page Title -->

    <section class="section skills">

      <div class="container">
        
        <div class="row">

          <!-- Left side columns -->
          <div class="col-lg-8 skills">

            <div class="row">

          
              <div class="col-lg-12" data-aos="fade-up" data-aos-delay="200">

                <article class="cours-conteneur article">

                  <div class="content">
                  
                    <div class="objectif">
                      <h4>Savoir faire</h4>
                      <p><?= ($article['objectif'])?></p>
                    </div>

                    <div class="contenu"><?= ($article['contenu'])?></div>
                    
                    <div class="meta-bottom">
                      <i class="bi bi-folder"></i>
                      <ul class="cats">
                        <li><a href=""><?= ($article['matiere'])?></a></li>
                      </ul>
                    </div>
                  
                  </div>

                </article>

              </div>


            </div>
           
          </div>
          <!-- End Right side columns -->

          <div class="col-lg-4">

            <!-- Recent Activity -->
            <div class="carte">

              <div class="skills-category" data-aos="fade-up" data-aos-delay="100">

                <h3>Je m'entraine</h3>

                <div class="training hiddener">

                  <h5>Choisis la bonne réponse</h5>

                  <div class="progression" id="progression">
                    <!-- Les points de progression seront générés dynamiquement -->
                  </div>

                  <?php

                    $quiz_id = $article['id_cours'];
                    $stmt_qcm = $bdd->prepare("SELECT * FROM questions WHERE cour_id = ? ORDER BY RAND()");
                    $stmt_qcm->execute([$quiz_id]);
                    $questions = $stmt_qcm->fetchAll(PDO::FETCH_ASSOC);

                    if (count($questions) > 0) {

                      ?>

                        <form class="qcmForm quiz" id="qcmForm">

                          <div class="quiz-box">
                            <h4 data-aos="fade-up" id="questionText"></h4>
                          </div>

                          <div class="chrono">
                            <h1 id="chrono">25</h1>
                            <h1>Secondes</h1>
                          </div>

                          <div class="qcmoptions">
                            <button id="opt1" class="proposit" type="button" data-index="1">Option 1</button>
                            <button id="opt2" class="proposit" type="button" data-index="2">Option 2</button>
                            <button id="opt3" class="proposit" type="button" data-index="3">Option 3</button>
                          </div>

                        </form>
                      
                      <?php
                      
                    }
                  ?>
                  

                </div>

                <?php

                  $quiz_id = $article['id_cours'];
                  $stmt_qcm = $bdd->prepare("SELECT * FROM questions WHERE cour_id = ? ORDER BY RAND()");
                  $stmt_qcm->execute([$quiz_id]);
                  $questions = $stmt_qcm->fetchAll(PDO::FETCH_ASSOC);

                  if (count($questions) > 0) {

                    ?>

                      <div class="text-center">
                        <button id="startQuizBtn" class="btn">Commencer le quiz</button>
                      </div>
                
                    <?php
                      
                  }else{

                    echo '<div class="text-center">
                      <button class="btn" disabled>Aucun quiz disponible</button>
                    </div>';
                    
                  }

                ?>

                <script>

                  const questions = <?= json_encode($questions) ?>;
                  const quizId = <?= json_encode($quiz_id) ?>;

                  let current = 0;
                  let timer;
                  let counter = 25;
                  let reponsesUtilisateur = [];

                  const chrono = document.getElementById('chrono');
                  const questionText = document.getElementById('questionText');
                  const opt1 = document.getElementById('opt1');
                  const opt2 = document.getElementById('opt2');
                  const opt3 = document.getElementById('opt3');
                  const buttons = document.querySelectorAll('.proposit');
                  const progressionEl = document.getElementById('progression');

                  function initProgression() {
                    progressionEl.innerHTML = '';
                    for (let i = 0; i < questions.length; i++) {
                      const label = document.createElement('label');
                      label.className = 'progress';
                      progressionEl.appendChild(label);
                    }
                  }

                  function updateProgression() {
                    const progressItems = document.querySelectorAll('.progression .progress');
                    const lastRep = reponsesUtilisateur[reponsesUtilisateur.length - 1];
                    const item = progressItems[reponsesUtilisateur.length - 1];

                    if (!item || !lastRep) return;

                    if (lastRep.reponse_donnee === lastRep.bonne_reponse) {
                      item.classList.add('vert');
                    } else {
                      item.classList.add('rouge');
                    }
                  }

                  function showQuestion(index) {
                    const q = questions[index];
                    if (!q) {
                      afficherScoreFinal();
                      return;
                    }

                    questionText.textContent = `Q-${index + 1}/${questions.length}. ${q.question}`;
                    opt1.textContent = q.option1;
                    opt2.textContent = q.option2;
                    opt3.textContent = q.option3;

                    buttons.forEach(btn => {
                      btn.disabled = false;
                      btn.classList.remove('correct', 'wrong');
                    });

                    counter = 25;
                    chrono.textContent = counter;
                    clearInterval(timer);
                    timer = setInterval(() => {
                      counter--;
                      chrono.textContent = counter;
                      if (counter === 0) {
                        enregistrerReponse(null); // Temps écoulé
                      }
                    }, 1000);
                  }

                  function enregistrerReponse(choixUtilisateur) {
                    clearInterval(timer);
                    const bonne = parseInt(questions[current].bonne_reponse);

                    reponsesUtilisateur.push({
                      question: questions[current].question,
                      bonne_reponse: bonne,
                      reponse_donnee: choixUtilisateur
                    });

                    updateProgression();
                    current++;

                    if (choixUtilisateur === null || current >= questions.length) {
                      setTimeout(() => afficherScoreFinal(choixUtilisateur === null), 1000);
                    } else {
                      setTimeout(() => showQuestion(current), 1000);
                    }

                  }

                  buttons.forEach(btn =>{

                    btn.addEventListener('click', () =>{
                      const userAnswer = parseInt(btn.getAttribute('data-index'));
                      const correctAnswer = parseInt(questions[current].bonne_reponse);

                      buttons.forEach(b => b.disabled = true);

                      if (userAnswer === correctAnswer) {
                        btn.classList.add('correct');
                        enregistrerReponse(userAnswer);
                      } else {
                        btn.classList.add('wrong');
                        buttons.forEach(b => {
                          if (parseInt(b.getAttribute('data-index')) === correctAnswer) {
                            b.classList.add('correct');
                          }
                        });

                        reponsesUtilisateur.push({
                          question: questions[current].question,
                          bonne_reponse: correctAnswer,
                          reponse_donnee: userAnswer
                        });

                        updateProgression();
                        clearInterval(timer);
                        setTimeout(() => afficherScoreFinal(true), 1000);
                      }
                    });

                  });

                  function afficherScoreFinal(finForcee = false){

                    let score = 0;
                    reponsesUtilisateur.forEach(rep => {
                      if (rep.reponse_donnee === rep.bonne_reponse) {
                        score++;
                      }
                    });

                    fetch('traitement/resul_gab.php', {
                      method: 'POST',
                      headers: { 'Content-Type': 'application/json' },
                      body: JSON.stringify({
                        quiz_id: quizId,
                        score: score,
                        reponses: reponsesUtilisateur
                      })
                    })
                    .then(response => {
                      if (!response.ok) throw new Error("Erreur réseau");
                      return response.json();
                    })
                    .then(data => {
                      let message = "";
                      if (!data.success) message = "⚠️ Erreur lors de l'enregistrement.";

                      document.querySelector('form.quiz').innerHTML = `
                        <div class="text-center reponses">
                          <h1>${finForcee ? "❌ <br> Fin prématurée du quiz" : "🎉 Quiz terminé !"}</h1>
                          <p>Score <strong>${score} point${score > 1 ? 's' : ''}</strong></p>
                          <p>${score === questions.length ? "Excellent travail !" : score >= questions.length / 2 ? "Bien joué !" : "Encore un peu d'entraînement !"}</p>
                          <p class="text-muted">${message}</p>
                        </div>
                      `;
                    })
                    .catch(err => {
                      alert("Erreur : " + err.message);
                    });

                  }

                  document.getElementById('startQuizBtn').addEventListener('click', () =>{
                    const quizForm = document.querySelector('.training');
                    document.getElementById('startQuizBtn').style.display = 'none';

                    quizForm.classList.remove('hiddener');
                    quizForm.classList.add('visible');

                    chrono.classList.remove('hidden');
                    chrono.classList.add('visible');

                    initProgression();
                    showQuestion(current);
                  });

                </script>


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