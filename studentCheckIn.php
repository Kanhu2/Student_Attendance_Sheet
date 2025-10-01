<?php
session_start();
include('dbconnection.php');

$student_name = $_SESSION['session_studentName'];

date_default_timezone_set("Asia/Kolkata");

$today = date("Y-m-d");
$check_in_time = date("h:i:s");

// print_r($today);print_r($check_in_time);die;


// $checkSql = "SELECT * FROM attendance 
//             WHERE student_name = :student_name AND attendance_date = :attendance_date";
// $stmt = $pdo->prepare($checkSql);
// $stmt->execute([
//     ':student_name' => $student_name,
//     ':attendance_date' => $today
// ]);

// if ($stmt->rowCount() > 0) {
//     echo "Already Checked In";
// } else {
    $insert = "INSERT INTO attendance(student_name, check_in_time, attendance_date) VALUES(:student_name, :check_in_time, :attendance_date)";
    $result = $pdo->prepare($insert);
    $result->execute([
        ':student_name' => $student_name,
        ':check_in_time' => $check_in_time,
        ':attendance_date' => $today
    ]);

    if ($result) {
        $_SESSION['session_checkInStart'] = $check_in_time;
        echo "Check-in Success";
    } else {
        echo "Check-in Failed";
    }
// }
