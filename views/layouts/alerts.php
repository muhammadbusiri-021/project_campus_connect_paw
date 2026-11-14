<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - FLASH ALERT NOTIFICATION COMPONENT
 * ============================================================================
 * Menampilkan pesan feedback aksi pengguna (success, danger, warning, info)
 * dengan styling Tailwind CSS dan ikon monokromatik FontAwesome 6 (tanpa emoji).
 */

$flash = Security::getFlash();

if ($flash):
    $type = $flash['type'] ?? 'info';
    $message = $flash['message'] ?? '';

    // Pemetaan konfigurasi style alert berbasis semantic color palette
    $config = match ($type) {
        'success' => [
            'wrapper' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
            'icon'    => 'fa-solid fa-circle-check text-emerald-600',
            'title'   => 'Berhasil',
            'close'   => 'text-emerald-600 hover:text-emerald-800 focus:ring-emerald-400',
        ],
        'danger', 'error' => [
            'wrapper' => 'bg-rose-50 border-rose-200 text-rose-800',
            'icon'    => 'fa-solid fa-circle-xmark text-rose-600',
            'title'   => 'Perhatian / Terjadi Kesalahan',
            'close'   => 'text-rose-600 hover:text-rose-800 focus:ring-rose-400',
        ],
        'warning' => [
            'wrapper' => 'bg-amber-50 border-amber-200 text-amber-800',
            'icon'    => 'fa-solid fa-triangle-exclamation text-amber-600',
            'title'   => 'Peringatan',
            'close'   => 'text-amber-600 hover:text-amber-800 focus:ring-amber-400',
        ],
        default => [
            'wrapper' => 'bg-sky-50 border-sky-200 text-sky-800',
            'icon'    => 'fa-solid fa-circle-info text-sky-600',
            'title'   => 'Informasi',
            'close'   => 'text-sky-600 hover:text-sky-800 focus:ring-sky-400',
        ],
    };
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div id="flash-alert-box" class="flex items-start gap-3 p-4 rounded-xl border <?= $config['wrapper'] ?> shadow-sm transition-all duration-300" role="alert">
        <div class="flex-shrink-0 mt-0.5">
            <i class="<?= $config['icon'] ?> text-lg"></i>
        </div>
        <div class="flex-1 text-sm">
            <span class="font-semibold block mb-0.5"><?= Security::e($config['title']) ?></span>
            <div class="leading-relaxed"><?= Security::e($message) ?></div>
        </div>
        <button type="button" 
                onclick="document.getElementById('flash-alert-box').remove()" 
                class="flex-shrink-0 inline-flex rounded-lg p-1.5 focus:ring-2 <?= $config['close'] ?> transition"
                aria-label="Tutup notifikasi">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>
    </div>
</div>
<?php endif; ?>
