<?php
session_start();
include 'conn.php';

/*
// Admin login check (agar use karte ho to uncomment)
if(!isset($_SESSION['admin_id'])){
    header("location:login.php");
    exit;
}
*/

// Members list
$members = mysqli_query($connection, "SELECT id, name FROM members");

// Entry submit
if(isset($_POST['mark_entry'])){

    $member_id = $_POST['member_id'];   // ✅ correct name
    $time_slot = $_POST['time_slot'];   // ✅ correct name

    $attendance_date = date('Y-m-d');
    $entry_time = date('H:i:s');

    $insert = mysqli_query($connection,
        "INSERT INTO attendance
        (member_id, attendance_date, time_slot, entry_time)
        VALUES
        ('$member_id', '$attendance_date', '$time_slot', '$entry_time')"
    );

    if($insert){
        $msg = "Entry marked successfully ($time_slot)";
    } else {
        $msg = "Something went wrong!";
    }
}


   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Entry</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Mark Member Entry</h4>
        </div>
        <div class="card-body">

            <?php if(isset($msg)) { ?>
                <div class="alert alert-info"><?= $msg ?></div>
            <?php } ?>

            <form method="POST">
                
                <div class="mb-3">
                    <label class="form-label">Select Member</label>
                    <select name="member_id" class="form-control" required>
                        <option value="">-- Select Member --</option>
                        <?php while($row = mysqli_fetch_assoc($members)) { ?>
                            <option value="<?= $row['id'] ?>">
                                <?= $row['name'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Select Time Slot</label>
                    <select name="time_slot" class="form-control" required>
                        <option value="">-- Select Slot --</option>
                        <option value="Morning">Morning</option>
                        <option value="Afternoon">Afternoon</option>
                        <option value="Evening">Evening</option>
                        <option value="Night">Night</option>
                    </select>
                </div>

                <button type="submit" name="mark_entry" class="btn btn-primary">
                    Mark Entry
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
