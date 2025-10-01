<?php
session_start();
include('dbconnection.php');

date_default_timezone_set("Asia/Kolkata");

$today = date("Y-m-d");
$check_out_time = date("h:i:s");

$email = $_SESSION['session_studentEmail'];
$student_name = $_SESSION['session_studentName'];

$update = "UPDATE attendance SET check_out_time = :check_out_time
        WHERE student_name = :student_name AND attendance_date = :today AND check_out_time IS NULL";
$updatestmt = $pdo->prepare($update);
$updatestmt->execute([
    ':check_out_time' => $check_out_time,
    ':student_name' => $student_name,
    ':today' => $today
]);

if ($updatestmt) {
    echo "Check-out success.";
} else {
    echo "Check out failed.";
}

$select = "SELECT id, check_in_time, check_out_time FROM attendance 
    WHERE student_name = :student_name AND attendance_date = :today";
$stmt = $pdo->prepare($select);
$stmt->execute([
    ':student_name' => $student_name,
    ':today' => $today
]);

$totalSeconds = 0;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $checkInTime = strtotime($row['check_in_time']);
    $checkOutTime = strtotime($row['check_out_time']);

    if ($checkOutTime > $checkInTime) {
        $time_difference = ($checkOutTime - $checkInTime); // in seconds
        $totalSeconds += $time_difference;

        $time_duration = $time_difference;
        $time = gmdate("H:i:s", $time_duration);

        $totalHours = $totalSeconds / 3600; //convert into hours
    }

    if ($totalHours >= 4 && $totalHours < 6) {
        $day_count = "Halfday";
    } else if ($totalHours < 4) {
        $day_count = "Absent";
    } else if ($totalHours >= 6) {
        $day_count = "Fullday";
    } else {
        $day_count = "Halfday";
    }

    $summaryUpdate = "UPDATE attendance SET time_duration = :time, day_count = :day_count
            WHERE student_name = :student_name AND attendance_date = :today ORDER BY id DESC LIMIT 1";
    $summaryStmt = $pdo->prepare($summaryUpdate);
    $summaryStmt->execute([
        ':time' => $time,
        ':day_count' => $day_count,
        ':student_name' => $student_name,
        ':today' => $today,
    ]);

    // echo "Attendance updated successfully as $day_count";
}

if ($summaryStmt) {
    echo " Attendance updated successfully";
} else {
    echo " Attendance update failed";
}
