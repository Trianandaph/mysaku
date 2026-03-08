<?php
// User Profile Dropdown Menu Component
function renderUserMenu() {
    global $user;
    ?>
    <div class="relative group">
        <button class="flex items-center gap-3 hover:opacity-75 transition-opacity">
            <div class="h-10 w-10 rounded-full bg-primary/10 border-2 border-primary/20 overflow-hidden">
                <span class="flex items-center justify-center h-full font-bold text-primary"><?php echo strtoupper(substr($user['nama'], 0, 1)); ?></span>
            </div>
            <div class="hidden md:flex items-center gap-2">
                <span class="text-sm font-semibold text-slate-600 dark:text-slate-300"><?php echo htmlspecialchars($user['nama']); ?></span>
                <span class="material-symbols-outlined text-slate-400 text-sm">expand_more</span>
            </div>
        </button>
        <!-- Dropdown Menu -->
        <div class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-800 rounded-lg shadow-lg border border-slate-200 dark:border-slate-700 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
            <!-- User Info -->
            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-700">
                <p class="text-sm font-bold text-slate-900 dark:text-slate-100"><?php echo htmlspecialchars($user['nama']); ?></p>
                <p class="text-xs text-slate-500 dark:text-slate-400"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <!-- Menu Items -->
            <a href="profile.php" class="flex items-center gap-3 px-4 py-3 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700">
                <span class="material-symbols-outlined text-sm">person</span>
                <span class="text-sm font-medium">Profil</span>
            </a>
            <a href="budget.php" class="flex items-center gap-3 px-4 py-3 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700">
                <span class="material-symbols-outlined text-sm">settings</span>
                <span class="text-sm font-medium">Pengaturan</span>
            </a>
            <hr class="border-slate-200 dark:border-slate-700">
            <a href="logout.php" class="flex items-center gap-3 px-4 py-3 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                <span class="material-symbols-outlined text-sm">logout</span>
                <span class="text-sm font-medium">Logout</span>
            </a>
        </div>
    </div>
    <?php
}
