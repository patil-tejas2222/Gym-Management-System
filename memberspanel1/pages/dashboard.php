<?php
// 1. Browser cache ko block karein (Back button protection)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();

// 2. Security Check (Agar session nahi hai toh sign-in par bhejo)
if (!isset($_SESSION["member_logged_in"]) || $_SESSION["member_logged_in"] !== true) {
  header("Location: sign-in.php");
  exit();
}

include 'conn.php';

$m_id = $_SESSION["m_id"];
$member_name = $_SESSION["m_name"];

// Logic include (Consistency score aur labels yahan se aayenge)
include 'includes/chart_logic.php';

$query = "SELECT m.*, t.trainer_name, DATEDIFF(m.expiry_date, CURDATE()) AS days_remaining 
          FROM members m 
          LEFT JOIN trainers t ON m.trainer_id = t.trainer_id 
          WHERE m.id = '$m_id'";
$result = mysqli_query($connection, $query);
$row = mysqli_fetch_assoc($result);

$plan = $row['membership_plan'] ?? "N/A";
$trainer = $row['trainer_name'] ?? "Not Assigned";
$specialization = $row['specialization'] ?? "General";
$expiry_date = $row['expiry_date'];
$days_left = $row['days_remaining'];

// Card Count
$current_month = date('m');
$current_year = date('Y');
$att_count_query = "SELECT COUNT(*) as total FROM attendance 
                    WHERE member_id = '$m_id' 
                    AND MONTH(attendance_date) = '$current_month' 
                    AND YEAR(attendance_date) = '$current_year'";
$att_res = mysqli_query($connection, $att_count_query);
$att_data = mysqli_fetch_assoc($att_res);
$total_present = $att_data['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Gains Fitness Club | Member Dashboard</title>

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="g-sidenav-show bg-gray-100">
  <div class="min-height-300 position-absolute w-100 top-0"
    style="background-image: url('http://localhost/memberspanel1/assets/img/photo-1534438327276-14e5300c3a48.avif'); 
              background-size: cover; 
              background-position: center; 
              background-repeat: no-repeat;">
    <span class="mask bg-primary opacity-6"></span>
  </div>

  <?php include "sidebar.php" ?>
  <main class="main-content position-relative border-radius-lg">
    <?php include "nevbar.php" ?>
    <div class="container-fluid py-4">
      <?php if (isset($_GET['msg'])): ?>
        <script>
          window.addEventListener('load', function() {
            Swal.fire({
              icon: 'success',
              title: 'Success!',
              text: '<?php echo htmlspecialchars($_GET['msg']); ?>',
              timer: 3000,
              showConfirmButton: false,
              background: '#fff',
              backdrop: `rgba(0,0,123,0.4)` // Isse background thoda blur aur premium dikhega
            });

            // Blue bar ko dobara aane se rokne ke liye URL clean karein
            if (window.history.replaceState) {
              const url = new URL(window.location.href);
              url.searchParams.delete('msg');
              window.history.replaceState({}, '', url.href);
            }
          });
        </script>
      <?php endif; ?>
      <div class="container-fluid py-4">
        <div class="row">
          <div class="col-12">
            <?php if ($days_left <= 0): ?>
              <div class="alert alert-danger text-white border-0 shadow-lg mb-4" style="border-radius: 15px; background: linear-gradient(310deg, #ea0606 0%, #ff667c 100%);">
                <div class="d-flex align-items-center p-2">
                  <i class="fas fa-exclamation-triangle me-3 fa-2x"></i>
                  <div>
                    <h6 class="text-white mb-1" style="font-size: 1.1rem;">Your Membership has Expired!</h6>
                    <p class="text-sm mb-0 opacity-8">Please renew your plan to continue using gym services.</p>
                  </div>
                  <a href="payment_add.php" class="btn btn-white btn-md ms-auto mb-0 px-4 py-2 font-weight-bold" style="border-radius: 10px; color: #ea0606 !important;">Renew Now</a>
                </div>
              </div>
            <?php elseif ($days_left <= 5): ?>
              <div class="alert alert-warning text-white border-0 shadow-lg mb-4" style="border-radius: 15px; background: linear-gradient(310deg, #fb6340 0%, #fbb140 100%);">
                <div class="d-flex align-items-center p-2">
                  <i class="fas fa-clock me-3 fa-2x text-white"></i>
                  <div>
                    <h6 class="text-white mb-1" style="font-size: 1.1rem;">Membership Expiring Soon!</h6>
                    <p class="text-sm mb-0 text-white opacity-9">Only <b><?php echo $days_left; ?> days</b> left. Keep up the grind!</p>
                  </div>
                  <a href="payment_add.php" class="btn btn-dark btn-md ms-auto mb-0 px-4 py-2 font-weight-bold text-white" style="border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">Pay Now</a>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
        <div class="row">
          <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
              <div class="card-body p-3">
                <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Days Remaining</p>
                <div class="d-flex align-items-center mt-2">
                  <div class="icon icon-shape <?php echo ($days_left <= 5) ? 'bg-gradient-danger shadow-danger' : 'bg-gradient-warning shadow-warning'; ?> text-center rounded-circle me-3">
                    <i class="fas fa-calendar text-lg opacity-10"></i>
                  </div>
                  <div>
                    <h5 class="font-weight-bolder mb-0 <?php echo ($days_left <= 5) ? 'text-danger' : ''; ?>">
                      <?php echo ($days_left > 0) ? $days_left . " Days" : "Plan Expired"; ?>
                    </h5>
                    <p class="text-xs mb-0">Exp: <b><?php echo date('d M, Y', strtotime($expiry_date)); ?></b></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
              <div class="card-body p-3">
                <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Current Goal</p>
                <div class="d-flex align-items-center mt-2">
                  <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle me-3">
                    <i class="ni ni-user-run text-lg opacity-10"></i>
                  </div>
                  <div>
                    <h5 class="font-weight-bolder mb-0 text-success"><?php echo $specialization; ?></h5>
                    <p class="text-xs mb-0">Training Mode</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
              <div class="card-body p-3">
                <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Attendance (Month)</p>
                <div class="d-flex align-items-center mt-2">
                  <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle me-3">
                    <i class="ni ni-calendar-grid-58 text-lg opacity-10"></i>
                  </div>
                  <div>
                    <h5 class="font-weight-bolder mb-0"><?php echo $total_present; ?> Days</h5>
                    <p class="text-xs mb-0">Monthly Progress</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
              <div class="card-body p-3">
                <p class="text-sm mb-0 text-uppercase font-weight-bold text-muted">Trainer</p>
                <div class="d-flex align-items-center mt-2">
                  <div class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle me-3">
                    <i class="ni ni-badge text-lg opacity-10"></i>
                  </div>
                  <div>
                    <h5 class="font-weight-bolder mb-0"><?php echo $trainer; ?></h5>
                    <p class="text-xs mb-0">Fitness Expert</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-4">
          <div class="col-lg-4 mb-4">
            <div class="card shadow-sm h-100" style="border-radius: 15px;">
              <div class="card-body text-center d-flex flex-column justify-content-center">
                <h6 class="text-uppercase text-muted text-sm font-weight-bold">Consistency Score</h6>
                <div class="chart-container mt-3" style="position: relative; height:200px;">
                  <div style="position: absolute; width: 100%; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                    <h3 class="mb-0"><?php echo (int)$consistency_score = ($present_days > 0) ? ($present_days / 25) * 100 : 0; ?>%</h3>
                  </div>
                  <canvas id="consistencyChart"></canvas>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-8 mb-4">
            <div class="card shadow-sm h-100" style="border-radius: 15px;">
              <div class="card-header pb-0 bg-transparent border-0">
                <h6 class="text-uppercase text-muted text-sm font-weight-bold">Weekly Activity</h6>
              </div>
              <div class="card-body">
                <canvas id="weeklyChart" height="220"></canvas>
              </div>
            </div>
          </div>
        </div>

        <?php include 'footer.php' ?>
      </div>
  </main>

  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>

  <script src="../assets/js/argon-dashboard.min.js?v=2.1.0"></script>
  <script src="../assets/js/core/custom.js"></script>



  <script>
    // Sabse niche script likhein taaki canvas load ho jaye
    function initCharts(score, labels, data) {
      // Consistency Chart
      new Chart(document.getElementById('consistencyChart'), {
        type: 'doughnut',
        data: {
          datasets: [{
            data: [score, 100 - score],
            backgroundColor: ['#5e72e4', '#f4f5f7'],
            cutout: '85%',
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          }
        }
      });

      // Weekly Chart
      new Chart(document.getElementById('weeklyChart'), {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Attendance',
            data: data,
            backgroundColor: '#2dce89',
            borderRadius: 5
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true,
              max: 1,
              ticks: {
                display: false
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          },
          plugins: {
            legend: {
              display: false
            }
          }
        }
      });
    }

    // Call after load
    window.onload = function() {
      initCharts(
        <?php echo (int)$consistency_score; ?>,
        <?php echo json_encode($weekly_labels); ?>,
        <?php echo json_encode($weekly_data); ?>
      );
    };
  </script>
  <script src="../assets/js/core/custom.js"></script>
</body>

</html>