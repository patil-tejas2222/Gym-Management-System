<?php
session_start();
include 'conn.php'; // Aapka purana conn.php

if (isset($_POST["submit"])) {
    // Input ko clean kar rahe hain taaki error na aaye
    $email = mysqli_real_escape_string($connection, $_POST["username"]); 
    $pass  = mysqli_real_escape_string($connection, $_POST["password"]);

    // Aapke 'login' table ke columns: id, email, password
    $sql = "SELECT * FROM login WHERE email='$email' AND password='$pass'";
    $result = mysqli_query($connection, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Session start kar rahe hain
        $_SESSION["islogin"] = "yes";
        $_SESSION["admin_email"] = $row['email'];
        
        // Login hote hi Dashboard par bhej do
        echo "<script>window.location.href='dashboard.php'</script>";
    } else {
        echo "<script>alert('Galat Email ya Password! Phir se try karein.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta
    content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
    name="viewport" />
  <link
    rel="icon"
    href="assets/img/kaiadmin/favicon33.png"
    type="image/x-icon" />
  <title>Gains Fitness Club</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(120deg, #020617, #0f172a);
      font-family: 'Segoe UI', sans-serif;
    }

    /* 🔒 MAIN CARD SIZE FIX */
    .glass {
      width: 900px;
      height: 500px;
      display: flex;
      overflow: hidden;
      background: rgba(255, 255, 255, .1);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      box-shadow: 0 25px 50px rgba(0, 0, 0, .4);
      border: 1px solid rgba(255, 255, 255, .2);
    }

    /* LEFT IMAGE FIX */
    .login-img {
      width: 50%;
      height: 100%;
      background: url('https://images.unsplash.com/photo-1554284126-aa88f22d8b74') center/cover no-repeat;
    }

    /* RIGHT PANEL FIX */
    .login-panel {
      width: 50%;
      height: 100%;
      position: relative;
      padding: 40px;
      color: #fff;
    }

    /* INPUTS */
    .form-control {
      background: rgba(255, 255, 255, .15);
      border: none;
      color: #fff;
      padding: .8rem 1rem;
      border-radius: 12px;
    }

    .form-control::placeholder {
      color: #cbd5e1;
    }

    label {
      color: #e5e7eb;
    }

    /* 🔒 SUBMIT BUTTON SIZE FIX */
    .submit-btn {
      width: 150px;
      height: 45px;
      font-size: 16px;
      font-weight: 600;
      border-radius: 10px;
      background: rgba(255, 255, 255, .15);
      border: 2px solid #29b5dc;
      color: #fff;
      transition: .3s;
    }

    .submit-btn:hover {
      box-shadow: 0 0 40px 40px #29b5dc inset;
    }

    .submit-btn:focus {
      outline: none;
      box-shadow: none;
    }

    /* 🔒 FOOTER FIX */
    .ltn {
      position: absolute;
      bottom: 15px;
      right: 20px;
      font-size: 13px;
      color: #bfc7d5;
      opacity: .7;
    }
  </style>
</head>

<body class="d-flex align-items-center justify-content-center">

  <div class="glass">

    <!-- LEFT IMAGE -->
    <div class="login-img d-none d-md-block"></div>

    <!-- RIGHT FORM -->
    <div class="login-panel">

      <div class="text-center mb-4">
        <i class="bi bi-lightning-charge-fill fs-1 text-warning"></i>
        <h2 class="fw-bold mt-2">Gains Fitness Club</h2>
        <p class="text-secondary">Login & Start Training</p>
      </div>

      <form method="POST">
        <div class="mb-3">
          <label>Username / Email</label>
          <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>

        <div class="mb-4">
          <label>Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <div class="text-center">
          <input type="submit" name="submit" value="Submit" class="submit-btn">
        </div>

        <div class="ltn">
          <small>© 2025 PowerFit Gym</small>
        </div>
      </form>

    </div>
  </div>

</body>

</html>