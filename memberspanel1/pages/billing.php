<?php
// 1. Browser cache ko block karein
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();

// 2. Security Check
if (!isset($_SESSION["member_logged_in"]) || $_SESSION["member_logged_in"] !== true) {
    header("Location: sign-in.php");
    exit();
}

include 'conn.php';

$m_id = $_SESSION["m_id"];

// --- Updated Query to include Expiry Date ---
$user_query = "SELECT Name, image, expiry_date FROM members WHERE id = '$m_id'";
$user_result = mysqli_query($connection, $user_query);
$userData = mysqli_fetch_assoc($user_result);

$full_name   = $userData['Name'] ?? $_SESSION["m_name"];
$user_img    = $userData['image'];
$expiry_date = $userData['expiry_date']; // Expiry date yahan se aayegi

// Date format ko sundar banane ke liye (e.g., 12/2026)
$expiry_formatted = ($expiry_date) ? date("m/y", strtotime($expiry_date)) : "00/00";

// Profile picture path logic
$base_url = "http://localhost/adminpanel1/uploads/";
$profile_pic = (!empty($user_img)) ? $base_url . $user_img : "../assets/img/team-2.jpg";
// ----------------------------------------------

$m_name = mysqli_real_escape_string($connection, $full_name);

// 3. Fetch Total Amount Paid
$total_sql = "SELECT SUM(amount) as total FROM payment_1 WHERE member_name = '$m_name'";
$total_result = mysqli_query($connection, $total_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_spent = $total_row['total'] ?? 0;

// 4. Fetch Latest 5 Transactions
$transactions_sql = "SELECT * FROM payment_1 WHERE member_name = '$m_name' ORDER BY payment_date DESC LIMIT 5";
$transactions_result = mysqli_query($connection, $transactions_sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../assets/img/favicon33.png">
    <title>Gains Fitness - Billing</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="g-sidenav-show bg-gray-100">
    <div class="position-absolute w-100 min-height-300 top-0" style="background-image: url('http://localhost/memberspanel1/assets/img/photo-1534438327276-14e5300c3a48.avif'); background-position: center; background-size: cover;">
        <span class="mask bg-primary opacity-6"></span>
    </div>

    <?php include "sidebar.php" ?>

    <main class="main-content position-relative border-radius-lg">
        <?php include "nevbar.php" ?>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-xl-6 mb-xl-0 mb-4">
                            <div class="card bg-transparent shadow-xl">
                                <div class="overflow-hidden position-relative border-radius-xl"
                                    style="background-image: url('http://localhost/memberspanel1/assets/img/photo-1534438327276-14e5300c3a48.avif'); background-size: cover;">
                                    <span class="mask bg-gradient-dark opacity-8"></span>
                                    <div class="card-body position-relative z-index-1 p-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="text-white font-weight-bolder mb-0">GAINS FITNESS CLUB</h6>
                                            <i class="fas fa-rss text-white opacity-8"></i>
                                        </div>
                                        <div class="row mt-4 mb-4 align-items-center">
                                            <div class="col-4">
                                                <img src="<?php echo $profile_pic; ?>" class="avatar avatar-xl border border-2 border-white shadow-lg" style="object-fit: cover;" alt="user">
                                            </div>
                                            <div class="col-8">
                                                <h5 class="text-white mt-2 mb-0">
                                                    <?php echo "MEMBER-" . str_pad($m_id, 4, '0', STR_PAD_LEFT); ?>
                                                </h5>
                                                <p class="text-white text-xs opacity-8">Exclusive Membership Card</p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-end justify-content-between">
                                            <div>
                                                <p class="text-white text-sm opacity-8 mb-0">Member Name</p>
                                                <h6 class="text-white mb-0 text-uppercase"><?php echo htmlspecialchars($full_name); ?></h6>
                                            </div>
                                            <div class="text-center px-3">
                                                <p class="text-white text-sm opacity-8 mb-0">Expires</p>
                                                <h6 class="text-white mb-0"><?php echo $expiry_formatted; ?></h6>
                                            </div>
                                            <div class="text-end">
                                                <p class="text-white text-sm opacity-8 mb-0">Status</p>
                                                <span class="badge badge-sm bg-gradient-success">ACTIVE</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-xl-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header mx-4 p-3 text-center">
                                            <div class="icon icon-shape icon-lg bg-gradient-primary shadow text-center border-radius-lg">
                                                <i class="fa-solid fa-indian-rupee-sign opacity-10"></i>
                                            </div>
                                        </div>
                                        <div class="card-body pt-0 p-3 text-center">
                                            <h6 class="text-center mb-0">Total Fee pay</h6>
                                            <span class="text-xs">All time gym payments</span>
                                            <hr class="horizontal dark my-3">
                                            <h5 class="mb-0">
                                                <i class="fa-solid fa-indian-rupee-sign text-sm me-1"></i>
                                                <?php echo number_format($total_spent, 2); ?>
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header pb-0 p-3">
                            <h6 class="mb-0">Recent Invoices</h6>
                        </div>
                        <div class="card-body p-3 pb-0">
                            <ul class="list-group">
                                <?php
                                if (mysqli_num_rows($transactions_result) > 0) {
                                    mysqli_data_seek($transactions_result, 0); // Reset pointer
                                    while ($row = mysqli_fetch_assoc($transactions_result)) { ?>
                                        <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-2 border-radius-lg">
                                            <div class="d-flex flex-column">
                                                <h6 class="mb-1 text-dark font-weight-bold text-sm"><?php echo date('F d, Y', strtotime($row['payment_date'])); ?></h6>
                                                <span class="text-xs">#<?php echo $row['razorpay_id']; ?></span>
                                            </div>
                                            <div class="d-flex align-items-center text-sm font-weight-bold">
                                                ₹<?php echo $row['amount']; ?>
                                                <a href="invoice-print.php?id=<?php echo $row['razorpay_id']; ?>" target="_blank" class="btn btn-link text-dark text-sm mb-0 px-0 ms-4">
                                                    <i class="fas fa-file-pdf text-lg me-1"></i>
                                                </a>
                                            </div>
                                        </li>
                                <?php }
                                } else {
                                    echo "<p class='text-sm p-2'>No payments yet.</p>";
                                } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mt-4">
                    <div class="card h-100 mb-4">
                        <div class="card-header pb-0 px-3">
                            <h6 class="mb-0">Your Transactions</h6>
                        </div>
                        <div class="card-body pt-4 p-3">
                            <ul class="list-group">
                                <?php
                                mysqli_data_seek($transactions_result, 0); // Reset pointer again
                                while ($row = mysqli_fetch_assoc($transactions_result)) { ?>
                                    <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-2 border-radius-lg">
                                        <div class="d-flex align-items-center">
                                            <button class="btn btn-icon-only btn-rounded btn-outline-success mb-0 me-3 btn-sm d-flex align-items-center justify-content-center"><i class="fas fa-check"></i></button>
                                            <div class="d-flex flex-column">
                                                <h6 class="mb-1 text-dark text-sm">Gym Membership - Online</h6>
                                                <span class="text-xs"><?php echo $row['payment_date']; ?></span>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center text-success text-gradient text-sm font-weight-bold">
                                            + ₹<?php echo $row['amount']; ?>
                                        </div>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <?php include "footer.php" ?>
        </div>
    </main>

    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script src="../assets/js/argon-dashboard.min.js?v=2.1.0"></script>

</body>

</html>