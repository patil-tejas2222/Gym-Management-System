<?php
include 'conn.php';

// 1. Data Fetching
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($connection, $_GET['id']);
    $fetch_sql = "SELECT * FROM members WHERE id = '$id'";
    $res = mysqli_query($connection, $fetch_sql);
    $data = mysqli_fetch_assoc($res);

    if (!$data) {
        header("Location: members_view.php");
        exit();
    }
}

// 2. Update Logic
if (isset($_POST["btnSubmit"])) {
    $name    = mysqli_real_escape_string($connection, $_POST['mName']);
    $email   = mysqli_real_escape_string($connection, $_POST['mEmail']);
    $contact = mysqli_real_escape_string($connection, $_POST['mContactno']);
    $spec    = mysqli_real_escape_string($connection, $_POST['specialization']);
    $t_id    = mysqli_real_escape_string($connection, $_POST['trainer_id']);
    $plan    = mysqli_real_escape_string($connection, $_POST['membership_plan']);

    // Image Update Logic
    $image_query = "";
    if (isset($_FILES['mImage']) && $_FILES['mImage']['error'] == 0) {
        
        // --- PATH SETUP ---
        $targetDirAdmin = "uploads/";
        $targetDirMember = "C:/wamp64/www/memberspanel1/assets/img/";

        $ext = pathinfo($_FILES['mImage']['name'], PATHINFO_EXTENSION);
        $newFileName = "MEM_" . time() . "." . $ext;
        
        $uploadPathAdmin = $targetDirAdmin . $newFileName;
        $uploadPathMember = $targetDirMember . $newFileName;

        // Pehle folder check karein
        if (!is_dir($targetDirAdmin)) { mkdir($targetDirAdmin, 0777, true); }
        if (!is_dir($targetDirMember)) { mkdir($targetDirMember, 0777, true); }

        // 1. Admin folder mein upload karein
        if (move_uploaded_file($_FILES['mImage']['tmp_name'], $uploadPathAdmin)) {
            
            // 2. Member folder mein copy karein
            copy($uploadPathAdmin, $uploadPathMember);

            // 3. Purani image dono jagah se delete karna (Cleanup)
            if (!empty($data['image'])) {
                $oldFileAdmin = $targetDirAdmin . $data['image'];
                $oldFileMember = $targetDirMember . $data['image'];
                
                if (file_exists($oldFileAdmin)) { unlink($oldFileAdmin); }
                if (file_exists($oldFileMember)) { unlink($oldFileMember); }
            }
            
            $image_query = ", image='$newFileName'";
        }
    }

    $update_sql = "UPDATE members SET 
                   Name='$name', 
                   Email='$email', 
                   Contactno='$contact', 
                   specialization='$spec', 
                   trainer_id='$t_id', 
                   membership_plan='$plan' 
                   $image_query
                   WHERE id='$id'";

    if (mysqli_query($connection, $update_sql)) {
        echo "<script>alert('Member Updated Successfully in both panels!'); window.location.href='members_view.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Edit Member - Gains Fitness Club</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="assets/img/kaiadmin/favicon33.png" type="image/x-icon" />
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() { sessionStorage.fonts = true; },
        });
    </script>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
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
                    <div class="row justify-content-md-center">
                        <div class="col-md-10">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title">Edit Member: <?php echo htmlspecialchars($data['Name']); ?></div>
                                </div>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12 text-center mb-4">
                                                <img src="uploads/<?php echo $data['image']; ?>" 
                                                     style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 2px solid #177dff;"
                                                     onerror="this.src='assets/img/placeholder.jpg';">
                                                <div class="mt-2"><small>Current Profile Photo</small></div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Update Photo (Leave blank to keep current)</label>
                                                    <input type="file" class="form-control" name="mImage" accept="image/*" />
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Full Name</label>
                                                    <input type="text" class="form-control" name="mName" value="<?php echo htmlspecialchars($data['Name']); ?>" required />
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Email Address</label>
                                                    <input type="email" class="form-control" name="mEmail" value="<?php echo htmlspecialchars($data['Email']); ?>" required />
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Contact No</label>
                                                    <input type="text" class="form-control" name="mContactno" value="<?php echo htmlspecialchars($data['Contactno']); ?>" required />
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Specialization</label>
                                                    <select name="specialization" class="form-select" required>
                                                        <option value="Yoga" <?php if ($data['specialization'] == 'Yoga') echo 'selected'; ?>>Yoga</option>
                                                        <option value="Bodybuilding" <?php if ($data['specialization'] == 'Bodybuilding') echo 'selected'; ?>>Bodybuilding</option>
                                                        <option value="Zumba" <?php if ($data['specialization'] == 'Zumba') echo 'selected'; ?>>Zumba</option>
                                                        <option value="Weight Loss" <?php if ($data['specialization'] == 'Weight Loss') echo 'selected'; ?>>Weight Loss</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Assign Trainer</label>
                                                    <select name="trainer_id" class="form-select" required>
                                                        <?php
                                                        $t_res = mysqli_query($connection, "SELECT * FROM trainers");
                                                        while ($t = mysqli_fetch_assoc($t_res)) {
                                                            $selected = ($t['trainer_id'] == $data['trainer_id']) ? "selected" : "";
                                                            echo "<option value='" . $t['trainer_id'] . "' $selected>" . $t['trainer_name'] . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Membership Plan</label>
                                                    <select name="membership_plan" class="form-select">
                                                        <option value="Monthly" <?php if ($data['membership_plan'] == 'Monthly') echo 'selected'; ?>>Monthly</option>
                                                        <option value="Quarterly" <?php if ($data['membership_plan'] == 'Quarterly') echo 'selected'; ?>>Quarterly</option>
                                                        <option value="Yearly" <?php if ($data['membership_plan'] == 'Yearly') echo 'selected'; ?>>Yearly</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-action text-center pb-4">
                                        <button type="submit" name="btnSubmit" class="btn btn-success btn-lg">UPDATE MEMBER</button>
                                        <a href="members_view.php" class="btn btn-danger btn-lg">CANCEL</a>
                                    </div>
                                </form>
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
    <script src="assets/js/kaiadmin.min.js"></script>
</body>
</html>