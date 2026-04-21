<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

include "../include/header.php";
include "../config/db.php";

if(isset($_POST['upload'])){
    $file = $_FILES['file'];

    if($file['type']=="application/pdf" && $file['size']<=2000000){

        $name = time()."_".$file['name'];
        move_uploaded_file($file['tmp_name'], "../uploads/".$name);

        $stmt = $conn->prepare("INSERT INTO files(user_id,original_name,stored_name,file_path,file_size)
        VALUES(?,?,?,?,?)");

        $stmt->execute([
            $_SESSION['user']['id'],
            $file['name'],
            $name,
            "uploads/".$name,
            $file['size']
        ]);

        echo "<div class='alert alert-success'>Upload berjaya!</div>";

    } else {
        echo "<div class='alert alert-danger'>PDF sahaja & bawah 2MB!</div>";
    }
}

// ambil file user
$stmt = $conn->prepare("SELECT * FROM files WHERE user_id=?");
$stmt->execute([$_SESSION['user']['id']]);
$files = $stmt->fetchAll();
?>

<div class="container mt-5">

<!-- UPLOAD -->
<div class="card p-4 shadow mb-4">
<h4>Upload Assignment</h4>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="file" class="form-control mb-3" required>
<button class="btn btn-maroon w-100" name="upload">Upload</button>
</form>
</div>

<!-- VIEW + DELETE -->
<div class="card p-4 shadow">
<h4>Your Files</h4>

<table class="table">
<tr>
<th>File Name</th>
<th>View</th>
<th>Action</th>
</tr>

<?php foreach($files as $row){ ?>
<tr>
    <td><?php echo $row['original_name']; ?></td>

    <!-- VIEW -->
    <td>
        <a href="../<?php echo $row['file_path']; ?>" target="_blank">
            View
        </a>
    </td>

    <!-- DELETE -->
    <td>
        <a href="delete.php?id=<?php echo $row['id']; ?>"
        onclick="return confirm('Delete file ini?')"
        style="color:red;">
            Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

</div>

</div>