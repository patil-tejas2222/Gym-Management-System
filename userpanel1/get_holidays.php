<?php
include "conn.php";

header('Content-Type: application/json');

$holidays = [];

/* DB connection check */
if (!$connection) {
    echo json_encode($holidays);
    exit;
}

$sql = "SELECT holiday_date, reason 
        FROM gym_holidays 
        WHERE is_holiday = 1";

$result = mysqli_query($connection, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $holidays[$row['holiday_date']] = $row['reason'];
    }
}

echo json_encode($holidays);
