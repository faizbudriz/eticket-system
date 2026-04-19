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
<title>Book Ticket</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow">

<h4>Book Ticket</h4>

<form method="POST">
<input type="date" name="date" class="form-control mb-2" required>

<select name="category" class="form-control mb-2">
<option value="Standard">Standard</option>
<option value="VIP">VIP</option>
</select>

<input type="number" name="qty" class="form-control mb-3" required>

<button name="book" class="btn btn-success">Book</button>
</form>

<?php
$prices = ["Standard"=>50,"VIP"=>100];

function calc($cat,$qty,$prices){
    return $prices[$cat]*$qty;
}

if(isset($_POST['book'])){
    $date = $_POST['date'];

    if($date < date("Y-m-d")){
        echo "<div class='alert alert-danger mt-2'>Invalid date</div>";
    } else {

        $cat = $_POST['category'];
        $qty = $_POST['qty'];
        $total = calc($cat,$qty,$prices);
        $uid = $_SESSION['user']['id'];

        $stmt = $conn->prepare("INSERT INTO bookings(user_id,booking_date,ticket_category,quantity,total_price,status) VALUES(?,?,?,?,?, 'Pending')");
        $stmt->bind_param("issid",$uid,$date,$cat,$qty,$total);
        $stmt->execute();

        echo "<div class='alert alert-success mt-2'>Booking Success</div>";
    }
}
?>

</div>
</div>

</body>
</html>