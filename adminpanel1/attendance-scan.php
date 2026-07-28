<?php include 'conn.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>SMART SCANNER | GAINS FITNESS</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" type="image/svg+xml" href="assets/img/kaiadmin/favicon33.png">

    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() { sessionStorage.fonts = true; },
        });
    </script>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
    
    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        #reader { 
            width: 100% !important; 
            border-radius: 15px; 
            overflow: hidden; 
            border: none !important;
        }
        #reader__dashboard_section_csr button {
            background-color: #59d05d !important;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .member-card { 
            display: none; 
            animation: slideIn 0.4s ease-out; 
        }
        @keyframes slideIn { 
            from { transform: scale(0.9); opacity: 0; } 
            to { transform: scale(1); opacity: 1; } 
        }
        .scan-box {
            border: 2px dashed #48abf7;
            border-radius: 20px;
            padding: 10px;
            background: #f9fbff;
        }
    </style>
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
                        <h4 class="page-title">Attendance Scanner</h4>
                        <ul class="breadcrumbs">
                            <li class="nav-home"><a href="#"><i class="flaticon-home"></i></a></li>
                            <li class="separator"><i class="flaticon-right-arrow"></i></li>
                            <li class="nav-item"><a href="#">Smart Check-in</a></li>
                        </ul>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="card card-round">
                                <div class="card-header text-center">
                                    <div class="card-title text-primary"><i class="fas fa-qrcode mr-2"></i> Scan Member QR Code</div>
                                </div>
                                <div class="card-body">
                                    
                                    <div id="reader-wrapper" class="text-center">
                                        <div class="scan-box mb-3">
                                            <div id="reader"></div>
                                        </div>
                                        <p class="text-muted small">Align QR code within the frame to scan</p>
                                    </div>

                                    <div id="memberDetail" class="member-card text-center py-4">
                                        <div class="avatar avatar-xxl mb-3">
                                            <img id="m_photo" src="" alt="Member" class="avatar-img rounded-circle border border-4 border-success shadow">
                                        </div>
                                        <h2 id="m_name" class="fw-bold text-dark mb-1"></h2>
                                        <div id="extra_info" class="mb-3"></div>
                                        <div id="m_msg_box" class="alert d-inline-block px-4 py-2 rounded-pill">
                                            <h4 id="m_msg" class="mb-0 fw-bold"></h4>
                                        </div>
                                        <div class="mt-4">
                                            <div class="progress progress-sm mb-1" style="height: 5px;">
                                                <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%"></div>
                                            </div>
                                            <span class="text-muted small">Auto-resetting in 4 seconds...</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <footer class="footer text-center">
                <div class="container-fluid">
                    <div class="copyright ml-auto">
                        2026, Smart Gym Access System
                    </div>				
                </div>
            </footer>
        </div>
    </div>

    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <script src="assets/js/kaiadmin.min.js"></script>

    <script>
        const html5QrCode = new Html5Qrcode("reader");
        const config = { fps: 15, qrbox: { width: 250, height: 250 } };

        const startScanner = () => {
            html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
            .catch(err => console.error("Scanner error:", err));
        };

        function onScanSuccess(decodedText) {
            html5QrCode.stop().then(() => {
                processAttendance(decodedText);
            });
        }

        function processAttendance(qrData) {
            fetch('process-scan.php?data=' + encodeURIComponent(qrData))
            .then(res => res.json())
            .then(data => {
                document.getElementById('reader-wrapper').style.display = 'none';
                document.getElementById('memberDetail').style.display = 'block';

                if(data.status === 'success') {
                    document.getElementById('m_photo').src = data.photo;
                    document.getElementById('m_name').innerText = data.name;
                    document.getElementById('m_msg').innerText = "WELCOME TO GYM!";
                    document.getElementById('m_msg_box').className = "alert alert-success d-inline-block px-4 py-2 rounded-pill";
                    document.getElementById('extra_info').innerHTML = `
                        <p class="mb-0"><strong>Time:</strong> ${data.time} | <strong>Slot:</strong> ${data.slot}</p>
                    `;
                } else {
                    document.getElementById('m_photo').src = "assets/img/team-2.jpg";
                    document.getElementById('m_name').innerText = "ACCESS DENIED";
                    document.getElementById('m_msg').innerText = data.message;
                    document.getElementById('m_msg_box').className = "alert alert-danger d-inline-block px-4 py-2 rounded-pill";
                }

                setTimeout(() => {
                    document.getElementById('memberDetail').style.display = 'none';
                    document.getElementById('reader-wrapper').style.display = 'block';
                    startScanner();
                }, 4000);
            })
            .catch(err => {
                alert("Connection Error: " + err);
                startScanner();
            });
        }

        startScanner();
    </script>
</body>
</html>