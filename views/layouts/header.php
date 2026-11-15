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
        /* Standarisasi scrollbar & seleksi teks */
        ::selection {
            background-color: #2563eb;
            color: #ffffff;
        }
        /* Custom subtle scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-700 font-sans min-h-screen flex flex-col antialiased">
