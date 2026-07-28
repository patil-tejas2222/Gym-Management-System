<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();

if (!isset($_SESSION["member_logged_in"]) || $_SESSION["member_logged_in"] !== true) {
    header("Location: sign-in.php");
    exit();
}

include 'conn.php';

$m_id = $_SESSION["m_id"];

// attendance_data: date => ["time" => ..., "slot" => ...] — same format as profile.php
$attendance_data = [];
$last_entry = "No record yet";
$first = true;

$att_query = "SELECT attendance_date, entry_time, time_slot FROM attendance WHERE member_id = '$m_id' ORDER BY attendance_date DESC";
$att_result = mysqli_query($connection, $att_query);
if ($att_result) {
    while ($row = mysqli_fetch_assoc($att_result)) {
        $date_key = $row['attendance_date'];
        $attendance_data[$date_key] = [
            "time" => date("h:i A", strtotime($row['entry_time'])),
            "slot" => $row['time_slot'] ?? 'Present'
        ];
        if ($first) {
            $last_entry = date("h:i A", strtotime($row['entry_time'])) . " on " . date("d M", strtotime($row['attendance_date']));
            $first = false;
        }
    }
}

// holidays
$holidays = [];
$hol_query = "SELECT holiday_date, reason FROM gym_holidays WHERE is_holiday = 1";
$hol_result = mysqli_query($connection, $hol_query);
if ($hol_result) {
    while ($hrow = mysqli_fetch_assoc($hol_result)) {
        $holidays[$hrow['holiday_date']] = $hrow['reason'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../assets/img/favicon33.png">
    <title>My Attendance | Gains Fitness</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/calendar-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/calendar-style.css">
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
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="card mini-calendar-card shadow-sm">
                        <div class="cal-header">
                            <i class="fas fa-chevron-left nav-btn"
                               onclick="changeMonth(-1, <?php echo htmlspecialchars(json_encode($attendance_data)); ?>, <?php echo htmlspecialchars(json_encode($holidays)); ?>)"></i>
                            <span id="calMonthYear"></span>
                            <i class="fas fa-chevron-right nav-btn"
                               onclick="changeMonth(1, <?php echo htmlspecialchars(json_encode($attendance_data)); ?>, <?php echo htmlspecialchars(json_encode($holidays)); ?>)"></i>
                        </div>

                        <table class="cal-table">
                            <thead>
                                <tr>
                                    <th>Mo</th><th>Tu</th><th>We</th><th>Th</th><th>Fr</th><th>Sa</th><th>Su</th>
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

    <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script src="../assets/js/argon-dashboard.min.js?v=2.1.0"></script>
    <script src="../assets/js/calendar-logic.js"></script>
    <script src="../assets/js/core/custom.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const attData = <?php echo json_encode($attendance_data); ?>;
            const hDates  = <?php echo json_encode($holidays); ?>;
            renderCalendar(currMonth, currYear, attData, hDates);
        });
    </script>
</body>
</html>
