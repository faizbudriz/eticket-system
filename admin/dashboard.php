<?php 
include('../config/db.php');

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">
<h3>Admin Panel</h3>

<hr>

<a href="bookings.php" class="btn btn-primary">Manage Bookings</a>
<a href="users.php" class="btn btn-warning">Manage Users</a>
<a href="../auth/logout.php" class="btn btn-danger">Logout</a>

</div>

</div>

</body>
</html>