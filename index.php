<?php
session_start();

include('dbconnection.php');

if(isset($_REQUEST['msg'])) {
    $msg = $_REQUEST['msg'];
} else {
    $msg = '';
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $select = "SELECT * FROM student_details WHERE email = :email";
    $stmt = $pdo->prepare($select);
    $stmt->execute([':email' => $email]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $pass = $row['password'];
        $studentname = $row['name'];
        $studentId = $row['id'];

        if (password_verify($password, $pass)) {
            $_SESSION['session_studentLogin'] = true;
            $_SESSION['session_studentName'] = $studentname;
            $_SESSION['session_studentEmail'] = $email;

            echo "<script>alert('Login Successful'); window.location.href='studentPage.php';</script>";
        } else {
            echo "<script>alert('Invalid password')</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <h2 style="text-align: center; color:red;"><?php echo $msg; ?></h2>
    <div class="container mt-5">
        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-4">
                <h3 class="card-title text-center mb-4">Student Login Page</h3>

                <div class="card shadow-lg rounded-4 p-4">

                    <form method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" name="email" id="email" class="form-control"
                                onblur="checkStudentEmail(this.value)" placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Enter your password" required>
                        </div>

                        <div class="d-grid mt-5">
                            <input type="submit" value="Login" name="login" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function checkStudentEmail(email) {
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    res = this.responseText;
                    if (res == 0) {
                        alert("You are not the student of our institute");
                        document.getElementById("email").value = "";
                    }
                }
            };
            xhttp.open("GET", "ajax.php?studentEmail=" + email, true);
            xhttp.send();
        }
    </script>

</body>

</html>