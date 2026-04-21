<?php
session_start();

session_unset();
session_destroy();


header("Location: login.php");
exit();
?>
<style>
.logout-btn{
    background:#800000;
    color:white;
    padding:8px 15px;
    border-radius:6px;
    text-decoration:none;
    font-weight:500;
    display:inline-block;
}

.logout-btn:hover{
    background:#5a0000;
    color:white;
}
</style>