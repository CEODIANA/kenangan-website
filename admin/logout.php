<?php
require_once '../config.php';
session_destroy();
header('Location: ' . BASE_URL . '/admin/login.php');
exit;
