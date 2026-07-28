<?php

include 'conn.php';


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Gym Management System</title>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport" />
    <link rel="icon" type="image/svg+xml" href="assets/img/kaiadmin/favicon33.png">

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
                                src="assets/img/kaiadmin/logo_light.svg"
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">

                                <div class="card-header">
                                    <div class="card-title"><b>View Blogs</b></div>
                                </div>

                                <div class="card-body">
                                    <table class="table mt-3">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Image</th>
                                                <th>Title</th>
                                                <th>Blog By</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Operation</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $query = "SELECT * FROM blog";
                                            $count = 1;
                                            $result = mysqli_query($connection, $query);

                                            while ($row = mysqli_fetch_assoc($result)) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $count++; ?></td>

                                                    <!-- BLOG IMAGE -->
                                                    <td>
                                                        <?php if (!empty($row['blog_img'])) { ?>
                                                            <img
                                                                src="../uploads/blogs/<?php echo $row['blog_img']; ?>"
                                                                width="80" height="60"
                                                                style="object-fit:cover; border-radius:6px;">
                                                        <?php } else { ?>
                                                            <span class="text-muted">No Image</span>
                                                        <?php } ?>
                                                    </td>

                                                    <td><?php echo $row['blog_title']; ?></td>
                                                    <td><?php echo $row['blog_by']; ?></td>
                                                    <td><?php echo $row['blog_date']; ?></td>

                                                    <td>
                                                        <span class="badge badge-<?php echo ($row['status'] == 'Active') ? 'success' : 'danger'; ?>">
                                                            <?php echo $row['status']; ?>
                                                        </span>
                                                    </td>

                                                    <!-- OPERATIONS -->
                                                    <td>
                                                        <a href="blog_edit.php?id=<?php echo $row['blog_id']; ?>" class="btn btn-success btn-sm">
                                                            Edit
                                                        </a>

                                                        <a href="delete_blog.php?id=<?php echo $row['blog_id']; ?>" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to delete this blog?');">
                                                            Delete
                                                        </a>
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

            <!-- <script>
                function handleEDIT(mem_id) {
                    alert("hi")
                    alert(mem_id)
                    window.location.href = "member_edit.php?id=" + mem_id;


                }
            </script>
            <script>
                function handleDELETE(mem_id) {
                    alert("hi")
                    alert(mem_id)
                    window.location.href = "Delete.php?id=" + mem_id;

                }
            </script>-->
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const params = new URLSearchParams(window.location.search);
                    if (params.get("added") === "1") {
                        $.notify({
                            icon: 'icon-check',
                            title: ' Success',
                            message: ' Blog added successfully!'
                        }, {
                            type: 'success',
                            placement: {
                                from: "top",
                                align: "right"
                            },
                            time: 3000
                        });
                    }
                });
            </script>


            <script>
                function handleEDIT(blog_id) {
                    window.location.href = "edit_blog.php?id=" + blog_id;
                }

                function handleDELETE(blog_id) {
                    if (confirm("Are you sure you want to delete this blog?")) {
                        window.location.href = "blog_delete.php?id=" + blog_id;
                    }
                }
            </script>

</body>

</html>