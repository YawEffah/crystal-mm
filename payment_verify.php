<?php
require_once 'includes/db.php';
require_once 'includes/paystack_utils.php';

$reference = filter_input(INPUT_GET, 'reference', FILTER_SANITIZE_STRING);

if (!$reference) {
    header("Location: index.php");
    exit;
}

// Verify transaction with Paystack
$response = PaystackProvider::verifyTransaction($reference);

$booking_status = 'pending';
$payment_success = false;

if ($response['status'] && $response['data']['status'] === 'success') {
    $payment_success = true;
    $amount_paid = $response['data']['amount'] / 100; // Convert back from pesewas
    
    // Update booking status
    try {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'confirmed', amount_paid = ? WHERE payment_reference = ?");
        $stmt->execute([$amount_paid, $reference]);
        $booking_status = 'confirmed';
    } catch (\PDOException $e) {
        // Log error
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Verification | Crystal M.M</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { obsidian: '#050505', gold: '#D4AF37' },
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'], serif: ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>
    <style>
        body { background: #050505; color: white; display: flex; align-items: center; justify-content: center; min-h-screen; }
        .glass-card { background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="p-6">
    <div class="max-w-md w-full glass-card rounded-3xl p-10 text-center">
        <?php if ($payment_success): ?>
            <div class="w-20 h-20 bg-emerald-500/10 border border-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-3xl font-serif mb-4">Payment <span class="text-gold italic">Successful</span></h1>
            <p class="text-zinc-400 text-sm leading-relaxed mb-8">Thank you! Your booking has been confirmed. You will receive a notification shortly.</p>
        <?php else: ?>
            <div class="w-20 h-20 bg-amber-500/10 border border-amber-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h1 class="text-3xl font-serif mb-4">Payment <span class="text-zinc-500 italic">Incomplete</span></h1>
            <p class="text-zinc-400 text-sm leading-relaxed mb-8">We couldn't verify your payment. Your booking is currently marked as <span class="text-amber-500 font-bold">Pending</span>. Please contact support if you believe this is an error.</p>
        <?php endif; ?>

        <a href="index.php" class="inline-block bg-gold py-4 px-10 rounded-2xl text-black font-bold uppercase tracking-widest text-xs hover:scale-105 transition-transform">
            Return Home
        </a>
    </div>
</body>
</html>
