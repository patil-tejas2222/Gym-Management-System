<?php
include 'conn.php';

// Agar conn.php mein variable ka naam $connection hai toh wahi use hoga
$db = $connection;

// --- 1. DATA FETCH LOGIC ---
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($db, $_GET['id']);
    $result = mysqli_query($db, "SELECT * FROM trainers WHERE trainer_id = '$id'");
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        die("Trainer not found!");
    }
}

// --- 2. UPDATE LOGIC ---
if (isset($_POST['btnUpdateTrainer'])) {
    $tid = $_POST['trainer_id'];
    $tname = mysqli_real_escape_string($db, $_POST['tname']);
    $temail = mysqli_real_escape_string($db, $_POST['temail']);
    $tspecial = mysqli_real_escape_string($db, $_POST['tspecial']);
    $tshift = mysqli_real_escape_string($db, $_POST['tshift']);
    $texp = $_POST['texp'];
    $old_photo = $_POST['old_photo'];

    // Folder path (Yahan dhyan dein: upload ke liye relative path use hota hai)
    $target_dir = "assets/img/trainers/";

    // Agar folder nahi hai toh bana de
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (!empty($_FILES["trainer_photo"]["name"])) {
        // Naya file name logic
        $ext = pathinfo($_FILES["trainer_photo"]["name"], PATHINFO_EXTENSION);
        $filename = str_replace(' ', '_', $tname) . "_" . time() . "." . $ext;

        if (move_uploaded_file($_FILES["trainer_photo"]["tmp_name"], $target_dir . $filename)) {
            // Purani file delete karna agar wo default nahi hai
            if (!empty($old_photo) && file_exists($target_dir . $old_photo)) {
                unlink($target_dir . $old_photo);
            }
        }
    } else {
        // Agar file upload nahi ki toh purani hi rahegi
        $filename = $old_photo;
    }

    $updateQuery = "UPDATE trainers SET 
                    trainer_name='$tname', 
                    email='$temail', 
                    specialization='$tspecial', 
                    shift='$tshift', 
                    experience='$texp', 
                    trainer_photo='$filename' 
                    WHERE trainer_id='$tid'";

    if (mysqli_query($db, $updateQuery)) {
        echo "<script>alert('Updated Successfully!'); window.location.href='trainers_view.php';</script>";
    } else {
        echo "Error: " . mysqli_error($db);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Edit Trainer - Gym Management</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
    <style>
        .profile-img-preview {
            width: 150px;
            /* Fix Width */
            height: 150px;
            /* Fix Height */
            object-fit: cover;
            /* Photo stretch nahi hogi */
            border: 5px solid #f1f1f1;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .avatar-xxl {
            width: 150px;
            height: 150px;
            display: block;
            margin: 0 auto;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include 'sideBar.php'; ?>
        <div class="main-panel">
            <div class="container">
                <div class="page-inner">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Edit Trainer Profile</div>
                        </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="trainer_id" value="<?php echo $row['trainer_id']; ?>">
                            <input type="hidden" name="old_photo" value="<?php echo $row['trainer_photo']; ?>">

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 text-center mb-4">
                                        <div class="avatar-xxl m-auto">
                                            <?php
                                            // Path check: Assets folder ke hisab se
                                            $image_path = "assets/img/trainers/" . $row['trainer_photo'];
                                            if (!empty($row['trainer_photo']) && file_exists($image_path)) {
                                                $pic = $image_path;
                                            } else {
                                                $pic = "assets/img/no-image.jpg";
                                            }
                                            ?>
                                            <img src="<?php echo $pic; ?>?t=<?php echo time(); ?>" id="previewImg" alt="Trainer" class="rounded-circle profile-img-preview">
                                        </div>
                                        <p class="mt-2 text-muted">Current Profile Photo</p>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Full Name</label>
                                            <input type="text" class="form-control" name="tname" value="<?php echo $row['trainer_name']; ?>" required />
                                        </div>
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" class="form-control" name="temail" value="<?php echo $row['email']; ?>" />
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Specialization</label>
                                            <select class="form-select" name="tspecial">
                                                <option <?php echo ($row['specialization'] == 'General Trainer') ? 'selected' : ''; ?>>General Trainer</option>
                                                <option <?php echo ($row['specialization'] == 'Yoga Expert') ? 'selected' : ''; ?>>Yoga Expert</option>
                                                <option <?php echo ($row['specialization'] == 'Zumba / Dance') ? 'selected' : ''; ?>>Zumba / Dance</option>
                                                <option <?php echo ($row['specialization'] == 'Bodybuilding Coach') ? 'selected' : ''; ?>>Bodybuilding Coach</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Shift</label>
                                            <select class="form-select" name="tshift">
                                                <option value="Morning" <?php echo ($row['shift'] == 'Morning') ? 'selected' : ''; ?>>Morning</option>
                                                <option value="Evening" <?php echo ($row['shift'] == 'Evening') ? 'selected' : ''; ?>>Evening</option>
                                                <option value="Full Time" <?php echo ($row['shift'] == 'Full Time') ? 'selected' : ''; ?>>Full Time</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Experience</label>
                                            <select class="form-select" name="texp">
                                                <?php for ($i = 1; $i <= 25; $i++) {
                                                    $sel = ($row['experience'] == $i) ? 'selected' : '';
                                                    echo "<option value='$i' $sel>$i Years</option>";
                                                } ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Change Photo (Optional)</label>
                                            <input type="file" class="form-control" name="trainer_photo" accept="image/*" onchange="previewFile(this)" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-action text-right">
                                <button type="submit" name="btnUpdateTrainer" class="btn btn-primary">Update Trainer</button>
                                <a href="trainers_view.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script>
        function previewFile(input) {
            var file = input.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function() {
                    $("#previewImg").attr("src", reader.result);
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>

</html>