<?php
include 'conn.php';

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST["btnSubmit"])) {
    // Sanitize Inputs
    $mName_val = mysqli_real_escape_string($connection, $_POST["mName"]);
    $mEmail_val = mysqli_real_escape_string($connection, $_POST["mEmail"]);
    $mPassword_val = mysqli_real_escape_string($connection, $_POST["mPassword"]);
    $mContectno_val = mysqli_real_escape_string($connection, $_POST["mContectno"]);
    $mSpecialization = mysqli_real_escape_string($connection, $_POST["specialization"]);
    $mTrainerID = mysqli_real_escape_string($connection, $_POST["trainer_id"]);
    $mPlan = mysqli_real_escape_string($connection, $_POST["membership_plan"]);

    // --- EXPIRY DATE CALCULATION LOGIC ---
    $start_date = date('Y-m-d'); // Aaj ki date se shuru hoga
    $months = 0;

    // Plan ke mutabik months decide karein
    if ($mPlan == "Monthly") {
        $months = 1;
    } elseif ($mPlan == "Quarterly") {
        $months = 3;
    } elseif ($mPlan == "Yearly") {
        $months = 12;
    }

    // Aaj ki date mein months add karke expiry nikaalein
    $expiry_date = date('Y-m-d', strtotime("+$months months", strtotime($start_date)));

    // --- IMAGE PATH SETUP ---
    $targetDirAdmin = "uploads/";
    $targetDirMember = "C:/wamp64/www/memberspanel1/assets/img/";

    // Check and create folders if they don't exist
    if (!is_dir($targetDirAdmin)) { mkdir($targetDirAdmin, 0777, true); }
    if (!is_dir($targetDirMember)) { mkdir($targetDirMember, 0777, true); }

    if (isset($_FILES['mImage']) && $_FILES['mImage']['error'] == 0) {
        $imageName = $_FILES['mImage']['name'];
        $tempName = $_FILES['mImage']['tmp_name'];

        // Unique Name setup
        $ext = pathinfo($imageName, PATHINFO_EXTENSION);
        $newFileName = "MEM_" . time() . "." . $ext;
        
        $uploadPathAdmin = $targetDirAdmin . $newFileName;
        $uploadPathMember = $targetDirMember . $newFileName;

        // 1. Admin folder mein upload karein
        if (move_uploaded_file($tempName, $uploadPathAdmin)) {
            
            // 2. Member folder mein copy karein
            if (copy($uploadPathAdmin, $uploadPathMember)) {
                
                // Database Insert Query (Ab expiry_date bhi save hogi)
                $sql = "INSERT INTO members (Name, Email, password, Contactno, specialization, trainer_id, membership_plan, expiry_date, status, image) 
                        VALUES ('$mName_val', '$mEmail_val', '$mPassword_val', '$mContectno_val', '$mSpecialization', '$mTrainerID', '$mPlan', '$expiry_date', 'Active', '$newFileName')";

                $result = mysqli_query($connection, $sql);
                if ($result) {
                    echo "<script>alert('Member added successfully! Plan Expires on: $expiry_date'); window.location='members_view.php';</script>";
                    exit();
                } else {
                    echo "<div class='alert alert-danger'>DB Error: " . mysqli_error($connection) . "</div>";
                }
            } else {
                echo "<script>alert('Error copying image to Member Panel.');</script>";
            }
        } else {
            echo "<script>alert('Failed to upload image to Admin folder.');</script>";
        }
    } else {
        echo "<script>alert('Please select a valid image.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Gym Management System - Add Member</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" type="image/svg+xml" href="assets/img/kaiadmin/favicon33.png">

  <script src="assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: { families: ["Public Sans:300,400,500,600,700"] },
      custom: {
        families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
        urls: ["assets/css/fonts.min.css"],
      },
      active: function() { sessionStorage.fonts = true; },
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
            <h3 class="fw-bold mb-3">Member Management</h3>
          </div>
          <div class="row justify-content-md-center">
            <div class="col-md-10">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">Register New Member</div>
                </div>
                <form id="form1" method="POST" action="" enctype="multipart/form-data">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Profile Image <span class="text-danger">*</span></label>
                          <input type="file" class="form-control" name="mImage" accept="image/*" required />
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Full Name <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" placeholder="Enter Name" name="mName" required />
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Email Address <span class="text-danger">*</span></label>
                          <input type="email" class="form-control" placeholder="Enter Email" name="mEmail" required />
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Login Password <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" placeholder="Set Password" name="mPassword" required />
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Contact No <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" placeholder="Enter Contact" name="mContectno" required />
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Specialization</label>
                          <select name="specialization" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Yoga">Yoga</option>
                            <option value="Bodybuilding">Bodybuilding</option>
                            <option value="Zumba">Zumba</option>
                            <option value="Weight Loss">Weight Loss</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Assign Trainer</label>
                          <select name="trainer_id" class="form-select" required>
                            <option value="">-- Choose Trainer --</option>
                            <?php
                            $t_res = mysqli_query($connection, "SELECT * FROM trainers");
                            while ($t = mysqli_fetch_assoc($t_res)) {
                              echo "<option value='" . $t['trainer_id'] . "'>" . $t['trainer_name'] . "</option>";
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Membership Plan</label>
                          <select name="membership_plan" class="form-select">
                            <option value="Monthly">Monthly</option>
                            <option value="Quarterly">Quarterly</option>
                            <option value="Yearly">Yearly</option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-action">
                    <button type="submit" name="btnSubmit" class="btn btn-success btn-lg">Add Member</button>
                    <button type="reset" class="btn btn-danger btn-lg">Reset Form</button>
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