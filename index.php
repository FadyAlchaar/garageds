<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/app.php';
header('Location: ' . APP_URL . '/modules/dashboard.php');
exit;
