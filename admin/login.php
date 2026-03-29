<?php
session_start();
require_once '../includes/db.php';

// Already logged in? Redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_id'] = $user['id'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'A system error occurred. Please try again later.';
            // In a real app, you would log $e->getMessage() here
        }
    } else {
        $error = 'Please enter both fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Crystal M.M</title>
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
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.35);
            transform: translateY(-1px);
        }

        .btn-gold:active {
            transform: translateY(0);
        }

        .gold-glow {
            box-shadow: 0 0 80px rgba(212, 175, 55, 0.06);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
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

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease forwards;
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease forwards;
        }

        .delay-1 {
            animation-delay: 0.15s;
            opacity: 0;
        }

        .delay-2 {
            animation-delay: 0.3s;
            opacity: 0;
        }

        .delay-3 {
            animation-delay: 0.45s;
            opacity: 0;
        }

        .delay-4 {
            animation-delay: 0.6s;
            opacity: 0;
        }

        .shimmer-line {
            background: linear-gradient(90deg, transparent 0%, rgba(212, 175, 55, 0.08) 50%, transparent 100%);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            20% {
                transform: translateX(-8px);
            }

            40% {
                transform: translateX(8px);
            }

            60% {
                transform: translateX(-4px);
            }

            80% {
                transform: translateX(4px);
            }
        }

        .shake {
            animation: shake 0.5s ease;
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
    </style>
</head>

<body class="text-white font-sans min-h-screen flex items-center justify-center p-6">

    <!-- Ambient Background -->
    <div class="fixed inset-0 pointer-events-none">
        <div
            class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[500px] h-[500px] bg-gold/[0.04] rounded-full blur-[150px]">
        </div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-gold/[0.02] rounded-full blur-[100px]"></div>
        <div class="absolute top-0 right-0 w-48 h-48 bg-gold/[0.02] rounded-full blur-[80px]"></div>
    </div>

    <!-- Login Card -->
    <div class="relative z-10 w-full max-w-md">

        <!-- Logo & Title -->
        <div class="text-center mb-10 <?php echo $error ? '' : 'animate-fade-in-up'; ?>">
            <div class="flex items-center justify-center gap-2 mb-6">
                <img src="../images/logo.png" alt="Logo" class="w-12 h-12">
            </div>
            <h1 class="text-3xl font-serif">
                <span class="text-gold font-extrabold tracking-tighter">CRYSTAL M<span
                        class="text-zinc-600">.</span>M</span>
            </h1>
            <p class="text-zinc-600 text-xs uppercase tracking-[0.3em] font-bold mt-3">Admin Portal</p>
        </div>

        <!-- Form Card -->
        <div
            class="glass-card rounded-2xl gold-glow overflow-hidden <?php echo $error ? 'shake' : 'animate-fade-in-up delay-1'; ?>">

            <!-- Shimmer Top Border -->
            <div class="h-px shimmer-line"></div>

            <div class="p-8 sm:p-10">

                <!-- Error Message -->
                <?php if ($error): ?>
                    <div
                        class="flex items-center gap-3 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500/20 mb-6 animate-fade-in">
                        <svg class="w-4 h-4 text-red-400 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm text-red-300"><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <!-- Username -->
                    <div class="<?php echo $error ? '' : 'animate-fade-in-up delay-2'; ?>">
                        <label for="username" class="form-label">Username</label>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                <svg class="w-4 h-4 text-zinc-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input type="text" name="username" id="username" required autocomplete="username"
                                placeholder="Enter username"
                                value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                                class="form-input w-full pl-11 pr-4 py-3.5 rounded-xl text-sm">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="<?php echo $error ? '' : 'animate-fade-in-up delay-3'; ?>">
                        <label for="password" class="form-label">Password</label>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                <svg class="w-4 h-4 text-zinc-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input type="password" name="password" id="password" required
                                autocomplete="current-password" placeholder="Enter password"
                                class="form-input w-full pl-11 pr-12 py-3.5 rounded-xl text-sm">
                            <button type="button" onclick="togglePassword()" id="toggleBtn"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-zinc-600 hover:text-gold transition-colors">
                                <!-- Eye Open -->
                                <svg id="eyeOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Eye Closed -->
                                <svg id="eyeClosed" class="w-4 h-4 hidden" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="<?php echo $error ? '' : 'animate-fade-in-up delay-4'; ?> pt-2">
                        <button type="submit"
                            class="btn-gold w-full py-3.5 rounded-xl text-xs font-bold uppercase tracking-[0.2em] flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            Sign In
                        </button>
                    </div>
                </form>
            </div>

            <!-- Bottom Shimmer -->
            <div class="h-px shimmer-line"></div>
        </div>

        <!-- Back to site -->
        <div class="text-center mt-8 <?php echo $error ? '' : 'animate-fade-in-up delay-4'; ?>">
            <a href="../index.php"
                class="text-zinc-600 hover:text-gold text-[10px] font-bold uppercase tracking-widest transition-colors duration-300 inline-flex items-center gap-2">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Website
            </a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        // Loading state
        document.querySelector('form').addEventListener('submit', function (e) {
            const btn = this.querySelector('button[type="submit"]');
            const originalContent = btn.innerHTML;

            // Add a small delay if you want to see the animation, 
            // but for form submission it usually happens immediately.
            btn.disabled = true;
            btn.style.opacity = '0.8';
            btn.style.cursor = 'not-allowed';

            btn.innerHTML = `
                <svg class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Signing In...
            `;
        });
    </script>
</body>

</html>