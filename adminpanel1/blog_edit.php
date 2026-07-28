<?php
include 'conn.php';

$blog_id = $_GET['id'];

// blog data fetch
$sql = "SELECT * FROM blog WHERE blog_id = $blog_id";
$result = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($result);

// old values
$titleValue  = $row['blog_title'];
$byValue     = $row['blog_by'];
$dateValue   = $row['blog_date'];
$statusValue = $row['status'];
$imgValue    = $row['blog_img'];

if (isset($_POST['btnSubmit'])) {

    $title  = $_POST['blog_title'];
    $by     = $_POST['blog_by'];
    $date   = $_POST['blog_date'];
    $status = $_POST['status'];

    // image update check
    if (!empty($_FILES['blog_img']['name'])) {

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['blog_img']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {
            echo "<script>alert('Only JPG, JPEG & PNG allowed');</script>";
            exit;
        }

        // old image delete
        if (!empty($imgValue) && file_exists("upload/" . $imgValue)) {
            unlink("upload/" . $imgValue);
        }

        // new image upload
        $new_img = time() . rand(1000, 9999) . "." . $ext;
        move_uploaded_file($_FILES['blog_img']['tmp_name'], "upload/" . $new_img);

        $update = "UPDATE blog SET
                    blog_img='$new_img',
                    blog_title='$title',
                    blog_by='$by',
                    blog_date='$date',
                    status='$status'
                   WHERE blog_id=$blog_id";
    } else {

        // without image
        $update = "UPDATE blog SET
                    blog_title='$title',
                    blog_by='$by',
                    blog_date='$date',
                    status='$status'
                   WHERE blog_id=$blog_id";
    }

    $run = mysqli_query($connection, $update);

    if ($run) {
        echo "<script>alert('Blog Updated Successfully');</script>";
        echo "<script>window.location.href='blog_view.php'</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Gains Fitness Club</title>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport" />
    <link
        rel="icon"
        href="assets/img/kaiadmin/favicon33.png"
        type="image/x-icon" />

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
                                src="assets/img/kaiadmin/logo001.png"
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
                    <!-- <div class="page-header">
                        <h3 class="fw-bold mb-3">Forms</h3>
                        <ul class="breadcrumbs mb-3">
                            <li class="nav-home">
                                <a href="#">
                                    <i class="icon-home"></i>
                                </a>
                            </li>
                            <li class="separator">
                                <i class="icon-arrow-right"></i>
                            </li>
                            <li class="nav-item">
                                <a href="#">Forms</a>
                            </li>
                            <li class="separator">
                                <i class="icon-arrow-right"></i>
                            </li>
                            <li class="nav-item">
                                <a href="#">Basic Form</a>
                            </li>
                        </ul>
                    </div> -->
                    <div class="row justify-content-md-center">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">Edit Blog</div>
                                </div>

                                <form method="post" enctype="multipart/form-data">
                                    <div class="card-body">

                                        <!-- Current Image -->
                                        <div class="form-group">
                                            <label>Current Image</label><br>

                                            <?php if (!empty($imgValue)) { ?>
                                                <img
                                                    src="../uploads/blogs/<?php echo $imgValue; ?>"
                                                    width="120"
                                                    style="border-radius:8px; margin-bottom:10px; object-fit:cover;">
                                            <?php } else { ?>
                                                <span class="text-muted">No Image</span>
                                            <?php } ?>

                                        </div>

                                        <!-- Change Image -->
                                        <div class="form-group">
                                            <label>Change Image</label>
                                            <input
                                                type="file"
                                                class="form-control"
                                                name="blog_img"
                                                accept=".jpg,.jpeg,.png">
                                        </div>

                                        <!-- Blog Title -->
                                        <div class="form-group">
                                            <label>Blog Title</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="blog_title"
                                                value="<?php echo $titleValue; ?>"
                                                required>
                                        </div>

                                        <!-- Blog By -->
                                        <div class="form-group">
                                            <label>Blog By</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="blog_by"
                                                value="<?php echo $byValue; ?>">
                                        </div>

                                        <!-- Blog Date -->
                                        <div class="form-group">
                                            <label>Blog Date</label>
                                            <input
                                                type="date"
                                                class="form-control"
                                                name="blog_date"
                                                value="<?php echo $dateValue; ?>">
                                        </div>

                                        <!-- Status -->
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select name="status" class="form-control">
                                                <option value="Active" <?php if ($statusValue == 'Active') echo 'selected'; ?>>Active</option>
                                                <option value="Inactive" <?php if ($statusValue == 'Inactive') echo 'selected'; ?>>Inactive</option>
                                            </select>
                                        </div>

                                        <div class="card-action">
                                            <input
                                                type="submit"
                                                name="btnSubmit"
                                                value="UPDATE BLOG"
                                                class="btn btn-success">
                                        </div>

                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>


                <?php include 'footer.php' ?>

                <!-- Custom template | don't include it in your project! 
            <div class="custom-template">
                <div class="title">Settings</div>
                <div class="custom-content">
                    <div class="switcher">
                        <div class="switch-block">
                            <h4>Logo Header</h4>
                            <div class="btnSwitch">
                                <button
                                    type="button"
                                    class="selected changeLogoHeaderColor"
                                    data-color="dark"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="blue"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="purple"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="light-blue"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="green"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="orange"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="red"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="white"></button>
                                <br />
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="dark2"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="blue2"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="purple2"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="light-blue2"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="green2"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="orange2"></button>
                                <button
                                    type="button"
                                    class="changeLogoHeaderColor"
                                    data-color="red2"></button>
                            </div>
                        </div>
                        <div class="switch-block">
                            <h4>Navbar Header</h4>
                            <div class="btnSwitch">
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="dark"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="blue"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="purple"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="light-blue"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="green"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="orange"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="red"></button>
                                <button
                                    type="button"
                                    class="selected changeTopBarColor"
                                    data-color="white"></button>
                                <br />
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="dark2"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="blue2"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="purple2"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="light-blue2"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="green2"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="orange2"></button>
                                <button
                                    type="button"
                                    class="changeTopBarColor"
                                    data-color="red2"></button>
                            </div>
                        </div>
                        <div class="switch-block">
                            <h4>Sidebar</h4>
                            <div class="btnSwitch">
                                <button
                                    type="button"
                                    class="changeSideBarColor"
                                    data-color="white"></button>
                                <button
                                    type="button"
                                    class="selected changeSideBarColor"
                                    data-color="dark"></button>
                                <button
                                    type="button"
                                    class="changeSideBarColor"
                                    data-color="dark2"></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="custom-toggle">
                    <i class="icon-settings"></i>
                </div>
            </div>


             End Custom template -->
            </div>

            <!--   Core JS Files   -->
            <script src="assets/js/core/jquery-3.7.1.min.js"></script>
            <script src="assets/js/core/popper.min.js"></script>
            <script src="assets/js/core/bootstrap.min.js"></script>

            <!-- jQuery Scrollbar -->
            <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

            <!-- Chart JS -->
            <script src="assets/js/plugin/chart.js/chart.min.js"></script>

            <!-- jQuery Sparkline -->
            <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

            <!-- Chart Circle -->
            <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

            <!-- Datatables -->
            <script src="assets/js/plugin/datatables/datatables.min.js"></script>

            <!-- Bootstrap Notify -->
            <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

            <!-- jQuery Vector Maps -->
            <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
            <script src="assets/js/plugin/jsvectormap/world.js"></script>

            <!-- Sweet Alert -->
            <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

            <!-- Kaiadmin JS -->
            <script src="assets/js/kaiadmin.min.js"></script>

            <!-- Kaiadmin DEMO methods, don't include it in your project! -->
            <script src="assets/js/setting-demo.js"></script>
            <script src="assets/js/demo.js"></script>
            <script>
                $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
                    type: "line",
                    height: "70",
                    width: "100%",
                    lineWidth: "2",
                    lineColor: "#177dff",
                    fillColor: "rgba(23, 125, 255, 0.14)",
                });

                $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
                    type: "line",
                    height: "70",
                    width: "100%",
                    lineWidth: "2",
                    lineColor: "#f3545d",
                    fillColor: "rgba(243, 84, 93, .14)",
                });

                $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
                    type: "line",
                    height: "70",
                    width: "100%",
                    lineWidth: "2",
                    lineColor: "#ffa534",
                    fillColor: "rgba(255, 165, 52, .14)",
                });
            </script>

</body>

</html>