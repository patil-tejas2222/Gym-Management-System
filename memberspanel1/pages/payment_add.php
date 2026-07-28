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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['razorpay_payment_id'])) {

    $m_id = $_SESSION["m_id"]; // Member ID session se li
    $name = isset($_SESSION['m_name']) ? $_SESSION['m_name'] : "Unknown Member";

    $name    = mysqli_real_escape_string($connection, $name);
    $amount  = mysqli_real_escape_string($connection, $_POST['amount']);
    $plan    = mysqli_real_escape_string($connection, $_POST['plan_name']);
    $p_date  = date('Y-m-d');
    $method  = "Online (Razorpay)";
    $status  = "Paid";
    $rzp_id  = mysqli_real_escape_string($connection, $_POST['razorpay_payment_id']);

    // 1. Pehle payment record insert karo
    $sql = "INSERT INTO payment_1 (member_name, payment_date, amount, payment_method, status, razorpay_id) 
            VALUES ('$name', '$p_date', '$amount', '$method', '$status', '$rzp_id')";

    if (mysqli_query($connection, $sql)) {
        
        // 2. AB EXPIRY DATE UPDATE KARNE KA LOGIC
        // Plan ke hisab se din decide karo
        $days_to_add = 0;
        if (strpos($plan, '3 Months') !== false) { $days_to_add = 90; }
        elseif (strpos($plan, '6 Months') !== false) { $days_to_add = 180; }
        elseif (strpos($plan, '12 Months') !== false) { $days_to_add = 365; }

        // Member ki current expiry check karo
        $check_expiry = mysqli_query($connection, "SELECT expiry_date FROM members WHERE id = '$m_id'");
        $member_data = mysqli_fetch_assoc($check_expiry);
        $current_expiry = $member_data['expiry_date'];
        $today = date('Y-m-d');

        // Nayi expiry date calculate karo
        if ($current_expiry > $today) {
            // Agar purana plan bacha hai, toh uske aage se din jodo
            $new_expiry = date('Y-m-d', strtotime($current_expiry . " + $days_to_add days"));
        } else {
            // Agar expired hai, toh aaj se naye din jodo
            $new_expiry = date('Y-m-d', strtotime($today . " + $days_to_add days"));
        }

        // 3. Members table ko update karo
        $update_member = "UPDATE members SET expiry_date = '$new_expiry', membership_plan = '$plan' WHERE id = '$m_id'";
        
        if(mysqli_query($connection, $update_member)) {
            echo "<script>alert('Success! $plan Plan Activated. New Expiry: $new_expiry'); window.location.href='dashboard.php';</script>";
        } else {
            echo "Error updating expiry: " . mysqli_error($connection);
        }

    } else {
        echo "Error: " . mysqli_error($connection);
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gains Fitness Club | Buy Membership</title>

    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>
        .card {
            transition: all 0.3s ease;
            border-radius: 1rem !important;
            border: none !important;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2) !important;
        }

        .bg-gradient-primary {
            background: linear-gradient(310deg, #5e72e4 0%, #825ee4 100%) !important;
        }

        .plan-list {
            list-style: none;
            padding: 0;
        }

        .plan-list li {
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 500;
        }

        .text-white .plan-list li {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        h2.text-white {
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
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

    <main class="main-content position-relative border-radius-lg">
        <?php include "nevbar.php" ?>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12 text-center mt-5 mb-4 position-relative">
                    <h2 class="text-white font-weight-bolder">Ready to Level Up?</h2>
                    <p class="text-white opacity-8">Choose a plan and pay securely via Razorpay</p>
                </div>
            </div>

            <form id="rzpForm" method="POST">
                <input type="hidden" name="razorpay_payment_id" id="rzp_id">
                <input type="hidden" name="amount" id="rzp_amt">
                <input type="hidden" name="plan_name" id="rzp_plan">
            </form>

            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card shadow-lg h-100">
                        <div class="card-body text-center p-4">
                            <h6 class="text-uppercase text-primary font-weight-bold">3 MONTHS PLAN</h6>
                            <h1 class="font-weight-bolder mt-3">₹2,499</h1>
                            <ul class="plan-list my-4 text-sm text-dark">
                                <li><i class="ni ni-check-bold text-success me-2"></i> Gym Floor Access</li>
                                <li><i class="ni ni-check-bold text-success me-2"></i> Locker Room</li>
                                <li><i class="ni ni-check-bold text-success me-2"></i> General Training</li>
                            </ul>
                            <button onclick="startPayment(2499, '3 Months')" class="btn bg-gradient-primary w-100 text-white mt-3">Buy Now</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card shadow-xl h-100 bg-gradient-primary text-white">
                        <div class="card-body text-center p-4">
                            <span class="badge bg-white text-primary mb-2">BEST VALUE</span>
                            <h6 class="text-uppercase text-white font-weight-bold opacity-8">6 MONTHS PLAN</h6>
                            <h1 class="font-weight-bolder text-white mt-2">₹4,499</h1>
                            <ul class="plan-list my-4 text-white text-sm">
                                <li><i class="ni ni-check-bold me-2"></i> 180 Days Full Access</li>
                                <li><i class="ni ni-check-bold me-2"></i> Diet Plan Included</li>
                                <li><i class="ni ni-check-bold me-2"></i> 1 Session Personal Coach</li>
                            </ul>
                            <button onclick="startPayment(4499, '6 Months')" class="btn btn-white w-100 text-primary font-weight-bold mt-3">Buy Now</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card shadow-lg h-100">
                        <div class="card-body text-center p-4">
                            <h6 class="text-uppercase text-primary font-weight-bold">12 MONTHS PLAN</h6>
                            <h1 class="font-weight-bolder mt-3">₹7,999</h1>
                            <ul class="plan-list my-4 text-sm text-dark">
                                <li><i class="ni ni-star-face text-warning me-2"></i> Annual Access</li>
                                <li><i class="ni ni-check-bold text-success me-2"></i> Steam Room Access</li>
                                <li><i class="ni ni-check-bold text-success me-2"></i> Free Gym Merchandise</li>
                            </ul>
                            <button onclick="startPayment(7999, '12 Months')" class="btn bg-gradient-primary w-100 text-white mt-3">Buy Now</button>
                        </div>
                    </div>
                </div>
            </div>

            <?php include "footer.php" ?>
        </div>
    </main>

    <script>
        function startPayment(amt, plan) {
            var options = {
                "key": "rzp_test_SDC0HWIwF5vFnl",
                "amount": amt * 100,
                "currency": "INR",
                "name": "Gains Fitness Club",
                "description": "Membership: " + plan,
                "prefill": {
                    "name": "<?php echo isset($_SESSION['m_name']) ? $_SESSION['m_name'] : ''; ?>"
                },
                "handler": function(response) {
                    document.getElementById('rzp_id').value = response.razorpay_payment_id;
                    document.getElementById('rzp_amt').value = amt;
                    document.getElementById('rzp_plan').value = plan;
                    document.getElementById('rzpForm').submit();
                },
                "theme": {
                    "color": "#5e72e4"
                }
            };
            var rzp = new Razorpay(options);
            rzp.open();
        }
    </script>
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>

</html>