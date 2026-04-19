<?php include('../config/db.php');

$id = $_GET['id'];
$data = $conn->query("SELECT b.*,u.fullname FROM bookings b JOIN users u ON b.user_id=u.id WHERE b.id=$id")->fetch_assoc();

if($data['status']!="Confirmed"){
    die("Not allowed");
}
?>

<h2>Ticket</h2>
<p>Name: <?= $data['fullname'] ?></p>
<p>Date: <?= $data['booking_date'] ?></p>
<p>Category: <?= $data['ticket_category'] ?></p>
<p>Total: RM<?= $data['total_price'] ?></p>

<button onclick="window.print()">Print</button>