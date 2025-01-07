<?php
$password = "YOUR_APP_PASSWORD";
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
echo $hashedPassword;
?>