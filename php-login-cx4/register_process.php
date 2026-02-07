<?php
require 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, email, password)
        VALUES ('$name', '$email', '$hashedPassword')";

mysqli_query($conn, $sql);

header("Location: login.php");
