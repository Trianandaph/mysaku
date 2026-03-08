<?php
// Sidebar Navigation Component
function renderSidebarNavigation($current_page = 'dashboard') {
    ?>
    <aside class="hidden lg:flex flex-col w-72 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 p-6">
        <div class="flex items-center gap-3 mb-10">
            <div class="bg-primary text-white p-2 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined">account_balance_wallet</span>
            </div>
            <h1 class="text-xl font-extrabold tracking-tight text-primary">MySaku</h1>
        </div>
        <nav class="space-y-2 flex-1">
            <a class="flex items-center gap-3 px-4 py-3 <?php echo $current_page == 'dashboard' ? 'bg-primary/10 text-primary' : 'text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800'; ?> rounded-lg font-semibold transition-colors" href="dashboard.php">
                <span class="material-symbols-outlined">home</span>
                Beranda
            </a>
            <a class="flex items-center gap-3 px-4 py-3 <?php echo $current_page == 'riwayat' ? 'bg-primary/10 text-primary' : 'text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800'; ?> rounded-lg font-semibold transition-colors" href="riwayat.php">
                <span class="material-symbols-outlined">history</span>
                Riwayat
            </a>
            <a class="flex items-center gap-3 px-4 py-3 <?php echo $current_page == 'catat_transaksi' ? 'bg-primary/10 text-primary' : 'text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800'; ?> rounded-lg font-semibold transition-colors" href="catat_transaksi.php">
                <span class="material-symbols-outlined">add_circle</span>
                Catat Transaksi
            </a>
            <a class="flex items-center gap-3 px-4 py-3 <?php echo $current_page == 'analytics' ? 'bg-primary/10 text-primary' : 'text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800'; ?> rounded-lg font-semibold transition-colors" href="analytics.php">
                <span class="material-symbols-outlined">analytics</span>
                Laporan
            </a>
            <a class="flex items-center gap-3 px-4 py-3 <?php echo $current_page == 'budget' ? 'bg-primary/10 text-primary' : 'text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800'; ?> rounded-lg font-semibold transition-colors" href="budget.php">
                <span class="material-symbols-outlined">savings</span>
                Batas &amp; Reminder
            </a>
            <a class="flex items-center gap-3 px-4 py-3 <?php echo $current_page == 'profile' ? 'bg-primary/10 text-primary' : 'text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800'; ?> rounded-lg font-semibold transition-colors" href="profile.php">
                <span class="material-symbols-outlined">person</span>
                Profil
            </a>
        </nav>
        <div class="mt-auto p-4 bg-primary/5 rounded-xl">
            <p class="text-xs font-bold text-primary uppercase tracking-wider mb-2">Tips Hemat</p>
            <p class="text-sm text-slate-600 dark:text-slate-400">Bawa botol minum sendiri bisa hemat Rp 5.000 hari ini!</p>
        </div>
    </aside>
    <?php
}

// Top Navigation Bar Component (for mobile)
function renderTopNavbar() {
    global $user;
    ?>
    <header class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 px-6 py-4 flex items-center justify-between">
        <h2 class="text-lg font-extrabold tracking-tight text-primary md:hidden">MySaku</h2>
        <h2 class="text-lg font-extrabold tracking-tight text-primary hidden md:block">MySaku</h2>
        <div class="flex-1"></div>
        <div class="flex items-center gap-4">
            <?php require_once 'user_menu.php'; renderUserMenu(); ?>
        </div>
    </header>
    <?php
}

// Bottom Mobile Navigation Component
function renderMobileNavigation($current_page = 'dashboard') {
    ?>
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 px-6 py-3 flex justify-between items-center z-50">
        <a href="dashboard.php" class="flex flex-col items-center gap-1 transition-colors <?php echo $current_page == 'dashboard' ? 'text-primary' : 'text-slate-400'; ?>">
            <span class="material-symbols-outlined <?php echo $current_page == 'dashboard' ? 'text-xl font-bold' : ''; ?>">home</span>
            <span class="text-[10px] font-bold">Home</span>
        </a>
        <a href="riwayat.php" class="flex flex-col items-center gap-1 transition-colors <?php echo $current_page == 'riwayat' ? 'text-primary' : 'text-slate-400'; ?>">
            <span class="material-symbols-outlined <?php echo $current_page == 'riwayat' ? 'text-xl font-bold' : ''; ?>">receipt_long</span>
            <span class="text-[10px] font-bold">Riwayat</span>
        </a>
        <a href="catat_transaksi.php" class="flex size-12 items-center justify-center rounded-full bg-primary text-white -mt-10 shadow-lg shadow-primary/40 border-4 border-background-light dark:border-background-dark hover:bg-primary/90 transition-colors">
            <span class="material-symbols-outlined">add</span>
        </a>
        <a href="analytics.php" class="flex flex-col items-center gap-1 transition-colors <?php echo $current_page == 'analytics' ? 'text-primary' : 'text-slate-400'; ?>">
            <span class="material-symbols-outlined <?php echo $current_page == 'analytics' ? 'text-xl font-bold' : ''; ?>">analytics</span>
            <span class="text-[10px] font-bold">Analitik</span>
        </a>
        <a href="profile.php" class="flex flex-col items-center gap-1 transition-colors <?php echo $current_page == 'profile' ? 'text-primary' : 'text-slate-400'; ?>">
            <span class="material-symbols-outlined <?php echo $current_page == 'profile' ? 'text-xl font-bold' : ''; ?>">person</span>
            <span class="text-[10px] font-bold">Profil</span>
        </a>
    </div>
    <?php
}
