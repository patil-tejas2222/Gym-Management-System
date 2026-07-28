<?php
$page = "calendar";
?>
<!DOCTYPE html>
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
    <link rel="stylesheet" href="css/calendar07.css">
    <title>GYM Mangement System </title>
</head>



<body>

    <!-- Start Header/Navigation -->
    <?php include 'header.php' ?>
    <!-- End Header/Navigation -->
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Services</h1>
                        <p class="mb-4">Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="images/couch.png" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br><br><br><br><br><br><br>
    <div class="container my-5">
        <div class="row justify-content-md-center">
            <div class="col-md-8">
                <div class="card-header">
                    <h4 class="card-title">Gym Calendar</h4>

                </div>
            </div>
        </div>
        <div class="row justify-content-md-center">
            <div class="col-md-8">

                <div class="card-body">
                    <div class="elegant-calencar">

                        <!-- LEFT -->
                        <div class="wrap-header">
                            <div class="top-date">
                                <div class="left-month"></div>
                                <div class="head-day"></div>
                            </div>

                            <p id="reset">Today</p>

                            <div class="calendar-note">
                                Note: Working Day
                            </div>
                        </div>

                        <!-- RIGHT -->
                        <div class="calendar-wrap">
                            <div class="button-wrap">
                                <div class="pre-button" id="prev">&#10094;</div>
                                <div class="calendar-title">
                                    <span class="center-month"></span>
                                </div>
                                <div class="next-button" id="next">&#10095;</div>
                            </div>

                            <table id="calendar-body">
                                <thead>
                                    <tr>
                                        <th>Sun</th>
                                        <th>Mon</th>
                                        <th>Tue</th>
                                        <th>Wed</th>
                                        <th>Thu</th>
                                        <th>Fri</th>
                                        <th>Sat</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <?php include "footer.php"; ?>

    <!-- JS -->
    <script src="js/core/jquery-3.7.1.min.js"></script>
    <script src="js/kaiadmin.min.js"></script>
    <script src="js/calendar07.js"></script>

</body>

</html>