<?php
include 'conn.php';

if (isset($_GET['id'])) {

    $blog_id = $_GET['id'];

    // pehle image ka naam nikalo
    $getImg = mysqli_query($connection, "SELECT blog_img FROM blog WHERE blog_id='$blog_id'");
    $row = mysqli_fetch_assoc($getImg);

    if (!empty($row['blog_img'])) {
        $img_path = "upload/" . $row['blog_img'];
        if (file_exists($img_path)) {
            unlink($img_path); // image delete
        }
    }

    // ab record delete
    $delete = mysqli_query($connection, "DELETE FROM blog WHERE blog_id='$blog_id'");

    if ($delete) {
        echo "<script>alert('Blog Deleted Successfully');</script>";
        echo "<script>window.location.href='blog_view.php';</script>";
    } else {
        echo mysqli_error($connection);
    }
}
?>
