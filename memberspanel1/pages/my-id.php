<?php
include 'conn.php';
session_start();

if (!isset($_SESSION["member_logged_in"])) {
    header("Location: sign-in.php");
    exit();
}

$m_id = $_SESSION["m_id"];

// 1. Fetching user data
$user_query = "SELECT Name, image, expiry_date, membership_plan FROM members WHERE id = '$m_id'";
$user_result = mysqli_query($connection, $user_query);
$userData = mysqli_fetch_assoc($user_result);

$full_name = $userData['Name'] ?? 'Member';
$plan = $userData['membership_plan'] ?? 'General';
$expiry_date = $userData['expiry_date'];
$expiry_formatted = ($expiry_date) ? date("m/y", strtotime($expiry_date)) : "00/00";

// 2. Profile pic path fix
// LOCALHOST ki jagah relative path use karna behtar hota hai, par localhost bhi chalega
$base_url = "http://localhost/adminpanel1/uploads/";
$profile_pic = (!empty($userData['image'])) ? $base_url . $userData['image'] : "../assets/img/team-2.jpg";

// 3. QR Code Data (Exactly matching with process-scan.php logic)
$qr_data = "MEMBER_ID:" . $m_id; // Simpler data is easier for scanners to read
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qr_data);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../assets/img/favicon33.png">
    <title>My ID Card | Gains Fitness</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />

    <style>
        .id-card-wrapper {
            perspective: 1000px;
            max-width: 450px;
            margin: auto;
        }

        .qr-placeholder {
            width: 80px;
            height: 80px;
            background: #fff;
            padding: 5px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 576px) {
            .id-card-wrapper {
                max-width: 100%;
                padding: 10px;
            }
        }

        /* Printable hidden buttons */
        @media print {

            .btn,
            sidebar,
            .navbar,
            .text-center p {
                display: none !important;
            }
        }

        .id-card-wrapper {
            max-width: 500px;
            /* Card ki max width */
            margin: 0 auto;
        }

        .id-card-container {
            aspect-ratio: 1.58 / 1;
            /* Credit card standard ratio */
            width: 100%;
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .qr-placeholder {
            width: 80px;
            height: 80px;
            padding: 5px;
            border-radius: 8px;
        }

        /* Profile image ko thoda chota kiya taaki ratio manage ho jaye */
        .member-avatar {
            width: 90px !important;
            height: 90px !important;
            object-fit: cover;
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
    <main class="main-content position-relative">
        <?php include "nevbar.php" ?>

        <div class="container-fluid py-6">
            <div class="text-center mb-4">
                <h4 class="text-white font-weight-bolder text-uppercase">My Official Membership Pass</h4>
                <p class="text-white ">Scan this card at the gym entrance for attendance</p>
            </div>

            <div class="id-card-wrapper">
                <div class="id-card-container card bg-transparent border-0">
                    <div class="h-100 w-100 position-absolute"
                        style="background-image: url('../assets/img/photo-1534438327276-14e5300c3a48.avif'); background-size: cover; background-position: center;">
                        <span class="mask bg-gradient-dark opacity-9"></span>
                    </div>

                    <div class="card-body position-relative z-index-1 p-4 d-flex flex-column justify-content-between h-100">

                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="text-white font-weight-bolder mb-0" style="letter-spacing: 1px;">GAINS FITNESS CLUB</h5>
                                <span class="text-xs text-white opacity-7">Official Digital Pass</span>
                            </div>
                            <div class="qr-placeholder bg-white">
                                <img src="<?php echo $qr_url; ?>" alt="QR Code" style="width: 100%; height: 100%;">
                            </div>
                        </div>

                        <div class="row align-items-center mt-2">
                            <div class="col-4">
                                <img src="<?php echo $profile_pic; ?>" class="avatar avatar-xxl border border-2 border-primary shadow member-avatar">
                            </div>
                            <div class="col-8">
                                <h4 class="text-white mb-0"><?php echo "MEM-" . str_pad($m_id, 4, '0', STR_PAD_LEFT); ?></h4>
                                <p class="text-success font-weight-bold text-sm mb-0"><?php echo strtoupper($plan); ?> MEMBER</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-end justify-content-between mt-auto">
                            <div>
                                <p class="text-white text-xxs opacity-6 mb-0 text-uppercase">Member Name</p>
                                <h6 class="text-white mb-0 text-sm"><?php echo htmlspecialchars($full_name); ?></h6>
                            </div>
                            <div class="text-center">
                                <p class="text-white text-xxs opacity-6 mb-0 text-uppercase">Valid Thru</p>
                                <h6 class="text-white mb-0 text-sm"><?php echo $expiry_formatted; ?></h6>
                            </div>
                            <div class="text-end">
                                <span class="badge badge-sm bg-gradient-success" style="font-size: 0.6rem;">ACTIVE</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <button class="btn btn-dark btn-sm shadow-sm px-4" onclick="window.print()">
                    <i class="fas fa-download me-2"></i> Print / Save PDF
                </button>
            </div>
            <?php include "footer.php" ?>
        </div>
    </main>
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
</body>

</html>