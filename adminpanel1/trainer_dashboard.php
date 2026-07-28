<?php
session_start();
if(!isset($_SESSION["islogin"]) || $_SESSION["user_role"] !== 'trainer'){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Dashboard - Gains Fitness</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar-width: 260px; }
        body { background-color: #f4f7f6; font-family: 'Open Sans', sans-serif; }
        
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: #1a2035;
            color: white;
            position: fixed;
            padding: 20px;
        }
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .nav-link { color: #b9bbbe; padding: 12px; border-radius: 8px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        .stat-card { border-left: 4px solid #5e72e4; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4 class="text-center fw-bold mb-4 mt-2">TRAINER PANEL</h4>
        <hr>
        <nav class="nav flex-column">
            <a class="nav-link active" href="#"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a class="nav-link" href="#"><i class="bi bi-people me-2"></i> My Clients</a>
            <a class="nav-link" href="#"><i class="bi bi-calendar-check me-2"></i> Attendance</a>
            <a class="nav-link" href="#"><i class="bi bi-journal-text me-2"></i> Diet Plans</a>
            <a class="nav-link text-danger mt-5" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Welcome, Trainer! 👋</h4>
            <span class="badge bg-primary p-2"><?php echo $_SESSION["user_email"]; ?></span>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card p-3 stat-card">
                    <small class="text-muted">Total Clients</small>
                    <h2 class="fw-bold">24</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 stat-card" style="border-color: #2dce89;">
                    <small class="text-muted">Today's Sessions</small>
                    <h2 class="fw-bold">08</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 stat-card" style="border-color: #fb6340;">
                    <small class="text-muted">Pending Plans</small>
                    <h2 class="fw-bold">03</h2>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0">Today's Training Schedule</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Client Name</th>
                            <th>Time</th>
                            <th>Workout Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-3 fw-bold">Rahul Sharma</td>
                            <td>07:00 AM</td>
                            <td>Chest & Triceps</td>
                            <td><span class="badge bg-success">Done</span></td>
                        </tr>
                        <tr>
                            <td class="ps-3 fw-bold">Priya Patel</td>
                            <td>09:30 AM</td>
                            <td>Cardio / Fat Loss</td>
                            <td><span class="badge bg-warning text-dark">Upcoming</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>