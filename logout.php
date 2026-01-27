<?php
/**
 * Logout
 * Menghapus session dan redirect ke halaman login
 */
session_start();
session_destroy();
header('Location: /minimarket/index.php');
exit;
