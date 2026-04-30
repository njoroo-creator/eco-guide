<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

/* VALIDATION */
if(strlen($password) < 9){
    header("Location: index.php?msg=Password must be at least 9 characters");
    exit();
}

/* HASH PASSWORD */
$hashed = password_hash($password, PASSWORD_DEFAULT);

/* INSERT */
$sql = "INSERT INTO users (name, email, password, role)
VALUES ('$name','$email','$hashed','$role')";

if($conn->query($sql)){
    // ✅ REDIRECT TO LOGIN AFTER REGISTER
    header("Location: index.php?msg=Registered successfully. Please login");
    exit();
} else {
    header("Location: index.php?msg=Email already exists");
    exit();
}
?>