<?php
$page = 'blog';   // <<< YE LINE ADD KARO
include 'conn.php';

$query = "SELECT * FROM blog ORDER BY blog_id DESC";
$result = mysqli_query($connection, $query);
?>

<!-- /*
* Bootstrap 5
* Template Name: Furni
* Template Author: Untree.co
* Template URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Untree.co">
	<link rel="shortcut icon" href="favicon.png">

	<meta name="description" content="" />
	<meta name="keywords" content="bootstrap, bootstrap4" />

	<!-- Bootstrap CSS -->
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
	<link href="css/tiny-slider.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
	<title>GYM Mangement System </title>
</head>

<body>

	<!-- Start Header/Navigation -->
	<?php include 'header.php' ?>
	<!-- End Header/Navigation -->

	<!-- Start Blog Section -->
	<div class="blog-section">
		<div class="container">
			<div class="row">

				<?php while ($row = mysqli_fetch_assoc($result)) { ?>

					<div class="col-12 col-sm-6 col-md-4 mb-5">
						<div class="post-entry">

							<a href="blog-details.php?id=<?php echo $row['blog_id']; ?>" class="post-thumbnail">
								<img
									src="../uploads/blogs/<?php echo $row['blog_img']; ?>"
									alt="<?php echo $row['blog_title']; ?>"
									class="img-fluid"
									>

							</a>

							<div class="post-content-entry">
								<h3>
									<a href="blog-details.php?id=<?php echo $row['blog_id']; ?>">
										<?php echo $row['blog_title']; ?>
									</a>
								</h3>

								<div class="meta">
									<span>by <a href="#"><?php echo $row['blog_by']; ?></a></span>
									<span>
										on <a href="#">
											<?php echo date("M d, Y", strtotime($row['blog_date'])); ?>
										</a>
									</span>
								</div>

							</div>
						</div>
					</div>

				<?php } ?>

			</div>
		</div>
	</div>
	<!-- End Blog Section -->




	




	<!-- Start Testimonial Slider -->
	<div class="testimonial-section before-footer-section">
		<div class="container">

			<div class="row">
				<div class="col-lg-7 mx-auto text-center">
					<h2 class="section-title">Member Transformations</h2>
				</div>
			</div>

			<div class="row justify-content-center">
				<div class="col-lg-12">
					<div class="testimonial-slider-wrap text-center">

						<div id="testimonial-nav">
							<span class="prev" data-controls="prev"><span class="fa fa-chevron-left"></span></span>
							<span class="next" data-controls="next"><span class="fa fa-chevron-right"></span></span>
						</div>

						<div class="testimonial-slider">

							<!-- Testimonial 1 -->
							<div class="item">
								<div class="testimonial-block text-center">
									<blockquote>
										<p>“I lost 10kg in 3 months. Best trainers and great gym atmosphere!”</p>
									</blockquote>
									<div class="author-info">
										<div class="author-pic">
											<img src="images/member-1.png" alt="John Carter" class="img-fluid">
										</div>
										<h3>John Carter</h3>
										<span>Gym Member</span>
									</div>
								</div>
							</div>

							<!-- Testimonial 2 -->
							<div class="item">
								<div class="testimonial-block text-center">
									<blockquote>
										<p>“Personal training helped me gain confidence and strength.”</p>
									</blockquote>
									<div class="author-info">
										<div class="author-pic">
											<img src="images/member-2.png" alt="Sarah Lee" class="img-fluid">
										</div>
										<h3>Sarah Lee</h3>
										<span>PT Client</span>
									</div>
								</div>
							</div>

							<!-- Testimonial 3 -->
							<div class="item">
								<div class="testimonial-block text-center">
									<blockquote>
										<p>“Clean gym, modern equipment, and amazing coaches.”</p>
									</blockquote>
									<div class="author-info">
										<div class="author-pic">
											<img src="images/member-3.png" alt="Michael Brown" class="img-fluid">
										</div>
										<h3>Michael Brown</h3>
										<span>Fitness Enthusiast</span>
									</div>
								</div>
							</div>

						</div>

					</div>
				</div>
			</div>

		</div>
	</div>
	<!-- End Testimonial Slider -->

	<!-- End Testimonial Slider -->



	<!-- Start Footer Section -->
	<?php include 'footer.php' ?>
	<!-- End Footer Section -->


	<script src="js/bootstrap.bundle.min.js"></script>
	<script src="js/tiny-slider.js"></script>
	<script src="js/custom.js"></script>
</body>

</html>