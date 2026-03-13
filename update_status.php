<?php
session_start();
require_once 'autoload.php';
use App\Config\Database;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_kamar'])) {
    $db = (new Database())->getConnection();
    $id = $_POST['id_kamar'];
    $status = $_POST['status_baru'];

    $stmt = $db->prepare("UPDATE kamar SET status_kamar = ? WHERE id_kamar = ?");
    if ($stmt->execute([$status, $id])) {
        header("Location: admin.php?msg=updated");
    } else {
        header("Location: admin.php?msg=failed");
    }
    exit();
}