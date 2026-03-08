<?php
// Input Rupiah Component
function renderRupiahInput($name = 'nominal', $id = 'nominal', $label = 'Nominal', $required = true) {
    $required_attr = $required ? 'required' : '';
    ?>
    <div class="space-y-3">
        <label class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider"><?php echo $label; ?></label>
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                <span class="text-2xl font-bold text-slate-400">Rp</span>
            </div>
            <input 
                name="<?php echo $name; ?>" 
                id="<?php echo $id; ?>" 
                class="w-full pl-16 pr-5 py-5 bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-3xl font-bold focus:ring-4 focus:ring-primary/20 text-slate-900 dark:text-white placeholder:text-slate-300 transition-all outline-none rupiah-input" 
                placeholder="0" 
                type="text"
                <?php echo $required_attr; ?>
            />
        </div>
    </div>

    <script>
    // Format rupiah pada input dengan id <?php echo $id; ?>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('<?php echo $id; ?>');
        
        if (input) {
            // Format saat user mengetik
            input.addEventListener('keyup', function() {
                let value = this.value.replace(/\D/g, ''); // Hapus semua karakter non-digit
                
                if (value === '') {
                    this.value = '';
                } else {
                    // Format dengan pemisah ribuan
                    this.value = new Intl.NumberFormat('id-ID').format(value);
                }
            });

            // Prevent non-numeric input (except for navigation keys)
            input.addEventListener('keypress', function(e) {
                const char = String.fromCharCode(e.which);
                if (!/[0-9]/.test(char)) {
                    e.preventDefault();
                }
            });
        }
    });
    </script>
    <?php
}
