<?php include('../config/db.php'); ?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow p-4">

<h4 class="text-center mb-3">Register</h4>

<form method="POST">
<input class="form-control mb-2" type="text" name="fullname" placeholder="Full Name" required>

<input class="form-control mb-2" type="text" name="username" placeholder="Username" required>

<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>

<input class="form-control mb-3" type="text" name="phone" placeholder="Phone">

<button class="btn btn-success w-100" name="register">Register</button>
</form>

<a href="login.php" class="d-block text-center mt-3">Back to Login</a>

</div>

</div>
</div>
</div>

<?php
if(isset($_POST['register'])){

    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $username = htmlspecialchars(trim($_POST['username']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone    = htmlspecialchars(trim($_POST['phone']));

    // CHECK DUPLICATE USERNAME
    $check = $conn->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s",$username);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        echo "<div class='alert alert-danger text-center mt-3'>Username already exists</div>";
    } else {

        $stmt = $conn->prepare("INSERT INTO users(fullname,username,password,phone,role) VALUES(?,?,?,?, 'customer')");
        $stmt->bind_param("ssss",$fullname,$username,$password,$phone);
        $stmt->execute();

        echo "<div class='alert alert-success text-center mt-3'>Registration successful</div>";
    }
}
?>

</body>
</html>