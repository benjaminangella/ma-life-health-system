<?php
require_once 'config.php';
header('Location: ' . BASE_URL . (isLoggedIn() ? getDashboardUrl($_SESSION['user_role']) : 'login.php'));
exit;
