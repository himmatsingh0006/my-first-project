<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Destroy admin session
session_destroy();

// Redirect to admin login
redirect('login.php');
?>
