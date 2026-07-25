<?php 
session_start();

$_SESSION = array();


if (session_id() != "" || isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
    session_destroy();
}

header("Location: ../index.php"); 
exit();
?>
