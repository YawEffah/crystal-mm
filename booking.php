<?php require_once 'includes/db.php'; 

// Fetch services for the dropdown
$stmt = $pdo->query("SELECT id, title FROM services ORDER BY order_index ASC");
$services = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Book your session with Crystal M.M - Ghana's premium multimedia studio.">
    <title>Book a Session | Crystal M.M</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="images/logo.png">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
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
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        .glass-header {
            background: rgba(5, 5, 5, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .form-input {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: #D4AF37;
            background: rgba(255, 255, 255, 0.05);
            outline: none;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.1);
        }
        .gold-button {
            background: linear-gradient(135deg, #D4AF37 0%, #F2D06B 50%, #D4AF37 100%);
            color: black;
            transition: all 0.3s ease;
        }
        .gold-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.3);
        }
    </style>
</head>

<body class="bg-obsidian text-white font-sans selection:bg-gold selection:text-black">

    <!-- Navigation -->
    <nav class="glass-header fixed w-full z-50 py-6">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <img src="images/logo.png" alt="Logo" class="w-10 h-10">
                <a href="index.php" class="text-2xl text-gold font-extrabold tracking-tighter">
                    CRYSTAL M<span class="text-zinc-600">.</span>M
                </a>
            </div>
            <a href="index.php" class="text-xs font-bold uppercase tracking-widest text-zinc-400 hover:text-gold transition">Back to Home</a>
        </div>
    </nav>

    <main class="pt-32 pb-20 px-6">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-16">
                <span class="text-gold font-bold uppercase tracking-[0.3em] text-[10px]">Reservation</span>
                <h1 class="text-4xl md:text-5xl font-serif mt-4 mb-4">Book Your <span class="italic text-gold">Experience</span></h1>
                <p class="text-zinc-400 max-w-lg mx-auto leading-relaxed">Secure your date with Ghana's premier multimedia studio. Fill out the form below and our team will contact you within 24 hours.</p>
            </div>

            <!-- Booking Form -->
            <div class="relative bg-white/[0.02] border border-white/5 rounded-3xl p-8 md:p-12 overflow-hidden" x-data="{ loading: false }">
                <!-- Ambient Glow -->
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-gold/10 rounded-full blur-[100px]"></div>
                
                <form action="booking_process.php" method="POST" @submit="loading = true" class="relative z-10 space-y-8">
                    <div class="grid md:grid-cols-2 gap-8">
                        <!-- Full Name -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold uppercase tracking-widest text-zinc-500 ml-1">Full Name</label>
                            <input type="text" name="full_name" required placeholder="John Doe" class="form-input w-full px-5 py-4 rounded-2xl">
                        </div>
                        <!-- Phone -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold uppercase tracking-widest text-zinc-500 ml-1">Phone Number</label>
                            <input type="tel" name="phone" required placeholder="+233 5XX XXX XXX" class="form-input w-full px-5 py-4 rounded-2xl">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold uppercase tracking-widest text-zinc-500 ml-1">Email Address</label>
                        <input type="email" name="email" required placeholder="john@example.com" class="form-input w-full px-5 py-4 rounded-2xl">
                    </div>

                    <!-- Service & Date/Time Row -->
                    <div class="grid md:grid-cols-3 gap-8">
                        <!-- Service -->
                        <div class="md:col-span-1 space-y-2">
                            <label class="text-[11px] font-bold uppercase tracking-widest text-zinc-500 ml-1">Service</label>
                            <select name="service_id" required class="form-input w-full px-5 py-4 rounded-2xl appearance-none">
                                <option value="" disabled selected>Select a service</option>
                                <?php foreach($services as $service): ?>
                                    <option value="<?php echo $service['id']; ?>"><?php echo htmlspecialchars($service['title']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- Date -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold uppercase tracking-widest text-zinc-500 ml-1">Preferred Date</label>
                            <input type="date" name="booking_date" required class="form-input w-full px-5 py-4 rounded-2xl">
                        </div>
                        <!-- Time -->
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold uppercase tracking-widest text-zinc-500 ml-1">Preferred Time</label>
                            <input type="time" name="booking_time" required class="form-input w-full px-5 py-4 rounded-2xl">
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold uppercase tracking-widest text-zinc-500 ml-1">Special Requirements (Optional)</label>
                        <textarea name="message" rows="4" placeholder="Tell us more about your event/session..." class="form-input w-full px-5 py-4 rounded-2xl"></textarea>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="gold-button w-full py-5 rounded-2xl font-bold uppercase tracking-widest flex items-center justify-center gap-3 transition-all">
                        <span x-show="!loading">Confirm Booking Request</span>
                        <div x-show="loading" class="w-5 h-5 border-2 border-black/30 border-t-black rounded-full animate-spin"></div>
                        <span x-show="loading">Processing...</span>
                    </button>
                    
                    <p class="text-center text-[10px] text-zinc-600 uppercase tracking-widest">By booking, you agree to our terms of service.</p>
                </form>
            </div>
        </div>
    </main>

    <footer class="py-12 border-t border-white/5 text-center">
        <p class="text-[10px] text-zinc-600 uppercase tracking-[0.2em]">&copy; <?php echo date('Y'); ?> Crystal M.M Studio. All Rights Reserved.</p>
    </footer>

</body>
</html>
