<?php
session_start();
include('dbconnection.php');

if (!$_SESSION['session_adminLogin']) {
    header("Location: adminLogin.php?msg=You are not a user");
}

if (isset($_GET['sid'])) {
    $sid = $_GET['sid'];
} else {
    $sid = "";
}
if (isset($_GET['mode'])) {
    $mode = $_GET['mode'];
} else {
    $mode = "";
}

if ($mode == "edit" && $sid != "") {
    $select = "SELECT * FROM student_details WHERE id = :id";
    $stmt = $pdo->prepare($select);
    $stmt->execute([':id' => $sid]);

    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $name = $row['name'];
        $email = $row['email'];
        $phone = $row['phone'];
        $old_image = $row['image'];
    }
} else {
    $name = "";
    $email = "";
    $phone = "";
    $old_image = "";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .error {
            color: red;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-4">
                <h3 class="card-title text-center mb-4">Update Student Details</h3>

                <div class="card shadow-lg rounded-4 p-4">
                    <span class="error">* Fields are must required</span>

                    <form method="post" id="updateForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name:</label>
                            <input type="text" name="name" id="name"
                                value="<?php echo $name; ?>" class="form-control">
                            <span class="error" id="nameError">*</span>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" name="email" id="email"
                                value="<?php echo $email; ?>" class="form-control" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone:</label>
                            <input type="text" name="phone" id="phone"
                                value="<?php echo $phone; ?>" class="form-control">
                            <span class="error" id="phoneError">*</span>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image:</label>
                            <input type="file" name="new_image" id="new_image" class="form-control">
                            <span class="error" id="imageError">*</span><br><br>
                            <input type="text" name="old_image" id="old_image"
                                value="<?php echo $old_image; ?>" class="form-control" readonly>
                        </div>

                        <div class="d-grid">
                            <input type="button" id="update" value="Update" class="btn btn-primary">
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

        <script>
            $(document).ready(function(){
                $("#update").click(function() {
                    var formData = new FormData($("#updateForm")[0]);

                    $.ajax({
                        url: "updateStudent.php",
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            var res = response.split("|");

                            if(res[0] === "error") {
                                $("#nameError").text("* " + res[1]);
                                $("#phoneError").text("* " + res[2]);
                                $("#imageError").text("* " + res[3]);
                            } else if(res[0] === "success") {
                                alert(res[1]);
                                window.location.href = "adminPage.php";
                            }
                        }
                    })
                });
            });
        </script>

</body>

</html>