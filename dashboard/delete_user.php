<?php
require_once '../users.php';
require_once '../database.php';

$db = new Database();
$conn = $db->connect();
$users = new Users($conn);

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $users->hapus($id);
}

header("Location: index.php");
exit();