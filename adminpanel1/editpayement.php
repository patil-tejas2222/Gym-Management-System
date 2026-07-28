<?php
include 'conn.php';

$payid = $_GET["id"];

// Fetch existing payment data
$sql = "SELECT * FROM payment_1 WHERE payid  = $payid";
$result = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($result);

$memberName_val = $row["member_name"];
$paymentDate_val = $row["payment_date"];
$amount_val = $row["amount"];
$method_val = $row["payment_method"];
$status_val = $row["status"];

// Update Code
if (isset($_POST["btnUpdate"])) {

  $memberName = $_POST["member_name"];
  $paymentDate = $_POST["payment_date"];
  $amount = $_POST["amount"];
  $method = $_POST["payment_method"];
  $status = $_POST["status"];

  $updateSQL = "UPDATE payment_1 
                SET member_name='$memberName',
                 payment_date='$paymentDate',
                    amount='$amount',
                    payment_method='$method',
                    status='$status'
                WHERE payid=$payid";
             

  $updateResult = mysqli_query($connection, $updateSQL);

  if ($updateResult) {
    echo "<script>alert('Payment Updated Successfully');</script>";
    echo "<script>window.location.href='viewpayment.php';</script>";
  } else {
    echo "<script>alert('Update Failed');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Gym Management System</title>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport" />
    <link
        rel="icon"
        href="assets/img/kaiadmin/favicon.ico"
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
                                src="assets/img/kaiadmin/logo_light.svg"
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
          <div class="page-header">
            <h3 class="fw-bold mb-3">Edit Payment</h3>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">Update Payment Details</div>
                </div>

                <form method="post">
                  <div class="card-body">

                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Member Name</label>
                          <input type="text" value="<?php echo $memberName_val; ?>" 
                                 class="form-control" name="member_name" required />
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Amount</label>
                          <input type="number" value="<?php echo $amount_val; ?>" 
                                 class="form-control" name="amount" required />
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Payment Date</label>
                          <input type="date" value="<?php echo $paymentDate_val; ?>" 
                                 class="form-control" name="payment_date" required />
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Payment Method</label>
                          <select class="form-control" name="payment_method" required>
                            <option value="Cash" <?php if($method_val=="Cash") echo "selected"; ?>>Cash</option>
                            <option value="UPI" <?php if($method_val=="UPI") echo "selected"; ?>>UPI</option>
                            <option value="Card" <?php if($method_val=="Card") echo "selected"; ?>>Card</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Status</label>
                          <select class="form-control" name="status" required>
                            <option value="Paid" <?php if($status_val=="Paid") echo "selected"; ?>>Paid</option>
                            <option value="Pending" <?php if($status_val=="Pending") echo "selected"; ?>>Pending</option>
                          </select>
                        </div>
                      </div>
                    </div>

                  </div>

                  <div class="card-action">
                    <input type="submit" value="Update" name="btnUpdate" class="btn btn-success" />
                    <a href="viewpayment.php" class="btn btn-danger">Cancel</a>
                  </div>

                </form>

              </div>
            </div>
          </div>

        </div>
      </div>


            <?php include 'footer.php' ?>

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