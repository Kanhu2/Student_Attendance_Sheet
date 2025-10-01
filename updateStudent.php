<?php
include('dbconnection.php');

$nameError = $phoneError = $imageError = "";
$valid = true;

if (empty($_POST['name'])) {
    $nameError = "Name must required";
    $valid = false;
} else {
    $name = $_POST['name'];
    if (!preg_match("/^[a-zA-Z]+(?: [a-zA-Z]+)*$/", $name)) {
        $nameError = "Invalid name";
        $valid = false;
    }
}

if (empty($_POST['phone'])) {
    $phoneError = "Phone number must required";
    $valid = false;
} else {
    $phone = $_POST['phone'];
    if (!is_numeric($phone)) {
        $phoneError = "Phone number must contain only digits";
        $valid = false;
    } else if (strlen($phone) != 10) {
        $phoneError = "Phone number must be 10 digits long";
        $valid = false;
    } else if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
        $phoneError = "Phone number must be starts with 6-9";
        $valid = false;
    }
}

$email = $_POST['email'];

$old_image = $_POST['old_image'];  //text field
$new_image = $_FILES['new_image']['name'];

if (!$new_image == "") {
    $old_path = "uploads/" . $old_image;   //store old image
    if (file_exists($old_path)) {
        unlink($old_path); //delete old image
    }

    $new_image_size = $_FILES['new_image']['size'];

    $allowExtension = array("jpg", "jpeg", "png");
    $fileExtension = pathinfo($new_image, PATHINFO_EXTENSION);

    if (!in_array($fileExtension, $allowExtension)) {
        $imageError = "Only jpg, jpeg, png files are allowed";
        $valid = false;
    } else if ($new_image_size < 20480 || $new_image_size > 409600) {
        $imageError = "Image size must be between 20KB to 400KB";
        $valid = false;
    }

    $new_image_name = time() . "_" . $new_image;
} else {
    $new_image_name = $old_image;
}

$new_image_tmp_name = $_FILES['new_image']['tmp_name'];
$new_image_path = "uploads/" . $new_image_name;
move_uploaded_file($new_image_tmp_name, $new_image_path);


if (!$valid) {
    echo "error|$nameError|$phoneError|$imageError";
} else {
    $update = "UPDATE student_details SET name = :name, phone = :phone, image = :image WHERE email = :email";
    $stmt = $pdo->prepare($update);
    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':image' => $new_image_name,
        ':email' => $email
    ]);

    if ($stmt) {
        echo "success|Update Successfully";
    } 
}
