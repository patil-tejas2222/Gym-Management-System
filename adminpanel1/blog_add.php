<?php
include 'conn.php';

// Debugging ke liye (Jab solve ho jaye toh delete kar dena)
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['add_blog'])) {

    $allowed_ext = ['jpg', 'jpeg', 'png'];

    $img_name = $_FILES['blog_img']['name'];
    $img_tmp  = $_FILES['blog_img']['tmp_name'];

    $ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        echo "<script>alert('Only JPG, JPEG & PNG images are  allowed'); window.history.back();</script>";
        exit;
    }

    $filename = time() . rand(1000, 9999) . "." . $ext;

    // Folder path fix (Ensure folder exists)
    $target_dir = "../uploads/blogs/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $upload_path = $target_dir . $filename;

    if (move_uploaded_file($img_tmp, $upload_path)) {
        // Form data with protection from special characters (')
        $title  = mysqli_real_escape_string($connection, $_POST['blog_title']);
        $by     = mysqli_real_escape_string($connection, $_POST['blog_by']);
        $date   = mysqli_real_escape_string($connection, $_POST['blog_date']);
        $status = mysqli_real_escape_string($connection, $_POST['status']);

        $sql = "INSERT INTO blog (blog_img, blog_title, blog_by, blog_date, status)
                VALUES ('$filename', '$title', '$by', '$date', '$status')";

        $result = mysqli_query($connection, $sql);

        if ($result) {
            echo "<script>alert('Record Inserted Successfully'); window.location.href='blog_view.php';</script>";
        } else {
            echo "Database Error: " . mysqli_error($connection);
        }
    } else {
        echo "Upload Error: Failed to move file to " . $upload_path . ". Check folder permissions.";
    }
    exit; // Taki niche ka HTML render na ho agar form submit hua hai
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

                    <div class="row justify-content-md-center">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">Add Blog</div>
                                </div>

                                <form method="post" enctype="multipart/form-data">
                                    <div class="card-body">

                                        <!-- Blog Image -->
                                        <div class="form-group">
                                            <label>Blog Image <span class="star">*</span></label>
                                            <input type="file"
                                                class="form-control"
                                                name="blog_img"
                                                accept=".jpg,.jpeg,.png"
                                                required>

                                        </div>

                                        <!-- Blog Title -->
                                        <div class="form-group">
                                            <label>Blog Title <span class="star">*</span></label>
                                            <input type="text" class="form-control" name="blog_title" placeholder="Enter Blog Title" required>
                                        </div>

                                        <!-- Blog Date -->
                                        <div class="form-group">
                                            <label>Blog Date</label>
                                            <input type="date" class="form-control" name="blog_date">
                                        </div>

                                        <!-- Blog By -->
                                        <div class="form-group">
                                            <label>Blog By</label>
                                            <input type="text" class="form-control" name="blog_by" placeholder="By Coach / Admin">
                                        </div>

                                        <!-- Status -->
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control" name="status">
                                                <option value="Active">Active</option>
                                                <option value="Inactive">Inactive</option>
                                            </select>
                                        </div>

                                    </div>

                                    <div class="card-action text-center">
                                        <input type="submit" name="add_blog" value="Add Blog" class="btn btn-success">
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                </div>
            </div>


            <?php include 'footer.php' ?>



            <!-- End Custom template -->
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
        <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>
        <script>

        </script>
        <!-- <script>
            $("#form1").validate({
                rules: {
                    mName: {
                        required: true
                    },
                    txtPrice: {
                        required: true,
                        digits: true,
                        min: 1
                    }
                }
            });
        </script> -->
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