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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gains Fitness Club - Portal Login</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link
        rel="icon"
        href="assets/img/kaiadmin/favicon33.png"
        type="image/x-icon" />
    <style>
        :root {
            --primary-gradient: linear-gradient(310deg, #5e72e4 0%, #825ee4 100%);
            --dark-blue: #344767;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #ffffff;
            margin: 0;
            height: 100vh;
            overflow: hidden;
        }

        .main-row { height: 100vh; }

        .image-side {
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1554284126-aa88f22d8b74');
            background-size: cover;
            background-position: center;
            border-radius: 15px;
            margin: 15px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            overflow: hidden;
            height: calc(100vh - 30px);
        }

        .image-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: var(--primary-gradient);
            opacity: 0.6;
            z-index: 1;
        }

        .image-content {
            position: relative;
            z-index: 2;
            padding: 0 10%;
        }

        .login-side {
            display: flex;
            align-items: center;
            justify-content: flex-start; 
            padding-left: 5% !important; 
        }

        .login-card {
            width: 100%;
            max-width: 400px;
        }

        .login-card h3 {
            font-weight: 700;
            color: var(--dark-blue);
            font-size: 2.2rem;
            margin-bottom: 5px;
        }

        .form-control {
            height: 50px;
            border-radius: 10px;
            border: 1px solid #d2d6da;
            margin-bottom: 10px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 2px rgba(94, 114, 228, 0.2);
            border-color: #5e72e4;
        }

        .btn-login {
            background: var(--primary-gradient);
            color: white;
            border: none;
            width: 100%;
            height: 48px;
            border-radius: 10px;
            font-weight: 700;
            text-transform: uppercase;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(50, 50, 93, .1), 0 3px 6px rgba(0, 0, 0, .08);
        }

        @media (max-width: 991px) {
            .image-side-col { display: none !important; }
            .login-side { width: 100% !important; justify-content: center; padding-left: 0 !important; }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row main-row g-0">
            
            <div class="col-lg-6 d-none d-lg-flex image-side-col">
                <div class="image-side w-100">
                    <div class="image-overlay"></div>
                    <div class="image-content">
                        <h2 class="mb-3 fw-bold text-white">"Gains Fitness Club"</h2>
                        <h4 class="fw-light text-white opacity-8">Your Health, Our Priority.</h4>
                        <p class="mt-4">Authorized Access Only. Admin & Trainer Portal.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 login-side">
                <div class="login-card">
                    <div class="mb-4">
                        <img src="assets/img/kaiadmin/favicon33.png" alt="logo" style="width: 85px;">
                    </div>
                    
                    <h3>Sign In</h3>
                    <p class="text-muted mb-4">Welcome back! Please enter your credentials.</p>

                    <form method="POST">
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold small text-uppercase" style="color: #8392ab;">Email Address</label>
                            <input type="email" name="username" class="form-control" placeholder="name@gainsfitness.com" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold small text-uppercase" style="color: #8392ab;">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>

                        <!-- <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="rememberMe">
                                <label class="form-check-label ms-2 small" for="rememberMe">Stay logged in</label>
                            </div>
                            <a href="#" class="text-sm text-primary fw-bold" style="text-decoration:none;">Forgot Password?</a>
                        </div> -->

                        <button type="submit" name="submit" class="btn btn-login">Login to Dashboard</button>
                    </form>

                    <!-- <div class="text-center mt-5">
                        <p class="text-sm text-muted">Technical issue? <a href="#" class="text-primary fw-bold" style="text-decoration:none;">Contact Support</a></p>
                    </div> -->
                </div>
            </div>

        </div>
    </div>

</body>
</html>