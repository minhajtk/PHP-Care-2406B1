<?php
session_start();
session_unset();
session_destroy();

// Redirect with message
header("Location: login.php?logged_out=1");
exit();
?>
