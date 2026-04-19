<?php if(!isset($_SESSION)) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>E-Ticket System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f5f7fa;
}
.navbar {
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.card {
    border-radius: 15px;
}
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
    <a class="navbar-brand">E-Ticket</a>

    <div>
        <?php if(isset($_SESSION['user'])){ ?>
            <span class="text-white me-3">Hi, <?= $_SESSION['user']['fullname']; ?></span>
            <a href="/eticket/auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php } ?>
    </div>
</div>
</nav>

<div class="container mt-4">