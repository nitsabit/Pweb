<?php
require_once __DIR__.'/../includes/functions.php';
function require_admin(): void {
    if (empty($_SESSION['admin_id'])) {
        $inAdmin = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin';
        header('Location: '.($inAdmin ? 'login.php' : 'admin/login.php'));
        exit;
    }
}
