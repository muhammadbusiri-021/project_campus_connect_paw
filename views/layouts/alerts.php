<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - FLASH ALERT NOTIFICATION COMPONENT (AUTO-DISMISS POPUP TOAST)
 * ============================================================================
 * Menampilkan pesan feedback aksi pengguna (success, danger, warning, info)
 * sebagai floating toast popup modern dengan auto-dismiss 2.5 detik,
 * progress bar hitung mundur, dan animasi fade-out halus tanpa perlu diklik manual.
 */

$flash = Security::getFlash();

if ($flash):
    $type = $flash['type'] ?? 'info';
    $message = $flash['message'] ?? '';

    // Pemetaan konfigurasi style alert berbasis semantic color palette
    $config = match ($type) {
        'success' => [
            'card'    => 'bg-emerald-900/95 border-emerald-500/40 text-white shadow-emerald-950/20',
            'bar'     => 'bg-emerald-400',
            'icon'    => 'fa-solid fa-circle-check text-emerald-400',
            'title'   => 'Berhasil',
            'close'   => 'text-emerald-300 hover:text-white',
        ],
        'danger', 'error' => [
            'card'    => 'bg-rose-900/95 border-rose-500/40 text-white shadow-rose-950/20',
            'bar'     => 'bg-rose-400',
            'icon'    => 'fa-solid fa-circle-xmark text-rose-400',
            'title'   => 'Perhatian / Terjadi Kesalahan',
            'close'   => 'text-rose-300 hover:text-white',
        ],
        'warning' => [
            'card'    => 'bg-amber-900/95 border-amber-500/40 text-white shadow-amber-950/20',
            'bar'     => 'bg-amber-400',
            'icon'    => 'fa-solid fa-triangle-exclamation text-amber-400',
            'title'   => 'Peringatan',
            'close'   => 'text-amber-300 hover:text-white',
        ],
        default => [
            'card'    => 'bg-slate-900/95 border-slate-600/40 text-white shadow-slate-950/20',
            'bar'     => 'bg-sky-400',
            'icon'    => 'fa-solid fa-circle-info text-sky-400',
            'title'   => 'Informasi',
            'close'   => 'text-slate-400 hover:text-white',
        ],
    };
?>
<!-- Container Floating Popup Toast -->
<div id="flash-toast-wrapper" 
     class="fixed top-20 right-4 sm:right-6 z-[9999] max-w-sm w-[calc(100vw-2rem)] sm:w-auto transition-all duration-300 transform translate-y-0 opacity-100">
    <div id="flash-alert-box" 
         class="relative flex items-start gap-3 p-4 rounded-xl border <?= $config['card'] ?> backdrop-blur-md shadow-xl overflow-hidden" 
         role="alert">
        <div class="flex-shrink-0 mt-0.5">
            <i class="<?= $config['icon'] ?> text-lg"></i>
        </div>
        <div class="flex-1 pr-2">
            <span class="text-xs font-bold block mb-0.5 tracking-wide"><?= Security::e($config['title']) ?></span>
            <div class="text-xs leading-relaxed text-slate-200"><?= Security::e($message) ?></div>
        </div>
        <button type="button" 
                onclick="dismissFlashToast()" 
                class="flex-shrink-0 inline-flex rounded-lg p-1 transition <?= $config['close'] ?>"
                aria-label="Tutup notifikasi">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
        <!-- Bar Indikator Auto-Dismiss (2.5 Detik) -->
        <div id="flash-timer-bar" 
             class="absolute bottom-0 left-0 h-1 <?= $config['bar'] ?> transition-all duration-[2500ms] ease-linear w-full"></div>
    </div>
</div>

<script>
(function() {
    function dismissFlashToast() {
        const wrapper = document.getElementById('flash-toast-wrapper');
        if (!wrapper) return;
        wrapper.classList.remove('translate-y-0', 'opacity-100');
        wrapper.classList.add('-translate-y-4', 'opacity-0', 'pointer-events-none');
        setTimeout(function() {
            if (wrapper && wrapper.parentNode) {
                wrapper.parentNode.removeChild(wrapper);
            }
        }, 300);
    }
    window.dismissFlashToast = dismissFlashToast;

    // Picu penyusutan bar durasi segera setelah dimuat
    setTimeout(function() {
        const bar = document.getElementById('flash-timer-bar');
        if (bar) {
            bar.style.width = '0%';
        }
    }, 50);

    // Auto-dismiss otomatis dalam 2.5 detik (2500ms)
    setTimeout(dismissFlashToast, 2500);
})();
</script>
<?php endif; ?>
