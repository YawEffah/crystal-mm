<?php
require_once 'auth.php';
require_once '../includes/db.php';

// Fetch all bookings with service titles
$stmt = $pdo->query("
    SELECT b.*, s.title as service_title 
    FROM bookings b 
    LEFT JOIN services s ON b.service_id = s.id 
    ORDER BY b.created_at DESC
");
$bookings = $stmt->fetchAll();

// Calculate Stats
$total_bookings = count($bookings);
$pending_bookings = count(array_filter($bookings, function($b) { return $b['status'] === 'pending'; }));
$confirmed_bookings = count(array_filter($bookings, function($b) { return $b['status'] === 'confirmed'; }));
$cancelled_bookings = count(array_filter($bookings, function($b) { return $b['status'] === 'cancelled'; }));

$success = isset($_GET['success']);
$deleted = isset($_GET['deleted']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings | Crystal M.M Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        obsidian: '#050505',
                        gold: '#D4AF37',
                        'gold-light': '#F2D06B',
                        'gold-dark': '#997B1E',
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
        .booking-row { transition: all 0.3s ease; border-bottom: 1px solid rgba(255, 255, 255, 0.04); }
        .booking-row:hover { background: rgba(212, 175, 55, 0.03); }
        .badge { padding: 2px 8px; border-radius: 99px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .badge-pending { background: rgba(234, 179, 8, 0.1); color: #eab308; border: 1px solid rgba(234, 179, 8, 0.2); }
        .badge-confirmed { background: rgba(34, 197, 94, 0.1); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.2); }
        .badge-cancelled { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }
        .btn-outline { border: 1px solid rgba(212, 175, 55, 0.3); color: #D4AF37; transition: all 0.3s ease; padding: 6px 16px; border-radius: 99px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .btn-outline:hover { background: rgba(212, 175, 55, 0.1); border-color: #D4AF37; }
        .btn-danger:hover { background: rgba(239, 68, 68, 0.1); border-color: #ef4444; }

        /* Stats Cards */
        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: all 0.4s ease;
        }
        .stat-card:hover {
            border-color: rgba(212, 175, 55, 0.2);
            background: rgba(212, 175, 55, 0.03);
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease forwards; }
        .stagger-1 { animation-delay: 0.1s; opacity: 0; }
        .stagger-2 { animation-delay: 0.2s; opacity: 0; }
    </style>
</head>
<body class="min-h-screen">
    <?php 
    $current_page = 'bookings';
    require_once 'includes/header.php'; 
    ?>

    <main class="max-w-7xl mx-auto px-6 lg:px-8 py-10">
        <div class="mb-10 animate-fade-in-up">
            <span class="text-gold font-bold uppercase tracking-[0.3em] text-[10px]">Reservations</span>
            <h1 class="text-3xl md:text-4xl font-serif mt-2">Manage <span class="italic text-gold">Bookings</span></h1>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10 animate-fade-in-up stagger-1">
            <div class="stat-card rounded-2xl p-5">
                <div class="text-2xl font-bold text-gold"><?php echo $total_bookings; ?></div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 mt-1">Total Bookings</div>
            </div>
            <div class="stat-card rounded-2xl p-5">
                <div class="text-2xl font-bold text-amber-500"><?php echo $pending_bookings; ?></div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 mt-1">Pending</div>
            </div>
            <div class="stat-card rounded-2xl p-5">
                <div class="text-2xl font-bold text-emerald-500"><?php echo $confirmed_bookings; ?></div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 mt-1">Confirmed</div>
            </div>
            <div class="stat-card rounded-2xl p-5">
                <div class="text-2xl font-bold text-zinc-400"><?php echo $cancelled_bookings; ?></div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 mt-1">Cancelled</div>
            </div>
        </div>

        <?php if ($deleted): ?>
            <div class="mb-6 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                Booking deleted successfully.
            </div>
        <?php endif; ?>

        <div class="glass-card rounded-2xl overflow-hidden gold-glow animate-fade-in-up stagger-2">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-500 border-b border-white/5">
                            <th class="px-6 py-4">Client</th>
                            <th class="px-6 py-4">Service</th>
                            <th class="px-6 py-4">Date & Time</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookings)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center text-zinc-500 italic">No bookings found yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $booking): ?>
                                <tr class="booking-row">
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-sm"><?php echo htmlspecialchars($booking['full_name']); ?></div>
                                        <div class="text-[10px] text-zinc-500"><?php echo htmlspecialchars($booking['email']); ?></div>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-zinc-300">
                                        <?php echo htmlspecialchars($booking['service_title'] ?: 'General'); ?>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="text-sm text-white"><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></div>
                                        <div class="text-[10px] text-zinc-500"><?php echo date('h:i A', strtotime($booking['booking_time'])); ?></div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="badge badge-<?php echo $booking['status']; ?>"><?php echo $booking['status']; ?></span>
                                    </td>
                                    <td class="px-6 py-5 text-right space-x-2">
                                        <a href="booking_view.php?id=<?php echo $booking['id']; ?>" class="btn-outline">View</a>
                                        <a href="booking_delete.php?id=<?php echo $booking['id']; ?>" onclick="return confirm('Are you sure you want to delete this booking?')" class="btn-danger">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
