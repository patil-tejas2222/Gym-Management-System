<?php



include 'conn.php';



?>










<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Gains Fitness Club</title>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport" />
    <link
        rel="icon"
        href="assets/img/kaiadmin/favicon33.png"
        type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="assets/css/demo.css" />

    <style>
        #gymSlider {
            max-width: 500px;
            /* slider width */
            margin-right: 0;
            /* left align */
            margin-left: auto;
            /* optional */
        }

        #gymSlider img {
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
        }

        .profile-info p {
            margin-bottom: 10px;
            font-size: 15px;
        }

        .profile-info h4 {
            font-weight: 600;
        }
    </style>


</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'sideBar.php'; ?>
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <!-- Logo Header -->
                    <div class="logo-header" data-background-color="dark">
                        <a href="index.html" class="logo">
                            <img
                                src="assets\img\kaiadmin\logo_light.png"
                                alt="navbar brand"
                                class="navbar-brand"
                                height="20" />
                        </a>
                        <div class="nav-toggle">
                            <button class="btn btn-toggle toggle-sidebar">
                                <i class="gg-menu-right"></i>
                            </button>
                            <button class="btn btn-toggle sidenav-toggler">
                                <i class="gg-menu-left"></i>
                            </button>
                        </div>
                        <button class="topbar-toggler more">
                            <i class="gg-more-vertical-alt"></i>
                        </button>
                    </div>
                    <!-- End Logo Header -->
                </div>
                <!-- Navbar Header -->
                <?php include 'neevbar.php'; ?>
                <!-- End Navbar -->
            </div>
            <!-- container string !-->
            <div class="container">
                <div class="page-inner">
                  

                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <center>
                                    <h4 class="card-title">GAINS FITNESS CLUB</h4>
                                </center>
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-pills nav-secondary nav-pills-no-bd" id="pills-tab-without-border" role="tablist">
                                    
                                    <li class="nav-item">
                                        <a class="nav-link active" id="pills-profile-tab-nobd" data-bs-toggle="pill" href="#pills-profile-nobd" role="tab" aria-controls="pills-profile-nobd" aria-selected="false">Profile</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="pills-contact-tab-nobd" data-bs-toggle="pill" href="#pills-contact-nobd" role="tab" aria-controls="pills-contact-nobd" aria-selected="false">Location</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link " id="pills-home-tab-nobd" data-bs-toggle="pill" href="#pills-home-nobd" role="tab" aria-controls="pills-home-nobd" aria-selected="true">Home</a>
                                    </li>
                                </ul>
                                <div class="tab-content mt-2 mb-3" id="pills-without-border-tabContent">

                                    <div class="tab-pane fade show " id="pills-home-nobd" role="tabpanel" aria-labelledby="pills-home-tab-nobd">
                                        <h2>Welcome to Gains Fitness Club</h2>
                                        <p>
                                            Gains Fitness Club is a modern and fully equipped gym designed to help you achieve your fitness goals. Whether you are a beginner or an advanced athlete, we provide the right environment, high-quality machines, and expert guidance to support your journey.

                                            Our certified trainers help you with strength training, weight loss, muscle building, cardio workouts, and personalized fitness routines. We believe in discipline, consistency, and motivating every member to become the best version of themselves.</p>

                                        <p>
                                        <h2>Why Choose Us?</h2>

                                        <div>• Experienced & certified trainers</div>

                                        <div>• Fully equipped strength and cardio aread </div>

                                        <div>• Clean, safe, and motivating environment </div>

                                        <div>• Personal training & diet guidance available</div>

                                        <div>• Friendly and supportive fitness community </div>

                                        Join us and start transforming your body—and your lifestyle—today!</p>
                                    </div>

                                    <div class="tab-pane fade show active" id="pills-profile-nobd" role="tabpanel" aria-labelledby="pills-profile-tab-nobd">


                                        <div class="row">

                                            <div class="col-md-6">
                                                <!-- Yaha yeh text paste karna hai -->

                                                <div class="profile-info">
                                                    <div class="profile-info">
                                                        <h4 class="mb-3">Gym Information</h4>

                                                        <p>
                                                            <i class="fas fa-map-marker-alt" style="margin-right:7px;"></i>
                                                            <strong>Address:</strong><br>
                                                            Andhra Bank Rd, Desa Pathrunipalem, Visakhapatnam, Andhra Pradesh 531021.
                                                        </p>


                                                        <p>
                                                            <i class="fas fa-phone" style="margin-right:7px;"></i>
                                                            <strong>Phone:</strong><br>
                                                            09502098347
                                                        </p>

                                                        <p>
                                                            <i class="fab fa-instagram " style="margin-right:7px;"></i>
                                                            <strong> Instagram:</strong><br>
                                                            @gainftnessclub_09
                                                        </p>

                                                        <p>
                                                            <i class="fas fa-envelope  " style="margin-right:7px;"></i>
                                                            <strong>Email:</strong><br>
                                                            gainftnessclub_09@gmail.com
                                                        </p>

                                                        <p>
                                                            <i class="fas fa-clock" style="margin-right:7px;"></i>
                                                            <strong>Timing:</strong><br>
                                                            Mon–Sat:
                                                            5 am–12 pm
                                                            4–10 pm<br>
                                                            Sunday: Closed
                                                        </p>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div id="gymSlider" class="carousel slide" data-bs-ride="carousel">

                                                    <div class="carousel-inner">
                                                        <div class="carousel-item active">
                                                            <img src="assets/img/gym1.png" class="d-block w-100" style="border-radius:10px;">
                                                        </div>

                                                        <div class="carousel-item">
                                                            <img src="assets/img/gym2.png" class="d-block w-100" style="border-radius:10px;">
                                                        </div>

                                                        <div class="carousel-item">
                                                            <img src="assets/img/gym3.png" class="d-block w-100" style="border-radius:10px;">
                                                        </div>
                                                    </div>

                                                    <!-- Controls -->
                                                    <button class="carousel-control-prev" type="button" data-bs-target="#gymSlider" data-bs-slide="prev">
                                                        <span class="carousel-control-prev-icon"></span>
                                                    </button>

                                                    <button class="carousel-control-next" type="button" data-bs-target="#gymSlider" data-bs-slide="next">
                                                        <span class="carousel-control-next-icon"></span>
                                                    </button>


                                                </div>
                                            </div>

                                        </div>


                                    </div>

                                    <div class="tab-pane fade" id="pills-contact-nobd" role="tabpanel" aria-labelledby="pills-contact-tab-nobd">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title">Our Location</h4>
                                            </div>
                                            <div class="card-body">
                                                <iframe
                                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3802.2354425158765!2d83.12032367393775!3d17.639004483291775!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a396d0cf4eb3d73%3A0x6eba1844a826e4eb!2sGAINS%20FITNESS%20CLUB!5e0!3m2!1sen!2sin!4v1764086215987!5m2!1sen!2sin"
                                                    width="100%"
                                                    height="450"
                                                    style="border:0; border-radius:10px;"
                                                    allowfullscreen=""
                                                    loading="lazy">
                                                </iframe>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <?php include 'footer.php' ?>
        </div>


       

        <!-- Custom template | don't include it in your project! 
        <div class="custom-template">
            <div class="title">Settings</div>
            <div class="custom-content">
                <div class="switcher">
                    <div class="switch-block">
                        <h4>Logo Header</h4>
                        <div class="btnSwitch">
                            <button
                                type="button"
                                class="selected changeLogoHeaderColor"
                                data-color="dark"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="blue"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="purple"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="light-blue"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="green"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="orange"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="red"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="white"></button>
                            <br />
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="dark2"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="blue2"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="purple2"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="light-blue2"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="green2"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="orange2"></button>
                            <button
                                type="button"
                                class="changeLogoHeaderColor"
                                data-color="red2"></button>
                        </div>
                    </div>
                    <div class="switch-block">
                        <h4>Navbar Header</h4>
                        <div class="btnSwitch">
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="dark"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="blue"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="purple"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="light-blue"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="green"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="orange"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="red"></button>
                            <button
                                type="button"
                                class="selected changeTopBarColor"
                                data-color="white"></button>
                            <br />
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="dark2"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="blue2"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="purple2"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="light-blue2"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="green2"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="orange2"></button>
                            <button
                                type="button"
                                class="changeTopBarColor"
                                data-color="red2"></button>
                        </div>
                    </div>
                    <div class="switch-block">
                        <h4>Sidebar</h4>
                        <div class="btnSwitch">
                            <button
                                type="button"
                                class="changeSideBarColor"
                                data-color="white"></button>
                            <button
                                type="button"
                                class="selected changeSideBarColor"
                                data-color="dark"></button>
                            <button
                                type="button"
                                class="changeSideBarColor"
                                data-color="dark2"></button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="custom-toggle">
                <i class="icon-settings"></i>
            </div>
        </div>
         End Custom template -->
    </div>
    <!--   Core JS Files   -->
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="assets/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="assets/js/setting-demo.js"></script>
    <script src="assets/js/demo.js"></script>
    <script>
        $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#177dff",
            fillColor: "rgba(23, 125, 255, 0.14)",
        });

        $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#f3545d",
            fillColor: "rgba(243, 84, 93, .14)",
        });

        $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#ffa534",
            fillColor: "rgba(255, 165, 52, .14)",
        });
    </script>
</body>


</html>