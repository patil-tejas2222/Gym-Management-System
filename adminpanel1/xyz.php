<?php
include 'conn.php';


?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Gym Management System</title>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport" />
    <link rel="icon" type="image/svg+xml" href="assets/img/kaiadmin/favicon33.png">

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
    </script>
    <title>Add Payment</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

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
                        <h4 class="page-title">Trainer Payment Management</h4>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 col-md-4">
                            <div class="card card-stats card-round">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-icon">
                                            <div class="icon-big text-center icon-success bubble-shadow-small">
                                                <i class="fas fa-wallet"></i>
                                            </div>
                                        </div>
                                        <div class="col col-stats ml-3 ml-sm-0">
                                            <div class="numbers">
                                                <p class="card-category">Total Salary Paid</p>
                                                <?php
                                                $total_q = mysqli_query($connection, "SELECT SUM(amount_paid) as total FROM trainer_salary");
                                                $total_res = mysqli_fetch_array($total_q);
                                                ?>
                                                <h4 class="card-title">₹ <?php echo number_format($total_res['total'], 2); ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <h4 class="card-title">Payment History</h4>
                                    <a href="pay_trainer.php" class="btn btn-primary btn-round">Add New Payment</a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="payment-table" class="table table-striped table-hover mt-3">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Trainer Name</th>
                                                    <th>Amount Paid</th>
                                                    <th>For Month</th>
                                                    <th>Payment Date</th>
                                                    <th>Mode</th>
                                                    <th>Notes</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Join query taaki trainer ka naam dikh sake
                                                $query = "SELECT ts.*, t.trainer_name 
                                                          FROM trainer_salary ts 
                                                          JOIN trainers t ON ts.trainer_id = t.trainer_id 
                                                          ORDER BY ts.payment_date DESC";
                                                $res = mysqli_query($connection, $query);

                                                while ($row = mysqli_fetch_array($res)) {
                                                ?>
                                                    <tr>
                                                        <td class="font-weight-bold"><?php echo $row['trainer_name']; ?></td>
                                                        <td class="text-success">₹ <?php echo number_format($row['amount_paid'], 2); ?></td>
                                                        <td><span class="badge badge-info"><?php echo $row['salary_month']; ?></span></td>
                                                        <td><?php echo date('d M, Y', strtotime($row['payment_date'])); ?></td>
                                                        <td>
                                                            <?php
                                                            $mode = $row['payment_mode'];
                                                            $m_class = ($mode == 'Cash') ? 'badge-warning' : 'badge-primary';
                                                            echo "<span class='badge $m_class'>$mode</span>";
                                                            ?>
                                                        </td>
                                                        <td><small><?php echo $row['notes']; ?></small></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <script src="assets/js/core/jquery-3.7.1.min.js"></script>
        <script src="assets/js/plugin/datatables/datatables.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#payment-table').DataTable({
                    "pageLength": 10,
                    "order": [
                        [3, "desc"]
                    ] // Payment date se sort karega
                });
            });
        </script>




</body>

</html>


 <li class="nav-item topbar-icon">
        <a class="nav-link" href="attendance-scan.php" title="Open QR Scanner">
          <i class="fas fa-camera"></i>
        </a>
      </li>