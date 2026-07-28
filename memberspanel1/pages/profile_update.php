<?php
session_start();
include 'conn.php';

if (isset($_POST['save_profile'])) {
    $m_id = $_SESSION["m_id"];
    $new_name = mysqli_real_escape_string($connection, $_POST['full_name']);
    $new_contact = mysqli_real_escape_string($connection, $_POST['contact']);

    $update_sql = "UPDATE members SET Name = '$new_name', Contactno = '$new_contact'";

    // Photo upload check
    if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
        $upload_dir = "../../adminpanel1/uploads/"; // Path check kar lena
        $ext = pathinfo($_FILES['profile_img']['name'], PATHINFO_EXTENSION);
        $file_name = "user_" . $m_id . "_" . time() . "." . $ext;

        if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $upload_dir . $file_name)) {
            $update_sql = "UPDATE members SET Name = '$new_name', Contactno = '$new_contact', image = '$file_name'";
        }
    }

    $update_sql .= " WHERE id = '$m_id'";

    if (mysqli_query($connection, $update_sql)) {
        $_SESSION['m_name'] = $new_name;
        header("Location: profile.php?msg=Profile Updated Successfully&status=success");
    } else {
        header("Location: profile.php?msg=Update Failed&status=error");
    }
}
