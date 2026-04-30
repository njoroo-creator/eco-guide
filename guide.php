<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'guide'){
    header("Location: index.php?msg=Please login first");
    exit();
}
?>

<h2>Welcome Guide</h2>

<a href="logout.php">Logout</a>

<p>You can now view booking requests.</p>