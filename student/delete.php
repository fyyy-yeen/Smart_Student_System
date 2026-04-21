<?php
session_start();
include "../config/db.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // ambil file
    $stmt = $conn->prepare("SELECT * FROM files WHERE id=?");
    $stmt->execute([$id]);
    $file = $stmt->fetch();

    if($file){

        // delete file dari folder
        unlink("../".$file['file_path']);

        // delete dari database
        $stmt = $conn->prepare("DELETE FROM files WHERE id=?");
        $stmt->execute([$id]);

        header("Location: dashboard.php");
        exit();
    }
}
?>