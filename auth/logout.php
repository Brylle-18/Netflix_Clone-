<?php
/**
 * NETFLUX — Logout Handler
 */
require_once __DIR__ . '/../includes/session.php';
logout();
header('Location: /Netflix_Clone--main/auth/login.php');
exit;
