<?php
require_once 'auth.php';
require_once '../includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

if (!$id) {
    header("Location: bookings.php");
    exit;
}

// Update status if requested
if (isset($_POST['status'])) {
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    $success_msg = "Status updated successfully.";
}

// Fetch booking details
$stmt = $pdo->prepare("
    SELECT b.*, s.title as service_title, s.price as service_price 
    FROM bookings b 
    LEFT JOIN services s ON b.service_id = s.id 
    WHERE b.id = ?
");
$stmt->execute([$id]);
$booking = $stmt->fetch();

if (!$booking) {
    header("Location: bookings.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking | Crystal M.M Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        obsidian: '#050505',
                        gold: '#D4AF37',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body { background: #050505; color: white; }
        .glass-card { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.06); }
        .glass-header { background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(30px); border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        .btn-outline { border: 1px solid rgba(212, 175, 55, 0.3); color: #D4AF37; transition: all 0.3s ease; padding: 10px 24px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .btn-outline:hover { background: rgba(212, 175, 55, 0.1); }
        .badge { padding: 4px 12px; border-radius: 99px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-pending { background: rgba(234, 179, 8, 0.1); color: #eab308; border: 1px solid rgba(234, 179, 8, 0.2); }
        .badge-confirmed { background: rgba(34, 197, 94, 0.1); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.2); }
        .badge-cancelled { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }
    </style>
</head>
<body class="min-h-screen">
    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-5 flex justify-between items-center">
            <a href="bookings.php" class="flex items-center gap-2 group text-gold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span class="text-xs font-bold uppercase tracking-widest">Back to Bookings</span>
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 lg:px-8 py-10">
        <div class="mb-10 flex justify-between items-end">
            <div>
                <span class="text-gold font-bold uppercase tracking-[0.3em] text-[10px]">Booking Details</span>
                <h1 class="text-3xl md:text-4xl font-serif mt-2"><?php echo htmlspecialchars($booking['full_name']); ?></h1>
            </div>
            <span class="badge badge-<?php echo $booking['status']; ?> mb-2"><?php echo $booking['status']; ?></span>
        </div>

        <?php if (isset($success_msg)): ?>
            <div class="mb-8 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm">
                <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Client Info -->
            <div class="md:col-span-2 space-y-8">
                <div class="glass-card rounded-2xl p-8">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-6 pb-4 border-b border-white/5">Client Information</h3>
                    <div class="grid sm:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-[10px] text-zinc-600 uppercase tracking-widest mb-1">Email</label>
                            <p class="text-zinc-200"><?php echo htmlspecialchars($booking['email']); ?></p>
                        </div>
                        <div>
                            <label class="block text-[10px] text-zinc-600 uppercase tracking-widest mb-1">Phone</label>
                            <p class="text-zinc-200"><?php echo htmlspecialchars($booking['phone']); ?></p>
                        </div>
                    </div>
                </div>

                <div class="glass-card rounded-2xl p-8">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-6 pb-4 border-b border-white/5">Booking Request</h3>
                    <div class="grid sm:grid-cols-2 gap-8 mb-8">
                        <div>
                            <label class="block text-[10px] text-zinc-600 uppercase tracking-widest mb-1">Service</label>
                            <p class="text-gold font-bold"><?php echo htmlspecialchars($booking['service_title']); ?></p>
                            <p class="text-[10px] text-zinc-500"><?php echo htmlspecialchars($booking['service_price']); ?></p>
                        </div>
                        <div>
                            <label class="block text-[10px] text-zinc-600 uppercase tracking-widest mb-1">Date & Time</label>
                            <p class="text-zinc-200"><?php echo date('F d, Y', strtotime($booking['booking_date'])); ?></p>
                            <p class="text-zinc-400 text-xs"><?php echo date('h:i A', strtotime($booking['booking_time'])); ?></p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] text-zinc-600 uppercase tracking-widest mb-1">Special Requirements</label>
                        <p class="text-zinc-400 text-sm leading-relaxed italic">
                            <?php echo $booking['message'] ? '"' . nl2br(htmlspecialchars($booking['message'])) . '"' : 'No special requirements provided.'; ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Actions Sidebar -->
            <div class="space-y-6">
                <div class="glass-card rounded-2xl p-6">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-6">Update Status</h3>
                    <form method="POST" class="space-y-4">
                        <button name="status" value="confirmed" 
                            class="w-full py-3 rounded-xl border border-emerald-500/30 text-emerald-400 text-[11px] font-bold uppercase tracking-widest hover:bg-emerald-500/10 transition">
                            Confirm Booking
                        </button>
                        <button name="status" value="cancelled" 
                            class="w-full py-3 rounded-xl border border-red-500/30 text-red-400 text-[11px] font-bold uppercase tracking-widest hover:bg-red-500/10 transition">
                            Cancel Booking
                        </button>
                    </form>
                </div>

                <div class="glass-card rounded-2xl p-6">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-4">Internal Info</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-[9px] text-zinc-600 uppercase tracking-widest">Entry ID</label>
                            <p class="text-xs font-mono text-zinc-400">#BK-<?php echo str_pad($booking['id'], 4, '0', STR_PAD_LEFT); ?></p>
                        </div>
                        <div>
                            <label class="block text-[9px] text-zinc-600 uppercase tracking-widest">Submitted</label>
                            <p class="text-xs text-zinc-400"><?php echo date('M d, Y H:i', strtotime($booking['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
