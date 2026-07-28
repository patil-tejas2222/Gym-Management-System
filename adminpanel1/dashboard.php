<?php
session_start();
if (!isset($_SESSION["islogin"])) {
  echo "<script>window.location.href='index.php'</script>";
  exit();
}

include 'conn.php';

// 1. Total Lifetime Revenue (Sirf 'Success' ya 'Paid' status wali)
$sql_total = "SELECT SUM(amount) as total_rev FROM payment_1 WHERE status = 'Success' OR status = 'Paid'";
$res_total = mysqli_query($connection, $sql_total);
$data_total = mysqli_fetch_assoc($res_total);
$total_revenue = $data_total['total_rev'] ?? 0;

// 2. This Month's Revenue (Is mahine ki kamayi)
$sql_month = "SELECT SUM(amount) as month_rev FROM payment_1 
              WHERE (status = 'Success' OR status = 'Paid') 
              AND MONTH(payment_date) = MONTH(CURRENT_DATE())
              AND YEAR(payment_date) = YEAR(CURRENT_DATE())";
$res_month = mysqli_query($connection, $sql_month);
$data_month = mysqli_fetch_assoc($res_month);
$monthly_revenue = $data_month['month_rev'] ?? 0;

// --- CHART LOGIC START (Monthly Revenue vs Expenses) ---
$current_year = date('Y');
$chart_revenue = [];
$chart_expenses = [];

for ($m = 1; $m <= 12; $m++) {
  // Har mahine ki Revenue (payment_1 table se)
  $sql_rev = "SELECT SUM(amount) as total FROM payment_1 
                WHERE (status = 'Success' OR status = 'Paid') 
                AND MONTH(payment_date) = '$m' AND YEAR(payment_date) = '$current_year'";
  $res_rev = mysqli_query($connection, $sql_rev);
  $row_rev = mysqli_fetch_assoc($res_rev);
  $chart_revenue[] = $row_rev['total'] ?? 0;

  // Har mahine ki Trainer Salary (trainer_salary table se)
  $sql_exp = "SELECT SUM(amount_paid) as total FROM trainer_salary 
                WHERE MONTH(payment_date) = '$m' AND YEAR(payment_date) = '$current_year'";
  $res_exp = mysqli_query($connection, $sql_exp);
  $row_exp = mysqli_fetch_assoc($res_exp);
  $chart_expenses[] = $row_exp['total'] ?? 0;
}

// JavaScript ke liye data ko format karna
$rev_data_string = implode(',', $chart_revenue);
$exp_data_string = implode(',', $chart_expenses);

// --- CHART LOGIC END ---
// --- Attendance Fix ---
$today = date('Y-m-d');
// Maine yahan 'status' hata diya hai taaki error na aaye
$sql_att = "SELECT id FROM attendance WHERE attendance_date = '$today'";
$res_att = mysqli_query($connection, $sql_att);

if ($res_att) {
  $today_attendance = mysqli_num_rows($res_att);
} else {
  $today_attendance = 0; // Agar table hi nahi bani toh 0 dikhayega
}

// --- Yearly Income ---
// --- Yearly Income (Fixed Query) ---
$current_yr = date('Y');
$sql_year = "SELECT SUM(amount) as year_rev FROM payment_1 
             WHERE (status = 'Success' OR status = 'Paid') 
             AND payment_date LIKE '$current_yr%'"; // Yeh 2026 se shuru hone wali sabhi dates utha lega

// --- Yearly Income (Sabse Best Tarika) ---
$current_yr = date('Y');
$sql_year = "SELECT SUM(amount) as year_rev FROM payment_1 
             WHERE (status = 'Success' OR status = 'Paid') 
             AND YEAR(payment_date) = '$current_yr'";

$res_year = mysqli_query($connection, $sql_year);
$data_year = mysqli_fetch_assoc($res_year);

// Agar null aaye toh 0 set karein
$yearly_income = ($data_year['year_rev'] > 0) ? $data_year['year_rev'] : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Gains Fitness Club - Dashboard</title>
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
  <script src="assets/js/plugin/chart.js/chart.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


  <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/plugins.min.css" />
  <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
</head>

<body>
  <div class="wrapper">
    <?php include 'sideBar.php'; ?>

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo">
          <div class="logo-header" data-background-color="dark">
            <a href="dashboard.php" class="logo">
              <img src="assets/img/kaiadmin/logo001.png" alt="navbar brand" class="navbar-brand" height="190" width="200" />
            </a>
          </div>
        </div>
        <?php include 'neevbar.php'; ?>
      </div>

      <div class="container">
        <div class="page-inner">
          <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
              <h3 class="fw-bold mb-3">Admin Dashboard</h3>
              <h6 class="op-7 mb-2">Gym Management System Analytics</h6>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-secondary bubble-shadow-small">
                        <i class="fas fa-dumbbell"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">Total Trainers</p>
                        <a href="trainers_view.php" style="text-decoration:none;">
                          <h4 class="card-title">
                            <?php
                            // Trainers table se total count nikalne ka logic
                            $trainer_count_res = mysqli_query($connection, "SELECT * FROM trainers");
                            echo mysqli_num_rows($trainer_count_res);
                            ?>
                          </h4>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-primary bubble-shadow-small">
                        <i class="fas fa-users"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">Total Members</p>
                        <a href="members_view.php" style="text-decoration:none;">
                          <h4 class="card-title">
                            <?php
                            $res = mysqli_query($connection, "SELECT * FROM members");
                            echo mysqli_num_rows($res);
                            ?>
                          </h4>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>



            <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-info bubble-shadow-small">
                        <i class="fas fa-chart-bar"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">This Month</p>
                        <h4 class="card-title">₹<?php echo number_format($monthly_revenue, 2); ?></h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-3">
              <div class="card card-stats card-round">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-icon">
                      <div class="icon-big text-center icon-success bubble-shadow-small">
                        <i class="fas fa-wallet"></i>
                      </div>
                    </div>
                    <div class="col col-stats ms-3 ms-sm-0">
                      <div class="numbers">
                        <p class="card-category">Total Revenue</p>
                        <h4 class="card-title">₹<?php echo number_format($total_revenue, 2); ?></h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>


          </div>
          <div class="row">
            <div class="col-md-8">
              <div class="card card-round">
                <div class="card-header">
                  <div class="card-title">Gym Analytics - Yearly Growth</div>
                </div>
                <div class="card-body">
                  <div class="chart-container" style="position: relative; height:45vh; width:100%">
                    <canvas id="gymAreaChart"></canvas>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card card-primary">
                <div class="card-header">
                  <div class="card-head-row">
                    <div class="card-title" id="incomeLabel">Yearly Revenue</div>
                    <div class="card-tools">
                      <div class="dropdown">
                        <button class="btn btn-sm btn-label-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                          Filter
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                          <a class="dropdown-item" href="javascript:void(0)" onclick="updateIncomeDisplay('Yearly', '₹<?php echo number_format($yearly_income); ?>', '<?php echo date('Y'); ?>')">Yearly</a>
                          <a class="dropdown-item" href="javascript:void(0)" onclick="updateIncomeDisplay('Monthly', '₹<?php echo number_format($monthly_revenue); ?>', '<?php echo date('F Y'); ?>')">Monthly</a>
                          <a class="dropdown-item" href="javascript:void(0)" onclick="updateIncomeDisplay('Total', '₹<?php echo number_format($total_revenue); ?>', 'Lifetime')">Total Revenue</a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-category" id="incomeDateRange"><?php echo date('Y'); ?></div>
                </div>
                <div class="card-body pb-0">
                  <div class="mb-4 mt-2">
                    <h1 id="incomeValue" class="fw-bold">₹<?php echo number_format($yearly_income); ?></h1>
                  </div>
                  <div class="pull-in" style="height: 90px">
                    <canvas id="dailySalesChart"></canvas>
                  </div>
                </div>
              </div>

              <div class="card">
                <div class="card-body pb-0">
                  <div class="h1 fw-bold float-end text-primary">Live</div>
                  <h2 class="mb-2"><?php echo $today_attendance; ?></h2>
                  <p class="text-muted">Users Present Today</p>
                  <div class="pull-in sparkline-fix">
                    <div id="lineChart"></div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="row mt-4">
            <div class="col-md-12">
              <div class="card card-round">
                <div class="card-header">
                  <div class="card-head-row">
                    <div class="card-title">Recent Members</div>
                  </div>
                </div>
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table table-hover align-items-center mb-0">
                      <thead class="thead-light">
                        <tr>
                          <th>#</th>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Contact No</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $query = "SELECT * FROM members ORDER BY id DESC LIMIT 5";
                        $result = mysqli_query($connection, $query);
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                          echo "<tr>
                                                <td>" . $i++ . "</td>
                                                <td>" . $row['Name'] . "</td>
                                                <td>" . $row['Email'] . "</td>
                                                <td>" . $row['Contactno'] . "</td>
                                              </tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


          <script>
            document.addEventListener("DOMContentLoaded", function() {
              var ctx = document.getElementById('gymAreaChart').getContext('2d');

              // Gradient colors banane ke liye (Screenshot jaisa effect)
              var gradientBlue = ctx.createLinearGradient(0, 0, 0, 400);
              gradientBlue.addColorStop(0, 'rgba(54, 162, 235, 0.6)');
              gradientBlue.addColorStop(1, 'rgba(54, 162, 235, 0)');

              var gradientOrange = ctx.createLinearGradient(0, 0, 0, 400);
              gradientOrange.addColorStop(0, 'rgba(255, 159, 64, 0.6)');
              gradientOrange.addColorStop(1, 'rgba(255, 159, 64, 0)');

              var gradientRed = ctx.createLinearGradient(0, 0, 0, 400);
              gradientRed.addColorStop(0, 'rgba(255, 99, 132, 0.6)');
              gradientRed.addColorStop(1, 'rgba(255, 99, 132, 0)');

              var myChart = new Chart(ctx, {
                type: 'line',
                data: {
                  labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                  datasets: [{
                      label: "Active Members",
                      borderColor: "#36a2eb",
                      backgroundColor: gradientBlue,
                      fill: true,
                      data: [550, 480, 560, 540, 450, 380, 420, 520, 650, 720, 800, 900],
                      tension: 0.4 // Isse lines curvy (smooth) banti hain
                    },
                    {
                      label: "New Registrations",
                      borderColor: "#ff9f40",
                      backgroundColor: gradientOrange,
                      fill: true,
                      data: [250, 230, 240, 290, 250, 210, 280, 310, 380, 420, 480, 530],
                      tension: 0.4
                    },
                    {
                      label: "Trainer Expenses",
                      borderColor: "#ff6384",
                      backgroundColor: gradientRed,
                      fill: true,
                      data: [150, 180, 170, 200, 190, 180, 220, 280, 310, 320, 350, 380],
                      tension: 0.4
                    }
                  ]
                },
                options: {
                  responsive: true,
                  maintainAspectRatio: false,
                  plugins: {
                    legend: {
                      position: 'bottom',
                    }
                  },
                  scales: {
                    y: {
                      beginAtZero: true,
                      grid: {
                        display: false
                      } // Screenshot jaisa saaf look
                    },
                    x: {
                      grid: {
                        display: false
                      }
                    }
                  }
                }
              });
            });
          </script>
        </div>
      </div>
      <?php include 'footer.php' ?>
    </div>
  </div>

  <script src="assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>
  <script src="assets/js/kaiadmin.min.js"></script>
  <script>
    $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
      type: "line",
      height: "70",
      width: "100%",
      lineWidth: "2",
      lineColor: "#f3545d",
      fillColor: "rgba(243, 84, 93, .14)",
    });
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var ctx = document.getElementById('dailySalesChart').getContext('2d');
      var dailySalesChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
          datasets: [{
            label: "Sales",
            fill: true,
            backgroundColor: "rgba(255, 255, 255, 0.2)", // Light white fill
            borderColor: "#fff", // Pure white line
            borderCapStyle: "round",
            borderDash: [],
            borderDashOffset: 0,
            borderJoinStyle: "miter",
            pointBorderColor: "#fff",
            pointBackgroundColor: "#fff",
            pointBorderWidth: 0,
            pointHoverRadius: 5,
            pointHoverBackgroundColor: "#fff",
            pointHoverBorderColor: "#fff",
            pointHoverBorderWidth: 2,
            pointRadius: 0,
            pointHitRadius: 10,
            tension: 0.4, // <--- ISSE CURVY BANEGA
            data: [<?php echo $rev_data_string; ?>] // PHP se monthly data
          }]
        },
        options: {
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              display: false
            },
            x: {
              display: false
            }
          }
        }
      });
    });

    // Dropdown click function
    function updateIncomeDisplay(type, amount, dateRange) {
      document.getElementById('incomeLabel').innerText = type + " Revenue";
      document.getElementById('incomeValue').innerText = amount;
      document.getElementById('incomeDateRange').innerText = dateRange;
    }
  </script>


</body>

</html>