<?php
  require('utiles/head.php');
?>

<body class="index-page">

  
  <?php
    require('utiles/header.php');
  ?>

  <main class="main">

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
        <h1>A propos de nous</h1>
      
      </div>
    </div>

    <section id="about" class="about deux section">

      <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center g-5">

          <div class="col-lg-6">
            <div class="about-content aos-init aos-animate" data-aos="fade-right" data-aos-delay="200">
              <h2>Le Cabinet Consulting EXPRO</h2>

              <p class="lead">
                Le Cabinet Consulting EXPRO a été fondé par Monsieur Igor MBA NDO. 
                Il est officiellement enregistré auprès de l’ANPI depuis le 13 février 2023 
                sous le numéro RRCM GA-LBV-01-2023-B12-00090. 
                Son capital social initial est de 100 000 XAF et il prend la forme d’une 
                Société à Responsabilité Limitée pluripersonnelle (SARL).
              </p>

              <p>
                Son siège social est situé à l’ancienne Sobraga, en face de l’Union Multipress, 
                à côté de la Carte Rose.
          
                Consulting EXPRO se positionne comme une entreprise de <strong>conseil et d’assistance</strong>, 
                au service du développement des personnes physiques et morales. 
                Le cabinet intervient dans plusieurs domaines : 
                <strong>conseil juridique, assurance, gestion d’entreprise, formation et suivi de projets</strong>.
                Grâce à son expertise, le cabinet accompagne ses clients dans la 
                réussite et la performance de leurs projets, en mettant en avant des 
                solutions adaptées et innovantes.
                Son slogan <em>« L’Expertise pour vos Projets (EXPRO) »</em> traduit sa vision : 
                apporter un appui stratégique et opérationnel à ceux qui souhaitent 
                bâtir des initiatives solides et durables.
              </p>

            </div>
          </div>

          <div class="col-lg-6">
            <div class="about-image position-relative aos-init aos-animate" data-aos="fade-left" data-aos-delay="200">
              <img src="media/349299_n.jpg" alt="Construction Team" class="img-fluid main-image rounded">
              
              <div class="experience-badge aos-init aos-animate" data-aos="zoom-in" data-aos-delay="500">
                <span>+1</span>
                <p>an d'experience</p>
              </div>

            </div>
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