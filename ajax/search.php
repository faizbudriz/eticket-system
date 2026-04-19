<?php include('../config/db.php');

$k = $_POST['k'];

$res = $conn->query("SELECT * FROM bookings WHERE id LIKE '%$k%'");

while($row=$res->fetch_assoc()){
    echo "ID: ".$row['id']." | ".$row['status']."<br>";
}