<?php
/**
 * Shared Admin Header
 * @param string $current_page The ID of the current page for navigation highlighting
 */
$current_page = $current_page ?? '';
?>
<!-- Header / Navigation -->
<header class="glass-header sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-5 flex justify-between items-center">
        <div class="flex items-center gap-4">
            <a href="index.php" class="flex items-center gap-2 group">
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
                <a href="index.php" class="text-[10px] font-bold uppercase tracking-widest <?php echo $current_page === 'services' ? 'text-gold' : 'text-zinc-500 hover:text-gold'; ?> transition-colors">Services</a>
                <a href="bookings.php" class="text-[10px] font-bold uppercase tracking-widest <?php echo $current_page === 'bookings' ? 'text-gold' : 'text-zinc-500 hover:text-gold'; ?> transition-colors">Bookings</a>
            </nav>

            <a href="../index.php" target="_blank"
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
