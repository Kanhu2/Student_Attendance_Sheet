<?php
include('dbconnection.php');

$msg = "";
if(isset($_GET['email'])) {
    $email = $_GET['email'];

    $select = "SELECT email FROM admin WHERE email = :email";
    $stmt = $pdo->prepare($select);
    $stmt->execute([':email' => $email]);

    if($stmt->fetch()) {
        $msg = 1;
    } else {
        $msg = 0;
    }

    echo $msg;
}

if(isset($_GET['studentEmail'])) {
    $email = $_GET['studentEmail'];

    $select = "SELECT email FROM student_details WHERE email = :email";
    $stmt = $pdo->prepare($select);
    $stmt->execute([':email' => $email]);

    if($stmt->fetch()) {
        $msg = 1;
    } else {
        $msg = 0;
    }

    echo $msg;
}
?>