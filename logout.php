<?php
session_start();
session_unset();
session_destroy();

// Set logout message using a GET parameter
header("Location: index.php?message=loggedout");
exit;
?>
