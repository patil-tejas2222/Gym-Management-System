<?php
session_start();
include 'conn.php';

if (!isset($_SESSION["m_id"])) {
  header("Location: sign-in.php");
  exit();
}

$m_id = $_SESSION["m_id"];

// Attendance data fetch logic
$att_query = "SELECT attendance_date, entry_time, time_slot FROM attendance WHERE member_id = '$m_id'";
$att_result = mysqli_query($connection, $att_query);

$events = [];
while ($row = mysqli_fetch_assoc($att_result)) {
  $events[] = [
    'title' => '✔ Present (' . date("h:i A", strtotime($row['entry_time'])) . ')',
    'start' => $row['attendance_date'],
    'backgroundColor' => '#2dce89', // Argon Green
    'borderColor' => '#2dce89',
    'extendedProps' => [
      'slot' => $row['time_slot']
    ]
  ];
}
$events_json = json_encode($events);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="../assets/img/favicon33.png">
  <title>Attendance Calendar | Gains Fitness</title>

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.1.0" rel="stylesheet" />

  <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />

  <style>
    .calendar-card {
      border-radius: 15px !important;
      border: none;
      box-shadow: 0 7px 14px rgba(50, 50, 93, 0.1), 0 3px 6px rgba(0, 0, 0, 0.08) !important;
    }

    #calendar {
      padding: 15px;
      min-height: 600px;
    }

    .fc-header-toolbar {
      padding: 10px;
      text-transform: uppercase;
    }

    .fc-toolbar-title {
      font-size: 1.25rem !important;
      font-weight: 700;
      color: #32325d;
    }

    .fc-button-primary {
      background-color: #5e72e4 !important;
      border-color: #5e72e4 !important;
    }

    .fc-event {
      cursor: pointer;
      padding: 2px 5px;
      border-radius: 4px;
    }
  </style>
</head>

<body class="g-sidenav-show bg-gray-100">
  <div class="position-absolute w-100 min-height-300 top-0" style="background-image: url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1950&q=80'); background-position-y: 50%;">
    <span class="mask bg-primary opacity-6"></span>
  </div>

  <?php include "sidebar.php" ?>

  <div class="main-content position-relative max-height-vh-100 h-100">
    <?php include "nevbar.php" ?>

    <div class="container-fluid py-4 mt-8">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="card calendar-card bg-white">
            <div class="card-header pb-0 text-center">
              <h4 class="font-weight-bolder"><i class="ni ni-calendar-grid-58 text-primary"></i> My Workout History</h4>
              <p class="text-sm">Yahan aap apni rozana ki attendance track kar sakte hain.</p>
            </div>
            <div class="card-body">
              <div id='calendar'></div>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-4 justify-content-center">
        <div class="col-auto">
          <span class="badge badge-sm bg-gradient-success">Present</span>
          <span class="badge badge-sm bg-gradient-secondary">No Record</span>
        </div>
      </div>
    </div>
  </div>

  <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var calendarEl = document.getElementById('calendar');
      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek'
        },
        events: <?php echo $events_json; ?>,
        eventDidMount: function(info) {
          // Tooltip ya extra info ke liye (Optional)
          if (info.event.extendedProps.slot) {
            info.el.title = "Slot: " + info.event.extendedProps.slot;
          }
        }
      });
      calendar.render();
    });
  </script>
</body>

</html>

<footer class="footer pt-3  ">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6 mb-lg-0 mb-4">
              <div class="copyright text-center text-sm text-muted text-lg-start">
                ©
                <script>
                  document.write(new Date().getFullYear())
                </script>,
                made with <i class="fa fa-heart"></i> by
                <a href="https://www.creative-tim.com" class="font-weight-bold" target="_blank">Creative Tim</a>
                for a better web.
              </div>
            </div>
            <div class="col-lg-6">
              <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                <li class="nav-item">
                  <a href="https://www.creative-tim.com" class="nav-link text-muted" target="_blank">Creative Tim</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/presentation" class="nav-link text-muted" target="_blank">About
                    Us</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/blog" class="nav-link text-muted" target="_blank">Blog</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/license" class="nav-link pe-0 text-muted"
                    target="_blank">License</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>