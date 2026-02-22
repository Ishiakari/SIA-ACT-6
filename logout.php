<?php
// Logout - Activity 6
// Arevalo, Zach Alfred M. (IT2R1)

session_start();
session_destroy();
header('Location: index.php');
exit();
?>
