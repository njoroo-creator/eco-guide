<?php
$conn = new mysqli("localhost", "root", "", "ecoguide");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>