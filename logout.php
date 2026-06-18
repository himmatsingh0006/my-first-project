<?php

require_once 'includes/db.php';
require_once 'includes/functions.php';

// Destroy session
session_destroy();

// Redirect to home
redirect('index.php');
?>
