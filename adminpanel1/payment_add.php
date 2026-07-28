<?php
include 'conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['member_name'])) {

  $name    = mysqli_real_escape_string($connection, $_POST['member_name']);
  $amount  = mysqli_real_escape_string($connection, $_POST['amount']);
  $p_date  = mysqli_real_escape_string($connection, $_POST['payment_date']);
  $method  = mysqli_real_escape_string($connection, $_POST['payment_method']);
  $status  = mysqli_real_escape_string($connection, $_POST['status']);
  $rzp_id  = mysqli_real_escape_string($connection, $_POST['razorpay_payment_id']);

  // Table: payment_1
  $sql = "INSERT INTO payment_1 (member_name, payment_date, amount, payment_method, status, razorpay_id) 
          VALUES ('$name', '$p_date', '$amount', '$method', '$status', '$rzp_id')";

  if (mysqli_query($connection, $sql)) {
    // Sirf itna rakho, notification wali query delete kar do
    echo "<script>alert('Success! Data Saved Successfully'); window.location.href='payment_view.php';</script>";
  } else {
    echo "Database Error: " . mysqli_error($connection);
  }
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Add Payment | Gym Management</title>
  <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
  <link rel="icon" type="image/svg+xml" href="assets/img/kaiadmin/favicon33.png">

  <script src="assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: {
        families: ["Public Sans:300,400,500,600,700"]
      },
      custom: {
        families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
        urls: ["assets/css/fonts.min.css"],
      },
      active: function() {
        sessionStorage.fonts = true;
      },
    });
  </script>

  <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/plugins.min.css" />
  <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>

<body>
  <div class="wrapper">
    <?php include 'sideBar.php'; ?>

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo">
          <div class="logo-header" data-background-color="dark">
            <a href="index.php" class="logo">
              <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
            </a>
          </div>
        </div>
        <?php include 'neevbar.php'; ?>
      </div>

      <div class="container">
        <div class="page-inner">
          <div class="page-header">
            <h3 class="fw-bold mb-3">Payments</h3>
          </div>
          <div class="row">
            <div class="col-md-12">
              <form id="paymentForm" method="POST">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Add New Payment</div>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Member Name</label>
                          <input type="text" name="member_name" id="member_name" class="form-control" placeholder="Enter Name" required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Amount (₹)</label>
                          <input type="number" name="amount" id="amount" class="form-control" placeholder="0.00" required>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Payment Date</label>
                          <input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Method</label>
                          <select name="payment_method" id="payment_method" class="form-control">
                            <option value="Cash">Cash</option>
                            <option value="Online">Online (Razorpay)</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <label>Status</label>
                      <select name="status" id="status" class="form-control">
                        <option value="Paid">Paid</option>
                        <option value="Pending">Pending</option>
                      </select>
                    </div>

                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id" value="N/A">
                  </div>
                  <div class="card-action">
                    <button type="button" onclick="handlePay(event)" class="btn btn-success">Save Payment</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <?php include 'footer.php' ?>
    </div>
  </div>

  <script src="assets/js/core/jquery-3.7.1.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
  <script src="assets/js/kaiadmin.min.js"></script>

  <script>
    function handlePay(e) {
      var method = document.getElementById('payment_method').value;
      var amt = document.getElementById('amount').value;
      var name = document.getElementById('member_name').value;

      if (name == "" || amt == "") {
        alert("Please fill Member Name and Amount");
        return;
      }

      if (method === 'Online') {
        var options = {
          "key": "rzp_test_SDC0HWIwF5vFnl",
          "amount": amt * 100,
          "currency": "INR",
          "name": "Gym Management",
          "handler": function(response) {
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('status').value = 'Paid';
            document.getElementById('paymentForm').submit();
          },
          "prefill": {
            "name": name
          },
          "theme": {
            "color": "#1572E8"
          }
        };
        var rzp = new Razorpay(options);
        rzp.open();
      } else {
        document.getElementById('paymentForm').submit();
      }
    }
  </script>
</body>

</html>