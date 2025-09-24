<?php
require_once __DIR__ . '/../server/auth.php';
session_destroy();
header('Location: /hospital/admin/login.php');
exit;


