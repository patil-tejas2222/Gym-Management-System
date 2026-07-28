<?php 
include 'conn.php'; 

// Payment submit hone par logic
if(isset($_POST['btnPaySalary'])) {
    $t_id = $_POST['trainer_id'];
    $amount = $_POST['amount'];
    $p_date = $_POST['payment_date'];
    $p_mode = $_POST['payment_mode'];
    $s_month = $_POST['salary_month'];
    $remarks = $_POST['remarks'];

    $insert = "INSERT INTO trainer_salary (trainer_id, amount_paid, payment_date, payment_mode, salary_month, notes) 
               VALUES ('$t_id', '$amount', '$p_date', '$p_mode', '$s_month', '$remarks')";
    
    if(mysqli_query($connection, $insert)) {
        echo "<script>alert('Salary Record Added Successfully!'); window.location='trainer_py_history.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Pay Trainer - Gym Management</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
</head>
<body>
    <div class="wrapper">
        <?php include 'sideBar.php'; ?>
        <div class="main-panel">
            <div class="container">
                <div class="page-inner">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <div class="card-title text-white">Record Trainer Salary</div>
                                </div>
                                <form action="" method="POST">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Select Trainer</label>
                                                    <select class="form-select" name="trainer_id" required>
                                                        <option value="">-- Choose Trainer --</option>
                                                        <?php
                                                        $t_query = mysqli_query($connection, "SELECT trainer_id, trainer_name FROM trainers");
                                                        while($t_row = mysqli_fetch_array($t_query)) {
                                                            echo "<option value='".$t_row['trainer_id']."'>".$t_row['trainer_name']."</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Amount (₹)</label>
                                                    <input type="number" class="form-control" name="amount" placeholder="Enter Amount" required />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Payment Date</label>
                                                    <input type="date" class="form-control" name="payment_date" value="<?php echo date('Y-m-d'); ?>" required />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Salary for Month</label>
                                                    <select class="form-select" name="salary_month" required>
                                                        <option>January 2026</option>
                                                        <option selected>February 2026</option>
                                                        <option>March 2026</option>
                                                        </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Payment Mode</label>
                                                    <select class="form-select" name="payment_mode">
                                                        <option>Cash</option>
                                                        <option>UPI / PhonePe</option>
                                                        <option>Bank Transfer</option>
                                                        <option>Check</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Remarks / Notes</label>
                                                    <textarea class="form-control" name="remarks" rows="2" placeholder="Any extra details..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-action text-right">
                                        <button type="submit" name="btnPaySalary" class="btn btn-success">Save Payment</button>
                                        <a href="trainers_view.php" class="btn btn-danger">Cancel</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>