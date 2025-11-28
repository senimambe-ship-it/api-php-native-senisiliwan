<?php
//password
$password = "seni123";

//Mengenkripsi Password
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "$hash";
?>