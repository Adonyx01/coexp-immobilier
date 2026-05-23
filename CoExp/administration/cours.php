<?php
  require('utiles/head.php');

  // Filtre de la Matière

  if(!empty($_GET['m'])) {
    $matiere = urldecode($_GET['m']);

    $sql = "SELECT * FROM les_cours WHERE matiere = ?";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([$matiere]);
    $article = $stmt->fetchAll();

    if (!$article) {
      header('Location:index.php');
      exit();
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
    <div class="page-title">
      <div class="container">
        <h1><?= $matiere ?></h1>
      </div>
    </div>
    <!-- End Page Title -->

    <section class="section skills">

      <div class="container">
        
        <div class="row">

          <!-- Left side columns -->
          <div class="col-lg-12 skills">

            <div class="row">

              <!-- Customers Card -->
              <div class="skill-form col-lg-12" data-aos="fade-up" data-aos-delay="100">

                <form action="" method="post">
                  <h5>Rechercher une leçon</h5>
                  <div class="filtre-form" id="filtreForm">

                    <input type="text" name="search" class="search-input" placeholder="Rechercher...">
                    
                    <button type="button" class="search-icon" id="searchBtn">
                      <i class="ri ri-search-2-line"></i>
                    </button>

                  </div>
                </form>

                <script>
                  const form = document.getElementById('filtreForm');
                  const searchBtn = document.getElementById('searchBtn');

                  searchBtn.addEventListener('click', () => {
                    form.classList.toggle('active');
                    const input = form.querySelector('.search-input');
                    if (form.classList.contains('active')) {
                      input.focus();
                    }
                  });

                  // Fermer la recherche si on clique en dehors
                  document.addEventListener('click', (e) => {
                    if (!form.contains(e.target)) {
                      form.classList.remove('active');
                    }
                  });
                </script>

              </div>
              <!-- End Customers Card -->

              <div class="row les_cour carte">
                <div id="cours-container" data-matiere="<?= urlencode($matiere) ?>"></div>
              </div>

              <!-- <div class="events-list cours">
              </div> -->
                  
              <!-- Pagination dynamique -->
              <div class="pagination-wrapper" data-aos="fade-up" data-aos-delay="400">
                <ul class="pagination justify-content-center" id="pagination">
                  <!-- Les boutons de pagination seront insérés ici -->
                </ul>
              </div>

              <script>
                document.addEventListener('DOMContentLoaded', function () {
                  const matiere = document.getElementById('cours-container').dataset.matiere;

                  function loadCours(page = 1){
                    fetch('traitement/load-cours.php?m=' + matiere + '&page=' + page)
                      .then(response => response.text())
                      .then(data => {
                        const [coursHtml, paginationHtml] = data.split('<!--SPLIT-->');
                        document.getElementById('cours-container').innerHTML = coursHtml;
                        document.getElementById('pagination').innerHTML = paginationHtml;

                        document.querySelectorAll('#pagination a').forEach(link => {
                          link.addEventListener('click', function (e) {
                            e.preventDefault();
                            const page = this.dataset.page;
                            loadCours(page);
                          });
                        });
                      });
                  }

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