<?php
$page = "workout";
include 'conn.php';

if (isset($_POST['register'])) {

    $workouid = $_POST["workOutId"];
    $sql = " INSERT INTO registration (workOutId,status)
VALUES( $workouid , 'APPROVED')";
    //  echo $sql;die;
    $result = mysqli_query($connection, $sql);
    if ($result) {
        echo "<script>
    alert ('registerd done')
    </script>";
        echo "<script>window.location.href='index.php'</script>";
    }
}


?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="favicon.png">
    <title>GYM Mangement System</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>

<body>

    <!-- HEADER -->
    <?php include 'header.php'; ?>




    <!-- HERO SECTION -->
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1>WORKOUT PAGE</h1>
                        <p class="mb-4">Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique.</p>

                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="images/couch.png" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br><br> <br>

    <!-- WORKOUT LIST SECTION -->
    <div class="untree_co-section product-section before-footer-section">
        <div class="container">
            <div class="row">

                <?php
                $sql = "SELECT * FROM workout";
                $result = mysqli_query($connection, $sql);

                while ($row = mysqli_fetch_assoc($result)) {

                ?>

                    <div class="col-12 col-md-4 col-lg-3 mb-5">
                        <form method="POST">
                            <div class="card shadow border-0 h-100">

                                <!-- Workout Image -->
                                <img
                                    src="http://localhost/AdminPanel1/upload/<?php echo $row['workoutlistimg']; ?>"
                                    class="card-img-top"
                                    style="height: 220px; object-fit: cover; border-radius: 8px;"
                                    alt="Workout Image">

                                <!-- Card Body -->
                                <div class="card-body text-center">

                                    <!-- Day -->
                                    <h5 class="fw-bold text-dark mb-1">
                                        <?php echo $row["day"]; ?>
                                    </h5>

                                    <!-- Workout Name -->
                                    <p class="text-primary mb-2" style="font-size: 15px;">
                                        <?php echo $row["WorkoutName"]; ?>
                                    </p>

                                    <!-- Icon -->
                                    <div class="my-2">
                                        <img src="images/cross.svg" class="img-fluid" width="22">
                                    </div>

                                    <!-- Button -->

                                    <input type="HIDDEN" value=<?php echo $row["workOutId"]; ?> name="workOutId">

                                    <input type="submit" name="register" value="Register" class="btn btn-primary btn-sm mt-2 w-100">

                                </div>

                            </div>
                        </form>
                    </div>


                <?php } ?>


            </div>
        </div>
    </div>


    <!-- FOOTER -->
    <?php include 'footer.php'; ?>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>