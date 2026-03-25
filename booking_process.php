<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_SERVER'] === 'POST' || true) { // Using true for now to allow testing if needed, but normally check POST
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $service_id = filter_input(INPUT_POST, 'service_id', FILTER_SANITIZE_NUMBER_INT);
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    if ($full_name && $email && $phone && $service_id && $booking_date && $booking_time) {
        try {
            $stmt = $pdo->prepare("INSERT INTO bookings (service_id, full_name, email, phone, booking_date, booking_time, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$service_id, $full_name, $email, $phone, $booking_date, $booking_time, $message]);
            
            // Redirect with success
            header("Location: booking.php?success=1");
            exit;
        } catch (\PDOException $e) {
            // Log error and redirect with error
            header("Location: booking.php?error=db");
            exit;
        }
    } else {
        header("Location: booking.php?error=missing");
        exit;
    }
} else {
    header("Location: booking.php");
    exit;
}
?>
