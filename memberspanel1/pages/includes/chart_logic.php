<?php
// Monthly Attendance Percentage
$currentMonth = date('m');
$currentYear = date('Y');
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);

$month_att_query = "SELECT COUNT(*) as total FROM attendance WHERE member_id = '$m_id' AND MONTH(attendance_date) = '$currentMonth' AND YEAR(attendance_date) = '$currentYear'";
$month_res = mysqli_query($connection, $month_att_query);
$month_data = mysqli_fetch_assoc($month_res);
$present_days = $month_data['total'];

$consistency_score = ($daysInMonth > 0) ? round(($present_days / $daysInMonth) * 100) : 0;

// Weekly Data for Bar Chart
$weekly_labels = [];
$weekly_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $weekly_labels[] = date('D', strtotime($date));
    
    $check_query = "SELECT id FROM attendance WHERE member_id = '$m_id' AND attendance_date = '$date'";
    $exists = mysqli_query($connection, $check_query);
    $weekly_data[] = (mysqli_num_rows($exists) > 0) ? 1 : 0;
}
?>