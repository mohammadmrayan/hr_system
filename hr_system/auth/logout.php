<?php
require_once __DIR__ . '/../config/config.php';
session_destroy();
header("Location: /hr_system/auth/login.php");
exit;
