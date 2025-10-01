<?php
session_start();

$msg = "";

if (!$_SESSION['session_studentLogin']) {
    header("Location: index.php?msg=You are not a student");
}

// if(isset($_SESSION['session_studentId'])) {
//     $studentId = $_SESSION['session_studentId'];
// } else {
//     $studentId = '';
// }
// print_r($studentId);die;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="background-color: violet;">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="logo">👤&nbsp;&nbsp;<?php echo $_SESSION['session_studentName']; ?></div>
                <a href="studentPage.php">🏠 Home</a>
                <?php
                echo '<a href="showStudentAttendance.php?sname=' . $_SESSION['session_studentName'] .
                    '&mode=showAttendance">📅 Attendance</a>';
                ?>
                <a href="studentLogout.php" onclick="return confirm('Are you sure you want to logout')">↩️ Logout</a>
            </div>

            <div class="col-md-9 col-lg-10 p-4">

                <h2>Welcome to Student Page </h2><br><br>

                <div class="row justify-content-center">

                    <div class="col-md-6 col-lg-5">
                        <h3 class="card-title text-center mb-4">Student Check In-Out</h3>

                        <div class="card shadow-lg rounded-4 p-4">

                            <form method="post">
                                <div class="mb-2">
                                    <input type="text" name="showTime" id="showTime"
                                        style="border: none; text-align:center;" class="form-control"
                                        readonly>
                                </div>

                                <div class="text-center mb-2">
                                    <input type="button" id="checkInbtn" value="Check_In"
                                        class="btn btn-outline-warning">
                                    <input type="button" id="checkOutbtn" value="Check-Out"
                                        class="btn btn-outline-danger" style="display: none;">
                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        let intervalId;

        function startCountdown(hours, minutes, seconds) {
            // alert("OK");
            let totalSeconds = hours * 3600 + minutes * 60 + seconds;

            if (totalSeconds <= 0) {
                clearInterval(intervalId);
                $("#showTime").val("00:00:00");
                return;
            } else {
                intervalId = setInterval(function() {
                    let hrs = Math.floor(totalSeconds / 3600);
                    let mins = Math.floor((totalSeconds % 3600) / 60);
                    let secs = totalSeconds % 60;

                    let formattedTime = String(hrs).padStart(2, '0') + ":" +
                        String(mins).padStart(2, '0') + ":" +
                        String(secs).padStart(2, '0');

                    $("#showTime").val(formattedTime);
                    totalSeconds--;
                }, 1000);
            }
        }

        $(document).ready(function() {
            $("#checkInbtn").click(function() {
                $.ajax({
                    url: "studentCheckIn.php",
                    method: "POST",
                    data: {
                        showTime: "showTime"
                    },
                    success: function(response) {
                        if (response == "Already Checked In") {
                            $("#checkInbtn").show();
                            //$("#checkOutbtn").show();
                            alert(response);
                        } else {
                            $("#checkInbtn").hide();
                            $("#checkOutbtn").show();
                            alert(response);

                            startCountdown(6, 0, 0); // start countdown from 06:00:00
                        }
                    }
                });
            });

            $("#checkOutbtn").click(function() {
                $.ajax({
                    url: "studentCheckOut.php",
                    method: "POST",
                    data: {
                        showTime: "showTime"
                    },
                    success: function(response) {
                        clearInterval(intervalId);
                        $("#checkOutbtn").hide();
                        $("#checkInbtn").show();
                        document.getElementById("showTime").value = "";
                        alert(response);
                    }
                });
            });
        });
    </script>

</body>

</html>