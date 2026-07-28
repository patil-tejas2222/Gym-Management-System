<?php
include 'conn.php';

// Check karein ki URL mein ID mil rahi hai ya nahi
if (isset($_GET['id'])) {
    $tid = $_GET['id'];

    // 1. Pehle database se image ka naam nikal lo taaki file delete kar sakein
    $select_query = "SELECT trainer_photo FROM trainers WHERE trainer_id = '$tid'";
    $select_res = mysqli_query($connection, $select_query);
    $row = mysqli_fetch_array($select_res);
    
    $photo_name = $row['trainer_photo'];
    $photo_path = "upload/" . $photo_name;

    // 2. Agar folder mein photo hai, toh use uda do (unlink)
    if (!empty($photo_name) && file_exists($photo_path)) {
        unlink($photo_path); 
    }

    // 3. Ab database se record delete karein
    $delete_query = "DELETE FROM trainers WHERE trainer_id = '$tid'";
    $res = mysqli_query($connection, $delete_query);

    if ($res) {
        echo "<script>
                alert('Trainer and Photo deleted successfully!');
                window.location.href='trainers_view.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
} else {
    // Agar koi bina ID ke ye page khole toh wapas bhej do
    header("Location: trainers_view.php");
}
?>