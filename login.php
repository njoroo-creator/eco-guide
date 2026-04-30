<?php
session_start();
include 'db.php';

$identifier = $_POST['identifier'];
$password = $_POST['password'];

/* FIND USER */
$sql = "SELECT * FROM users WHERE email='$identifier' OR name='$identifier'";
$result = $conn->query($sql);

if($result->num_rows > 0){

    $user = $result->fetch_assoc();

    if(password_verify($password, $user['password'])){

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == "tourist"){
            header("Location: tourists.php");
        } else {
            header("Location: guides.php");
        }
        exit();

    } else {
        header("Location: index.php?msg=Wrong password");
        exit();
    }

} else {
    header("Location: index.php?msg=User not found");
    exit();
}
?>