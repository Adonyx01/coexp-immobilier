<header id="header" class="header d-flex flex-column justify-content-center">
	
	<i class="header-toggle d-xl-none bi bi-list"></i>

	<div class="header-container d-flex flex-column align-items-start">

		<div class="profil">

			<div class="profile-header">
                <div class="profile-image">
                  <img src="../media/330375.jpg" alt="Profile Image" class="img-fluid">
                </div>
                <div class="profile-badge">
                  <i class="bi bi-check-circle-fill"></i>
                </div>

				
            </div>
			
		</div>

		<nav id="navmenu" class="navmenu">

			<?php
				$current_page = basename($_SERVER['SCRIPT_NAME']);
				// $user_id = $UserInf['utilisateur_id'];
			?>

			<ul>

				<li>
					<a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">
						<i class="bi bi-grid-fill navicon"></i>Dashboard
					</a>
				</li>

				<li>
					<a href="biens.php" class="<?= $current_page == 'biens.php' ? 'active' : '' ?>">
						<i class="bi bi-house-fill navicon"></i>Immobilier
					</a>
				</li>
				
				<li>
					<a href="services.php" class="<?= $current_page == 'services.php' ? 'active' : '' ?>">
						<i class="bi bi-house-fill navicon"></i>Services
					</a>
				</li>



				<li><a href="../deconnexion.php"><i class="bi bi-box-arrow-left navicon"></i> Deconnexion</a></li>
			
				<div class="contenu">
					<button id="theme-toggle">
						<i class="bi bi-brightness-low-fill"></i>
					</button>
				</div>
			
			</ul>

			<div class="social-links">
				<p>© Solution-School 2025</p>
			</div>
			
			<script>
				const toggleButton = document.getElementById('theme-toggle');
				const icon = toggleButton.querySelector('i');
				const body = document.body;

				// Appliquer le thème au chargement
				const savedTheme = localStorage.getItem('theme');
				if (savedTheme) {
					body.classList.add(savedTheme);
					if (savedTheme === 'dark-background') {
						icon.className = 'bi bi-brightness-low-fill';
					} else {
						icon.className = 'bi bi-brightness-low-fill';
					}
				} else {
					body.classList.add('dark-background');
					icon.className = 'bi bi-brightness-low-fill';
				}

				// Au clic, basculer le thème
				toggleButton.addEventListener('click', () => {
					if (body.classList.contains('dark-background')) {
						body.classList.replace('dark-background', 'light-background');
						localStorage.setItem('theme', 'light-background');
						icon.className = 'bi bi-brightness-low-fill';
					} else {
						body.classList.replace('light-background', 'dark-background');
						localStorage.setItem('theme', 'dark-background');
						icon.className = 'bi bi-brightness-low-fill';
					}
				});
				
			</script>
			
		</nav>

	</div>

</header>