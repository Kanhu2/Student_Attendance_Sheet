<?php
session_start();
include("dbconnection.php");
if (!$_SESSION['session_adminLogin']) {
    header("Location: adminLogin.php?msg=You are not a user");
}

if(isset($_GET['sid'])) { $sid = $_GET['sid']; } else { $sid = ""; }
if(isset($_GET['mode'])) { $mode = $_GET['mode']; } else { $mode = ""; }

if($mode == "delete" && $sid != "") {
    $delete = "DELETE FROM student_details WHERE id = :id";
    $stmt = $pdo->prepare($delete);
    $stmt->execute([':id' => $sid]);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="background-color: #a4bcd4;">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="logo">👤<?php echo $_SESSION['session_adminName']; ?></div>
                <a href="adminPage.php">🏠 Home</a>
                <a href="adminPage.php?page=showStudent">👨‍🎓📋 Show Student</a>
                <a href="adminPage.php?page=addStudent">👨‍🎓➕ Add Student</a>
                <!-- <a href="dashboard.php?page=search">Search User</a> -->
                <a href="adminLogout.php" onclick="return confirm('Are you sure you want to logout')">↩️ Logout</a>
            </div>

            <div class="col-md-9 col-lg-10 p-4">

                <h2>Welcome to Admin Page </h2><br><br>

                <?php
                if (isset($_GET['page']) && $_GET['page'] == "addStudent") {
                    echo '
                        <div class="row justify-content-center">
                            
                            <div class="col-md-6 col-lg-5">
                                <h3 class="card-title text-center mb-4">Admin Login Page</h3>

                                <div class="card shadow-lg rounded-4 p-4">
                                    <span class="error">* Fields are must required</span><br>

                                    <form method="post" id="myForm" enctype="multipart/form-data">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Name:</label>
                                            <input type="text" name="name" id="name" class="form-control"
                                                placeholder="Enter name">
                                            <span class="error" id="nameError">*</span>
                                        </div>

                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email:</label>
                                            <input type="text" name="email" id="email" class="form-control"
                                                placeholder="Enter email">
                                            <span class="error" id="emailError">*</span>
                                        </div>

                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password:</label>
                                            <input type="password" name="password" id="password" 
                                                class="form-control" placeholder="Enter password">
                                            <span class="error" id="passwordError">*</span>
                                        </div>

                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone:</label>
                                            <input type="text" name="phone" id="phone" class="form-control"
                                                placeholder="Enter 10 digits phone number">
                                            <span class="error" id="phoneError">*</span>
                                        </div>

                                        <div class="mb-3">
                                            <label for="image" class="form-label">Image:</label>
                                            <input type="file" name="image" id="image" class="form-control"
                                                placeholder="yyyy-mm-dd">
                                            <span class="error" id="imageError">*</span>
                                        </div>

                                        <div class="d-grid">
                                            <input type="button" id="add" value="Add" class="btn btn-primary">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    ';
                } else if (isset($_GET['page']) && $_GET['page'] == "showStudent") {
                    echo '
                    <h3 class="text-center mb-4">Show All Users</h3>

                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Sl no.</th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>';
                            $select = "SELECT * FROM student_details";
                            $stmt = $pdo->prepare($select);
                            $stmt->execute();
                            $slno = 1;
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr>";
                                echo "<td>$slno</td>";
                                echo "<td>{$row['id']}</td>";
                                echo "<td>{$row['name']}</td>";
                                echo "<td>{$row['email']}</td>";
                                echo "<td>{$row['phone']}</td>";
                                echo "<td><img src='uploads/{$row['image']}' width='60' height='60'></td>";
                                echo "<td>
                                        <a href='updateStudentForm.php?sid={$row['id']}&mode=edit' class='btn btn-warning btn-sm'>Edit</a>
                                        <a href='adminPage.php?sid={$row['id']}&mode=delete' class='btn btn-danger btn-sm'
                                            onclick='return confirm(\"Are you sure you want to delete this record?\");'>Delete</a>
                                    </td>";
                                echo "</tr>";
                                $slno++;
                            }
                            echo '   
                        </tbody>
                    </table>';
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $("#add").click(function() {
                var formData = new FormData($("#myForm")[0]);

                $.ajax({
                    url: "addStudent.php",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        var res = response.split("|");

                        if (res[0] === "error") {
                            $("#nameError").text("* " + res[1]);
                            $("#emailError").text("* " + res[2]);
                            $("#passwordError").text("* " + res[3]);
                            $("#phoneError").text("* " + res[4]);
                            $("#imageError").text("* " + res[5]);
                        } else if (res[0] === "success") {
                            alert(res[1]);
                            $("#myForm")[0].reset();
                        }
                    }
                })
            });
        });
    </script>

</body>

</html>