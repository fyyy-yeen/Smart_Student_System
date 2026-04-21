<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
<title>Student System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background:#f8f9fa;
}

.hero{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  flex-direction:column;
}

.btn-maroon{
  background:#800000;
  color:white;
}
</style>
</head>


<body>
<?php include "include/header.php"; ?>
<div class="hero">
  <h1 class="mb-3">Student Submission System</h1>
  <p class="mb-4">Upload & manage your assignments </p>

  <a href="auth/register.php" class="btn btn-maroon px-4">
    Get Started
  </a>
</div>
</body>
<?php include "include/footer.php"; ?>
</html>
