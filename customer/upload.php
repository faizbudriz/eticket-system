<?php include('../config/db.php');

$id = $_GET['id'];

if(isset($_POST['upload'])){
    $file = $_FILES['file'];
    $name = $file['name'];
    $tmp = $file['tmp_name'];
    $size = $file['size'];

    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['jpg','png','pdf'];

    if(!in_array($ext,$allowed)){
        die("Invalid type");
    }

    if($size > 2*1024*1024){
        die("Too big");
    }

    move_uploaded_file($tmp,"../uploads/".$name);

    $conn->query("UPDATE bookings SET receipt_file='$name', status='Paid' WHERE id=$id");

    echo "Uploaded!";
}
?>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="file" required>
<button name="upload">Upload</button>
</form>