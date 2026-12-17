<?php
require_once __DIR__.'/../includes/functions.php';

function current_role(): string {
    return $_SESSION['admin_role'] ?? '';
}
function require_login(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}
function require_roles(array $roles): void {
    require_login();
    if (!in_array(current_role(), $roles, true)) {
        http_response_code(403);
        $page_title = 'Akses Ditolak';
        require __DIR__.'/layout/header.php';
        echo '<div class="admin-card"><h2>Akses ditolak</h2><p>Akun kamu tidak memiliki izin untuk membuka halaman ini.</p><a class="admin-btn admin-btn-primary" href="index.php">Kembali ke dashboard</a></div>';
        require __DIR__.'/layout/footer.php';
        exit;
    }
}
function require_admin(): void { require_roles(['Admin']); }
function require_staff(): void { require_roles(['Admin','Pegawai']); }
function require_viewer(): void { require_roles(['Admin','Pegawai','Pengurus']); }
