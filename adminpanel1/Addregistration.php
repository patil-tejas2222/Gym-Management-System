<?php
include 'conn.php';

if (isset($_POST["btnSubmit"])) {

  // Form se data uthana
  $memberId_val  = $_POST["mName"];   // Member ID (Aap ise status ya kisi aur column mein daalna chahte hain?)
  $workoutId_val = $_POST["mEmail"];  // Workout ID

  // FIXED QUERY: Wahi columns use kiye jo aapki table mein hain
  // Agar aapke paas member store karne ka column nahi hai, toh hum sirf workout aur status save karenge
  $sql = "INSERT INTO registration (workOutId, status) 
          VALUES ('$workoutId_val', '$memberId_val')";

  $result = mysqli_query($connection, $sql);

  if ($result) {
    echo "<script>alert('Record Inserted');</script>";
    echo "<script>window.location.href='Registration.php'</script>";
  } else {
    // Agar error aaye toh ye line bata degi ki kyun aa raha hai
    echo "Database Error: " . mysqli_error($connection);
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Gains Fitness Club</title>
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
            <div class="col-md-6">
              <div class="card">
                <div class="card-header">
                  <div class="card-title">Add Registration</div>
                </div>
                <form method="post">
                  <div class="card-body">
                    <div class="form-group">
                      <label>Select Member</label>
                      <select class="form-control" name="mName" required>
                        <option value="">-- Choose Member --</option>
                        <?php
                        $sql_m = "SELECT id, Name FROM members";
                        $res_m = mysqli_query($connection, $sql_m);
                        while ($row = mysqli_fetch_assoc($res_m)) {
                          echo "<option value='" . $row['id'] . "'>" . $row['Name'] . "</option>";
                        }
                        ?>
                      </select>
                    </div>

                    <div class="form-group">
                      <label>Select Workout Day</label>
                      <select class="form-control" name="mEmail" required>
                        <option value="">-- Choose Workout --</option>
                        <?php
                        $sql_w = "SELECT workOutId, day FROM workout";
                        $res_w = mysqli_query($connection, $sql_w);
                        while ($row = mysqli_fetch_assoc($res_w)) {
                          echo "<option value='" . $row['workOutId'] . "'>" . $row['day'] . "</option>";
                        }
                        ?>
                      </select>
                    </div>
                  </div>

                  <div class="card-action text-center">
                    <input type="submit" value="Submit Registration" name="btnSubmit" class="btn btn-success">
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include 'footer.php' ?>
  </div>
</body>

</html>