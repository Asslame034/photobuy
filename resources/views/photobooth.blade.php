<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Photobuy - Trading Card & Photo Strip Studio</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        booth: {
                            50: '#fdf4ff',
                            100: '#fae8ff',
                            500: '#d946ef',
                            600: '#c026d3',
                            700: '#a21caf',
                            900: '#701a75',
                        }
                    },
                    keyframes: {
                        pingScale: {
                            '0%': { transform: 'scale(0.5)', opacity: '0' },
                            '50%': { transform: 'scale(1.2)', opacity: '1' },
                            '100%': { transform: 'scale(1)', opacity: '0.9' }
                        },
                        flashFade: {
                            '0%': { opacity: '0.98' },
                            '100%': { opacity: '0' }
                        },
                        vhsFlicker: {
                            '0%, 100%': { opacity: '0.95' },
                            '50%': { opacity: '0.85' }
                        }
                    },
                    animation: {
                        'countdown-pop': 'pingScale 0.6s cubic-bezier(0, 0, 0.2, 1) forwards',
                        'flash': 'flashFade 0.4s ease-out forwards',
                        'vhs-flicker': 'vhsFlicker 0.15s infinite'
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700;800&family=Rye&display=swap" rel="stylesheet">

    <!-- MediaPipe Selfie Segmentation (Client-side AI Background Removal) -->
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/selfie_segmentation/selfie_segmentation.js" crossorigin="anonymous"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }
        .font-western {
            font-family: 'Rye', serif;
        }

        /* Mode cermin kamera (mirror) */
        .video-mirrored {
            transform: scaleX(-1);
        }

        /* Scanlines untuk Horror VHS */
        .vhs-scanlines {
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.4) 50%), 
                        linear-gradient(90deg, rgba(255, 0, 0, 0.05), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.05));
            background-size: 100% 4px, 6px 100%;
        }

        /* Night vision circular vignette */
        .night-vision-vig {
            background: radial-gradient(circle, transparent 40%, rgba(0, 35, 5, 0.75) 90%);
        }

        /* Fisheye / Smile visual guide ring */
        .fisheye-ring {
            background: radial-gradient(circle at 50% 68%, transparent 30%, rgba(20, 0, 0, 0.3) 70%, rgba(0, 0, 0, 0.6) 100%);
        }

        /* Big head lens visual guide */
        .bighead-ring {
            background: radial-gradient(circle at 50% 38%, transparent 35%, rgba(0, 0, 0, 0.35) 80%, rgba(0, 0, 0, 0.6) 100%);
        }

        /* Custom scrollbar */
        .custom-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.6);
            border-radius: 9999px;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: rgba(217, 70, 239, 0.4);
            border-radius: 9999px;
        }
        .custom-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(217, 70, 239, 0.7);
        }
    </style>
<style>
  body {
    background-color: #090c10 !important;
    background-image:
      radial-gradient(rgba(163, 230, 53, 0.14) 1px, transparent 1px),
      radial-gradient(rgba(34, 211, 238, 0.08) 1px, transparent 1px) !important;
    background-size: 28px 28px !important;
    background-position: 0 0, 14px 14px !important;
  }
  .arcade-card {
    border: 2px solid rgba(163, 230, 53, 0.35) !important;
    box-shadow: 6px 6px 0px rgba(163, 230, 53, 0.25) !important;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease !important;
  }
  .arcade-card:hover {
    transform: translate(-3px, -3px) !important;
    border-color: #a3e635 !important;
    box-shadow: 9px 9px 0px #a3e635 !important;
  }
  .arcade-cta {
    color: #090c10 !important;
    font-weight: 800 !important;
    border: 2px solid #ecfccb !important;
    box-shadow: 5px 5px 0px #22d3ee !important;
    transition: transform 0.15s ease, box-shadow 0.15s ease !important;
  }
  .arcade-cta:hover {
    transform: translate(-2px, -2px) !important;
    box-shadow: 8px 8px 0px #22d3ee !important;
  }
  @keyframes floatBadge {
    0%, 100% { transform: translateY(0px) rotate(-2deg); }
    50% { transform: translateY(-6px) rotate(2deg); }
  }
  .float-hero-icon { animation: floatBadge 3.2s ease-in-out infinite; }

  #studioShutterOverlay {
    position: fixed; inset: 0; z-index: 99999; pointer-events: none;
    display: flex; flex-direction: column; overflow: hidden;
  }
  .shutter-blade-top, .shutter-blade-bottom {
    width: 100%; height: 50%; background: #090c10;
    transition: transform 0.28s cubic-bezier(0.77, 0, 0.175, 1);
  }
  .shutter-blade-top { transform: translateY(-102%); border-bottom: 3px solid #a3e635; }
  .shutter-blade-bottom { transform: translateY(102%); border-top: 3px solid #22d3ee; }
  #studioShutterOverlay.closed .shutter-blade-top,
  #studioShutterOverlay.closed .shutter-blade-bottom { transform: translateY(0%); }

  #studioFlashLayer {
    position: fixed; inset: 0; background: #ffffff; opacity: 0;
    z-index: 100000; pointer-events: none; transition: opacity 0.28s ease-out;
  }
  #studioFlashLayer.flash { opacity: 0.9; transition: none; }
</style>
<style>
  /* Latar belakang cerah Warm Cream dengan pola grid buku tulis / studio */
  html, body {
    background-color: #FFFDF7 !important;
    background-image:
      linear-gradient(to right, rgba(56, 189, 248, 0.14) 1px, transparent 1px),
      linear-gradient(to bottom, rgba(56, 189, 248, 0.14) 1px, transparent 1px) !important;
    background-size: 32px 32px !important;
    color: #0F172A !important;
  }

  /* Timpa paksa semua inline background gradient bawaan yang masih bernuansa oranye/pink/ungu */
  [style*="linear-gradient"] {
    background-image: linear-gradient(135deg, #38BDF8 0%, #34D399 50%, #FACC15 100%) !important;
  }

  /* Judul teks gradasi cerah (Sky Blue -> Emerald -> Amber) */
  h1 span, .bg-clip-text {
    background-image: linear-gradient(90deg, #0284C7 0%, #059669 55%, #D97706 100%) !important;
    -webkit-background-clip: text !important;
    color: transparent !important;
  }

  /* Kartu Mode 1 & Mode 2 cerah bergaya Pop-Art Card */
  .arcade-card {
    background: #FFFFFF !important;
    color: #0F172A !important;
    border: 2.5px solid #0F172A !important;
    border-radius: 18px !important;
    box-shadow: 6px 6px 0px #38BDF8 !important;
    transition: transform 0.18s ease, box-shadow 0.18s ease !important;
  }
  .arcade-card:hover {
    transform: translate(-3px, -3px) !important;
    box-shadow: 9px 9px 0px #FACC15 !important;
  }
  .arcade-card p, .arcade-card span {
    color: #334155 !important;
  }
  .arcade-card h2, .arcade-card h3 {
    color: #0F172A !important;
  }

  /* Tombol Utama cerah (Kuning Pop + Bayangan Hitam Tegas) */
  .arcade-cta {
    background: #FACC15 !important;
    background-image: none !important;
    color: #0F172A !important;
    font-weight: 800 !important;
    border: 2.5px solid #0F172A !important;
    box-shadow: 5px 5px 0px #0F172A !important;
    transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease !important;
  }
  .arcade-cta:hover {
    background: #FDE047 !important;
    transform: translate(-2px, -2px) !important;
    box-shadow: 8px 8px 0px #0284C7 !important;
  }
  .arcade-cta:active {
    transform: translate(3px, 3px) !important;
    box-shadow: 1px 1px 0px #0F172A !important;
  }

  @keyframes floatBadge {
    0%, 100% { transform: translateY(0px) rotate(-3deg); }
    50% { transform: translateY(-7px) rotate(3deg); }
  }
  .float-hero-icon {
    animation: floatBadge 3s ease-in-out infinite;
    border: 2.5px solid #0F172A !important;
    box-shadow: 4px 4px 0px #0F172A !important;
  }

  /* Overlay Shutter & Flash Studio */
  #studioShutterOverlay {
    position: fixed; inset: 0; z-index: 99999; pointer-events: none;
    display: flex; flex-direction: column; overflow: hidden;
  }
  .shutter-blade-top, .shutter-blade-bottom {
    width: 100%; height: 50%; background: #0F172A;
    transition: transform 0.28s cubic-bezier(0.77, 0, 0.175, 1);
  }
  .shutter-blade-top { transform: translateY(-102%); border-bottom: 4px solid #FACC15; }
  .shutter-blade-bottom { transform: translateY(102%); border-top: 4px solid #38BDF8; }
  #studioShutterOverlay.closed .shutter-blade-top,
  #studioShutterOverlay.closed .shutter-blade-bottom { transform: translateY(0%); }

  #studioFlashLayer {
    position: fixed; inset: 0; background: #FFFFFF; opacity: 0;
    z-index: 100000; pointer-events: none; transition: opacity 0.28s ease-out;
  }
  #studioFlashLayer.flash { opacity: 0.92; transition: none; }
</style>
</head>
<body class="bg-[#FFFDF7] text-slate-900 min-h-screen antialiased flex flex-col justify-between selection:bg-fuchsia-500 selection:text-slate-900">

    <!-- LANDING SCREEN / TAMPILAN AWAL -->
    <section id="landingScreen" class="fixed inset-0 z-50 bg-[#FFFDF7] flex flex-col items-center justify-center px-4 overflow-y-auto transition-opacity duration-500">
        <!-- Efek Glow Background -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-fuchsia-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[350px] h-[350px] bg-amber-500/15 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="relative z-10 max-w-3xl w-full text-center space-y-8 py-10">
            <!-- Badge & Logo -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FFFDF7]/90 border border-slate-800 text-xs font-semibold text-sky-600 shadow-lg">
                <span>⚡</span>
                <span>NEXT-GEN WEB PHOTOBOOTH STUDIO</span>
            </div>

            <div class="space-y-4">
                <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-tr from-amber-500 via-fuchsia-600 to-indigo-600 flex items-center justify-center shadow-2xl shadow-fuchsia-500/30">
                    <span class="text-3xl">📸</span>
                </div>
                <h1 class="text-4xl sm:text-6xl font-black tracking-tight text-slate-900">
                    Photobuy <span class="bg-gradient-to-r from-amber-400 via-fuchsia-400 to-indigo-400 bg-clip-text text-transparent">Studio Pro</span>
                </h1>
                <p class="text-slate-600 text-sm sm:text-base max-w-xl mx-auto leading-relaxed">
                    Bikin kartu koleksi parodi (<strong class="text-slate-900">PokéBuy, Yu-Gi-Buy!, BuyUltimate FUT</strong>) atau <strong class="text-slate-900">4-Pose Photo Strip</strong> lengkap dengan 10 filter pixel live & stiker interaktif langsung dari browser.
                </p>
            </div>

            <!-- Pilihan Mode Masuk -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-2xl mx-auto text-left">
                <button type="button" onclick="enterStudio('tcg')" class="group relative p-5 rounded-2xl bg-[#FFFDF7]/80 hover:bg-[#FFFDF7] border border-slate-800 hover:border-amber-500/60 transition-all duration-200 shadow-xl hover:-translate-y-1">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-2xl">🃏</span>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-500/15 text-sky-600 border border-amber-500/30">POPULER</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-amber-300 transition-colors">Mode 1: TCG Parody Card</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Ubah fotomu jadi kartu PokéBuy, Yu-Gi-Buy!, atau BuyUltimate dengan hapus background otomatis.</p>
                </button>

                <button type="button" onclick="enterStudio('strip')" class="group relative p-5 rounded-2xl bg-[#FFFDF7]/80 hover:bg-[#FFFDF7] border border-slate-800 hover:border-fuchsia-500/60 transition-all duration-200 shadow-xl hover:-translate-y-1">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-2xl">🎞️</span>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-fuchsia-500/15 text-fuchsia-400 border border-fuchsia-500/30">4 POSE</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-fuchsia-300 transition-colors">Mode 2: 4-Pose Photo Strip</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Foto beruntun 4 gaya dengan countdown, pilih warna frame, dan tempel stiker lucu bebas rotasi.</p>
                </button>
            </div>

            <!-- Tombol Utama -->
            <div class="pt-2">
                <button type="button" onclick="enterStudio('tcg')" class="px-8 py-4 rounded-xl bg-gradient-to-r from-amber-500 via-fuchsia-600 to-indigo-600 hover:opacity-95 text-slate-900 font-extrabold text-sm sm:text-base tracking-wide shadow-xl shadow-fuchsia-600/25 transition-all active:scale-95">
                    🚀 Buka Studio & Mulai Jepret
                </button>
                <p class="text-[11px] text-slate-500 mt-3">100% Gratis • Tanpa Watermark Mengganggu • Langsung Download HD</p>
            </div>
        </div>
    </section>

    <script>
        function enterStudio(mode) {
            const landing = document.getElementById('landingScreen');
            if (landing) {
                landing.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => landing.classList.add('hidden'), 450);
            }
            // Otomatis klik tab mode yang dipilih di dalam studio
            if (mode === 'strip') {
                const stripBtn = document.querySelector('[data-mode="strip"], #tabStripMode, button[onclick*="strip"]');
                if (stripBtn) stripBtn.click();
            } else {
                const tcgBtn = document.querySelector('[data-mode="tcg"], #tabTcgMode, button[onclick*="tcg"]');
                if (tcgBtn) tcgBtn.click();
            }
        }
        function backToLanding() {
            const landing = document.getElementById('landingScreen');
            if (landing) {
                landing.classList.remove('hidden');
                requestAnimationFrame(() => {
                    landing.classList.remove('opacity-0', 'pointer-events-none');
                });
            }
        }
    </script>

    <!-- Header & Navigation -->
    <header class="border-b border-slate-800/80 bg-[#FFFDF7]/60 backdrop-blur-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 via-fuchsia-600 to-indigo-600 flex items-center justify-center shadow-lg shadow-fuchsia-500/25">
                    <svg class="w-5 h-5 text-slate-900" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-slate-900 flex items-center gap-2">
                        Photobuy <span class="text-xs px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 font-semibold border border-amber-500/30">Studio Pro v3</span>
                    </h1>
                    <p class="text-xs text-slate-600">Snap, Collect &amp; Customize • TCG Cards &amp; 4-Pose Photo Strips</p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <div id="filterLockBadge" class="hidden sm:flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full bg-emerald-950/70 text-emerald-300 border border-emerald-800/60">
                    <span>📸</span>
                    <span id="filterLockText">Unified Pixel Engine Aktif</span>
                </div>

                <div id="cameraStatusBadge" class="flex items-center gap-2 text-xs font-medium px-3 py-1.5 rounded-full bg-white text-slate-600 border border-slate-700/60">
                    <span id="cameraStatusDot" class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    <span id="cameraStatusText">Menghubungkan kamera...</span>
                </div>
            </div>
        </div>
    <div class="max-w-7xl mx-auto px-4 pb-2 flex justify-end"><button type="button" onclick="backToLanding()" class="text-[11px] font-semibold text-slate-600 hover:text-sky-600 transition-colors">🏠 Kembali ke Halaman Awal</button></div></header>

    <!-- Main Content Area -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 w-full flex-1">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- SISI KIRI: Live Camera, 10 Efek Filter & Capture (5 Kolom) -->
            <section class="lg:col-span-5 space-y-4">
                <div class="bg-[#FFFDF7]/90 rounded-2xl border border-slate-800 p-4 sm:p-5 shadow-2xl backdrop-blur-sm relative overflow-hidden">
                    
                    <!-- Pilihan Mode Layout Tabs (1 Foto TCG vs 4 Pose Strip) -->
                    <div class="flex items-center p-1 rounded-xl bg-[#FFFDF7] border border-slate-800 mb-3.5">
                        <button type="button" id="tabModeCard" class="mode-tab-btn flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all bg-gradient-to-r from-amber-500 to-fuchsia-600 text-slate-900 shadow-md flex items-center justify-center gap-1.5">
                            <span>🃏 Mode 1: TCG Card</span>
                        </button>
                        <button type="button" id="tabModeStrip" class="mode-tab-btn flex-1 py-2 px-3 rounded-lg text-xs font-medium transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5">
                            <span>🎞️ Mode 2: 4-Pose Strip</span>
                        </button>
                    </div>

                    <!-- Flash Overlay Effect -->
                    <div id="cameraFlash" class="hidden absolute inset-0 bg-white z-40 pointer-events-none"></div>

                    <!-- Video Viewport Container -->
                    <div class="relative w-full aspect-[4/3] bg-[#FFFDF7] rounded-xl overflow-hidden border border-slate-800/80 shadow-inner flex items-center justify-center">
                        
                        <!-- Video Feed Webcam (Berjalan di background off-screen) -->
                        <video id="webcam" autoplay playsinline muted class="hidden"></video>

                        <!-- Live Camera Canvas (Merender 10 Filter Pixel Secara Nyata & Akurat) -->
                        <canvas id="liveCameraCanvas" class="w-full h-full object-contain video-mirrored transition-all duration-150"></canvas>

                        <!-- Atmosphere Overlay Layer -->
                        <div id="effectAtmosphereOverlay" class="hidden absolute inset-0 pointer-events-none z-10 transition-all duration-200"></div>

                        <!-- Live HUD Watermark in Video -->
                        <div id="liveHudOverlay" class="hidden absolute bottom-3 left-3 z-10 pointer-events-none px-2.5 py-1 rounded bg-black/60 text-[11px] font-mono text-emerald-400 border border-emerald-500/30 backdrop-blur-sm">
                            <span id="liveHudText">HUD</span>
                        </div>

                        <!-- Countdown Display Overlay -->
                        <div id="countdownContainer" class="hidden absolute inset-0 z-30 flex flex-col items-center justify-center bg-[#FFFDF7]/60 backdrop-blur-[2px]">
                            <div id="poseProgressBadge" class="mb-3 px-3.5 py-1 rounded-full bg-amber-500 text-slate-950 font-black text-xs uppercase tracking-widest shadow-lg shadow-amber-500/40 animate-pulse">
                                TRADING CARD POSE
                            </div>
                            <span id="countdownNumber" class="font-display text-8xl md:text-9xl font-black text-slate-900 drop-shadow-[0_10px_25px_rgba(245,158,11,0.8)] animate-countdown-pop">3</span>
                            <span id="countdownCaption" class="mt-2 text-sm md:text-base font-semibold tracking-wide text-amber-200 uppercase text-center px-4">Keluarkan Pose Terbaikmu! ✨</span>
                        </div>

                        <!-- Fallback / Error State -->
                        <div id="cameraFallback" class="hidden absolute inset-0 z-20 flex flex-col items-center justify-center p-6 text-center bg-[#FFFDF7]">
                            <div class="w-14 h-14 rounded-full bg-red-500/10 text-red-400 flex items-center justify-center mb-3 border border-red-500/20">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                            </div>
                            <h3 id="fallbackTitle" class="text-base font-bold text-slate-900 mb-1">Akses Kamera Diperlukan</h3>
                            <p id="fallbackMessage" class="text-xs text-slate-600 max-w-sm mb-4">Mohon izinkan akses webcam pada browser Anda.</p>
                            <button id="btnRetryCamera" class="px-4 py-2 text-xs font-semibold rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold transition-all shadow-lg shadow-amber-500/30">
                                Coba Hubungkan Ulang
                            </button>
                        </div>

                        <!-- Top Floating Controls on Video -->
                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between z-20 pointer-events-none">
                            <div class="flex items-center space-x-2">
                                <span class="px-2.5 py-1 rounded-md bg-[#FFFDF7]/80 text-[11px] font-semibold text-slate-600 border border-slate-700/60 backdrop-blur-sm pointer-events-auto flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                    <span>LIVE PIXEL</span>
                                </span>
                                <span id="onScreenEffectTag" class="px-2.5 py-1 rounded-md bg-amber-950/80 text-[11px] font-bold text-amber-300 border border-amber-700/60 backdrop-blur-sm pointer-events-auto">
                                    Normal
                                </span>
                            </div>
                            
                            <div class="flex items-center space-x-2 pointer-events-auto">
                                <button id="btnToggleMirror" title="Cermin Kamera (Flip)" class="p-2 rounded-lg bg-[#FFFDF7]/80 hover:bg-white text-slate-600 border border-slate-700/60 backdrop-blur-sm transition-colors text-xs flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                                    </svg>
                                    <span class="text-[11px] hidden sm:inline">Mirror On</span>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- Mini Live Poses Indicator Bar (Khusus Mode 4 Pose) -->
                    <div id="miniPosesIndicator" class="hidden mt-3 grid grid-cols-4 gap-2">
                        <div id="poseSlot1" class="p-1.5 rounded-lg bg-[#FFFDF7]/80 border border-slate-800 text-center">
                            <span class="text-[10px] uppercase font-bold text-slate-600">Pose 1</span>
                            <span class="pose-status text-[11px] block text-slate-500">Menunggu</span>
                        </div>
                        <div id="poseSlot2" class="p-1.5 rounded-lg bg-[#FFFDF7]/80 border border-slate-800 text-center">
                            <span class="text-[10px] uppercase font-bold text-slate-600">Pose 2</span>
                            <span class="pose-status text-[11px] block text-slate-500">Menunggu</span>
                        </div>
                        <div id="poseSlot3" class="p-1.5 rounded-lg bg-[#FFFDF7]/80 border border-slate-800 text-center">
                            <span class="text-[10px] uppercase font-bold text-slate-600">Pose 3</span>
                            <span class="pose-status text-[11px] block text-slate-500">Menunggu</span>
                        </div>
                        <div id="poseSlot4" class="p-1.5 rounded-lg bg-[#FFFDF7]/80 border border-slate-800 text-center">
                            <span class="text-[10px] uppercase font-bold text-slate-600">Pose 4</span>
                            <span class="pose-status text-[11px] block text-slate-500">Menunggu</span>
                        </div>
                    </div>

                    <!-- 10 Pilihan Filter Efek (Unified Pixel Engine) -->
                    <div class="mt-3.5 pt-3 border-t border-slate-800">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-1.5">
                                <span>🎨 10 FILTER Efek Pixel:</span>
                                <span class="text-[10px] text-emerald-400 font-semibold">&bull; 100% Nyata & Terkunci</span>
                            </span>
                            <select id="filterDropdown" class="bg-white border border-slate-700 text-slate-900 text-xs rounded-lg px-2.5 py-1 focus:ring-2 focus:ring-amber-500 focus:outline-none">
                                <option value="normal">✨ 1. Normal</option>
                                <option value="fisheye">😈 2. Creepy Smile (Pinch/Smile)</option>
                                <option value="big_head">🤡 3. BigHead (Bulge Warp)</option>
                                <option value="demon">👻 4. Demon / Ghost (Pale & Hollow)</option>
                                <option value="cursed">🔥 5. Cursed / Deep Fried (Saturation/Noise)</option>
                                <option value="night_vision">🟢 6. Night Vision (Matrix Scanlines)</option>
                                <option value="alien">👽 7. Alien / Invert (Channel Swap)</option>
                                <option value="thermal">🌡️ 8. Thermal Sensor (Heatmap)</option>
                                <option value="horror_vhs">📼 9. Horror VHS (Chromatic Aberration)</option>
                                <option value="noir">🎬 10. Noir Thriller (Extreme B&W)</option>
                            </select>
                        </div>

                        <!-- 10 Tombol Grid Filter -->
                        <div class="grid grid-cols-5 gap-1.5" id="filterCardsContainer">
                            <button type="button" data-effect="normal" class="filter-card active p-1.5 rounded-lg border text-center text-[10px] font-bold bg-amber-500 border-amber-400 text-slate-950">✨ Normal</button>
                            <button type="button" data-effect="fisheye" class="filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">😈 Smile</button>
                            <button type="button" data-effect="big_head" class="filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">🤡 BigHead</button>
                            <button type="button" data-effect="demon" class="filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">👻 Demon</button>
                            <button type="button" data-effect="cursed" class="filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">🔥 Cursed</button>
                            <button type="button" data-effect="night_vision" class="filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">🟢 Matrix</button>
                            <button type="button" data-effect="alien" class="filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">👽 Alien</button>
                            <button type="button" data-effect="thermal" class="filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">🌡️ Thermal</button>
                            <button type="button" data-effect="horror_vhs" class="filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">📼 VHS</button>
                            <button type="button" data-effect="noir" class="filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">🎬 Noir</button>
                        </div>
                    </div>

                    <!-- Tombol Aksi Utama Jepret -->
                    <div class="mt-4 flex gap-3">
                        <button id="btnMainCapture" type="button" class="flex-1 py-4 px-6 rounded-xl bg-gradient-to-r from-amber-500 via-fuchsia-600 to-indigo-600 hover:from-amber-400 hover:via-fuchsia-500 hover:to-indigo-500 text-slate-900 font-bold text-sm tracking-wide shadow-xl shadow-fuchsia-600/30 transition-all transform active:scale-[0.98] flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                            </svg>
                            <span id="btnMainCaptureText">Jepret Kartu "-BUY" (3 Detik)</span>
                        </button>
                    </div>

                </div>
            </section>

            <!-- SISI KANAN: Live Canvas Preview & Conditional Editor Panel (7 Kolom) -->
            <section class="lg:col-span-7 space-y-4">
                <div class="bg-[#FFFDF7]/90 rounded-2xl border border-slate-800 p-4 sm:p-5 shadow-2xl backdrop-blur-sm">
                    
                    <div class="flex items-center justify-between pb-3 border-b border-slate-800 mb-3.5">
                        <h2 class="text-sm sm:text-base font-bold text-slate-900 flex items-center gap-2">
                            <span id="previewHeaderIcon">✨</span>
                            <span id="previewHeaderText">Kartu Koleksi PokéBuy (750x1050)</span>
                        </h2>
                        <span id="previewTimestamp" class="text-xs text-slate-500 font-mono">Belum ada foto</span>
                    </div>

                    <!-- Canvas Utama Internal (Hidden, 750x1050 atau 600x1800 HD) -->
                    <canvas id="mainCanvas" width="750" height="1050" class="hidden"></canvas>

                    <!-- ============================================================ -->
                    <!-- TAMPILAN MODE 1: TRADING CARD VIEW (Vertikal Rapi) -->
                    <!-- ============================================================ -->
                    <div id="mode1CardView" class="space-y-4">
                        <!-- Preview Card Box -->
                        <div class="relative w-full rounded-xl overflow-hidden bg-[#FFFDF7] border border-slate-800 flex items-center justify-center min-h-[360px] p-2">
                            <!-- Placeholder -->
                            <div id="cardPlaceholder" class="text-center p-6 space-y-2.5">
                                <div class="w-14 h-14 rounded-2xl bg-white/80 text-sky-600 mx-auto flex items-center justify-center border border-slate-700/60 shadow-inner">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0 3v4.5m0 3v1.5a2.25 2.25 0 002.25 2.25h12a2.25 2.25 0 002.25-2.25v-1.5m0-3v-4.5m0-3v-4.5A2.25 2.25 0 0017.25 1.5h-12a2.25 2.25 0 00-2.25 2.25z" />
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-slate-900">Belum Ada Foto Terjepret</p>
                                <p class="text-xs text-slate-600 max-w-[260px] mx-auto">Klik tombol jepret di sebelah kiri. Filter pixel & distorsi akan terkunci permanen!</p>
                            </div>

                            <!-- Preview Img Card -->
                            <div id="cardPreviewWrapper" class="hidden flex justify-center w-full">
                                <img id="cardPreviewImg" src="" alt="Card Canvas Output" class="max-h-[460px] w-auto h-auto object-contain rounded-xl shadow-2xl border border-slate-700/60 transition-transform duration-150">
                            </div>
                        </div>

                        <!-- Panel Form Editor TCG -->
                        <div id="tradingCardEditorSection" class="pt-2 border-t border-slate-800 space-y-3.5">
                            <!-- Pilihan 3 Template Kartu -->
                            <div>
                                <label class="text-xs font-bold text-sky-600 uppercase tracking-wider block mb-1.5">
                                    🃏 PILIH TEMPLATE Kartu Parodi:
                                </label>
                                <div class="grid grid-cols-3 gap-2" id="buyTemplateButtons">
                                    <button type="button" data-template="pokebuy" class="buy-tpl-btn active p-2 rounded-xl border text-center text-xs font-bold bg-amber-500 border-amber-300 text-slate-950 shadow-md transition-all">
                                        ⚡ PokéBuy
                                    </button>
                                    <button type="button" data-template="yugibuy" class="buy-tpl-btn p-2 rounded-xl border text-center text-xs font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900 transition-all">
                                        🔮 Yu-Gi-Buy!
                                    </button>
                                    <button type="button" data-template="futbuy" class="buy-tpl-btn p-2 rounded-xl border text-center text-xs font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900 transition-all">
                                        ⚽ BuyUltimate
                                    </button>
                                </div>
                            </div>

                            <!-- Fitur Hapus Background & Custom Background -->
                            <div class="p-3 rounded-xl bg-[#FFFDF7]/90 border border-slate-800 space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="text-base">✨</span>
                                        <div>
                                            <span class="text-xs font-bold text-slate-900 block">Hapus Background Otomatis</span>
                                            <span class="text-[10px] text-slate-600">Pisahkan subjek & ganti latar kartu custom</span>
                                        </div>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" id="toggleRemoveBg" class="sr-only peer">
                                        <div class="w-11 h-6 bg-white peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-fuchsia-600"></div>
                                    </label>
                                </div>

                                <div id="bgRemovalStatus" class="hidden flex items-center gap-2 text-[11px] text-amber-300 bg-amber-950/50 p-2 rounded-lg border border-amber-800/60">
                                    <span class="w-3.5 h-3.5 border-2 border-amber-400 border-t-transparent rounded-full animate-spin"></span>
                                    <span id="bgRemovalStatusText">Memproses pemisahan background subjek...</span>
                                </div>

                                <div id="customBgContainer" class="hidden pt-2 border-t border-slate-800/80 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-amber-300">🎞️ Pilihan Background Kustom:</span>
                                        <span id="customBgCategoryLabel" class="text-[10px] text-slate-600 font-mono">PokéBuy</span>
                                    </div>

                                    <div id="pokeBgOptions" class="grid grid-cols-5 gap-1.5">
                                        <button type="button" data-bg="pixel_forest" class="custom-bg-btn active p-1.5 rounded-lg border text-center text-[10px] font-bold bg-amber-500 border-amber-300 text-slate-950 transition"> 🌲 Hutan Pixel</button>
                                        <button type="button" data-bg="stadium_arena" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> 🏟️ Arena Stadion</button>
                                        <button type="button" data-bg="lightning_sky" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition">⚡ Langit Petir</button>
                                        <button type="button" data-bg="outer_space" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> 🌌 Luar Angkasa</button>
                                        <button type="button" data-bg="transparent" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> ⬜ Polos Transparan</button>
                                    </div>

                                    <div id="yugiBgOptions" class="hidden grid grid-cols-5 gap-1.5">
                                        <button type="button" data-bg="magic_circle" class="custom-bg-btn active p-1.5 rounded-lg border text-center text-[10px] font-bold bg-amber-500 border-amber-300 text-slate-950 transition"> 🔮 Lingkaran Sihir</button>
                                        <button type="button" data-bg="dark_dimension" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> 🌑 Dimensi Gelap</button>
                                        <button type="button" data-bg="hellfire" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> 🔥 Api Neraka</button>
                                        <button type="button" data-bg="holo_foil" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> 🌈 Hologram Foil</button>
                                        <button type="button" data-bg="transparent" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> ⬜ Polos Transparan</button>
                                    </div>

                                    <div id="futBgOptions" class="hidden grid grid-cols-4 gap-1.5">
                                        <button type="button" data-bg="night_stadium" class="custom-bg-btn active p-1.5 rounded-lg border text-center text-[10px] font-bold bg-amber-500 border-amber-300 text-slate-950 transition"> 🏟️ Stadion Malam</button>
                                        <button type="button" data-bg="player_tunnel" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> 🚪 Lorong Pemain</button>
                                        <button type="button" data-bg="gold_confetti" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> 🏆 Konfeti Juara</button>
                                        <button type="button" data-bg="transparent" class="custom-bg-btn p-1.5 rounded-lg border text-center text-[10px] font-medium bg-[#FFFDF7] border-slate-700 text-slate-600 hover:text-slate-900 transition"> ⬜ Polos Transparan</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Live Form Fields TCG -->
                            <div class="flex items-center justify-between pt-1">
                                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">✏️ LIVE FORM Editor TCG:</h3>
                                <button type="button" id="btnRandomizePreset" class="text-[11px] font-semibold text-fuchsia-400 hover:text-fuchsia-300 underline">
                                    🎲 Acak Karakter Lucu
                                </button>
                            </div>

                            <!-- Row 1: Nama Karakter & Tipe/Elemen -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <div>
                                    <label for="cardNameInput" class="text-[11px] font-semibold text-slate-600 block mb-1">Nama Karakter / Kartu:</label>
                                    <input id="cardNameInput" type="text" maxlength="24" value="Pejuang Si Begadang" class="w-full bg-[#FFFDF7] border border-slate-700 focus:border-amber-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-amber-500 transition-all">
                                </div>
                                <div>
                                    <label for="cardElementInput" class="text-[11px] font-semibold text-slate-600 block mb-1">Tipe / Energi Bersih:</label>
                                    <select id="cardElementInput" class="w-full bg-[#FFFDF7] border border-slate-700 focus:border-amber-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-1 focus:ring-amber-500 transition-all">
                                        <option value="begadang" selected>☕ Begadang</option>
                                        <option value="ngantuk">😴 Ngantuk</option>
                                        <option value="overthinking">🧠 Overthinking</option>
                                        <option value="bokek">💸 Bokek</option>
                                        <option value="sultan">👑 Sultan</option>
                                        <option value="badut">🤡 Badut</option>
                                        <option value="red_flag">🚩 Red Flag</option>
                                        <option value="nolep">💀 Nolep</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Row 2: Angka Utama & Bintang/Energi -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                <div>
                                    <label id="mainNumberLabel" for="cardMainNumberInput" class="text-[11px] font-semibold text-slate-600 block mb-1">HP Darah:</label>
                                    <input id="cardMainNumberInput" type="text" maxlength="6" value="320" class="w-full bg-[#FFFDF7] border border-slate-700 focus:border-amber-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                </div>

                                <div id="yugiStarsContainer" class="hidden">
                                    <label for="cardStarsSelect" class="text-[11px] font-semibold text-slate-600 block mb-1">Level Bintang (1-12):</label>
                                    <select id="cardStarsSelect" class="w-full bg-[#FFFDF7] border border-slate-700 focus:border-amber-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                        <option value="1">✨ 1 Bintang</option>
                                        <option value="2">⭐⭐ 2 Bintang</option>
                                        <option value="3">⭐⭐⭐ 3 Bintang</option>
                                        <option value="4">⭐⭐⭐⭐ 4 Bintang</option>
                                        <option value="5">⭐⭐⭐⭐⭐ 5 Bintang</option>
                                        <option value="6">⭐⭐⭐⭐⭐⭐ 6 Bintang</option>
                                        <option value="7">⭐⭐⭐⭐⭐⭐⭐ 7 Bintang</option>
                                        <option value="8" selected>⭐⭐⭐⭐⭐⭐⭐⭐ 8 Bintang</option>
                                        <option value="9">⭐⭐⭐⭐⭐⭐⭐⭐⭐ 9 Bintang</option>
                                        <option value="10">⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐ 10 Bintang</option>
                                        <option value="11">⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐ 11 Bintang</option>
                                        <option value="12">⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐ 12 Bintang (Max)</option>
                                    </select>
                                </div>

                                <div id="pokeHeaderEnergyContainer">
                                    <label for="cardHeaderEnergyCount" class="text-[11px] font-semibold text-slate-600 block mb-1">Energi Header (1-5):</label>
                                    <select id="cardHeaderEnergyCount" class="w-full bg-[#FFFDF7] border border-slate-700 focus:border-amber-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                        <option value="1">1x Energi</option>
                                        <option value="2">2x Energi</option>
                                        <option value="3" selected>3x Energi</option>
                                        <option value="4">4x Energi</option>
                                        <option value="5">5x Energi</option>
                                    </select>
                                </div>

                                <div id="futPosContainer" class="hidden">
                                    <label for="cardFutPosInput" class="text-[11px] font-semibold text-slate-600 block mb-1">Posisi Pemain:</label>
                                    <input id="cardFutPosInput" type="text" maxlength="4" value="ST" class="w-full bg-[#FFFDF7] border border-slate-700 focus:border-amber-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                </div>

                                <div id="rarityContainer" class="col-span-2 sm:col-span-1">
                                    <label for="cardSerialInput" class="text-[11px] font-semibold text-slate-600 block mb-1">Nomor & Rarity:</label>
                                    <input id="cardSerialInput" type="text" maxlength="25" value="001/BUY - ULTRA RARE ★" class="w-full bg-[#FFFDF7] border border-slate-700 focus:border-amber-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                </div>
                            </div>

                            <!-- Jurus 1 & 2 (PokéBuy) -->
                            <div id="pokeSkillsSection" class="p-2.5 rounded-xl bg-[#FFFDF7]/80 border border-slate-800 space-y-2">
                                <span class="text-[11px] font-bold text-amber-300 block">Jurus & Energi PokéBuy:</span>
                                <div class="grid grid-cols-12 gap-2 items-center">
                                    <div class="col-span-3">
                                        <select id="skill1EnergyCount" class="w-full bg-[#FFFDF7] border border-slate-700 rounded-lg px-1.5 py-1 text-xs text-amber-300 text-center font-bold">
                                            <option value="1">1x ⚡</option>
                                            <option value="2" selected>2x ⚡</option>
                                            <option value="3">3x ⚡</option>
                                            <option value="4">4x ⚡</option>
                                            <option value="5">5x ⚡</option>
                                        </select>
                                    </div>
                                    <div class="col-span-6">
                                        <input id="skill1Name" type="text" maxlength="28" value="Kopi Hitam Gelas Jumbo" placeholder="Nama Jurus 1" class="w-full bg-[#FFFDF7] border border-slate-700 rounded-lg px-2.5 py-1 text-xs text-slate-900">
                                    </div>
                                    <div class="col-span-3">
                                        <input id="skill1Dmg" type="text" maxlength="6" value="70" placeholder="Damage" class="w-full bg-[#FFFDF7] border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-900 text-center font-bold">
                                    </div>
                                </div>
                                <div class="grid grid-cols-12 gap-2 items-center">
                                    <div class="col-span-3">
                                        <select id="skill2EnergyCount" class="w-full bg-[#FFFDF7] border border-slate-700 rounded-lg px-1.5 py-1 text-xs text-amber-300 text-center font-bold">
                                            <option value="1">1x ⚡</option>
                                            <option value="2">2x ⚡</option>
                                            <option value="3">3x ⚡</option>
                                            <option value="4" selected>4x ⚡</option>
                                            <option value="5">5x ⚡</option>
                                        </select>
                                    </div>
                                    <div class="col-span-6">
                                        <input id="skill2Name" type="text" maxlength="28" value="Deadline Berantai Tanpa Ampun" placeholder="Nama Jurus 2" class="w-full bg-[#FFFDF7] border border-slate-700 rounded-lg px-2.5 py-1 text-xs text-slate-900">
                                    </div>
                                    <div class="col-span-3">
                                        <input id="skill2Dmg" type="text" maxlength="6" value="260" placeholder="Damage" class="w-full bg-[#FFFDF7] border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-900 text-center font-bold">
                                    </div>
                                </div>
                            </div>

                            <!-- ATK & DEF (Yu-Gi-Buy!) -->
                            <div id="yugiStatsSection" class="hidden p-2.5 rounded-xl bg-[#FFFDF7]/80 border border-slate-800">
                                <span class="text-[11px] font-bold text-amber-300 block mb-1.5">Stat Pertarungan Duel Monster:</span>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="text-[10px] text-slate-600 block">ATK (Attack Power):</label>
                                        <input id="yugiAtkInput" type="text" maxlength="6" value="3500" class="w-full bg-[#FFFDF7] border border-slate-700 rounded-lg px-2.5 py-1 text-xs text-slate-900 font-mono font-bold">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-600 block">DEF (Defense Power):</label>
                                        <input id="yugiDefInput" type="text" maxlength="6" value="2800" class="w-full bg-[#FFFDF7] border border-slate-700 rounded-lg px-2.5 py-1 text-xs text-slate-900 font-mono font-bold">
                                    </div>
                                </div>
                            </div>

                            <!-- 6 Stat FUT (BuyUltimate) -->
                            <div id="futStatsSection" class="hidden p-2.5 rounded-xl bg-[#FFFDF7]/80 border border-slate-800">
                                <span class="text-[11px] font-bold text-amber-300 block mb-1.5">6 Stat Utama FUT Card:</span>
                                <div class="grid grid-cols-6 gap-1.5 text-center">
                                    <div><span class="text-[9px] text-slate-600 block">PAC</span><input id="futPac" type="number" min="10" max="99" value="98" class="w-full bg-[#FFFDF7] border border-slate-700 rounded px-1 py-0.5 text-xs text-slate-900 text-center font-bold"></div>
                                    <div><span class="text-[9px] text-slate-600 block">SHO</span><input id="futSho" type="number" min="10" max="99" value="95" class="w-full bg-[#FFFDF7] border border-slate-700 rounded px-1 py-0.5 text-xs text-slate-900 text-center font-bold"></div>
                                    <div><span class="text-[9px] text-slate-600 block">PAS</span><input id="futPas" type="number" min="10" max="99" value="96" class="w-full bg-[#FFFDF7] border border-slate-700 rounded px-1 py-0.5 text-xs text-slate-900 text-center font-bold"></div>
                                    <div><span class="text-[9px] text-slate-600 block">DRI</span><input id="futDri" type="number" min="10" max="99" value="99" class="w-full bg-[#FFFDF7] border border-slate-700 rounded px-1 py-0.5 text-xs text-slate-900 text-center font-bold"></div>
                                    <div><span class="text-[9px] text-slate-600 block">DEF</span><input id="futDef" type="number" min="10" max="99" value="88" class="w-full bg-[#FFFDF7] border border-slate-700 rounded px-1 py-0.5 text-xs text-slate-900 text-center font-bold"></div>
                                    <div><span class="text-[9px] text-slate-600 block">PHY</span><input id="futPhy" type="number" min="10" max="99" value="92" class="w-full bg-[#FFFDF7] border border-slate-700 rounded px-1 py-0.5 text-xs text-slate-900 text-center font-bold"></div>
                                </div>
                            </div>

                            <!-- Deskripsi Lore (Auto Word-Wrap) -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label for="cardLoreInput" class="text-[11px] font-semibold text-slate-600">Deskripsi / Lore Kartu (Auto Word-Wrap):</label>
                                    <span class="text-[10px] text-slate-500 font-mono">Turun baris rapi</span>
                                </div>
                                <textarea id="cardLoreInput" rows="2" maxlength="150" class="w-full bg-[#FFFDF7] border border-slate-700 focus:border-amber-500 rounded-lg p-2 text-xs text-slate-900 placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-amber-500 leading-relaxed">Makhluk nokturnal yang sangat aktif di atas jam 11 malam. Sering ditemukan di depan laptop sambil overthinking.</textarea>
                            </div>
                        </div>

                        <!-- Card Mode Action Buttons -->
                        <div id="cardActions" class="space-y-2 pt-2">
                            <button type="button" class="btn-save-action w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-500 hover:from-emerald-500 hover:to-teal-400 text-slate-900 font-bold text-xs tracking-wider uppercase shadow-lg shadow-emerald-600/30 transition-all transform active:scale-[0.99] flex items-center justify-center gap-2">
                                <span class="save-spinner hidden w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                <svg class="save-icon w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                                <span class="save-text">Simpan & Download Kartu</span>
                            </button>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" class="btn-retake-action py-2.5 px-3 rounded-xl bg-white hover:bg-slate-700 text-slate-600 font-semibold text-xs border border-slate-700 transition flex items-center justify-center gap-1.5">
                                    <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                                    <span>Foto Ulang</span>
                                </button>
                                <button type="button" class="btn-download-action py-2.5 px-3 rounded-xl bg-white hover:bg-slate-700 text-slate-600 font-semibold text-xs border border-slate-700 transition flex items-center justify-center gap-1.5">
                                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 00-2.25 2.25v9a2.25 2.25 0 002.25 2.25h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25H15M9 12l3 3m0 0l3-3m-3 3V2.25" /></svg>
                                    <span>Download PNG</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================================ -->
                    <!-- TAMPILAN MODE 2: 4-POSE STRIP VIEW (SIDE-BY-SIDE 2 SUB-KOLOM) -->
                    <!-- ============================================================ -->
                    <div id="mode2StripView" class="hidden">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                            
                            <!-- SUB-KOLOM KIRI: Preview Strip Utuh 100% (max-h-[75vh]) -->
                            <div class="md:col-span-5 flex flex-col items-center justify-start md:sticky md:top-20">
                                <!-- Strip Placeholder -->
                                <div id="stripPlaceholder" class="w-full min-h-[380px] rounded-xl bg-[#FFFDF7] border border-slate-800 flex flex-col items-center justify-center p-6 text-center space-y-2.5">
                                    <div class="w-14 h-14 rounded-2xl bg-white/80 text-fuchsia-400 mx-auto flex items-center justify-center border border-slate-700/60 shadow-inner">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0 3v4.5m0 3v1.5a2.25 2.25 0 002.25 2.25h12a2.25 2.25 0 002.25-2.25v-1.5m0-3v-4.5m0-3v-4.5A2.25 2.25 0 0017.25 1.5h-12a2.25 2.25 0 00-2.25 2.25z" />
                                        </svg>
                                    </div>
                                    <p class="text-sm font-bold text-slate-900">Strip Belum Tersedia</p>
                                    <p class="text-xs text-slate-600 max-w-[200px] mx-auto">Jepret 4 pose beruntun untuk menghasilkan strip utuh!</p>
                                </div>

                                <!-- Strip Output Image (max-height: 75vh utuh tanpa scroll terpotong) -->
                                <div id="stripPreviewWrapper" class="hidden w-full flex justify-center items-center py-1">
                                    <img id="stripPreviewImg" src="" alt="4-Pose Strip Output" class="max-h-[75vh] w-auto h-auto object-contain rounded-xl shadow-2xl border border-slate-700/80 cursor-crosshair select-none transition-transform duration-150">
                                </div>
                            </div>

                            <!-- SUB-KOLOM KANAN: Panel Kontrol Strip, Warna, Stiker & Aksi -->
                            <div class="md:col-span-7 space-y-3.5 md:max-h-[75vh] md:overflow-y-auto custom-scroll md:pr-1.5">
                                
                                <!-- Pilihan 5 Frame Strip -->
                                <div>
                                    <label class="text-xs font-bold text-fuchsia-400 uppercase tracking-wider block mb-1.5">
                                        🖼️ PILIHAN DESAIN Frame Strip:
                                    </label>
                                    <div class="grid grid-cols-2 gap-1.5" id="stripFrameButtons">
                                        <button type="button" data-frame="classic" class="strip-frame-btn active p-2 rounded-xl border text-left text-xs font-bold bg-fuchsia-600 border-fuchsia-400 text-slate-900 shadow-md">
                                            ✨ Classic Clean
                                        </button>
                                        <button type="button" data-frame="film" class="strip-frame-btn p-2 rounded-xl border text-left text-xs font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">
                                            🎞️ Retro Film
                                        </button>
                                        <button type="button" data-frame="y2k" class="strip-frame-btn p-2 rounded-xl border text-left text-xs font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">
                                            💖 Y2K Pastel
                                        </button>
                                        <button type="button" data-frame="receipt" class="strip-frame-btn p-2 rounded-xl border text-left text-xs font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">
                                            🧾 Struk Belanja
                                        </button>
                                        <button type="button" data-frame="wanted" class="strip-frame-btn col-span-2 p-2 rounded-xl border text-left text-xs font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900">
                                            🚨 Wanted Mugshot
                                        </button>
                                    </div>
                                </div>

                                <!-- Color Picker & Preset Warna Bingkai -->
                                <div class="p-2.5 rounded-xl bg-[#FFFDF7]/80 border border-slate-800 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <label class="text-[11px] font-bold text-slate-600">Warna Latar Bingkai Strip:</label>
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-[10px] text-slate-600 font-mono">Custom:</span>
                                            <input type="color" id="stripColorPicker" value="#FFFFFF" class="w-6 h-6 rounded cursor-pointer border border-slate-700 bg-transparent">
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 overflow-x-auto py-0.5">
                                        <button type="button" data-color="#FFFFFF" class="color-preset-btn w-6 h-6 rounded-full border border-slate-400 bg-white ring-2 ring-fuchsia-500" title="Putih"></button>
                                        <button type="button" data-color="#18181B" class="color-preset-btn w-6 h-6 rounded-full border border-slate-700 bg-zinc-900" title="Hitam"></button>
                                        <button type="button" data-color="#FCE7F3" class="color-preset-btn w-6 h-6 rounded-full border border-slate-700 bg-pink-100" title="Pastel Pink"></button>
                                        <button type="button" data-color="#E0F2FE" class="color-preset-btn w-6 h-6 rounded-full border border-slate-700 bg-sky-100" title="Pastel Blue"></button>
                                        <button type="button" data-color="#581C87" class="color-preset-btn w-6 h-6 rounded-full border border-slate-700 bg-purple-900" title="Neon Purple"></button>
                                        <button type="button" data-color="#FEF3C7" class="color-preset-btn w-6 h-6 rounded-full border border-slate-700 bg-amber-100" title="Cream"></button>
                                    </div>
                                </div>

                                <!-- Input Caption & Tanggal Strip -->
                                <div>
                                    <label for="stripCaptionInput" class="text-[11px] font-semibold text-slate-600 block mb-1">Teks Caption Bawah Strip:</label>
                                    <input id="stripCaptionInput" type="text" maxlength="32" value="Besties Forever ✨ � 4-CUT MEMORY" class="w-full bg-[#FFFDF7] border border-slate-700 focus:border-fuchsia-500 rounded-lg px-2.5 py-1.5 text-xs text-slate-900">
                                </div>

                                <!-- Palet 15 Stiker Interaktif Canvas -->
                                <div class="p-2.5 rounded-xl bg-[#FFFDF7]/80 border border-slate-800 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[11px] font-bold text-fuchsia-300">✨ Tambah Stiker (Drag di Strip):</span>
                                        <span class="text-[10px] text-slate-500">Klik stiker</span>
                                    </div>
                                    <div class="grid grid-cols-5 gap-1 text-center" id="stickerPalette">
                                        <button type="button" data-sticker="✨" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Mahkota">✨</button>
                                        <button type="button" data-sticker="👑" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Kacamata">👑</button>
                                        <button type="button" data-sticker="🔥" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Bintang">🔥</button>
                                        <button type="button" data-sticker="💀" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Pita">💀</button>
                                        <button type="button" data-sticker="💖" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Api">💖</button>
                                        <button type="button" data-sticker="😎" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Tengkorak">😎</button>
                                        <button type="button" data-sticker="🤡" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Melet">🤡</button>
                                        <button type="button" data-sticker="⚡" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Cinta">⚡</button>
                                        <button type="button" data-sticker="🎀" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Kucing">🎀</button>
                                        <button type="button" data-sticker="🐾" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Topi">🐾</button>
                                        <button type="button" data-sticker="🍀" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Bunga">🍀</button>
                                        <button type="button" data-sticker="🌟" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Uang">🌟</button>
                                        <button type="button" data-sticker="🎉" class="btn-sticker p-1 text-base rounded-lg bg-[#FFFDF7] hover:bg-fuchsia-950 border border-slate-800 hover:border-fuchsia-500 transition" title="Target">🎉</button>
                                        <button type="button" data-sticker="APPROVED" class="btn-sticker p-1 text-[8px] font-black rounded-lg bg-red-950 text-red-400 border border-red-800 hover:border-red-500 transition" title="Cap Approved">APPROVED</button>
                                        <button type="button" data-sticker="PHOTOBUY" class="btn-sticker p-1 text-[8px] font-bold rounded-lg bg-fuchsia-950 text-fuchsia-300 border border-fuchsia-800 hover:border-fuchsia-500 transition" title="Badge Photobuy">PHOTOBUY</button>
                                    </div>

                                    <!-- Toolbar Pengaturan Stiker Terpilih -->
                                    <div id="selectedStickerControls" class="pt-2 border-t border-slate-800 flex items-center justify-between text-xs">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-[10px] text-slate-600">Size:</span>
                                            <input type="range" id="stickerSizeSlider" min="40" max="180" value="80" class="w-16 accent-fuchsia-500">
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <button type="button" id="btnRotateLeft" class="px-1.5 py-1 rounded bg-white hover:bg-slate-700 text-slate-600 text-[10px]" title="Putar Kiri">↺ -15°</button>
                                            <button type="button" id="btnRotateRight" class="px-1.5 py-1 rounded bg-white hover:bg-slate-700 text-slate-600 text-[10px]" title="Putar Kanan">↻ +15°</button>
                                            <button type="button" id="btnDeleteSticker" class="px-1.5 py-1 rounded bg-rose-950 text-rose-300 border border-rose-800 hover:bg-rose-900 text-[10px]" title="Hapus Stiker">🗑️</button>
                                            <button type="button" id="btnClearAllStickers" class="px-1.5 py-1 rounded bg-white text-slate-600 hover:text-slate-900 text-[10px]" title="Hapus Semua">Reset</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Strip Mode Action Buttons -->
                                <div id="stripActions" class="space-y-2 pt-2">
                                    <button type="button" class="btn-save-action w-full py-3 px-4 rounded-xl bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-500 hover:from-emerald-500 hover:to-teal-400 text-slate-900 font-bold text-xs tracking-wider uppercase shadow-lg shadow-emerald-600/30 transition-all transform active:scale-[0.99] flex items-center justify-center gap-2">
                                        <span class="save-spinner hidden w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                        <svg class="save-icon w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                                        <span class="save-text">Simpan & Download Strip</span>
                                    </button>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" class="btn-retake-action py-2.5 px-3 rounded-xl bg-white hover:bg-slate-700 text-slate-600 font-semibold text-xs border border-slate-700 transition flex items-center justify-center gap-1.5">
                                            <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                                            <span>Foto Ulang</span>
                                        </button>
                                        <button type="button" class="btn-download-action py-2.5 px-3 rounded-xl bg-white hover:bg-slate-700 text-slate-600 font-semibold text-xs border border-slate-700 transition flex items-center justify-center gap-1.5">
                                            <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 00-2.25 2.25v9a2.25 2.25 0 002.25 2.25h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25H15M9 12l3 3m0 0l3-3m-3 3V2.25" /></svg>
                                            <span>Download PNG</span>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Notifikasi Feedback -->
                    <div id="feedbackCard" class="hidden mt-4 p-3.5 rounded-xl border text-xs transition-all">
                        <div class="flex items-start gap-2.5">
                            <span id="feedbackIcon" class="text-lg"></span>
                            <div class="flex-1 space-y-1">
                                <p id="feedbackTitle" class="font-bold text-slate-900"></p>
                                <p id="feedbackMessage" class="text-slate-600"></p>
                                <div id="feedbackActionArea" class="hidden pt-2">
                                    <a id="feedbackLink" href="#" target="_blank" class="inline-flex items-center gap-1 text-sky-600 hover:text-amber-300 underline font-medium">
                                        Buka Foto di Tab Baru &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 bg-[#FFFDF7]/80 py-4 text-center text-xs text-slate-500">
        <p>Photobuy Studio Pro &bull; Unified 10-Filter Pixel Engine &bull; Strip 75vh Full-View &bull; Laravel 11</p>
    </footer>

    <!-- JavaScript Logika Pemisahan UI, Pixel Distortion, Remove BG & Canvas Rendering -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 8 Tipe / Energi Bersih (Satu Kata Tanpa Garis Miring)
            const CARD_ELEMENTS = {
                'begadang':     { label: 'Begadang',     icon: '☕', color: '#A16207', badgeBg: '#451A03', textColor: '#FEF3C7', desc: 'Kopi 4 Cangkir' },
                'ngantuk':      { label: 'Ngantuk',      icon: '😴', color: '#C084FC', badgeBg: '#581C87', textColor: '#F3E8FF', desc: 'Tidur Seharian' },
                'overthinking': { label: 'Overthinking', icon: '🧠', color: '#38BDF8', badgeBg: '#0C4A6E', textColor: '#E0F2FE', desc: 'Mikir Jam 3 Pagi' },
                'bokek':        { label: 'Bokek',        icon: '💸', color: '#94A3B8', badgeBg: '#334155', textColor: '#F1F5F9', desc: 'Saldo 2 Ribu' },
                'sultan':       { label: 'Sultan',       icon: '👑', color: '#FBBF24', badgeBg: '#78350F', textColor: '#FEF3C7', desc: 'Payday Foya-foya' },
                'badut':        { label: 'Badut',        icon: '🤡', color: '#F87171', badgeBg: '#7F1D1D', textColor: '#FEE2E2', desc: 'Cinta Bertepuk Sebelah Tangan' },
                'red_flag':     { label: 'Red Flag',     icon: '🚩', color: '#EF4444', badgeBg: '#7F1D1D', textColor: '#FEE2E2', desc: 'Toxic Tapi Ngangenin' },
                'nolep':        { label: 'Nolep',        icon: '💀', color: '#64748B', badgeBg: '#1E293B', textColor: '#F8FAFC', desc: 'Anti Sosial Club' }
            };

            // 10 Filter Efek Lengkap (Unified Pixel Engine)
            const EFFECTS = {
                'normal':       { id: 'normal',       name: 'Normal',                     icon: '✨', atmosphereClass: null },
                'fisheye':      { id: 'fisheye',      name: 'Creepy Smile (Pinch/Smile)', icon: '😈', atmosphereClass: 'fisheye-ring' },
                'big_head':     { id: 'big_head',     name: 'Big Head (Bulge Warp)',       icon: '🤡', atmosphereClass: 'bighead-ring' },
                'demon':        { id: 'demon',        name: 'Demon / Ghost',               icon: '👻', atmosphereClass: null },
                'cursed':       { id: 'cursed',       name: 'Cursed / Deep Fried',         icon: '🔥', atmosphereClass: null },
                'night_vision': { id: 'night_vision', name: 'Night Vision / Matrix',       icon: '🟢', atmosphereClass: 'night-vision-vig' },
                'alien':        { id: 'alien',        name: 'Alien / Invert',              icon: '👽', atmosphereClass: null },
                'thermal':      { id: 'thermal',      name: 'Thermal Sensor',              icon: '🌡️', atmosphereClass: null },
                'horror_vhs':   { id: 'horror_vhs',   name: 'Horror VHS / Glitch',         icon: '📼', atmosphereClass: 'vhs-scanlines animate-vhs-flicker' },
                'noir':         { id: 'noir',         name: 'Noir Thriller (B&W)',         icon: '🎬', atmosphereClass: null }
            };

            // Precomputed 256-Color Thermal Heatmap LUT
            const THERMAL_LUT = new Uint8Array(256 * 3);
            (function initThermalLUT() {
                for (let i = 0; i < 256; i++) {
                    const t = i / 255;
                    let r, g, b;
                    if (t < 0.20) {
                        const u = t / 0.20;
                        r = 15 + 40 * u; g = 5 + 15 * u; b = 60 + 130 * u;
                    } else if (t < 0.45) {
                        const u = (t - 0.20) / 0.25;
                        r = 55 * (1 - u); g = 20 + 200 * u; b = 190 - 90 * u;
                    } else if (t < 0.70) {
                        const u = (t - 0.45) / 0.25;
                        r = 230 * u; g = 220 + 35 * u; b = 100 * (1 - u);
                    } else if (t < 0.90) {
                        const u = (t - 0.70) / 0.20;
                        r = 230 + 25 * u; g = 255 * (1 - u * 0.85); b = 15 * (1 - u);
                    } else {
                        const u = (t - 0.90) / 0.10;
                        r = 255; g = 40 + 215 * u; b = 20 + 235 * u;
                    }
                    THERMAL_LUT[i * 3] = Math.min(255, Math.max(0, Math.round(r)));
                    THERMAL_LUT[i * 3 + 1] = Math.min(255, Math.max(0, Math.round(g)));
                    THERMAL_LUT[i * 3 + 2] = Math.min(255, Math.max(0, Math.round(b)));
                }
            })();

            // DOM Elements
            const webcam = document.getElementById('webcam');
            const liveCameraCanvas = document.getElementById('liveCameraCanvas');
            const liveCameraCtx = liveCameraCanvas.getContext('2d', { willReadFrequently: true });
            const effectAtmosphereOverlay = document.getElementById('effectAtmosphereOverlay');
            const onScreenEffectTag = document.getElementById('onScreenEffectTag');
            const filterLockBadge = document.getElementById('filterLockBadge');
            const filterLockText = document.getElementById('filterLockText');
            const cameraStatusBadge = document.getElementById('cameraStatusBadge');
            const cameraStatusDot = document.getElementById('cameraStatusDot');
            const cameraStatusText = document.getElementById('cameraStatusText');
            const cameraFallback = document.getElementById('cameraFallback');
            const fallbackMessage = document.getElementById('fallbackMessage');
            const btnRetryCamera = document.getElementById('btnRetryCamera');
            const btnToggleMirror = document.getElementById('btnToggleMirror');

            // Tabs Mode
            const tabModeCard = document.getElementById('tabModeCard');
            const tabModeStrip = document.getElementById('tabModeStrip');
            const miniPosesIndicator = document.getElementById('miniPosesIndicator');
            const btnMainCapture = document.getElementById('btnMainCapture');
            const btnMainCaptureText = document.getElementById('btnMainCaptureText');
            const previewHeaderIcon = document.getElementById('previewHeaderIcon');
            const previewHeaderText = document.getElementById('previewHeaderText');

            // Mode Views
            const mode1CardView = document.getElementById('mode1CardView');
            const mode2StripView = document.getElementById('mode2StripView');

            // Countdown & Flash
            const countdownContainer = document.getElementById('countdownContainer');
            const poseProgressBadge = document.getElementById('poseProgressBadge');
            const countdownNumber = document.getElementById('countdownNumber');
            const countdownCaption = document.getElementById('countdownCaption');
            const cameraFlash = document.getElementById('cameraFlash');

            // Poses indicator (Mode Strip)
            const poseSlots = [
                document.getElementById('poseSlot1'),
                document.getElementById('poseSlot2'),
                document.getElementById('poseSlot3'),
                document.getElementById('poseSlot4')
            ];

            // Filter Selector
            const filterDropdown = document.getElementById('filterDropdown');
            const filterCards = document.querySelectorAll('.filter-card');

            // MODE 1: Trading Card Form Inputs
            const buyTemplateButtons = document.querySelectorAll('.buy-tpl-btn');
            const cardNameInput = document.getElementById('cardNameInput');
            const cardElementInput = document.getElementById('cardElementInput');
            const cardMainNumberInput = document.getElementById('cardMainNumberInput');
            const mainNumberLabel = document.getElementById('mainNumberLabel');
            const yugiStarsContainer = document.getElementById('yugiStarsContainer');
            const cardStarsSelect = document.getElementById('cardStarsSelect');
            const pokeHeaderEnergyContainer = document.getElementById('pokeHeaderEnergyContainer');
            const cardHeaderEnergyCount = document.getElementById('cardHeaderEnergyCount');
            const futPosContainer = document.getElementById('futPosContainer');
            const cardFutPosInput = document.getElementById('cardFutPosInput');
            const cardSerialInput = document.getElementById('cardSerialInput');

            const pokeSkillsSection = document.getElementById('pokeSkillsSection');
            const skill1EnergyCount = document.getElementById('skill1EnergyCount');
            const skill1Name = document.getElementById('skill1Name');
            const skill1Dmg = document.getElementById('skill1Dmg');
            const skill2EnergyCount = document.getElementById('skill2EnergyCount');
            const skill2Name = document.getElementById('skill2Name');
            const skill2Dmg = document.getElementById('skill2Dmg');

            const yugiStatsSection = document.getElementById('yugiStatsSection');
            const yugiAtkInput = document.getElementById('yugiAtkInput');
            const yugiDefInput = document.getElementById('yugiDefInput');

            const futStatsSection = document.getElementById('futStatsSection');
            const futPac = document.getElementById('futPac');
            const futSho = document.getElementById('futSho');
            const futPas = document.getElementById('futPas');
            const futDri = document.getElementById('futDri');
            const futDef = document.getElementById('futDef');
            const futPhy = document.getElementById('futPhy');

            const cardLoreInput = document.getElementById('cardLoreInput');
            const btnRandomizePreset = document.getElementById('btnRandomizePreset');

            // Hapus Background & Custom Background Elements
            const toggleRemoveBg = document.getElementById('toggleRemoveBg');
            const bgRemovalStatus = document.getElementById('bgRemovalStatus');
            const bgRemovalStatusText = document.getElementById('bgRemovalStatusText');
            const customBgContainer = document.getElementById('customBgContainer');
            const customBgCategoryLabel = document.getElementById('customBgCategoryLabel');
            const pokeBgOptions = document.getElementById('pokeBgOptions');
            const yugiBgOptions = document.getElementById('yugiBgOptions');
            const futBgOptions = document.getElementById('futBgOptions');
            const customBgButtons = document.querySelectorAll('.custom-bg-btn');

            // MODE 2: Strip & Sticker Inputs
            const stripFrameButtons = document.querySelectorAll('.strip-frame-btn');
            const stripColorPicker = document.getElementById('stripColorPicker');
            const colorPresetBtns = document.querySelectorAll('.color-preset-btn');
            const stripCaptionInput = document.getElementById('stripCaptionInput');
            const stickerButtons = document.querySelectorAll('.btn-sticker');
            const stickerSizeSlider = document.getElementById('stickerSizeSlider');
            const btnRotateLeft = document.getElementById('btnRotateLeft');
            const btnRotateRight = document.getElementById('btnRotateRight');
            const btnDeleteSticker = document.getElementById('btnDeleteSticker');
            const btnClearAllStickers = document.getElementById('btnClearAllStickers');

            // Canvas & Preview DOM
            const mainCanvas = document.getElementById('mainCanvas');
            const ctx = mainCanvas.getContext('2d');

            const cardPlaceholder = document.getElementById('cardPlaceholder');
            const cardPreviewWrapper = document.getElementById('cardPreviewWrapper');
            const cardPreviewImg = document.getElementById('cardPreviewImg');

            const stripPlaceholder = document.getElementById('stripPlaceholder');
            const stripPreviewWrapper = document.getElementById('stripPreviewWrapper');
            const stripPreviewImg = document.getElementById('stripPreviewImg');

            const previewTimestamp = document.getElementById('previewTimestamp');

            // Feedback
            const feedbackCard = document.getElementById('feedbackCard');
            const feedbackIcon = document.getElementById('feedbackIcon');
            const feedbackTitle = document.getElementById('feedbackTitle');
            const feedbackMessage = document.getElementById('feedbackMessage');
            const feedbackActionArea = document.getElementById('feedbackActionArea');
            const feedbackLink = document.getElementById('feedbackLink');

            // CSRF Token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // ==========================================
            // APPLICATION STATE
            // ==========================================
            let currentStream = null;
            let isMirrored = true;
            let currentEffectId = 'normal';
            let currentMode = 'card'; // 'card' (750x1050) | 'strip' (600x1800)
            let currentTemplate = 'pokebuy'; // 'pokebuy' | 'yugibuy' | 'futbuy'
            let currentStripFrame = 'classic';
            let stripBgColor = '#FFFFFF';
            let isCapturing = false;

            // BACKGROUND REMOVAL STATE
            let isRemoveBgActive = false;
            let currentCustomBg = 'pixel_forest';
            let isProcessingBgRemoval = false;
            let lockedPersonImg = null;

            // KUNCI PERSISTENSI FILTER
            let lockedPhotoImg = null;
            let capturedStripPoses = [];
            let finalCanvasDataUrl = null;

            // STICKER SYSTEM STATE (MODE STRIP)
            let stripStickers = [];
            let selectedStickerId = null;
            let isDraggingSticker = false;

            // REAL-TIME CAMERA PREVIEW LOOP BUFFER (320x240 for 60fps)
            let liveCameraRafId = null;
            const liveWarpBufferCanvas = document.createElement('canvas');
            liveWarpBufferCanvas.width = 320;
            liveWarpBufferCanvas.height = 240;
            const liveWarpBufferCtx = liveWarpBufferCanvas.getContext('2d', { willReadFrequently: true });

            // MediaPipe Selfie Segmentation Object
            let selfieSegmenter = null;
            let isMediaPipeReady = false;
            let segmentationResolve = null;

            function initMediaPipe() {
                try {
                    if (window.SelfieSegmentation) {
                        selfieSegmenter = new window.SelfieSegmentation({
                            locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/selfie_segmentation/${file}`
                        });
                        selfieSegmenter.setOptions({
                            modelSelection: 1,
                            selfieMode: false
                        });
                        selfieSegmenter.onResults(onSelfieSegmentationResults);
                        isMediaPipeReady = true;
                    }
                } catch (e) {
                    console.warn('MediaPipe init note (fallback segmenter will be active):', e);
                }
            }

            function onSelfieSegmentationResults(results) {
                if (segmentationResolve) {
                    segmentationResolve(results);
                    segmentationResolve = null;
                }
            }

            // Audio Synthesizer
            let audioCtx = null;
            function getAudioContext() {
                if (!audioCtx) {
                    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                    if (AudioContextClass) audioCtx = new AudioContextClass();
                }
                if (audioCtx && audioCtx.state === 'suspended') audioCtx.resume();
                return audioCtx;
            }

            function playBeep(freq = 600, duration = 0.12) {
                try {
                    const actx = getAudioContext();
                    if (!actx) return;
                    const osc = actx.createOscillator();
                    const gain = actx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, actx.currentTime);
                    gain.gain.setValueAtTime(0.2, actx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.001, actx.currentTime + duration);
                    osc.connect(gain);
                    gain.connect(actx.destination);
                    osc.start();
                    osc.stop(actx.currentTime + duration);
                } catch (e) {}
            }

            function playShutterSound() {
                try {
                    const actx = getAudioContext();
                    if (!actx) return;
                    const bufferSize = actx.sampleRate * 0.12;
                    const buffer = actx.createBuffer(1, bufferSize, ctx.sampleRate || 44100);
                    const output = buffer.getChannelData(0);
                    for (let i = 0; i < bufferSize; i++) output[i] = Math.random() * 2 - 1;
                    const whiteNoise = actx.createBufferSource();
                    whiteNoise.buffer = buffer;
                    const filter = actx.createBiquadFilter();
                    filter.type = 'bandpass';
                    filter.frequency.value = 1000;
                    const gain = actx.createGain();
                    gain.gain.setValueAtTime(0.65, actx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, actx.currentTime + 0.12);
                    whiteNoise.connect(filter);
                    filter.connect(gain);
                    gain.connect(actx.destination);
                    whiteNoise.start();
                    whiteNoise.stop(actx.currentTime + 0.12);
                } catch (e) {}
            }

            // ============================================================
            // BAGIAN 1: UNIFIED 10 PIXEL & COLOR FILTER ENGINE
            // ============================================================

            function applyUnifiedPixelFilter(targetCtx, w, h, filterId) {
                switch (filterId) {
                    case 'fisheye':      applyCreepySmileFilter(targetCtx, w, h); break;
                    case 'big_head':     applyBigHeadFilter(targetCtx, w, h); break;
                    case 'demon':        applyDemonFilter(targetCtx, w, h); break;
                    case 'cursed':       applyCursedFilter(targetCtx, w, h); break;
                    case 'night_vision': applyNightVisionFilter(targetCtx, w, h); break;
                    case 'alien':        applyAlienFilter(targetCtx, w, h); break;
                    case 'thermal':      applyThermalFilter(targetCtx, w, h); break;
                    case 'horror_vhs':   applyHorrorVhsFilter(targetCtx, w, h); break;
                    case 'noir':         applyNoirFilter(targetCtx, w, h); break;
                    case 'normal':
                    default:
                        // Gambar asli tanpa manipulasi
                        break;
                }
            }

            // 1. Creepy Smile (Pinch & Smile Warp + Pale Spooky Contrast)
            function applyCreepySmileFilter(c, w, h) {
                const imgData = c.getImageData(0, 0, w, h);
                const data32 = new Uint32Array(imgData.data.buffer);
                const copy32 = new Uint32Array(data32);

                const cx = w * 0.5, cy = h * 0.68;
                const rx = w * 0.30, ry = h * 0.18;
                const rxSq = rx * rx, rySq = ry * ry;

                for (let y = 0; y < h; y++) {
                    const dy = y - cy;
                    const rowOffset = y * w;
                    for (let x = 0; x < w; x++) {
                        const dx = x - cx;
                        const normDist = (dx * dx) / rxSq + (dy * dy) / rySq;
                        if (normDist < 1.0) {
                            const fade = 1.0 - normDist;
                            const lift = (ry * 0.48) * fade * (Math.abs(dx) / rx);
                            const stretchX = (x - cx) * (0.80 + 0.20 * (1.0 - fade));
                            const sx = Math.min(w - 1, Math.max(0, Math.round(cx + stretchX)));
                            const sy = Math.min(h - 1, Math.max(0, Math.round(y + lift)));
                            data32[rowOffset + x] = copy32[sy * w + sx];
                        }
                    }
                }

                const data = imgData.data;
                for (let i = 0; i < data.length; i += 4) {
                    let r = data[i], g = data[i + 1], b = data[i + 2];
                    const lum = 0.299 * r + 0.587 * g + 0.114 * b;
                    r = r * 0.72 + lum * 0.28;
                    g = g * 0.72 + lum * 0.28;
                    b = b * 0.72 + lum * 0.28;
                    r = ((r - 128) * 1.55 + 128) * 1.05;
                    g = ((g - 128) * 1.55 + 128) * 1.05;
                    b = ((b - 128) * 1.55 + 128) * 1.05;
                    data[i] = Math.min(255, Math.max(0, r));
                    data[i + 1] = Math.min(255, Math.max(0, g));
                    data[i + 2] = Math.min(255, Math.max(0, b));
                }
                c.putImageData(imgData, 0, 0);
            }

            // 2. Big Head (Radial Bulge Distortion)
            function applyBigHeadFilter(c, w, h) {
                const imgData = c.getImageData(0, 0, w, h);
                const data32 = new Uint32Array(imgData.data.buffer);
                const copy32 = new Uint32Array(data32);

                const cx = w * 0.5, cy = h * 0.38;
                const radius = Math.min(w, h) * 0.58;
                const radiusSq = radius * radius;
                const power = 1.95;

                for (let y = 0; y < h; y++) {
                    const dy = y - cy, dySq = dy * dy, rowOffset = y * w;
                    for (let x = 0; x < w; x++) {
                        const dx = x - cx, distSq = dx * dx + dySq;
                        if (distSq < radiusSq) {
                            const dist = Math.sqrt(distSq);
                            const norm = dist / radius;
                            const newDist = Math.pow(norm, power) * radius;
                            const ratio = dist === 0 ? 0 : newDist / dist;
                            const sx = Math.min(w - 1, Math.max(0, Math.round(cx + dx * ratio)));
                            const sy = Math.min(h - 1, Math.max(0, Math.round(cy + dy * ratio)));
                            data32[rowOffset + x] = copy32[sy * w + sx];
                        }
                    }
                }
                c.putImageData(imgData, 0, 0);
            }

            // 3. Demon / Ghost (Pale Blue, Hollow Dark Shadows & Vignette)
            function applyDemonFilter(c, w, h) {
                const imgData = c.getImageData(0, 0, w, h);
                const data = imgData.data;
                const cx = w * 0.5, cy = h * 0.5;
                const maxDist = Math.hypot(cx, cy);

                for (let y = 0; y < h; y++) {
                    const dy = y - cy;
                    const row = y * w * 4;
                    for (let x = 0; x < w; x++) {
                        const idx = row + x * 4;
                        const r = data[idx], g = data[idx + 1], b = data[idx + 2];
                        const lum = 0.299 * r + 0.587 * g + 0.114 * b;

                        let nr, ng, nb;
                        if (lum < 95) {
                            const f = (lum / 95) * 0.40;
                            nr = lum * f * 0.7;
                            ng = lum * f * 0.7;
                            nb = lum * f * 1.3;
                        } else {
                            const f = ((lum - 95) / 160);
                            nr = 130 + f * 90;
                            ng = 145 + f * 95;
                            nb = 180 + f * 75;
                        }

                        const dist = Math.hypot(x - cx, dy);
                        const vig = Math.max(0.18, 1.0 - (dist / maxDist) * 0.78);

                        data[idx] = Math.min(255, Math.max(0, Math.round(nr * vig)));
                        data[idx + 1] = Math.min(255, Math.max(0, Math.round(ng * vig)));
                        data[idx + 2] = Math.min(255, Math.max(0, Math.round(nb * vig)));
                    }
                }
                c.putImageData(imgData, 0, 0);
            }

            // 4. Cursed / Deep Fried (Extreme Saturation, Hard Contrast & Coarse Noise)
            function applyCursedFilter(c, w, h) {
                const imgData = c.getImageData(0, 0, w, h);
                const data = imgData.data;

                for (let y = 0; y < h; y++) {
                    const row = y * w * 4;
                    for (let x = 0; x < w; x++) {
                        const idx = row + x * 4;
                        let r = data[idx], g = data[idx + 1], b = data[idx + 2];
                        const avg = (r + g + b) / 3;

                        r = avg + (r - avg) * 3.8;
                        g = avg + (g - avg) * 3.8;
                        b = avg + (b - avg) * 3.8;

                        r = (r - 128) * 2.5 + 128;
                        g = (g - 128) * 2.5 + 128;
                        b = (b - 128) * 2.5 + 128;

                        const noise = ((Math.sin(x * 12.9898 + y * 78.233) * 43758.5453) % 1) * 55 - 27;
                        r += noise + 10;
                        g += noise;
                        b += noise - 10;

                        data[idx] = Math.min(255, Math.max(0, Math.round(r)));
                        data[idx + 1] = Math.min(255, Math.max(0, Math.round(g)));
                        data[idx + 2] = Math.min(255, Math.max(0, Math.round(b)));
                    }
                }
                c.putImageData(imgData, 0, 0);
            }

            // 5. Night Vision / Matrix (Green Neon Luminance + Horizontal Scanlines)
            function applyNightVisionFilter(c, w, h) {
                const imgData = c.getImageData(0, 0, w, h);
                const data = imgData.data;
                const cx = w * 0.5, cy = h * 0.5;
                const maxDist = Math.hypot(cx, cy);

                for (let y = 0; y < h; y++) {
                    const isScanline = (y % 3 === 0);
                    const row = y * w * 4;
                    for (let x = 0; x < w; x++) {
                        const idx = row + x * 4;
                        const lum = 0.299 * data[idx] + 0.587 * data[idx + 1] + 0.114 * data[idx + 2];

                        let r = lum * 0.10;
                        let g = lum * 1.45 + 12;
                        let b = lum * 0.15;

                        if (isScanline) g *= 0.65;

                        const dist = Math.hypot(x - cx, y - cy);
                        const vig = Math.max(0.15, 1.0 - (dist / maxDist) * 0.85);

                        data[idx] = Math.min(255, Math.max(0, Math.round(r * vig)));
                        data[idx + 1] = Math.min(255, Math.max(0, Math.round(g * vig)));
                        data[idx + 2] = Math.min(255, Math.max(0, Math.round(b * vig)));
                    }
                }
                c.putImageData(imgData, 0, 0);
            }

            // 6. Alien / Invert (Invert + Swap Red & Blue Channels)
            function applyAlienFilter(c, w, h) {
                const imgData = c.getImageData(0, 0, w, h);
                const data = imgData.data;

                for (let i = 0; i < data.length; i += 4) {
                    const invR = 255 - data[i];
                    const invG = 255 - data[i + 1];
                    const invB = 255 - data[i + 2];

                    data[i] = invB;
                    data[i + 1] = Math.min(255, Math.round(invG * 1.15));
                    data[i + 2] = invR;
                }
                c.putImageData(imgData, 0, 0);
            }

            // 7. Thermal Sensor (Heatmap Color Palette Mapping)
            function applyThermalFilter(c, w, h) {
                const imgData = c.getImageData(0, 0, w, h);
                const data = imgData.data;

                for (let i = 0; i < data.length; i += 4) {
                    const lum = Math.round(0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2]);
                    const lutIdx = Math.min(255, Math.max(0, lum)) * 3;
                    data[i] = THERMAL_LUT[lutIdx];
                    data[i + 1] = THERMAL_LUT[lutIdx + 1];
                    data[i + 2] = THERMAL_LUT[lutIdx + 2];
                }
                c.putImageData(imgData, 0, 0);
            }

            // 8. Horror VHS / Glitch (Chromatic Aberration + Static Noise & Scanlines)
            function applyHorrorVhsFilter(c, w, h) {
                const imgData = c.getImageData(0, 0, w, h);
                const data = imgData.data;
                const copy = new Uint8ClampedArray(data);
                const shift = 8;

                for (let y = 0; y < h; y++) {
                    const isGlitchRow = (y % 43 === 0 || y % 79 === 0);
                    const glitchShift = isGlitchRow ? Math.round(Math.sin(y) * 14) : 0;
                    const isDarkScanline = (y % 4 === 0);
                    const row = y * w * 4;

                    for (let x = 0; x < w; x++) {
                        const idx = row + x * 4;
                        const rx = Math.max(0, Math.min(w - 1, x - shift + glitchShift));
                        const bx = Math.max(0, Math.min(w - 1, x + shift + glitchShift));

                        let r = copy[row + rx * 4];
                        let g = copy[idx + 1];
                        let b = copy[row + bx * 4 + 2];

                        const lum = 0.299 * r + 0.587 * g + 0.114 * b;
                        r = r * 0.70 + lum * 0.30;
                        g = g * 0.70 + lum * 0.30;
                        b = b * 0.70 + lum * 0.30;

                        if (isDarkScanline) {
                            r *= 0.75; g *= 0.75; b *= 0.75;
                        }

                        if (Math.random() < 0.04) {
                            const noise = Math.random() * 80;
                            r = Math.min(255, r + noise);
                            g = Math.min(255, g + noise);
                            b = Math.min(255, b + noise);
                        }

                        data[idx] = Math.round(r);
                        data[idx + 1] = Math.round(g);
                        data[idx + 2] = Math.round(b);
                    }
                }
                c.putImageData(imgData, 0, 0);
            }

            // 9. Noir Thriller (Extreme S-Curve B&W + Dramatic Vignette)
            function applyNoirFilter(c, w, h) {
                const imgData = c.getImageData(0, 0, w, h);
                const data = imgData.data;
                const cx = w * 0.5, cy = h * 0.5;
                const maxDist = Math.hypot(cx, cy);

                for (let y = 0; y < h; y++) {
                    const dy = y - cy;
                    const row = y * w * 4;
                    for (let x = 0; x < w; x++) {
                        const idx = row + x * 4;
                        const lum = 0.299 * data[idx] + 0.587 * data[idx + 1] + 0.114 * data[idx + 2];

                        const norm = lum / 255;
                        let s;
                        if (norm < 0.5) {
                            s = 4 * norm * norm * norm;
                        } else {
                            s = 1 - Math.pow(-2 * norm + 2, 3) / 2;
                        }
                        let val = s * 255;

                        const dist = Math.hypot(x - cx, dy);
                        const vig = Math.max(0.1, 1.0 - (dist / maxDist) * 0.82);
                        val = Math.min(255, Math.max(0, Math.round(val * vig)));

                        data[idx] = val;
                        data[idx + 1] = val;
                        data[idx + 2] = val;
                    }
                }
                c.putImageData(imgData, 0, 0);
            }

            // Real-time Camera Preview Loop: Menjalankan Unified Pixel Engine
            function startLiveCameraLoop() {
                if (liveCameraRafId) cancelAnimationFrame(liveCameraRafId);

                function renderLiveFrame() {
                    if (!currentStream || webcam.paused || webcam.ended) {
                        liveCameraRafId = requestAnimationFrame(renderLiveFrame);
                        return;
                    }

                    const cw = liveCameraCanvas.width || 640;
                    const ch = liveCameraCanvas.height || 480;
                    const bw = liveWarpBufferCanvas.width;
                    const bh = liveWarpBufferCanvas.height;

                    // 1. Draw webcam ke downsampled buffer
                    liveWarpBufferCtx.drawImage(webcam, 0, 0, bw, bh);

                    // 2. Terapkan unified pixel filter
                    if (currentEffectId !== 'normal') {
                        applyUnifiedPixelFilter(liveWarpBufferCtx, bw, bh, currentEffectId);
                    }

                    // 3. Blit ke live camera canvas
                    liveCameraCtx.drawImage(liveWarpBufferCanvas, 0, 0, cw, ch);

                    liveCameraRafId = requestAnimationFrame(renderLiveFrame);
                }
                liveCameraRafId = requestAnimationFrame(renderLiveFrame);
            }

            // Inisialisasi Webcam
            async function initCamera() {
                updateCameraStatus('loading', 'Menghubungkan webcam...');
                cameraFallback.classList.add('hidden');

                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    showCameraError('Browser ini tidak mendukung WebRTC camera.');
                    return;
                }

                if (currentStream) {
                    currentStream.getTracks().forEach(track => track.stop());
                }

                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        video: { width: { ideal: 1280 }, height: { ideal: 720 }, facingMode: 'user' },
                        audio: false
                    });
                    currentStream = stream;
                    webcam.srcObject = stream;
                    webcam.onloadedmetadata = () => {
                        webcam.play();
                                                const vw = webcam.videoWidth || 1280;
                        const vh = webcam.videoHeight || 720;
                        liveCameraCanvas.width = vw;
                        liveCameraCanvas.height = vh;
                        liveWarpBufferCanvas.width = 320;
                        liveWarpBufferCanvas.height = Math.round(320 * (vh / vw));
                        if (liveCameraCanvas.parentElement) {
                            liveCameraCanvas.parentElement.style.aspectRatio = vw + ' / ' + vh;
                        }
                        updateCameraStatus('active', 'Kamera Aktif');
                        startLiveCameraLoop();
                    };
                } catch (err) {
                    showCameraError('Gagal mengakses kamera. Mohon izinkan akses webcam pada browser.');
                }
            }

            function updateCameraStatus(status, text) {
                cameraStatusText.textContent = text;
                if (status === 'active') {
                    cameraStatusDot.className = 'w-2 h-2 rounded-full bg-emerald-400';
                    cameraStatusBadge.className = 'flex items-center gap-2 text-xs font-medium px-3 py-1.5 rounded-full bg-emerald-950/60 text-emerald-300 border border-emerald-800/60';
                } else if (status === 'loading') {
                    cameraStatusDot.className = 'w-2 h-2 rounded-full bg-amber-400 animate-pulse';
                    cameraStatusBadge.className = 'flex items-center gap-2 text-xs font-medium px-3 py-1.5 rounded-full bg-amber-950/60 text-amber-300 border border-amber-800/60';
                } else {
                    cameraStatusDot.className = 'w-2 h-2 rounded-full bg-rose-500';
                    cameraStatusBadge.className = 'flex items-center gap-2 text-xs font-medium px-3 py-1.5 rounded-full bg-rose-950/60 text-rose-300 border border-rose-800/60';
                }
            }

            function showCameraError(msg) {
                updateCameraStatus('error', 'Kamera Terputus');
                fallbackMessage.textContent = msg;
                cameraFallback.classList.remove('hidden');
            }

            btnRetryCamera.addEventListener('click', initCamera);

            // Mirror Toggle
            btnToggleMirror.addEventListener('click', () => {
                isMirrored = !isMirrored;
                if (isMirrored) {
                    liveCameraCanvas.classList.add('video-mirrored');
                    btnToggleMirror.querySelector('span').textContent = 'Mirror On';
                } else {
                    liveCameraCanvas.classList.remove('video-mirrored');
                    btnToggleMirror.querySelector('span').textContent = 'Mirror Off';
                }
            });

            // Ganti Filter Efek
            function applyEffect(effectId) {
                if (!EFFECTS[effectId]) return;
                currentEffectId = effectId;
                const effect = EFFECTS[effectId];

                if (effect.atmosphereClass) {
                    effectAtmosphereOverlay.className = 'absolute inset-0 pointer-events-none z-10 transition-all duration-200 ' + effect.atmosphereClass;
                    effectAtmosphereOverlay.classList.remove('hidden');
                } else {
                    effectAtmosphereOverlay.className = 'hidden absolute inset-0 pointer-events-none z-10 transition-all duration-200';
                }

                onScreenEffectTag.textContent = effect.icon + ' ' + effect.name;
                filterDropdown.value = effectId;

                filterCards.forEach(card => {
                    if (card.dataset.effect === effectId) {
                        card.className = 'filter-card active p-1.5 rounded-lg border text-center text-[10px] font-bold bg-amber-500 border-amber-400 text-slate-950';
                    } else {
                        card.className = 'filter-card p-1.5 rounded-lg border text-center text-[10px] font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900';
                    }
                });

                filterLockText.textContent = `Filter: ${effect.name} (Terkunci)`;
            }

            filterCards.forEach(c => c.addEventListener('click', () => applyEffect(c.dataset.effect)));
            filterDropdown.addEventListener('change', (e) => applyEffect(e.target.value));

            // ============================================================
            // HELPER PROPORSIONAL ANTI-GEPENG (CENTER CROP)
            // ============================================================
            function drawImageCover(targetCtx, img, x, y, w, h) {
                if (!img) return;
                const imgW = img.naturalWidth || img.videoWidth || img.width;
                const imgH = img.naturalHeight || img.videoHeight || img.height;
                if (!imgW || !imgH) return;

                const imgRatio = imgW / imgH;
                const targetRatio = w / h;
                let sx, sy, sw, sh;

                if (imgRatio > targetRatio) {
                    sh = imgH;
                    sw = imgH * targetRatio;
                    sx = (imgW - sw) / 2;
                    sy = 0;
                } else {
                    sw = imgW;
                    sh = imgW / targetRatio;
                    sx = 0;
                    sy = (imgH - sh) / 2;
                }

                const isUserSubject = (typeof lockedPersonImg !== 'undefined' && img === lockedPersonImg) ||
                                      (typeof lockedPhotoImg !== 'undefined' && img === lockedPhotoImg);

                if (isUserSubject && window.userFaceTransform) {
                    const t = window.userFaceTransform;
                    targetCtx.save();
                    targetCtx.beginPath();
                    targetCtx.rect(x, y, w, h);
                    targetCtx.clip();

                    const drawW = w * t.zoom;
                    const drawH = h * t.zoom;
                    const drawX = x + (w - drawW) / 2 + (t.x * (w / 200));
                    const drawY = y + (h - drawH) / 2 + (t.y * (h / 200));

                    targetCtx.drawImage(img, sx, sy, sw, sh, drawX, drawY, drawW, drawH);
                    targetCtx.restore();
                } else {
                    const isTcgPerson = (typeof lockedPersonImg !== 'undefined' && img === lockedPersonImg) ||
                                    (typeof lockedPhotoImg !== 'undefined' && img === lockedPhotoImg);
                if (isTcgPerson && window.tcgFaceAdj) {
                    const adj = window.tcgFaceAdj;
                    targetCtx.save();
                    targetCtx.beginPath();
                    targetCtx.rect(x, y, w, h);
                    targetCtx.clip();
                    const dw = w * adj.zoom;
                    const dh = h * adj.zoom;
                    const dx = x + (w - dw) / 2 + (adj.x * (w / 180));
                    const dy = y + (h - dh) / 2 + (adj.y * (h / 180));
                    targetCtx.drawImage(img, sx, sy, sw, sh, dx, dy, dw, dh);
                    targetCtx.restore();
                } else {
                    targetCtx.drawImage(img, sx, sy, sw, sh, x, y, w, h);
                }
                }
            }

            // ============================================================
            // PIPELINE HAPUS BACKGROUND & CUSTOM BACKGROUNDS
            // ============================================================

            async function generatePersonCutout(sourceCanvas) {
                const w = sourceCanvas.width;
                const h = sourceCanvas.height;

                if (isMediaPipeReady && selfieSegmenter) {
                    try {
                        const results = await new Promise((resolve, reject) => {
                            segmentationResolve = resolve;
                            const timer = setTimeout(() => {
                                if (segmentationResolve) {
                                    segmentationResolve = null;
                                    reject(new Error('MediaPipe timeout'));
                                }
                            }, 4500);
                            selfieSegmenter.send({ image: sourceCanvas }).catch(err => {
                                clearTimeout(timer);
                                if (segmentationResolve) {
                                    segmentationResolve = null;
                                    reject(err);
                                }
                            });
                        });

                        if (results && results.segmentationMask) {
                            const outCanvas = document.createElement('canvas');
                            outCanvas.width = w;
                            outCanvas.height = h;
                            const oCtx = outCanvas.getContext('2d');
                            oCtx.drawImage(sourceCanvas, 0, 0, w, h);
                            oCtx.globalCompositeOperation = 'destination-in';
                            oCtx.drawImage(results.segmentationMask, 0, 0, w, h);
                            oCtx.globalCompositeOperation = 'source-over';

                            const outImg = new Image();
                            outImg.src = outCanvas.toDataURL('image/png');
                            await new Promise(r => outImg.onload = r);
                            return outImg;
                        }
                    } catch (e) {
                        console.warn('MediaPipe timeout/error, fallback ke Smart Silhouette:', e);
                    }
                }

                return runSmartSilhouetteSegmentation(sourceCanvas);
            }

            async function runSmartSilhouetteSegmentation(sourceCanvas) {
                const w = sourceCanvas.width;
                const h = sourceCanvas.height;
                const outCanvas = document.createElement('canvas');
                outCanvas.width = w;
                outCanvas.height = h;
                const oCtx = outCanvas.getContext('2d');
                oCtx.drawImage(sourceCanvas, 0, 0, w, h);

                const imgData = oCtx.getImageData(0, 0, w, h);
                const data = imgData.data;

                let bgR = 0, bgG = 0, bgB = 0, sampleCount = 0;
                const sampleBox = Math.min(40, Math.floor(w * 0.1));
                for (let y = 0; y < sampleBox; y++) {
                    for (let x = 0; x < sampleBox; x++) {
                        const idx = (y * w + x) * 4;
                        bgR += data[idx]; bgG += data[idx + 1]; bgB += data[idx + 2];
                        sampleCount++;
                    }
                    for (let x = w - sampleBox; x < w; x++) {
                        const idx = (y * w + x) * 4;
                        bgR += data[idx]; bgG += data[idx + 1]; bgB += data[idx + 2];
                        sampleCount++;
                    }
                }
                bgR /= sampleCount; bgG /= sampleCount; bgB /= sampleCount;

                const cx = w * 0.5, cy = h * 0.52;
                const rx = w * 0.42, ry = h * 0.50;

                for (let y = 0; y < h; y++) {
                    const dy = y - cy;
                    const rowOffset = y * w * 4;
                    for (let x = 0; x < w; x++) {
                        const dx = x - cx;
                        const idx = rowOffset + x * 4;
                        const r = data[idx], g = data[idx + 1], b = data[idx + 2];

                        const dColor = Math.sqrt((r - bgR) ** 2 + (g - bgG) ** 2 + (b - bgB) ** 2);
                        const ellipDist = (dx * dx) / (rx * rx) + (dy * dy) / (ry * ry);

                        let alpha = 255;
                        if (ellipDist > 1.25) {
                            alpha = 0;
                        } else if (ellipDist > 0.85) {
                            const fade = (1.25 - ellipDist) / 0.40;
                            alpha = Math.min(255, Math.max(0, Math.round(255 * fade * Math.min(1, dColor / 32))));
                        } else {
                            if (ellipDist > 0.60 && dColor < 26) {
                                alpha = Math.min(255, Math.max(0, Math.round(255 * (dColor / 26))));
                            }
                        }
                        data[idx + 3] = alpha;
                    }
                }

                oCtx.putImageData(imgData, 0, 0);
                const outImg = new Image();
                outImg.src = outCanvas.toDataURL('image/png');
                await new Promise(r => outImg.onload = r);
                return outImg;
            }

            // Toggle Hapus Background Handler
            toggleRemoveBg.addEventListener('change', async () => {
                isRemoveBgActive = toggleRemoveBg.checked;
                if (isRemoveBgActive) {
                    customBgContainer.classList.remove('hidden');
                    updateCustomBgSelectorUI();

                    if (lockedPhotoImg && !lockedPersonImg && !isProcessingBgRemoval) {
                        isProcessingBgRemoval = true;
                        bgRemovalStatus.classList.remove('hidden');
                        bgRemovalStatusText.textContent = 'Memproses pemisahan background subjek...';

                        try {
                            const sourceCanvas = document.createElement('canvas');
                            sourceCanvas.width = lockedPhotoImg.naturalWidth || 1280;
                            sourceCanvas.height = lockedPhotoImg.naturalHeight || 720;
                            const sCtx = sourceCanvas.getContext('2d');
                            sCtx.drawImage(lockedPhotoImg, 0, 0);

                            lockedPersonImg = await generatePersonCutout(sourceCanvas);
                            bgRemovalStatus.classList.add('hidden');
                            renderCanvas();
                        } catch (err) {
                            console.error(err);
                            bgRemovalStatusText.textContent = 'Gagal memisahkan background.';
                            setTimeout(() => bgRemovalStatus.classList.add('hidden'), 2000);
                        } finally {
                            isProcessingBgRemoval = false;
                        }
                    } else if (lockedPhotoImg) {
                        renderCanvas();
                    }
                } else {
                    customBgContainer.classList.add('hidden');
                    if (lockedPhotoImg) renderCanvas();
                }
            });

            customBgButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const parent = btn.closest('#pokeBgOptions, #yugiBgOptions, #futBgOptions');
                    if (parent) {
                        parent.querySelectorAll('.custom-bg-btn').forEach(b => {
                            b.classList.remove('active', 'bg-amber-500', 'border-amber-300', 'text-slate-950', 'font-bold');
                            b.classList.add('bg-[#FFFDF7]', 'border-slate-700', 'text-slate-600');
                        });
                        btn.classList.add('active', 'bg-amber-500', 'border-amber-300', 'text-slate-950', 'font-bold');
                        btn.classList.remove('bg-[#FFFDF7]', 'border-slate-700', 'text-slate-600');
                        currentCustomBg = btn.dataset.bg;
                        if (lockedPhotoImg) renderCanvas();
                    }
                });
            });

            function updateCustomBgSelectorUI() {
                pokeBgOptions.classList.add('hidden');
                yugiBgOptions.classList.add('hidden');
                futBgOptions.classList.add('hidden');

                if (currentTemplate === 'pokebuy') {
                    pokeBgOptions.classList.remove('hidden');
                    customBgCategoryLabel.textContent = 'PokéBuy';
                    const activeBtn = pokeBgOptions.querySelector('.custom-bg-btn.active');
                    if (activeBtn) currentCustomBg = activeBtn.dataset.bg;
                } else if (currentTemplate === 'yugibuy') {
                    yugiBgOptions.classList.remove('hidden');
                    customBgCategoryLabel.textContent = 'Yu-Gi-Buy!';
                    const activeBtn = yugiBgOptions.querySelector('.custom-bg-btn.active');
                    if (activeBtn) currentCustomBg = activeBtn.dataset.bg;
                } else if (currentTemplate === 'futbuy') {
                    futBgOptions.classList.remove('hidden');
                    customBgCategoryLabel.textContent = 'BuyUltimate';
                    const activeBtn = futBgOptions.querySelector('.custom-bg-btn.active');
                    if (activeBtn) currentCustomBg = activeBtn.dataset.bg;
                }
            }

            // Procedural Custom Backgrounds
            function drawCustomBackground(tCtx, bgKey, x, y, w, h) {
                tCtx.save();
                tCtx.beginPath();
                tCtx.rect(x, y, w, h);
                tCtx.clip();

                switch (bgKey) {
                    case 'pixel_forest':
                        const sky = tCtx.createLinearGradient(x, y, x, y + h);
                        sky.addColorStop(0, '#38BDF8');
                        sky.addColorStop(0.55, '#BAE6FD');
                        sky.addColorStop(1, '#86EFAC');
                        tCtx.fillStyle = sky;
                        tCtx.fillRect(x, y, w, h);

                        drawPixelCloud(tCtx, x + w * 0.12, y + h * 0.12, 65, 22);
                        drawPixelCloud(tCtx, x + w * 0.65, y + h * 0.20, 80, 26);

                        tCtx.fillStyle = '#22C55E';
                        tCtx.beginPath();
                        tCtx.arc(x + w * 0.25, y + h * 0.95, w * 0.55, 0, Math.PI * 2);
                        tCtx.fill();

                        tCtx.fillStyle = '#16A34A';
                        tCtx.beginPath();
                        tCtx.arc(x + w * 0.80, y + h * 1.05, w * 0.65, 0, Math.PI * 2);
                        tCtx.fill();

                        drawPixelTree(tCtx, x + w * 0.08, y + h * 0.48, 48, 95);
                        drawPixelTree(tCtx, x + w * 0.82, y + h * 0.44, 55, 105);
                        drawPixelTree(tCtx, x + w * 0.24, y + h * 0.58, 38, 75);
                        break;

                    case 'stadium_arena':
                        const arenaSky = tCtx.createLinearGradient(x, y, x, y + h);
                        arenaSky.addColorStop(0, '#020617');
                        arenaSky.addColorStop(0.4, '#0F172A');
                        arenaSky.addColorStop(0.7, '#1E293B');
                        arenaSky.addColorStop(1, '#064E3B');
                        tCtx.fillStyle = arenaSky;
                        tCtx.fillRect(x, y, w, h);

                        drawSpotlightBeam(tCtx, x, y, x + w * 0.45, y + h * 0.75, '#38BDF8', 0.25);
                        drawSpotlightBeam(tCtx, x + w, y, x + w * 0.55, y + h * 0.75, '#F59E0B', 0.25);

                        tCtx.save();
                        tCtx.translate(x + w / 2, y + h * 0.85);
                        tCtx.scale(1, 0.35);
                        tCtx.beginPath();
                        tCtx.arc(0, 0, w * 0.46, 0, Math.PI * 2);
                        tCtx.fillStyle = '#064E3B';
                        tCtx.fill();
                        tCtx.strokeStyle = '#38BDF8';
                        tCtx.lineWidth = 14;
                        tCtx.stroke();
                        tCtx.beginPath();
                        tCtx.arc(0, 0, w * 0.20, 0, Math.PI * 2);
                        tCtx.strokeStyle = '#FACC15';
                        tCtx.lineWidth = 8;
                        tCtx.stroke();
                        tCtx.restore();
                        break;

                    case 'lightning_sky':
                        const storm = tCtx.createLinearGradient(x, y, x, y + h);
                        storm.addColorStop(0, '#1E1B4B');
                        storm.addColorStop(0.5, '#4C1D95');
                        storm.addColorStop(1, '#2E1065');
                        tCtx.fillStyle = storm;
                        tCtx.fillRect(x, y, w, h);

                        drawLightningBolt(tCtx, x + w * 0.22, y, x + w * 0.48, y + h * 0.75, '#FEF08A');
                        drawLightningBolt(tCtx, x + w * 0.82, y, x + w * 0.58, y + h * 0.82, '#67E8F9');
                        break;

                    case 'outer_space':
                        tCtx.fillStyle = '#030712';
                        tCtx.fillRect(x, y, w, h);

                        const nebula = tCtx.createRadialGradient(x + w * 0.65, y + h * 0.35, 10, x + w * 0.65, y + h * 0.35, w * 0.55);
                        nebula.addColorStop(0, 'rgba(168, 85, 247, 0.55)');
                        nebula.addColorStop(0.5, 'rgba(59, 130, 246, 0.25)');
                        nebula.addColorStop(1, 'rgba(0,0,0,0)');
                        tCtx.fillStyle = nebula;
                        tCtx.fillRect(x, y, w, h);

                        drawRandomStars(tCtx, x, y, w, h, 65);
                        drawRingedPlanet(tCtx, x + w * 0.20, y + h * 0.25, 28, '#F59E0B');
                        break;

                    case 'magic_circle':
                        const arcane = tCtx.createRadialGradient(x + w / 2, y + h / 2, 20, x + w / 2, y + h / 2, w * 0.8);
                        arcane.addColorStop(0, '#291405');
                        arcane.addColorStop(1, '#0C0602');
                        tCtx.fillStyle = arcane;
                        tCtx.fillRect(x, y, w, h);
                        drawMagicCircle(tCtx, x + w / 2, y + h / 2, Math.min(w, h) * 0.44);
                        break;

                    case 'dark_dimension':
                        tCtx.fillStyle = '#050209';
                        tCtx.fillRect(x, y, w, h);
                        drawDarkVortex(tCtx, x + w / 2, y + h / 2, Math.min(w, h) * 0.52);
                        break;

                    case 'hellfire':
                        const lava = tCtx.createLinearGradient(x, y, x, y + h);
                        lava.addColorStop(0, '#180303');
                        lava.addColorStop(0.5, '#450A0A');
                        lava.addColorStop(1, '#7F1D1D');
                        tCtx.fillStyle = lava;
                        tCtx.fillRect(x, y, w, h);
                        drawHellfireFlames(tCtx, x, y, w, h);
                        break;

                    case 'holo_foil':
                        drawHoloFoil(tCtx, x, y, w, h);
                        break;

                    case 'night_stadium':
                        drawFutStadium(tCtx, x, y, w, h);
                        break;

                    case 'player_tunnel':
                        drawPlayerTunnel(tCtx, x, y, w, h);
                        break;

                    case 'gold_confetti':
                        drawGoldConfetti(tCtx, x, y, w, h);
                        break;

                    case 'transparent':
                    default:
                        tCtx.fillStyle = '#090D16';
                        tCtx.fillRect(x, y, w, h);
                        break;
                }

                tCtx.restore();
            }

            function drawPixelCloud(c, cx, cy, cw, ch) {
                c.save();
                c.fillStyle = '#FFFFFF';
                c.fillRect(cx, cy + ch * 0.4, cw, ch * 0.6);
                c.fillRect(cx + cw * 0.15, cy + ch * 0.15, cw * 0.65, ch * 0.85);
                c.fillRect(cx + cw * 0.35, cy, cw * 0.35, ch);
                c.restore();
            }

            function drawPixelTree(c, tx, ty, tw, th) {
                c.save();
                c.fillStyle = '#78350F';
                c.fillRect(tx + tw * 0.38, ty + th * 0.72, tw * 0.24, th * 0.28);
                c.fillStyle = '#15803D';
                c.beginPath();
                c.moveTo(tx + tw / 2, ty + th * 0.4);
                c.lineTo(tx, ty + th * 0.75);
                c.lineTo(tx + tw, ty + th * 0.75);
                c.fill();
                c.fillStyle = '#16A34A';
                c.beginPath();
                c.moveTo(tx + tw / 2, ty + th * 0.2);
                c.lineTo(tx + tw * 0.12, ty + th * 0.52);
                c.lineTo(tx + tw * 0.88, ty + th * 0.52);
                c.fill();
                c.fillStyle = '#22C55E';
                c.beginPath();
                c.moveTo(tx + tw / 2, ty);
                c.lineTo(tx + tw * 0.22, ty + th * 0.32);
                c.lineTo(tx + tw * 0.78, ty + th * 0.32);
                c.fill();
                c.restore();
            }

            function drawSpotlightBeam(c, sx, sy, tx, ty, color, alpha) {
                c.save();
                const grad = c.createLinearGradient(sx, sy, tx, ty);
                grad.addColorStop(0, color);
                grad.addColorStop(1, 'rgba(0,0,0,0)');
                c.fillStyle = grad;
                c.globalAlpha = alpha;
                c.beginPath();
                c.moveTo(sx, sy);
                c.lineTo(tx - 70, ty);
                c.lineTo(tx + 70, ty);
                c.closePath();
                c.fill();
                c.restore();
            }

            function drawLightningBolt(c, sx, sy, ex, ey, color) {
                c.save();
                c.strokeStyle = color;
                c.lineWidth = 3.5;
                c.shadowColor = color;
                c.shadowBlur = 16;
                c.beginPath();
                c.moveTo(sx, sy);
                const steps = 6;
                for (let i = 1; i <= steps; i++) {
                    const targetX = sx + ((ex - sx) / steps) * i + (Math.sin(i * 3.7) * 24);
                    const targetY = sy + ((ey - sy) / steps) * i;
                    c.lineTo(targetX, targetY);
                }
                c.stroke();
                c.restore();
            }

            function drawRandomStars(c, bx, by, bw, bh, count) {
                c.save();
                c.fillStyle = '#FFFFFF';
                for (let i = 0; i < count; i++) {
                    const px = bx + ((i * 47) % bw);
                    const py = by + ((i * 83) % bh);
                    const size = (i % 3) + 1;
                    c.globalAlpha = 0.4 + ((i % 5) * 0.12);
                    c.fillRect(px, py, size, size);
                }
                c.restore();
            }

            function drawRingedPlanet(c, cx, cy, r, color) {
                c.save();
                c.beginPath();
                c.arc(cx, cy, r, 0, Math.PI * 2);
                c.fillStyle = color;
                c.fill();
                c.strokeStyle = '#FEF08A';
                c.lineWidth = 2;
                c.stroke();

                c.translate(cx, cy);
                c.rotate(-Math.PI / 6);
                c.beginPath();
                c.ellipse(0, 0, r * 1.8, r * 0.45, 0, 0, Math.PI * 2);
                c.strokeStyle = '#FCD34D';
                c.lineWidth = 3.5;
                c.stroke();
                c.restore();
            }

            function drawMagicCircle(c, cx, cy, r) {
                c.save();
                c.strokeStyle = '#FBBF24';
                c.lineWidth = 2.5;
                c.shadowColor = '#F59E0B';
                c.shadowBlur = 15;

                c.beginPath(); c.arc(cx, cy, r, 0, Math.PI * 2); c.stroke();
                c.beginPath(); c.arc(cx, cy, r * 0.88, 0, Math.PI * 2); c.stroke();
                c.beginPath(); c.arc(cx, cy, r * 0.58, 0, Math.PI * 2); c.stroke();

                for (let t = 0; t < 2; t++) {
                    c.beginPath();
                    const offset = (Math.PI / 3) * t;
                    for (let i = 0; i < 3; i++) {
                        const ang = offset + (i * 2 * Math.PI) / 3;
                        const x = cx + Math.cos(ang) * (r * 0.85);
                        const y = cy + Math.sin(ang) * (r * 0.85);
                        if (i === 0) c.moveTo(x, y); else c.lineTo(x, y);
                    }
                    c.closePath();
                    c.stroke();
                }

                for (let i = 0; i < 12; i++) {
                    const ang = (i * 2 * Math.PI) / 12;
                    c.beginPath();
                    c.moveTo(cx + Math.cos(ang) * (r * 0.88), cy + Math.sin(ang) * (r * 0.88));
                    c.lineTo(cx + Math.cos(ang) * r, cy + Math.sin(ang) * r);
                    c.stroke();
                }
                c.restore();
            }

            function drawDarkVortex(c, cx, cy, maxR) {
                c.save();
                for (let i = 0; i < 14; i++) {
                    c.strokeStyle = i % 2 === 0 ? '#9333EA' : '#2563EB';
                    c.lineWidth = 2.5;
                    c.beginPath();
                    for (let a = 0; a < Math.PI * 3; a += 0.2) {
                        const r = (a / (Math.PI * 3)) * maxR;
                        const ang = a + (i * Math.PI / 7);
                        const x = cx + Math.cos(ang) * r;
                        const y = cy + Math.sin(ang) * r;
                        if (a === 0) c.moveTo(x, y); else c.lineTo(x, y);
                    }
                    c.stroke();
                }
                c.restore();
            }

            function drawHellfireFlames(c, x, y, w, h) {
                c.save();
                const colors = ['#7F1D1D', '#DC2626', '#EA580C', '#FBBF24'];
                for (let layer = 0; layer < 4; layer++) {
                    c.fillStyle = colors[layer];
                    c.globalAlpha = 0.85;
                    c.beginPath();
                    c.moveTo(x, y + h);
                    const tongueH = h * (0.45 + layer * 0.12);
                    for (let stepX = 0; stepX <= w; stepX += w / 5) {
                        const peakY = y + h - tongueH * (0.7 + (Math.sin(stepX * 0.05 + layer) * 0.3));
                        c.quadraticCurveTo(x + stepX - (w / 10), peakY, x + stepX, y + h);
                    }
                    c.closePath();
                    c.fill();
                }
                c.restore();
            }

            function drawHoloFoil(c, x, y, w, h) {
                c.save();
                const grad = c.createLinearGradient(x, y, x + w, y + h);
                grad.addColorStop(0, 'rgba(239, 68, 68, 0.55)');
                grad.addColorStop(0.25, 'rgba(234, 179, 8, 0.55)');
                grad.addColorStop(0.5, 'rgba(34, 197, 94, 0.55)');
                grad.addColorStop(0.75, 'rgba(6, 182, 212, 0.55)');
                grad.addColorStop(1, 'rgba(168, 85, 247, 0.55)');
                c.fillStyle = grad;
                c.fillRect(x, y, w, h);
                c.restore();
            }

            function drawFutStadium(c, x, y, w, h) {
                c.save();
                const sky = c.createLinearGradient(x, y, x, y + h);
                sky.addColorStop(0, '#090D16');
                sky.addColorStop(0.4, '#0F172A');
                sky.addColorStop(1, '#064E3B');
                c.fillStyle = sky;
                c.fillRect(x, y, w, h);

                drawSpotlightBeam(c, x + w * 0.1, y, x + w * 0.45, y + h * 0.8, '#FFFFFF', 0.25);
                drawSpotlightBeam(c, x + w * 0.9, y, x + w * 0.55, y + h * 0.8, '#FFFFFF', 0.25);

                c.fillStyle = '#065F46';
                c.fillRect(x, y + h * 0.72, w, h * 0.28);
                c.strokeStyle = '#FFFFFF';
                c.lineWidth = 3;
                c.beginPath();
                c.ellipse(x + w / 2, y + h * 0.88, w * 0.35, h * 0.08, 0, 0, Math.PI * 2);
                c.stroke();
                c.restore();
            }

            function drawPlayerTunnel(c, x, y, w, h) {
                c.save();
                c.fillStyle = '#09090B';
                c.fillRect(x, y, w, h);

                c.strokeStyle = '#F59E0B';
                c.lineWidth = 3.5;
                c.shadowColor = '#F59E0B';
                c.shadowBlur = 10;
                for (let i = 0; i < 5; i++) {
                    const inset = i * 22;
                    c.strokeRect(x + inset, y + inset, w - inset * 2, h - inset * 2);
                }
                c.restore();
            }

            function drawGoldConfetti(c, x, y, w, h) {
                c.save();
                c.fillStyle = '#09090B';
                c.fillRect(x, y, w, h);
                const colors = ['#F59E0B', '#FCD34D', '#FEF08A', '#FFFFFF'];
                for (let i = 0; i < 70; i++) {
                    c.fillStyle = colors[i % colors.length];
                    c.save();
                    const px = x + ((i * 37) % w);
                    const py = y + ((i * 71) % h);
                    c.translate(px, py);
                    c.rotate((i * 15 * Math.PI) / 180);
                    c.fillRect(-4, -2, 8, 4);
                    c.restore();
                }
                c.restore();
            }

            // Kustomisasi Bintang & Energi
            function drawFivePointStar(c, cx, cy, outerR, innerR, color) {
                c.save();
                c.fillStyle = color;
                c.beginPath();
                let rot = (Math.PI / 2) * 3;
                const step = Math.PI / 5;
                c.moveTo(cx, cy - outerR);
                for (let i = 0; i < 5; i++) {
                    let x = cx + Math.cos(rot) * outerR;
                    let y = cy + Math.sin(rot) * outerR;
                    c.lineTo(x, y);
                    rot += step;
                    x = cx + Math.cos(rot) * innerR;
                    y = cy + Math.sin(rot) * innerR;
                    c.lineTo(x, y);
                    rot += step;
                }
                c.lineTo(cx, cy - outerR);
                c.closePath();
                c.fill();
                c.restore();
            }

            function drawYugiLevelStar(c, cx, cy, r) {
                c.save();
                const discGrad = c.createRadialGradient(cx - r * 0.3, cy - r * 0.3, r * 0.1, cx, cy, r);
                discGrad.addColorStop(0, '#F59E0B');
                discGrad.addColorStop(0.7, '#D97706');
                discGrad.addColorStop(1, '#92400E');
                c.fillStyle = discGrad;
                c.beginPath();
                c.arc(cx, cy, r, 0, Math.PI * 2);
                c.fill();
                c.strokeStyle = '#78350F';
                c.lineWidth = 1.5;
                c.stroke();

                drawFivePointStar(c, cx, cy, r * 0.65, r * 0.30, '#FEF08A');
                c.restore();
            }

            function drawEnergyBadge(c, cx, cy, r, elem) {
                c.save();
                c.beginPath();
                c.arc(cx, cy, r, 0, Math.PI * 2);
                c.fillStyle = elem.color;
                c.fill();
                c.strokeStyle = '#FFFFFF';
                c.lineWidth = 1.5;
                c.stroke();

                c.font = `bold ${Math.round(r * 1.15)}px sans-serif`;
                c.textAlign = 'center';
                c.textBaseline = 'middle';
                c.fillStyle = '#FFFFFF';
                c.fillText(elem.icon, cx, cy + 1);
                c.restore();
            }

            // ============================================================
            // BAGIAN 2: TATA LETAK MODE 1 VS MODE 2 (SIDE-BY-SIDE STRIP)
            // ============================================================

            function switchMode(newMode) {
                currentMode = newMode;
                if (currentMode === 'card') {
                    tabModeCard.className = 'mode-tab-btn flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all bg-gradient-to-r from-amber-500 to-fuchsia-600 text-slate-900 shadow-md flex items-center justify-center gap-1.5';
                    tabModeStrip.className = 'mode-tab-btn flex-1 py-2 px-3 rounded-lg text-xs font-medium transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5';
                    
                    mode1CardView.classList.remove('hidden');
                    mode2StripView.classList.add('hidden');
                    miniPosesIndicator.classList.add('hidden');

                    btnMainCaptureText.textContent = 'Jepret Kartu "-BUY" (3 Detik)';
                    previewHeaderIcon.textContent = '🃏';
                    updateTemplateUI(currentTemplate);
                } else {
                    tabModeStrip.className = 'mode-tab-btn flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all bg-gradient-to-r from-amber-500 to-fuchsia-600 text-slate-900 shadow-md flex items-center justify-center gap-1.5';
                    tabModeCard.className = 'mode-tab-btn flex-1 py-2 px-3 rounded-lg text-xs font-medium transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5';

                    mode1CardView.classList.add('hidden');
                    mode2StripView.classList.remove('hidden');
                    miniPosesIndicator.classList.remove('hidden');

                    btnMainCaptureText.textContent = 'Mulai Sesi (4 Pose Beruntun)';
                    previewHeaderIcon.textContent = '🎞️';
                    previewHeaderText.textContent = '4-Pose Photo Strip (600x1800)';
                }

                if (lockedPhotoImg) renderCanvas();
            }

            tabModeCard.addEventListener('click', () => switchMode('card'));
            tabModeStrip.addEventListener('click', () => switchMode('strip'));

            function switchTemplate(tpl) {
                currentTemplate = tpl;
                buyTemplateButtons.forEach(btn => {
                    if (btn.dataset.template === tpl) {
                        btn.className = 'buy-tpl-btn active p-2 rounded-xl border text-center text-xs font-bold bg-amber-500 border-amber-300 text-slate-950 shadow-md transition-all';
                    } else {
                        btn.className = 'buy-tpl-btn p-2 rounded-xl border text-center text-xs font-medium bg-white border-slate-700 text-slate-600 hover:text-slate-900 transition-all';
                    }
                });
                updateTemplateUI(tpl);
                updateCustomBgSelectorUI();
                if (lockedPhotoImg) renderCanvas();
            }

            buyTemplateButtons.forEach(btn => {
                btn.addEventListener('click', () => switchTemplate(btn.dataset.template));
            });

            function updateTemplateUI(tpl) {
                if (tpl === 'pokebuy') {
                    previewHeaderText.textContent = 'Kartu Parodi PokéBuy (750x1050)';
                    mainNumberLabel.textContent = 'HP Darah:';
                    cardMainNumberInput.value = cardMainNumberInput.value || '320';
                    pokeHeaderEnergyContainer.classList.remove('hidden');
                    yugiStarsContainer.classList.add('hidden');
                    futPosContainer.classList.add('hidden');
                    pokeSkillsSection.classList.remove('hidden');
                    yugiStatsSection.classList.add('hidden');
                    futStatsSection.classList.add('hidden');
                } else if (tpl === 'yugibuy') {
                    previewHeaderText.textContent = 'Kartu Parodi Yu-Gi-Buy! (750x1050)';
                    mainNumberLabel.textContent = 'Level:';
                    pokeHeaderEnergyContainer.classList.add('hidden');
                    yugiStarsContainer.classList.remove('hidden');
                    futPosContainer.classList.add('hidden');
                    pokeSkillsSection.classList.add('hidden');
                    yugiStatsSection.classList.remove('hidden');
                    futStatsSection.classList.add('hidden');
                } else if (tpl === 'futbuy') {
                    previewHeaderText.textContent = 'Kartu Parodi BuyUltimate FUT (750x1050)';
                    mainNumberLabel.textContent = 'Overall Rating:';
                    cardMainNumberInput.value = '99';
                    pokeHeaderEnergyContainer.classList.add('hidden');
                    yugiStarsContainer.classList.add('hidden');
                    futPosContainer.classList.remove('hidden');
                    pokeSkillsSection.classList.add('hidden');
                    yugiStatsSection.classList.add('hidden');
                    futStatsSection.classList.remove('hidden');
                }
            }

            // Ganti Frame Strip (Mode 2)
            stripFrameButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    stripFrameButtons.forEach(b => {
                        b.classList.remove('active', 'bg-fuchsia-600', 'border-fuchsia-400', 'text-slate-900', 'shadow-md');
                        b.classList.add('bg-white', 'border-slate-700', 'text-slate-600');
                    });
                    btn.classList.add('active', 'bg-fuchsia-600', 'border-fuchsia-400', 'text-slate-900', 'shadow-md');
                    btn.classList.remove('bg-white', 'border-slate-700', 'text-slate-600');
                    currentStripFrame = btn.dataset.frame;
                    if (lockedPhotoImg) renderCanvas();
                });
            });

            stripColorPicker.addEventListener('input', (e) => {
                stripBgColor = e.target.value;
                if (lockedPhotoImg) renderCanvas();
            });

            colorPresetBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    colorPresetBtns.forEach(b => b.classList.remove('ring-2', 'ring-fuchsia-500'));
                    btn.classList.add('ring-2', 'ring-fuchsia-500');
                    stripBgColor = btn.dataset.color;
                    stripColorPicker.value = stripBgColor;
                    if (lockedPhotoImg) renderCanvas();
                });
            });

            stripCaptionInput.addEventListener('input', () => {
                if (lockedPhotoImg) renderCanvas();
            });

            // Eksekusi Jepret Foto dengan Unified Pixel Filter
            function captureFilteredPhotoToImage() {
                playShutterSound();
                cameraFlash.classList.remove('hidden', 'animate-flash');
                void cameraFlash.offsetWidth;
                cameraFlash.classList.add('animate-flash');
                setTimeout(() => cameraFlash.classList.add('hidden'), 400);

                const vw = webcam.videoWidth || 1280;
                const vh = webcam.videoHeight || 720;

                const offCanvas = document.createElement('canvas');
                offCanvas.width = vw;
                offCanvas.height = vh;
                const pCtx = offCanvas.getContext('2d', { willReadFrequently: true });

                pCtx.save();
                if (isMirrored) {
                    pCtx.translate(vw, 0);
                    pCtx.scale(-1, 1);
                }
                pCtx.drawImage(webcam, 0, 0, vw, vh);
                pCtx.restore();

                // Terapkan unified pixel filter pada resolusi penuh 1280x720
                if (currentEffectId !== 'normal') {
                    applyUnifiedPixelFilter(pCtx, vw, vh, currentEffectId);
                }

                return offCanvas;
            }

            // Eksekusi Pemotretan
            async function executeCapture() {
                if (isCapturing || !currentStream) return;
                isCapturing = true;
                btnMainCapture.disabled = true;
                hideFeedback();

                if (currentMode === 'card') {
                    // Mode 1: 1 Foto TCG
                    poseProgressBadge.textContent = 'TRADING CARD POSE';
                    countdownCaption.textContent = 'Tahan Gaya Andalanmu... 📸';
                    countdownContainer.classList.remove('hidden');

                    for (let c = 3; c >= 1; c--) {
                        countdownNumber.textContent = c;
                        countdownNumber.classList.remove('animate-countdown-pop');
                        void countdownNumber.offsetWidth;
                        countdownNumber.classList.add('animate-countdown-pop');
                        playBeep(c === 1 ? 950 : 600, 0.14);
                        await new Promise(r => setTimeout(r, 1000));
                    }

                    countdownContainer.classList.add('hidden');
                    const offCanvas = captureFilteredPhotoToImage();

                    const img = new Image();
                    img.src = offCanvas.toDataURL('image/png');
                    await new Promise(r => img.onload = r);
                    lockedPhotoImg = img;
                    lockedPersonImg = null;

                    if (isRemoveBgActive) {
                        bgRemovalStatus.classList.remove('hidden');
                        bgRemovalStatusText.textContent = 'Memproses pemisahan background subjek...';
                        try {
                            lockedPersonImg = await generatePersonCutout(offCanvas);
                        } catch (e) {
                            console.error(e);
                        } finally {
                            bgRemovalStatus.classList.add('hidden');
                        }
                    }

                    renderCanvas();
                    btnMainCapture.disabled = false;
                    isCapturing = false;
                } else {
                    // Mode 2: 4-Pose Photo Strip
                    capturedStripPoses = [];
                    countdownContainer.classList.remove('hidden');

                    for (let p = 1; p <= 4; p++) {
                        poseProgressBadge.textContent = `POSE ${p} DARI 4`;
                        countdownCaption.textContent = `Siapkan Pose ke-${p}... 📸`;

                        poseSlots.forEach((slot, idx) => {
                            const statusSpan = slot.querySelector('.pose-status');
                            if (idx + 1 === p) {
                                slot.className = 'p-1.5 rounded-lg bg-amber-950/80 border border-amber-500 text-center animate-pulse';
                                statusSpan.textContent = 'Bersiap...';
                                statusSpan.className = 'pose-status text-[11px] block text-amber-300 font-bold';
                            } else if (idx + 1 < p) {
                                slot.className = 'p-1.5 rounded-lg bg-emerald-950/80 border border-emerald-600 text-center';
                                statusSpan.textContent = 'Selesai ?';
                                statusSpan.className = 'pose-status text-[11px] block text-emerald-400 font-bold';
                            } else {
                                slot.className = 'p-1.5 rounded-lg bg-[#FFFDF7]/80 border border-slate-800 text-center';
                                statusSpan.textContent = 'Menunggu';
                                statusSpan.className = 'pose-status text-[11px] block text-slate-500';
                            }
                        });

                        for (let c = 3; c >= 1; c--) {
                            countdownNumber.textContent = c;
                            countdownNumber.classList.remove('animate-countdown-pop');
                            void countdownNumber.offsetWidth;
                            countdownNumber.classList.add('animate-countdown-pop');
                            playBeep(c === 1 ? 950 : 600, 0.14);
                            await new Promise(r => setTimeout(r, 1000));
                        }

                        const offCanvas = captureFilteredPhotoToImage();
                        const poseImg = new Image();
                        poseImg.src = offCanvas.toDataURL('image/png');
                        await new Promise(r => poseImg.onload = r);
                        capturedStripPoses.push(poseImg);

                        if (p < 4) await new Promise(r => setTimeout(r, 700));
                    }

                    countdownContainer.classList.add('hidden');
                    lockedPhotoImg = capturedStripPoses[0];

                    poseSlots.forEach(slot => {
                        slot.className = 'p-1.5 rounded-lg bg-emerald-950/80 border border-emerald-600 text-center';
                        const statusSpan = slot.querySelector('.pose-status');
                        statusSpan.textContent = 'Selesai ?';
                        statusSpan.className = 'pose-status text-[11px] block text-emerald-400 font-bold';
                    });

                    renderCanvas();
                    btnMainCapture.disabled = false;
                    isCapturing = false;
                }
            }

            btnMainCapture.addEventListener('click', executeCapture);

            // ==========================================
            // SISTEM STIKER INTERAKTIF CANVAS (MODE STRIP)
            // ==========================================

            stickerButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const stickerContent = btn.dataset.sticker;
                    addStickerToStrip(stickerContent);
                });
            });

            function addStickerToStrip(content) {
                const newSticker = {
                    id: Date.now() + Math.random(),
                    content: content,
                    type: (content === 'APPROVED' || content === 'PHOTOBUY') ? 'badge' : 'emoji',
                    x: 300,
                    y: 900 + (stripStickers.length * 35) % 300,
                    size: 80,
                    rotation: 0
                };
                stripStickers.push(newSticker);
                selectedStickerId = newSticker.id;
                stickerSizeSlider.value = newSticker.size;
                if (lockedPhotoImg) renderCanvas();
            }

            stickerSizeSlider.addEventListener('input', (e) => {
                if (!selectedStickerId) return;
                const st = stripStickers.find(s => s.id === selectedStickerId);
                if (st) {
                    st.size = parseInt(e.target.value, 10);
                    renderCanvas();
                }
            });

            btnRotateLeft.addEventListener('click', () => {
                if (!selectedStickerId) return;
                const st = stripStickers.find(s => s.id === selectedStickerId);
                if (st) {
                    st.rotation -= 15;
                    renderCanvas();
                }
            });

            btnRotateRight.addEventListener('click', () => {
                if (!selectedStickerId) return;
                const st = stripStickers.find(s => s.id === selectedStickerId);
                if (st) {
                    st.rotation += 15;
                    renderCanvas();
                }
            });

            btnDeleteSticker.addEventListener('click', () => {
                if (!selectedStickerId) return;
                stripStickers = stripStickers.filter(s => s.id !== selectedStickerId);
                selectedStickerId = stripStickers.length > 0 ? stripStickers[stripStickers.length - 1].id : null;
                renderCanvas();
            });

            btnClearAllStickers.addEventListener('click', () => {
                stripStickers = [];
                selectedStickerId = null;
                renderCanvas();
            });

            // Dragging Handler Khusus stripPreviewImg (Menghitung Skala Presisi)
            stripPreviewImg.addEventListener('mousedown', handleStickerPointerDown);
            window.addEventListener('mousemove', handleStickerPointerMove);
            window.addEventListener('mouseup', handleStickerPointerUp);

            stripPreviewImg.addEventListener('touchstart', (e) => {
                if (e.touches.length === 1) handleStickerPointerDown(e.touches[0]);
            }, { passive: false });
            window.addEventListener('touchmove', (e) => {
                if (isDraggingSticker && e.touches.length === 1) {
                    handleStickerPointerMove(e.touches[0]);
                    e.preventDefault();
                }
            }, { passive: false });
            window.addEventListener('touchend', handleStickerPointerUp);

            function getCanvasCoordinates(e) {
                const rect = stripPreviewImg.getBoundingClientRect();
                const scaleX = mainCanvas.width / rect.width;
                const scaleY = mainCanvas.height / rect.height;
                return {
                    x: (e.clientX - rect.left) * scaleX,
                    y: (e.clientY - rect.top) * scaleY
                };
            }

            function handleStickerPointerDown(e) {
                if (currentMode !== 'strip' || stripStickers.length === 0) return;
                const coords = getCanvasCoordinates(e);

                for (let i = stripStickers.length - 1; i >= 0; i--) {
                    const st = stripStickers[i];
                    const hitRadius = st.size * 0.75;
                    const dist = Math.hypot(coords.x - st.x, coords.y - st.y);
                    if (dist <= hitRadius) {
                        selectedStickerId = st.id;
                        isDraggingSticker = true;
                        stickerSizeSlider.value = st.size;
                        renderCanvas();
                        return;
                    }
                }
            }

            function handleStickerPointerMove(e) {
                if (!isDraggingSticker || !selectedStickerId || currentMode !== 'strip') return;
                const coords = getCanvasCoordinates(e);
                const st = stripStickers.find(s => s.id === selectedStickerId);
                if (st) {
                    st.x = Math.max(20, Math.min(mainCanvas.width - 20, coords.x));
                    st.y = Math.max(20, Math.min(mainCanvas.height - 20, coords.y));
                    renderCanvas();
                }
            }

            function handleStickerPointerUp() {
                isDraggingSticker = false;
            }

            window.tcgFaceAdj = { zoom: 1, x: 0, y: 0 };
            window.triggerTcgFaceRender = function() {
                if (typeof renderCanvas === 'function') renderCanvas();
            };
            window.hasLockedTcgPhoto = function() {
                return Boolean((typeof lockedPhotoImg !== 'undefined' && lockedPhotoImg) || (typeof lockedPersonImg !== 'undefined' && lockedPersonImg));
            };
            window.resetTcgFaceAdj = function() {
                window.tcgFaceAdj = { zoom: 1, x: 0, y: 0 };
                if (typeof renderCanvas === 'function') renderCanvas();
            };

            function renderStickersToCanvas(c) {
                for (const st of stripStickers) {
                    c.save();
                    c.translate(st.x, st.y);
                    c.rotate((st.rotation * Math.PI) / 180);

                    if (st.type === 'badge') {
                        if (st.content === 'APPROVED') {
                            const bw = st.size * 2.2, bh = st.size * 0.7;
                            c.fillStyle = '#EF4444';
                            c.fillRect(-bw / 2, -bh / 2, bw, bh);
                            c.strokeStyle = '#FFFFFF';
                            c.lineWidth = 3;
                            c.strokeRect(-bw / 2 + 2, -bh / 2 + 2, bw - 4, bh - 4);
                            c.font = `900 ${Math.round(bh * 0.6)}px "Space Grotesk", sans-serif`;
                            c.fillStyle = '#FFFFFF';
                            c.textAlign = 'center';
                            c.textBaseline = 'middle';
                            c.fillText('APPROVED', 0, 1);
                        } else if (st.content === 'PHOTOBUY') {
                            const bw = st.size * 2.0, bh = st.size * 0.65;
                            c.fillStyle = '#C026D3';
                            c.fillRect(-bw / 2, -bh / 2, bw, bh);
                            c.strokeStyle = '#FDF4FF';
                            c.lineWidth = 2.5;
                            c.strokeRect(-bw / 2 + 2, -bh / 2 + 2, bw - 4, bh - 4);
                            c.font = `800 ${Math.round(bh * 0.5)}px "Space Grotesk", sans-serif`;
                            c.fillStyle = '#FFFFFF';
                            c.textAlign = 'center';
                            c.textBaseline = 'middle';
                            c.fillText('PHOTOBUY', 0, 1);
                        }
                    } else {
                        c.font = `${st.size}px sans-serif`;
                        c.textAlign = 'center';
                        c.textBaseline = 'middle';
                        c.fillText(st.content, 0, 0);
                    }

                    if (st.id === selectedStickerId) {
                        c.strokeStyle = '#F59E0B';
                        c.lineWidth = 3;
                        c.setLineDash([6, 4]);
                        const half = st.size * 0.65;
                        c.strokeRect(-half, -half, half * 2, half * 2);
                    }

                    c.restore();
                }
            }

            // Helper Word-Wrap Canvas
            function wrapText(c, text, x, y, maxWidth, lineHeight, maxLines = 4) {
                const words = text.split(' ');
                let line = '';
                let linesCount = 0;

                for (let n = 0; n < words.length; n++) {
                    const testLine = line + words[n] + ' ';
                    const metrics = c.measureText(testLine);
                    const testWidth = metrics.width;
                    if (testWidth > maxWidth && n > 0) {
                        c.fillText(line, x, y);
                        line = words[n] + ' ';
                        y += lineHeight;
                        linesCount++;
                        if (linesCount >= maxLines - 1) {
                            line += words.slice(n + 1).join(' ');
                            if (c.measureText(line).width > maxWidth) {
                                while (c.measureText(line + '...').width > maxWidth && line.length > 0) {
                                    line = line.substring(0, line.length - 1);
                                }
                                line += '...';
                            }
                            c.fillText(line, x, y);
                            return;
                        }
                    } else {
                        line = testLine;
                    }
                }
                c.fillText(line, x, y);
            }

            function drawRoundRect(c, x, y, width, height, radius) {
                c.beginPath();
                c.moveTo(x + radius, y);
                c.lineTo(x + width - radius, y);
                c.quadraticCurveTo(x + width, y, x + width, y + radius);
                c.lineTo(x + width, y + height - radius);
                c.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
                c.lineTo(x + radius, y + height);
                c.quadraticCurveTo(x, y + height, x, y + height - radius);
                c.lineTo(x, y + radius);
                c.quadraticCurveTo(x, y, x + radius, y);
                c.closePath();
            }

            function drawFutShield(c, x, y, w, h) {
                c.beginPath();
                c.moveTo(x + w / 2, y);
                c.lineTo(x + w, y + h * 0.18);
                c.lineTo(x + w * 0.90, y + h * 0.72);
                c.lineTo(x + w / 2, y + h);
                c.lineTo(x + w * 0.10, y + h * 0.72);
                c.lineTo(x, y + h * 0.18);
                c.closePath();
            }

            // ==========================================
            // CANVAS RENDER ENGINE UTAMA
            // ==========================================

            function renderCanvas() {
                if (!lockedPhotoImg) return;

                const now = new Date();
                const dateStr = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

                // -------------------------------------------------------------
                // CABANG A: MODE 1 TRADING CARD "-BUY" (750 x 1050 px)
                // -------------------------------------------------------------
                if (currentMode === 'card') {
                    const W = 750, H = 1050;
                    mainCanvas.width = W;
                    mainCanvas.height = H;
                    ctx.clearRect(0, 0, W, H);

                    const nameVal = cardNameInput.value.trim() || 'Hero Photobuy';
                    const elemVal = CARD_ELEMENTS[cardElementInput.value] || CARD_ELEMENTS.begadang;
                    const loreVal = cardLoreInput.value.trim() || 'Karakter legendaris dari Photobuy Studio.';
                    const serialVal = cardSerialInput.value.trim() || '001/BUY - ULTRA RARE ★';
                    const mainNum = cardMainNumberInput.value.trim() || '320';

                    // 1. TEMPLATE: PokéBuy
                    if (currentTemplate === 'pokebuy') {
                        const bgGrad = ctx.createLinearGradient(0, 0, W, H);
                        bgGrad.addColorStop(0, '#F59E0B');
                        bgGrad.addColorStop(0.3, '#FBBF24');
                        bgGrad.addColorStop(0.7, '#FCD34D');
                        bgGrad.addColorStop(1, '#D97706');
                        ctx.fillStyle = bgGrad;
                        ctx.fillRect(0, 0, W, H);

                        drawRoundRect(ctx, 22, 22, W - 44, H - 44, 22);
                        ctx.fillStyle = '#1E293B';
                        ctx.fill();
                        ctx.strokeStyle = '#FBBF24';
                        ctx.lineWidth = 4;
                        ctx.stroke();

                        // Header Bar
                        drawRoundRect(ctx, 40, 38, W - 80, 58, 14);
                        ctx.fillStyle = '#0F172A';
                        ctx.fill();
                        ctx.strokeStyle = elemVal.color;
                        ctx.lineWidth = 2.5;
                        ctx.stroke();

                        ctx.textAlign = 'left';
                        ctx.font = '800 26px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#FEF08A';
                        ctx.fillText(nameVal, 56, 76);

                        const numHeaderEnergy = parseInt(cardHeaderEnergyCount.value, 10) || 3;
                        let curEnergyX = W - 68;
                        for (let e = 0; e < numHeaderEnergy; e++) {
                            drawEnergyBadge(ctx, curEnergyX - (e * 28), 67, 13, elemVal);
                        }

                        ctx.textAlign = 'right';
                        ctx.font = '800 24px monospace';
                        ctx.fillStyle = '#EF4444';
                        ctx.fillText(`HP ${mainNum}`, curEnergyX - (numHeaderEnergy * 28) - 10, 76);

                        // Foto Box Anti-Gepeng & Remove BG Support
                        const pX = 45, pY = 110, pW = W - 90, pH = 430;

                        if (isRemoveBgActive) {
                            drawCustomBackground(ctx, currentCustomBg, pX, pY, pW, pH);
                            if (lockedPersonImg) {
                                drawImageCover(ctx, lockedPersonImg, pX, pY, pW, pH);
                            }
                        } else {
                            drawImageCover(ctx, lockedPhotoImg, pX, pY, pW, pH);
                        }

                        ctx.strokeStyle = '#FBBF24';
                        ctx.lineWidth = 3.5;
                        ctx.strokeRect(pX, pY, pW, pH);

                        // Baris Info Parodi Bersih (Tanpa Slashes)
                        drawRoundRect(ctx, 45, 548, pW, 24, 6);
                        ctx.fillStyle = '#F8FAFC';
                        ctx.fill();
                        ctx.textAlign = 'center';
                        ctx.font = 'bold 11px monospace';
                        ctx.fillStyle = '#334155';
                        ctx.fillText(`NO. 001 PHOTOBUY � TIPE: ${elemVal.label.toUpperCase()} � HT: 172cm � WT: 65kg`, W / 2, 564);

                        // Skill 1 + Jumlah Energi
                        const s1Y = 590;
                        const s1Energy = parseInt(skill1EnergyCount.value, 10) || 2;
                        let s1StartX = 55;
                        for (let e = 0; e < s1Energy; e++) {
                            drawEnergyBadge(ctx, s1StartX + (e * 24), s1Y + 14, 10, elemVal);
                        }
                        const s1TextX = s1StartX + (s1Energy * 24) + 10;

                        ctx.textAlign = 'left';
                        ctx.font = '800 20px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillText(skill1Name.value.trim() || 'Serangan Spontan', s1TextX, s1Y + 22);

                        ctx.textAlign = 'right';
                        ctx.font = '800 24px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#F87171';
                        ctx.fillText(skill1Dmg.value.trim() || '60', W - 52, s1Y + 22);

                        // Skill 2 + Jumlah Energi
                        const s2Y = 675;
                        const s2Energy = parseInt(skill2EnergyCount.value, 10) || 4;
                        let s2StartX = 55;
                        for (let e = 0; e < s2Energy; e++) {
                            drawEnergyBadge(ctx, s2StartX + (e * 24), s2Y + 14, 10, elemVal);
                        }
                        const s2TextX = s2StartX + (s2Energy * 24) + 10;

                        ctx.textAlign = 'left';
                        ctx.font = '800 20px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillText(skill2Name.value.trim() || 'Serangan Pamungkas', s2TextX, s2Y + 22);

                        ctx.textAlign = 'right';
                        ctx.font = '800 24px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#F87171';
                        ctx.fillText(skill2Dmg.value.trim() || '250', W - 52, s2Y + 22);

                        // Weakness bar
                        ctx.strokeStyle = '#475569';
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(50, 755);
                        ctx.lineTo(W - 50, 755);
                        ctx.stroke();

                        ctx.textAlign = 'left';
                        ctx.font = '12px monospace';
                        ctx.fillStyle = '#94A3B8';
                        ctx.fillText('Weakness: Dosen x2', 55, 775);
                        ctx.textAlign = 'center';
                        ctx.fillText('Resistance: Kopi -30', W / 2, 775);
                        ctx.textAlign = 'right';
                        ctx.fillText('Retreat: 🏃💨', W - 55, 775);

                        // Lore Box (Auto Word-Wrap)
                        drawRoundRect(ctx, 45, 800, pW, 160, 12);
                        ctx.fillStyle = '#0F172A';
                        ctx.fill();
                        ctx.strokeStyle = '#334155';
                        ctx.lineWidth = 1.5;
                        ctx.stroke();

                        ctx.textAlign = 'left';
                        ctx.font = '13px "Plus Jakarta Sans", sans-serif';
                        ctx.fillStyle = '#E2E8F0';
                        wrapText(ctx, `"${loreVal}"`, 60, 835, pW - 30, 24, 4);

                        // Footer
                        ctx.textAlign = 'center';
                        ctx.font = '500 12px monospace';
                        ctx.fillStyle = '#94A3B8';
                        ctx.fillText(`Illus. Photobuy Studio � ${serialVal} � � 2026 PokéBuy TCG`, W / 2, 1005);
                    }

                    // 2. TEMPLATE: Yu-Gi-Buy!
                    else if (currentTemplate === 'yugibuy') {
                        const yGrad = ctx.createLinearGradient(0, 0, W, H);
                        yGrad.addColorStop(0, '#C26322');
                        yGrad.addColorStop(0.3, '#A04414');
                        yGrad.addColorStop(0.7, '#832A0C');
                        yGrad.addColorStop(1, '#5B1E08');
                        ctx.fillStyle = yGrad;
                        ctx.fillRect(0, 0, W, H);

                        ctx.strokeStyle = '#431407';
                        ctx.lineWidth = 8;
                        ctx.strokeRect(18, 18, W - 36, H - 36);

                        drawRoundRect(ctx, 45, 42, W - 90, 54, 8);
                        ctx.fillStyle = '#EFE5CB';
                        ctx.fill();
                        ctx.strokeStyle = '#78350F';
                        ctx.lineWidth = 2.5;
                        ctx.stroke();

                        ctx.textAlign = 'left';
                        ctx.font = '800 26px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#1C1917';
                        ctx.fillText(nameVal, 60, 78);

                        drawEnergyBadge(ctx, W - 74, 69, 18, elemVal);

                        const numStars = parseInt(cardStarsSelect.value, 10) || 8;
                        const starR = numStars > 8 ? 12 : 14;
                        const starSpacing = starR * 2 + (numStars > 8 ? 4 : 6);
                        for (let s = 0; s < numStars; s++) {
                            const starX = (W - 65 - starR) - (s * starSpacing);
                            drawYugiLevelStar(ctx, starX, 120, starR);
                        }

                        const pX = 65, pY = 145, pW = W - 130, pH = 500;

                        if (isRemoveBgActive) {
                            drawCustomBackground(ctx, currentCustomBg, pX, pY, pW, pH);
                            if (lockedPersonImg) {
                                drawImageCover(ctx, lockedPersonImg, pX, pY, pW, pH);
                            }
                        } else {
                            drawImageCover(ctx, lockedPhotoImg, pX, pY, pW, pH);
                        }

                        ctx.strokeStyle = '#1C1917';
                        ctx.lineWidth = 4;
                        ctx.strokeRect(pX, pY, pW, pH);
                        ctx.strokeStyle = '#CBD5E1';
                        ctx.lineWidth = 2;
                        ctx.strokeRect(pX + 3, pY + 3, pW - 6, pH - 6);

                        const bX = 50, bY = 665, bW = W - 100, bH = 300;
                        drawRoundRect(ctx, bX, bY, bW, bH, 6);
                        ctx.fillStyle = '#FDF6E2';
                        ctx.fill();
                        ctx.strokeStyle = '#78350F';
                        ctx.lineWidth = 3;
                        ctx.stroke();

                        ctx.textAlign = 'left';
                        ctx.font = 'bold 16px monospace';
                        ctx.fillStyle = '#1C1917';
                        ctx.fillText(`[ ${elemVal.label.toUpperCase()} / EFEK ]`, bX + 16, bY + 32);

                        ctx.font = '14px "Plus Jakarta Sans", sans-serif';
                        ctx.fillStyle = '#292524';
                        wrapText(ctx, loreVal, 375, 805, 240, 17, 3);

                        ctx.strokeStyle = '#A8A29E';
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(bX + 16, bY + bH - 45);
                        ctx.lineTo(bX + bW - 16, bY + bH - 45);
                        ctx.stroke();

                        ctx.textAlign = 'right';
                        ctx.font = '800 22px monospace';
                        ctx.fillStyle = '#1C1917';
                        const atkVal = yugiAtkInput.value.trim() || '3500';
                        const defVal = yugiDefInput.value.trim() || '2800';
                        ctx.fillText(`ATK/ ${atkVal}   DEF/ ${defVal}`, bX + bW - 18, bY + bH - 16);

                        ctx.fillStyle = '#E2E8F0';
                        ctx.fillRect(W - 62, H - 54, 22, 22);
                        ctx.strokeStyle = '#F59E0B';
                        ctx.lineWidth = 2;
                        ctx.strokeRect(W - 62, H - 54, 22, 22);

                        ctx.textAlign = 'left';
                        ctx.font = '12px monospace';
                        ctx.fillStyle = '#1C1917';
                        ctx.fillText('84920193', 52, H - 38);
                        ctx.fillText('� 2026 Kazuki Taka-Buy // SHUEISHA', 180, H - 38);
                    }

                     // 3. TEMPLATE: BuyUltimate (FUT) ? Layout Proporsional FIFA UT Style
                    else if (currentTemplate === 'futbuy') {
                        const W = 750, H = 1050;

                        // ---- Latar Hitam Luar ----
                        ctx.fillStyle = '#09090B';
                        ctx.fillRect(0, 0, W, H);

                        // ---- PERISAI FUT BESAR (X:65 ~ X:685, Y:50 ~ Y:990) ----
                        const sX = 65, sY = 50, sW = 620, sH = 940;

                        // Fungsi perisai lebar proporsional (lokal)
                        function drawWideShield(c, x, y, w, h) {
                            c.beginPath();
                            c.moveTo(x + w * 0.5, y);
                            c.bezierCurveTo(x + w * 0.75, y, x + w, y + h * 0.08, x + w, y + h * 0.22);
                            c.lineTo(x + w * 0.92, y + h * 0.72);
                            c.bezierCurveTo(x + w * 0.75, y + h * 0.92, x + w * 0.5, y + h, x + w * 0.5, y + h);
                            c.bezierCurveTo(x + w * 0.5, y + h, x + w * 0.25, y + h * 0.92, x + w * 0.08, y + h * 0.72);
                            c.lineTo(x, y + h * 0.22);
                            c.bezierCurveTo(x, y + h * 0.08, x + w * 0.25, y, x + w * 0.5, y);
                            c.closePath();
                        }

                        // Perisai luar emas
                        drawWideShield(ctx, sX, sY, sW, sH);
                        const outerGrad = ctx.createLinearGradient(sX, sY, sX + sW, sY + sH);
                        outerGrad.addColorStop(0, '#78350F');
                        outerGrad.addColorStop(0.15, '#B45309');
                        outerGrad.addColorStop(0.4, '#F59E0B');
                        outerGrad.addColorStop(0.6, '#FBBF24');
                        outerGrad.addColorStop(0.85, '#D97706');
                        outerGrad.addColorStop(1, '#451A03');
                        ctx.fillStyle = outerGrad;
                        ctx.fill();
                        ctx.strokeStyle = '#FEF08A';
                        ctx.lineWidth = 6;
                        ctx.stroke();

                        // Perisai dalam gelap (inset 18px)
                        drawWideShield(ctx, sX + 18, sY + 18, sW - 36, sH - 36);
                        const innerGrad = ctx.createLinearGradient(sX + 18, sY + 18, sX + sW - 18, sY + sH - 18);
                        innerGrad.addColorStop(0, '#0F172A');
                        innerGrad.addColorStop(0.4, '#1E293B');
                        innerGrad.addColorStop(1, '#020617');
                        ctx.fillStyle = innerGrad;
                        ctx.fill();
                        ctx.strokeStyle = '#F59E0B';
                        ctx.lineWidth = 2.5;
                        ctx.stroke();

                        // Clip seluruh konten ke dalam perisai dalam
                        ctx.save();
                        drawWideShield(ctx, sX + 18, sY + 18, sW - 36, sH - 36);
                        ctx.clip();

                        // ---- KOLOM KIRI ATAS: Rating, Posisi, Elemen, Badge ----
                        const leftX = 185;

                        // Overall Rating (72px)
                        ctx.textAlign = 'center';
                        ctx.font = '900 72px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#FEF08A';
                        ctx.fillText(mainNum, leftX, 185);

                        // Posisi (34px)
                        ctx.font = '800 34px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillText(cardFutPosInput.value.trim().toUpperCase() || 'ST', leftX, 230);

                        // Garis pemisah tipis di bawah posisi
                        ctx.strokeStyle = '#F59E0B';
                        ctx.lineWidth = 1.5;
                        ctx.beginPath();
                        ctx.moveTo(sX + 30, 248);
                        ctx.lineTo(sX + 30 + 185, 248);
                        ctx.stroke();

                        // Ikon Elemen di (145, 285)
                        drawEnergyBadge(ctx, leftX, 285, 24, elemVal);

                        // Badge "BUY FC" di (145, 355)
                        drawRoundRect(ctx, leftX - 44, 330, 88, 40, 8);
                        ctx.fillStyle = '#F59E0B';
                        ctx.fill();
                        ctx.font = 'bold 15px "Space Grotesk", monospace';
                        ctx.fillStyle = '#000000';
                        ctx.textAlign = 'center';
                        ctx.fillText('BUY FC', leftX, 355);

                        // ---- AREA FOTO KANAN ATAS: Lingkaran (center 465,315 radius 165) ----
                        const photoCenterX = 465, photoCenterY = 315, photoRadius = 165;
                        ctx.save();
                        ctx.beginPath();
                        ctx.arc(photoCenterX, photoCenterY, photoRadius, 0, Math.PI * 2);
                        ctx.clip();

                        if (isRemoveBgActive) {
                            drawCustomBackground(ctx, currentCustomBg, photoCenterX - photoRadius, photoCenterY - photoRadius, photoRadius * 2, photoRadius * 2);
                            if (lockedPersonImg) {
                                drawImageCover(ctx, lockedPersonImg, photoCenterX - photoRadius, photoCenterY - photoRadius, photoRadius * 2, photoRadius * 2);
                            }
                        } else {
                            drawImageCover(ctx, lockedPhotoImg, photoCenterX - photoRadius, photoCenterY - photoRadius, photoRadius * 2, photoRadius * 2);
                        }

                        ctx.restore();

                        // Garis tepi lingkaran emas tipis
                        ctx.save();
                        ctx.beginPath();
                        ctx.arc(photoCenterX, photoCenterY, photoRadius, 0, Math.PI * 2);
                        ctx.strokeStyle = '#facc15';
                        ctx.lineWidth = 5;
                        ctx.stroke();
                        ctx.restore();

                        // Fade gradient di bawah foto (Y:460 ke Y:525) agar menyatu mulus
                        const fadeGrad = ctx.createLinearGradient(0, 460, 0, 525);
                        fadeGrad.addColorStop(0, 'rgba(15, 23, 42, 0)');
                        fadeGrad.addColorStop(1, 'rgba(15, 23, 42, 1)');
                        ctx.fillStyle = fadeGrad;
                        ctx.fillRect(photoCenterX - photoRadius, 460, photoRadius * 2, 65);

                        // ---- NAMA PEMAIN & PEMISAH EMAS ----
                        // Garis emas atas di Y:535
                        ctx.strokeStyle = '#F59E0B';
                        ctx.lineWidth = 2;
                        ctx.beginPath();
                        ctx.moveTo(sX + 50, 535);
                        ctx.lineTo(sX + sW - 50, 535);
                        ctx.stroke();

                        // Nama Pemain 40px di (375, 585)
                        ctx.textAlign = 'center';
                        ctx.font = '900 40px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#FEF08A';
                        let displayNameFUT = nameVal.toUpperCase();
                        if (ctx.measureText(displayNameFUT).width > sW - 100) {
                            while (ctx.measureText(displayNameFUT + '...').width > sW - 100 && displayNameFUT.length > 0) {
                                displayNameFUT = displayNameFUT.slice(0, -1);
                            }
                            displayNameFUT += '...';
                        }
                        ctx.fillText(displayNameFUT, 375, 585);

                        // Garis emas bawah di Y:605
                        ctx.strokeStyle = '#F59E0B';
                        ctx.lineWidth = 2;
                        ctx.beginPath();
                        ctx.moveTo(sX + 50, 605);
                        ctx.lineTo(sX + sW - 50, 605);
                        ctx.stroke();

                        // ---- 6 STAT GRID (2 kolom x 3 baris, font 32px) ----
                        const statFont = '800 32px "Space Grotesk", monospace';
                        const statLabelFont = '700 18px "Space Grotesk", monospace';
                        const colLeft = 215;   // Kolom kiri X
                        const colRight = 435;  // Kolom kanan X
                        const statRows = [660, 710, 760];
                        const leftStats = [
                            { val: futPac.value, label: 'PAC' },
                            { val: futSho.value, label: 'SHO' },
                            { val: futPas.value, label: 'PAS' }
                        ];
                        const rightStats = [
                            { val: futDri.value, label: 'DRI' },
                            { val: futDef.value, label: 'DEF' },
                            { val: futPhy.value, label: 'PHY' }
                        ];

                        // Garis vertikal pemisah di tengah (X:375, Y:625 ke Y:780)
                        ctx.strokeStyle = '#F59E0B';
                        ctx.lineWidth = 1.5;
                        ctx.beginPath();
                        ctx.moveTo(375, 625);
                        ctx.lineTo(375, 780);
                        ctx.stroke();

                        leftStats.forEach(function(stat, i) {
                            ctx.textAlign = 'right';
                            ctx.font = statFont;
                            ctx.fillStyle = '#FEF08A';
                            ctx.fillText(stat.val, colLeft + 32, statRows[i]);
                            ctx.textAlign = 'left';
                            ctx.font = statLabelFont;
                            ctx.fillStyle = '#E2E8F0';
                            ctx.fillText(stat.label, colLeft + 42, statRows[i]);
                        });

                        rightStats.forEach(function(stat, i) {
                            ctx.textAlign = 'right';
                            ctx.font = statFont;
                            ctx.fillStyle = '#FEF08A';
                            ctx.fillText(stat.val, colRight + 32, statRows[i]);
                            ctx.textAlign = 'left';
                            ctx.font = statLabelFont;
                            ctx.fillStyle = '#E2E8F0';
                            ctx.fillText(stat.label, colRight + 42, statRows[i]);
                        });

                        // ---- LORE (20px, max 2 baris) di Y:825?910 ----
                        ctx.textAlign = 'center';
                        ctx.font = '500 14px "Plus Jakarta Sans", sans-serif'; ctx.fillStyle = '#CBD5E1'; wrapText(ctx, loreVal, 375, 805, 240, 17, 3);

                        // Nomor Seri di Y:945
                        ctx.font = 'bold 9px monospace'; ctx.fillStyle = '#F59E0B'; ctx.fillText('ICON TOTY • ' + serialVal, 375, 895);

                        ctx.restore(); // Akhir clip perisai dalam
                    }

                    // Tampilkan di Mode 1 Card View
                    finalCanvasDataUrl = mainCanvas.toDataURL('image/png', 0.95);
                    cardPreviewImg.src = finalCanvasDataUrl;
                    cardPlaceholder.classList.add('hidden');
                    cardPreviewWrapper.classList.remove('hidden');
                    previewTimestamp.textContent = `${currentTemplate.toUpperCase()} (${dateStr})`;
                }

                // -------------------------------------------------------------
                // CABANG B: MODE 2 PHOTO STRIP + INTERACTIVE STICKERS (600 x 1800 px)
                // -------------------------------------------------------------
                else {
                    const W = 600, H = 1800;
                    mainCanvas.width = W;
                    mainCanvas.height = H;
                    ctx.clearRect(0, 0, W, H);

                    ctx.fillStyle = stripBgColor;
                    ctx.fillRect(0, 0, W, H);

                    const poses = [];
                    for (let i = 0; i < 4; i++) {
                        poses.push(capturedStripPoses[i] || lockedPhotoImg);
                    }

                    const pW = 510, pH = 350, pX = 45, pGap = 20, pTop = 50;

                    // 1. FRAME: Classic Minimalist
                    if (currentStripFrame === 'classic') {
                        for (let i = 0; i < 4; i++) {
                            const pY = pTop + i * (pH + pGap);
                            drawImageCover(ctx, poses[i], pX, pY, pW, pH);
                            ctx.strokeStyle = '#E2E8F0';
                            ctx.lineWidth = 1;
                            ctx.strokeRect(pX, pY, pW, pH);
                        }

                        ctx.textAlign = 'center';
                        ctx.font = '800 32px "Space Grotesk", sans-serif';
                        ctx.fillStyle = (stripBgColor === '#18181B' || stripBgColor === '#581C87') ? '#FFFFFF' : '#0F172A';
                        ctx.fillText('P H O T O B U Y', W / 2, 1600);

                        ctx.font = '600 20px "Plus Jakarta Sans", sans-serif';
                        ctx.fillStyle = (stripBgColor === '#18181B' || stripBgColor === '#581C87') ? '#CBD5E1' : '#475569';
                        ctx.fillText(stripCaptionInput.value.trim() || 'LIFE FOUR CUTS � PHOTO STRIP', W / 2, 1645);

                        ctx.font = '500 15px "Plus Jakarta Sans", sans-serif';
                        ctx.fillStyle = '#94A3B8';
                        ctx.fillText(`${dateStr} � ${timeStr} � 4-CUT MEMORY`, W / 2, 1685);
                    }

                    // 2. FRAME: Retro Film Roll
                    else if (currentStripFrame === 'film') {
                        ctx.fillStyle = '#0D0D11';
                        ctx.fillRect(0, 0, W, H);

                        for (let y = 18; y < H - 20; y += 42) {
                            drawRoundRect(ctx, 14, y, 18, 26, 4);
                            ctx.fillStyle = '#F3F4F6';
                            ctx.fill();
                            drawRoundRect(ctx, W - 32, y, 18, 26, 4);
                            ctx.fillStyle = '#F3F4F6';
                            ctx.fill();
                        }

                        const fW = 496, fH = 345, fX = 52, fTop = 45, fGap = 25;
                        for (let i = 0; i < 4; i++) {
                            const fY = fTop + i * (fH + fGap);
                            drawImageCover(ctx, poses[i], fX, fY, fW, fH);
                        }

                        ctx.font = 'bold 12px monospace';
                        ctx.fillStyle = '#F59E0B';
                        ctx.fillText('01A ?', 36, 210);
                        ctx.fillText('02A ?', 36, 580);
                        ctx.fillText('03A ?', 36, 950);
                        ctx.fillText('04A ?', 36, 1320);

                        ctx.textAlign = 'center';
                        ctx.font = '800 24px monospace';
                        ctx.fillText('PHOTOBUY 400 � ANALOG FILM 35MM', W / 2, 1600);

                        ctx.font = '600 20px "Plus Jakarta Sans", sans-serif';
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillText(stripCaptionInput.value.trim() || 'ANALOG ROLL COLLECTION', W / 2, 1645);

                        ctx.font = '500 14px monospace';
                        ctx.fillStyle = '#9CA3AF';
                        ctx.fillText(`ISO 400 � EXP-04 � ${dateStr.toUpperCase()} ${timeStr}`, W / 2, 1685);
                    }

                    // 3. FRAME: Y2K Checkerboard
                    else if (currentStripFrame === 'y2k') {
                        const sq = 30;
                        for (let y = 0; y < H; y += sq) {
                            for (let x = 0; x < W; x += sq) {
                                const isAlt = ((x / sq) + (y / sq)) % 2 === 0;
                                ctx.fillStyle = isAlt ? stripBgColor : '#F0ABFC';
                                ctx.fillRect(x, y, sq, sq);
                            }
                        }

                        for (let i = 0; i < 4; i++) {
                            const pY = pTop + i * (pH + pGap);
                            drawRoundRect(ctx, pX - 6, pY - 6, pW + 12, pH + 12, 14);
                            ctx.fillStyle = '#FFFFFF';
                            ctx.fill();
                            drawImageCover(ctx, poses[i], pX, pY, pW, pH);
                        }

                        ctx.textAlign = 'center';
                        ctx.font = '800 24px "Space Grotesk", sans-serif';
                        ctx.fillStyle = '#701A75';
                        ctx.fillText('✨ PHOTOBUY 2000s CLUB ?', W / 2, 1610);

                        ctx.font = '700 20px "Plus Jakarta Sans", sans-serif';
                        ctx.fillText(stripCaptionInput.value.trim() || 'CYBER BABY � 2000s', W / 2, 1650);

                        ctx.font = '600 14px monospace';
                        ctx.fillText(`? DIGITAL ARCHIVE � ${dateStr} ?`, W / 2, 1685);
                    }

                    // 4. FRAME: Receipt / Struk Belanja
                    else if (currentStripFrame === 'receipt') {
                        ctx.fillStyle = '#FAF9F6';
                        ctx.fillRect(0, 0, W, H);

                        ctx.fillStyle = '#0F172A';
                        const toothW = 12, toothH = 8;
                        for (let x = 0; x < W; x += toothW) {
                            ctx.beginPath();
                            ctx.moveTo(x, 0); ctx.lineTo(x + toothW / 2, toothH); ctx.lineTo(x + toothW, 0); ctx.fill();
                            ctx.beginPath();
                            ctx.moveTo(x, H); ctx.lineTo(x + toothW / 2, H - toothH); ctx.lineTo(x + toothW, H); ctx.fill();
                        }

                        ctx.textAlign = 'center';
                        ctx.font = 'bold 15px monospace';
                        ctx.fillStyle = '#1E293B';
                        ctx.fillText('✨ PHOTOBUY OFFICIAL STORE ?', W / 2, 55);

                        for (let i = 0; i < 4; i++) {
                            const pY = 85 + i * (340 + 18);
                            drawImageCover(ctx, poses[i], pX, pY, pW, 340);
                            ctx.strokeStyle = '#CBD5E1';
                            ctx.strokeRect(pX, pY, pW, 340);
                        }

                        ctx.textAlign = 'left';
                        ctx.font = '14px monospace';
                        ctx.fillStyle = '#1E293B';
                        ctx.fillText('ITEM: 4-POSE PHOTO STRIP', 50, 1545);
                        ctx.fillText('CAPTION: ' + (stripCaptionInput.value.trim() || 'OFFICIAL GUEST').toUpperCase(), 50, 1570);
                        ctx.fillText(`DATE/TIME: ${dateStr.toUpperCase()} ${timeStr}`, 50, 1595);

                        ctx.fillStyle = '#0F172A';
                        ctx.fillRect(80, 1630, 440, 48);
                        ctx.textAlign = 'center';
                        ctx.font = 'bold 14px monospace';
                        ctx.fillStyle = '#1E293B';
                        ctx.fillText('* 8 9 9 2 0 2 6 0 4 1 8 *', W / 2, 1705);
                        ctx.fillText('*** THANK YOU! KEEP SMILING :) ***', W / 2, 1735);
                    }

                    // 5. FRAME: Wanted / Mugshot
                    else if (currentStripFrame === 'wanted') {
                        ctx.fillStyle = '#E8D5B5';
                        ctx.fillRect(0, 0, W, H);

                        ctx.strokeStyle = '#451A03';
                        ctx.lineWidth = 10;
                        ctx.strokeRect(8, 8, W - 16, H - 16);

                        for (let i = 0; i < 4; i++) {
                            const pY = pTop + i * (pH + pGap);
                            drawImageCover(ctx, poses[i], pX, pY, pW, pH);

                            ctx.strokeStyle = '#451A03';
                            ctx.lineWidth = 3;
                            ctx.strokeRect(pX, pY, pW, pH);
                        }

                        ctx.textAlign = 'center';
                        ctx.font = '800 36px "Rye", serif, "Space Grotesk"';
                        ctx.fillStyle = '#451A03';
                        ctx.fillText('W A N T E D', W / 2, 1600);

                        ctx.font = 'bold 20px monospace';
                        ctx.fillStyle = '#78350F';
                        ctx.fillText((stripCaptionInput.value.trim() || 'SUSPECT RECORD #004').toUpperCase(), W / 2, 1640);

                        ctx.font = '14px monospace';
                        ctx.fillStyle = '#574127';
                        ctx.fillText(`METRO POLICE DEPT � ${dateStr} � CASE #94820`, W / 2, 1680);
                    }

                    renderStickersToCanvas(ctx);

                    // Tampilkan di Mode 2 Strip View (Utuh tanpa scroll terpotong)
                    finalCanvasDataUrl = mainCanvas.toDataURL('image/png', 0.95);
                    stripPreviewImg.src = finalCanvasDataUrl;
                    stripPlaceholder.classList.add('hidden');
                    stripPreviewWrapper.classList.remove('hidden');
                    previewTimestamp.textContent = `${currentStripFrame.toUpperCase()} (${dateStr})`;
                }
            }

            // Real-time Event Listener TCG Form Inputs
            [
                cardNameInput, cardElementInput, cardMainNumberInput,
                cardStarsSelect, cardHeaderEnergyCount, cardFutPosInput, cardSerialInput,
                skill1EnergyCount, skill1Name, skill1Dmg,
                skill2EnergyCount, skill2Name, skill2Dmg,
                yugiAtkInput, yugiDefInput,
                futPac, futSho, futPas, futDri, futDef, futPhy,
                cardLoreInput
            ].forEach(el => {
                if (el) {
                    el.addEventListener('input', () => { if (lockedPhotoImg && currentMode === 'card') renderCanvas(); });
                    el.addEventListener('change', () => { if (lockedPhotoImg && currentMode === 'card') renderCanvas(); });
                }
            });

            // Preset Acak Karakter Lucu TCG (Menggunakan 8 Tipe Bersih)
            const FUNNY_PRESETS = [
                {
                    name: 'Pejuang Si Begadang',
                    element: 'begadang',
                    hp: '320',
                    stars: '8',
                    headerEnergy: '3',
                    skill1Energy: '2',
                    skill2Energy: '4',
                    lore: 'Makhluk nokturnal yang sangat aktif di atas jam 11 malam. Sering ditemukan di depan laptop sambil overthinking.',
                    skill1: 'Kopi Hitam Gelas Jumbo', dmg1: '70',
                    skill2: 'Deadline Berantai Tanpa Ampun', dmg2: '260',
                    atk: '3500', def: '2800', pos: 'ST'
                },
                {
                    name: 'Lord Sultan Payday',
                    element: 'sultan',
                    hp: '500',
                    stars: '10',
                    headerEnergy: '5',
                    skill1Energy: '3',
                    skill2Energy: '5',
                    lore: 'Hanya bertahan selama 3 hari setelah tanggal 25. Menghabiskan saldo untuk checkout kopi kekinian dan sneakers baru.',
                    skill1: 'Checkout Keranjang Belanja', dmg1: '120',
                    skill2: 'Traktir Teman Sekampung', dmg2: '400',
                    atk: '4500', def: '1200', pos: 'CAM'
                },
                {
                    name: 'Mahasiswa Skripsian',
                    element: 'ngantuk',
                    hp: '150',
                    stars: '4',
                    headerEnergy: '2',
                    skill1Energy: '1',
                    skill2Energy: '3',
                    lore: 'Memiliki kekebalan tubuh rendah karena asupan mie instan berlebih. Menghindar saat ditanya kapan wisuda.',
                    skill1: 'Revisi Bab 4 Dadakan', dmg1: '80',
                    skill2: 'Tidur Seharian Penuh', dmg2: '180',
                    atk: '2200', def: '4000', pos: 'GK'
                },
                {
                    name: 'Master Overthinking',
                    element: 'overthinking',
                    hp: '280',
                    stars: '9',
                    headerEnergy: '4',
                    skill1Energy: '2',
                    skill2Energy: '4',
                    lore: 'Menganalisis chat "P" dari crush selama 4 jam penuh. Mendadak merasa seluruh dunia sedang membicarakan dirinya.',
                    skill1: 'Analisis Chat Crush 4 Jam', dmg1: '95',
                    skill2: 'Skenario Terburuk Tengah Malam', dmg2: '310',
                    atk: '3800', def: '2500', pos: 'CM'
                },
                {
                    name: 'Badut Cinta Sejati',
                    element: 'badut',
                    hp: '210',
                    stars: '6',
                    headerEnergy: '3',
                    skill1Energy: '2',
                    skill2Energy: '3',
                    lore: 'Selalu ada saat si dia butuh tempat curhat, tapi tidak pernah masuk ke dalam cerita bahagianya. Hati sekuat baja tahan banting.',
                    skill1: 'Hanya Di-Read Doang', dmg1: '50',
                    skill2: 'Tersenyum Dalam Tangisan', dmg2: '220',
                    atk: '2600', def: '3200', pos: 'CB'
                },
                {
                    name: 'Sobat Bokek Akhir Bulan',
                    element: 'bokek',
                    hp: '100',
                    stars: '3',
                    headerEnergy: '1',
                    skill1Energy: '1',
                    skill2Energy: '2',
                    lore: 'Saldo rekening tersisa Rp 2.300. Mengandalkan promo gratis ongkir dan kupon diskon makanan untuk bertahan hidup.',
                    skill1: 'Makan Promag Pengganjal Lapar', dmg1: '40',
                    skill2: 'Pinjam Dulu Seratus', dmg2: '150',
                    atk: '1800', def: '1500', pos: 'RB'
                },
                {
                    name: 'Agen Red Flag Berbahaya',
                    element: 'red_flag',
                    hp: '420',
                    stars: '11',
                    headerEnergy: '5',
                    skill1Energy: '3',
                    skill2Energy: '5',
                    lore: 'Spesialis ghosting tanpa sebab dan datang kembali saat bosan. Memiliki pesona mematikan yang sulit ditolak korbannya.',
                    skill1: 'Ghosting Tanpa Kabar', dmg1: '140',
                    skill2: 'Manipulasi Gaslighting Brutal', dmg2: '380',
                    atk: '4200', def: '2100', pos: 'LW'
                },
                {
                    name: 'Penghuni Gua Nolep',
                    element: 'nolep',
                    hp: '350',
                    stars: '7',
                    headerEnergy: '3',
                    skill1Energy: '2',
                    skill2Energy: '4',
                    lore: 'Tidak keluar kamar selama 2 minggu berturut-turut. Menghindari kontak mata dengan manusia nyata dan alergi keramaian.',
                    skill1: 'Mode Silent Pesawat Aktif', dmg1: '85',
                    skill2: 'Maraton Anime 24 Jam', dmg2: '290',
                    atk: '3200', def: '3800', pos: 'LB'
                }
            ];

            let presetIdx = 0;
            btnRandomizePreset.addEventListener('click', () => {
                presetIdx = (presetIdx + 1) % FUNNY_PRESETS.length;
                const p = FUNNY_PRESETS[presetIdx];
                cardNameInput.value = p.name;
                cardElementInput.value = p.element;
                cardMainNumberInput.value = p.hp;
                cardStarsSelect.value = p.stars;
                cardHeaderEnergyCount.value = p.headerEnergy;
                skill1EnergyCount.value = p.skill1Energy;
                skill2EnergyCount.value = p.skill2Energy;
                cardLoreInput.value = p.lore;
                skill1Name.value = p.skill1;
                skill1Dmg.value = p.dmg1;
                skill2Name.value = p.skill2;
                skill2Dmg.value = p.dmg2;
                yugiAtkInput.value = p.atk;
                yugiDefInput.value = p.def;
                cardFutPosInput.value = p.pos;
                if (lockedPhotoImg) renderCanvas();
            });

            // Retake Handler untuk Kedua Mode
            function executeRetake() {
                lockedPhotoImg = null;
                lockedPersonImg = null;
                capturedStripPoses = [];
                stripStickers = [];
                selectedStickerId = null;
                finalCanvasDataUrl = null;

                cardPreviewImg.src = '';
                cardPreviewWrapper.classList.add('hidden');
                cardPlaceholder.classList.remove('hidden');

                stripPreviewImg.src = '';
                stripPreviewWrapper.classList.add('hidden');
                stripPlaceholder.classList.remove('hidden');

                previewTimestamp.textContent = 'Belum ada foto';
                hideFeedback();
            }

            document.querySelectorAll('.btn-retake-action').forEach(b => b.addEventListener('click', executeRetake));

            // Trigger Download File
            function triggerDownload() {
                if (!finalCanvasDataUrl) return;
                const link = document.createElement('a');
                link.download = `photobuy_${currentMode}_${Date.now()}.png`;
                link.href = finalCanvasDataUrl;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }

            document.querySelectorAll('.btn-download-action').forEach(b => b.addEventListener('click', triggerDownload));

            // Simpan ke Laravel & Download Sekaligus
            async function executeSaveAndDownload() {
                if (!finalCanvasDataUrl) {
                    showFeedback('error', 'Peringatan', 'Silakan jepret foto terlebih dahulu.');
                    return;
                }

                triggerDownload();
                setSaveButtonLoading(true);
                hideFeedback();

                try {
                    const response = await fetch("{{ route('photobooth.save') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ image: finalCanvasDataUrl })
                    });

                    const result = await response.json();

                    if (response.ok && result.success) {
                        showFeedback('success', 'Berhasil Disimpan & Diunduh!', 'Foto hasil jepretan telah tersimpan di server Laravel dan terunduh ke perangkat Anda.', result.url);
                    } else {
                        showFeedback('error', 'Menyimpan ke Cloud...', result.message || 'Mengunggah foto ke Supabase & Google Sheets...');
                    }
                } catch (error) {
                    showFeedback('error', 'Kesalahan Jaringan', 'File berhasil terunduh, namun gagal tersimpan ke server Laravel.');
                } finally {
                    setSaveButtonLoading(false);
                }
            }

            document.querySelectorAll('.btn-save-action').forEach(b => b.addEventListener('click', executeSaveAndDownload));

            function setSaveButtonLoading(isLoading) {
                document.querySelectorAll('.btn-save-action').forEach(btn => {
                    btn.disabled = isLoading;
                    const spinner = btn.querySelector('.save-spinner');
                    const icon = btn.querySelector('.save-icon');
                    const text = btn.querySelector('.save-text');

                    if (isLoading) {
                        if (spinner) spinner.classList.remove('hidden');
                        if (icon) icon.classList.add('hidden');
                        if (text) text.textContent = 'Menyimpan...';
                        btn.classList.add('opacity-75', 'cursor-not-allowed');
                    } else {
                        if (spinner) spinner.classList.add('hidden');
                        if (icon) icon.classList.remove('hidden');
                        if (text) text.textContent = currentMode === 'card' ? 'Simpan & Download Kartu' : 'Simpan & Download Strip';
                        btn.classList.remove('opacity-75', 'cursor-not-allowed');
                    }
                });
            }

            function showFeedback(type, title, message, url = null) {
                feedbackCard.classList.remove('hidden');
                feedbackTitle.textContent = title;
                feedbackMessage.textContent = message;

                if (type === 'success') {
                    feedbackCard.className = 'mt-4 p-3.5 rounded-xl border bg-emerald-950/50 border-emerald-800/80 text-xs transition-all';
                    feedbackIcon.textContent = '✅';
                    if (url) {
                        feedbackActionArea.classList.remove('hidden');
                        feedbackLink.href = url;
                    } else {
                        feedbackActionArea.classList.add('hidden');
                    }
                } else {
                    feedbackCard.className = 'mt-4 p-3.5 rounded-xl border bg-rose-950/50 border-rose-800/80 text-xs transition-all';
                    feedbackIcon.textContent = '✅';
                    feedbackActionArea.classList.add('hidden');
                }
            }

            function hideFeedback() {
                feedbackCard.classList.add('hidden');
                feedbackActionArea.classList.add('hidden');
            }

            // Inisialisasi awal
            initCamera();
            initMediaPipe();
            applyEffect('normal');
            switchMode('card');
            switchTemplate('pokebuy');
        });
    </script>
<div id="studioShutterOverlay">
  <div class="shutter-blade-top"></div>
  <div class="shutter-blade-bottom"></div>
</div>
<div id="studioFlashLayer"></div>

<script>
(function() {
  let isTransitioning = false;

  function playShutterClick() {
    try {
      const ctx = new (window.AudioContext || window.webkitAudioContext)();
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = 'triangle';
      osc.frequency.setValueAtTime(520, ctx.currentTime);
      osc.frequency.exponentialRampToValueAtTime(95, ctx.currentTime + 0.09);
      gain.gain.setValueAtTime(0.2, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.1);
      osc.connect(gain); gain.connect(ctx.destination);
      osc.start(); osc.stop(ctx.currentTime + 0.11);
    } catch (e) {}
  }

  function runSingleShutterTransition() {
    if (isTransitioning) return;
    isTransitioning = true;
    const overlay = document.getElementById('studioShutterOverlay');
    const flash = document.getElementById('studioFlashLayer');
    playShutterClick();
    overlay.classList.add('closed');

    setTimeout(() => {
      flash.classList.add('flash');
      requestAnimationFrame(() => setTimeout(() => flash.classList.remove('flash'), 40));
      overlay.classList.remove('closed');
      setTimeout(() => { isTransitioning = false; }, 350);
    }, 300);
  }

  window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('h2, h3').forEach(heading => {
      const t = (heading.innerText || '').trim();
      if (t.startsWith('Mode 1:') || t.startsWith('Mode 2:')) {
        const card = heading.closest('div');
        if (card) card.classList.add('arcade-card');
      }
    });

    const heroIcon = document.querySelector('h1')?.previousElementSibling;
    if (heroIcon) heroIcon.classList.add('float-hero-icon');

    document.querySelectorAll('button').forEach(btn => {
      if ((btn.innerText || '').includes('Buka Studio')) {
        btn.classList.add('arcade-cta');
        btn.addEventListener('click', runSingleShutterTransition);
      }
    });
  });
})();
</script>
<!-- TCG_IMAGE_ADJUSTER_START -->
<style>
  #tcgFaceBox {
    display: none;
    margin: 14px auto;
    padding: 14px 16px;
    max-width: 430px;
    background: #FFFFFF;
    color: #0F172A;
    border: 2.5px solid #0F172A;
    border-radius: 16px;
    box-shadow: 5px 5px 0px #38BDF8;
    text-align: left;
  }
  #tcgFaceBox.show { display: block !important; }
  .tfb-top {
    display: flex; justify-content: space-between; align-items: center;
    font-weight: 800; font-size: 13px; margin-bottom: 10px;
    padding-bottom: 6px; border-bottom: 1.5px dashed #CBD5E1;
  }
  .tfb-zoom-btns { display: flex; gap: 6px; align-items: center; }
  .tfb-btn {
    background: #FACC15; color: #0F172A; border: 2px solid #0F172A;
    border-radius: 8px; padding: 3px 10px; font-size: 12px; font-weight: 800;
    cursor: pointer; box-shadow: 2px 2px 0px #0F172A;
  }
  .tfb-btn:active { transform: translate(1px, 1px); box-shadow: none; }
  .tfb-row {
    display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-size: 12px; font-weight: 700;
  }
  .tfb-row label { width: 78px; flex-shrink: 0; }
  .tfb-row input[type="range"] { flex: 1; accent-color: #0284C7; cursor: pointer; }
  .tfb-val { width: 44px; text-align: right; color: #0284C7; font-variant-numeric: tabular-nums; }
</style>

<div id="tcgFaceBox">
  <div class="tfb-top">
    <span>🧑 Atur Foto di Bingkai TCG</span>
    <div class="tfb-zoom-btns">
      <button type="button" id="tfbZoomOut" class="tfb-btn">➖ Out</button>
      <button type="button" id="tfbZoomIn" class="tfb-btn">➕ In</button>
      <button type="button" id="tfbReset" class="tfb-btn" style="background:#E2E8F0;">Reset</button>
    </div>
  </div>
  <div class="tfb-row">
    <label>🔍 Zoom</label>
    <input type="range" id="tfbZoomRange" min="0.4" max="2.5" step="0.02" value="1">
    <span id="tfbZoomLabel" class="tfb-val">100%</span>
  </div>
  <div class="tfb-row">
    <label>↔️ Kiri/Kanan</label>
    <input type="range" id="tfbXRange" min="-150" max="150" step="1" value="0">
    <span id="tfbXLabel" class="tfb-val">0</span>
  </div>
  <div class="tfb-row">
    <label>↕️ Atas/Bawah</label>
    <input type="range" id="tfbYRange" min="-150" max="150" step="1" value="0">
    <span id="tfbYLabel" class="tfb-val">0</span>
  </div>
</div>

<script>
(function() {
  function updateFaceControlUI() {
    if (!window.tcgFaceAdj) return;
    const zR = document.getElementById('tfbZoomRange');
    const xR = document.getElementById('tfbXRange');
    const yR = document.getElementById('tfbYRange');
    if (zR) zR.value = window.tcgFaceAdj.zoom;
    if (xR) xR.value = window.tcgFaceAdj.x;
    if (yR) yR.value = window.tcgFaceAdj.y;
    document.getElementById('tfbZoomLabel').textContent = Math.round(window.tcgFaceAdj.zoom * 100) + '%';
    document.getElementById('tfbXLabel').textContent = window.tcgFaceAdj.x;
    document.getElementById('tfbYLabel').textContent = window.tcgFaceAdj.y;
    if (typeof window.triggerTcgFaceRender === 'function') window.triggerTcgFaceRender();
  }

  window.addEventListener('DOMContentLoaded', () => {
    const zR = document.getElementById('tfbZoomRange');
    const xR = document.getElementById('tfbXRange');
    const yR = document.getElementById('tfbYRange');

    zR?.addEventListener('input', () => { window.tcgFaceAdj.zoom = parseFloat(zR.value); updateFaceControlUI(); });
    xR?.addEventListener('input', () => { window.tcgFaceAdj.x = parseInt(xR.value, 10); updateFaceControlUI(); });
    yR?.addEventListener('input', () => { window.tcgFaceAdj.y = parseInt(yR.value, 10); updateFaceControlUI(); });

    document.getElementById('tfbZoomOut')?.addEventListener('click', () => {
      window.tcgFaceAdj.zoom = Math.max(0.4, +(window.tcgFaceAdj.zoom - 0.1).toFixed(2));
      updateFaceControlUI();
    });
    document.getElementById('tfbZoomIn')?.addEventListener('click', () => {
      window.tcgFaceAdj.zoom = Math.min(2.5, +(window.tcgFaceAdj.zoom + 0.1).toFixed(2));
      updateFaceControlUI();
    });
    document.getElementById('tfbReset')?.addEventListener('click', () => {
      if (typeof window.resetTcgFaceAdj === 'function') window.resetTcgFaceAdj();
      updateFaceControlUI();
    });

    // Munculkan kotak kontrol otomatis setelah foto TCG dijepret
    setInterval(() => {
      const box = document.getElementById('tcgFaceBox');
      if (!box) return;
      const ready = (typeof window.hasLockedTcgPhoto === 'function') && window.hasLockedTcgPhoto();
      if (ready) {
        if (box.parentElement === document.body || !box.classList.contains('show')) {
          box.classList.add('show');
          // Cari elemen hasil kartu TCG yang ukurannya besar (canvas atau img preview)
          const previewEl = Array.from(document.querySelectorAll('canvas, img')).find(el => {
            if (el.id === 'liveCameraCanvas' || el.id === 'liveWarpBufferCanvas') return false;
            const rect = el.getBoundingClientRect();
            return rect.width >= 150 && rect.height >= 200 && el.offsetParent !== null;
          });
          if (previewEl && previewEl.parentElement) {
            previewEl.insertAdjacentElement('afterend', box);
          } else {
            // Fallback: taruh tepat di atas tombol Download
            const dlBtn = Array.from(document.querySelectorAll('button, a')).find(b =>
              (b.innerText || '').toLowerCase().includes('download')
            );
            if (dlBtn && dlBtn.parentElement) {
              dlBtn.parentElement.insertAdjacentElement('beforebegin', box);
            }
          }
        }
      } else {
        box.classList.remove('show');
      }
    }, 350);
  });
})();
</script>
<!-- TCG_IMAGE_ADJUSTER_END -->
</body>
</html>
