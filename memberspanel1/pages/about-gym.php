<?php
// 1. Browser cache ko block karein taaki back button se page na dikhe
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();

// 2. Security Check (Login hai ya nahi)
if (!isset($_SESSION["member_logged_in"]) || $_SESSION["member_logged_in"] !== true) {
    header("Location: sign-in.php");
    exit();
}

// 3. Database connection include karein
include 'conn.php';

// 4. Session variables ko safe tarike se local variables mein lein
$m_id = $_SESSION["m_id"];

// mysqli_real_escape_string se agar naam mein ' (single quote) hai toh error nahi aayega
$m_name = mysqli_real_escape_string($connection, $_SESSION["m_name"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>About Gym - Gains Fitness Club</title>


    <link rel="stylesheet" href="../assets/css/style.css" />
    <<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/calendar-style.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">



    <style>
        body {
            font-family: "Open Sans", sans-serif !important;
        }

        /* Extra fix for smooth transitions */
        .tab-pane {
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>

<body class="g-sidenav-show bg-gray-100">

    <div class="position-absolute w-100 min-height-300 top-0"
        style="background-image: url('http://localhost/memberspanel1/assets/img/photo-1534438327276-14e5300c3a48.avif'); 
            background-position: center; 
            background-size: cover;">
        <span class="mask bg-primary opacity-6"></span>
    </div>

    <?php include 'sidebar.php'; ?>

    <main class="main-content position-relative border-radius-lg">
        <?php include 'nevbar.php'; ?>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-lg">
                        <div class="card-header pb-0 text-center">
                            <h3 class="font-weight-bolder text-primary">GAINS FITNESS CLUB</h3>
                            <p class="mb-0 text-sm">Empowering Your Fitness Journey Since 2024</p>
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-pills nav-fill p-2 bg-gray-100 rounded-pill position-relative" role="tablist" id="gymTabs">
                                <li class="nav-item">
                                    <a class="nav-link mb-0 px-0 py-2 active btn-custom-tab" data-bs-toggle="tab" href="#pills-home" role="tab">
                                        <i class="fas fa-dumbbell me-2"></i> Our Story
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mb-0 px-0 py-2 btn-custom-tab" data-bs-toggle="tab" href="#pills-profile" role="tab">
                                        <i class="fas fa-info-circle me-2"></i> Gym Info
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mb-0 px-0 py-2 btn-custom-tab" data-bs-toggle="tab" href="#pills-contact" role="tab">
                                        <i class="fas fa-map-marked-alt me-2"></i> Location
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content mt-4">
                                <div class="tab-pane fade show active" id="pills-home" role="tabpanel">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <h4 class="mb-3 font-weight-bold pt-4">Welcome to Gains Fitness Club</h4>
                                            <p class="text-muted">Gains Fitness Club is a modern and fully equipped gym designed to help you achieve your fitness goals. Whether you are a beginner or an advanced athlete, we provide the right environment, high-quality machines, and expert guidance.</p>

                                            <div class="row pt-4">
                                                <div class="col-md-6">
                                                    <h5 class="font-weight-bold">Our Mission</h5>
                                                    <p class="text-sm">To provide a world-class fitness experience that motivates our members to surpass their limits and lead a healthier lifestyle.</p>
                                                    <h5 class="font-weight-bold pt-4">Why Choose Us?</h5>
                                                    <ul class="list-unstyled">
                                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Experienced & certified trainers</li>
                                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Fully equipped strength and cardio area</li>
                                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Clean, safe, and motivating environment</li>
                                                    </ul>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="pills-profile" role="tabpanel">
                                    <div class="row align-items-center pt-4">
                                        <div class="col-md-6 mb-4">

                                            <div class="d-flex align-items-center mb-4">
                                                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                                                <div>
                                                    <h6 class="mb-0 text-sm">Address</h6>
                                                    <p class="mb-0 text-dark font-weight-bold" style="font-size: 0.85rem; line-height: 1.4;">
                                                        Andhra Bank Rd, Desa Pathrunipalem,<br>
                                                        Visakhapatnam, Andhra Pradesh 531021.
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center mb-4">
                                                <div class="info-icon"><i class="fas fa-phone"></i></div>
                                                <div>
                                                    <h6 class="mb-0 text-sm">Phone</h6>
                                                    <p class="mb-0 text-dark font-weight-bold">09502098347</p>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center mb-4">
                                                <div class="info-icon"><i class="fab fa-instagram"></i></div>
                                                <div>
                                                    <h6 class="mb-0 text-sm">Instagram</h6>
                                                    <p class="mb-0 text-dark font-weight-bold">@gainftnessclub_09</p>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center mb-4">
                                                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                                                <div>
                                                    <h6 class="mb-0 text-sm">Email</h6>
                                                    <p class="mb-0 text-dark font-weight-bold">gainftnessclub_09@gmail.com</p>
                                                </div>
                                            </div>

                                            <div class="p-3 bg-gray-100 border-radius-lg mt-4">
                                                <h6 class="mb-3 font-weight-bold"><i class="fas fa-clock me-2"></i> Opening Hours</h6>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Mon - Sat:</span>
                                                    <span class="font-weight-bold text-dark">5:00 AM - 12:00 PM | 4:00 PM - 10:00 PM</span>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span>Sunday:</span>
                                                    <span class="text-danger font-weight-bold">Closed</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div id="gymSliderInfo" class="carousel slide" data-bs-ride="carousel">
                                                <div class="carousel-inner" style="border-radius:10px;">
                                                    <div class="carousel-item active">
                                                        <img src="../assets/img/gym1.png" class="d-block w-100" style="height: 300px; object-fit: cover; border-radius:10px;">
                                                    </div>

                                                    <div class="carousel-item">
                                                        <img src="../assets/img/gym2.png" class="d-block w-100" style="height: 300px; object-fit: cover; border-radius:10px;">
                                                    </div>

                                                    <div class="carousel-item">
                                                        <img src="../assets/img/gym3.png" class="d-block w-100" style="height: 300px; object-fit: cover; border-radius:10px;">
                                                    </div>
                                                </div>

                                                <button class="carousel-control-prev" type="button" data-bs-target="#gymSliderInfo" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Previous</span>
                                                </button>

                                                <button class="carousel-control-next" type="button" data-bs-target="#gymSliderInfo" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Next</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="pills-contact" role="tabpanel">
                                    <div class="card border shadow-none mb-0 mt-5">
                                        <div class="card overflow-hidden">
                                            <iframe
                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3802.2354425158765!2d83.12032367393775!3d17.639004483291775!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a396d0cf4eb3d73%3A0x6eba1844a826e4eb!2sGAINS%20FITNESS%20CLUB!5e0!3m2!1sen!2sin!4v1764086215987!5m2!1sen!2sin"
                                                width="100%"
                                                height="350"
                                                style="border:0; border-radius:10px;"
                                                allowfullscreen=""
                                                loading="lazy">
                                            </iframe>
                                        </div>
                                    </div>
                                    <p class="mt-5 text-sm text-center mb-0">
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                        Andhra Bank Rd, Desa Pathrunipalem, Visakhapatnam, Andhra Pradesh 531021.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include 'footer.php'; ?>
        </div>
    </main>

    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/argon-dashboard.min.js?v=2.0.4"></script>
    <script src="../assets/js/custom.js"></script>
</body>

</html>