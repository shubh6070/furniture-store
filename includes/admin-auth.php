<?php
// START SESSION (only if not started)
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// CHECK ADMIN LOGIN
if(!isset($_SESSION['admin'])){
    header("Location: ../admin/login.php");
    exit();
}
?>