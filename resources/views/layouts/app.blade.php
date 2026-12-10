<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#FFB800">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Carakita">
    <link rel="manifest" href="/manifest.json">
    <title>{{ $title ?? 'Coffee Carakita - Sistem Presensi Karyawan' }}</title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Patrick Hand / Caveat for typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Patrick+Hand&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            orange: '#F99C19',
                            'orange-dark': '#E28608',
                            yellow: '#FFB800',
                            gold: '#FFA000',
                            dark: '#1A1815'
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        hand: ['"Patrick Hand"', '"Caveat"', 'cursive'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0f1015;
            -webkit-tap-highlight-color: transparent;
        }
        .brand-gradient {
            background-color: #F99C19 !important;
        }
        .welcome-gradient {
            background: linear-gradient(180deg, #F99C19 0%, #F99C19 35%, #FDE2BD 65%, #FFFFFF 90%) !important;
        }
        /* Hide scrollbars */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen text-neutral-900 antialiased flex justify-center items-center sm:py-4">

    <!-- Mobile Application Container: 100% full screen on smartphone, centered app container on desktop -->
    <div class="w-full sm:max-w-[414px] min-h-screen sm:min-h-[820px] sm:h-[92vh] {{ $containerBg ?? 'brand-gradient' }} sm:rounded-[36px] overflow-hidden flex flex-col shadow-2xl relative">
        
        <!-- Application View Body (Clean without fake status bar or home indicator) -->
        <main class="flex-1 flex flex-col overflow-y-auto no-scrollbar relative bg-transparent">
            @yield('content')
        </main>

    </div>

    @stack('scripts')
</body>
</html>
