<?php
$page = "landing";
include 'conn.php';

// Contact form handler
if (isset($_POST["btnSubmit"])) {
  $mName_val    = mysqli_real_escape_string($connection, $_POST["mname"]);
  $mEmail_val   = mysqli_real_escape_string($connection, $_POST["memail"]);
  $mcontact_val = mysqli_real_escape_string($connection, $_POST["mmobile"]);
  $mmsg_val     = mysqli_real_escape_string($connection, $_POST["mmessage"]);
  $mrating_val  = mysqli_real_escape_string($connection, $_POST["rating"]);

  $sql = "INSERT INTO feedback (name, email, contact, msg, rating) VALUES 
          ('$mName_val', '$mEmail_val', '$mcontact_val', '$mmsg_val', '$mrating_val')";
  $result = mysqli_query($connection, $sql);

  if ($result) {
    echo "<script>alert('Feedback Submitted Successfully!'); window.location.href='landing.php#contact';</script>";
  } else {
    echo "Error: " . mysqli_error($connection);
  }
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="shortcut icon" href="favicon.png">
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="css/tiny-slider.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Gains Fitness Club</title>
  <style>
    html {
      scroll-behavior: smooth;
    }

    /* Star Rating hover effect */
    .star-rating {
      display: flex;
      flex-direction: row-reverse;
      justify-content: flex-start;
      gap: 10px;
    }

    .star-rating input {
      display: none;
    }

    .star-rating label {
      font-size: 36px;
      color: #ccc;
      cursor: pointer;
      transition: color 0.2s, transform 0.2s;
    }

    .star-rating label:hover {
      transform: scale(1.3);
    }

    .star-rating input:checked~label,
    .star-rating label:hover,
    .star-rating label:hover~label {
      color: #f39c12;
    }

    /* About carousel */
    #gymSlider {
      border-radius: 12px;
      overflow: hidden;
    }

    #gymSlider img {
      height: 320px;
      object-fit: cover;
    }

    /* Hero slider vertical center */
    .hero .hero-img-wrap {
      display: flex;
      align-items: flex-start;
    }

    /* Plan card hover zoom */
    #services .card,
    #testimonials .card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    #services .card:hover,
    #testimonials .card:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.15) !important;
    }

    /* Override Bootstrap blue with gym green */
    .nav-pills .nav-link.active,
    .nav-pills .show>.nav-link {
      background-color: #3b5d50 !important;
      color: #fff !important;
    }

    .nav-pills .nav-link {
      color: #3b5d50;
    }

    .nav-pills .nav-link:hover {
      background-color: #e8f0ee;
      color: #3b5d50;
    }

    .text-primary {
      color: #3b5d50 !important;
    }

    a {
      color: #3b5d50;
    }

    a:hover {
      color: #2a4339;
    }
  </style>
</head>

<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark sticky-top" aria-label="Landing navigation">
    <div class="container">
      <a class="navbar-brand" href="landing.php">Gains Fitness Club<span>.</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav"
        aria-controls="landingNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="landingNav">
        <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
          <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services & Plans</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- ===== END NAVBAR ===== -->

  <!-- ===== HERO SECTION ===== -->
  <section id="hero" class="hero">
    <div class="container">
      <div class="row justify-content-between align-items-center">
        <div class="col-lg-5">
          <div class="intro-excerpt">
            <h1>Transform Your Body</h1>
            <p class="mb-4">Join Gains Fitness Club and start your journey to a stronger, healthier you — with expert trainers and world-class equipment.</p>
            <a href="#services" class="btn btn-secondary me-2">View Plans</a>
            <a href="#contact" class="btn btn-white-outline">Contact Us</a>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="hero-img-wrap">
            <img src="images/couch.png" class="img-fluid" alt="Gym Hero" style="margin-top: -80px">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===== END HERO ===== -->

  <!-- ===== SERVICES / MEMBERSHIP PLANS ===== -->
  <section id="services" class="product-section">
    <div class="container">
      <div class="row mb-5">
        <div class="col-lg-7 mx-auto text-center">
          <h2 class="section-title">Choose Your Membership</h2>
          <p>Affordable plans designed for every fitness goal. Pick the one that suits you best.</p>
        </div>
      </div>
      <div class="row justify-content-center">

        <!-- 3 Months -->
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card shadow-lg h-100" style="border-radius:16px;">
            <div class="card-body text-center p-4">
              <h6 class="text-uppercase fw-bold" style="color:#3b5d50; letter-spacing:1px;">3 Months Plan</h6>
              <h1 class="fw-bolder mt-3 mb-0">₹2,499</h1>
              <p class="text-muted mb-3" style="font-size:13px;">One-time payment</p>
              <ul class="list-unstyled text-start mb-4">
                <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Gym Floor Access</li>
                <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Locker Room</li>
                <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> General Training</li>
              </ul>
              <a href="#contact" class="btn btn-secondary w-100">Get Started</a>
            </div>
          </div>
        </div>

        <!-- 6 Months (Best Value) -->
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card shadow-lg h-100 text-white" style="border-radius:16px; background-color:#3b5d50;">
            <div class="card-body text-center p-4">
              <span class="badge bg-white mb-2" style="color:#3b5d50; font-size:12px;">BEST VALUE</span>
              <h6 class="text-uppercase fw-bold text-white" style="letter-spacing:1px; opacity:.85;">6 Months Plan</h6>
              <h1 class="fw-bolder text-white mt-2 mb-0">₹4,499</h1>
              <p class="mb-3" style="font-size:13px; opacity:.8;">One-time payment</p>
              <ul class="list-unstyled text-start mb-4">
                <li class="mb-2"><i class="fa fa-check-circle me-2"></i> 180 Days Full Access</li>
                <li class="mb-2"><i class="fa fa-check-circle me-2"></i> Diet Plan Included</li>
                <li class="mb-2"><i class="fa fa-check-circle me-2"></i> 1 Session Personal Coach</li>
              </ul>
              <a href="#contact" class="btn btn-white w-100 fw-bold" style="color:#3b5d50; background:#fff;">Get Started</a>
            </div>
          </div>
        </div>

        <!-- 12 Months -->
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card shadow-lg h-100" style="border-radius:16px;">
            <div class="card-body text-center p-4">
              <h6 class="text-uppercase fw-bold" style="color:#3b5d50; letter-spacing:1px;">12 Months Plan</h6>
              <h1 class="fw-bolder mt-3 mb-0">₹7,999</h1>
              <p class="text-muted mb-3" style="font-size:13px;">One-time payment</p>
              <ul class="list-unstyled text-start mb-4">
                <li class="mb-2"><i class="fa fa-star text-warning me-2"></i> Annual Access</li>
                <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Steam Room Access</li>
                <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Free Gym Merchandise</li>
              </ul>
              <a href="#contact" class="btn btn-secondary w-100">Get Started</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- ===== END SERVICES ===== -->

  <!-- ===== ABOUT / WHY CHOOSE US ===== -->
  <section id="about" class="why-choose-section">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-7 mx-auto text-center">
          <h2 class="section-title">About Us</h2>
        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-md-12">
          <div class="card shadow-lg" style="border-radius:16px;">
            <div class="card-header pb-0 text-center" style="background:transparent;">
              <h3 class="fw-bolder" style="color:#3b5d50;">GAINS FITNESS CLUB</h3>
              <p class="mb-0 text-muted">Empowering Your Fitness Journey Since 2024</p>
            </div>
            <div class="card-body">
              <ul class="nav nav-pills nav-fill p-2 rounded-pill bg-light" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active" data-bs-toggle="tab" href="#pills-home" role="tab" style="border-radius:50px;">
                    <i class="fa fa-dumbbell me-2"></i> Our Story
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-bs-toggle="tab" href="#pills-profile" role="tab" style="border-radius:50px;">
                    <i class="fa fa-info-circle me-2"></i> Gym Info
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" data-bs-toggle="tab" href="#pills-contact" role="tab" style="border-radius:50px;">
                    <i class="fa fa-map-marker-alt me-2"></i> Location
                  </a>
                </li>
              </ul>
              <div class="tab-content mt-4">

                <!-- Our Story -->
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel">
                  <h4 class="mb-3 fw-bold pt-2">Welcome to Gains Fitness Club</h4>
                  <p class="text-muted">Gains Fitness Club is a modern and fully equipped gym designed to help you achieve your fitness goals. Whether you are a beginner or an advanced athlete, we provide the right environment, high-quality machines, and expert guidance.</p>
                  <div class="row pt-3">
                    <div class="col-md-6">
                      <h5 class="fw-bold">Our Mission</h5>
                      <p class="text-muted">To provide a world-class fitness experience that motivates our members to surpass their limits and lead a healthier lifestyle.</p>
                      <h5 class="fw-bold pt-3">Why Choose Us?</h5>
                      <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Experienced &amp; certified trainers</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Fully equipped strength and cardio area</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success me-2"></i> Clean, safe, and motivating environment</li>
                      </ul>
                    </div>
                  </div>
                </div>

                <!-- Gym Info -->
                <div class="tab-pane fade" id="pills-profile" role="tabpanel">
                  <div class="row align-items-center pt-3">
                    <div class="col-md-6 mb-4">
                      <div class="d-flex align-items-center mb-3">
                        <div class="me-3" style="width:40px;height:40px;background:#3b5d50;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                          <i class="fa fa-map-marker-alt text-white"></i>
                        </div>
                        <div>
                          <h6 class="mb-0 text-muted" style="font-size:12px;">Address</h6>
                          <p class="mb-0 fw-bold" style="font-size:13px;">Andhra Bank Rd, Desa Pathrunipalem,<br>Visakhapatnam, Andhra Pradesh 531021.</p>
                        </div>
                      </div>
                      <div class="d-flex align-items-center mb-3">
                        <div class="me-3" style="width:40px;height:40px;background:#3b5d50;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                          <i class="fa fa-phone text-white"></i>
                        </div>
                        <div>
                          <h6 class="mb-0 text-muted" style="font-size:12px;">Phone</h6>
                          <p class="mb-0 fw-bold">09502098347</p>
                        </div>
                      </div>
                      <div class="d-flex align-items-center mb-3">
                        <div class="me-3" style="width:40px;height:40px;background:#3b5d50;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                          <i class="fa fa-brands fa-instagram text-white"></i>
                        </div>
                        <div>
                          <h6 class="mb-0 text-muted" style="font-size:12px;">Instagram</h6>
                          <p class="mb-0 fw-bold">@gainftnessclub_09</p>
                        </div>
                      </div>
                      <div class="d-flex align-items-center mb-3">
                        <div class="me-3" style="width:40px;height:40px;background:#3b5d50;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                          <i class="fa fa-envelope text-white"></i>
                        </div>
                        <div>
                          <h6 class="mb-0 text-muted" style="font-size:12px;">Email</h6>
                          <p class="mb-0 fw-bold">gainftnessclub_09@gmail.com</p>
                        </div>
                      </div>
                      <div class="p-3 bg-light rounded mt-3">
                        <h6 class="mb-3 fw-bold"><i class="fa fa-clock me-2" style="color:#3b5d50;"></i> Opening Hours</h6>
                        <div class="d-flex justify-content-between mb-2">
                          <span>Mon - Sat:</span>
                          <span class="fw-bold">5:00 AM - 12:00 PM | 4:00 PM - 10:00 PM</span>
                        </div>
                        <div class="d-flex justify-content-between">
                          <span>Sunday:</span>
                          <span class="fw-bold text-danger">Closed</span>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div id="gymSliderInfo" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner" style="border-radius:10px;overflow:hidden;">
                          <div class="carousel-item active">
                            <img src="images/gym1.png" class="d-block w-100" alt="Gym 1" style="height:300px;object-fit:cover;">
                          </div>
                          <div class="carousel-item">
                            <img src="images/gym2.png" class="d-block w-100" alt="Gym 2" style="height:300px;object-fit:cover;">
                          </div>
                          <div class="carousel-item">
                            <img src="images/gym3.png" class="d-block w-100" alt="Gym 3" style="height:300px;object-fit:cover;">
                          </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#gymSliderInfo" data-bs-slide="prev">
                          <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#gymSliderInfo" data-bs-slide="next">
                          <span class="carousel-control-next-icon"></span>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Location -->
                <div class="tab-pane fade" id="pills-contact" role="tabpanel">
                  <div class="mt-4" style="border-radius:10px;overflow:hidden;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3802.2354425158765!2d83.12032367393775!3d17.639004483291775!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a396d0cf4eb3d73%3A0x6eba1844a826e4eb!2sGAINS%20FITNESS%20CLUB!5e0!3m2!1sen!2sin!4v1764086215987!5m2!1sen!2sin"
                      width="100%" height="350" style="border:0;border-radius:10px;" allowfullscreen="" loading="lazy">
                    </iframe>
                  </div>
                  <p class="mt-3 text-center text-muted">
                    <i class="fa fa-map-marker-alt me-2" style="color:#3b5d50;"></i>
                    Andhra Bank Rd, Desa Pathrunipalem, Visakhapatnam, Andhra Pradesh 531021.
                  </p>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===== END ABOUT ===== -->

  <!-- ===== TESTIMONIALS ===== -->
  <section id="testimonials" class="testimonial-section">
    <div class="container">
      <div class="row mb-5">
        <div class="col-lg-7 mx-auto text-center">
          <h2 class="section-title">What Our Members Say</h2>
          <p class="text-muted">Real results from real people who transformed their lives at Gains Fitness Club.</p>
        </div>
      </div>
      <div class="row justify-content-center g-4">

        <!-- Card 1 -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm" style="border-radius:16px; border:none;">
            <div class="card-body p-4">
              <div class="mb-3" style="color:#f39c12; font-size:18px;">
                ★★★★★
              </div>
              <p class="text-muted mb-4" style="font-style:italic;">"The best gym! Trainers are supportive, equipment is modern, and I've completely transformed my life in just 3 months."</p>
              <div class="d-flex align-items-center">
                <img src="images/member1.png" alt="Rahul Sharma" style="width:50px;height:50px;border-radius:50%;object-fit:cover;margin-right:12px;">
                <div>
                  <h6 class="mb-0 fw-bold">Rahul Sharma</h6>
                  <small class="text-muted">Gym Member · 3 Months</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 2 (highlighted) -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-lg text-white" style="border-radius:16px; border:none; background-color:#3b5d50;">
            <div class="card-body p-4">
              <div class="mb-3" style="color:#f39c12; font-size:18px;">
                ★★★★★
              </div>
              <p class="mb-4" style="font-style:italic; opacity:.9;">"Amazing environment and great workout plans. The diet support and personal coaching made a huge difference. Highly recommended!"</p>
              <div class="d-flex align-items-center">
                <img src="images/member2.png" alt="Priya Patel" style="width:50px;height:50px;border-radius:50%;object-fit:cover;margin-right:12px;">
                <div>
                  <h6 class="mb-0 fw-bold text-white">Piyush Patel</h6>
                  <small style="opacity:.8;">Fitness Enthusiast · 6 Months</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm" style="border-radius:16px; border:none;">
            <div class="card-body p-4">
              <div class="mb-3" style="color:#f39c12; font-size:18px;">
                ★★★★★
              </div>
              <p class="text-muted mb-4" style="font-style:italic;">"Certified trainers, clean facility, and flexible timings — everything I needed. Lost 12kg in 4 months. Best decision ever!"</p>
              <div class="d-flex align-items-center">
                <img src="images/member-1.png" alt="Arjun Mehta" style="width:50px;height:50px;border-radius:50%;object-fit:cover;margin-right:12px;">
                <div>
                  <h6 class="mb-0 fw-bold">Arjun Mehta</h6>
                  <small class="text-muted">Premium Member · 4 Months</small>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- ===== END TESTIMONIALS ===== -->

  <!-- ===== CONTACT FORM ===== -->
  <section id="contact" class="untree_co-section">
    <div class="container">
      <div class="block">
        <div class="row justify-content-center">
          <div class="col-md-8 col-lg-8 pb-4">
            <h2 class="section-title text-center mb-4">Get In Touch</h2>
            <form method="POST" action="landing.php#contact">
              <div class="row">
                <div class="col-12">
                  <div class="form-group">
                    <label class="text-black" for="mname">Name</label>
                    <input type="text" class="form-control" id="mname" name="mname" required>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="text-black" for="mmobile">Mobile</label>
                <input type="number" class="form-control" id="mmobile" name="mmobile" required>
              </div>
              <div class="form-group">
                <label class="text-black" for="memail">Email Address</label>
                <input type="email" class="form-control" id="memail" name="memail" required>
              </div>
              <br>
              <div class="form-group mb-3">
                <label class="text-black">Your Rating</label>
                <div class="star-rating">
                  <input type="radio" id="star5" name="rating" value="5" required><label for="star5">★</label>
                  <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                  <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                  <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                  <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                </div>
              </div>
              <div class="form-group mb-5">
                <label class="text-black" for="mmessage">Your Message</label>
                <textarea class="form-control" id="mmessage" name="mmessage" cols="30" rows="5" required></textarea>
              </div>
              <button type="submit" name="btnSubmit" class="btn btn-primary-hover-outline">Submit</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===== END CONTACT ===== -->

  <!-- ===== FOOTER ===== -->
  <?php include 'footer.php'; ?>
  <!-- ===== END FOOTER ===== -->

  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/tiny-slider.js"></script>
  <script src="js/custom.js"></script>

</body>

</html>