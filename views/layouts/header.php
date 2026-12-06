<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CAMPUS CONNECT - MASTER LAYOUT HEADER
 * ============================================================================
 * Menyediakan kerangka HTML5 standar enterprise dengan Tailwind CSS CDN,
 * FontAwesome 6 Free CDN, dan Tipografi Plus Jakarta Sans.
 */

$pageTitle = $pageTitle ?? 'Portal Terpadu Mahasiswa & Akademik';
?>
<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <title><?= Security::e($pageTitle) ?> | <?= Security::e(APP_NAME) ?></title>
    <meta name="description" content="<?= Security::e(APP_TAGLINE) ?>">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/img/logo_campus_connect.png">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 Free (Monochromatic Iconography - No Visual Emojis) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Tailwind CSS CDN dengan Konfigurasi Sistem -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        dicoding: {
                            dark: '#2d3e50',
                            navy: '#1e293b',
                            blue: '#0056b3',
                            accent: '#2563eb',
                            surface: '#f8fafc',
                        },
                        brand: {
                            50:  '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb', // Brand Primary Blue
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* ====================================================================
         * HYBRID DESIGN SYSTEM: DICODING (#2d3e50) + GITHUB PRIMER BORDERS
         * ==================================================================== */
        :root {
            --gh-canvas-default: #ffffff;
            --gh-canvas-subtle: #f6f8fa;
            --gh-border-default: #d0d7de;
            --gh-border-muted: #d8dee4;
            --gh-border-hover: #8c959f;
            --gh-shadow-resting: 0 1px 0 rgba(31, 35, 40, 0.04);
            --gh-shadow-hover: 0 3px 8px rgba(31, 35, 40, 0.08);
        }

        /* Kanvas Netral Khas GitHub agar Kartu Berbingkai Tampil Tajam */
        html body.bg-slate-50 {
            background-color: var(--gh-canvas-subtle);
            color: #1f2328;
        }

        /* Border Struktural Tajam 1px Khas GitHub Primer */
        body .border-slate-200,
        body .border-slate-200\/80 {
            border-color: var(--gh-border-default);
        }

        body .border-slate-300 {
            border-color: var(--gh-border-default);
        }

        body .border-slate-100,
        body .divide-slate-100 > :not([hidden]) ~ :not([hidden]) {
            border-color: var(--gh-border-muted);
        }

        /* Kartu Putih Berbingkai (Hybrid Dicoding Layout + GitHub Primer Box) */
        body .bg-white.rounded-xl.border,
        body .bg-white.rounded-2xl.border,
        body .bg-white.rounded-lg.border {
            border-color: var(--gh-border-default);
            border-radius: 8px;
            box-shadow: var(--gh-shadow-resting);
        }

        body .bg-white.border.transition:hover,
        body .bg-white.border.hover\:shadow-md:hover,
        body .bg-white.border.hover\:border-slate-300:hover {
            border-color: var(--gh-border-hover);
            box-shadow: var(--gh-shadow-hover);
        }

        /* Header Strip Kartu & Tabel Khas GitHub Box Header (#f6f8fa) */
        body .bg-white.overflow-hidden > .border-b:first-child,
        body .bg-white.overflow-hidden > div:first-child > .border-b:first-child,
        body table thead {
            background-color: var(--gh-canvas-subtle);
            border-bottom-color: var(--gh-border-default);
        }

        /* Tombol Sekunder & Input Form Bergaya GitHub Primer */
        body a.bg-white.border,
        body button.bg-white.border {
            background-color: var(--gh-canvas-subtle);
            border-color: var(--gh-border-default);
            color: #24292f;
            box-shadow: var(--gh-shadow-resting);
        }

        body a.bg-white.border:hover,
        body button.bg-white.border:hover {
            background-color: #f3f4f6;
            border-color: var(--gh-border-hover);
        }

        body input:not([type="checkbox"]):not([type="radio"]),
        body select,
        body textarea {
            border-color: var(--gh-border-default);
            border-radius: 6px;
        }

        /* Standarisasi scrollbar & seleksi teks */
        ::selection {
            background-color: #2d3e50;
            color: #ffffff;
        }
        /* Custom subtle scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f6f8fa;
        }
        ::-webkit-scrollbar-thumb {
            background: #d0d7de;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #afb8c1;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-700 font-sans min-h-screen flex flex-col antialiased">
