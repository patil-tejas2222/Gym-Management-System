
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Gym Calendar | Gym Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="assets/img/kaiadmin/favicon33.png">

    <!-- Fonts -->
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
        });
    </script>

    <!-- Kaiadmin CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/plugins.min.css">
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css">

    <!-- Calendar CSS -->
    <link rel="stylesheet" href="assets/css/calendar07.css">
</head>

<body>
    <div class="wrapper">

        <!-- SIDEBAR -->
        <?php include 'sideBar.php'; ?>

        <div class="main-panel">
            <div class="main-header">
                <?php include 'neevbar.php'; ?>
            </div>

            <div class="container">
                <div class="page-inner">

                    <h3 class="fw-bold mb-3">Gym Calendar</h3>
                    <div class="row justify-content-md-center">
                        <div class="col-md-8">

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

                                            <div id="editHoliday">Edit</div>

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
                        </div>
                    </div>

                </div>

                <?php include 'footer.php'; ?>

            </div>
        </div>
    </div>

    <!-- JS FILES -->
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/kaiadmin.min.js"></script>

    <!-- CALENDAR JS -->
    <script src="assets/js/calendar07.js"></script>

</body>

</html>