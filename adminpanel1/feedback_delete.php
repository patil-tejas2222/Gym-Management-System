<?php
include 'conn.php';

if (isset($_GET["id"])) {
    $workoutid = $_GET["id"];
   $sqlDetails="select * from feedback where feed_id=$workoutid";
   $row=mysqli_query($connection,$sqlDetails);

   $result=mysqli_fetch_assoc($row);
  

    $sql = "DELETE FROM feedback WHERE feed_id = $workoutid";
    
    $result = mysqli_query($connection, $sql);
   
     if ($result) {
        echo "<script>alert('Record Deleted Successfully');</script>";
        echo "<script>window.location.href='feedback_view.php'</script>";
    } 
}
?>