<?php
session_start();
include 'db.php';

$tourist_id = $_SESSION['user_id'];
$guide_id = $_POST['guide_id'];
$location = $_POST['location'];
$date = $_POST['date'];

$conn->query("INSERT INTO bookings (tourist_id, guide_id, location, date)
VALUES ('$tourist_id','$guide_id','$location','$date')");

echo "<script>alert('Request sent'); window.location='tourist.php';</script>";
?>