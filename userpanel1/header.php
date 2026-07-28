<nav class="custom-navbar navbar navbar navbar-expand-md navbar-dark bg-dark" arial-label="Furni navigation bar">

			<div class="container">
				<a class="navbar-brand" href="index.html">Gains Fitness Club<span>.</span></a>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="navbarsFurni">
					<ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
						<li <?php if($page=="home") { ?> class="nav-item active" <?php } ?>>
							<a class="nav-link" href="index.php">Home</a>
						</li>
						<li <?php if($page=="about") { ?> class="nav-item active" <?php } ?>><a class="nav-link" href="about.php">About us</a></li>
						<li <?php if($page=="workout") { ?> class="nav-item active" <?php } ?>><a class="nav-link" href="workout.php">workout</a></li>						
						<!--  -->
						<li <?php if($page=="calendar") { ?> class="nav-item active" <?php } ?>><a class="nav-link" href="calendar.php">calendar</a></li>
						<li <?php if($page=="blog") { ?> class="nav-item active" <?php } ?>><a class="nav-link" href="blog.php">Blog</a></li>
						<li <?php if($page=="contact") { ?> class="nav-item active" <?php } ?>><a class="nav-link" href="contact.php">Contact us</a></li>
					</ul>

					
				</div>
			</div>
				
		</nav>
		<!-- End Header/Navigation -->