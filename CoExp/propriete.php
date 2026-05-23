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

    <section id="property-details" class="property-details section">

      <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-8">

            <!-- Property Gallery -->
            <div class="property-gallery aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">
              <div class="main-image-container image-zoom-container">
                <img id="main-product-image" src="media/property-exterior-3.webp" alt="Property Exterior" class="img-fluid main-property-image" data-zoom="media/property-exterior-3.webp">
                <div class="image-nav-buttons">
                  <button class="image-nav-btn prev-image" type="button">
                    <i class="bi bi-chevron-left"></i>
                  </button>
                  <button class="image-nav-btn next-image" type="button">
                    <i class="bi bi-chevron-right"></i>
                  </button>
                </div>
              </div>
              <div class="thumbnail-gallery thumbnail-list">
                <div class="thumbnail-item active" data-image="media/property-exterior-3.webp">
                  <img src="media/property-exterior-3.webp" alt="Property Exterior" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-interior-1.webp">
                  <img src="media/property-interior-1.webp" alt="Living Room" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-interior-2.webp">
                  <img src="media/property-interior-2.webp" alt="Kitchen" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-interior-3.webp">
                  <img src="media/property-interior-3.webp" alt="Master Bedroom" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-exterior-4.webp">
                  <img src="media/property-exterior-4.webp" alt="Garden View" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-interior-4.webp">
                  <img src="media/property-interior-4.webp" alt="Bathroom" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-interior-5.webp">
                  <img src="media/property-interior-5.webp" alt="Dining Room" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-exterior-5.webp">
                  <img src="media/property-exterior-5.webp" alt="Front View" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-interior-6.webp">
                  <img src="media/property-interior-6.webp" alt="Guest Room" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-interior-7.webp">
                  <img src="media/property-interior-7.webp" alt="Office Space" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-exterior-6.webp">
                  <img src="media/property-exterior-6.webp" alt="Side View" class="img-fluid">
                </div>
                <div class="thumbnail-item" data-image="media/property-interior-8.webp">
                  <img src="media/property-interior-8.webp" alt="Balcony" class="img-fluid">
                </div>
              </div>
            </div><!-- End Property Gallery -->

            <!-- Property Description -->
            <div class="property-description aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
              <h3>About This Property</h3>
              <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
              <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.</p>
              <p>Totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit.</p>
            </div><!-- End Property Description -->

            <!-- Amenities -->
            <div class="property-amenities aos-init aos-animate" data-aos="fade-up" data-aos-delay="400">
              <h3>Amenities &amp; Features</h3>
              <div class="row">
                <div class="col-md-6">
                  <h4>Interior Features</h4>
                  <ul class="features-list">
                    <li><i class="bi bi-check-circle"></i>Hardwood Floors</li>
                    <li><i class="bi bi-check-circle"></i>Updated Kitchen</li>
                    <li><i class="bi bi-check-circle"></i>Walk-in Closets</li>
                    <li><i class="bi bi-check-circle"></i>Central Air Conditioning</li>
                    <li><i class="bi bi-check-circle"></i>Fireplace</li>
                    <li><i class="bi bi-check-circle"></i>High Ceilings</li>
                  </ul>
                </div>
                <div class="col-md-6">
                  <h4>Exterior Features</h4>
                  <ul class="features-list">
                    <li><i class="bi bi-check-circle"></i>2-Car Garage</li>
                    <li><i class="bi bi-check-circle"></i>Swimming Pool</li>
                    <li><i class="bi bi-check-circle"></i>Garden</li>
                    <li><i class="bi bi-check-circle"></i>Patio/Deck</li>
                    <li><i class="bi bi-check-circle"></i>Security System</li>
                    <li><i class="bi bi-check-circle"></i>Sprinkler System</li>
                  </ul>
                </div>
              </div>
            </div><!-- End Amenities -->

            <!-- Map Section -->
            <div class="property-map aos-init aos-animate" data-aos="fade-up" data-aos-delay="500">
              <h3>Location</h3>
              <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2965.0824050173574!2d-87.63000000000002!3d41.88844360000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x880e2c3cd0f4cbed%3A0xafe0a6ad09c0c000!2sChicago%2C%20IL%2C%20USA!5e0!3m2!1sen!2sus!4v1234567890123" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
              </div>
              <div class="location-details">
                <h4>Neighborhood Information</h4>
                <p>Located in the heart of downtown, this property offers easy access to shopping, dining, and entertainment. Public transportation and major highways are just minutes away.</p>
              </div>
            </div><!-- End Map Section -->

          </div>

          <div class="col-lg-4">

            <!-- Property Overview -->
            <div class="property-overview sticky-top aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">
              <div class="price-tag">$875,000</div>
              <div class="property-status">For Sale</div>

              <div class="property-address">
                <h4>1234 Maple Street</h4>
                <p>Chicago, IL 60601</p>
              </div>

              <div class="property-stats">
                <div class="stat-item">
                  <i class="bi bi-house"></i>
                  <div>
                    <span class="value">4</span>
                    <span class="label">Bedrooms</span>
                  </div>
                </div>
                <div class="stat-item">
                  <i class="bi bi-droplet"></i>
                  <div>
                    <span class="value">3</span>
                    <span class="label">Bathrooms</span>
                  </div>
                </div>
                <div class="stat-item">
                  <i class="bi bi-rulers"></i>
                  <div>
                    <span class="value">2,450</span>
                    <span class="label">Sq Ft</span>
                  </div>
                </div>
                <div class="stat-item">
                  <i class="bi bi-tree"></i>
                  <div>
                    <span class="value">0.25</span>
                    <span class="label">Acre Lot</span>
                  </div>
                </div>
                <div class="stat-item">
                  <i class="bi bi-calendar"></i>
                  <div>
                    <span class="value">2018</span>
                    <span class="label">Year Built</span>
                  </div>
                </div>
                <div class="stat-item">
                  <i class="bi bi-car-front"></i>
                  <div>
                    <span class="value">2</span>
                    <span class="label">Garage</span>
                  </div>
                </div>
              </div>

              <!-- Agent Info -->
              <div class="agent-info">
                <div class="agent-avatar">
                  <img src="media/agent-3.webp" alt="Sarah Johnson" class="img-fluid">
                </div>
                <div class="agent-details">
                  <h4>Sarah Johnson</h4>
                  <p class="agent-title">Licensed Real Estate Agent</p>
                  <p class="agent-phone"><i class="bi bi-telephone"></i>+1 (555) 123-4567</p>
                  <p class="agent-email"><i class="bi bi-envelope"></i>sarah@example.com</p>
                </div>
              </div><!-- End Agent Info -->

              <!-- Contact Form -->
              <div class="contact-form">
                <h4>Schedule a Tour</h4>
                <form action="forms/contact.php" method="post" class="php-email-form">
                  <div class="row">
                    <div class="col-12 form-group">
                      <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                    </div>
                    <div class="col-12 form-group">
                      <input type="email" name="email" class="form-control" placeholder="Your Email" required="">
                    </div>
                    <div class="col-12 form-group">
                      <input type="tel" name="phone" class="form-control" placeholder="Your Phone">
                    </div>

                    <div class="col-12 form-group">
                      <input type="text" name="subject" class="form-control" placeholder="Schedule a Tour for date: " value="Schedule a Tour for date: ">
                    </div>

                    <div class="col-12 form-group">
                      <textarea class="form-control" name="message" rows="4" placeholder="Your Message"></textarea>
                    </div>
                    <div class="col-12 text-center">
                      <div class="loading">Loading</div>
                      <div class="error-message"></div>
                      <div class="sent-message">Your message has been sent. Thank you!</div>
                      <button type="submit" class="btn btn-primary">Schedule Tour</button>
                    </div>
                  </div>
                </form>
              </div><!-- End Contact Form -->

            </div>
            <!-- End Property Overview -->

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