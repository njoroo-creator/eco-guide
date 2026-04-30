<?php
include 'db.php';

$id = $_GET['id'];
$status = $_GET['s'];

$conn->query("UPDATE bookings SET status='$status' WHERE id='$id'");

header("Location: guide.php");
?>