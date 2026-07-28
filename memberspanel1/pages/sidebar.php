<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
    <div class="sidenav-header text-center" style="height: auto !important; margin-bottom: -20px !important;">
        <a class="navbar-brand m-0 p-0" href="dashboard.php">
            <img src="../assets/img/favicon333.png" class="navbar-brand-img" alt="Gains Fitness Club"
                style="max-height: 100px; width: 140px; margin-top: -10px;">
        </a>
    </div>

    <hr class="horizontal dark mt-0 mb-1">

    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main" style="height: auto !important;">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'about-gym.php') ? 'active' : ''; ?>" href="about-gym.php">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-watch-time text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">about-gym</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>" href="profile.php">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#paymentDropdown"
                    class="nav-link <?php echo ($current_page == 'billing.php' || $current_page == 'payment_add.php') ? 'active' : 'collapsed'; ?>"
                    aria-controls="paymentDropdown" role="button"
                    aria-expanded="<?php echo ($current_page == 'billing.php' || $current_page == 'payment_add.php') ? 'true' : 'false'; ?>">

                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-credit-card text-success text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Payment</span>
                </a>

                <div class="collapse <?php echo ($current_page == 'billing.php' || $current_page == 'payment_add.php') ? 'show' : ''; ?>" id="paymentDropdown">
                    <ul class="nav flex-column ms-3">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'payment_add.php') ? 'active' : ''; ?>" href="payment_add.php">
                                <span class="sidenav-normal">
                                    <span style="font-size: 10px; margin-right: 10px; vertical-align: middle;">●</span> Add Payment
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'billing.php') ? 'active' : ''; ?>" href="billing.php">
                                <span class="sidenav-normal">
                                    <span style="font-size: 10px; margin-right: 10px; vertical-align: middle;">●</span> View History
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'tables.php') ? 'active' : ''; ?>" href="tables.php">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-calendar-grid-58 text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Tables</span>
                </a>
            </li> -->



            <!-- <li class="nav-item mt-2 mb-0">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
            </li> -->



           

            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'my_attendance.php') ? 'active' : ''; ?>" href="my_attendance.php">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-watch-time text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">My Attendance</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="my-id.php">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-badge text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1 text font-weight-bold">My ID Card</span>
                </a>
            </li>
             <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'sign-in.php') ? 'active' : ''; ?>" href="sign-in.php">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-copy-04 text-danger text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Sign In</span>
                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-button-power text-danger text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</aside>