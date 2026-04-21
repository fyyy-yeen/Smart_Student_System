<?php
include "../include/header.php";
include "../config/db.php";

$data = $conn->query("SELECT * FROM files");
?>

<div class="container mt-5">
<div class="card p-4 shadow">

<h4>All Submissions</h4>

<table class="table">
<tr>
<th>File</th>
<th>Action</th>
</tr>

<?php foreach($data as $row): ?>
<tr>
<td><?= $row['original_name'] ?></td>
<td>
<a href="../<?= $row['file_path'] ?>" class="btn btn-sm btn-maroon">Download</a>
</td>
</tr>
<?php endforeach; ?>

</table>

</div>
</div>

</body>
</html>