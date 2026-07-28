<?php
include 'conn.php';

if (isset($_POST['btnUpdateTrainer'])) {
    $id = $_POST['trainer_id'];
    $tname = mysqli_real_escape_string($connection, $_POST['tname']);
    $temail = mysqli_real_escape_string($connection, $_POST['temail']);
    $tspecial = mysqli_real_escape_string($connection, $_POST['tspecial']);
    $tshift = mysqli_real_escape_string($connection, $_POST['tshift']);
    $texp = $_POST['texp'];
    $old_photo = $_POST['old_photo'];

    // Folder Path variable mein rakhein
    $upload_dir = "assets/img/trainers/";

    // New Photo Logic
    if (!empty($_FILES["tphoto"]["name"])) {
        $filename = time() . "_" . $_FILES["tphoto"]["name"]; // Unique naam taaki purani file overwrite na ho
        $tempname = $_FILES["tphoto"]["tmp_name"];

        // Photo move karo
        if (move_uploaded_file($tempname, $upload_dir . $filename)) {
            // Agar purani photo "user.jpg" nahi hai, toh use folder se delete kar sakte hain (Optional)
            if ($old_photo != "user.jpg" && file_exists($upload_dir . $old_photo)) {
                unlink($upload_dir . $old_photo);
            }
        } else {
            // Agar upload fail hua toh purani hi rehne do
            $filename = $old_photo;
            echo "<script>alert('Photo upload failed but data updated.');</script>";
        }
    } else {
        $filename = $old_photo;
    }

    $sql = "UPDATE trainers SET 
            trainer_name='$tname', 
            email='$temail', 
            specialization='$tspecial', 
            shift='$tshift', 
            experience='$texp', 
            trainer_photo='$filename' 
            WHERE trainer_id ='$id'";

    if (mysqli_query($connection, $sql)) {
        echo "<script>alert('Updated Successfully!'); window.location.href='trainers_view.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
