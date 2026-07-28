<?php
include "conn.php";

$holidays = [];

$sql = "SELECT holiday_date, reason 
        FROM gym_holidays 
        WHERE is_holiday = 1";

$result = $connection->query($sql);

while ($row = $result->fetch_assoc()) {
    $holidays[$row['holiday_date']] = $row['reason'];
}

echo json_encode($holidays);
