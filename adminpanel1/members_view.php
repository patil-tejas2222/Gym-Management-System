<?php
include 'conn.php';
$conn_var = isset($connection) ? $connection : $conn;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Gym Management System | View Members</title>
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
  <style>
    .member-img {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid #ddd;
    }
  </style>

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
            <a href="index.php" class="logo">
              <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
              <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
            </div>
          </div>
        </div>
        <?php include 'neevbar.php'; ?>
      </div>

      <div class="container">
        <div class="page-inner">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header d-flex justify-content-between">
                  <div class="card-title"><b>View Members List</b></div>
                  <a href="members_add.php" class="btn btn-primary btn-round">Add New Member</a>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-head-bg-primary mt-4" id="membersTable">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Photo</th> <th>Name</th>
                          <th>Email</th>
                          <th>Contact</th>
                          <th>Plan</th>
                          <th>Trainer</th>
                          <th class="text-center">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $count = 1;
                        // Query with Join to get Trainer Name
                        $query = "SELECT members.*, trainers.trainer_name as t_name 
                                  FROM members 
                                  LEFT JOIN trainers ON members.trainer_id = trainers.trainer_id 
                                  ORDER BY members.id DESC";

                        $result = mysqli_query($conn_var, $query);

                        if ($result && mysqli_num_rows($result) > 0) {
                          while ($row = mysqli_fetch_assoc($result)) {
                            // Image path logic
                            $imgName = $row['image'];
                            $imgPath = "uploads/" . $imgName;
                            // Default image if file not found
                            if (empty($imgName) || !file_exists($imgPath)) {
                                $imgPath = "assets/img/avatar.png"; // Make sure this path exists or use a placeholder
                            }
                        ?>
                            <tr>
                              <td><?php echo $count++; ?></td>
                              <td>
                                <img src="<?php echo $imgPath; ?>" alt="Profile" class="member-img">
                              </td>
                              <td><b><?php echo htmlspecialchars($row["Name"]); ?></b></td>
                              <td><?php echo htmlspecialchars($row["Email"]); ?></td>
                              <td><?php echo htmlspecialchars($row["Contactno"]); ?></td>
                              <td>
                                <span class="badge badge-count"><?php echo htmlspecialchars($row["membership_plan"] ?? ''); ?></span>
                              </td>
                              <td>
                                <span class="text-primary font-weight-bold">
                                  <?php echo $row["t_name"] ? htmlspecialchars($row["t_name"]) : "Not Assigned"; ?>
                                </span>
                              </td>
                              <td class="text-center">
                                <div class="form-button-action">
                                  <button type="button" class="btn btn-link btn-primary btn-lg" onclick="handleEDIT(<?php echo $row['id']; ?>)">
                                    <i class="fa fa-edit"></i>
                                  </button>
                                  <button type="button" class="btn btn-link btn-danger" onclick="handleDELETE(<?php echo $row['id']; ?>)">
                                    <i class="fa fa-times"></i>
                                  </button>
                                </div>
                              </td>
                            </tr>
                        <?php
                          }
                        } else {
                            echo "<tr><td colspan='8' class='text-center'>No members found.</td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <?php include 'footer.php'; ?>
    </div>
  </div>

  <script src="assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
  <script src="assets/js/plugin/datatables/datatables.min.js"></script>
  <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>
  <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>
  <script src="assets/js/kaiadmin.min.js"></script>

  <script>
    $(document).ready(function() {
      $('#membersTable').DataTable({
        "pageLength": 5,
      });
    });

    function handleEDIT(mem_id) {
      window.location.href = "member_edit.php?id=" + mem_id;
    }

    function handleDELETE(mem_id) {
      swal({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        buttons: {
          confirm: { text: 'Yes, delete it!', className: 'btn btn-success' },
          cancel: { visible: true, className: 'btn btn-danger' }
        }
      }).then((Delete) => {
        if (Delete) {
          window.location.href = "members_delete.php?id=" + mem_id;
        }
      });
    }
  </script>
</body>

</html>