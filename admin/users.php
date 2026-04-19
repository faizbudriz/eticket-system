<?php include('../config/db.php');

$res = $conn->query("SELECT * FROM users");

while($row=$res->fetch_assoc()){
    echo $row['username'];
    echo " <a href='delete_user.php?id=".$row['id']."'>Delete</a><br>";
}