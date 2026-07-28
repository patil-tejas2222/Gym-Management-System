<?php
include 'conn.php';

if (isset($_POST['btnSaveTrainer'])) {
    $tname = $_POST['tname'];
    $temail = $_POST['temail'];
    $tspecial = $_POST['tspecial'];
    $tshift = $_POST['tshift'];
    $tcontact = $_POST['tcontact'];
    $texp = $_POST['texp'];

    // 1. Destination Folder
    $target_folder = "assets/img/trainers/";
    
    // Folder agar nahi bana toh create karein
    if (!is_dir($target_folder)) {
        mkdir($target_folder, 0777, true);
    }

    $pname = $_FILES['tphoto']['name'];
    $tmp_name = $_FILES['tphoto']['tmp_name'];

    if (!empty($pname)) {
        // Unique name dena taaki purani file delete na ho (e.g. 17000000_photo.jpg)
        $pname = time() . "_" . $pname; 
        $target_file = $target_folder . $pname;

        if (move_uploaded_file($tmp_name, $target_file)) {
            // Success
        } else {
            echo "Error: Image upload fail hui.";
            $pname = "user.jpg"; 
        }
    } else {
        $pname = "user.jpg"; 
    }

    // 2. Database Query
    $query = "INSERT INTO trainers (trainer_name, specialization, contact, email, experience, shift, trainer_photo) 
              VALUES ('$tname', '$tspecial', '$tcontact', '$temail', '$texp', '$tshift', '$pname')";

    $res = mysqli_query($connection, $query);

    if ($res) {
        echo "<script>
                alert('Trainer Added & Photo Saved to assets/img/trainers/!');
                window.location.href='trainers_view.php';
              </script>";
    } else {
        echo "Database Error: " . mysqli_error($connection);
    }
}
