<?php
/**
 * Fun Classes - User Logout
 * Secure session termination
 */

require_once 'includes/auth.php';

// Logout user and redirect
logoutUser();
header('Location: login.php?logout=1');
exit();
?>