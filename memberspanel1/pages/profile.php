<?php

// 1. Browser cache block
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();
include 'conn.php';

if (!isset($_SESSION["member_logged_in"]) || $_SESSION["member_logged_in"] !== true) {
  header("Location: sign-in.php");
  exit();
}

$m_id = $_SESSION["m_id"];
$query = "SELECT * FROM members WHERE id = '$m_id'";
$result = mysqli_query($connection, $query);
$userData = mysqli_fetch_assoc($result);

$full_name = $userData['Name'];
$email     = $userData['Email'];
$contact   = $userData['Contactno'];
$plan      = $userData['membership_plan'];
$user_img  = $userData['image'];

// --- 1. ATTENDANCE LOGIC ---
$att_query = "SELECT attendance_date, entry_time, time_slot FROM attendance WHERE member_id = '$m_id' ORDER BY attendance_date DESC";
$att_result = mysqli_query($connection, $att_query);

$attendance_data = [];
$last_entry = "No record yet";
$first = true;

while ($row = mysqli_fetch_assoc($att_result)) {
  $date_key = $row['attendance_date'];
  $attendance_data[$date_key] = [
    "time" => date("h:i A", strtotime($row['entry_time'])),
    "slot" => $row['time_slot']
  ];
  if ($first) {
    $last_entry = date("h:i A", strtotime($row['entry_time'])) . " on " . date("d M", strtotime($row['attendance_date']));
    $first = false;
  }
}

// --- 2. HOLIDAY LOGIC ---
$holiday_query = "SELECT holiday_date, reason FROM gym_holidays WHERE is_holiday = 1";
$holiday_result = mysqli_query($connection, $holiday_query);
$holidays = [];
while ($h_row = mysqli_fetch_assoc($holiday_result)) {
  $holidays[$h_row['holiday_date']] = $h_row['reason'];
}

$base_url = "http://localhost/adminpanel1/uploads/";
$profile_pic = (!empty($user_img)) ? $base_url . $user_img : "../assets/img/team-2.jpg";
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="../assets/img/favicon33.png">
  <title>My Profile | Gains Fitness</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/calendar-style.css">
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    #dateInfoBox {
      background: #f8f9fe;
      border: 1px dashed #5e72e4;
      border-radius: 10px;
      padding: 15px;
      margin-top: 15px;
      font-size: 13px;
      min-height: 80px;
      color: #525f7f;
    }

    .form-control:disabled,
    .form-control[readonly] {
      background-color: #fff;
      opacity: 1;
    }

    .avatar-xl img {
      width: 80px;
      height: 80px;
      object-fit: cover;
    }
    #photo-edit-wrapper {
    position: absolute;
    bottom: 5px;
    right: 5px;
    z-index: 10;

}

.avatar-xl {
    position: relative;
    display: inline-block;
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

  <?php include "sidebar.php" ?>

  <div class="main-content position-relative max-height-vh-100 h-100">
    <?php include "nevbar.php" ?>

    <div class="container-fluid py-4 mt-8">
      <div class="row">

        <div class="col-md-8">

          <div class="card shadow-lg mb-4">
            <div class="card-body p-3">
              <div class="row gx-4 align-items-center">
                <div class="col-auto">
                  <div class="avatar avatar-xl position-relative">
                    <img src="<?php echo $profile_pic; ?>" id="profile-preview" class="border-radius-lg shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">

                    <div id="photo-edit-wrapper" class="d-none">
                      <label for="profile_img" class="btn btn-sm btn-icon-only bg-gradient-primary position-absolute bottom-0 end-0 mb-n2 me-n2 shadow-sm">
                        <i class="fa fa-plus text-white" style="font-size: 10px;" ></i>
                      </label>
                      <input type="file" name="profile_img" id="profile_img" form="profileForm" class="d-none" accept="image/*" onchange="previewImage(this)">
                    </div>
                  </div>
                </div>
                <div class="col-auto my-auto">
                  <div class="h-100">
                    <h5 class="mb-1"><?php echo htmlspecialchars($full_name); ?></h5>
                    <p class="mb-0 font-weight-bold text-sm text-primary text-uppercase"><?php echo htmlspecialchars($plan); ?> MEMBER</p>
                  </div>
                </div>
                <div class="col-auto ms-md-auto d-none d-md-block" style="border-left: 1px solid #eee; height: 50px;"></div>
                <div class="col-md-4 my-auto ms-auto">
                  <div class="d-flex align-items-center">
                    <div class="numbers me-3">
                      <p class="text-xs mb-0 text-uppercase font-weight-bold text-muted">Active Plan Status</p>
                      <h6 class="font-weight-bolder mb-0"><?php echo $plan; ?> Plan</h6>
                      <p class="mb-0 text-xs">
                        <span class="text-success font-weight-bolder">ID:</span> #<?php echo str_pad($m_id, 4, '0', STR_PAD_LEFT); ?>
                      </p>
                    </div>
                    <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle ms-auto">
                      <i class="ni ni-calendar-grid-58 text-white opacity-10"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <div class="card shadow-lg mb-4">
            <div class="card-header pb-0">
              <div class="d-flex align-items-center">
                <p class="mb-0 font-weight-bold">Personal Details</p>
                <button type="button" id="edit-btn" class="btn btn-primary btn-sm ms-auto" onclick="enableEditing()">Edit Profile</button>
              </div>
            </div>
            <div class="card-body">
              <form action="profile_update.php" method="POST" id="profileForm" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label">Full Name</label>
                      <input name="full_name" class="form-control editable-field" type="text" value="<?php echo htmlspecialchars($full_name); ?>" readonly>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label">Email address</label>
                      <input name="email" class="form-control" type="email" value="<?php echo htmlspecialchars($email); ?>" readonly style="background-color: #e9ecef;">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label">Contact Number</label>
                      <input name="contact" class="form-control editable-field" type="text" value="<?php echo htmlspecialchars($contact); ?>" readonly>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label">Membership Plan</label>
                      <input class="form-control" type="text" value="<?php echo htmlspecialchars($plan); ?>" readonly style="background-color: #e9ecef;">
                      <small class="text-muted">* Contact admin to change plan</small>
                    </div>
                  </div>
                </div>

                <div class="row mt-3 d-none" id="save-section">
                  <div class="col-md-12 text-end">
                    <button type="submit" name="save_profile" class="btn btn-success btn-sm">Save Changes</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location.reload()">Cancel</button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <script>
            function enableEditing() {
              // Sirf un fields ko pakdega jinhe humne 'editable-field' class di hai
              const fields = document.querySelectorAll('.editable-field');

              fields.forEach(field => {
                field.removeAttribute('readonly');
                field.style.border = "2px solid #5e72e4"; // Border color change taaki highlight ho
                field.style.backgroundColor = "#fff";
              });

              // Button toggle
              document.getElementById('edit-btn').classList.add('d-none');
              document.getElementById('save-section').classList.remove('d-none');
            }
          </script>
        </div>
        <div class="col-md-4">
          <div class="card mini-calendar-card shadow-sm">
            <div class="cal-header">
              <i class="fas fa-chevron-left nav-btn" onclick="changeMonth(-1, <?php echo htmlspecialchars(json_encode($attendance_data)); ?>, <?php echo htmlspecialchars(json_encode($holidays)); ?>)"></i>
              <span id="calMonthYear"></span>
              <i class="fas fa-chevron-right nav-btn" onclick="changeMonth(1, <?php echo htmlspecialchars(json_encode($attendance_data)); ?>, <?php echo htmlspecialchars(json_encode($holidays)); ?>)"></i>
            </div>

            <table class="cal-table">
              <thead>
                <tr>
                  <th>Mo</th>
                  <th>Tu</th>
                  <th>We</th>
                  <th>Th</th>
                  <th>Fr</th>
                  <th>Sa</th>
                  <th>Su</th>
                </tr>
              </thead>
              <tbody id="miniCalBody"></tbody>
            </table>

            <div class="legend mt-3">
              <span class="text-xs font-weight-bold text-success me-2">
                <i class="fas fa-circle"></i> Present
              </span>
              <span class="text-xs font-weight-bold me-2" style="color: #5e72e4;">
                <i class="fas fa-circle"></i> Today
              </span>
              <span class="text-xs font-weight-bold text-danger">
                <i class="fas fa-circle"></i> Holiday
              </span>
            </div>
            <div id="dateInfoBox" class="text-center d-flex align-items-center justify-content-center flex-column">
              <i class="fas fa-calendar-alt mb-2 opacity-5" style="font-size: 20px;"></i>
              <span>Click a date for info</span>
            </div>

            <div class="last-visit-box mt-3">
              <i class="fas fa-clock text-primary me-3"></i>
              <div>
                <p class="text-xs text-muted mb-0">Last Check-in</p>
                <p class="text-sm font-weight-bold mb-0"><?php echo $last_entry; ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var iconNavbarSidenav = document.getElementById('iconNavbarSidenav');
      var body = document.body;
      var sidenav = document.getElementById('sidenav-main');

      if (iconNavbarSidenav) {
        iconNavbarSidenav.addEventListener("click", function() {
          // Argon mein mobile sidebar dikhane ke liye ye class toggle karni padti hai
          if (body.classList.contains('g-sidenav-pinned')) {
            body.classList.remove('g-sidenav-pinned');
            body.classList.add('g-sidenav-hidden'); // Optional
          } else {
            body.classList.add('g-sidenav-pinned');
            body.classList.remove('g-sidenav-hidden');
          }
        });
      }
    });
  </script>
  <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/calendar-logic.js"></script>
  <script src="../assets/js/core/custom.js"></script>
  

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const attData = <?php echo json_encode($attendance_data); ?>;
      const hDates = <?php echo json_encode($holidays); ?>;
      renderCalendar(currMonth, currYear, attData, hDates);
    });
    // Global function taaki HTML isse access kar sake
    window.enableEditing = function() {
      console.log("Edit mode enabled");

      // Inputs unlock karein
      const fields = document.querySelectorAll('.editable-field');
      fields.forEach(field => {
        field.removeAttribute('readonly');
        field.style.border = "2px solid #5e72e4";
      });

      // Plus icon dikhao
      const plusIcon = document.getElementById('photo-edit-wrapper');
      if (plusIcon) plusIcon.classList.remove('d-none');

      // Buttons toggle
      document.getElementById('edit-btn').classList.add('d-none');
      document.getElementById('save-section').classList.remove('d-none');
    };

    window.previewImage = function(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('profile-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
      }
    };
  </script>
</body>

</html>