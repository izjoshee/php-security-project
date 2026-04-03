<?php
session_start();

// Generate a CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Function to include hidden input in forms
function csrf_input() {
    $token = $_SESSION['csrf_token'];
    echo "<input type='hidden' name='csrf_token' value='$token'>";
}
?>
