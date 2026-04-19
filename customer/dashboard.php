<?php 
include('../config/db.php');

// 🔒 PROTECTION (AUTO REDIRECT IF NOT LOGIN)
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">
<h3>Welcome, <?php echo $_SESSION['user']['fullname']; ?></h3>

<hr>

<a href="booking.php" class="btn btn-primary">Book Ticket</a>
<a href="history.php" class="btn btn-success">My Bookings</a>
<a href="../auth/logout.php" class="btn btn-danger">Logout</a>

</div>

</div>

</body>
</html>