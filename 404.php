<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Crystal M.M</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Fonts -->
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
        body {
            background: #050505;
            color: #fff;
            overflow: hidden;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .btn-gold {
            background: linear-gradient(135deg, #D4AF37 0%, #F2D06B 50%, #D4AF37 100%);
            color: #000;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.35);
            transform: translateY(-2px);
        }

        .gold-glow {
            box-shadow: 0 0 80px rgba(212, 175, 55, 0.06);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease forwards;
        }

        .shimmer-line {
            background: linear-gradient(90deg, transparent 0%, rgba(212, 175, 55, 0.1) 50%, transparent 100%);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .floating {
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body class="font-sans min-h-screen flex items-center justify-center p-6">

    <!-- Ambient Background -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-gold/[0.05] rounded-full blur-[150px]"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-gold/[0.03] rounded-full blur-[100px]"></div>
        <div class="absolute top-0 right-0 w-72 h-72 bg-gold/[0.03] rounded-full blur-[80px]"></div>
    </div>

    <!-- Content Wrapper -->
    <div class="relative z-10 w-full max-w-2xl text-center">
        
        <!-- Logo -->
        <div class="mb-12 animate-fade-in-up">
            <a href="index.php" class="inline-flex items-center gap-3">
                <img src="images/logo.png" alt="Crystal M.M Logo" class="w-16 h-16">
                <span class="text-3xl font-serif text-gold font-extrabold tracking-tighter">
                    CRYSTAL M<span class="text-zinc-600">.</span>M
                </span>
            </a>
        </div>

        <!-- 404 Text -->
        <div class="relative mb-8 animate-fade-in-up" style="animation-delay: 0.2s; opacity: 0;">
            <h1 class="text-[12rem] md:text-[18rem] font-serif font-extrabold leading-none tracking-tighter text-transparent bg-clip-text bg-gradient-to-b from-white/10 to-transparent select-none">
                404
            </h1>
            <div class="absolute inset-0 flex items-center justify-center pt-8">
                <h2 class="text-4xl md:text-6xl font-serif italic text-gold floating">Lost in the Moment?</h2>
            </div>
        </div>

        <!-- Message Card -->
        <div class="glass-card rounded-3xl gold-glow overflow-hidden p-8 md:p-12 animate-fade-in-up" style="animation-delay: 0.4s; opacity: 0;">
            <div class="h-px shimmer-line mb-8"></div>
            
            <p class="text-zinc-400 text-lg md:text-xl font-light leading-relaxed mb-10 max-w-md mx-auto">
                The frame you're looking for doesn't exist. Let's redirect your focus back to where the legacy continues.
            </p>

            <a href="index.php" class="btn-gold inline-flex items-center gap-3 px-10 py-4 rounded-full text-xs font-bold uppercase tracking-[0.2em]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Return to Gallery
            </a>

            <div class="h-px shimmer-line mt-12"></div>
        </div>

        <!-- System Status -->
        <p class="mt-12 text-zinc-600 text-[10px] uppercase tracking-[0.4em] animate-fade-in-up" style="animation-delay: 0.6s; opacity: 0;">
            Crystal M.M Premium Multimedia Production
        </p>

    </div>

    <script>
        // Ensure entrance animations trigger correctly
        document.addEventListener('DOMContentLoaded', () => {
            const animatedElements = document.querySelectorAll('.animate-fade-in-up');
            animatedElements.forEach(el => {
                el.style.opacity = '1';
            });
        });
    </script>
</body>
</html>
