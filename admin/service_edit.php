<?php
require_once 'auth.php';
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) {
    header("Location: index.php");
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $icon = $_POST['icon'] ?? '';
    $price = $_POST['price'] ?? '';
    $features = $_POST['features'] ?? '';
    $order_index = (int)($_POST['order_index'] ?? 0);

    if ($title && $description) {
        $stmt = $pdo->prepare("UPDATE services SET title = ?, description = ?, icon = ?, price = ?, features = ?, order_index = ? WHERE id = ?");
        try {
            $stmt->execute([$title, $description, $icon, $price, $features, $order_index, $id]);
            header("Location: index.php?success=1");
            exit;
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service | Crystal M.M Admin</title>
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

        .form-input {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #fff;
            transition: all 0.3s ease;
        }

        .form-input::placeholder {
            color: #52525b;
        }

        .form-input:focus {
            border-color: rgba(212, 175, 55, 0.4);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.08);
            outline: none;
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

        .btn-ghost {
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #a1a1aa;
            transition: all 0.3s ease;
        }

        .btn-ghost:hover {
            border-color: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .gold-glow {
            box-shadow: 0 0 60px rgba(212, 175, 55, 0.06);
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

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease forwards;
        }

        .form-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #71717a;
            margin-bottom: 8px;
            display: block;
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
    </style>
</head>

<body class="text-white font-sans min-h-screen">

    <!-- Ambient Background -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold/[0.03] rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-gold/[0.02] rounded-full blur-[100px]"></div>
    </div>

    <!-- Header -->
    <header class="glass-header sticky top-0 z-40">
        <div class="max-w-4xl mx-auto px-6 lg:px-8 py-5 flex justify-between items-center">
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
            <a href="index.php"
                class="text-zinc-500 hover:text-gold text-xs font-bold uppercase tracking-widest transition-colors duration-300 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span class="hidden sm:inline">Back</span>
            </a>
        </div>
    </header>

    <!-- Main -->
    <main class="relative z-10 max-w-4xl mx-auto px-6 lg:px-8 py-10">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-[10px] uppercase tracking-widest font-bold mb-8 animate-fade-in-up">
            <a href="index.php" class="text-zinc-600 hover:text-gold transition-colors">Dashboard</a>
            <span class="text-zinc-700">/</span>
            <span class="text-gold">Edit Service</span>
        </div>

        <!-- Page Title -->
        <div class="mb-10 animate-fade-in-up">
            <h1 class="text-3xl md:text-4xl font-serif">Edit <span
                    class="italic text-gold"><?php echo htmlspecialchars($service['title']); ?></span></h1>
            <p class="text-zinc-500 text-sm mt-2">Update the service details below.</p>
        </div>

        <!-- Error Message -->
        <?php if ($message): ?>
            <div
                class="mb-6 flex items-center gap-3 px-5 py-3 rounded-xl bg-red-500/10 border border-red-500/20 animate-fade-in-up">
                <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm text-red-300"><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST" class="glass-card rounded-2xl gold-glow overflow-hidden animate-fade-in-up">

            <!-- Form Header -->
            <div class="px-6 sm:px-8 py-5 border-b border-white/5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gold/10 flex items-center justify-center text-xl">
                        <?php echo htmlspecialchars($service['icon']); ?>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-white">Service Details</h2>
                        <p class="text-[10px] text-zinc-500 uppercase tracking-widest">Modify the fields you want to
                            update</p>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <div class="px-6 sm:px-8 py-8 space-y-6">

                <div class="grid grid-cols-1 sm:grid-cols-6 gap-6">
                    <!-- Title -->
                    <div class="sm:col-span-4">
                        <label for="title" class="form-label">Title <span class="text-gold">*</span></label>
                        <input type="text" name="title" id="title" required
                            value="<?php echo htmlspecialchars($service['title']); ?>"
                            class="form-input w-full px-4 py-3 rounded-xl text-sm">
                    </div>

                    <!-- Icon -->
                    <div class="sm:col-span-2">
                        <label for="icon" class="form-label">Icon (Emoji) <span class="text-gold">*</span></label>
                        <input type="text" name="icon" id="icon" required
                            value="<?php echo htmlspecialchars($service['icon']); ?>"
                            class="form-input w-full px-4 py-3 rounded-xl text-sm text-center text-2xl">
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="form-label">Description <span class="text-gold">*</span></label>
                    <textarea name="description" id="description" rows="3" required
                        class="form-input w-full px-4 py-3 rounded-xl text-sm resize-none"><?php echo htmlspecialchars($service['description']); ?></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Price -->
                    <div>
                        <label for="price" class="form-label">Price Display</label>
                        <input type="text" name="price" id="price"
                            value="<?php echo htmlspecialchars($service['price']); ?>"
                            class="form-input w-full px-4 py-3 rounded-xl text-sm">
                    </div>

                    <!-- Order -->
                    <div>
                        <label for="order_index" class="form-label">Display Order</label>
                        <input type="number" name="order_index" id="order_index"
                            value="<?php echo (int) $service['order_index']; ?>"
                            class="form-input w-full px-4 py-3 rounded-xl text-sm">
                    </div>
                </div>

                <!-- Features -->
                <div>
                    <label for="features" class="form-label">Features</label>
                    <input type="text" name="features" id="features"
                        value="<?php echo htmlspecialchars($service['features']); ?>"
                        class="form-input w-full px-4 py-3 rounded-xl text-sm">
                    <p class="text-[10px] text-zinc-600 mt-2">Separate each feature with a comma</p>
                </div>
            </div>

            <!-- Form Footer -->
            <div class="px-6 sm:px-8 py-5 border-t border-white/5 flex flex-col sm:flex-row justify-end gap-3">
                <a href="index.php"
                    class="btn-ghost px-6 py-2.5 rounded-full text-xs font-bold uppercase tracking-widest text-center">
                    Cancel
                </a>
                <button type="submit"
                    class="btn-gold px-8 py-2.5 rounded-full text-xs font-bold uppercase tracking-widest">
                    Update Service
                </button>
            </div>
        </form>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-white/5 mt-20">
        <div class="max-w-4xl mx-auto px-6 lg:px-8 py-6 text-center">
            <p class="text-[10px] text-zinc-600 uppercase tracking-widest">&copy; <?php echo date('Y'); ?> Crystal M.M
                Studio</p>
        </div>
    </footer>
</body>

</html>
