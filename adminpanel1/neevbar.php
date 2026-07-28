<?php
// DB CONNECTION
if (!isset($connection)) {
  include 'conn.php';
}

// FETCH LATEST 5 FEEDBACK
$feedback_q = mysqli_query(
  $connection,
  "SELECT feed_id, name, msg, feeddatetime 
   FROM feedback 
   ORDER BY feed_id DESC 
   LIMIT 5"
);

// SAFETY CHECK
if (!$feedback_q) {
  die("Feedback Query Failed: " . mysqli_error($connection));
}

// TOTAL COUNT
$count_q = mysqli_query(
  $connection,
  "SELECT COUNT(feed_id) AS total FROM feedback"
);

$count_row = mysqli_fetch_assoc($count_q);
$feedback_count = $count_row['total'];
?>

<!-- ======= TOP NAVBAR START ======= -->
<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
  <div class="container-fluid">

    <!-- SEARCH -->
    <div class="navbar-header-left navbar-form nav-search p-0 d-none d-lg-flex">
      <div class="input-group">
        <button class="btn btn-search pe-1">
          <i class="fa fa-search search-icon"></i>
        </button>
        <input type="text" placeholder="Search..." class="form-control">
      </div>
    </div>

    <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
       <li class="nav-item topbar-icon">
        <a class="nav-link" href="attendance-scan.php" title="Open QR Scanner">
          <i class="fas fa-camera"></i>
        </a>
      </li>

      <!-- FEEDBACK DROPDOWN -->
      <li class="nav-item topbar-icon dropdown hidden-caret">
        <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button"
          data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fa fa-envelope"></i>
          <?php if ($feedback_count > 0) { ?>
            <span class="notification">
              <?= $feedback_count ?>
            </span>
          <?php } ?>
        </a>
        <ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">
          <li>
            <div class="dropdown-title d-flex justify-content-between align-items-center">
              Latest Feedback
              <a href="#" class="small">Mark all as read</a>
            </div>
          </li>
          <li>
            <div class="message-notif-scroll scrollbar-outer">
              <div class="notif-center">

                <?php if ($feedback_q && mysqli_num_rows($feedback_q) > 0) { ?>
                  <?php while ($row = mysqli_fetch_assoc($feedback_q)) { ?>

                    <?php
                    // INITIALS LOGIC
                    $name = trim($row['name']);
                    $words = explode(" ", $name);
                    $initials = "";
                    foreach ($words as $w) {
                      $initials .= strtoupper($w[0]);
                      if (strlen($initials) == 2) break;
                    }
                    ?>
                    <a href="feedback_view.php">
                      <div class="d-flex align-items-center px-3 py-2">



                        <!-- AVATAR -->
                        <div class="avatar avatar-sm me-3">
                          <span class="avatar-title rounded-circle border border-white bg-primary text-white fw-bold">
                            <?= $initials ?>
                          </span>
                        </div>

                        <!-- CONTENT -->
                        <div class="notif-content">
                          <span class="subject"><?= htmlspecialchars($row['name']) ?></span>
                          <span class="block">
                            <?= substr(htmlspecialchars($row['msg']), 0, 35) ?>...
                          </span>
                          <span class="time">
                            <?= date("d M h:i A", strtotime($row['feeddatetime'])) ?>
                          </span>
                        </div>

                      </div>
                    </a>
                  <?php } ?>
                <?php } else { ?>
                  <p class="text-center p-3">No feedback found</p>
                <?php } ?>

              </div>
            </div>
          </li>
          <li>
            <a class="see-all" href="feedback_view.php">
              See all feedback <i class="fa fa-angle-right"></i>
            </a>
          </li>
        </ul>
      </li>
      <!-- <li class="nav-item topbar-icon dropdown hidden-caret">
        <a
          class="nav-link dropdown-toggle"
          href="#"
          id="notifDropdown"
          role="button"
          data-bs-toggle="dropdown"
          aria-haspopup="true"
          aria-expanded="false">
          <i class="fa fa-bell"></i>
          <span class="notification">4</span>
        </a>
        <ul
          class="dropdown-menu notif-box animated fadeIn"
          aria-labelledby="notifDropdown">
          <li>
            <div class="dropdown-title">
              You have 4 new notification
            </div>
          </li>
          <li>
            <div class="notif-scroll scrollbar-outer">
              <div class="notif-center">
                <a href="#">
                  <div class="notif-icon notif-primary">
                    <i class="fa fa-user-plus"></i>
                  </div>
                  <div class="notif-content">
                    <span class="block"> New user registered </span>
                    <span class="time">5 minutes ago</span>
                  </div>
                </a>
                <a href="#">
                  <div class="notif-icon notif-success">
                    <i class="fa fa-comment"></i>
                  </div>
                  <div class="notif-content">
                    <span class="block">
                      Rahmad commented on Admin
                    </span>
                    <span class="time">12 minutes ago</span>
                  </div>
                </a>
                <a href="#">
                  <div class="notif-img">
                    <img
                      src="assets/img/profile2.jpg"
                      alt="Img Profile" />
                  </div>
                  <div class="notif-content">
                    <span class="block">
                      Reza send messages to you
                    </span>
                    <span class="time">12 minutes ago</span>
                  </div>
                </a>
                <a href="#">
                  <div class="notif-icon notif-danger">
                    <i class="fa fa-heart"></i>
                  </div>
                  <div class="notif-content">
                    <span class="block"> Farrah liked Admin </span>
                    <span class="time">17 minutes ago</span>
                  </div>
                </a>
              </div>
            </div>
          </li>
          <li>
            <a class="see-all" href="javascript:void(0);">See all notifications<i class="fa fa-angle-right"></i>
            </a>
          </li>
        </ul>
      </li> -->
      <li class="nav-item topbar-icon dropdown hidden-caret">
        <a
          class="nav-link"
          data-bs-toggle="dropdown"
          href="#"
          aria-expanded="false">
          <i class="fas fa-layer-group"></i>
        </a>
        <div class="dropdown-menu quick-actions animated fadeIn">
          <div class="quick-actions-header">
            <span class="title mb-1">Quick Actions</span>
            <span class="subtitle op-7">Shortcuts</span>
          </div>
          <div class="quick-actions-scroll scrollbar-outer">
            <div class="quick-actions-items">
              <div class="row m-0">
                <a class="col-6 col-md-4 p-0" href="1h_calendar.php">
                  <div class="quick-actions-item">
                    <div class="avatar-item bg-danger rounded-circle">
                      <i class="far fa-calendar-alt"></i>
                    </div>
                    <span class="text">Calendar</span>
                  </div>
                </a>
                <a class="col-6 col-md-4 p-0" href="1h_googlemaps.php">
                  <div class="quick-actions-item">
                    <div
                      class="avatar-item bg-warning rounded-circle">
                      <i class="fas fa-map"></i>
                    </div>
                    <span class="text">Maps</span>
                  </div>
                </a>
                <!-- <a class="col-6 col-md-4 p-0" href="#">
                  <div class="quick-actions-item">
                    <div class="avatar-item bg-info rounded-circle">
                      <i class="fas fa-file-excel"></i>
                    </div>
                    <span class="text">Reports</span>
                  </div>
                </a> -->
                <a class="col-6 col-md-4 p-0" href="feedback_view.php">
                  <div class="quick-actions-item">
                    <div
                      class="avatar-item bg-success rounded-circle">
                      <i class="fas fa-envelope"></i>
                    </div>
                    <span class="text">Emails</span>
                  </div>
                </a>
                <!-- <a class="col-6 col-md-4 p-0" href="#">
                  <div class="quick-actions-item">
                    <div
                      class="avatar-item bg-primary rounded-circle">
                      <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <span class="text">Invoice</span>
                  </div>
                </a> -->
                <a class="col-6 col-md-4 p-0" href="payment_view.php">
                  <div class="quick-actions-item">
                    <div
                      class="avatar-item bg-secondary rounded-circle">
                      <i class="fas fa-credit-card"></i>
                    </div>
                    <span class="text">Payments</span>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </li>
      <li class="nav-item topbar-user dropdown hidden-caret">
        <!-- <a
          class="dropdown-toggle profile-pic"
          data-bs-toggle="dropdown"
          href="#"
          aria-expanded="false">
          <div class="avatar-sm">
            <img
              src="assets/img/Rohit.png"
              alt="..."
              class="avatar-img rounded-circle" />
          </div>
          <span class="profile-username">
            <span class="op-7">Hi,</span>
            <span class="fw-bold">Rohit SHRMA</span>
          </span>
        </a> -->
        <!-- <ul class="dropdown-menu dropdown-user animated fadeIn">
          <div class="dropdown-user-scroll scrollbar-outer">
            <li>
              <div class="user-box">
                <div class="avatar-lg">
                  <img
                    src="assets/img/gym_img in login.png"
                    alt="image profile"
                    class="avatar-img rounded" />
                </div>
                <div class="u-text">
                  <h4>Gautam</h4>
                  <p class="text-muted">Gautam@example.com</p>
                  <a
                    href="viewprofile.php"
                    class="btn btn-xs btn-secondary btn-sm">View Profile</a>
                </div>
              </div>
            </li>
            <li>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="#">My Profile</a>
              <a class="dropdown-item" href="#">My Balance</a>
              <a class="dropdown-item" href="#">Inbox</a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="#">Account Setting</a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="#">Logout</a>
            </li>
          </div>
        </ul> -->
      </li>

    </ul>
  </div>
</nav>
<!-- ======= TOP NAVBAR END ======= -->