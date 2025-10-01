<?php
session_start();
include('dbconnection.php');

if (!$_SESSION['session_studentLogin']) {
    header('location:index.php?msg=You are not a student');
}

if (isset($_GET['sname'])) {
    $sname = $_GET['sname'];
} else {
    $_GET['sname'];
}
if (isset($_GET['mode'])) {
    $mode = $_GET['mode'];
} else {
    $_GET['mode'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="row mt-5">
            <div class="col-md-12">
                <h2 style="text-align: center;">Attendance Sheet</h2>

                <?php
                echo '
                    <table class="table table-bordered table-hover text-center align-middle mt-5">
                        <thead class="table-dark">
                            <tr>
                                <th>Sl no.</th>
                                <th>Name</th>
                                <th>CheckIn</th>
                                <th>CheckOut</th>
                                <th>Time Duration</th>
                                <th>Attendance Date</th>
                                <th>Day Count</th>
                            </tr>
                        </thead>
                        <tbody>';

                $today = date("Y-m-d");
                $firstCheckInQuery = "SELECT check_in_time FROM attendance 
                    WHERE student_name = :sname AND attendance_date = :today ORDER BY id ASC LIMIT 1";
                $firstStmt = $pdo->prepare($firstCheckInQuery);
                $firstStmt->execute([
                    ':sname' => $sname,
                    ':today' => $today
                ]);
                $firstRow = $firstStmt->fetch(PDO::FETCH_ASSOC);

                $lastCheckOutQuery = "SELECT * FROM attendance 
                    WHERE student_name = :sname AND attendance_date = :today ORDER BY id DESC LIMIT 1";
                $lastStmt = $pdo->prepare($lastCheckOutQuery);
                $lastStmt->execute([
                    ':sname' => $sname,
                    ':today' => $today
                ]);
                $lastRow = $lastStmt->fetch(PDO::FETCH_ASSOC);

                // $time_duration = $lastRow['time_duration'];
                // $totalTime += $time_duration;

                $selectTime = "SELECT time_duration FROM attendance 
                    WHERE student_name = :sname AND attendance_date = :today";
                $timeStmt = $pdo->prepare($selectTime);
                $timeStmt->execute([
                    ':sname' => $sname,
                    ':today' => $today
                ]);
                $totalSeconds = 0;
                $totalTime = "";
                while($timeRow = $timeStmt->fetch(PDO::FETCH_ASSOC)) {
                    $time = $timeRow['time_duration'];
                    list($hours, $minutes, $seconds) = explode(":", $time);
                    $totalSeconds += ($hours * 3600) + ($minutes * 60) + $seconds;
                }
                $totalTime = gmdate("H:i:s", $totalSeconds);

                $slno = 1;
                if ($firstRow && $lastRow) {
                    echo "<tr>";
                    echo "<td>$slno</td>";
                    echo "<td>{$lastRow['student_name']}</td>";
                    echo "<td>{$firstRow['check_in_time']}</td>";
                    echo "<td>{$lastRow['check_out_time']}</td>";
                    echo "<td>{$totalTime}</td>";
                    echo "<td>{$lastRow['attendance_date']}</td>";
                    echo "<td>{$lastRow['day_count']}</td";
                    echo "</tr>";
                    $slno++;
                }
                echo '   
                    </tbody>
                    </table>';
                ?>
            </div>
        </div>
    </div>
</body>

</html>