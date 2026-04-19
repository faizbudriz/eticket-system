<?php 
include('../config/db.php');

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h3>My Bookings</h3>

<table class="table table-bordered mt-3">
<tr>
<th>ID</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$uid = $_SESSION['user']['id'];
$res = $conn->query("SELECT * FROM bookings WHERE user_id=$uid");

while($row=$res->fetch_assoc()){
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['booking_date'] ?></td>
<td><?= $row['status'] ?></td>
<td>
<a href="upload.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Upload</a>

<?php if($row['status']=="Confirmed"){ ?>
<a href="print.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Print</a>
<?php } ?>

<a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>