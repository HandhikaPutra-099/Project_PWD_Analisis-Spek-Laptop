<?php
session_start();
session_destroy();
header("Location: ../back/login.php");
exit;
?>