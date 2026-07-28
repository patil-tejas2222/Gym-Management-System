<?php
include 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Add Trainer - Gym Management</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" type="image/svg+xml" href="assets/img/kaiadmin/favicon33.png">

    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
</head>

<body>
    <div class="wrapper">
        <?php include 'sideBar.php'; ?>
        <div class="main-panel">
            <div class="main-header">
                <?php include 'neevbar.php'; ?>
            </div>

            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Trainer Management</h3>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">Add New Trainer Details</div>
                                </div>
                                <form action="trainer_insert.php" method="POST" enctype="multipart/form-data">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 col-lg-4">
                                                <div class="form-group">
                                                    <label for="name">Trainer Full Name</label>
                                                    <input type="text" class="form-control" name="tname" placeholder="Enter Full Name" required />
                                                </div>
                                                <div class="form-group">
                                                    <label for="email">Email Address</label>
                                                    <input type="email" class="form-control" name="temail" placeholder="Enter Email" />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-4">
                                                <div class="form-group">
                                                    <label>Specialization</label>
                                                    <select class="form-select" name="tspecial">
                                                        <option>General Trainer</option>
                                                        <option>Yoga Expert</option>
                                                        <option>Zumba / Dance</option>
                                                        <option>Bodybuilding Coach</option>
                                                        <option>Nutritionist</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Shift</label>
                                                    <select class="form-select" name="tshift">
                                                        <option value="Morning">Morning</option>
                                                        <option value="Evening">Evening</option>
                                                        <option value="Full Time">Full Time</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-4">
                                                <div class="form-group">
                                                    <label for="experience">Experience (Years)</label>
                                                    <select class="form-select" name="texp" id="experience" required>
                                                        <option value="">Select Experience</option>
                                                        <option value="Fresher">Fresher (0 Years)</option>
                                                        <?php
                                                        // 1 se 25 tak auto dropdown banega
                                                        for ($i = 1; $i <= 25; $i++) {
                                                            echo "<option value='$i'>$i Years</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Contact Number</label>
                                                    <input type="text" class="form-control" name="tcontact" placeholder="Phone Number" required />
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-4">
                                                <div class="form-group">
                                                    <label>Trainer Photo</label>
                                                    <input type="file" class="form-control" name="tphoto" accept="image/*" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="card-action">
                                        <button type="submit" name="btnSaveTrainer" class="btn btn-success">Add Trainer</button>
                                        <button type="reset" class="btn btn-danger">Reset Form</button>
                                    </div>
                                    
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include 'footer.php' ?>
        </div>
    </div>

    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/kaiadmin.min.js"></script>
</body>

</html>