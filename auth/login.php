<?php
session_start();
include "../config/db.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $user;

        if($user['role'] == 'admin'){
            header("Location: ../admin/dashboard.php");
            exit();

        } else {
            header("Location: ../student/dashboard.php");
            exit();

        }
    } else {
        echo "<div class='text-danger text-center'>Login gagal!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f8f9fa;}
.btn-maroon{background:#800000;color:white;}
</style>
</head>

<body>
<?php include "../include/header.php"; ?>
<div class="d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow" style="width:350px;">
    <h3 class="text-center mb-3">Login</h3>

    <form method="POST">
      <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

      <button class="btn btn-maroon w-100" name="login">Login</button>
    </form>
  </div>
</div>

</body>
<?php include "../include/footer.php"; ?>
</html>