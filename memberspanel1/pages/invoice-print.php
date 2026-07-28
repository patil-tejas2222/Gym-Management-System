<?php
session_start();
include 'conn.php';

if (!isset($_GET['id'])) {
    die("Invalid Access");
}

$rzp_id = mysqli_real_escape_string($connection, $_GET['id']);

// Transaction details nikalo
$query = "SELECT * FROM payment_1 WHERE razorpay_id = '$rzp_id' LIMIT 1";
$result = mysqli_query($connection, $query);
$invoice = mysqli_fetch_assoc($result);

if (!$invoice) {
    die("Invoice not found!");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Invoice - <?php echo $rzp_id; ?></title>
    <link id="pagestyle" href="../assets/css/argon-dashboard.css" rel="stylesheet" />
    <style>
        @media print {
            .btn-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="container py-5">
        <div class="card p-4 shadow-none border">
            <div class="row mb-4">
                <div class="col-6">
                   
                    <img src="../assets/img/favicon333.png" class="navbar-brand-img" alt="Gains Fitness Club"
                style="max-height: 100px; width: 140px; margin-top: -10px;">
                    <p class="text-sm">Andhra Bank Rd, Desa Pathrunipalem,<br>
                                                        Visakhapatnam, Andhra Pradesh 531021.<br>Contact: +91 9876543210</p>
                </div>
                <div class="col-6 text-end">
                    <h4>INVOICE</h4>
                    <p class="mb-0">ID: #<?php echo $invoice['razorpay_id']; ?></p>
                    <p>Date: <?php echo date('d M, Y', strtotime($invoice['payment_date'])); ?></p>
                </div>
            </div>

            <hr class="horizontal dark">

            <div class="row my-4">
                <div class="col-12">
                    <p class="text-muted text-sm text-uppercase font-weight-bold">Bill To:</p>
                    <h5 class="mb-0"><?php echo $invoice['member_name']; ?></h5>
                    <p class="text-sm">Gym Membership</p>
                </div>
            </div>

            <table class="table align-items-center mb-0">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="text-uppercase text-xs font-weight-bolder">Description</th>
                        <th class="text-end text-uppercase text-xs font-weight-bolder">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <h6 class="mb-0 text-sm">Gym Membership Fees - Online Payment</h6>
                            <p class="text-xs text-muted mb-0">Razorpay Transaction ID: <?php echo $rzp_id; ?></p>
                        </td>
                        <td class="text-end font-weight-bold">₹<?php echo number_format($invoice['amount'], 2); ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="row mt-5">
                <div class="col-6">
                    <p class="text-sm">Payment Method: <b><?php echo $invoice['payment_method']; ?></b></p>
                    <p class="text-sm text-success">Status: <b><?php echo $invoice['status']; ?></b></p>
                </div>
                <div class="col-6 text-end">
                    <h4 class="mt-2">Total: ₹<?php echo number_format($invoice['amount'], 2); ?></h4>
                </div>
            </div>

            <hr class="horizontal dark mt-5">
            <p class="text-center text-xs text-muted">This is a computer-generated invoice. No signature required.</p>
        </div>

        <div class="text-center mt-4 btn-print">
            <button onclick="window.print()" class="btn btn-primary">Download PDF / Print</button>
            <a href="billing.php" class="btn btn-link text-dark">Back to Billing</a>
        </div>
    </div>
</body>

</html>