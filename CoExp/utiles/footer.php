<footer id="footer" class="footer position-relative light-background">

  <div class="container footer-top">
    <div class="row gy-4 align-items-center">

      <div class="col-lg-4 col-md-6 footer-about">
        <a href="index.html" class="logo d-flex align-items-center">
          <span class="sitename">Cabinet Consulting Expro</span>
        </a>
        <div class="footer-contact pt-3">
          <p>Libreville, Gabon</p>
          <p><i class="bi bi-geo-alt"></i> Ancienne Sobraga</p>
          <p class="mt-3"><strong>Tel :</strong> <span>+241 77692484</span></p>
          <p><strong>Email :</strong> <span>infos.consultingexpro@gmail.com</span></p>
        </div>
        <div class="social-links d-flex mt-4">
          <a href=""><i class="bi bi-facebook"></i></a>
          <a href=""><i class="bi bi-youtube"></i></a>
          <a href=""><i class="bi bi-linkedin"></i></a>
        </div>
      </div>

      <div class="col-lg-8 col-md-6 clone">
        
        <form action="" class="newslet" method='POST'>

          <label for="">Rejoignez notre newsletter</label>

          <div class="alline">

            <input type="mail" name='utilisateur'>

            <button type="submit" class="bi valider">
              <div class="custom-loader" style="display: none;"></div>
              <i class="bi bi-send-fill"></i>
            </button>

          </div>

        </form>

        <div class="reponses"></div>

        <script>

          document.querySelector(".newslet").addEventListener("submit", function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            const button = form.querySelector(".valider");
            const sent = form.querySelector(".bi-send-fill");
            const reponsesDiv = document.querySelector(".reponses");

            const loadingIcon = button.querySelector(".custom-loader");

           

            setTimeout(() => {
              loadingIcon.style.display = "flex";
            }, 50); 
            
            sent.style.display = "none";

            // Attendre 5 sec (animation complète), puis afficher check ou continuer
            setTimeout(() => {
              loadingIcon.style.display = "none";
              sent.style.display = "flex";

              fetch("traitement/newsletter.php", {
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
                  reponsesDiv.classList.add('visible');
                }, 1000);
                
              });

            }, 5000);

          });

        </script>

      </div>

    </div>
  </div>

  <div class="container copyright text-center mt-4">
    <p>© <span>Copyright</span> <strong class="px-1 sitename">Consulting ExPro</strong> <span>2025</span></p>
    <div class="credits">
      Développé par <a href="#">Sei Orel</a>
    </div>
  </div>

</footer>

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