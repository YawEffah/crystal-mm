<?php
require_once 'auth.php';
require_once '../includes/db.php';

$stmt = $pdo->query("SELECT * FROM services ORDER BY order_index ASC");
$services = $stmt->fetchAll();

$success = isset($_GET['success']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Crystal M.M</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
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
        body {
            background: #050505;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .glass-header {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(30px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .service-row {
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .service-row:hover {
            background: rgba(212, 175, 55, 0.04);
            border-color: rgba(212, 175, 55, 0.15);
        }

        .btn-gold {
            background: linear-gradient(135deg, #D4AF37 0%, #F2D06B 50%, #D4AF37 100%);
            color: #000;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            box-shadow: 0 0 25px rgba(212, 175, 55, 0.3);
            transform: translateY(-1px);
        }

        .btn-outline {
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: #D4AF37;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: rgba(212, 175, 55, 0.1);
            border-color: #D4AF37;
        }

        .btn-danger {
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.1);
            border-color: #ef4444;
        }

        .gold-glow {
            box-shadow: 0 0 60px rgba(212, 175, 55, 0.08);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease forwards;
        }

        .animate-fade-in {
            animation: fadeIn 0.4s ease forwards;
        }

        .stagger-1 {
            animation-delay: 0.1s;
            opacity: 0;
        }

        .stagger-2 {
            animation-delay: 0.2s;
            opacity: 0;
        }

        .stagger-3 {
            animation-delay: 0.3s;
            opacity: 0;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #050505;
        }

        ::-webkit-scrollbar-thumb {
            background: #222;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #D4AF37;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            transition: all 0.4s ease;
        }

        .stat-card:hover {
            border-color: rgba(212, 175, 55, 0.2);
            background: rgba(212, 175, 55, 0.03);
        }

        .toast {
            animation: slideInRight 0.5s ease forwards, fadeOutRight 0.5s ease 3s forwards;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes fadeOutRight {
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        /* Delete Modal */
        .modal-backdrop {
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal-backdrop.active {
            opacity: 1;
        }

        .modal-card {
            background: #0a0a0a;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transform: scale(0.9) translateY(20px);
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-backdrop.active .modal-card {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        @keyframes pulseRing {
            0% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.3);
            }

            70% {
                box-shadow: 0 0 0 12px rgba(239, 68, 68, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
            }
        }

        .pulse-ring {
            animation: pulseRing 2s infinite;
        }
    </style>
</head>

<body class="text-white font-sans min-h-screen">

    <!-- Success Toast -->
    <?php if ($success): ?>
        <div
            class="toast fixed top-6 right-6 z-50 flex items-center gap-3 px-5 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 backdrop-blur-xl">
            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="text-sm font-medium text-emerald-300">Service saved successfully!</span>
        </div>
    <?php endif; ?>

    <!-- Ambient Background Elements -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold/[0.03] rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-gold/[0.02] rounded-full blur-[100px]"></div>
    </div>

    <!-- Header / Navigation -->
    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-5 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="../index.php" class="flex items-center gap-2 group">
                    <img src="../images/logo.png" alt="Logo"
                        class="w-8 h-8 group-hover:scale-110 transition-transform duration-300">
                    <span class="text-gold font-extrabold tracking-tighter text-lg">CRYSTAL M<span
                            class="text-zinc-600">.</span>M</span>
                </a>
                <div class="hidden sm:block w-px h-6 bg-white/10 mx-2"></div>
                <span class="hidden sm:block text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-500">Admin
                    Panel</span>
            </div>
            <div class="flex items-center gap-6">
                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center gap-6 mr-6 border-r border-white/10 pr-6">
                    <a href="index.php" class="text-[10px] font-bold uppercase tracking-widest text-gold">Services</a>
                    <a href="bookings.php" class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 hover:text-gold transition">Bookings</a>
                </nav>

                <a href="../index.php"
                    class="text-zinc-500 hover:text-gold text-xs font-bold uppercase tracking-widest transition-colors duration-300 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span class="hidden sm:inline">View Site</span>
                </a>
                <div class="w-px h-5 bg-white/10"></div>
                <a href="logout.php"
                    class="text-zinc-500 hover:text-red-400 text-xs font-bold uppercase tracking-widest transition-colors duration-300 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span class="hidden sm:inline">Logout</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-10">

        <!-- Page Title -->
        <div class="mb-10 animate-fade-in-up">
            <span class="text-gold font-bold uppercase tracking-[0.3em] text-[10px]">Dashboard</span>
            <h1 class="text-3xl md:text-4xl font-serif mt-2">Services <span class="italic text-gold">Management</span>
            </h1>
            <p class="text-zinc-500 text-sm mt-2 max-w-lg">Manage your service offerings. Add, edit, or remove services
                that appear on the website.</p>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10 animate-fade-in-up stagger-1">
            <div class="stat-card rounded-2xl p-5">
                <div class="text-2xl font-bold text-gold"><?php echo count($services); ?></div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 mt-1">Total Services</div>
            </div>
            <div class="stat-card rounded-2xl p-5">
                <div class="text-2xl font-bold text-white"><?php echo count($services) > 0 ? count($services) : 0; ?>
                </div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 mt-1">Active Listings</div>
            </div>
            <div class="stat-card rounded-2xl p-5 hidden md:block">
                <div class="text-2xl font-bold text-white">
                    <?php
                    $prices = array_filter(array_map(function ($s) {
                        preg_match('/[\d,]+/', $s['price'], $m);
                        return isset($m[0]) ? intval(str_replace(',', '', $m[0])) : 0;
                    }, $services));
                    echo $prices ? '₵' . number_format(min($prices)) : '—';
                    ?>
                </div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 mt-1">Lowest Price</div>
            </div>
            <div class="stat-card rounded-2xl p-5 hidden md:block">
                <div class="text-2xl font-bold text-white">
                    <?php echo $prices ? '₵' . number_format(max($prices)) : '—'; ?>
                </div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 mt-1">Highest Price</div>
            </div>
        </div>

        <!-- Action Bar -->
        <div
            class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 animate-fade-in-up stagger-2">
            <div class="text-sm text-zinc-500">
                Showing <span class="text-white font-semibold"><?php echo count($services); ?></span> services
            </div>
            <a href="service_add.php"
                class="btn-gold px-6 py-2.5 rounded-full text-xs font-bold uppercase tracking-widest flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add New Service
            </a>
        </div>

        <!-- Services Table -->
        <div class="glass-card rounded-2xl overflow-hidden gold-glow animate-fade-in-up stagger-3">
            <!-- Table Header (Desktop) -->
            <div
                class="hidden md:grid grid-cols-12 gap-4 px-6 py-4 border-b border-white/5 text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-500">
                <div class="col-span-1">Order</div>
                <div class="col-span-1">Icon</div>
                <div class="col-span-3">Service</div>
                <div class="col-span-3">Description</div>
                <div class="col-span-2">Price</div>
                <div class="col-span-2 text-right">Actions</div>
            </div>

            <!-- Service Rows -->
            <?php if (empty($services)): ?>
                <div class="px-6 py-16 text-center">
                    <div class="text-4xl mb-4 opacity-30">📷</div>
                    <p class="text-zinc-500 font-serif text-lg mb-2">No services yet</p>
                    <p class="text-zinc-600 text-sm mb-6">Start by adding your first service offering.</p>
                    <a href="service_add.php"
                        class="btn-outline px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest inline-block">
                        Add First Service
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($services as $index => $service):
                    $features = explode(',', $service['features']);
                    ?>
                    <div class="service-row border-b border-white/[0.04] last:border-0">
                        <!-- Desktop Layout -->
                        <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-5 items-center">
                            <div class="col-span-1">
                                <span
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-white/5 text-xs font-bold text-zinc-400">
                                    <?php echo (int) $service['order_index']; ?>
                                </span>
                            </div>
                            <div class="col-span-1">
                                <div class="w-10 h-10 rounded-xl bg-gold/10 flex items-center justify-center text-xl">
                                    <?php echo htmlspecialchars($service['icon']); ?>
                                </div>
                            </div>
                            <div class="col-span-3">
                                <h3 class="font-bold text-sm text-white">
                                    <?php echo htmlspecialchars($service['title']); ?>
                                </h3>
                                <div class="flex flex-wrap gap-1.5 mt-2">
                                    <?php foreach (array_slice($features, 0, 3) as $feature): ?>
                                        <span
                                            class="px-2 py-0.5 bg-white/5 rounded-full text-[9px] font-semibold text-zinc-500 uppercase tracking-wider">
                                            <?php echo htmlspecialchars(trim($feature)); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-span-3">
                                <p class="text-sm text-zinc-500 line-clamp-2 leading-relaxed">
                                    <?php echo htmlspecialchars($service['description']); ?>
                                </p>
                            </div>
                            <div class="col-span-2">
                                <span class="text-gold font-bold text-sm">
                                    <?php echo htmlspecialchars($service['price']); ?>
                                </span>
                            </div>
                            <div class="col-span-2 flex justify-end gap-2">
                                <a href="service_edit.php?id=<?php echo $service['id']; ?>"
                                    class="btn-outline px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest">
                                    Edit
                                </a>
                                <button type="button"
                                    onclick="openDeleteModal('<?php echo $service['id']; ?>', '<?php echo htmlspecialchars(addslashes($service['title'])); ?>')"
                                    class="btn-danger px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest cursor-pointer">
                                    Delete
                                </button>
                            </div>
                        </div>

                        <!-- Mobile Layout -->
                        <div class="md:hidden px-5 py-5">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-12 h-12 rounded-xl bg-gold/10 flex items-center justify-center text-2xl flex-shrink-0">
                                    <?php echo htmlspecialchars($service['icon']); ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <h3 class="font-bold text-sm text-white truncate">
                                            <?php echo htmlspecialchars($service['title']); ?>
                                        </h3>
                                        <span class="text-gold font-bold text-sm ml-2 flex-shrink-0">
                                            <?php echo htmlspecialchars($service['price']); ?>
                                        </span>
                                    </div>
                                    <p class="text-xs text-zinc-500 mt-1 line-clamp-2">
                                        <?php echo htmlspecialchars($service['description']); ?>
                                    </p>
                                    <div class="flex gap-2 mt-3">
                                        <a href="service_edit.php?id=<?php echo $service['id']; ?>"
                                            class="btn-outline px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest">
                                            Edit
                                        </a>
                                        <button type="button"
                                            onclick="openDeleteModal('<?php echo $service['id']; ?>', '<?php echo htmlspecialchars(addslashes($service['title'])); ?>')"
                                            class="btn-danger px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest cursor-pointer">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-white/5 mt-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-6 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p class="text-[10px] text-zinc-600 uppercase tracking-widest">&copy; <?php echo date('Y'); ?> Crystal M.M
                Studio</p>
            <a href="../index.php"
                class="text-[10px] text-zinc-600 hover:text-gold uppercase tracking-widest transition-colors flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Website
            </a>
        </div>
    </footer>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal-backdrop fixed inset-0 z-50 flex items-center justify-center p-6 hidden">
        <div class="modal-card rounded-2xl p-8 max-w-sm w-full text-center">
            <!-- Warning Icon -->
            <div
                class="mx-auto w-16 h-16 rounded-full bg-red-500/10 border border-red-500/20 flex items-center justify-center mb-6 pulse-ring">
                <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>

            <!-- Title -->
            <h3 class="text-lg font-bold text-white mb-2">Delete Service</h3>
            <p class="text-sm text-zinc-500 mb-1">Are you sure you want to delete</p>
            <p class="text-sm text-gold font-semibold mb-6" id="deleteServiceName"></p>
            <p class="text-xs text-zinc-600 mb-8">This action cannot be undone.</p>

            <!-- Actions -->
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()"
                    class="flex-1 px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-widest border border-white/10 text-zinc-400 hover:text-white hover:border-white/20 transition-all duration-300">
                    Cancel
                </button>
                <a id="deleteConfirmBtn" href="#"
                    class="flex-1 px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-widest bg-red-500/15 border border-red-500/30 text-red-400 hover:bg-red-500/25 hover:border-red-500/50 transition-all duration-300 flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Delete
                </a>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(id, name) {
            const modal = document.getElementById('deleteModal');
            document.getElementById('deleteServiceName').textContent = '"' + name + '"';
            document.getElementById('deleteConfirmBtn').href = 'service_delete.php?id=' + id;
            modal.classList.remove('hidden');
            // Trigger reflow for animation
            void modal.offsetWidth;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('active');
            document.body.style.overflow = '';
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        // Close on backdrop click
        document.getElementById('deleteModal').addEventListener('click', function (e) {
            if (e.target === this) closeDeleteModal();
        });

        // Close on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDeleteModal();
        });
    </script>
</body>

</html>