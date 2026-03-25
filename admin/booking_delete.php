<?php
require_once 'auth.php';
require_once '../includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: bookings.php?deleted=1");
        exit;
    } catch (\PDOException $e) {
        header("Location: bookings.php?error=delete");
        exit;
    }
} else {
    header("Location: bookings.php");
    exit;
}
?>
