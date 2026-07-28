<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="favicon.png">
    <title>GYM Mangement System</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="css/calendar07.css">

</head>

<body>

    <!-- HEADER -->
    <?php include 'header.php'; ?>




    <!-- HERO SECTION -->
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>Gym Calendar</h1>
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
    <br><br> <br>

    <!-- WORKOUT LIST SECTION -->
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Calendar #07</h4>
        </div>

        <div class="card-body">
            <div class="elegant-calencar">

                <!-- LEFT PANEL -->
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

                <!-- RIGHT PANEL -->
                <div class="calendar-wrap">

                    <div class="button-wrap">
                        <div class="pre-button" id="prev">
                            <i class="fa fa-chevron-left"></i>
                        </div>

                        <div class="calendar-title">
                            <span class="center-month"></span>
                        </div>

                        <div class="next-button" id="next">
                            <i class="fa fa-chevron-right"></i>
                        </div>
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



    <!-- FOOTER -->
    <?php include 'footer.php'; ?>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/calendar07.js"></script>
</body>

</html>