<?php
include 'conn.php';

if (isset($_GET["id"])) {
    $workoutid = $_GET["id"];
   $sqlDetails="select * from workout where workOutId=$workoutid";
   $row=mysqli_query($connection,$sqlDetails);

   $result=mysqli_fetch_assoc($row);
   $imageDelete=$result["workoutlistimg"];

    $sql = "DELETE FROM workout WHERE workOutId = $workoutid";
    $result = mysqli_query($connection, $sql);
    unlink("./upload/$imageDelete");
     if ($result) {
        echo "<script>alert('Record Deleted Successfully');</script>";
        echo "<script>window.location.href='workout_View.php'</script>";
    } 
}
?>