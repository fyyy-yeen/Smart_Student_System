<?php
include "../config/db.php";

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
    $stmt->execute([$name,$email,$password,$role]);

   header("Location: ../auth/login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f8f9fa;
}

.card{
    border-radius:15px;
}

.btn-maroon{
    background:#800000;
    color:white;
}

.btn-maroon:hover{
    background:#660000;
}
</style>
</head>

<body>
<?php include "../include/header.php"; ?>
<div class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width:350px;">

<h3 class="text-center mb-3" style="color:#800000;">Register</h3>

<form method="POST">

<input name="name" class="form-control mb-3" placeholder="Name" required>

<input name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<select name="role" class="form-control mb-3">
<option value="student">Student</option>
<option value="admin">Admin</option>
</select>

<button name="register" class="btn btn-maroon w-100">
Register
</button>

</form>

</div>

</div>

</body>
<?php include "../include/footer.php"; ?>
</html>