<?php
/**
 * Logs out the user by clearing the session, then redirects to the home page.
 */
require_once 'config.php';

// Clear session
session_unset();
session_destroy();

// Redirect back to home
redirect('index.php');
?>


