<?php
require_once "config.php";
require_once "includes/functions.php";
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('list-siswa.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); die('ID tidak valid.'); }
$stmt = mysqli_prepare($db, "DELETE FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
redirect('list-siswa.php');
