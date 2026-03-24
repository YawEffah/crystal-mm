<?php
require_once 'auth.php';
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    try {
        $stmt->execute([$id]);
        header("Location: index.php?deleted=1");
        exit;
    } catch (Exception $e) {
        die("Error deleting service: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}
?>
