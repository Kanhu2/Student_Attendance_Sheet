<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

include("dbconnection.php");
session_start();

$name = $email = $password = $phone = $image = "";
$nameError = $emailError = $passwordError = $phoneError = $imageError = $messageSent = "";
$valid = true;

if (empty($_POST['name'])) {
    $nameError = "Name is required";
    $valid = false;
} else {
    $name = $_POST['name'];
    if (!preg_match("/^[a-zA-Z]+(?: [a-zA-Z]+)*$/", $name)) {
        $nameError = "Invalid name";
        $valid = false;
    }
}

if (empty($_POST['email'])) {
    $emailError = "Email is required";
    $valid = false;
} else {
    $email = $_POST['email'];
    if (!preg_match("/^[a-zA-Z[0-9]+@gmail.com$/", $email)) {
        $emailError = "Invalid email";
        $valid = false;
    }
}

if (empty($_POST['password'])) {
    $passwordError = "Password is required";
    $valid = false;
} else {
    $password = $_POST['password'];
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#*%$])[a-zA-Z\d@#*%$]{6,15}$/", $password)) {
        $passwordError = "Password must be 6-15 characters long and include at least one uppercase letter, 
            one lowercase letter, one number, and one special character (@, #, *, %, $)";
        $valid = false;
    }
}

if (empty($_POST['phone'])) {
    $phoneError = "Phone number is required";
    $valid = false;
} else {
    $phone = $_POST['phone'];
    if (!is_numeric($phone)) {
        $phoneError = "Phone number must contain only digit";
        $valid = false;
    } else if (strlen($phone) != 10) {
        $phoneError = "Phone number must be 10 digits long";
        $valid = false;
    } else if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
        $phoneError = "Phone number must starts with 6-9";
        $valid = false;
    }
}

if (empty($_FILES['image']['name'])) {
    $imageError = "Image is required";
    $valid = false;
} else {
    $imageName = $_FILES['image']['name'];
    $imageSize = $_FILES['image']['size'];

    $new_photo_name = time() . "." . $imageName;

    $imageTmpName = $_FILES['image']['tmp_name'];
    $targetFile = "uploads/" . $new_photo_name;
    move_uploaded_file($imageTmpName, $targetFile);

    $allowedExtension = array("jpg", "jpeg", "png");
    $fileExtension = pathinfo($image, PATHINFO_EXTENSION);

    if (in_array($fileExtension, $allowedExtension)) {
        $imageError = "Only jpg, jpeg, png files are allowed";
        $valid = false;
    } else if ($imageSize < 20480 || $imageSize > 409600) {
        $imageError = "Image size must be between 20KB and 400KB";
        $valid = false;
    }
}

if (!$valid) {
    echo "error|$nameError|$emailError|$passwordError|$phoneError|$imageError";
} else {
    $insert = "INSERT INTO student_details(name, email, password, phone, image)
        VALUES(:name, :email, :hashPassword, :phone, :new_photo_name)";
    $stmt = $pdo->prepare($insert);
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ":hashPassword" => $hashPassword,
        ':phone' => $phone,
        ':new_photo_name' => $new_photo_name
    ]);

    try {
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'jyotiprakashkanhu914@gmail.com';                     //SMTP username
        $mail->Password   = 'yauu gfyg yqho eeyg';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('jyotiprakashkanhu914@gmail.com', 'Mailer');
        $mail->addAddress($email, $name);     //Add a recipient
       
        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Here is the subject';
        $mail->Body    = 'Hi ' . $name . ", now you are the member of our company<b><b>
                            Email = " . $email . "<br>Password = " . $password;
        $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        if ($mail->send()) {
            $messageSent = 'Email sent to ' . $email . " successfully";
        } else {
            $messageSent = "Email failed.";
        }
    } catch (Exception $e) {
        $messageSent = "Mailer Error: {$mail->ErrorInfo}";
    }

    if ($stmt) {
        echo "success|Student added successfully . $messageSent";
    }
}
