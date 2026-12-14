<?php
require __DIR__ . '/inc/bootstrap.php';
$_SESSION = [];
session_regenerate_id(true);
redirect('login_std.php');
