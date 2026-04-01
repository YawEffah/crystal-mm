<?php require_once 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Crystal M.M - Premium Multimedia Studio in Ghana. Expert photography and cinematic videography for weddings, events, and brands.">
    <title>Crystal M.M | Premium Photography & Videography Studio in Ghana</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📸</text></svg>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://crystalmm.studio/">
    <meta property="og:title" content="Crystal M.M | Premium Photography & Videography Studio">
    <meta property="og:description"
        content="Award-winning multimedia studio in Ghana. Expert photography and cinematic videography for weddings, events, and brands. 8K quality, 24-hour previews.">
    <meta property="og:image"
        content="https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&q=80&w=1200">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://crystalmm.studio/">
    <meta property="twitter:title" content="Crystal M.M | Premium Photography & Videography Studio">
    <meta property="twitter:description"
        content="Award-winning multimedia studio in Ghana. Expert photography and cinematic videography for weddings, events, and brands.">
    <meta property="twitter:image"
        content="https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&q=80&w=1200">

    <!-- Additional SEO -->
    <meta name="keywords"
        content="photography Ghana, videography Ghana, wedding photography, corporate photography, cinematography, 8K video, professional photographer Kumasi">
    <meta name="author" content="Crystal M.M Studio">
    <link rel="canonical" href="https://crystalmm.studio/">

    <!-- Tailwind CSS (CDN for development) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">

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
                    },
                    backgroundImage: {
                        'gold-gradient': 'linear-gradient(135deg, #D4AF37 0%, #F2D06B 50%, #D4AF37 100%)',
                        'mesh': 'radial-gradient(at 0% 0%, hsla(0, 0%, 15%, 1) 0, transparent 50%), radial-gradient(at 100% 100%, hsla(45, 60%, 40%, 0.1) 0, transparent 50%)'
                    }
                }
            }
        }
    </script>

    <style>
        body {
            transition: background-color 0.5s ease, color 0.5s ease;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f5f5f5;
        }

        .dark ::-webkit-scrollbar-track {
            background: #050505;
        }

        ::-webkit-scrollbar-thumb {
            background: #d1d1d1;
            border-radius: 4px;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #333;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #D4AF37;
        }

        /* Utilities */
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dark .glass-nav {
            background: rgba(5, 5, 5, 0.7);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .gold-text-gradient {
            background: linear-gradient(135deg, #D4AF37 0%, #F2D06B 50%, #D4AF37 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .gold-border-gradient {
            position: relative;
            border-radius: 9999px;
            background: linear-gradient(to right, #050505, #050505), linear-gradient(135deg, #D4AF37, #997B1E);
            background-clip: padding-box, border-box;
            background-origin: padding-box, border-box;
            border: 1px solid transparent;
        }

        .hover-gold-glow:hover {
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.15);
        }

        /* Marquee Animation */
        @keyframes marquee {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .animate-marquee {
            animation: marquee 30s linear infinite;
        }

        @keyframes scroll-dot {
            0% {
                transform: translateY(0);
                opacity: 1;
            }

            100% {
                transform: translateY(12px);
                opacity: 0;
            }
        }

        .animate-scroll-dot {
            animation: scroll-dot 2s infinite;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ProfessionalService",
      "name": "Crystal M.M Studio",
      "image": "https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&q=80&w=1200",
      "@id": "https://crystalmm.studio",
      "url": "https://crystalmm.studio",
      "telephone": "+233-00-000-0000",
      "priceRange": "₵₵",
      "address": {
        "@type": "PostalAddress",
        "addressCountry": "GH",
        "addressLocality": "Kumasi"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 5.6037,
        "longitude": -0.1870
      },
      "sameAs": [
        "https://twitter.com/crystalmm",
        "https://instagram.com/crystalmm"
      ],
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday"
        ],
        "opens": "09:00",
        "closes": "18:00"
      }
    }
    </script>
</head>

<body class="bg-zinc-50 dark:bg-obsidian text-zinc-900 dark:text-white overflow-x-hidden transition-colors duration-500"
    x-data="{ 
        mobileMenuOpen: false, 
        isDark: localStorage.getItem('theme') !== 'light',
        toggleTheme() {
            this.isDark = !this.isDark;
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
            if (this.isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
    }"
    x-init="$watch('isDark', val => val ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark')); if(isDark) document.documentElement.classList.add('dark'); else document.documentElement.classList.remove('dark');">

    <!-- Scroll to Top Button -->
    <button x-data="{ showScrollTop: false }" @scroll.window="showScrollTop = (window.pageYOffset > 500)"
        x-show="showScrollTop" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-10" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-10" @click="window.scrollTo({top: 0, behavior: 'smooth'})"
        class="fixed bottom-8 right-8 z-50 p-3 bg-gold text-black rounded-full shadow-lg hover:shadow-gold/50 hover:-translate-y-1 transition-all duration-300"
        aria-label="Scroll to top">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
    </button>

    <!-- Navigation -->
    <nav x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 50)"
        class="fixed w-full z-50 transition-all duration-500"
        :class="scrolled ? 'glass-nav py-4' : 'py-8 bg-transparent'">

        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center gap-2">
                <img src="images/logo.png" alt="Logo" class="w-10 h-10 z-50">
                <a href="index.html" class="text-2xl text-gold font-extrabold tracking-tighter z-50 relative">
                    CRYSTAL M<span class="text-zinc-600">.</span>M
                </a>
            </div>


            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center space-x-12">
                <div class="flex space-x-8 text-[11px] font-bold uppercase tracking-[0.2em] transition-colors duration-300"
                    :class="scrolled ? 'text-zinc-600 dark:text-zinc-400' : 'text-white/90'">
                    <a href="index.html#about" class="hover:text-gold transition-colors duration-300">About Us</a>
                    <a href="index.html#services" class="hover:text-gold transition-colors duration-300">Services</a>
                    <a href="#portfolio" class="hover:text-gold transition-colors duration-300">Portfolio</a>
                </div>
                <div class="flex items-center gap-4">
                    <button @click="toggleTheme()"
                        class="relative flex items-center w-14 h-7 rounded-full p-1 transition-colors duration-300 focus:outline-none border shadow-inner"
                        :class="isDark ? 'bg-white/10 border-white/20' : 'bg-black/5 border-black/10'"
                        aria-label="Toggle Dark Mode">
                        <!-- Sun -->
                        <svg class="absolute left-1.5 w-4 h-4 text-amber-500 transition-opacity duration-300"
                            :class="isDark ? 'opacity-100' : 'opacity-0'" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Moon -->
                        <svg class="absolute right-1.5 w-4 h-4 text-gold transition-opacity duration-300"
                            :class="isDark ? 'opacity-0' : 'opacity-100'" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <!-- Thumb -->
                        <span
                            class="relative w-5 h-5 rounded-full shadow-md transform transition-transform duration-300 flex items-center justify-center"
                            :class="isDark ? 'translate-x-[28px] bg-gold' : 'translate-x-0 bg-white'">
                        </span>
                    </button>
                    <a href="contact.html"
                        class="px-6 py-2 border border-gold/30 rounded-full text-[11px] font-bold uppercase tracking-widest text-gold hover:bg-gold hover:text-black transition-all duration-300 transform hover:scale-105">
                        Get in Touch
                    </a>
                </div>
            </div>

            <button @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Toggle mobile menu"
                :aria-expanded="mobileMenuOpen.toString()"
                class="lg:hidden z-50 relative w-8 h-8 flex flex-col justify-center items-center gap-1.5 transition-colors duration-300"
                :class="(scrolled || mobileMenuOpen) ? 'text-zinc-900 dark:text-white' : 'text-white'">
                <span class="block w-6 h-[2px] transition-all duration-300"
                    :class="mobileMenuOpen ? 'rotate-45 translate-y-2 bg-gold dark:bg-gold' : (scrolled ? 'bg-zinc-900 dark:bg-white' : 'bg-white')"></span>
                <span class="block w-4 h-[2px] transition-all duration-300 self-end"
                    :class="mobileMenuOpen ? 'opacity-0' : (scrolled ? 'bg-zinc-900 dark:bg-white' : 'bg-white')"></span>
                <span class="block w-6 h-[2px] transition-all duration-300"
                    :class="mobileMenuOpen ? '-rotate-45 -translate-y-2 bg-gold dark:bg-gold' : (scrolled ? 'bg-zinc-900 dark:bg-white' : 'bg-white')"></span>
            </button>
        </div>

        <!-- Mobile Menu Overlay -->
        <div x-show="mobileMenuOpen" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-[-100%]" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-[-100%]"
            class="fixed inset-0 bg-white dark:bg-obsidian z-40 flex flex-col justify-center items-center space-y-8 lg:hidden">
            <a href="index.html#about" @click="mobileMenuOpen = false"
                class="text-3xl font-serif italic text-zinc-400 hover:text-gold transition">About Us</a>
            <a href="index.html#services" @click="mobileMenuOpen = false"
                class="text-3xl font-serif italic text-zinc-400 hover:text-gold transition">Services</a>
            <a href="portfolio.html" @click="mobileMenuOpen = false"
                class="text-3xl font-serif italic text-zinc-400 hover:text-gold transition">Portfolio</a>

            <!-- Mobile Theme Toggler -->
            <div class="flex items-center gap-4">
                <span class="text-zinc-600 dark:text-zinc-400 font-bold uppercase tracking-widest text-xs"
                    x-text="isDark ? 'Light Mode' : 'Dark Mode'"></span>
                <button @click="toggleTheme()"
                    class="relative flex items-center w-14 h-7 rounded-full p-1 transition-colors duration-300 focus:outline-none border shadow-inner"
                    :class="isDark ? 'bg-white/10 border-white/20' : 'bg-black/5 border-black/10'"
                    aria-label="Toggle Dark Mode">
                    <!-- Sun -->
                    <svg class="absolute left-1.5 w-4 h-4 text-amber-500 transition-opacity duration-300"
                        :class="isDark ? 'opacity-100' : 'opacity-0'" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <!-- Moon -->
                    <svg class="absolute right-1.5 w-4 h-4 text-gold transition-opacity duration-300"
                        :class="isDark ? 'opacity-0' : 'opacity-100'" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <!-- Thumb -->
                    <span
                        class="relative w-5 h-5 rounded-full shadow-md transform transition-transform duration-300 flex items-center justify-center"
                        :class="isDark ? 'translate-x-[28px] bg-gold' : 'translate-x-0 bg-white'">
                    </span>
                </button>
            </div>
            <a href="contact.html"
                class="mt-8 px-10 py-4 bg-gold text-black rounded-full font-bold uppercase tracking-widest text-sm">Get
                in Touch</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Image -->
        <!-- Background Carousel -->
        <div class="absolute inset-0 z-0" x-data="{
                activeSlide: 0,
                slides: [
                    'images/slides/slide1.jpg',
                    'images/slides/slide2.jpg', 
                    'images/slides/slide3.jpg',
                    'images/slides/slide4.avif'
                ],
                init() {
                    setInterval(() => {
                        this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                    }, 5000);
                }
            }">
            <div class="absolute inset-0 bg-gradient-to-b from-obsidian via-transparent to-obsidian z-10 opacity-90">
            </div>
            <div class="absolute inset-0 bg-black/40 z-10"></div>

            <template x-for="(slide, index) in slides" :key="index">
                <img :src="slide" x-show="activeSlide === index"
                    x-transition:enter="transition duration-1000 ease-in-out" x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100" x-transition:leave="transition duration-1000 ease-in-out"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    class="absolute inset-0 w-full h-full object-cover animate-[zoom_20s_infinite_alternate]"
                    alt="Cinematic Background">
            </template>
        </div>

        <!-- Content -->
        <div class="relative z-20 text-center px-6 max-w-5xl mx-auto" x-data="{ loaded: false }"
            x-init="setTimeout(() => loaded = true, 300)">
            <p class="text-gold font-bold tracking-[0.4em] uppercase text-xs mb-8 opacity-0 translate-y-4 transition-all duration-1000 ease-out"
                :class="loaded ? 'opacity-100 translate-y-0' : ''">
                Premium Multimedia Production
            </p>

            <h1 class="font-serif text-5xl md:text-7xl lg:text-9xl mb-8 leading-[0.9] opacity-0 scale-95 transition-all duration-1000 delay-300 ease-out text-white"
                :class="loaded ? 'opacity-100 scale-100' : ''">
                Capturing <br>
                <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-white via-zinc-200 to-zinc-500 italic pr-2">The
                    Legacy</span>
            </h1>

            <p class="text-zinc-200 text-lg md:text-xl max-w-2xl mx-auto mb-12 font-light leading-relaxed opacity-0 translate-y-4 transition-all duration-1000 delay-500 ease-out"
                :class="loaded ? 'opacity-100 translate-y-0' : ''">
                Where technical mastery meets emotional storytelling. We craft timeless visuals for discerning clients
                and global brands.
            </p>

            <div class="flex flex-col md:flex-row gap-6 justify-center items-center opacity-0 translate-y-4 transition-all duration-1000 delay-700 ease-out"
                :class="loaded ? 'opacity-100 translate-y-0' : ''">
                <a href="booking.php"
                    class="px-10 py-4 bg-gold-gradient text-black font-bold uppercase tracking-wider rounded-full shadow-[0_0_20px_rgba(212,175,55,0.3)] hover:shadow-gold/50 hover:scale-105 transition-all duration-300">
                    Start Your Story
                </a>
                <a href="#portfolio"
                    class="px-10 py-4 text-zinc-400 border border-white/20 hover:border-gold/50 rounded-full font-bold uppercase tracking-wider text-sm transition-all duration-300 hover:text-gold hover:bg-gold/5 hover:scale-105">
                    View Portfolio
                </a>
            </div>
        </div>

        <div
            class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 group cursor-pointer opacity-70 hover:opacity-100 transition-opacity duration-500">

            <!-- <span
                class="text-[10px] uppercase tracking-[0.2em] text-gold/60 group-hover:text-gold transition-colors duration-300">Scroll</span> -->

            <div class="w-5 h-5 border border-gold/30 rounded-full hidden md:flex justify-center p-1.5">
                <div class="w-1 h-1 bg-gold rounded-full animate-scroll-dot"></div>
            </div>

            <div class="flex flex-col items-center">
                <div class="w-[2px] h-4 bg-gradient-to-b from-gold/50 to-transparent"></div>
                <svg class="w-8 h-4 text-gold -mt-2 animate-bounce" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>
    </header>

    <!-- Logo Marquee -->
    <section class="py-10 border-y border-zinc-200 dark:border-white/5 bg-gray-50 dark:bg-white/[0.02]">
        <div class="overflow-hidden flex relative w-full">
            <div class="flex animate-marquee whitespace-nowrap">
                <!-- Logos (duplicated for seamless loop) -->
                <div class="flex items-center gap-24 mx-12 text-2xl font-bold text-zinc-400 dark:text-zinc-600">
                    <span>CLIENT1</span> <span>CLIENT2</span> <span>CLIENT3</span> <span>CLIENT4</span>
                    <span>CLIENT5</span>
                    <span>CLIENT6</span>
                </div>
                <div class="flex items-center gap-24 mx-12 text-2xl font-bold text-zinc-400 dark:text-zinc-600">
                    <span>CLIENT1</span> <span>CLIENT2</span> <span>CLIENT3</span> <span>CLIENT4</span>
                    <span>CLIENT5</span>
                    <span>CLIENT6</span>
                </div>
            </div>
            <!-- Vignette for fade effect -->
            <div
                class="absolute inset-y-0 left-0 w-32 bg-gradient-to-r from-zinc-50 dark:from-obsidian to-transparent z-10">
            </div>
            <div
                class="absolute inset-y-0 right-0 w-32 bg-gradient-to-l from-zinc-50 dark:from-obsidian to-transparent z-10">
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="py-32 px-6 lg:px-12">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="relative order-2 lg:order-1">
                    <div class="absolute -inset-4 bg-gold/5 blur-3xl rounded-full"></div>
                    <img src="images/studio1.jpg" loading="lazy"
                        class="relative rounded-3xl border border-zinc-200 dark:border-white/10 shadow-2xl w-full"
                        alt="Crystal M.M Studio workspace">
                </div>

                <div class="order-1 lg:order-2">
                    <span class="text-gold font-bold uppercase tracking-widest text-xs">Our Story</span>
                    <h2 class="text-4xl md:text-5xl font-serif mt-4 mb-6 text-zinc-900 dark:text-white">Where Vision
                        Meets <span class="italic text-gold">Precision</span></h2>
                    <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed mb-6">
                        Founded in Kumasi, Crystal Mountains Media has evolved from a passion project into Ghana's
                        premier multimedia production house. We believe every frame tells a story, and every story
                        deserves to be told with cinematic excellence.
                    </p>
                    <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed mb-8">
                        Our team combines technical mastery with emotional intelligence, ensuring your moments are
                        captured not just as they happened, but as they felt. From intimate portraits to grand
                        celebrations, we craft visual narratives that stand the test of time.
                    </p>

                    <div class="grid grid-cols-2 gap-6">
                        <div
                            class="p-6 rounded-2xl bg-zinc-100 dark:bg-white/5 border border-zinc-200 dark:border-white/5">
                            <div class="text-3xl font-bold text-gold mb-2">500+</div>
                            <div class="text-sm text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Projects
                                Delivered</div>
                        </div>
                        <div
                            class="p-6 rounded-2xl bg-zinc-100 dark:bg-white/5 border border-zinc-200 dark:border-white/5">
                            <div class="text-3xl font-bold text-gold mb-2">10+</div>
                            <div class="text-sm text-zinc-600 dark:text-zinc-400 uppercase tracking-wider">Years
                                Experience</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services"
        class="py-32 px-6 lg:px-12 relative bg-fixed bg-center bg-cover bg-no-repeat bg-[url('https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&q=80')]">
        <div class="absolute inset-0 bg-white/90 dark:bg-obsidian/90 backdrop-blur-[2px]"></div>
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-20">
                <span class="text-gold font-bold uppercase tracking-widest text-xs">Our Expertise</span>
                <h2 class="text-4xl md:text-5xl font-serif mt-4">Curated Visual Services</h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $stmt = $pdo->query("SELECT * FROM services ORDER BY order_index ASC");
                $services = $stmt->fetchAll();
                foreach ($services as $index => $service):
                    $isMiddle = ($index === 1); // For the translate-y-4 effect on the second item in horizontal grid
                    $features = explode(',', $service['features']);
                    ?>
                    <div
                        class="p-8 rounded-3xl bg-white dark:bg-white/[0.03] border <?php echo $isMiddle ? 'border-gold/30 md:-translate-y-4' : 'border-zinc-200 dark:border-white/5 hover:border-gold/30'; ?> transition duration-500 shadow-lg dark:shadow-none group">
                        <div
                            class="w-14 h-14 bg-gold/10 dark:bg-white/5 rounded-2xl flex items-center justify-center text-2xl mb-8 group-hover:scale-110 group-hover:text-gold transition-all duration-500">
                            <?php echo htmlspecialchars($service['icon']); ?>
                        </div>
                        <h3 class="text-xl font-bold mb-4 font-serif text-zinc-900 dark:text-white">
                            <?php echo htmlspecialchars($service['title']); ?>
                        </h3>
                        <p class="text-zinc-600 dark:text-zinc-400 text-sm leading-relaxed mb-8">
                            <?php echo htmlspecialchars($service['description']); ?>
                        </p>
                        <ul class="text-xs text-zinc-500 dark:text-zinc-500 space-y-2 mb-8 uppercase tracking-widest">
                            <?php foreach ($features as $feature): ?>
                                <li>• <?php echo htmlspecialchars(trim($feature)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div
                            class="flex items-center justify-between pt-6 border-t <?php echo $isMiddle ? 'border-gold/20' : 'border-zinc-200 dark:border-white/5'; ?>">
                            <span class="text-gold font-bold"><?php echo htmlspecialchars($service['price']); ?></span>
                            <a href="booking.php?service_id=<?php echo $service['id']; ?>"
                                class="<?php echo $isMiddle ? 'bg-gold-gradient text-black border border-gold/50 shadow-[0_0_15px_rgba(212,175,55,0.3)] transform hover:scale-105' : 'bg-zinc-100 dark:bg-white/5 hover:bg-gold hover:text-black border border-zinc-200 dark:border-white/10 text-zinc-900 dark:text-white'; ?> px-6 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest transition-all duration-300">Book
                                Now</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="py-32 px-6 lg:px-12">
        <div class="max-w-7xl mx-auto mb-16 flex justify-between items-end">
            <div>
                <span class="text-gold font-bold uppercase tracking-widest text-xs">Selected Works</span>
                <h2 class="text-4xl font-serif mt-4">The Collection</h2>
            </div>
            <a href="portfolio.html"
                class="hidden md:block text-zinc-600 dark:text-zinc-400 hover:text-gold dark:hover:text-white transition text-sm uppercase tracking-widest border-b border-transparent hover:border-gold pb-1">View
                All Projects</a>
        </div>

        <div class="columns-1 md:columns-2 lg:columns-3 gap-6 space-y-6">
            <!-- Item 1 -->
            <div class="break-inside-avoid relative group overflow-hidden rounded-2xl cursor-pointer">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80"
                    loading="lazy" class="w-full object-cover group-hover:scale-110 transition duration-700"
                    alt="Portrait Photography">
                <div
                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-500 flex flex-col justify-end p-8">
                    <span
                        class="text-gold text-xs uppercase tracking-widest mb-2 transform translate-y-4 group-hover:translate-y-0 transition duration-500">Portrait</span>
                    <h4
                        class="text-xl font-serif text-white transform translate-y-4 group-hover:translate-y-0 transition duration-500 delay-100">
                        Ethereal Beauty</h4>
                </div>
            </div>
            <!-- Item 2 -->
            <div class="break-inside-avoid relative group overflow-hidden rounded-2xl cursor-pointer">
                <img src="images/slides/slide3.jpg"
                    class="w-full object-cover group-hover:scale-110 transition duration-700" alt="Portfolio 2">
                <div
                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-500 flex flex-col justify-end p-8">
                    <span
                        class="text-gold text-xs uppercase tracking-widest mb-2 transform translate-y-4 group-hover:translate-y-0 transition duration-500">Birthday</span>
                    <h4
                        class="text-xl font-serif text-white transform translate-y-4 group-hover:translate-y-0 transition duration-500 delay-100">
                        Royal Family Union</h4>
                </div>
            </div>
            <!-- Item 3 -->
            <div class="break-inside-avoid relative group overflow-hidden rounded-2xl cursor-pointer">
                <img src="images/brithday.jpg" loading="lazy"
                    class="w-full object-cover group-hover:scale-110 transition duration-700" alt="Product Photography">
                <div
                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-500 flex flex-col justify-end p-8">
                    <span
                        class="text-gold text-xs uppercase tracking-widest mb-2 transform translate-y-4 group-hover:translate-y-0 transition duration-500">Birthday</span>
                    <h4
                        class="text-xl font-serif text-white transform translate-y-4 group-hover:translate-y-0 transition duration-500 delay-100">
                        The Gold Birthday</h4>
                </div>
            </div>
            <!-- Item 4 -->
            <div class="break-inside-avoid relative group overflow-hidden rounded-2xl cursor-pointer">
                <img src="images/slides/slide.jpg" loading="lazy"
                    class="w-full object-cover group-hover:scale-110 transition duration-700" alt="Event Photography">
                <div
                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-500 flex flex-col justify-end p-8">
                    <span
                        class="text-gold text-xs uppercase tracking-widest mb-2 transform translate-y-4 group-hover:translate-y-0 transition duration-500">Funeral</span>
                    <h4
                        class="text-xl font-serif text-white transform translate-y-4 group-hover:translate-y-0 transition duration-500 delay-100">
                        Opening Ceremony</h4>
                </div>
            </div>
            <!-- Item 5 -->
            <div class="break-inside-avoid relative group overflow-hidden rounded-2xl cursor-pointer">
                <img src="https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&q=80"
                    loading="lazy" class="w-full object-cover group-hover:scale-110 transition duration-700"
                    alt="Studio Photography">
                <div
                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-500 flex flex-col justify-end p-8">
                    <span
                        class="text-gold text-xs uppercase tracking-widest mb-2 transform translate-y-4 group-hover:translate-y-0 transition duration-500">Studio</span>
                    <h4
                        class="text-xl font-serif text-white transform translate-y-4 group-hover:translate-y-0 transition duration-500 delay-100">
                        Behind the Lens</h4>
                </div>
            </div>
        </div>

        <div class="mt-12 text-center md:hidden">
            <a href="#" class="text-gold text-sm font-bold uppercase tracking-widest border-b border-gold pb-1">View
                Full Portfolio</a>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-32 px-6 lg:px-12 bg-zinc-100 dark:bg-zinc-900/30">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-gold font-bold uppercase tracking-widest text-xs">The Distinction</span>
                    <h2 class="text-4xl md:text-5xl font-serif mt-4 mb-8 text-zinc-900 dark:text-white">Why Discerning
                        Clients Choose <span class="italic text-gold">Crystal M.M</span></h2>
                    <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed mb-8">We don't just capture moments; we
                        architect legacies.
                        Our studio combines theatrical lighting, cinema-grade technology, and high-fashion editorial
                        techniques.</p>

                    <div class="space-y-8">
                        <div class="flex gap-6">
                            <div
                                class="w-12 h-12 rounded-full border border-gold/20 flex items-center justify-center text-gold shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold mb-2">8K Resolution Standard</h4>
                                <p class="text-sm text-zinc-500">Future-proof deliverables shot on RED and Sony Cinema
                                    Line cameras.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div
                                class="w-12 h-12 rounded-full border border-gold/20 flex items-center justify-center text-gold shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold mb-2">Express Delivery</h4>
                                <p class="text-sm text-zinc-500">Previews within 24 hours. Full galleries delivered in
                                    record time without compromising quality.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div
                                class="w-12 h-12 rounded-full border border-gold/20 flex items-center justify-center text-gold shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold mb-2">Creative Direction</h4>
                                <p class="text-sm text-zinc-500">We assist with styling, location scouting, and concept
                                    development for every shoot.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute inset-0 bg-gold/10 blur-[100px] rounded-full"></div>
                    <img src="images/studio2.jpg"
                        class="relative rounded-[2rem] border border-white/10 shadow-2xl rotate-3 hover:rotate-0 transition duration-700"
                        alt="Studio Quality">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section
        class="py-32 relative bg-fixed bg-center bg-cover bg-no-repeat bg-[url('https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&q=80')]">
        <div class="absolute inset-0 bg-white/90 dark:bg-obsidian/90 backdrop-blur-[2px]"></div>
        <div class="relative z-10">
            <div class="text-center mb-20">
                <span class="text-gold font-bold uppercase tracking-widest text-xs">Testimonials</span>
                <h2 class="text-4xl md:text-5xl font-serif mt-4">Voices of Satisfaction</h2>
            </div>

            <!-- Automated Marquee Wrapper -->
            <div class="overflow-hidden flex relative w-full group/marquee">
                <div class="flex animate-marquee hover:[animation-play-state:paused] whitespace-nowrap py-10">
                    <!-- Original Testimonials -->
                    <div class="flex gap-8 px-4">
                        <!-- Review 1 -->
                        <div
                            class="w-[350px] md:w-[450px] flex-shrink-0 p-8 rounded-3xl bg-white dark:bg-white/[0.03] border border-zinc-200 dark:border-white/5 hover:border-gold/30 transition duration-500 shadow-xl dark:shadow-none whitespace-normal">
                            <div class="flex text-gold mb-6">★★★★★</div>
                            <p class="text-zinc-600 dark:text-zinc-300 italic mb-8 leading-relaxed">"Crystal M.M
                                transformed our wedding into a cinematic masterpiece. The details they captured were
                                simply breathtaking."</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full border border-gold/20 p-0.5">
                                    <div
                                        class="w-full h-full rounded-full bg-zinc-200 dark:bg-zinc-800 bg-[url('images/client3.png')] bg-cover">
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white">Ama Serwaa</h5>
                                    <p class="text-xs text-zinc-500 uppercase tracking-wider">Bride</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 2 -->
                        <div
                            class="w-[350px] md:w-[450px] flex-shrink-0 p-8 rounded-3xl bg-white dark:bg-white/[0.03] border border-zinc-200 dark:border-white/5 hover:border-gold/30 transition duration-500 shadow-xl dark:shadow-none whitespace-normal">
                            <div class="flex text-gold mb-6">★★★★★</div>
                            <p class="text-zinc-600 dark:text-zinc-300 italic mb-8 leading-relaxed">"Professional,
                                punctual, and incredibly talented. The corporate headshots elevated our entire brand
                                image instantly."</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full border border-gold/20 p-0.5">
                                    <div
                                        class="w-full h-full rounded-full bg-zinc-200 dark:bg-zinc-800 bg-[url('images/client1.png')] bg-cover">
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white">Kwame Osei</h5>
                                    <p class="text-xs text-zinc-500 uppercase tracking-wider">CEO, TechStart</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 3 -->
                        <div
                            class="w-[350px] md:w-[450px] flex-shrink-0 p-8 rounded-3xl bg-white dark:bg-white/[0.03] border border-zinc-200 dark:border-white/5 hover:border-gold/30 transition duration-500 shadow-xl dark:shadow-none whitespace-normal">
                            <div class="flex text-gold mb-6">★★★★★</div>
                            <p class="text-zinc-600 dark:text-zinc-300 italic mb-8 leading-relaxed">"The best production
                                team in Ghana, hands down. Their understanding of lighting and composition is
                                world-class."</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full border border-gold/20 p-0.5">
                                    <div
                                        class="w-full h-full rounded-full bg-zinc-200 dark:bg-zinc-800 bg-[url('images/client2.png')] bg-cover">
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white">Baba Ali</h5>
                                    <p class="text-xs text-zinc-500 uppercase tracking-wider">Event Planner</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Duplicated Testimonials for Seamless Loop -->
                    <div class="flex gap-8 px-4" aria-hidden="true">
                        <!-- Review 1 -->
                        <div
                            class="w-[350px] md:w-[450px] flex-shrink-0 p-8 rounded-3xl bg-white dark:bg-white/[0.03] border border-zinc-200 dark:border-white/5 hover:border-gold/30 transition duration-500 shadow-xl dark:shadow-none whitespace-normal">
                            <div class="flex text-gold mb-6">★★★★★</div>
                            <p class="text-zinc-600 dark:text-zinc-300 italic mb-8 leading-relaxed">"Crystal M.M
                                transformed our wedding into a cinematic masterpiece. The details they captured were
                                simply breathtaking."</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full border border-gold/20 p-0.5">
                                    <div
                                        class="w-full h-full rounded-full bg-zinc-200 dark:bg-zinc-800 bg-[url('images/client3.png')] bg-cover">
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white">Ama Serwaa</h5>
                                    <p class="text-xs text-zinc-500 uppercase tracking-wider">Bride</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 2 -->
                        <div
                            class="w-[350px] md:w-[450px] flex-shrink-0 p-8 rounded-3xl bg-white dark:bg-white/[0.03] border border-zinc-200 dark:border-white/5 hover:border-gold/30 transition duration-500 shadow-xl dark:shadow-none whitespace-normal">
                            <div class="flex text-gold mb-6">★★★★★</div>
                            <p class="text-zinc-600 dark:text-zinc-300 italic mb-8 leading-relaxed">"Professional,
                                punctual, and incredibly talented. The corporate headshots elevated our entire brand
                                image instantly."</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full border border-gold/20 p-0.5">
                                    <div
                                        class="w-full h-full rounded-full bg-zinc-200 dark:bg-zinc-800 bg-[url('images/client1.png')] bg-cover">
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white">Kwame Osei</h5>
                                    <p class="text-xs text-zinc-500 uppercase tracking-wider">CEO, TechStart</p>
                                </div>
                            </div>
                        </div>

                        <!-- Review 3 -->
                        <div
                            class="w-[350px] md:w-[450px] flex-shrink-0 p-8 rounded-3xl bg-white dark:bg-white/[0.03] border border-zinc-200 dark:border-white/5 hover:border-gold/30 transition duration-500 shadow-xl dark:shadow-none whitespace-normal">
                            <div class="flex text-gold mb-6">★★★★★</div>
                            <p class="text-zinc-600 dark:text-zinc-300 italic mb-8 leading-relaxed">"The best production
                                team in Ghana, hands down. Their understanding of lighting and composition is
                                world-class."</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full border border-gold/20 p-0.5">
                                    <div
                                        class="w-full h-full rounded-full bg-zinc-200 dark:bg-zinc-800 bg-[url('images/client2.png')] bg-cover">
                                    </div>
                                </div>
                                <div>
                                    <h5 class="font-bold text-sm text-zinc-900 dark:text-white">Baba Ali</h5>
                                    <p class="text-xs text-zinc-500 uppercase tracking-wider">Event Planner</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vignette for fade effect -->
                <div
                    class="absolute inset-y-0 left-0 w-32 bg-gradient-to-r from-zinc-50 dark:from-obsidian to-transparent z-10 pointer-events-none">
                </div>
                <div
                    class="absolute inset-y-0 right-0 w-32 bg-gradient-to-l from-zinc-50 dark:from-obsidian to-transparent z-10 pointer-events-none">
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-32 px-6 lg:px-12 bg-white dark:bg-white/[0.02] border-y border-zinc-200 dark:border-white/5">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-gold font-bold uppercase tracking-widest text-xs">FAQ</span>
                <h2 class="text-4xl font-serif mt-4">Common Questions</h2>
            </div>

            <div x-data="{ active: null }" class="space-y-4">
                <!-- Q1 -->
                <div class="border-b border-zinc-200 dark:border-white/10">
                    <button @click="active = (active === 1 ? null : 1)"
                        class="w-full py-6 flex justify-between items-center text-left hover:text-gold transition group">
                        <span class="font-bold text-lg text-zinc-900 dark:text-white group-hover:text-gold">How long
                            until I receive my photos?</span>
                        <span class="text-2xl text-zinc-900 dark:text-white group-hover:text-gold"
                            x-text="active === 1 ? '-' : '+'"></span>
                    </button>
                    <div x-show="active === 1" x-collapse class="pb-6 text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        We pride ourselves on speed. For standard shoots, you receive a preview within 24 hours and the
                        full edited gallery within 5-7 business days.
                    </div>
                </div>
                <!-- Q2 -->
                <div class="border-b border-zinc-200 dark:border-white/10">
                    <button @click="active = (active === 2 ? null : 2)"
                        class="w-full py-6 flex justify-between items-center text-left hover:text-gold transition group">
                        <span class="font-bold text-lg text-zinc-900 dark:text-white group-hover:text-gold">Do you
                            travel for weddings?</span>
                        <span class="text-2xl text-zinc-900 dark:text-white group-hover:text-gold"
                            x-text="active === 2 ? '-' : '+'"></span>
                    </button>
                    <div x-show="active === 2" x-collapse class="pb-6 text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        Absolutely. We capture love stories all over Ghana and internationally. Travel fees are
                        calculated based on location and accommodation requirements.
                    </div>
                </div>
                <!-- Q3 -->
                <div class="border-b border-zinc-200 dark:border-white/10">
                    <button @click="active = (active === 3 ? null : 3)"
                        class="w-full py-6 flex justify-between items-center text-left hover:text-gold transition group">
                        <span class="font-bold text-lg text-zinc-900 dark:text-white group-hover:text-gold">Do I get the
                            raw files?</span>
                        <span class="text-2xl text-zinc-900 dark:text-white group-hover:text-gold"
                            x-text="active === 3 ? '-' : '+'"></span>
                    </button>
                    <div x-show="active === 3" x-collapse class="pb-6 text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        We do not deliver raw files. Part of hiring Crystal M.M is trusting our signature editing style.
                        You receive high-resolution, professionally graded images.
                    </div>
                </div>
                <!-- Q4 -->
                <div class="border-b border-zinc-200 dark:border-white/10">
                    <button @click="active = (active === 4 ? null : 4)"
                        class="w-full py-6 flex justify-between items-center text-left hover:text-gold transition group">
                        <span class="font-bold text-lg text-zinc-900 dark:text-white group-hover:text-gold">How do I
                            secure a booking?</span>
                        <span class="text-2xl text-zinc-900 dark:text-white group-hover:text-gold"
                            x-text="active === 4 ? '-' : '+'"></span>
                    </button>
                    <div x-show="active === 4" x-collapse class="pb-6 text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        A 30% non-refundable retainer is required to secure your date. You can start the process by
                        clicking the "Book Now" button on our menu.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contacts"
        class="bg-zinc-100 dark:bg-obsidian border-t border-zinc-200 dark:border-white/5 pt-32 pb-12 px-6 lg:px-12 rounded-t-[3rem] relative overflow-hidden">
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-16 mb-24">
                <!-- Branding Column -->
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-3 mb-8">
                        <img src="images/logo.png" alt="Logo" class="w-12 h-12">
                        <div class="text-2xl font-serif text-zinc-900 dark:text-white">CRYSTAL M<span
                                class="text-gold">.</span>M</div>
                    </div>
                    <p class="text-zinc-500 dark:text-zinc-400 text-sm leading-relaxed mb-8 max-w-xs">
                        Crafting ethereal visual narratives through high-fidelity cinematography and photography. Based
                        in Ghana, capturing stories worldwide.
                    </p>
                    <div class="flex gap-4">
                        <a href="#"
                            class="w-8 h-8 rounded-full border border-zinc-200 dark:border-white/10 flex items-center justify-center text-zinc-400 hover:border-gold hover:text-gold transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.069-4.85.069-3.204 0-3.584-.012-4.849-.069-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-8 h-8 rounded-full border border-zinc-200 dark:border-white/10 flex items-center justify-center text-zinc-400 hover:border-gold hover:text-gold transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.377.505 9.377.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-8 h-8 rounded-full border border-zinc-200 dark:border-white/10 flex items-center justify-center text-zinc-400 hover:border-gold hover:text-gold transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-8 h-8 rounded-full border border-zinc-200 dark:border-white/10 flex items-center justify-center text-zinc-400 hover:border-gold hover:text-gold transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932L18.901 1.153zM17.61 20.644h2.039L6.486 3.24H4.298L17.61 20.644z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Navigation Column -->
                <div>
                    <h5 class="font-bold text-zinc-900 dark:text-white mb-8 uppercase tracking-[0.2em] text-[10px]">
                        Studio
                    </h5>
                    <ul class="space-y-4 text-zinc-500 dark:text-zinc-400 text-sm">
                        <li><a href="#about" class="hover:text-gold transition-colors duration-300">Our Story</a></li>
                        <li><a href="#services" class="hover:text-gold transition-colors duration-300">Services</a></li>
                        <li><a href="#portfolio" class="hover:text-gold transition-colors duration-300">Portfolio</a>
                        </li>
                        <li><a href="#faq" class="hover:text-gold transition-colors duration-300">FAQ</a></li>
                    </ul>
                </div>

                <!-- Contact Column -->
                <div>
                    <h5 class="font-bold text-zinc-900 dark:text-white mb-8 uppercase tracking-[0.2em] text-[10px]">
                        Contact
                    </h5>
                    <ul class="space-y-6 text-zinc-500 dark:text-zinc-400 text-sm">
                        <li class="flex items-start gap-4">
                            <span class="text-gold mt-1">📍</span>
                            <span>Kumasi, Ghana<br>
                                <span class="text-[10px] text-zinc-400 uppercase tracking-widest mt-1 block">Available
                                    across Ghana</span></span>
                        </li>
                        <li class="flex items-center gap-4">
                            <span class="text-gold">✉️</span>
                            <a href="mailto:hello@crystalmm.media"
                                class="hover:text-gold transition">hello@crystalmm.media</a>
                        </li>
                        <li class="flex items-center gap-4">
                            <span class="text-gold">📞</span>
                            <a href="tel:+233551234567" class="hover:text-gold transition">+233 55 424 1282</a>
                        </li>
                    </ul>
                </div>

                <!-- Action Column -->
                <div>
                    <h5 class="font-bold text-zinc-900 dark:text-white mb-8 uppercase tracking-[0.2em] text-[10px]">
                        Project
                    </h5>
                    <p class="text-zinc-500 dark:text-zinc-400 text-xs leading-relaxed mb-6">
                        Ready to start your next visual journey? Let's create something extraordinary together.
                    </p>
                    <a href="contact.html"
                        class="inline-block px-8 py-3 bg-gold-gradient text-black font-bold uppercase tracking-widest text-[10px] rounded-full hover:scale-105 transition-all duration-300 shadow-[0_0_15px_rgba(212,175,55,0.2)]">
                        Get in Touch
                    </a>
                </div>
            </div>

            <div
                class="pt-12 border-t border-zinc-200 dark:border-white/5 flex flex-col md:flex-row justify-between items-center gap-6 text-[10px] text-zinc-500 uppercase tracking-widest">
                <p>&copy; 2026 Crystal M.M Studio. All Rights Reserved.</p>
                <div class="flex gap-8">
                    <a href="#" class="hover:text-gold transition">Privacy Policy</a>
                    <a href="#" class="hover:text-gold transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Optional: Custom cursor or smooth scroll logic can go here
    </script>
</body>

</html>