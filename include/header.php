

<!DOCTYPE html>
<html>
<head>
<title>Student System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --maroon:#800000;
}

body{
    background:#f8f9fa;
}

.navbar{
    background:var(--maroon);
}

.btn-maroon{
    background:var(--maroon);
    color:white;
}

.btn-maroon:hover{
    background:#660000;
}

.card{
    border-radius:15px;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-3px);
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">

    <a class="navbar-brand text-white fw-bold" href="#">
      Student System
    </a>

    <div class="ms-auto">
        <a href="/smart_student_system/auth/login.php" class="text-white me-3">Login</a>
         <a href="/smart_student_system/auth/register.php" class="text-white me-3">Registration</a>
      <a href="/Smart_Student_System/student/dashboard.php" class="text-white me-3">Dashboard</a>

      <a href="/Smart_Student_System/auth/logout.php" class="text-white me-3"
onclick="return confirm('Adakah anda pasti mahu logout?')">
Logout
</a>
       
    </div>

  </div>
  
  


</div>
</nav>
<div class="modal fade" id="logoutModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-maroon text-white">
        <h5 class="modal-title">Confirm Logout</h5>
      </div>

      <div class="modal-body">
        Adakah anda pasti mahu logout?
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a href="../auth/logout.php" class="btn btn-maroon">Logout</a>
      </div>

    </div>
  </div>
</div>