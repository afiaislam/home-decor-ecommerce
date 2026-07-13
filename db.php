<?php
$host = "localhost";
$db = "home_decor";
$user = "root"; // default XAMPP
$pass = "";     // default XAMPP

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>
