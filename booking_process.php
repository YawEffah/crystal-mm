<?php
require_once 'includes/db.php';
require_once 'includes/paystack_utils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $service_id = filter_input(INPUT_POST, 'service_id', FILTER_SANITIZE_NUMBER_INT);
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    if ($full_name && $email && $phone && $service_id && $booking_date && $booking_time) {
        try {
            // Fetch service details for price
            $stmt = $pdo->prepare("SELECT title, price FROM services WHERE id = ?");
            $stmt->execute([$service_id]);
            $service = $stmt->fetch();

            if (!$service) {
                header("Location: booking.php?error=invalid_service");
                exit;
            }

            // Extract numeric price (handles "₵500", "500", etc)
            preg_match('/[0-9]+(\.[0-9]{2})?/', $service['price'], $matches);
            $amount = $matches[0] ?? 0;

            // Generate unique reference
            $reference = "BK-" . strtoupper(bin2hex(random_bytes(6)));

            // Save booking as pending
            $stmt = $pdo->prepare("INSERT INTO bookings (service_id, full_name, email, phone, booking_date, booking_time, message, payment_reference, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$service_id, $full_name, $email, $phone, $booking_date, $booking_time, $message, $reference]);

            // Initialize Paystack
            $callback_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/payment_verify.php";
            $response = PaystackProvider::initializeTransaction($email, $amount, $reference, $callback_url);

            if ($response['status'] && isset($response['data']['authorization_url'])) {
                header("Location: " . $response['data']['authorization_url']);
                exit;
            } else {
                // If Paystack fails, redirect to success but warn about payment
                header("Location: booking.php?success=1&payment=failed");
                exit;
            }
        } catch (\PDOException $e) {
            header("Location: booking.php?error=db");
            exit;
        } catch (Exception $e) {
            header("Location: booking.php?error=system");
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
