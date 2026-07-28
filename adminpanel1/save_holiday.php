<?php
include "conn.php";

$date   = $_POST['date'] ?? '';
$reason = trim($_POST['reason'] ?? '');

if ($date == '') {
    exit;
}

if ($reason == '') {
    // DELETE holiday
    $stmt = $connection->prepare("DELETE FROM gym_holidays WHERE holiday_date = ?");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    echo "deleted";
} else {
    // INSERT / UPDATE
    $stmt = $connection->prepare(
        "INSERT INTO gym_holidays (holiday_date, is_holiday, reason)
         VALUES (?, 1, ?)
         ON DUPLICATE KEY UPDATE reason = ?, is_holiday = 1"
    );
    $stmt->bind_param("sss", $date, $reason, $reason);
    $stmt->execute();
    echo "saved";
} ?>
