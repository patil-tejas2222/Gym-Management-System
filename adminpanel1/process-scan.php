<?php
// Errors ko hide karo taaki JSON clean rahe
error_reporting(0);
ini_set('display_errors', 0);

include 'conn.php'; 
header('Content-Type: application/json');

// Indian Timezone
date_default_timezone_set('Asia/Kolkata'); 

$qr_string = $_GET['data'] ?? ''; 

// 1. Member ID Extraction
preg_match('/MEMBER_ID:(\d+)/', $qr_string, $matches);
$m_id = isset($matches[1]) ? $matches[1] : filter_var($qr_string, FILTER_SANITIZE_NUMBER_INT);

if (!$m_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid QR Data']);
    exit;
}

// 2. Member details fetch karna
$query = "SELECT Name, image, expiry_date FROM members WHERE id = '$m_id'";
$res = mysqli_query($connection, $query);
$user = mysqli_fetch_assoc($res);

if ($user) {
    $today = date('Y-m-d');
    $display_time = date('h:i A'); // 12-hour format screen ke liye
    
    $m_name = $user['Name'];
    
    // FIX 1: Database ENUM ke hisaab se value (Morning, Afternoon, Evening, Night)
    $m_slot = "Morning"; 
    
    $user_img = (!empty($user['image'])) ? "uploads/" . $user['image'] : "assets/img/team-2.jpg";

    if ($user['expiry_date'] >= $today) {
        
        // FIX 2: entry_time ko query se hata diya kyunki database use auto-generate kar raha hai
        // Backticks strictly added for table and column names
        $insert_query = "INSERT INTO `attendance` (`member_id`, `attendance_date`, `time_slot`) 
                         VALUES ('$m_id', '$today', '$m_slot')";
        
        if(mysqli_query($connection, $insert_query)) {
            echo json_encode([
                'status' => 'success',
                'name' => $m_name,
                'photo' => $user_img,
                'time' => $display_time,
                'slot' => $m_slot,
                'message' => 'ENTRY GRANTED'
            ]);
        } else {
            // Error handling ke liye
            echo json_encode(['status' => 'error', 'message' => 'DB Error: ' . mysqli_error($connection)]);
        }
    } else {
        echo json_encode([
            'status' => 'error', 
            'name' => $m_name,
            'photo' => $user_img,
            'message' => 'MEMBERSHIP EXPIRED!'
        ]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Member Not Found (ID: '.$m_id.')']);
}
?>