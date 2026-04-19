<?php 
include('../config/db.php'); 

// If already logged in → redirect
if(isset($_SESSION['user'])){
    if($_SESSION['user']['role'] == "admin"){
        header("Location: ../admin/dashboard.php");
        exit();
    } else {
        header("Location: ../customer/dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow p-4">
<h4 class="text-center mb-3">Login</h4>

<form method="POST">
<input class="form-control mb-2" type="text" name="username" placeholder="Username" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>

<button class="btn btn-dark w-100" name="login">Login</button>
</form>

<a href="register.php" class="d-block text-center mt-3">Create Account</a>

</div>

</div>
</div>
</div>

<?php
if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepared statement (SECURE)
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s",$username);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows == 1){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['user'] = $user;

            // REDIRECT (IMPORTANT FIX)
            if($user['role'] == "admin"){
                header("Location: ../admin/dashboard.php");
                exit();
            } else {
                header("Location: ../customer/dashboard.php");
                exit();
            }

        } else {
            echo "<div class='alert alert-danger text-center mt-3'>Wrong password</div>";
        }

    } else {
        echo "<div class='alert alert-danger text-center mt-3'>User not found</div>";
    }
}
?>

</body>
</html>