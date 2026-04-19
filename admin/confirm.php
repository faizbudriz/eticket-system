<?php include('../config/db.php');

$id = $_GET['id'];
$conn->query("UPDATE bookings SET status='Confirmed' WHERE id=$id");

header("Location: bookings.php");