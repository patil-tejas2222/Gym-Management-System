<?php
$page="home";
include 'conn.php';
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
  <!-- <link rel="shortcut icon" href="favicon.png"> -->
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">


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
        <!-- end of header -->
		 <!-- start contian -->
		  <!-- ================= HERO SECTION ================= -->
<?php include 'hero.php' ?>
<!-- ================= END HERO SECTION ================= -->
 <br><br>


<!-- ================= WORKOUT CATEGORY SECTION ================= -->
<div class="product-section">
    <div class="container">
        <div class="row">

            <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
                <h2 class="mb-4 section-title">Workout Categories</h2>
                <p class="mb-4">Choose your workout type and start your fitness journey with expert-crafted routines.</p>
                <p><a href="workout.php" class="btn">Explore</a></p>
            </div>

            <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                <a class="product-item" href="workout.php?cat=chest">
                    <img src="images/chest.png" class="img-fluid product-thumbnail">
                    <h3 class="product-title">Chest Workout</h3>
                </a>
            </div>

            <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                <a class="product-item" href="workout.php?cat=back">
                    <img src="images/back.png" class="img-fluid product-thumbnail">
                    <h3 class="product-title">Back Workout</h3>
                </a>
            </div>

            <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                <a class="product-item" href="workout.php?cat=legs">
                    <img src="images/legs.png" class="img-fluid product-thumbnail">
                    <h3 class="product-title">Leg Workout</h3>
                </a>
            </div>

        </div>
    </div>
</div>
<!-- ================= END CATEGORY SECTION ================= -->


<!-- ================= WHY CHOOSE US SECTION ================= -->
<div class="why-choose-section">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-6">
                <h2 class="section-title">Why Join Our Gym?</h2>
                <p>We offer the best training, modern equipment, and a motivating environment that helps you transform faster.</p>

                <div class="row my-5">
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="images/trainer.png" class="img-fluid">
                            </div>
                            <h3>Certified Trainers</h3>
                            <p>Guidance from experienced fitness experts.</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="images/equipment.png" class="img-fluid">
                            </div>
                            <h3>Modern Equipment</h3>
                            <p>Top-class machines for maximum performance.</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="images/support.png" class="img-fluid">
                            </div>
                            <h3>Diet Support</h3>
                            <p>Custom meal plans designed for your goals.</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="images/timer.png" class="img-fluid">
                            </div>
                            <h3>Flexible Timing</h3>
                            <p>Train anytime with 24/7 access.</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-5">
                <div class="img-wrap">
                    <img src="images/why-gym.jpg" class="img-fluid">
                </div>
            </div>

        </div>
    </div>
</div>
<!-- ================= END WHY CHOOSE US ================= -->


<!-- ================= POPULAR WORKOUT SECTION ================= -->

<!-- ================= END POPULAR WORKOUT ================= -->


<!-- ================= TESTIMONIAL SECTION ================= -->
<div class="testimonial-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 mx-auto text-center">
                <h2 class="section-title">What Our Members Say</h2>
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

                        <div class="item">
                            <div class="row justify-content-center">
                                <div class="col-lg-8 mx-auto">

                                    <div class="testimonial-block text-center">
                                        <blockquote class="mb-5">
                                            <p>“The best gym! Trainers are supportive, equipment is modern, and I've transformed my life.”</p>
                                        </blockquote>

                                        <div class="author-info">
                                            <div class="author-pic">
                                                <img src="images/member1.png" class="img-fluid">
                                            </div>
                                            <h3 class="font-weight-bold">Rahul Sharma</h3>
                                            <span class="position d-block mb-3">Gym Member</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="item">
                            <div class="row justify-content-center">
                                <div class="col-lg-8 mx-auto">

                                    <div class="testimonial-block text-center">
                                        <blockquote class="mb-5">
                                            <p>“Amazing environment and great workout plans. Highly recommended!”</p>
                                        </blockquote>

                                        <div class="author-info">
                                            <div class="author-pic">
                                                <img src="images/member2.png" class="img-fluid">
                                            </div>
                                            <h3 class="font-weight-bold">Priya Patel</h3>
                                            <span class="position d-block mb-3">Fitness Enthusiast</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div> <!-- slider end -->

                </div>
            </div>
        </div>

    </div>
</div>
<!-- ================= END TESTIMONIAL ================= -->


<!-- ================= BLOG SECTION ================= -->

<!-- ================= END BLOG SECTION ================= -->

		  <!-- end contian -->
		<!-- Start Footer Section -->
		<?php include 'footer.php' ?>
		<!-- End Footer Section -->	


		<script src="js/bootstrap.bundle.min.js"></script>
		<script src="js/tiny-slider.js"></script>
		<script src="js/custom.js"></script>
        
	</body>

</html>
