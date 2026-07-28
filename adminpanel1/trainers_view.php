<?php include 'conn.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>View Trainers - Gym Management</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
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
        /* Specialization Badges Custom Colors */
        .badge-general {
            background-color: #48abf7 !important;
            color: white;
        }

        /* Blue */
        .badge-bodybuilding {
            background-color: #6861ce !important;
            color: white;
        }

        /* Purple */
        .badge-zumba {
            background-color: #f25961 !important;
            color: white;
        }

        /* Red */
        .badge-yoga {
            background-color: #31ce36 !important;
            color: white;
        }

        /* Green */
        .badge-default {
            background-color: #59d0ff !important;
            color: white;
        }

        /* Sky Blue */

        /* Profile Image Perfect Fit */
        .avatar-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include 'sideBar.php'; ?>
        <div class="main-panel">
            <div class="main-header">
                <?php include 'neevbar.php'; ?>
            </div>

            <div class="container">
                <div class="page-inner">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4 class="card-title">Trainer List</h4>
                                    <a href="add_trainer.php" class="btn btn-primary btn-round">Add New Trainer</a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="trainer-table" class="table table-head-bg-primary mt-4">
                                            <thead>
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col">Photo</th>
                                                    <th scope="col">Trainer Name</th>
                                                    <th scope="col">Specialization</th>
                                                    <th scope="col">Contact</th>
                                                    <th scope="col">Shift</th>
                                                    <th scope="col">Experience</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT * FROM trainers ORDER BY trainer_id DESC";
                                                $res = mysqli_query($connection, $query);

                                                while ($row = mysqli_fetch_array($res)) {
                                                    $imageName = $row['trainer_photo'];
                                                    $photoPath = 'assets/img/trainers/' . $imageName;

                                                    // Image path check
                                                    if (!empty($imageName) && file_exists($photoPath)) {
                                                        $displayPhoto = $photoPath;
                                                    } else {
                                                        $displayPhoto = 'assets/img/trainers/user.jpg';
                                                    }
                                                ?>
                                                    <tr>
                                                        <td>
                                                            <span class="badge badge-dark" style="background-color: #1a2035 !important; color: #ffffff !important;">
                                                                TRN-<?php echo $row['trainer_id']; ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="avatar">
                                                                <img src="<?php echo $displayPhoto; ?>" alt="trainer" class="avatar-img rounded-circle" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid #eee;">
                                                            </div>
                                                        </td>
                                                        <td><?php echo $row['trainer_name']; ?></td>
                                                        <td>
                                                            <?php
                                                            $spec = $row['specialization'];

                                                            // CSS Class decide karna specialization ke base par
                                                            if ($spec == 'General Trainer') {
                                                                $badgeClass = 'badge-general';
                                                            } elseif ($spec == 'Bodybuilding Coach') {
                                                                $badgeClass = 'badge-bodybuilding';
                                                            } elseif ($spec == 'Zumba / Dance') {
                                                                $badgeClass = 'badge-zumba';
                                                            } elseif ($spec == 'Yoga Expert') {
                                                                $badgeClass = 'badge-yoga';
                                                            } else {
                                                                $badgeClass = 'badge-default';
                                                            }

                                                            echo "<span class='badge $badgeClass'>$spec</span>";
                                                            ?>
                                                        </td>
                                                        <td><?php echo $row['contact']; ?></td>
                                                        <td>
                                                            <?php
                                                            $shift = $row['shift'];
                                                            $class = ($shift == 'Morning') ? 'badge-warning' : (($shift == 'Evening') ? 'badge-primary' : 'badge-success');
                                                            echo "<span class='badge $class'>$shift</span>";
                                                            ?>
                                                        </td>
                                                        <td><?php echo $row['experience']; ?> Years</td>
                                                        <td>
                                                            <div class="form-button-action">
                                                                <a href="trainer_edit.php?id=<?php echo $row['trainer_id']; ?>"
                                                                    class="btn btn-link btn-primary btn-lg" title="Edit">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                                <a href="trainer_delete.php?id=<?php echo $row['trainer_id']; ?>"
                                                                    class="btn btn-link btn-danger"
                                                                    onclick="return confirm('Are you sure you want to delete TRN-<?php echo $row['trainer_id']; ?>?')">
                                                                    <i class="fa fa-times"></i>
                                                                </a>
                                                            </div>
                                                        </td>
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
            <?php include 'footer.php' ?>
        </div>
    </div>

    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>
    <script src="assets/js/kaiadmin.min.js"></script>
    <script>
        $(document).ready(function() {
            // DataTable initialize tabhi hoga jab table ki ID 'trainer-table' hogi
            $('#trainer-table').DataTable({
                "pageLength": 5,
                "ordering": true,
                "info": true
            });
        });
    </script>
</body>

</html>