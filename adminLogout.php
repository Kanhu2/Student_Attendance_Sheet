<?php
session_start();
session_unset();
session_destroy();

header("Location: adminLogin.php?msg=You have logout successfully");
?>