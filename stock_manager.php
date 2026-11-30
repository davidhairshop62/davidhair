<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <title>Stock Inventory Manager | David Hair Admin</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            darkBg: '#0B132B',
                            cardBg: '#1C2541',
                            cardInner: '#151E38',
                            inner: '#151E38',
                            border: '#2E3A59',
                            textMain: '#F1F5F9',
                            textMuted: '#94A3B8',
                            teal: '#0D9488',
                            tealLight: '#14B8A6',
                            bronze: '#D97706'
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif']
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- html2pdf.js for Client-Side PDF Generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <!-- Chart.js for Daily Visitor Analytics Charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        html, body { max-width: 100%; overflow-x: hidden; }
        .teal-gradient { background: linear-gradient(135deg, #0D9488 0%, #0284C7 100%); }
        .bronze-gradient { background: linear-gradient(135deg, #D97706 0%, #B45309 100%); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        /* Always-visible sleek scrollbar for Stock & Admin tables */
        .dh-visible-scroll {
            scrollbar-width: thin;
            scrollbar-color: #14B8A6 #151E38;
        }
        .dh-visible-scroll::-webkit-scrollbar {
            width: 9px;
            height: 9px;
        }
        .dh-visible-scroll::-webkit-scrollbar-track {
            background: #0F172A;
            border-radius: 999px;
        }
        .dh-visible-scroll::-webkit-scrollbar-thumb {
            background: #0D9488;
            border-radius: 999px;
            border: 2px solid #0F172A;
        }
        .dh-visible-scroll::-webkit-scrollbar-thumb:hover {
            background: #14B8A6;
        }
        button, a, input, select, textarea { touch-action: manipulation; }

        /* Mobile Optimization for Galaxy S24 Ultra (6.8", 19.5:9, ~384-412px CSS viewport) & phones */
        @media (max-width: 767px) {
            .overflow-x-auto {
                -webkit-overflow-scrolling: touch;
                max-width: 100%;
            }
            /* Prevent modal horizontal clipping on narrow mobile viewports */
            .fixed.inset-0 > div {
                max-width: calc(100vw - 1rem) !important;
                max-height: 92dvh;
            }
            .mobile-safe-bottom {
                padding-bottom: max(0.5rem, env(safe-area-inset-bottom));
            }
        }

        /* PRINT STYLES FOR INVOICE / RECEIPT */
        @media print {
            body {
                background: #ffffff !important;
                color: #111827 !important;
            }
            body > *:not(#printable-invoice-modal) {
                display: none !important;
            }
            #printable-invoice-modal {
                position: static !important;
                background: transparent !important;
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
                overflow: visible !important;
            }
            #printable-invoice-modal .no-print {
                display: none !important;
            }
            #printable-invoice {
                position: static !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 20px !important;
                background: #ffffff !important;
                color: #111827 !important;
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
</head>
<body class="bg-brand-darkBg text-brand-textMain font-sans antialiased min-h-screen overflow-x-hidden" x-data="stockManagerApp()">

    <!-- 1. ADMIN LOGIN MODAL SCREEN (Shown if not authenticated) -->
    <div x-show="!isAuthenticated" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/98 backdrop-blur-md">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-md w-full p-6 sm:p-8 space-y-6 shadow-2xl">
            <div class="text-center space-y-2">
                <div class="w-12 h-12 rounded-xl teal-gradient flex items-center justify-center font-heading font-extrabold text-white text-2xl mx-auto shadow-md">
                    DH
                </div>
                <h2 class="font-heading text-xl sm:text-2xl font-bold text-white tracking-tight">David Hair Admin Authentication</h2>
                <p class="text-xs text-brand-textMuted">Enter Admin ID and Password to manage stock inventory & AI simulator.</p>
            </div>

            <!-- Login Form -->
            <form @submit.prevent="login()" class="space-y-4 text-xs">
                <div x-show="loginError" x-cloak class="p-3 rounded-lg bg-rose-950/80 border border-rose-800 text-rose-300 text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation flex-shrink-0"></i>
                    <span x-text="loginError"></span>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">Admin ID (Email)</label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input type="email" x-model="loginForm.email" required placeholder="shc9607@gmail.com" class="w-full bg-brand-darkBg border border-brand-border rounded-lg pl-10 pr-4 py-2.5 text-white font-medium outline-none focus:border-brand-teal min-h-[44px]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input :type="showPassword ? 'text' : 'password'" x-model="loginForm.password" required placeholder="••••••••" class="w-full bg-brand-darkBg border border-brand-border rounded-lg pl-10 pr-10 py-2.5 text-white font-mono text-sm outline-none focus:border-brand-teal min-h-[44px]">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white p-1">
                            <i :class="showPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" :disabled="isLoggingIn" class="w-full teal-gradient py-3.5 rounded-xl text-white font-bold text-xs uppercase tracking-wider shadow-lg hover:opacity-95 transition-all min-h-[48px] flex items-center justify-center gap-2 disabled:opacity-50">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span x-text="isLoggingIn ? 'Authenticating...' : 'Sign In to Stock Manager'"></span>
                </button>
            </form>

            <div class="pt-2 text-center text-[11px] text-brand-textMuted border-t border-brand-border/60">
                Authorized Staff Only &bull; David Hair Systems Pty Ltd
            </div>
        </div>
    </div>

    <!-- 2. MAIN DASHBOARD CONTENT (Shown if authenticated) -->
    <div x-show="isAuthenticated" x-cloak>
        <!-- Header / Navbar (Responsive for Galaxy S24 Ultra Mobile & Desktop) -->
        <header class="bg-brand-cardBg/95 backdrop-blur-md border-b border-brand-border sticky top-0 z-30 shadow-lg">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-14 sm:h-20 flex items-center justify-between gap-2">
                <!-- Left: Logo & Brand -->
                <div class="flex items-center gap-2 sm:gap-3 min-w-0 shrink">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl teal-gradient flex items-center justify-center font-heading font-extrabold text-white text-sm sm:text-xl shadow-md shrink-0">
                        DH
                    </div>
                    <div class="min-w-0">
                        <h1 class="font-heading text-sm sm:text-xl font-bold text-white tracking-tight leading-tight truncate">
                            <span class="hidden sm:inline">Stock &amp; AI Manager</span>
                            <span class="sm:hidden">DH Admin</span>
                        </h1>
                        <span class="hidden sm:block text-[11px] text-brand-tealLight font-bold uppercase tracking-wider">David Hair MySQL Admin Console</span>
                    </div>
                </div>

                <!-- Right: Compact Mobile / Full Desktop Action Controls -->
                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    <!-- Language Switcher (Flag icons) -->
                    <div class="flex items-center gap-0.5 sm:gap-1 bg-brand-inner border border-brand-border rounded-lg p-0.5 sm:p-1 text-xs sm:text-sm font-bold">
                        <button type="button" @click="setLang('en')" :class="lang === 'en' ? 'bg-brand-teal text-white shadow' : 'text-slate-400 opacity-70'" class="px-1.5 sm:px-2 py-0.5 sm:py-1 rounded transition-all" title="English">🇦🇺</button>
                        <button type="button" @click="setLang('ko')" :class="lang === 'ko' ? 'bg-brand-teal text-white shadow' : 'text-slate-400 opacity-70'" class="px-1.5 sm:px-2 py-0.5 sm:py-1 rounded transition-all" title="한국어">🇰🇷</button>
                    </div>

                    <div class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-brand-inner border border-brand-border text-xs text-slate-300 font-mono">
                        <i class="fa-solid fa-user-shield text-brand-tealLight"></i>
                        <span x-text="currentUser"></span>
                    </div>

                    <a href="/" target="_blank" class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border text-xs font-semibold px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center gap-1.5" title="View Site">
                        <i class="fa-solid fa-globe text-brand-tealLight"></i>
                        <span class="hidden md:inline">View Site</span>
                    </a>

                    <template x-if="activeTab === 'stock'">
                        <button @click="openModal('add')" class="teal-gradient hover:opacity-95 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap">
                            <i class="fa-solid fa-plus"></i>
                            <span class="sm:hidden">Stock</span>
                            <span class="hidden sm:inline">Add New Stock</span>
                        </button>
                    </template>
                    <template x-if="activeTab === 'ai_styles'">
                        <button @click="openAiModal('add')" class="teal-gradient hover:opacity-95 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap">
                            <i class="fa-solid fa-plus"></i>
                            <span class="sm:hidden">AI Style</span>
                            <span class="hidden sm:inline">Add AI Hairstyle</span>
                        </button>
                    </template>
                    <template x-if="activeTab === 'bookings'">
                        <div class="flex items-center gap-1.5">
                            <button @click="openNewBookingModal()" class="teal-gradient hover:opacity-95 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-calendar-plus"></i>
                                <span class="sm:hidden">Book</span>
                                <span class="hidden sm:inline">+ New Booking</span>
                            </button>
                            <a href="/qr_booking_card.html#booking" target="_blank" class="bg-brand-inner hover:bg-slate-800 text-teal-300 border border-teal-500/40 text-[11px] sm:text-xs font-bold px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center gap-1.5 whitespace-nowrap" title="예약 직통 QR 코드 보기/인쇄">
                                <i class="fa-solid fa-qrcode"></i>
                                <span class="hidden sm:inline">Booking QR</span>
                            </a>
                            <button @click="loadBookings()" class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border text-xs font-semibold px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center" title="Refresh Bookings">
                                <i class="fa-solid fa-rotate" :class="{ 'fa-spin': isLoadingBookings }"></i>
                            </button>
                        </div>
                    </template>
                    <template x-if="activeTab === 'members'">
                        <div class="flex items-center gap-1.5">
                            <button @click="openMemberModal('add')" class="teal-gradient hover:opacity-95 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-user-plus"></i>
                                <span class="sm:hidden">Member</span>
                                <span class="hidden sm:inline">+ Add Member</span>
                            </button>
                            <button @click="loadMembers()" class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border text-xs font-semibold px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center" title="Refresh Members">
                                <i class="fa-solid fa-rotate" :class="{ 'fa-spin': isLoadingMembers }"></i>
                            </button>
                        </div>
                    </template>
                    <template x-if="activeTab === 'invoices'">
                        <div class="flex items-center gap-1.5">
                            <button @click="openNewInvoiceModal()" class="teal-gradient hover:opacity-95 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-plus"></i>
                                <span class="sm:hidden">Invoice</span>
                                <span class="hidden sm:inline">+ Create Invoice</span>
                            </button>
                            <button @click="loadInvoices()" class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border text-xs font-semibold px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center" title="Refresh Invoices">
                                <i class="fa-solid fa-rotate" :class="{ 'fa-spin': isLoadingInvoices }"></i>
                            </button>
                        </div>
                    </template>
                    <template x-if="activeTab === 'gallery'">
                        <div class="flex items-center gap-1.5">
                            <button @click="openGalleryCaseModal('add')" class="teal-gradient hover:opacity-95 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 cursor-pointer whitespace-nowrap">
                                <i class="fa-solid fa-plus"></i>
                                <span class="sm:hidden">B/A</span>
                                <span class="hidden sm:inline">Add B/A Case</span>
                            </button>
                            <a href="gallery.html" target="_blank" class="hidden sm:flex px-3 py-2.5 bg-brand-inner hover:bg-slate-700 border border-brand-border rounded-lg text-slate-300 hover:text-white text-xs font-semibold items-center gap-1.5 transition-colors">
                                <i class="fa-solid fa-arrow-up-right-from-square text-brand-tealLight"></i>
                                <span>Preview Gallery</span>
                            </a>
                        </div>
                    </template>
                    <template x-if="activeTab === 'pricing'">
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="savePricingConfig()" :disabled="isSavingPricing" class="teal-gradient hover:opacity-95 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-4 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 disabled:opacity-50 whitespace-nowrap">
                                <i class="fa-solid fa-spinner fa-spin" x-show="isSavingPricing"></i>
                                <i class="fa-solid fa-floppy-disk" x-show="!isSavingPricing"></i>
                                <span class="sm:hidden" x-text="isSavingPricing ? '...' : 'Save'"></span>
                                <span class="hidden sm:inline" x-text="isSavingPricing ? 'Saving...' : 'Save Pricing'"></span>
                            </button>
                            <button @click="loadPricingConfig()" class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border text-xs font-semibold px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center" title="Reload Pricing">
                                <i class="fa-solid fa-rotate" :class="{ 'fa-spin': isLoadingPricing }"></i>
                            </button>
                        </div>
                    </template>
                    <template x-if="activeTab === 'analytics'">
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="exportAnalyticsCsv()" class="hidden sm:flex bg-brand-inner hover:bg-slate-800 text-slate-200 border border-brand-border text-xs font-semibold px-3 py-2.5 rounded-lg transition-colors items-center gap-1.5" title="Export CSV Report">
                                <i class="fa-solid fa-file-csv text-emerald-400"></i>
                                <span class="hidden md:inline">CSV 내보내기</span>
                            </button>
                            <button type="button" @click="syncApacheLogs()" :disabled="isSyncingLogs" class="bg-cyan-950/80 hover:bg-cyan-900 border border-cyan-700 text-cyan-200 text-xs font-semibold px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center gap-1.5 disabled:opacity-50" title="Sync Apache Logs">
                                <i class="fa-solid fa-rotate" :class="{ 'fa-spin': isSyncingLogs }"></i>
                                <span class="hidden md:inline">서버 로그 동기화</span>
                            </button>
                            <button type="button" @click="loadAnalytics()" :disabled="isLoadingAnalytics" class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border text-xs font-semibold px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center" title="Refresh Analytics">
                                <i class="fa-solid fa-arrows-rotate" :class="{ 'fa-spin': isLoadingAnalytics }"></i>
                            </button>
                        </div>
                    </template>
                    <template x-if="activeTab === 'cap_guide'">
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="openCapGuideModal('add')" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-4 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-plus"></i>
                                <span class="sm:hidden">New</span>
                                <span class="hidden sm:inline">Add Guide</span>
                            </button>
                            <a href="/comparison.html" target="_blank" class="hidden sm:flex bg-brand-inner hover:bg-slate-800 text-indigo-300 border border-brand-border text-xs font-semibold px-3 py-2.5 rounded-lg transition-colors items-center gap-1.5" title="Open Live Buyer's & Stylist's Guide">
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                <span class="hidden md:inline">View Guide</span>
                            </a>
                            <button type="button" @click="loadCapGuide()" :disabled="isLoadingCapGuide" class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border text-xs font-semibold px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center" title="Reload Cap Guide">
                                <i class="fa-solid fa-rotate" :class="{ 'fa-spin': isLoadingCapGuide }"></i>
                            </button>
                        </div>
                    </template>
                    <template x-if="activeTab === 'hero_videos'">
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="openHeroVideoModal('add')" class="bg-rose-600 hover:bg-rose-500 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-4 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-plus"></i>
                                <span class="sm:hidden">New</span>
                                <span class="hidden sm:inline">Add Video</span>
                            </button>
                            <a href="/" target="_blank" class="hidden sm:flex bg-brand-inner hover:bg-slate-800 text-rose-300 border border-brand-border text-xs font-semibold px-3 py-2.5 rounded-lg transition-colors items-center gap-1.5" title="Open Live Home Hero">
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                <span class="hidden md:inline">View Hero</span>
                            </a>
                            <button type="button" @click="loadHeroVideos()" :disabled="isLoadingHeroVideos" class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border text-xs font-semibold px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center" title="Reload Hero Videos">
                                <i class="fa-solid fa-rotate" :class="{ 'fa-spin': isLoadingHeroVideos }"></i>
                            </button>
                        </div>
                    </template>
                    <template x-if="activeTab === 'cost_calc'">
                        <div class="flex items-center gap-1.5">
                            <a href="code_artifact.html" target="_blank" class="teal-gradient hover:opacity-95 text-white font-bold text-[11px] sm:text-xs uppercase tracking-wider px-2.5 sm:px-3.5 py-2 sm:py-2.5 rounded-lg shadow-md transition-all flex items-center gap-1.5 whitespace-nowrap" title="새 창으로 원가 계산기 열기">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                <span class="sm:hidden">새창</span>
                                <span class="hidden sm:inline">새 창으로 열기</span>
                            </a>
                        </div>
                    </template>

                    <button @click="logout()" class="bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-xs font-bold px-2.5 sm:px-3 py-2 sm:py-2.5 rounded-lg transition-colors flex items-center gap-1.5" title="Sign Out">
                        <i class="fa-solid fa-power-off"></i>
                        <span class="hidden md:inline">Logout</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- FLOATING TOAST NOTIFICATION -->
        <div x-show="toastMessage" 
             x-cloak 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform -translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 transform -translate-y-4 scale-95"
             class="fixed top-16 left-3 right-3 sm:left-auto sm:top-6 sm:right-6 z-50 bg-emerald-950/95 border-2 border-emerald-500 text-emerald-200 px-4 sm:px-5 py-3 rounded-2xl shadow-2xl flex items-center gap-3 font-bold text-xs backdrop-blur-md">
            <i class="fa-solid fa-circle-check text-emerald-400 text-lg shrink-0"></i>
            <span x-text="toastMessage" class="break-words"></span>
        </div>

        <!-- Main Content Container -->
        <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6 pb-20 space-y-4 sm:space-y-5">

            <!-- Top Navigation Tab Switcher (Compact Menu Buttons) -->
            <div class="flex items-center gap-1 sm:gap-1.5 border-b border-brand-border pb-2 overflow-x-auto no-scrollbar -mx-3 px-3 sm:mx-0 sm:px-0">
                <button @click="activeTab = 'stock'" 
                        :class="activeTab === 'stock' ? 'bg-brand-teal text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-boxes-stacked text-[11px]"></i> Stock
                </button>
                <button @click="activeTab = 'ai_styles'; loadAiStyles()" 
                        :class="activeTab === 'ai_styles' ? 'bg-brand-teal text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-scissors text-amber-400 text-[11px]"></i> AI Styles
                </button>
                <button @click="activeTab = 'bookings'; loadBookings()" 
                        :class="activeTab === 'bookings' ? 'bg-brand-teal text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-calendar-check text-emerald-400 text-[11px]"></i> Bookings
                    <template x-if="pendingBookingsCount > 0">
                        <span class="px-1.5 py-0 text-[9px] font-black rounded-full bg-rose-500 text-white animate-pulse" x-text="pendingBookingsCount"></span>
                    </template>
                </button>
                <button @click="activeTab = 'members'; loadMembers()" 
                        :class="activeTab === 'members' ? 'bg-brand-teal text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-users-gear text-purple-400 text-[11px]"></i> Members
                    <template x-if="members.length > 0">
                        <span class="px-1.5 py-0 text-[9px] font-black rounded-full bg-purple-500/30 text-purple-300 border border-purple-500/40" x-text="members.length"></span>
                    </template>
                </button>
                <button @click="activeTab = 'sections'; loadSections()" 
                        :class="activeTab === 'sections' ? 'bg-brand-teal text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-layer-group text-sky-400 text-[11px]"></i> Sections
                </button>
                <button @click="activeTab = 'invoices'; loadInvoices()" 
                        :class="activeTab === 'invoices' ? 'bg-brand-teal text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-file-invoice-dollar text-amber-300 text-[11px]"></i> Invoices
                    <template x-if="invoices.length > 0">
                        <span class="px-1.5 py-0 text-[9px] font-black rounded-full bg-amber-500/30 text-amber-300 border border-amber-500/40" x-text="invoices.length"></span>
                    </template>
                </button>
                <button @click="activeTab = 'gallery'; loadGalleryCases()" 
                        :class="activeTab === 'gallery' ? 'bg-brand-teal text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-arrows-split-up-and-left text-amber-400 text-[11px]"></i> B/A Gallery
                    <template x-if="galleryCases.length > 0">
                        <span class="px-1.5 py-0 text-[9px] font-black rounded-full bg-amber-500/30 text-amber-300 border border-amber-500/40" x-text="galleryCases.length"></span>
                    </template>
                </button>
                <button @click="activeTab = 'pricing'; loadPricingConfig()" 
                        :class="activeTab === 'pricing' ? 'bg-brand-teal text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-calculator text-brand-tealLight text-[11px]"></i> Pricing
                </button>
                <button @click="activeTab = 'analytics'; loadAnalytics()" 
                        :class="activeTab === 'analytics' ? 'bg-cyan-600 text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-chart-line text-cyan-400 text-[11px]"></i> 방문자 분석
                    <template x-if="analyticsKpi.today_visitors > 0">
                        <span class="px-1.5 py-0 text-[9px] font-black rounded-full bg-cyan-500/30 text-cyan-300 border border-cyan-500/40" x-text="analyticsKpi.today_visitors"></span>
                    </template>
                </button>
                <button @click="activeTab = 'cap_guide'; loadCapGuide()" 
                        :class="activeTab === 'cap_guide' ? 'bg-indigo-600 text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-book-open text-indigo-400 text-[11px]"></i> Cap Guide
                    <template x-if="capGuideItems.length > 0">
                        <span class="px-1.5 py-0 text-[9px] font-black rounded-full bg-indigo-500/30 text-indigo-200 border border-indigo-400/40" x-text="capGuideItems.length"></span>
                    </template>
                </button>
                <button @click="activeTab = 'hero_videos'; loadHeroVideos()" 
                        :class="activeTab === 'hero_videos' ? 'bg-rose-600 text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-film text-rose-400 text-[11px]"></i> Hero Videos
                    <template x-if="heroVideos.length > 0">
                        <span class="px-1.5 py-0 text-[9px] font-black rounded-full bg-rose-500/30 text-rose-200 border border-rose-400/40" x-text="heroVideos.length"></span>
                    </template>
                </button>
                <button @click="activeTab = 'cost_calc'" 
                        :class="activeTab === 'cost_calc' ? 'bg-amber-600 text-white font-bold shadow-sm' : 'bg-brand-cardBg text-slate-300 hover:text-white border border-brand-border'" 
                        class="px-2.5 py-1.5 rounded-lg text-[11px] uppercase tracking-wide transition-all flex items-center gap-1.5 relative whitespace-nowrap cursor-pointer">
                    <i class="fa-solid fa-coins text-amber-400 text-[11px]"></i> 원가 계산
                </button>
            </div>

            <!-- TAB 1: STOCK INVENTORY MANAGER -->
            <div x-show="activeTab === 'stock'" space-y-6>
                <!-- Stats Bar -->
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 sm:gap-4 mb-6">
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Total Stock Items</div>
                        <div class="text-2xl font-extrabold text-white mt-1" x-text="items.length"></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Total Inventory Qty</div>
                        <div class="text-2xl font-extrabold text-brand-tealLight mt-1" x-text="totalQty"></div>
                    </div>
                    <!-- Visible on Site Stat Card (Clickable Filter) -->
                    <div class="bg-brand-cardBg border border-brand-border hover:border-emerald-500/60 p-4 rounded-xl shadow-sm cursor-pointer transition-colors group"
                         @click="selectedVisibility = selectedVisibility === 'visible' ? 'All' : 'visible'"
                         :class="{ 'ring-2 ring-emerald-500/50 bg-brand-inner': selectedVisibility === 'visible' }"
                         title="클릭하여 메인페이지 노출 제품만 필터링">
                        <div class="text-xs font-bold text-emerald-400 uppercase tracking-wider flex items-center justify-between">
                            <span>Visible on Site</span>
                            <i class="fa-solid fa-eye text-[11px] group-hover:scale-110 transition-transform"></i>
                        </div>
                        <div class="text-2xl font-extrabold text-emerald-400 mt-1 flex items-baseline gap-1.5">
                            <span x-text="visibleItemsCount"></span>
                            <span class="text-xs font-normal text-emerald-400/70">items</span>
                        </div>
                    </div>
                    <!-- Hidden Stat Card (Clickable Filter) -->
                    <div class="bg-brand-cardBg border border-brand-border hover:border-amber-500/60 p-4 rounded-xl shadow-sm cursor-pointer transition-colors group"
                         @click="selectedVisibility = selectedVisibility === 'hidden' ? 'All' : 'hidden'"
                         :class="{ 'ring-2 ring-amber-500/50 bg-brand-inner': selectedVisibility === 'hidden' }"
                         title="클릭하여 숨김 제품만 필터링">
                        <div class="text-xs font-bold text-amber-400 uppercase tracking-wider flex items-center justify-between">
                            <span>Hidden</span>
                            <i class="fa-solid fa-eye-slash text-[11px] group-hover:scale-110 transition-transform"></i>
                        </div>
                        <div class="text-2xl font-extrabold text-amber-400 mt-1 flex items-baseline gap-1.5">
                            <span x-text="hiddenItemsCount"></span>
                            <span class="text-xs font-normal text-amber-400/70">items</span>
                        </div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm col-span-2 sm:col-span-1">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Database Status</div>
                        <div class="text-xs font-bold text-emerald-400 mt-2 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> MySQL Connected
                        </div>
                    </div>
                </div>

                <!-- Filter & Search Controls (Compact & strictly aligned to Stock List width) -->
                <div class="w-full max-w-full overflow-hidden bg-brand-cardBg border border-brand-border p-2.5 sm:p-3 rounded-xl grid grid-cols-2 md:grid-cols-4 gap-2 items-center mb-4">
                    <!-- 1. Search Input -->
                    <div class="relative col-span-2 md:col-span-1 min-w-0">
                        <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" x-model="searchQuery" placeholder="Search SKU, Name, Base..." class="w-full min-w-0 bg-brand-inner border border-brand-border rounded-lg pl-8 pr-2.5 py-1.5 text-xs text-white outline-none focus:border-brand-teal">
                    </div>

                    <!-- 2. Category Filter -->
                    <div class="col-span-1 min-w-0 flex items-center gap-1.5">
                        <label class="text-[11px] font-bold text-brand-textMuted uppercase shrink-0 flex items-center gap-1" title="Category">
                            <i class="fa-solid fa-layer-group text-brand-tealLight text-[11px]"></i>
                            <span class="hidden xl:inline">Category</span>
                        </label>
                        <select x-model="selectedCategory" class="w-full min-w-0 flex-1 bg-brand-inner border border-brand-border text-xs text-white rounded-lg px-2 py-1.5 outline-none focus:border-brand-teal truncate">
                            <option value="All">All Categories</option>
                            <option value="Men's Toupee">Men's Toupee</option>
                            <option value="Women's topper">Women's topper</option>
                            <option value="Human Hair Wig">Human Hair Wig</option>
                            <option value="Synthetic Wig">Synthetic Wig</option>
                            <option value="Hair Extension">Hair Extension</option>
                        </select>
                    </div>

                    <!-- 3. Visibility Filter -->
                    <div class="col-span-1 min-w-0 flex items-center gap-1.5">
                        <label class="text-[11px] font-bold text-brand-textMuted uppercase shrink-0 flex items-center gap-1" title="Display Status">
                            <i class="fa-solid fa-eye text-brand-tealLight text-[11px]"></i>
                            <span class="hidden xl:inline">Display</span>
                        </label>
                        <select x-model="selectedVisibility" class="w-full min-w-0 flex-1 bg-brand-inner border border-brand-border text-xs text-white rounded-lg px-2 py-1.5 outline-none focus:border-brand-teal font-medium truncate">
                            <option value="All">All (전체)</option>
                            <option value="visible">Visible (노출)</option>
                            <option value="hidden">Hidden (숨김)</option>
                        </select>
                    </div>

                    <!-- 4. Sort By Selector -->
                    <div class="col-span-2 md:col-span-1 min-w-0 flex items-center gap-1.5">
                        <label class="text-[11px] font-bold text-brand-textMuted uppercase shrink-0 flex items-center gap-1" title="Sort Order">
                            <i class="fa-solid fa-arrow-down-short-wide text-brand-tealLight text-[11px]"></i>
                            <span class="hidden xl:inline">Sort</span>
                        </label>
                        <select @change="applySelectSort($event.target.value)" :value="sortColumn ? (sortColumn + '-' + sortDirection) : 'id-desc'" class="w-full min-w-0 flex-1 bg-brand-inner border border-brand-border text-xs text-white rounded-lg px-2 py-1.5 outline-none focus:border-brand-teal font-medium truncate">
                            <option value="id-desc">Newest First</option>
                            <option value="name-asc">Name (A–Z)</option>
                            <option value="name-desc">Name (Z–A)</option>
                            <option value="category-asc">Category</option>
                            <option value="size-asc">Size</option>
                            <option value="price-asc">Price (Low ↑)</option>
                            <option value="price-desc">Price (High ↓)</option>
                            <option value="stockQty-desc">Qty (High ↓)</option>
                            <option value="stockQty-asc">Qty (Low ↑)</option>
                            <option value="is_visible-desc">Visible First (노출)</option>
                            <option value="is_visible-asc">Hidden First (숨김)</option>
                        </select>
                    </div>
                </div>

                <!-- Stock Items: Mobile Card View (Galaxy S24 Ultra / Phone Friendly - Zero Horizontal Clipping) -->
                <div class="md:hidden space-y-3">
                    <template x-if="filteredItems.length === 0">
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-8 text-center text-slate-400 text-xs">
                            No stock items match your current filter.
                        </div>
                    </template>
                    <template x-for="item in filteredItems" :key="'mob-stock-' + item.id">
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-3.5 shadow-lg space-y-3"
                             :class="{ 'opacity-65 border-slate-700': !(item.is_visible === undefined || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') }">
                            <div class="flex items-start gap-3">
                                <!-- Tap Photo to Quick Upload -->
                                <div class="relative w-20 h-20 rounded-xl overflow-hidden border border-brand-border bg-brand-inner shrink-0">
                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                    <label class="absolute bottom-0 inset-x-0 bg-black/75 text-white text-[9px] font-bold py-0.5 text-center cursor-pointer">
                                        <i class="fa-solid fa-camera text-brand-tealLight mr-0.5"></i>변경
                                        <input type="file" accept="image/*" @change="quickUploadImage(item, $event)" class="hidden">
                                    </label>
                                </div>
                                <div class="flex-1 min-w-0 space-y-1">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="font-mono text-[11px] font-bold text-brand-tealLight truncate" x-text="item.sku"></span>
                                        <span class="font-mono font-extrabold text-sm text-emerald-400 shrink-0" x-text="'$' + item.price"></span>
                                    </div>
                                    <div class="font-bold text-white text-xs leading-snug line-clamp-2" x-text="item.name"></div>
                                    <div class="flex flex-wrap items-center gap-1 text-[10px] text-slate-300">
                                        <span class="px-1.5 py-0.5 rounded bg-brand-inner border border-brand-border" x-text="item.category"></span>
                                        <span class="px-1.5 py-0.5 rounded bg-brand-inner border border-brand-border font-mono" x-text="item.size"></span>
                                        <template x-if="item.badge">
                                            <span class="px-1.5 py-0.5 rounded font-bold uppercase border text-[9px]" :class="getBadgeClass(item.badge)" x-text="item.badge"></span>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Controls: Qty Stepper + Quick Actions -->
                            <div class="pt-2.5 border-t border-brand-border/60 flex items-center justify-between gap-2 flex-wrap">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" @click="quickUpdateStockQty(item, -1)" class="w-8 h-8 rounded-lg bg-brand-inner border border-brand-border text-white font-bold text-sm flex items-center justify-center active:scale-95">-</button>
                                    <span :class="item.stockQty > 5 ? 'bg-emerald-950 text-emerald-400 border-emerald-800' : 'bg-rose-950 text-rose-400 border-rose-800'"
                                          class="px-2.5 py-1 rounded-lg text-xs font-bold border min-w-[54px] text-center" x-text="item.stockQty + ' pcs'"></span>
                                    <button type="button" @click="quickUpdateStockQty(item, 1)" class="w-8 h-8 rounded-lg bg-brand-inner border border-brand-border text-white font-bold text-sm flex items-center justify-center active:scale-95">+</button>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" @click="toggleItemVisibility(item)" :disabled="togglingItemIds.includes(item.id)"
                                            :class="(item.is_visible === undefined || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') ? 'bg-emerald-950/80 border-emerald-500/70 text-emerald-300' : 'bg-slate-800 border-slate-600 text-slate-400'"
                                            class="h-8 px-2.5 rounded-lg border text-[11px] font-bold flex items-center gap-1">
                                        <i class="fa-solid text-[11px]" :class="(item.is_visible === undefined || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') ? 'fa-eye' : 'fa-eye-slash'"></i>
                                        <span x-text="(item.is_visible === undefined || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') ? '노출' : '숨김'"></span>
                                    </button>
                                    <button type="button" @click="openModal('edit', item)" class="h-8 px-3 rounded-lg bg-teal-950 border border-teal-600 text-teal-200 text-[11px] font-bold flex items-center gap-1">
                                        <i class="fa-solid fa-pen"></i> 수정
                                    </button>
                                    <button type="button" @click="copyItemFromTable(item)" class="w-8 h-8 rounded-lg bg-indigo-950/80 border border-indigo-700 text-indigo-300 flex items-center justify-center" title="Copy">
                                        <i class="fa-solid fa-copy text-xs"></i>
                                    </button>
                                    <button type="button" @click="deleteItem(item)" class="w-8 h-8 rounded-lg bg-rose-950/80 border border-rose-800 text-rose-300 flex items-center justify-center" title="Delete">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Stock Items Table (Desktop md+ — Compact columns + Always-visible vertical & horizontal scrollbars) -->
                <div class="hidden md:block bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                    <div class="dh-visible-scroll overflow-auto max-h-[72vh]">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead class="bg-brand-inner text-brand-textMuted uppercase font-bold text-[10px] border-b border-brand-border select-none sticky top-0 z-20 shadow-sm">
                                <tr>
                                    <th class="py-2.5 px-2.5 w-24">Image</th>
                                    
                                    <!-- 1. Sort by Item Name -->
                                    <th class="py-2.5 px-2.5 cursor-pointer hover:text-white transition-colors group" @click="sortBy('name')" title="클릭하여 제품명 정렬">
                                        <div class="flex items-center gap-1">
                                            <span>SKU &amp; Item</span>
                                            <i class="fa-solid" :class="getSortIcon('name')"></i>
                                        </div>
                                    </th>

                                    <!-- 2. Sort by Category -->
                                    <th class="py-2.5 px-2.5 cursor-pointer hover:text-white transition-colors group" @click="sortBy('category')" title="클릭하여 카테고리 정렬">
                                        <div class="flex items-center gap-1">
                                            <span>Category</span>
                                            <i class="fa-solid" :class="getSortIcon('category')"></i>
                                        </div>
                                    </th>

                                    <!-- 3. Sort by Size -->
                                    <th class="py-2.5 px-2.5 cursor-pointer hover:text-white transition-colors group" @click="sortBy('size')" title="클릭하여 사이즈 정렬">
                                        <div class="flex items-center gap-1">
                                            <span>Specs</span>
                                            <i class="fa-solid" :class="getSortIcon('size')"></i>
                                        </div>
                                    </th>

                                    <!-- 4. Sort by Price -->
                                    <th class="py-2.5 px-2.5 cursor-pointer hover:text-white transition-colors group whitespace-nowrap" @click="sortBy('price')" title="클릭하여 가격 정렬">
                                        <div class="flex items-center gap-1">
                                            <span>Price</span>
                                            <i class="fa-solid" :class="getSortIcon('price')"></i>
                                        </div>
                                    </th>

                                    <!-- 5. Sort by Stock Qty -->
                                    <th class="py-2.5 px-2.5 cursor-pointer hover:text-white transition-colors group whitespace-nowrap" @click="sortBy('stockQty')" title="클릭하여 재고수량 정렬">
                                        <div class="flex items-center gap-1">
                                            <span>Qty</span>
                                            <i class="fa-solid" :class="getSortIcon('stockQty')"></i>
                                        </div>
                                    </th>

                                    <!-- 6. Actions & Display -->
                                    <th class="py-2.5 px-2.5 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" @click="sortBy('is_visible')" class="flex items-center gap-1 cursor-pointer hover:text-white transition-colors text-brand-textMuted font-bold text-[10px] uppercase group" title="클릭하여 노출/숨김 정렬">
                                                <span>노출</span>
                                                <i class="fa-solid text-[9px]" :class="getSortIcon('is_visible')"></i>
                                            </button>
                                            <span class="text-brand-border select-none">|</span>
                                            <span>관리</span>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border/60">
                                <template x-for="item in filteredItems" :key="item.id">
                                    <tbody class="contents">
                                        <!-- 1. VIEW MODE ROW -->
                                        <tr x-show="editingRowId !== item.id" class="hover:bg-brand-inner/50 transition-colors group" :class="{ 'opacity-70': !(item.is_visible === undefined || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') }">
                                            <td class="py-2.5 px-2.5 align-top">
                                                <!-- 컴팩트 사진 박스 (80px ~ 96px) -->
                                                <div class="relative w-20 h-20 xl:w-24 xl:h-24 rounded-xl overflow-hidden border border-brand-border bg-brand-inner flex-shrink-0 group/img shadow-md">
                                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover group-hover/img:scale-105 transition-transform duration-300">
                                                    
                                                    <!-- 마우스 호버 시 즉시 사진 변경 레이블/버튼 -->
                                                    <label class="absolute inset-0 bg-black/75 opacity-0 group-hover/img:opacity-100 transition-opacity flex flex-col items-center justify-center cursor-pointer text-white p-1.5 text-center" title="이 제품의 사진을 즉시 변경">
                                                        <i class="fa-solid fa-camera text-base mb-0.5 text-brand-tealLight"></i>
                                                        <span class="text-[10px] font-bold">사진 변경</span>
                                                        <input type="file" accept="image/*" @change="quickUploadImage(item, $event)" class="hidden">
                                                    </label>
                                                    
                                                    <!-- 다중 사진 등록 뱃지 -->
                                                    <template x-if="item.gallery_images && item.gallery_images.length > 1">
                                                        <div class="absolute top-1 left-1 bg-brand-darkBg/90 border border-brand-teal/50 text-brand-tealLight text-[9px] font-bold px-1 py-0.5 rounded shadow flex items-center gap-0.5 z-10" title="다중 사진 등록됨">
                                                            <i class="fa-solid fa-images text-[8px]"></i>
                                                            <span x-text="item.gallery_images.length"></span>
                                                        </div>
                                                    </template>

                                                    <!-- 사진 원본 보기 링크 (새 탭) -->
                                                    <a :href="item.image" target="_blank" @click.stop class="absolute bottom-1 right-1 w-5 h-5 rounded bg-black/60 hover:bg-black text-slate-300 hover:text-white flex items-center justify-center text-[9px] opacity-0 group-hover/img:opacity-100 transition-opacity shadow" title="사진 원본 보기">
                                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-2.5 align-top max-w-[210px] xl:max-w-[270px]">
                                                <div class="flex items-center flex-wrap gap-1.5">
                                                    <span class="font-mono text-[11px] text-brand-tealLight font-bold" x-text="item.sku"></span>
                                                    <template x-if="item.badge">
                                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase border shadow-sm flex items-center gap-0.5"
                                                              :class="getBadgeClass(item.badge)">
                                                            <i :class="getBadgeIcon(item.badge)"></i>
                                                            <span x-text="item.badge"></span>
                                                        </span>
                                                    </template>
                                                    <template x-if="!(item.is_visible === undefined || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1')">
                                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase border bg-amber-950/80 border-amber-700 text-amber-300 flex items-center gap-0.5">
                                                            <i class="fa-solid fa-eye-slash text-[8px]"></i> Hidden
                                                        </span>
                                                    </template>
                                                </div>
                                                <div class="font-bold text-white text-xs mt-0.5 leading-snug break-words" x-text="item.name"></div>
                                                <div x-show="item.description" class="text-[10px] text-brand-textMuted line-clamp-2 mt-1 bg-brand-inner/40 px-1.5 py-1 rounded border border-brand-border/40" x-text="item.description"></div>
                                            </td>
                                            <td class="py-2.5 px-2.5 space-y-1 align-top max-w-[130px]">
                                                <span class="inline-block bg-brand-inner px-1.5 py-0.5 rounded border border-brand-border font-semibold text-[11px] text-slate-300" x-text="item.category"></span>
                                                <div class="text-[10px] text-brand-textMuted leading-tight break-words" x-text="item.base"></div>
                                            </td>
                                            <td class="py-2.5 px-2.5 text-slate-300 align-top text-[11px] leading-snug max-w-[155px]">
                                                <div class="truncate" :title="item.size"><span class="text-brand-textMuted">Sz:</span> <span class="font-semibold" x-text="item.size"></span></div>
                                                <div class="truncate" :title="item.density"><span class="text-brand-textMuted">Den:</span> <span class="font-semibold" x-text="item.density"></span></div>
                                                <div class="truncate" :title="item.color"><span class="text-brand-textMuted">Col:</span> <span class="font-semibold" x-text="item.color"></span></div>
                                            </td>
                                            <td class="py-2.5 px-2.5 font-mono font-bold text-white text-xs whitespace-nowrap align-top">
                                                $<span x-text="Number(item.price).toFixed(0)"></span>
                                            </td>
                                            <td class="py-2.5 px-2.5 whitespace-nowrap align-top">
                                                <div class="flex items-center gap-1">
                                                    <button type="button" @click="quickUpdateStockQty(item, -1)" class="w-5 h-5 rounded bg-brand-inner hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center font-bold text-[11px] border border-brand-border transition-colors" title="재고 1개 감소">-</button>
                                                    <span :class="item.stockQty > 5 ? 'bg-emerald-950 text-emerald-400 border-emerald-800' : 'bg-rose-950 text-rose-400 border-rose-800'" class="px-1.5 py-0.5 rounded-full text-[11px] font-bold border inline-block text-center min-w-[44px]" x-text="item.stockQty"></span>
                                                    <button type="button" @click="quickUpdateStockQty(item, 1)" class="w-5 h-5 rounded bg-brand-inner hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center font-bold text-[11px] border border-brand-border transition-colors" title="재고 1개 증가">+</button>
                                                </div>
                                            </td>
                                            <!-- 노출/숨김, 라인수정, 상세, 복사, 삭제 버튼 (컴팩트 28px 아이콘) -->
                                            <td class="py-2.5 px-2.5 text-right whitespace-nowrap align-top">
                                                <div class="inline-flex items-center justify-end gap-1">
                                                    <!-- 1. 노출 / 숨김 토글 버튼 -->
                                                    <button type="button" 
                                                            @click="toggleItemVisibility(item)" 
                                                            :disabled="togglingItemIds.includes(item.id)"
                                                            :class="(item.is_visible === undefined || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') 
                                                                ? 'bg-emerald-950/80 hover:bg-emerald-900 border-emerald-500/70 text-emerald-300' 
                                                                : 'bg-slate-800/90 hover:bg-slate-700 border-slate-600 text-slate-400'"
                                                            class="w-7 h-7 rounded-lg border text-[11px] font-bold inline-flex items-center justify-center transition-all shadow-sm cursor-pointer select-none active:scale-95 shrink-0"
                                                            :title="(item.is_visible === undefined || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') ? '현재 메인페이지 노출 중 (클릭 시 숨김)' : '현재 메인페이지 숨김 상태 (클릭 시 노출)'">
                                                        <i class="fa-solid text-[11px]" 
                                                           :class="(item.is_visible === undefined || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') ? 'fa-eye text-emerald-400' : 'fa-eye-slash text-slate-400'"></i>
                                                        <i x-show="togglingItemIds.includes(item.id)" class="fa-solid fa-spinner fa-spin text-[9px] text-brand-tealLight"></i>
                                                    </button>

                                                    <!-- 2. 라인수정 버튼 -->
                                                    <button type="button" @click="startInlineEdit(item)" class="w-7 h-7 rounded-lg bg-teal-950 hover:bg-teal-900 text-teal-300 border border-teal-700 text-[11px] transition-colors font-bold shadow-sm inline-flex items-center justify-center shrink-0" title="라인 상에서 바로 수정">
                                                        <i class="fa-solid fa-pen text-[11px]"></i>
                                                    </button>

                                                    <!-- 3. 상세 버튼 (상세 정보 모달 열기) -->
                                                    <button type="button" @click="openModal('edit', item)" class="w-7 h-7 rounded-lg bg-brand-inner hover:bg-slate-700 text-slate-200 border border-brand-border text-[11px] transition-colors font-semibold shadow-sm inline-flex items-center justify-center shrink-0" title="상세 모달 열기">
                                                        <i class="fa-solid fa-circle-info text-[11px]"></i>
                                                    </button>

                                                    <!-- 4. 복사 버튼 -->
                                                    <button type="button" @click="copyItemFromTable(item)" class="w-7 h-7 rounded-lg bg-indigo-950/80 hover:bg-indigo-900 text-indigo-300 border border-indigo-800 text-[11px] transition-colors font-semibold shadow-sm inline-flex items-center justify-center shrink-0" title="Copy to New Product"><i class="fa-solid fa-copy text-[11px]"></i></button>

                                                    <!-- 5. 삭제 버튼 -->
                                                    <button type="button" @click="deleteItem(item)" class="w-7 h-7 rounded-lg bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-[11px] transition-colors font-semibold shadow-sm inline-flex items-center justify-center shrink-0" title="Delete Product"><i class="fa-solid fa-trash-can text-[11px]"></i></button>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- 2. INLINE EDITING ROW -->
                                        <tr x-show="editingRowId === item.id" x-cloak class="bg-brand-inner/90 border-2 border-brand-teal shadow-2xl">
                                            <td class="py-3 px-3 align-top min-w-[140px]">
                                                <!-- 큼직한 편집용 사진 박스 -->
                                                <div class="relative w-28 h-28 sm:w-32 sm:h-32 rounded-xl overflow-hidden border-2 border-brand-teal bg-black flex-shrink-0 shadow-lg mb-2">
                                                    <img :src="inlineImagePreview || inlineForm.image_url" class="w-full h-full object-cover">
                                                </div>
                                                
                                                <!-- 사진 변경: 파일 업로드 및 URL 입력 -->
                                                <div class="space-y-1.5 w-28 sm:w-32">
                                                    <label class="block cursor-pointer bg-teal-600 hover:bg-teal-500 text-white text-[10px] font-bold py-1.5 px-2 rounded-lg text-center transition-all shadow">
                                                        <i class="fa-solid fa-cloud-arrow-up mr-1"></i> 사진 파일 선택
                                                        <input type="file" accept="image/*" @change="handleInlineFileSelect($event)" class="hidden">
                                                    </label>
                                                    <template x-if="inlineSelectedFile">
                                                        <div class="text-[9px] text-emerald-300 font-bold bg-emerald-950 px-1.5 py-0.5 rounded border border-emerald-600 truncate flex items-center gap-1">
                                                            <i class="fa-solid fa-circle-check text-emerald-400"></i>
                                                            <span x-text="inlineSelectedFile.name"></span>
                                                        </div>
                                                    </template>
                                                    <input type="text" x-model="inlineForm.image_url" @input="if(!inlineSelectedFile) inlineImagePreview = inlineForm.image_url" placeholder="또는 URL 입력..." class="w-full bg-brand-darkBg border border-brand-border rounded px-1.5 py-1 text-[10px] text-white outline-none focus:border-brand-teal" title="이미지 URL 직접 입력">
                                                </div>
                                            </td>
                                            <td class="py-3 px-3 align-top space-y-1.5 min-w-[220px]">
                                                <div class="flex items-center gap-1.5">
                                                    <input type="text" x-model="inlineForm.sku" placeholder="SKU" class="w-28 bg-brand-darkBg border border-brand-border rounded px-2 py-1 text-white font-mono font-bold text-xs outline-none focus:border-brand-teal" title="SKU Code">
                                                    <select x-model="inlineForm.badge" class="bg-brand-darkBg border border-brand-border rounded px-1.5 py-1 text-white text-[10px] outline-none focus:border-brand-teal font-semibold">
                                                        <option value="">배지 없음</option>
                                                        <option value="New">⭐ New</option>
                                                        <option value="Best Seller">🔥 Best Seller</option>
                                                        <option value="MD's Pick">👑 MD's Pick</option>
                                                        <option value="Limited">⚡ Limited</option>
                                                        <option value="Promotion">🎉 Promotion</option>
                                                    </select>
                                                </div>
                                                <input type="text" x-model="inlineForm.name" placeholder="제품명" class="w-full bg-brand-darkBg border border-brand-border rounded px-2 py-1 text-white font-bold text-xs outline-none focus:border-brand-teal">
                                                <div>
                                                    <input type="text" x-model="inlineForm.description" placeholder="제품 설명 (방문자에게 표시)..." class="w-full bg-brand-darkBg border border-brand-border rounded px-2 py-1 text-slate-200 text-[11px] outline-none focus:border-brand-teal">
                                                </div>
                                            </td>
                                            <td class="py-3 px-3 align-top space-y-1.5 min-w-[130px]">
                                                <select x-model="inlineForm.category" class="w-full bg-brand-darkBg border border-brand-border rounded px-2 py-1 text-white text-xs outline-none focus:border-brand-teal">
                                                    <option value="Men's Toupee">Men's Toupee</option>
                                                    <option value="Women's topper">Women's topper</option>
                                                    <option value="Human Hair Wig">Human Hair Wig</option>
                                                    <option value="Synthetic Wig">Synthetic Wig</option>
                                                    <option value="Hair Extension">Hair Extension</option>
                                                </select>
                                                <input type="text" x-model="inlineForm.base" placeholder="Base Construction" class="w-full bg-brand-darkBg border border-brand-border rounded px-2 py-1 text-white text-[11px] outline-none focus:border-brand-teal">
                                            </td>
                                            <td class="py-3 px-3 align-top space-y-1 min-w-[140px]">
                                                <div class="flex items-center gap-1">
                                                    <span class="text-brand-textMuted text-[10px] w-9">Size:</span>
                                                    <input type="text" x-model="inlineForm.size" class="w-full bg-brand-darkBg border border-brand-border rounded px-1.5 py-0.5 text-white text-[11px] outline-none focus:border-brand-teal">
                                                </div>
                                                <div class="flex items-center gap-1">
                                                    <span class="text-brand-textMuted text-[10px] w-9">Density:</span>
                                                    <input type="text" x-model="inlineForm.density" class="w-full bg-brand-darkBg border border-brand-border rounded px-1.5 py-0.5 text-white text-[11px] outline-none focus:border-brand-teal">
                                                </div>
                                                <div class="flex items-center gap-1">
                                                    <span class="text-brand-textMuted text-[10px] w-9">Color:</span>
                                                    <input type="text" x-model="inlineForm.color" class="w-full bg-brand-darkBg border border-brand-border rounded px-1.5 py-0.5 text-white text-[11px] outline-none focus:border-brand-teal">
                                                </div>
                                            </td>
                                            <td class="py-3 px-3 align-top">
                                                <div class="flex items-center gap-1">
                                                    <span class="text-slate-400 font-bold">$</span>
                                                    <input type="number" step="0.01" x-model="inlineForm.price" class="w-20 bg-brand-darkBg border border-brand-border rounded px-2 py-1 text-white font-mono font-bold text-xs outline-none focus:border-brand-teal">
                                                </div>
                                            </td>
                                            <td class="py-3 px-3 align-top">
                                                <div class="flex items-center gap-1">
                                                    <input type="number" x-model="inlineForm.stockQty" class="w-16 bg-brand-darkBg border border-brand-border rounded px-2 py-1 text-white font-mono font-bold text-xs outline-none focus:border-brand-teal">
                                                    <span class="text-slate-400 text-[10px]">pcs</span>
                                                </div>
                                            </td>
                                            <!-- 인라인 수정: 노출 / 숨김 토글 및 저장 / 취소 (한 컬럼으로 통합) -->
                                            <td class="py-3 px-3 align-top text-right whitespace-nowrap">
                                                <div class="inline-flex items-center justify-end gap-1.5">
                                                    <button type="button" 
                                                            @click="inlineForm.is_visible = !inlineForm.is_visible" 
                                                            :class="inlineForm.is_visible ? 'bg-emerald-950/90 border-emerald-500/70 text-emerald-300' : 'bg-slate-800 border-slate-600 text-slate-400'"
                                                            class="w-8 h-8 rounded-lg border text-xs font-bold inline-flex items-center justify-center transition-all shadow-sm shrink-0"
                                                            :title="inlineForm.is_visible ? '현재 노출 상태 (클릭 시 숨김)' : '현재 숨김 상태 (클릭 시 노출)'">
                                                        <i class="fa-solid text-xs" :class="inlineForm.is_visible ? 'fa-eye text-emerald-400' : 'fa-eye-slash text-slate-400'"></i>
                                                    </button>
                                                    <button type="button" @click="saveInlineEdit()" :disabled="inlineSaving" class="bg-teal-600 hover:bg-teal-500 text-white font-bold text-xs px-3 py-1.5 rounded-lg shadow transition-all inline-flex items-center gap-1">
                                                        <i class="fa-solid fa-check" x-show="!inlineSaving"></i>
                                                        <i class="fa-solid fa-spinner fa-spin" x-show="inlineSaving"></i>
                                                        <span x-text="inlineSaving ? '저장...' : '저장'"></span>
                                                    </button>
                                                    <button type="button" @click="cancelInlineEdit()" class="bg-slate-700 hover:bg-slate-600 text-slate-200 text-xs px-2.5 py-1.5 rounded-lg transition-all">
                                                        취소
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 2: AI SIMULATOR HAIRSTYLES MANAGER -->
            <div x-show="activeTab === 'ai_styles'" x-cloak class="space-y-4">
                <div class="flex justify-between items-center bg-brand-cardBg border border-brand-border p-4 rounded-xl">
                    <div>
                        <h3 class="text-sm font-bold text-white flex items-center gap-2">
                            <i class="fa-solid fa-wand-magic-sparkles text-brand-tealLight"></i> AI Try-On Simulator Registered Hairstyles
                        </h3>
                        <p class="text-xs text-brand-textMuted mt-0.5">Upload transparent PNG or SVG hairpiece overlays for live customer virtual try-on.</p>
                    </div>
                    <button @click="openAiModal('add')" class="teal-gradient hover:opacity-95 text-white font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-lg shadow-md transition-all flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Add New AI Hairstyle
                    </button>
                </div>

                <div class="bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-brand-inner text-brand-textMuted uppercase font-bold text-[11px] border-b border-brand-border">
                            <tr>
                                <th class="py-3.5 px-4">Preview</th>
                                <th class="py-3.5 px-4">Hairstyle Name</th>
                                <th class="py-3.5 px-4">Tagline / Subtitle</th>
                                <th class="py-3.5 px-4">Target Category</th>
                                <th class="py-3.5 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border/60">
                            <template x-for="st in aiStyles" :key="st.id">
                                <tr class="hover:bg-brand-inner/50 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="w-[200px] h-[200px] min-w-[200px] min-h-[200px] rounded-lg border border-brand-border bg-white p-2 flex items-center justify-center flex-shrink-0 shadow-sm">
                                            <img :src="st.overlay" :alt="st.name" class="w-full h-full object-contain">
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 font-bold text-white text-sm" x-text="st.name"></td>
                                    <td class="py-3 px-4 text-brand-textMuted font-medium" x-text="st.tag"></td>
                                    <td class="py-3 px-4">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase border"
                                              :class="st.gender === 'Women' ? 'bg-rose-950 text-rose-300 border-rose-800' : 'bg-teal-950 text-teal-300 border-teal-800'"
                                              x-text="st.gender || 'Men'"></span>
                                    </td>
                                    <td class="py-3 px-4 text-right space-x-1">
                                        <button @click="openAiModal('edit', st)" class="bg-brand-inner hover:bg-slate-700 text-slate-200 border border-brand-border text-xs px-2.5 py-1.5 rounded transition-colors">Edit</button>
                                        <button @click="deleteAiStyle(st)" class="bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-xs px-2.5 py-1.5 rounded transition-colors">Delete</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 3: SPRINGVALE FITTING BOOKINGS MANAGER -->
            <div x-show="activeTab === 'bookings'" x-cloak class="space-y-6">
                <!-- Stats Summary Row -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider flex items-center justify-between">
                            <span>Total Bookings</span>
                            <i class="fa-solid fa-calendar-days text-brand-tealLight"></i>
                        </div>
                        <div class="text-2xl font-extrabold text-white mt-1" x-text="bookings.length"></div>
                        <div class="text-[11px] text-brand-textMuted mt-0.5">Total fitting requests received</div>
                    </div>

                    <div class="bg-brand-cardBg border border-amber-500/40 p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-amber-400 uppercase tracking-wider flex items-center justify-between">
                            <span>Pending Confirmation</span>
                            <i class="fa-solid fa-clock text-amber-400"></i>
                        </div>
                        <div class="text-2xl font-extrabold text-amber-300 mt-1" x-text="pendingBookingsCount"></div>
                        <div class="text-[11px] text-amber-400/80 mt-0.5">Awaiting WhatsApp confirmation</div>
                    </div>

                    <div class="bg-brand-cardBg border border-emerald-500/40 p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-emerald-400 uppercase tracking-wider flex items-center justify-between">
                            <span>Confirmed</span>
                            <i class="fa-solid fa-circle-check text-emerald-400"></i>
                        </div>
                        <div class="text-2xl font-extrabold text-emerald-300 mt-1" x-text="confirmedBookingsCount"></div>
                        <div class="text-[11px] text-emerald-400/80 mt-0.5">Confirmed studio visits</div>
                    </div>

                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider flex items-center justify-between">
                            <span>Today's Fitting</span>
                            <i class="fa-solid fa-location-dot text-brand-tealLight"></i>
                        </div>
                        <div class="text-2xl font-extrabold text-brand-tealLight mt-1" x-text="todayBookingsCount"></div>
                        <div class="text-[11px] text-brand-textMuted mt-0.5">Scheduled for today</div>
                    </div>
                </div>

                <!-- Controls & Filter Toolbar -->
                <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
                    <!-- Search Input -->
                    <div class="relative flex-1 max-w-md">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" 
                               x-model="bookingSearchQuery" 
                               placeholder="Search customer, phone, service, #FIT ID..." 
                               class="w-full bg-brand-inner border border-brand-border rounded-lg pl-9 pr-4 py-2 text-white text-xs outline-none focus:border-brand-teal placeholder:text-slate-500">
                    </div>

                    <!-- View Switcher & Filter Buttons -->
                    <div class="flex flex-wrap items-center gap-2">
                        <!-- View Mode Switcher: Weekly Timetable vs List View -->
                        <div class="flex items-center gap-1 bg-brand-inner border border-brand-border p-1 rounded-lg text-xs">
                            <button type="button" 
                                    @click="bookingViewMode = 'week'" 
                                    :class="bookingViewMode === 'week' ? 'bg-brand-teal text-white font-bold shadow-md' : 'text-slate-300 hover:text-white'" 
                                    class="px-3 py-1.5 rounded-md flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-calendar-week"></i>
                                <span>Weekly Timetable (08:00–20:00)</span>
                            </button>
                            <button type="button" 
                                    @click="bookingViewMode = 'list'" 
                                    :class="bookingViewMode === 'list' ? 'bg-brand-teal text-white font-bold shadow-md' : 'text-slate-300 hover:text-white'" 
                                    class="px-3 py-1.5 rounded-md flex items-center gap-1.5 transition-all">
                                <i class="fa-solid fa-list-ul"></i>
                                <span>List View</span>
                            </button>
                        </div>

                        <!-- Status Filter -->
                        <div class="flex items-center gap-1 bg-brand-inner border border-brand-border p-1 rounded-lg text-xs">
                            <span class="px-2 text-[11px] text-slate-400 font-bold uppercase">Status:</span>
                            <button type="button" @click="bookingStatusFilter = 'All'" :class="bookingStatusFilter === 'All' ? 'bg-brand-teal text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2 py-1 rounded transition-colors">All</button>
                            <button type="button" @click="bookingStatusFilter = 'Pending'" :class="bookingStatusFilter === 'Pending' ? 'bg-amber-600 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2 py-1 rounded transition-colors">Pending</button>
                            <button type="button" @click="bookingStatusFilter = 'Confirmed'" :class="bookingStatusFilter === 'Confirmed' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2 py-1 rounded transition-colors">Confirmed</button>
                            <button type="button" @click="bookingStatusFilter = 'Completed'" :class="bookingStatusFilter === 'Completed' ? 'bg-sky-600 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2 py-1 rounded transition-colors">Completed</button>
                            <button type="button" @click="bookingStatusFilter = 'Cancelled'" :class="bookingStatusFilter === 'Cancelled' ? 'bg-rose-700 text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2 py-1 rounded transition-colors">Cancelled</button>
                        </div>

                        <!-- Date Filter (for List View) -->
                        <div x-show="bookingViewMode === 'list'" class="flex items-center gap-1 bg-brand-inner border border-brand-border p-1 rounded-lg text-xs">
                            <span class="px-2 text-[11px] text-slate-400 font-bold uppercase">Date:</span>
                            <button type="button" @click="bookingDateFilter = 'All'" :class="bookingDateFilter === 'All' ? 'bg-brand-teal text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2 py-1 rounded transition-colors">All</button>
                            <button type="button" @click="bookingDateFilter = 'Today'" :class="bookingDateFilter === 'Today' ? 'bg-brand-teal text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2 py-1 rounded transition-colors">Today</button>
                            <button type="button" @click="bookingDateFilter = 'Upcoming'" :class="bookingDateFilter === 'Upcoming' ? 'bg-brand-teal text-white font-bold' : 'text-slate-300 hover:text-white'" class="px-2 py-1 rounded transition-colors">Upcoming</button>
                        </div>

                        <!-- Holiday & Off-Days Settings -->
                        <button type="button" @click="openHolidayModal()" class="px-3 py-1.5 bg-brand-inner hover:bg-slate-700 border border-amber-500/40 text-amber-300 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-all shadow-sm" title="Manage Regular Off-Days & Holiday Periods">
                            <i class="fa-solid fa-calendar-xmark text-amber-400"></i>
                            <span>Holiday & Off-Days (휴무일 설정)</span>
                        </button>

                        <!-- Notification Settings (Telegram & Email) -->
                        <button type="button" @click="openNotificationModal()" class="px-3 py-1.5 bg-brand-inner hover:bg-slate-700 border border-sky-500/40 text-sky-300 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-all shadow-sm" title="Configure Telegram & Email Booking Alerts">
                            <i class="fa-solid fa-bell text-sky-400"></i>
                            <span>알림 설정 (Telegram/Email)</span>
                        </button>

                        <!-- Refresh -->
                        <button type="button" @click="loadBookings()" class="px-3 py-1.5 bg-brand-inner hover:bg-slate-700 border border-brand-border text-slate-200 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-all" title="Refresh Bookings">
                            <i class="fa-solid fa-rotate" :class="{ 'fa-spin': isLoadingBookings }"></i>
                        </button>
                    </div>
                </div>

                <!-- VIEW 1: WEEKLY TIMETABLE (08:00 - 20:00) -->
                <div x-show="bookingViewMode === 'week'" class="space-y-4">
                    <!-- Visual Drag & Drop Guide Banner -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-brand-inner/70 border border-teal-500/30 px-4 py-2.5 rounded-xl text-xs text-brand-tealLight shadow-md">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-teal-500/20 text-teal-300">
                                <i class="fa-solid fa-arrows-up-down-left-right text-xs"></i>
                            </span>
                            <span>
                                <strong>Drag & Drop Rescheduling:</strong> Click and drag any appointment card to a new date and time slot (08:00–20:00) to reschedule instantly.
                            </span>
                        </div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-400 self-end sm:self-auto font-mono">
                            <i class="fa-regular fa-calendar-check text-teal-400"></i>
                            <span>7-Day Weekly View</span>
                        </div>
                    </div>

                    <!-- Weekly Navigation Bar -->
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl flex flex-col md:flex-row gap-4 justify-between items-center shadow-lg">
                        <!-- Navigation Buttons -->
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" @click="prevWeek()" class="px-3 py-2 bg-brand-inner hover:bg-slate-800 border border-brand-border text-slate-200 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-all shadow-sm active:scale-95" title="Go to previous 7 days">
                                <i class="fa-solid fa-chevron-left"></i>
                                <span>Prev 7 Days</span>
                            </button>
                            <button type="button" @click="goToTodayWeek()" class="px-3 py-2 bg-brand-inner hover:bg-brand-teal/20 border border-brand-teal/60 text-brand-tealLight rounded-lg text-xs font-bold transition-all shadow-sm active:scale-95" title="Show 7 days starting from today">
                                <i class="fa-solid fa-calendar-day mr-1"></i>Today + 7 Days
                            </button>
                            <button type="button" @click="goToMondayWeek()" class="px-3 py-2 bg-brand-inner hover:bg-slate-800 border border-brand-border text-slate-300 rounded-lg text-xs font-bold transition-all shadow-sm active:scale-95" title="Show Monday through Sunday of this week">
                                This Week (Mon–Sun)
                            </button>
                            <button type="button" @click="nextWeek()" class="px-3 py-2 bg-brand-inner hover:bg-slate-800 border border-brand-border text-slate-200 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-all shadow-sm active:scale-95" title="Go to next 7 days">
                                <span>Next 7 Days</span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>

                            <!-- Date Picker: Pick ANY start date -> Shows 7 days -->
                            <div class="flex items-center gap-2 bg-brand-inner border border-brand-border px-3 py-1.5 rounded-lg text-xs text-slate-300">
                                <i class="fa-regular fa-calendar-days text-brand-tealLight"></i>
                                <span class="text-[11px] text-slate-300 font-semibold">Start Date:</span>
                                <input type="date" 
                                       :value="weekStartDate" 
                                       @change="setStartDate($event.target.value)" 
                                       class="bg-brand-darkBg border border-brand-border text-white text-xs rounded px-2.5 py-1 outline-none focus:border-brand-teal cursor-pointer font-mono font-bold"
                                       title="Pick an initial date to display a 7-day schedule">
                                <span class="text-[10px] text-brand-textMuted font-mono">(+7 Days)</span>
                            </div>
                        </div>

                        <!-- Week Range Label & Stats -->
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="text-xs font-bold text-white bg-brand-inner border border-brand-border px-3.5 py-2 rounded-lg flex items-center gap-2 shadow-sm font-mono">
                                <i class="fa-regular fa-calendar-check text-brand-tealLight text-sm"></i>
                                <span x-text="weekRangeLabel"></span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs font-mono">
                                <span class="px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-slate-300 font-semibold">
                                    Total: <strong class="text-white font-extrabold" x-text="weekTotalBookingsCount"></strong>
                                </span>
                                <span class="px-2.5 py-1.5 rounded-lg bg-emerald-950/80 border border-emerald-700 text-emerald-300 font-semibold">
                                    Confirmed: <strong class="text-white font-extrabold" x-text="weekConfirmedBookingsCount"></strong>
                                </span>
                                <span class="px-2.5 py-1.5 rounded-lg bg-amber-950/80 border border-amber-700 text-amber-300 font-semibold">
                                    Pending: <strong class="text-white font-extrabold" x-text="weekPendingBookingsCount"></strong>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Timetable Grid -->
                    <div class="bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-2xl">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse min-w-[1050px]">
                                <!-- Header: Time + 7 Days -->
                                <thead class="bg-brand-inner text-brand-textMuted uppercase font-bold text-[11px] border-b border-brand-border sticky top-0 z-20">
                                    <tr>
                                        <th class="py-3.5 px-3 w-32 text-center border-r border-brand-border/60 bg-brand-inner">
                                            <div class="flex items-center justify-center gap-1.5 text-slate-300 font-heading">
                                                <i class="fa-regular fa-clock text-brand-tealLight"></i>
                                                <span>Time Slot</span>
                                            </div>
                                        </th>
                                        <template x-for="day in weekDays" :key="day.dateStr">
                                            <th class="py-3 px-3 text-center border-r border-brand-border/60 last:border-r-0 transition-colors"
                                                :class="day.isToday ? 'bg-teal-950/60 text-brand-tealLight border-b-2 border-b-brand-teal' : 'bg-brand-inner text-slate-300'">
                                                <div class="flex flex-col items-center gap-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="text-sm font-extrabold" x-text="day.nameEn"></span>
                                                        <template x-if="day.isToday">
                                                            <span class="px-1.5 py-0.5 text-[9px] rounded font-black uppercase bg-teal-400 text-slate-950 shadow animate-pulse">TODAY</span>
                                                        </template>
                                                        <template x-if="day.isClosed">
                                                            <span class="px-1.5 py-0.5 text-[8.5px] rounded font-bold uppercase bg-slate-800 text-amber-400 border border-amber-500/40" :title="day.closureReason" x-text="day.closureReason ? (day.closureReason.includes('Off-Day') ? 'OFF' : 'HOLIDAY') : 'CLOSED'"></span>
                                                        </template>
                                                    </div>
                                                    <div class="text-[11px] font-mono font-medium text-slate-400" x-text="day.monthDay"></div>
                                                    <template x-if="day.bookingsCount > 0">
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-teal/20 text-brand-tealLight border border-brand-teal/40" x-text="day.bookingsCount + (day.bookingsCount === 1 ? ' booking' : ' bookings')"></span>
                                                    </template>
                                                </div>
                                            </th>
                                        </template>
                                    </tr>
                                </thead>

                                <!-- Body: 08:00 to 20:00 (13 hourly slots) -->
                                <tbody class="divide-y divide-brand-border/50">
                                    <template x-for="slot in timeSlots" :key="slot">
                                        <tr class="hover:bg-slate-900/40 transition-colors">
                                            <!-- Time Column -->
                                            <td class="py-3 px-2 text-center border-r border-brand-border/60 bg-brand-inner/40 font-mono align-top w-32 select-none">
                                                <div class="font-extrabold text-white text-sm" x-text="slot"></div>
                                                <div class="text-[10px] text-slate-400 mt-0.5" x-text="formatSlotLabel(slot)"></div>
                                            </td>

                                            <!-- 7 Day Columns -->
                                            <template x-for="day in weekDays" :key="day.dateStr">
                                                <td class="p-2 border-r border-brand-border/40 last:border-r-0 align-top min-w-[135px] min-h-[96px] relative group transition-all"
                                                    :class="{
                                                        'bg-teal-950/15': day.isToday && dragOverCell !== (day.dateStr + '_' + slot),
                                                        'bg-slate-950/40 opacity-75': day.isClosed && !day.isToday && dragOverCell !== (day.dateStr + '_' + slot),
                                                        'ring-2 ring-brand-teal ring-inset bg-teal-900/50 shadow-inner': dragOverCell === (day.dateStr + '_' + slot)
                                                    }"
                                                    @dragover.prevent="handleDragOver($event, day.dateStr, slot)"
                                                    @dragleave="handleDragLeave($event, day.dateStr, slot)"
                                                    @drop.prevent="handleDrop($event, day.dateStr, slot)">
                                                    
                                                    <!-- Drop Target Visual Indicator -->
                                                    <template x-if="dragOverCell === (day.dateStr + '_' + slot)">
                                                        <div class="mb-1.5 py-1 px-2 bg-teal-400 text-slate-950 font-black text-[10px] rounded text-center shadow-lg pointer-events-none animate-pulse flex items-center justify-center gap-1">
                                                            <i class="fa-solid fa-arrow-down"></i>
                                                            <span>Drop Here</span>
                                                        </div>
                                                    </template>

                                                    <!-- Bookings Container in this cell -->
                                                    <div class="space-y-2 min-h-[76px] flex flex-col justify-start">
                                                        <template x-for="b in getBookingsForSlot(day.dateStr, slot)" :key="b.id">
                                                            <div draggable="true"
                                                                 @dragstart="handleDragStart($event, b)"
                                                                 @dragend="handleDragEnd($event)"
                                                                 @click="openBookingDetail(b)"
                                                                 class="p-2.5 rounded-xl border transition-all cursor-grab active:cursor-grabbing shadow-md hover:scale-[1.02] flex flex-col justify-between group/card select-none"
                                                                 :class="{
                                                                     'opacity-40 border-dashed border-teal-400 ring-2 ring-brand-teal': draggedBooking && draggedBooking.id === b.id,
                                                                     'bg-amber-950/80 border-amber-500/80 hover:border-amber-400 hover:shadow-amber-950/70': b.status === 'Pending' && (!draggedBooking || draggedBooking.id !== b.id),
                                                                     'bg-emerald-950/80 border-emerald-500/80 hover:border-emerald-400 hover:shadow-emerald-950/70': b.status === 'Confirmed' && (!draggedBooking || draggedBooking.id !== b.id),
                                                                     'bg-sky-950/80 border-sky-500/80 hover:border-sky-400 hover:shadow-sky-950/70': b.status === 'Completed' && (!draggedBooking || draggedBooking.id !== b.id),
                                                                     'bg-rose-950/80 border-rose-500/80 hover:border-rose-400 opacity-60': b.status === 'Cancelled' && (!draggedBooking || draggedBooking.id !== b.id)
                                                                 }">
                                                                <!-- Card Top: Drag Handle + Time & Status -->
                                                                <div class="flex items-center justify-between gap-1 mb-1">
                                                                    <div class="font-mono text-[10px] font-bold text-white flex items-center gap-1">
                                                                        <span class="text-slate-400 group-hover/card:text-teal-300 transition-colors" title="Drag to reschedule date &amp; time">
                                                                            <i class="fa-solid fa-grip-vertical"></i>
                                                                        </span>
                                                                        <span x-text="b.booking_time"></span>
                                                                    </div>
                                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase"
                                                                          :class="{
                                                                              'bg-amber-500/30 text-amber-300': b.status === 'Pending',
                                                                              'bg-emerald-500/30 text-emerald-300': b.status === 'Confirmed',
                                                                              'bg-sky-500/30 text-sky-300': b.status === 'Completed',
                                                                              'bg-rose-500/30 text-rose-300': b.status === 'Cancelled'
                                                                          }"
                                                                          x-text="b.status"></span>
                                                                </div>

                                                                <!-- Card Middle: Customer Name & Phone -->
                                                                <div class="font-bold text-white text-xs truncate" :title="b.customer_name" x-text="b.customer_name"></div>
                                                                <div class="text-[10px] font-mono text-slate-300 truncate mt-0.5" x-text="b.phone"></div>

                                                                <!-- Card Bottom: Service & WhatsApp -->
                                                                <div class="mt-1.5 pt-1 border-t border-white/10 flex items-center justify-between gap-1">
                                                                    <span class="text-[9px] text-slate-400 truncate max-w-[85px]" :title="b.service_type" x-text="b.service_type"></span>
                                                                    <a :href="'https://wa.me/' + formatWhatsAppPhone(b.phone)" 
                                                                       @click.stop
                                                                       target="_blank" 
                                                                       class="text-emerald-400 hover:text-emerald-300 text-xs p-0.5 transition-colors" 
                                                                       title="Chat on WhatsApp">
                                                                        <i class="fa-brands fa-whatsapp text-sm"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </template>

                                                        <!-- If no bookings: Hover "+ New Booking" slot button -->
                                                        <template x-if="getBookingsForSlot(day.dateStr, slot).length === 0">
                                                            <div @click="openNewBookingModal(day.dateStr, slot)"
                                                                 class="w-full h-full min-h-[70px] rounded-lg border border-dashed border-transparent hover:border-brand-border/80 hover:bg-brand-inner/40 flex items-center justify-center transition-all cursor-pointer group/slot">
                                                                <span class="opacity-0 group-hover/slot:opacity-100 transition-opacity text-[11px] font-bold text-slate-400 flex items-center gap-1">
                                                                    <i class="fa-solid fa-plus text-brand-tealLight"></i>
                                                                    <span>+ New Booking</span>
                                                                </span>
                                                            </div>
                                                        </template>
                                                    </div>

                                                </td>
                                            </template>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- VIEW 2: LIST VIEW (Mobile Cards + Desktop Table) -->
                <div x-show="bookingViewMode === 'list'" class="space-y-3">
                    <!-- Mobile Bookings Cards (md:hidden) -->
                    <div class="md:hidden space-y-3">
                        <template x-if="filteredBookings.length === 0">
                            <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-8 text-center text-slate-400 text-xs">
                                No fitting bookings found matching your search or filters.
                            </div>
                        </template>
                        <template x-for="b in filteredBookings" :key="'mob-bk-' + b.id">
                            <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-3.5 shadow-lg space-y-2.5 text-xs">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-mono font-bold text-brand-tealLight" x-text="'#FIT-' + b.id"></span>
                                            <template x-if="isDateToday(b.booking_date)">
                                                <span class="text-[9px] bg-cyan-950 text-cyan-300 border border-cyan-700 px-1.5 py-0.5 rounded font-extrabold uppercase">Today</span>
                                            </template>
                                        </div>
                                        <div class="font-bold text-white text-sm mt-0.5" x-text="b.customer_name"></div>
                                    </div>
                                    <select :value="b.status" @change="updateBookingStatus(b.id, $event.target.value)"
                                            class="text-[11px] font-bold rounded-lg px-2 py-1.5 outline-none border"
                                            :class="{
                                                'bg-amber-950/90 text-amber-300 border-amber-700': b.status === 'Pending',
                                                'bg-emerald-950/90 text-emerald-300 border-emerald-700': b.status === 'Confirmed',
                                                'bg-sky-950/90 text-sky-300 border-sky-700': b.status === 'Completed',
                                                'bg-rose-950/90 text-rose-300 border-rose-700': b.status === 'Cancelled'
                                            }">
                                        <option value="Pending">🟡 Pending</option>
                                        <option value="Confirmed">🟢 Confirmed</option>
                                        <option value="Completed">🔵 Completed</option>
                                        <option value="Cancelled">🔴 Cancelled</option>
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-2 p-2.5 rounded-xl bg-brand-inner/70 border border-brand-border/60 text-[11px]">
                                    <div>
                                        <span class="text-slate-400 block text-[10px]">Date &amp; Time</span>
                                        <span class="font-mono font-bold text-white" x-text="b.booking_date + ' ' + b.booking_time"></span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block text-[10px]">Phone / WhatsApp</span>
                                        <a :href="'https://wa.me/' + formatWhatsAppPhone(b.phone)" target="_blank" class="font-mono font-bold text-emerald-400 underline" x-text="b.phone"></a>
                                    </div>
                                    <div class="col-span-2">
                                        <span class="text-slate-400 block text-[10px]">Service</span>
                                        <span class="text-slate-200 font-semibold" x-text="b.service_type"></span>
                                    </div>
                                    <template x-if="b.notes">
                                        <div class="col-span-2 text-amber-200/90 text-[11px]" x-text="'Memo: ' + b.notes"></div>
                                    </template>
                                </div>
                                <div class="flex items-center gap-1.5 pt-1">
                                    <button type="button" @click="confirmAndWhatsApp(b)" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-[11px] py-2 px-2.5 rounded-lg flex items-center justify-center gap-1.5">
                                        <i class="fa-brands fa-whatsapp"></i>
                                        <span x-text="b.status === 'Confirmed' ? 'WhatsApp' : 'Confirm + WA'"></span>
                                    </button>
                                    <button type="button" @click="addToGoogleCalendar(b)" class="flex-1 bg-blue-600 hover:bg-blue-500 text-white font-bold text-[11px] py-2 px-2.5 rounded-lg flex items-center justify-center gap-1.5">
                                        <i class="fa-regular fa-calendar-plus"></i>
                                        <span>Google Cal</span>
                                    </button>
                                    <button type="button" @click="deleteBooking(b)" class="w-9 h-9 rounded-lg bg-rose-950/80 border border-rose-800 text-rose-300 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Desktop Bookings Table (md+) -->
                    <div class="hidden md:block bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs whitespace-nowrap">
                            <thead class="bg-brand-inner text-brand-textMuted uppercase font-bold text-[11px] border-b border-brand-border">
                                <tr>
                                    <th class="py-3.5 px-4">Booking ID</th>
                                    <th class="py-3.5 px-4">Date & Time</th>
                                    <th class="py-3.5 px-4">Customer</th>
                                    <th class="py-3.5 px-4">WhatsApp / Phone</th>
                                    <th class="py-3.5 px-4">Service</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4">Notes / Memo</th>
                                    <th class="py-3.5 px-4 text-center">Confirm & WhatsApp</th>
                                    <th class="py-3.5 px-4 text-center">Google Calendar</th>
                                    <th class="py-3.5 px-4 text-right">Manage</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border/60">
                                <template x-if="filteredBookings.length === 0">
                                    <tr>
                                        <td colspan="10" class="py-12 text-center text-slate-400">
                                            <i class="fa-regular fa-calendar-xmark text-3xl mb-2 text-slate-500 block"></i>
                                            No fitting bookings found matching your search or filters.
                                        </td>
                                    </tr>
                                </template>

                                <template x-for="b in filteredBookings" :key="b.id">
                                    <tr class="hover:bg-brand-inner/40 transition-colors">
                                        <!-- ID -->
                                        <td class="py-3.5 px-4 font-mono font-bold text-brand-tealLight" x-text="'#FIT-' + b.id"></td>

                                        <!-- Date & Time -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-white flex items-center gap-1.5">
                                                <i class="fa-regular fa-calendar text-brand-tealLight text-xs"></i>
                                                <span x-text="b.booking_date"></span>
                                                <template x-if="isDateToday(b.booking_date)">
                                                    <span class="text-[9px] bg-cyan-950 text-cyan-300 border border-cyan-800 px-1.5 py-0.2 rounded font-extrabold uppercase">Today</span>
                                                </template>
                                            </div>
                                            <div class="text-[11px] text-slate-300 font-mono flex items-center gap-1 mt-0.5">
                                                <i class="fa-regular fa-clock text-slate-400 text-[10px]"></i>
                                                <span x-text="b.booking_time"></span>
                                            </div>
                                        </td>

                                        <!-- Customer -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-white text-sm" x-text="b.customer_name"></div>
                                            <template x-if="b.email">
                                                <div class="text-[11px] text-slate-400" x-text="b.email"></div>
                                            </template>
                                        </td>

                                        <!-- WhatsApp / Phone -->
                                        <td class="py-3.5 px-4">
                                            <a :href="'https://wa.me/' + formatWhatsAppPhone(b.phone)" target="_blank" class="font-mono text-emerald-400 hover:text-emerald-300 font-semibold flex items-center gap-1.5 hover:underline" title="Open WhatsApp chat">
                                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                                <span x-text="b.phone"></span>
                                            </a>
                                        </td>

                                        <!-- Service -->
                                        <td class="py-3.5 px-4">
                                            <span class="max-w-[220px] truncate block text-slate-200 font-medium" :title="b.service_type" x-text="b.service_type"></span>
                                        </td>

                                        <!-- Status Badge & Dropdown -->
                                        <td class="py-3.5 px-4">
                                            <select :value="b.status" 
                                                    @change="updateBookingStatus(b.id, $event.target.value)" 
                                                    class="text-xs font-bold rounded-lg px-2.5 py-1.5 outline-none cursor-pointer border"
                                                    :class="{
                                                        'bg-amber-950/90 text-amber-300 border-amber-700': b.status === 'Pending',
                                                        'bg-emerald-950/90 text-emerald-300 border-emerald-700': b.status === 'Confirmed',
                                                        'bg-sky-950/90 text-sky-300 border-sky-700': b.status === 'Completed',
                                                        'bg-rose-950/90 text-rose-300 border-rose-700': b.status === 'Cancelled'
                                                    }">
                                                <option value="Pending">🟡 Pending</option>
                                                <option value="Confirmed">🟢 Confirmed</option>
                                                <option value="Completed">🔵 Completed</option>
                                                <option value="Cancelled">🔴 Cancelled</option>
                                            </select>
                                        </td>

                                        <!-- Notes -->
                                        <td class="py-3.5 px-4 max-w-[200px]">
                                            <div class="text-[11px] text-slate-300 truncate" :title="b.notes || 'None'" x-text="b.notes || '-'"></div>
                                        </td>

                                        <!-- Confirm & WhatsApp Button -->
                                        <td class="py-3.5 px-4 text-center">
                                            <button type="button" 
                                                    @click="confirmAndWhatsApp(b)" 
                                                    class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs px-3 py-2 rounded-lg shadow transition-all inline-flex items-center gap-1.5 whitespace-nowrap"
                                                    title="Change status to Confirmed and open WhatsApp confirmation message">
                                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                                <span x-text="b.status === 'Confirmed' ? 'Re-send WhatsApp' : 'Confirm & WhatsApp'"></span>
                                            </button>
                                        </td>

                                        <!-- Google Calendar Button -->
                                        <td class="py-3.5 px-4 text-center">
                                            <button type="button" 
                                                    @click="addToGoogleCalendar(b)" 
                                                    class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-3 py-2 rounded-lg shadow transition-all inline-flex items-center gap-1.5 whitespace-nowrap"
                                                    title="Add this booking to Google Calendar with 1 click">
                                                <i class="fa-regular fa-calendar-plus text-sm"></i>
                                                <span>Add to Google Cal</span>
                                            </button>
                                        </td>

                                        <!-- Manage (Delete) -->
                                        <td class="py-3.5 px-4 text-right">
                                            <button type="button" 
                                                    @click="deleteBooking(b)" 
                                                    class="bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-xs px-2.5 py-1.5 rounded transition-colors" 
                                                    title="Delete Booking">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: MEMBERS & VIP PERFORMANCE -->
            <div x-show="activeTab === 'members'" class="space-y-6">
                <!-- KPI Performance Bar -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Total Members</span>
                            <div class="w-8 h-8 rounded-lg bg-purple-500/10 text-purple-400 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-users"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-extrabold text-white mt-2" x-text="members.length"></div>
                        <div class="text-[11px] text-slate-400 mt-1 flex items-center gap-1">
                            <span class="text-emerald-400 font-bold" x-text="members.filter(m => m.status === 'Active').length + ' Active'"></span>
                            <span>•</span>
                            <span x-text="members.filter(m => m.status !== 'Active').length + ' Inactive'"></span>
                        </div>
                    </div>

                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">VIP &amp; Gold Tier</span>
                            <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-crown"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-extrabold text-amber-300 mt-2" x-text="vipAndGoldCount"></div>
                        <div class="text-[11px] text-slate-400 mt-1">
                            High-loyalty returning clients
                        </div>
                    </div>

                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Total Performance Spent</span>
                            <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-sack-dollar"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-extrabold text-brand-tealLight mt-2 font-mono">
                            $<span x-text="Number(totalMembersSpent).toLocaleString('en-AU', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span>
                        </div>
                        <div class="text-[11px] text-slate-400 mt-1">
                            Cumulative revenue tracked
                        </div>
                    </div>

                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Total Loyalty Points</span>
                            <div class="w-8 h-8 rounded-lg bg-sky-500/10 text-sky-400 flex items-center justify-center text-sm">
                                <i class="fa-solid fa-coins"></i>
                            </div>
                        </div>
                        <div class="text-2xl font-extrabold text-sky-300 mt-2 font-mono">
                            <span x-text="Number(totalMembersPoints).toLocaleString()"></span> <span class="text-xs font-normal text-slate-400">Pts</span>
                        </div>
                        <div class="text-[11px] text-slate-400 mt-1">
                            Active reward balance
                        </div>
                    </div>
                </div>

                <!-- Controls & Filters Bar -->
                <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl flex flex-col lg:flex-row items-center justify-between gap-4">
                    <div class="relative w-full lg:w-96">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" x-model="memberSearchQuery" placeholder="Search by name, email, phone, code (#DH-M...)" class="w-full bg-brand-inner border border-brand-border rounded-lg pl-9 pr-4 py-2 text-xs text-white outline-none focus:border-brand-teal">
                    </div>

                    <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                        <!-- Tier Filter -->
                        <div class="flex items-center gap-2">
                            <label class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Tier:</label>
                            <select x-model="memberTierFilter" class="bg-brand-inner border border-brand-border text-xs text-white rounded-lg px-3 py-2 outline-none focus:border-brand-teal">
                                <option value="All">All Tiers</option>
                                <option value="Bronze">Bronze ($0-$499)</option>
                                <option value="Silver">Silver ($500-$1,499)</option>
                                <option value="Gold">Gold ($1,500-$2,999)</option>
                                <option value="VIP Partner">VIP Partner ($3,000+)</option>
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div class="flex items-center gap-2">
                            <label class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Status:</label>
                            <select x-model="memberStatusFilter" class="bg-brand-inner border border-brand-border text-xs text-white rounded-lg px-3 py-2 outline-none focus:border-brand-teal">
                                <option value="All">All Statuses</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                                <option value="Suspended">Suspended</option>
                            </select>
                        </div>

                        <button type="button" @click="openMemberModal('add')" class="teal-gradient hover:opacity-95 text-white font-bold text-xs uppercase tracking-wider px-3.5 py-2 rounded-lg shadow-md transition-all flex items-center gap-1.5 ml-auto lg:ml-0">
                            <i class="fa-solid fa-user-plus"></i> + Add Member
                        </button>
                    </div>
                </div>

                <!-- Members Table -->
                <div class="bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-brand-inner/80 text-brand-textMuted uppercase tracking-wider text-[11px] border-b border-brand-border">
                                <tr>
                                    <th class="py-3 px-4 font-bold">Member Code &amp; Name</th>
                                    <th class="py-3 px-4 font-bold">Contact &amp; Hair System</th>
                                    <th class="py-3 px-4 font-bold">Membership Tier</th>
                                    <th class="py-3 px-4 font-bold">Total Spent &amp; Visits</th>
                                    <th class="py-3 px-4 font-bold">Loyalty Points</th>
                                    <th class="py-3 px-4 font-bold">Referral Stats</th>
                                    <th class="py-3 px-4 font-bold">Status</th>
                                    <th class="py-3 px-4 font-bold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border/60">
                                <template x-if="filteredMembers.length === 0">
                                    <tr>
                                        <td colspan="8" class="text-center py-12 text-slate-400">
                                            <i class="fa-solid fa-user-slash text-3xl mb-2 text-slate-600 block"></i>
                                            <span>No members found matching your search criteria.</span>
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="m in filteredMembers" :key="m.id">
                                    <tr class="hover:bg-brand-inner/40 transition-colors">
                                        <!-- Code & Name -->
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-full teal-gradient flex items-center justify-center font-bold text-white text-xs shadow-sm flex-shrink-0" x-text="m.full_name ? m.full_name.charAt(0).toUpperCase() : 'M'"></div>
                                                <div>
                                                    <div class="font-bold text-white flex items-center gap-1.5">
                                                        <span x-text="m.full_name"></span>
                                                    </div>
                                                    <div class="text-[10px] font-mono text-brand-tealLight" x-text="m.member_code"></div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Contact & Hair System -->
                                        <td class="py-3.5 px-4">
                                            <div class="text-slate-200 font-mono text-[11px]" x-text="m.email"></div>
                                            <div class="text-slate-400 text-[11px] flex items-center gap-1 mt-0.5">
                                                <i class="fa-solid fa-phone text-[9px]"></i>
                                                <span x-text="m.phone || 'No phone'"></span>
                                            </div>
                                            <div class="text-[10px] text-teal-300 font-medium mt-0.5 flex items-center gap-1" x-show="m.hair_system_type">
                                                <i class="fa-solid fa-scissors text-[9px]"></i>
                                                <span x-text="m.hair_system_type"></span>
                                            </div>
                                        </td>

                                        <!-- Membership Tier -->
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border"
                                                  :class="{
                                                      'bg-amber-950/80 text-amber-300 border-amber-700': m.tier === 'Bronze',
                                                      'bg-slate-800 text-slate-200 border-slate-600': m.tier === 'Silver',
                                                      'bg-yellow-950/80 text-yellow-300 border-yellow-600': m.tier === 'Gold',
                                                      'bg-purple-950/90 text-purple-200 border-purple-500 shadow-sm shadow-purple-500/20': m.tier === 'VIP Partner'
                                                  }">
                                                <i class="fa-solid" :class="{
                                                    'fa-shield-halved': m.tier === 'Bronze',
                                                    'fa-star': m.tier === 'Silver',
                                                    'fa-medal': m.tier === 'Gold',
                                                    'fa-crown': m.tier === 'VIP Partner'
                                                }"></i>
                                                <span x-text="m.tier"></span>
                                            </span>
                                        </td>

                                        <!-- Total Spent & Visits -->
                                        <td class="py-3.5 px-4 font-mono">
                                            <div class="text-white font-bold text-sm">
                                                $<span x-text="Number(m.total_spent || 0).toLocaleString('en-AU', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span>
                                            </div>
                                            <div class="text-[10px] text-slate-400 flex items-center gap-1 mt-0.5">
                                                <i class="fa-solid fa-calendar-check text-[9px] text-brand-tealLight"></i>
                                                <span x-text="(m.visit_count || 0) + ' visits'"></span>
                                            </div>
                                        </td>

                                        <!-- Loyalty Points -->
                                        <td class="py-3.5 px-4">
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sky-950/60 border border-sky-800/80 text-sky-200 font-mono font-bold text-xs">
                                                <i class="fa-solid fa-coins text-sky-400 text-[10px]"></i>
                                                <span x-text="Number(m.points || 0).toLocaleString()"></span>
                                                <span class="text-[10px] font-normal text-sky-300">Pts</span>
                                            </div>
                                        </td>

                                        <!-- Referral Stats -->
                                        <td class="py-3.5 px-4">
                                            <div class="text-[10px] font-mono text-slate-300">
                                                Code: <span class="text-amber-300 font-bold" x-text="m.referral_code || '-'"></span>
                                            </div>
                                            <div class="text-[10px] text-slate-400 mt-0.5">
                                                <span class="text-emerald-400 font-bold" x-text="m.referral_count || 0"></span> referred
                                            </div>
                                            <div class="text-[9px] text-slate-500 mt-0.5" x-show="m.referred_by">
                                                By: <span x-text="m.referred_by"></span>
                                            </div>
                                        </td>

                                        <!-- Status -->
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold"
                                                  :class="{
                                                      'bg-emerald-950/80 text-emerald-300 border border-emerald-800': m.status === 'Active',
                                                      'bg-slate-800 text-slate-400 border border-slate-700': m.status === 'Inactive',
                                                      'bg-rose-950/80 text-rose-300 border border-rose-800': m.status === 'Suspended'
                                                  }">
                                                <span class="w-1.5 h-1.5 rounded-full" :class="{
                                                    'bg-emerald-400': m.status === 'Active',
                                                    'bg-slate-400': m.status === 'Inactive',
                                                    'bg-rose-400': m.status === 'Suspended'
                                                }"></span>
                                                <span x-text="m.status"></span>
                                            </span>
                                        </td>

                                        <!-- Actions -->
                                        <td class="py-3.5 px-4 text-right">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <button type="button" @click="openRecordModal(m)" class="bg-brand-inner hover:bg-slate-800 text-brand-tealLight border border-brand-border text-xs px-2.5 py-1.5 rounded transition-colors font-bold" title="Add Purchase, Service or Points Record">
                                                    <i class="fa-solid fa-plus-minus mr-1"></i>Record
                                                </button>
                                                <button type="button" @click="openHistoryModal(m)" class="bg-brand-inner hover:bg-slate-800 text-sky-300 border border-brand-border text-xs px-2.5 py-1.5 rounded transition-colors" title="View Transaction &amp; Performance History">
                                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                                </button>
                                                <button type="button" @click="openMemberModal('edit', m)" class="bg-brand-inner hover:bg-slate-800 text-amber-300 border border-brand-border text-xs px-2 py-1.5 rounded transition-colors" title="Edit Member Profile">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>
                                                <button type="button" @click="deleteMember(m)" class="bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-xs px-2 py-1.5 rounded transition-colors" title="Delete Member">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 5: SECTIONS & MENU MANAGER -->
            <div x-show="activeTab === 'sections'" x-cloak class="space-y-6">
                <!-- Summary Stats Bar -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Total Sections</div>
                        <div class="text-2xl font-extrabold text-white mt-1" x-text="sections.length"></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Visible on Site</div>
                        <div class="text-2xl font-extrabold text-emerald-400 mt-1 flex items-center gap-2">
                            <span x-text="visibleSectionsCount"></span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Active</span>
                        </div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Hidden Sections</div>
                        <div class="text-2xl font-extrabold text-slate-400 mt-1" x-text="hiddenSectionsCount"></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">In Navigation Menu</div>
                        <div class="text-2xl font-extrabold text-brand-tealLight mt-1" x-text="inMenuSectionsCount"></div>
                    </div>
                </div>

                <!-- Toolbar: Filter & Actions -->
                <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl flex flex-col md:flex-row items-center justify-between gap-4 shadow-sm">
                    <div class="flex flex-wrap items-center gap-1.5 w-full md:w-auto">
                        <template x-for="cat in ['All', 'Interactive & AI', 'Products & Ordering', 'Salon & Services', 'Brand & Trust']" :key="cat">
                            <button type="button" @click="activeSectionFilter = cat"
                                :class="activeSectionFilter === cat ? 'bg-brand-teal text-white font-bold shadow' : 'bg-brand-inner text-slate-300 hover:text-white border border-brand-border'"
                                class="px-3 py-1.5 rounded-lg text-xs transition-all cursor-pointer"
                                x-text="cat">
                            </button>
                        </template>
                    </div>

                    <div class="flex items-center gap-2.5 w-full md:w-auto justify-end">
                        <a href="section_manager.php" target="_blank"
                            class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border px-3 py-2 rounded-lg text-xs font-semibold transition-all flex items-center gap-1.5" title="Open Dedicated Page">
                            <i class="fa-solid fa-arrow-up-right-from-square text-sky-400"></i>
                            <span class="hidden sm:inline">Standalone Page</span>
                        </a>

                        <button type="button" @click="resetAllSectionsToVisible()" :disabled="isSavingSections"
                            class="bg-brand-inner hover:bg-slate-800 text-slate-200 border border-brand-border px-3.5 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-eye text-emerald-400"></i>
                            <span>Show All</span>
                        </button>

                        <button type="button" @click="saveAllSections()" :disabled="isSavingSections"
                            class="teal-gradient hover:opacity-95 text-white px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all flex items-center gap-2 shadow-md cursor-pointer disabled:opacity-50">
                            <i class="fa-solid fa-floppy-disk" :class="{ 'fa-spin': isSavingSections }"></i>
                            <span x-text="isSavingSections ? 'Saving...' : 'Save All Changes'"></span>
                        </button>
                    </div>
                </div>

                <!-- Drag & Drop Help / Instruction Hint -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between text-xs px-3.5 py-2 text-brand-textMuted bg-brand-cardBg/80 border border-brand-border rounded-xl gap-2 shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-teal-500/15 border border-teal-500/30 text-teal-400 flex items-center justify-center text-xs shrink-0">
                            <i class="fa-solid fa-arrows-up-down"></i>
                        </span>
                        <span><strong>Drag &amp; Drop:</strong> Click &amp; drag any card or grab handle <i class="fa-solid fa-grip-vertical text-teal-400 mx-1"></i> to reorder. Changes auto-save instantly.</span>
                    </div>
                    <div class="flex items-center gap-2 font-mono text-[11px] text-slate-400 shrink-0">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Instant Live Sync</span>
                    </div>
                </div>

                <!-- Sections Cards List -->
                <div class="space-y-3.5">
                    <template x-for="sec in filteredSectionsList" :key="sec.id">
                        <div class="bg-brand-cardBg border rounded-xl p-4 sm:p-5 transition-all shadow-sm duration-150 relative select-none"
                             :class="{
                                 'border-brand-border hover:border-teal-500/50': sec.is_visible && (!draggedSec || draggedSec.id !== sec.id) && dragOverId !== sec.id,
                                 'border-rose-900/40 bg-[#161B2E]/60 opacity-80': !sec.is_visible && (!draggedSec || draggedSec.id !== sec.id) && dragOverId !== sec.id,
                                 'opacity-40 border-2 border-dashed border-teal-400 bg-teal-950/30': draggedSec && draggedSec.id === sec.id,
                                 'ring-2 ring-teal-400 border-teal-400 bg-[#152347] shadow-xl': dragOverId === sec.id && draggedSec && draggedSec.id !== sec.id
                             }"
                             draggable="true"
                             @dragstart="onDragStart($event, sec)"
                             @dragover.prevent="onDragOver($event, sec)"
                             @dragenter.prevent="onDragEnter($event, sec)"
                             @dragleave="onDragLeave($event, sec)"
                             @drop.prevent="onDrop($event, sec)"
                             @dragend="onDragEnd($event)">
                            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                                <div class="flex items-start gap-3 sm:gap-3.5 flex-1 min-w-0">
                                    <!-- Drag Handle -->
                                    <div class="cursor-grab active:cursor-grabbing text-slate-400 hover:text-teal-400 p-1.5 flex items-center justify-center shrink-0 transition-colors mt-0.5 rounded hover:bg-slate-800"
                                         title="Drag to reorder section">
                                        <i class="fa-solid fa-grip-vertical text-base sm:text-lg pointer-events-none"></i>
                                    </div>

                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-white shrink-0 mt-0.5 shadow-sm pointer-events-none"
                                         :class="sec.is_visible ? 'teal-gradient' : 'bg-slate-800 text-slate-400 border border-slate-700'">
                                        <i :class="sec.menu_icon || 'fa-solid fa-layer-group'"></i>
                                    </div>
                                    <div class="space-y-1 min-w-0 flex-1 pointer-events-none">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="font-heading font-bold text-sm sm:text-base text-white tracking-tight" x-text="sec.name"></h3>
                                            <span class="text-[10px] px-2 py-0.5 rounded-full font-mono font-semibold"
                                                  :class="{
                                                      'bg-sky-500/20 text-sky-300 border border-sky-500/30': sec.category === 'Interactive & AI',
                                                      'bg-amber-500/20 text-amber-300 border border-amber-500/30': sec.category === 'Products & Ordering',
                                                      'bg-purple-500/20 text-purple-300 border border-purple-500/30': sec.category === 'Salon & Services',
                                                      'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30': sec.category === 'Brand & Trust'
                                                  }" x-text="sec.category"></span>
                                            <span class="text-[10px] px-2 py-0.5 rounded-md bg-slate-800 border border-slate-700 text-slate-400 font-mono" x-text="'#' + sec.section_key"></span>
                                        </div>
                                        <p class="text-xs text-brand-textMuted line-clamp-2" x-text="sec.description"></p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-3 sm:gap-5 w-full lg:w-auto justify-between lg:justify-end pt-3 lg:pt-0 border-t lg:border-t-0 border-brand-border/60 pointer-events-auto" draggable="false" @dragstart.stop.prevent="">
                                    <!-- Display Order Controls (Move Up/Down & Sequence Number) -->
                                    <div class="flex items-center gap-1.5 bg-brand-inner/90 border border-brand-border/80 rounded-xl px-2.5 py-1.5 shadow-inner">
                                        <div class="text-left leading-tight mr-1">
                                            <span class="text-[10px] text-brand-textMuted font-bold uppercase tracking-wider block">Order</span>
                                            <span class="text-xs font-mono font-extrabold text-teal-300" x-text="'#' + sec.sort_order"></span>
                                        </div>
                                        <input type="number" min="1" :max="sections.length" 
                                               :value="sec.sort_order" 
                                               @keydown.enter.prevent="changeOrder(sec, $event.target.value)"
                                               @change="changeOrder(sec, $event.target.value)"
                                               class="w-12 text-center bg-brand-darkBg border border-brand-border rounded-lg py-1 text-xs font-mono font-bold text-white outline-none focus:border-brand-teal focus:ring-1 focus:ring-brand-teal transition-all"
                                               title="Type custom display sequence number and press Enter">
                                        <div class="flex flex-col gap-0.5">
                                            <button type="button" @click="moveSection(sec, -1)" :disabled="isFirstSection(sec)"
                                                class="w-5 h-4.5 rounded bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-[9px] disabled:opacity-30 disabled:cursor-not-allowed transition-colors cursor-pointer" title="Move Up (Appear Earlier)">
                                                <i class="fa-solid fa-chevron-up"></i>
                                            </button>
                                            <button type="button" @click="moveSection(sec, 1)" :disabled="isLastSection(sec)"
                                                class="w-5 h-4.5 rounded bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center text-[9px] disabled:opacity-30 disabled:cursor-not-allowed transition-colors cursor-pointer" title="Move Down (Appear Later)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Toggle 1: Show on Homepage -->
                                    <div class="flex items-center gap-2.5">
                                        <button type="button" @click="toggleSectionVisibility(sec)"
                                            :class="sec.is_visible ? 'bg-emerald-500' : 'bg-slate-700'"
                                            class="w-13 h-7 rounded-full p-1 transition-colors duration-200 relative flex-shrink-0 cursor-pointer focus:outline-none">
                                            <div :class="sec.is_visible ? 'translate-x-6' : 'translate-x-0'"
                                                 class="w-5 h-5 rounded-full bg-white transition-transform duration-200 shadow-md"></div>
                                        </button>
                                        <div class="text-left leading-tight">
                                            <span class="text-xs font-bold block" :class="sec.is_visible ? 'text-emerald-400' : 'text-slate-400'"
                                                  x-text="sec.is_visible ? 'Visible' : 'Hidden'"></span>
                                            <span class="text-[10px] text-brand-textMuted">On Homepage</span>
                                        </div>
                                    </div>

                                    <!-- Toggle 2: Show in Navigation Menu -->
                                    <div class="flex items-center gap-2.5">
                                        <button type="button" @click="toggleSectionMenu(sec)"
                                            :class="sec.in_menu ? 'bg-brand-teal' : 'bg-slate-700'"
                                            class="w-13 h-7 rounded-full p-1 transition-colors duration-200 relative flex-shrink-0 cursor-pointer focus:outline-none">
                                            <div :class="sec.in_menu ? 'translate-x-6' : 'translate-x-0'"
                                                 class="w-5 h-5 rounded-full bg-white transition-transform duration-200 shadow-md"></div>
                                        </button>
                                        <div class="text-left leading-tight">
                                            <span class="text-xs font-bold block" :class="sec.in_menu ? 'text-brand-tealLight' : 'text-slate-400'"
                                                  x-text="sec.in_menu ? 'In Nav' : 'No Nav'"></span>
                                            <span class="text-[10px] text-brand-textMuted">Top &amp; Mobile</span>
                                        </div>
                                    </div>

                                    <!-- Menu Title Input -->
                                    <div class="w-32 hidden sm:block">
                                        <label class="text-[10px] text-slate-400 block mb-0.5">Nav Label</label>
                                        <input type="text" x-model="sec.menu_title" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-xs text-white outline-none focus:border-brand-teal">
                                    </div>

                                    <!-- Quick Jump -->
                                    <a :href="'/#' + sec.section_key" target="_blank"
                                       class="w-8 h-8 rounded-lg bg-brand-inner hover:bg-slate-800 border border-brand-border flex items-center justify-center text-slate-400 hover:text-white transition-colors"
                                       title="Preview Section on Live Site">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- TAB 6: INVOICE & RECEIPT MANAGER -->
            <div x-show="activeTab === 'invoices'" x-cloak class="space-y-6">
                <!-- Summary Stats Bar -->
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 sm:gap-4">
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Total Invoices</div>
                        <div class="text-2xl font-extrabold text-white mt-1" x-text="invoiceStats.total_count || 0"></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-emerald-400 uppercase tracking-wider">Total Revenue</div>
                        <div class="text-2xl font-extrabold text-emerald-400 mt-1 font-mono">$<span x-text="Number(invoiceStats.total_amount_all || 0).toLocaleString('en-AU', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-tealLight uppercase tracking-wider">Paid Amount</div>
                        <div class="text-2xl font-extrabold text-brand-tealLight mt-1 font-mono">$<span x-text="Number(invoiceStats.total_paid || 0).toLocaleString('en-AU', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-rose-400 uppercase tracking-wider flex items-center justify-between">
                            <span>Unpaid / Due</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30" x-text="invoiceStats.unpaid_count || 0"></span>
                        </div>
                        <div class="text-2xl font-extrabold text-rose-400 mt-1 font-mono">$<span x-text="Number(invoiceStats.total_unpaid || 0).toLocaleString('en-AU', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-amber-300 uppercase tracking-wider">This Month</div>
                        <div class="text-2xl font-extrabold text-amber-300 mt-1 font-mono">$<span x-text="Number(invoiceStats.this_month_paid || 0).toLocaleString('en-AU', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span></div>
                    </div>
                </div>

                <!-- Toolbar: Filter, Search & Create Action -->
                <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl flex flex-col md:flex-row items-center justify-between gap-4 shadow-sm">
                    <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                        <!-- Search Bar -->
                        <div class="relative w-full sm:w-64">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" x-model="invoiceSearchQuery" placeholder="Search customer, invoice #, phone..."
                                class="w-full bg-brand-darkBg border border-brand-border rounded-lg pl-9 pr-3 py-2 text-xs text-white placeholder-slate-500 outline-none focus:border-brand-teal">
                        </div>

                        <!-- Status Filter -->
                        <div class="flex items-center gap-1 bg-brand-inner border border-brand-border rounded-lg p-1 text-xs">
                            <template x-for="st in ['All', 'Paid', 'Unpaid', 'Quote']" :key="st">
                                <button type="button" @click="invoiceStatusFilter = st"
                                    :class="invoiceStatusFilter === st ? 'bg-brand-teal text-white font-bold shadow' : 'text-slate-400 hover:text-white'"
                                    class="px-3 py-1 rounded transition-all cursor-pointer" x-text="st">
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 w-full md:w-auto justify-end">
                        <button type="button" @click="loadInvoices()"
                            class="bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border px-3 py-2 rounded-lg text-xs font-semibold transition-all flex items-center gap-1.5" title="Refresh Invoices">
                            <i class="fa-solid fa-rotate" :class="{ 'fa-spin': isLoadingInvoices }"></i>
                            <span class="hidden sm:inline">Refresh</span>
                        </button>

                        <button type="button" @click="openNewInvoiceModal()"
                            class="teal-gradient hover:opacity-95 text-white px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all flex items-center gap-2 shadow-md cursor-pointer">
                            <i class="fa-solid fa-plus"></i>
                            <span>+ Create Invoice / Receipt</span>
                        </button>
                    </div>
                </div>

                <!-- Invoices Mobile Card View (md:hidden) -->
                <div class="md:hidden space-y-3">
                    <template x-if="filteredInvoices.length === 0">
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-8 text-center text-slate-400 text-xs space-y-2">
                            <p class="font-bold text-slate-200">No invoices or receipts found</p>
                            <button type="button" @click="openNewInvoiceModal()" class="teal-gradient text-white text-xs font-bold px-4 py-2 rounded-lg shadow">+ Create Invoice</button>
                        </div>
                    </template>
                    <template x-for="inv in filteredInvoices" :key="'mob-inv-' + inv.id">
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-3.5 shadow-lg space-y-2.5 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="font-mono font-bold text-white" x-text="inv.invoice_number"></span>
                                        <span class="text-[9px] uppercase font-bold px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-300 border border-amber-500/30" x-text="inv.invoice_type"></span>
                                    </div>
                                    <div class="font-bold text-slate-100 text-sm mt-1 truncate" x-text="inv.customer_name"></div>
                                    <div class="text-[11px] text-slate-400 font-mono" x-text="inv.invoice_date + (inv.customer_phone ? ' • ' + inv.customer_phone : '')"></div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="font-mono font-extrabold text-base text-emerald-400" x-text="'$' + Number(inv.total_amount || 0).toFixed(2)"></div>
                                    <button type="button" @click="quickToggleInvoiceStatus(inv)"
                                            class="mt-1 text-[10px] font-bold uppercase px-2 py-0.5 rounded-full border"
                                            :class="inv.status === 'Paid' ? 'bg-emerald-950/80 text-emerald-300 border-emerald-600' : (inv.status === 'Quote' ? 'bg-sky-950/80 text-sky-300 border-sky-600' : 'bg-rose-950/80 text-rose-300 border-rose-600')"
                                            x-text="inv.status"></button>
                                </div>
                            </div>
                            <div class="grid grid-cols-5 gap-1.5 pt-2 border-t border-brand-border/60">
                                <button type="button" @click="openInvoicePreview(inv)" class="py-2 rounded-lg bg-teal-500/20 border border-teal-500/40 text-teal-200 font-bold text-[11px] flex items-center justify-center gap-1 col-span-2">
                                    <i class="fa-solid fa-print"></i> Preview
                                </button>
                                <button type="button" @click="sendWhatsAppInvoice(inv)" class="py-2 rounded-lg bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 flex items-center justify-center" title="WhatsApp">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                </button>
                                <button type="button" @click="editInvoice(inv)" class="py-2 rounded-lg bg-brand-inner border border-brand-border text-slate-200 flex items-center justify-center" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button type="button" @click="deleteInvoice(inv)" class="py-2 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-300 flex items-center justify-center" title="Delete">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Invoices List Table (Desktop md+) -->
                <div class="hidden md:block bg-brand-cardBg border border-brand-border rounded-xl overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-brand-inner text-brand-textMuted uppercase tracking-wider text-[11px] border-b border-brand-border">
                                <tr>
                                    <th class="py-3 px-4 font-semibold">Invoice #</th>
                                    <th class="py-3 px-4 font-semibold">Date</th>
                                    <th class="py-3 px-4 font-semibold">Customer</th>
                                    <th class="py-3 px-4 font-semibold">Items</th>
                                    <th class="py-3 px-4 font-semibold">Total Amount</th>
                                    <th class="py-3 px-4 font-semibold">Payment</th>
                                    <th class="py-3 px-4 font-semibold">Status</th>
                                    <th class="py-3 px-4 font-semibold text-right">Quick Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border/60">
                                <template x-if="filteredInvoices.length === 0">
                                    <tr>
                                        <td colspan="8" class="text-center py-12 text-slate-400">
                                            <div class="max-w-sm mx-auto space-y-3">
                                                <i class="fa-solid fa-file-invoice-dollar text-4xl text-slate-600"></i>
                                                <p class="font-medium text-slate-300">No invoices or receipts found</p>
                                                <p class="text-xs text-slate-500">Create your first invoice with customer details, multiple items, and export via PDF, Print, WhatsApp or Telegram.</p>
                                                <button type="button" @click="openNewInvoiceModal()" class="teal-gradient text-white text-xs font-bold px-4 py-2 rounded-lg shadow mt-2">
                                                    + Create First Invoice
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="inv in filteredInvoices" :key="inv.id">
                                    <tr class="hover:bg-brand-inner/40 transition-colors">
                                        <!-- Invoice # & Type -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-mono font-bold text-white tracking-wide" x-text="inv.invoice_number"></div>
                                            <span class="text-[10px] uppercase font-semibold px-1.5 py-0.5 rounded mt-0.5 inline-block"
                                                :class="{
                                                    'bg-amber-500/20 text-amber-300 border border-amber-500/30': inv.invoice_type === 'Tax Invoice',
                                                    'bg-purple-500/20 text-purple-300 border border-purple-500/30': inv.invoice_type === 'Invoice',
                                                    'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30': inv.invoice_type === 'Receipt',
                                                    'bg-sky-500/20 text-sky-300 border border-sky-500/30': inv.invoice_type === 'Quote'
                                                }" x-text="inv.invoice_type"></span>
                                        </td>
                                        <!-- Date -->
                                        <td class="py-3.5 px-4 font-mono text-slate-300">
                                            <div x-text="inv.invoice_date"></div>
                                            <div x-show="inv.due_date" class="text-[10px] text-slate-400">Due: <span x-text="inv.due_date"></span></div>
                                        </td>
                                        <!-- Customer -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-white flex items-center gap-1.5">
                                                <i class="fa-solid fa-user text-slate-500 text-[10px]"></i>
                                                <span x-text="inv.customer_name"></span>
                                            </div>
                                            <div x-show="inv.customer_phone" class="text-[11px] text-slate-400 font-mono flex items-center gap-1 mt-0.5">
                                                <i class="fa-solid fa-phone text-slate-500 text-[9px]"></i>
                                                <span x-text="inv.customer_phone"></span>
                                            </div>
                                        </td>
                                        <!-- Items count -->
                                        <td class="py-3.5 px-4">
                                            <span class="bg-brand-inner border border-brand-border px-2 py-1 rounded text-slate-300 text-[11px] font-medium">
                                                <i class="fa-solid fa-bag-shopping text-brand-tealLight mr-1"></i>
                                                <span x-text="(inv.item_count || 1) + ' Item' + ((inv.item_count || 1) > 1 ? 's' : '')"></span>
                                            </span>
                                        </td>
                                        <!-- Total Amount -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-mono font-bold text-sm text-emerald-400">
                                                $<span x-text="Number(inv.total_amount || 0).toFixed(2)"></span>
                                            </div>
                                            <div x-show="Number(inv.tax_amount || 0) > 0 && (inv.payment_method || '').trim().toLowerCase() !== 'cash'" class="text-[10px] text-slate-400">
                                                Inc. GST $<span x-text="Number(inv.tax_amount || 0).toFixed(2)"></span>
                                            </div>
                                        </td>
                                        <!-- Payment Method -->
                                        <td class="py-3.5 px-4">
                                            <span class="text-slate-300 font-medium" x-text="inv.payment_method || 'Card'"></span>
                                        </td>
                                        <!-- Status Badge -->
                                        <td class="py-3.5 px-4">
                                            <button type="button" @click="quickToggleInvoiceStatus(inv)"
                                                class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full border transition-all cursor-pointer"
                                                :class="{
                                                    'bg-emerald-950/80 text-emerald-300 border-emerald-600 hover:bg-emerald-900': inv.status === 'Paid',
                                                    'bg-rose-950/80 text-rose-300 border-rose-600 hover:bg-rose-900 animate-pulse': inv.status !== 'Paid' && inv.status !== 'Quote',
                                                    'bg-sky-950/80 text-sky-300 border-sky-600 hover:bg-sky-900': inv.status === 'Quote'
                                                }"
                                                :title="'Click to toggle: currently ' + inv.status">
                                                <i :class="inv.status === 'Paid' ? 'fa-solid fa-check-circle mr-1' : 'fa-solid fa-clock mr-1'"></i>
                                                <span x-text="inv.status"></span>
                                            </button>
                                        </td>
                                        <!-- Quick Actions -->
                                        <td class="py-3.5 px-4 text-right">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <!-- View / Print / PDF -->
                                                <button type="button" @click="openInvoicePreview(inv)"
                                                    class="p-2 rounded-lg bg-teal-500/15 hover:bg-teal-500/30 text-teal-300 border border-teal-500/30 transition-colors"
                                                    title="View, Print & PDF">
                                                    <i class="fa-solid fa-print"></i>
                                                </button>
                                                <!-- WhatsApp -->
                                                <button type="button" @click="sendWhatsAppInvoice(inv)"
                                                    class="p-2 rounded-lg bg-emerald-500/15 hover:bg-emerald-500/30 text-emerald-300 border border-emerald-500/30 transition-colors"
                                                    title="Send WhatsApp Receipt">
                                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                                </button>
                                                <!-- Telegram -->
                                                <button type="button" @click="sendTelegramInvoice(inv)"
                                                    class="p-2 rounded-lg bg-sky-500/15 hover:bg-sky-500/30 text-sky-300 border border-sky-500/30 transition-colors"
                                                    title="Send Telegram Push to Phone">
                                                    <i class="fa-brands fa-telegram text-sm"></i>
                                                </button>
                                                <!-- Edit -->
                                                <button type="button" @click="editInvoice(inv)"
                                                    class="p-2 rounded-lg bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border transition-colors"
                                                    title="Edit Invoice">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <!-- Delete -->
                                                <button type="button" @click="deleteInvoice(inv)"
                                                    class="p-2 rounded-lg bg-rose-500/10 hover:bg-rose-500/25 text-rose-300 border border-rose-500/20 transition-colors"
                                                    title="Delete Invoice">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 7: CALCULATOR PRICING MANAGER -->
            <div x-show="activeTab === 'pricing'" x-cloak class="space-y-6">
                <!-- Top Overview & Action Header Card -->
                <div class="bg-brand-cardBg border border-brand-border p-5 sm:p-6 rounded-2xl shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-brand-tealLight bg-brand-teal/20 px-2.5 py-0.5 rounded-full border border-brand-teal/30">Live Calculator Sync</span>
                            <span x-show="pricingLastUpdated" class="text-[11px] text-slate-400 font-mono">Last updated: <span class="text-slate-300 font-semibold" x-text="pricingLastUpdated"></span></span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-white font-heading mt-1 flex items-center gap-2.5">
                            <i class="fa-solid fa-calculator text-brand-tealLight"></i>
                            Quote &amp; Cost Calculator Pricing Manager
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">
                            온라인 견적 계산기(<code class="text-brand-tealLight bg-slate-900 px-1 py-0.5 rounded">calculator.html</code>)의 베이스 사이즈별 기본 가격, 모발 길이 가중치, 원사 등급, 컬/텍스처 및 살롱 시술비를 실시간으로 수정합니다.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="calculator.html" target="_blank" class="px-3.5 py-2.5 bg-brand-inner hover:bg-slate-800 text-slate-200 border border-brand-border rounded-xl text-xs font-semibold flex items-center gap-2 transition-all">
                            <i class="fa-solid fa-arrow-up-right-from-square text-brand-tealLight"></i>
                            <span>Open Calculator</span>
                        </a>
                        <button type="button" @click="resetPricingConfig()" :disabled="isSavingPricing" class="px-3.5 py-2.5 bg-rose-950/40 hover:bg-rose-900/60 text-rose-300 border border-rose-800/60 rounded-xl text-xs font-semibold flex items-center gap-2 transition-all">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Reset Defaults</span>
                        </button>
                        <button type="button" @click="savePricingConfig()" :disabled="isSavingPricing" class="teal-gradient hover:opacity-95 text-white font-bold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl shadow-lg transition-all flex items-center gap-2 cursor-pointer disabled:opacity-50">
                            <i class="fa-solid fa-spinner fa-spin" x-show="isSavingPricing"></i>
                            <i class="fa-solid fa-floppy-disk" x-show="!isSavingPricing"></i>
                            <span x-text="isSavingPricing ? 'Saving Pricing...' : 'Save All Pricing'"></span>
                        </button>
                    </div>
                </div>

                <!-- Loading State -->
                <div x-show="isLoadingPricing" class="p-12 text-center bg-brand-cardBg border border-brand-border rounded-2xl">
                    <i class="fa-solid fa-spinner fa-spin text-3xl text-brand-tealLight mb-2"></i>
                    <p class="text-xs text-slate-400">Loading calculator pricing configuration...</p>
                </div>

                <div x-show="!isLoadingPricing && pricingConfig" class="space-y-6">
                    <!-- Pricing Sub-Tabs -->
                    <div class="flex items-center gap-2 border-b border-brand-border/70 pb-2.5 overflow-x-auto text-xs font-bold">
                        <button type="button" @click="pricingActiveSubTab = 'base_sizes'"
                                :class="pricingActiveSubTab === 'base_sizes' ? 'text-brand-tealLight border-b-2 border-brand-teal pb-2 -mb-3 font-extrabold' : 'text-slate-400 hover:text-slate-200'"
                                class="px-3 py-1 flex items-center gap-1.5 whitespace-nowrap transition-colors">
                            <i class="fa-solid fa-ruler-combined"></i> 1. Base Sizes (AUD)
                        </button>
                        <button type="button" @click="pricingActiveSubTab = 'lengths_hair'"
                                :class="pricingActiveSubTab === 'lengths_hair' ? 'text-brand-tealLight border-b-2 border-brand-teal pb-2 -mb-3 font-extrabold' : 'text-slate-400 hover:text-slate-200'"
                                class="px-3 py-1 flex items-center gap-1.5 whitespace-nowrap transition-colors">
                            <i class="fa-solid fa-arrows-up-down"></i> 2. Hair Length &amp; Fiber Grade
                        </button>
                        <button type="button" @click="pricingActiveSubTab = 'textures_grey'"
                                :class="pricingActiveSubTab === 'textures_grey' ? 'text-brand-tealLight border-b-2 border-brand-teal pb-2 -mb-3 font-extrabold' : 'text-slate-400 hover:text-slate-200'"
                                class="px-3 py-1 flex items-center gap-1.5 whitespace-nowrap transition-colors">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> 3. Texture, Wave &amp; Grey Mix
                        </button>
                        <button type="button" @click="pricingActiveSubTab = 'salon_services'"
                                :class="pricingActiveSubTab === 'salon_services' ? 'text-brand-tealLight border-b-2 border-brand-teal pb-2 -mb-3 font-extrabold' : 'text-slate-400 hover:text-slate-200'"
                                class="px-3 py-1 flex items-center gap-1.5 whitespace-nowrap transition-colors">
                            <i class="fa-solid fa-scissors"></i> 4. Salon Fitting &amp; Bonding
                        </button>
                        <button type="button" @click="pricingActiveSubTab = 'craft_custom'"
                                :class="pricingActiveSubTab === 'craft_custom' ? 'text-brand-tealLight border-b-2 border-brand-teal pb-2 -mb-3 font-extrabold' : 'text-slate-400 hover:text-slate-200'"
                                class="px-3 py-1 flex items-center gap-1.5 whitespace-nowrap transition-colors">
                            <i class="fa-solid fa-hand-holding-dollar"></i> 5. Craftsmanship &amp; Custom Order
                        </button>
                        <button type="button" @click="pricingActiveSubTab = 'cap_density'"
                                :class="pricingActiveSubTab === 'cap_density' ? 'text-brand-tealLight border-b-2 border-brand-teal pb-2 -mb-3 font-extrabold' : 'text-slate-400 hover:text-slate-200'"
                                class="px-3 py-1 flex items-center gap-1.5 whitespace-nowrap transition-colors">
                            <i class="fa-solid fa-layer-group"></i> 6. Cap Construction &amp; Density
                        </button>
                    </div>

                    <!-- SUB-TAB 1: BASE SIZES -->
                    <div x-show="pricingActiveSubTab === 'base_sizes'" class="space-y-4">
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                            <div class="p-4 sm:p-5 border-b border-brand-border bg-brand-inner/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                        <span>Base Size Standard Price Table (AUD)</span>
                                        <span class="text-[10px] text-brand-tealLight bg-teal-950 border border-teal-500/30 px-2 py-0.5 rounded-full font-mono"
                                              x-text="Object.keys(pricingConfig.base_size_prices || {}).length + ' Presets'">11 Presets</span>
                                    </h3>
                                    <p class="text-xs text-slate-400 mt-0.5">계산기 칩 프리셋 및 가로×세로 기본가, 프로모션 가격, 배지, 특이사항(Special Note)을 추가·수정·삭제할 수 있습니다. (단위: AUD $)</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <button type="button" @click="openBaseSizeModal()"
                                        class="teal-gradient hover:opacity-95 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-md transition-all flex items-center gap-1.5 cursor-pointer">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>Add Size (사이즈 추가)</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Mobile Base Size Card List (md:hidden — Zero Clipping on Galaxy S24 Ultra) -->
                            <div class="md:hidden divide-y divide-brand-border/60">
                                <template x-for="(szKey) in Object.keys(pricingConfig.base_size_prices || {})" :key="'mob-sz-' + szKey">
                                    <div class="p-3.5 space-y-2.5 text-xs">
                                        <!-- Top Row: Size + M/W Visibility + Edit/Del -->
                                        <div class="flex items-center justify-between gap-2">
                                            <div>
                                                <span class="font-mono font-extrabold text-white text-sm" x-text="szKey"></span>
                                                <span class="text-[10px] text-slate-400 font-mono ml-1.5" x-text="'(' + szKey.split('x').reduce((a,b)=>parseFloat(a)+parseFloat(b), 0) + ' in)'"></span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <label class="inline-flex items-center gap-1 px-2 py-1 rounded-lg border text-[10px] font-bold"
                                                       :class="pricingConfig.base_size_prices[szKey].show_men ? 'bg-sky-500/15 border-sky-400/50 text-sky-300' : 'bg-brand-darkBg border-brand-border text-slate-500'">
                                                    <input type="checkbox" x-model="pricingConfig.base_size_prices[szKey].show_men" class="w-3.5 h-3.5 accent-sky-500">
                                                    <span>M</span>
                                                </label>
                                                <label class="inline-flex items-center gap-1 px-2 py-1 rounded-lg border text-[10px] font-bold"
                                                       :class="pricingConfig.base_size_prices[szKey].show_women ? 'bg-rose-500/15 border-rose-400/50 text-rose-300' : 'bg-brand-darkBg border-brand-border text-slate-500'">
                                                    <input type="checkbox" x-model="pricingConfig.base_size_prices[szKey].show_women" class="w-3.5 h-3.5 accent-rose-500">
                                                    <span>W</span>
                                                </label>
                                                <button type="button" @click="openBaseSizeModal(szKey)" class="w-7 h-7 rounded-lg bg-brand-inner border border-teal-500/40 text-teal-300 flex items-center justify-center"><i class="fa-solid fa-pen text-[10px]"></i></button>
                                                <button type="button" @click="deleteBaseSize(szKey)" class="w-7 h-7 rounded-lg bg-rose-950/60 border border-rose-800/60 text-rose-300 flex items-center justify-center"><i class="fa-solid fa-trash-can text-[10px]"></i></button>
                                            </div>
                                        </div>
                                        <!-- Price Row: Men / Women / Promo -->
                                        <div class="grid grid-cols-3 gap-2">
                                            <div :class="!pricingConfig.base_size_prices[szKey].show_men ? 'opacity-45' : ''">
                                                <label class="block text-[10px] text-slate-400 mb-0.5">Men ($)</label>
                                                <input type="number" x-model.number="pricingConfig.base_size_prices[szKey].men" min="0" step="10"
                                                       class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-white font-mono font-bold text-xs outline-none focus:border-brand-teal">
                                            </div>
                                            <div :class="!pricingConfig.base_size_prices[szKey].show_women ? 'opacity-45' : ''">
                                                <label class="block text-[10px] text-slate-400 mb-0.5">Women ($)</label>
                                                <input type="number" x-model.number="pricingConfig.base_size_prices[szKey].women" min="0" step="10"
                                                       class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-white font-mono font-bold text-xs outline-none focus:border-brand-teal">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] text-amber-300 mb-0.5">Promo ($)</label>
                                                <input type="number" x-model="pricingConfig.base_size_prices[szKey].promo_price" min="0" step="10" placeholder="None"
                                                       class="w-full bg-brand-darkBg border border-amber-500/40 rounded-lg px-2 py-1.5 text-amber-300 font-mono font-bold text-xs outline-none">
                                            </div>
                                        </div>
                                        <!-- Badge & Note Row -->
                                        <div class="grid grid-cols-2 gap-2">
                                            <input type="text" x-model="pricingConfig.base_size_prices[szKey].badge" placeholder="Badge (e.g. Best Seller)" maxlength="40"
                                                   class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-rose-200 text-xs font-semibold outline-none placeholder-slate-600">
                                            <input type="text" x-model="pricingConfig.base_size_prices[szKey].special_note" placeholder="Special Note..." maxlength="160"
                                                   class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-slate-200 text-xs outline-none placeholder-slate-600">
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Desktop Base Size Table (md+) -->
                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full text-xs text-left">
                                    <thead class="bg-brand-inner text-slate-300 font-bold border-b border-brand-border uppercase text-[10px] tracking-wider">
                                        <tr>
                                            <th class="py-3 px-3 sm:px-4 whitespace-nowrap">Size (W" × L")</th>
                                            <th class="py-3 px-3 whitespace-nowrap text-center">Show (M / W)</th>
                                            <th class="py-3 px-3 whitespace-nowrap">Men's Base ($ AUD)</th>
                                            <th class="py-3 px-3 whitespace-nowrap">Women's Base ($ AUD)</th>
                                            <th class="py-3 px-3 whitespace-nowrap">Promo Price ($ AUD)</th>
                                            <th class="py-3 px-3 whitespace-nowrap">Badge</th>
                                            <th class="py-3 px-3 min-w-[180px]">Special Note</th>
                                            <th class="py-3 px-3 sm:px-4 text-right whitespace-nowrap">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-brand-border/60">
                                        <template x-for="(szKey) in Object.keys(pricingConfig.base_size_prices || {})" :key="szKey">
                                            <tr class="hover:bg-brand-inner/30 transition-colors">
                                                <!-- Size + Sum -->
                                                <td class="py-3 px-3 sm:px-4 whitespace-nowrap">
                                                    <div class="font-mono font-bold text-white text-sm" x-text="szKey"></div>
                                                    <div class="text-[10px] text-slate-400 font-mono"
                                                         x-text="szKey.split('x').reduce((a,b)=>parseFloat(a)+parseFloat(b), 0) + ' in sum'"></div>
                                                </td>
                                                <!-- Show in Men's / Women's Checkboxes -->
                                                <td class="py-3 px-3 whitespace-nowrap">
                                                    <div class="flex items-center justify-center gap-2.5">
                                                        <label class="inline-flex items-center gap-1 cursor-pointer select-none px-2 py-1 rounded-lg border transition-colors"
                                                               :class="pricingConfig.base_size_prices[szKey].show_men ? 'bg-sky-500/15 border-sky-400/40 text-sky-300' : 'bg-brand-darkBg/60 border-brand-border text-slate-500'">
                                                            <input type="checkbox"
                                                                   x-model="pricingConfig.base_size_prices[szKey].show_men"
                                                                   class="w-3.5 h-3.5 rounded accent-sky-500 cursor-pointer">
                                                            <span class="text-[10px] font-bold">Men</span>
                                                        </label>
                                                        <label class="inline-flex items-center gap-1 cursor-pointer select-none px-2 py-1 rounded-lg border transition-colors"
                                                               :class="pricingConfig.base_size_prices[szKey].show_women ? 'bg-rose-500/15 border-rose-400/40 text-rose-300' : 'bg-brand-darkBg/60 border-brand-border text-slate-500'">
                                                            <input type="checkbox"
                                                                   x-model="pricingConfig.base_size_prices[szKey].show_women"
                                                                   class="w-3.5 h-3.5 rounded accent-rose-500 cursor-pointer">
                                                            <span class="text-[10px] font-bold">Women</span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <!-- Men's Base Price -->
                                                <td class="py-3 px-3 whitespace-nowrap" :class="!pricingConfig.base_size_prices[szKey].show_men ? 'opacity-45' : ''">
                                                    <div class="flex items-center gap-1">
                                                        <span class="text-slate-400 font-mono">$</span>
                                                        <input type="number"
                                                               x-model.number="pricingConfig.base_size_prices[szKey].men"
                                                               min="0" step="10"
                                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none">
                                                    </div>
                                                </td>
                                                <!-- Women's Base Price -->
                                                <td class="py-3 px-3 whitespace-nowrap" :class="!pricingConfig.base_size_prices[szKey].show_women ? 'opacity-45' : ''">
                                                    <div class="flex items-center gap-1">
                                                        <span class="text-slate-400 font-mono">$</span>
                                                        <input type="number"
                                                               x-model.number="pricingConfig.base_size_prices[szKey].women"
                                                               min="0" step="10"
                                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none">
                                                    </div>
                                                </td>
                                                <!-- Promo Price -->
                                                <td class="py-3 px-3 whitespace-nowrap">
                                                    <div class="flex items-center gap-1">
                                                        <span class="text-amber-400 font-mono">$</span>
                                                        <input type="number"
                                                               x-model="pricingConfig.base_size_prices[szKey].promo_price"
                                                               min="0" step="10"
                                                               placeholder="None"
                                                               class="w-24 bg-brand-darkBg border rounded-lg px-2 py-1.5 font-mono font-bold text-xs outline-none"
                                                               :class="Number(pricingConfig.base_size_prices[szKey].promo_price) > 0 ? 'border-amber-500/60 text-amber-300 focus:border-amber-400' : 'border-brand-border text-slate-400 focus:border-brand-teal'">
                                                    </div>
                                                </td>
                                                <!-- Badge -->
                                                <td class="py-3 px-3 whitespace-nowrap">
                                                    <div class="space-y-1">
                                                        <input type="text"
                                                               x-model="pricingConfig.base_size_prices[szKey].badge"
                                                               placeholder="e.g. Limited Special"
                                                               maxlength="40"
                                                               class="w-36 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-rose-200 text-xs font-semibold focus:border-rose-400 outline-none placeholder-slate-600">
                                                        <template x-if="pricingConfig.base_size_prices[szKey].badge">
                                                            <div>
                                                                <span class="inline-block text-[10px] bg-rose-500/20 text-rose-300 border border-rose-500/40 px-2 py-0.5 rounded-full font-bold"
                                                                      x-text="pricingConfig.base_size_prices[szKey].badge"></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </td>
                                                <!-- Special Note -->
                                                <td class="py-3 px-3">
                                                    <input type="text"
                                                           x-model="pricingConfig.base_size_prices[szKey].special_note"
                                                           placeholder="Add special note..."
                                                           maxlength="160"
                                                           class="w-full min-w-[160px] bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-slate-200 text-xs focus:border-brand-teal outline-none placeholder-slate-600">
                                                </td>
                                                <!-- Edit & Delete Actions -->
                                                <td class="py-3 px-3 sm:px-4 text-right whitespace-nowrap">
                                                    <div class="inline-flex items-center gap-1.5">
                                                        <button type="button" @click="openBaseSizeModal(szKey)"
                                                            class="px-2.5 py-1.5 rounded-lg bg-brand-inner hover:bg-teal-900/50 border border-brand-border hover:border-teal-500/50 text-teal-300 text-[11px] font-bold transition-colors cursor-pointer flex items-center gap-1"
                                                            title="Edit Size Details">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                            <span>Edit</span>
                                                        </button>
                                                        <button type="button" @click="deleteBaseSize(szKey)"
                                                            class="px-2 py-1.5 rounded-lg bg-rose-950/50 hover:bg-rose-900/70 border border-rose-800/60 text-rose-300 text-[11px] font-bold transition-colors cursor-pointer"
                                                            title="Delete Size">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="Object.keys(pricingConfig.base_size_prices || {}).length === 0">
                                            <td colspan="8" class="py-8 text-center text-slate-400 text-xs">
                                                등록된 Base Size가 없습니다. 우측 상단의 <strong>Add Size</strong> 버튼을 눌러 추가하세요.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- SUB-TAB 2: LENGTHS & HAIR FIBER -->
                    <div x-show="pricingActiveSubTab === 'lengths_hair'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Hair Length Factors -->
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-xl space-y-4">
                            <div class="border-b border-brand-border pb-3">
                                <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                    <i class="fa-solid fa-arrows-up-down text-brand-tealLight"></i>
                                    <span>Hair Length Weight Factors</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-1">모발 길이에 따른 중량 가중치 배율입니다. (6" = 1.0x 기준)</p>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <template x-for="(len) in Object.keys(pricingConfig.length_weights || {})" :key="len">
                                    <div class="bg-brand-inner/70 border border-brand-border p-3 rounded-xl space-y-1.5">
                                        <div class="flex justify-between items-center text-xs">
                                            <span class="font-bold text-white" x-text="len + ' inch'"></span>
                                            <span class="text-[10px] text-brand-tealLight font-mono">Length</span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <input type="number" 
                                                   x-model.number="pricingConfig.length_weights[len]" 
                                                   min="0.5" max="20" step="0.1"
                                                   class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-center">
                                            <span class="text-slate-400 text-xs">x</span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Hair Fiber Surcharges (USD) & Multiplier -->
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-xl space-y-5">
                            <div class="border-b border-brand-border pb-3">
                                <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                    <i class="fa-solid fa-gem text-amber-400"></i>
                                    <span>Hair Fiber Grade &amp; Multiplier</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-1">원사 등급별 공장 원가(USD) 추가금 및 소매가(AUD) 환산 배율입니다.</p>
                            </div>

                            <div class="space-y-3.5">
                                <div>
                                    <label class="block font-bold text-slate-300 mb-1 text-xs">Retail Multiplier (AUD 소매가 환산 배율)</label>
                                    <div class="flex items-center gap-2">
                                        <input type="number" 
                                               x-model.number="pricingConfig.retail_multiplier" 
                                               min="1.0" max="10.0" step="0.1"
                                               class="w-32 bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono font-bold text-sm focus:border-brand-teal outline-none">
                                        <span class="text-xs text-slate-400">× USD 원가 (기본값: 3.0 배수)</span>
                                    </div>
                                </div>

                                <div class="border-t border-brand-border/60 pt-3 space-y-3">
                                    <div class="text-xs font-bold text-slate-300">Hair Fiber Grade Upgrades (USD Factory Base)</div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <div class="bg-brand-inner/70 border border-brand-border p-3 rounded-xl space-y-1">
                                            <span class="text-xs font-bold text-white block">Standard Hair</span>
                                            <span class="text-[10px] text-slate-400 block mb-1">일반 인모 (기본)</span>
                                            <div class="text-sm font-mono font-bold text-slate-400 pt-1">$0 USD</div>
                                        </div>

                                        <div class="bg-brand-inner/70 border border-brand-border p-3 rounded-xl space-y-1">
                                            <span class="text-xs font-bold text-teal-300 block">100% Remy Hair</span>
                                            <span class="text-[10px] text-slate-400 block mb-1">레미 헤어 (살롱급)</span>
                                            <div class="flex items-center gap-1">
                                                <span class="text-slate-400 font-mono text-xs">$</span>
                                                <input type="number" 
                                                       x-model.number="pricingConfig.hair_type_surcharges_usd.remy" 
                                                       min="0" step="5"
                                                       class="w-full bg-brand-darkBg border border-brand-border rounded px-2 py-1 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none">
                                                <span class="text-slate-400 text-[10px]">USD</span>
                                            </div>
                                            <div class="text-[10px] text-teal-400/80 font-mono mt-0.5">
                                                ≈ $<span x-text="Math.round((pricingConfig.hair_type_surcharges_usd.remy || 0) * (pricingConfig.retail_multiplier || 3))"></span> AUD
                                            </div>
                                        </div>

                                        <div class="bg-brand-inner/70 border border-brand-border p-3 rounded-xl space-y-1">
                                            <span class="text-xs font-bold text-amber-300 block">Virgin Cuticle</span>
                                            <span class="text-[10px] text-slate-400 block mb-1">최고급 버진 헤어</span>
                                            <div class="flex items-center gap-1">
                                                <span class="text-slate-400 font-mono text-xs">$</span>
                                                <input type="number" 
                                                       x-model.number="pricingConfig.hair_type_surcharges_usd.virgin" 
                                                       min="0" step="5"
                                                       class="w-full bg-brand-darkBg border border-brand-border rounded px-2 py-1 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none">
                                                <span class="text-slate-400 text-[10px]">USD</span>
                                            </div>
                                            <div class="text-[10px] text-amber-400/80 font-mono mt-0.5">
                                                ≈ $<span x-text="Math.round((pricingConfig.hair_type_surcharges_usd.virgin || 0) * (pricingConfig.retail_multiplier || 3))"></span> AUD
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUB-TAB 3: TEXTURE & GREY MIX -->
                    <div x-show="pricingActiveSubTab === 'textures_grey'" class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        <!-- Hair Texture / Wave Prices -->
                        <div class="md:col-span-8 bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-xl space-y-4">
                            <div class="border-b border-brand-border pb-3">
                                <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                    <i class="fa-solid fa-water text-sky-400"></i>
                                    <span>Hair Texture &amp; Wave Options (AUD)</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-1">컬 및 웨이브 스타일에 따른 단일 선택 추가 금액입니다. (단위: AUD $)</p>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <template x-for="(texKey) in Object.keys(pricingConfig.texture_prices_aud || {})" :key="texKey">
                                    <div class="bg-brand-inner/70 border border-brand-border p-3 rounded-xl space-y-1.5">
                                        <div class="text-xs font-bold text-white capitalize" x-text="texKey.replace('_', ' ')"></div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-slate-400 font-mono text-xs">+$</span>
                                            <input type="number" 
                                                   x-model.number="pricingConfig.texture_prices_aud[texKey]" 
                                                   min="0" step="5"
                                                   class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none">
                                            <span class="text-slate-400 text-xs">AUD</span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Grey Hair Mix Rate -->
                        <div class="md:col-span-4 bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-xl space-y-4">
                            <div class="border-b border-brand-border pb-3">
                                <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                    <i class="fa-solid fa-sliders text-purple-400"></i>
                                    <span>Grey Hair Mix Rate</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-1">새치 혼합 비율에 따른 단계별 추가금</p>
                            </div>
                            <div class="bg-brand-inner/70 border border-brand-border p-4 rounded-xl space-y-3">
                                <label class="block font-bold text-slate-300 text-xs">10% 단계별 추가금 (Step Rate)</label>
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-400 font-mono text-sm">+$</span>
                                    <input type="number" 
                                           x-model.number="pricingConfig.grey_hair_step_aud" 
                                           min="0" step="5"
                                           class="w-28 bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono font-bold text-sm focus:border-brand-teal outline-none">
                                    <span class="text-xs text-slate-400">AUD / 10%</span>
                                </div>
                                <div class="text-[11px] text-slate-400 space-y-1 bg-brand-darkBg/60 p-2.5 rounded-lg border border-brand-border/60">
                                    <div>예: 10% = +$<span x-text="pricingConfig.grey_hair_step_aud"></span> AUD</div>
                                    <div>예: 30% = +$<span x-text="(pricingConfig.grey_hair_step_aud || 0) * 3"></span> AUD</div>
                                    <div>예: 50% = +$<span x-text="(pricingConfig.grey_hair_step_aud || 0) * 5"></span> AUD</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUB-TAB 4: SALON SERVICES -->
                    <div x-show="pricingActiveSubTab === 'salon_services'" class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        <!-- Cut-in & Bonding -->
                        <div class="md:col-span-6 bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-xl space-y-4">
                            <div class="border-b border-brand-border pb-3">
                                <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                    <i class="fa-solid fa-tape text-emerald-400"></i>
                                    <span>Fitting &amp; Bonding Services (AUD)</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-1">전문 컷트 및 가발 부착(Bonding) 시술 옵션 금액</p>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Cut-in Professional</div>
                                        <div class="text-[11px] text-slate-400">디자이너 전문 스타일 컷인 시술</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.install_cut_in" 
                                               min="0" step="10"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Daily Clip and Tape</div>
                                        <div class="text-[11px] text-slate-400">데일리 클립 &amp; 테이프</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.bonding_daily_clip" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Bonding Tape (2-3 weeks)</div>
                                        <div class="text-[11px] text-slate-400">테이프 본딩 (2~3주 지속)</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.bonding_tape_2_3w" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Bonding Tape + Lace Glue (3-4 weeks)</div>
                                        <div class="text-[11px] text-slate-400">테이프 + 레이스 글루 (3~4주 지속)</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.bonding_tape_lace_3_4w" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Full Glue Bonding (4-5 weeks)</div>
                                        <div class="text-[11px] text-slate-400">풀 글루 전두 본딩 (4~5주 지속)</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.bonding_full_glue_4_5w" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Salon Maintenance Care -->
                        <div class="md:col-span-6 bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-xl space-y-4">
                            <div class="border-b border-brand-border pb-3">
                                <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                    <i class="fa-solid fa-spray-can-sparkles text-amber-300"></i>
                                    <span>Salon Maintenance &amp; Care Services (AUD)</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-1">살롱 정기 케어, 샴푸, 트리트먼트, 염색, 펌 서비스</p>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Maintenance Hair Cut</div>
                                        <div class="text-[11px] text-slate-400">주기적 리터치 / 다듬기 컷</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.maint_hair_cut" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Shampoo</div>
                                        <div class="text-[11px] text-slate-400">본머리 &amp; 두피 샴푸</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.maint_shampoo" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Unit Shampoo &amp; Treatment</div>
                                        <div class="text-[11px] text-slate-400">가발 피스 전용 세척 &amp; 영양 클리닉</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.maint_unit_treatment" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Colour From</div>
                                        <div class="text-[11px] text-slate-400">모발 컬러 염색 시술</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.maint_colour" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Perm From</div>
                                        <div class="text-[11px] text-slate-400">웨이브 / 볼륨 펌 시술</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.salon_services_aud.maint_perm" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUB-TAB 5: CRAFTSMANSHIP & CUSTOM ORDER -->
                    <div x-show="pricingActiveSubTab === 'craft_custom'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Custom Bespoke Order Fee -->
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-xl space-y-4">
                            <div class="border-b border-brand-border pb-3">
                                <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                    <i class="fa-solid fa-crown text-amber-400"></i>
                                    <span>Custom Bespoke Order Fee (AUD)</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-1">기성 제품(Ready-made) 대비 1:1 두상 맞춤 제작(Custom Bespoke) 시 부과되는 추가 수수료</p>
                            </div>
                            <div class="bg-brand-inner/70 border border-brand-border p-4 rounded-xl space-y-2">
                                <label class="block font-bold text-slate-300 text-xs">Custom Order Surcharge ($ AUD)</label>
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-400 font-mono text-sm">+$</span>
                                    <input type="number" 
                                           x-model.number="pricingConfig.custom_fee_aud" 
                                           min="0" step="10"
                                           class="w-32 bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono font-bold text-base focus:border-brand-teal outline-none">
                                    <span class="text-xs text-slate-400">AUD (기본값: $200)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Craftsmanship Options -->
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-xl space-y-4">
                            <div class="border-b border-brand-border pb-3">
                                <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                    <i class="fa-solid fa-wand-magic text-purple-400"></i>
                                    <span>Special Craftsmanship Add-ons (AUD)</span>
                                </h3>
                                <p class="text-xs text-slate-400 mt-1">공장 특수 가공 및 급행 제작 수수료</p>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Bleached Knots</div>
                                        <div class="text-[11px] text-slate-400">헤어라인 매듭 탈색 가공</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">+$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.craftsmanship_aud.bleached_knots" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                        <span class="text-slate-400 text-xs">AUD</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-white">Root Shadowing / Transition Color</div>
                                        <div class="text-[11px] text-slate-400">모근 자연스러운 음영 그라데이션</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">+$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.craftsmanship_aud.root_shadowing" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                        <span class="text-slate-400 text-xs">AUD</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between p-3 bg-brand-inner/70 border border-brand-border rounded-xl">
                                    <div>
                                        <div class="text-xs font-bold text-rose-300">Rush Factory Production</div>
                                        <div class="text-[11px] text-slate-400">5~6주 공장 우선 급행 제작</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-slate-400 font-mono text-xs">+$</span>
                                        <input type="number" 
                                               x-model.number="pricingConfig.craftsmanship_aud.rush_production" 
                                               min="0" step="5"
                                               class="w-24 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-mono font-bold text-xs focus:border-brand-teal outline-none text-right">
                                        <span class="text-slate-400 text-xs">AUD</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUB-TAB 6: CAP CONSTRUCTION (FACTOR) & HAIR DENSITY -->
                    <div x-show="pricingActiveSubTab === 'cap_density'" class="grid grid-cols-1 xl:grid-cols-12 gap-6">
                        <!-- Cap Construction (Factor) -->
                        <div class="xl:col-span-7 bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                            <div class="p-4 sm:p-5 border-b border-brand-border bg-brand-inner/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                        <i class="fa-solid fa-layer-group text-brand-tealLight"></i>
                                        <span>Cap Construction (Factor)</span>
                                        <span class="text-[10px] text-brand-tealLight bg-teal-950 border border-teal-500/30 px-2 py-0.5 rounded-full font-mono"
                                              x-text="(pricingConfig.cap_constructions || []).length + ' Options'"></span>
                                    </h3>
                                    <p class="text-xs text-slate-400 mt-0.5">베이스 캡 구조별 기본가 배율(Factor)입니다. (계산식: Base Price × Factor)</p>
                                </div>
                                <button type="button" @click="addCapConstruction()"
                                    class="teal-gradient hover:opacity-95 text-white font-bold text-xs px-3.5 py-2 rounded-xl shadow flex items-center gap-1.5 cursor-pointer shrink-0">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Add Cap</span>
                                </button>
                            </div>

                            <!-- Mobile Cap Construction Card List (md:hidden) -->
                            <div class="md:hidden divide-y divide-brand-border/60">
                                <template x-for="(cap, idx) in (pricingConfig.cap_constructions || [])" :key="'mob-cap-' + (cap.id || idx)">
                                    <div class="p-3.5 space-y-2 text-xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-teal-300">
                                                <input type="radio" name="default_cap_radio_mob" :checked="cap.is_default" @change="setDefaultCap(idx)" class="w-3.5 h-3.5 accent-teal-500">
                                                <span>Default</span>
                                            </label>
                                            <div class="flex items-center gap-2">
                                                <span x-show="Number(cap.factor) === 1" class="text-[10px] font-mono text-slate-400">Standard</span>
                                                <span x-show="Number(cap.factor) > 1" class="text-[10px] font-mono text-amber-300 font-bold" x-text="'+' + Math.round((Number(cap.factor) - 1) * 100) + '% Base'"></span>
                                                <button type="button" @click="removeCapConstruction(idx)" class="w-7 h-7 rounded-lg bg-rose-950/60 border border-rose-800/60 text-rose-300 flex items-center justify-center"><i class="fa-solid fa-trash-can text-[10px]"></i></button>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-12 gap-2">
                                            <input type="text" x-model="cap.label" placeholder="Cap Label"
                                                   class="col-span-8 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-semibold text-xs outline-none focus:border-brand-teal">
                                            <div class="col-span-4 flex items-center gap-1">
                                                <input type="number" x-model.number="cap.factor" min="0.5" max="10" step="0.05"
                                                       class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-brand-tealLight font-mono font-bold text-xs text-center outline-none focus:border-brand-teal">
                                                <span class="text-slate-400 font-mono text-[11px]">x</span>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Desktop Cap Construction Table (md+) -->
                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full text-xs text-left">
                                    <thead class="bg-brand-inner text-slate-300 font-bold border-b border-brand-border uppercase text-[10px] tracking-wider">
                                        <tr>
                                            <th class="py-2.5 px-3 text-center whitespace-nowrap">Default</th>
                                            <th class="py-2.5 px-3">Cap Construction Label</th>
                                            <th class="py-2.5 px-3 whitespace-nowrap">Factor (x)</th>
                                            <th class="py-2.5 px-3 whitespace-nowrap">Impact</th>
                                            <th class="py-2.5 px-3 text-right">Del</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-brand-border/60">
                                        <template x-for="(cap, idx) in (pricingConfig.cap_constructions || [])" :key="cap.id || idx">
                                            <tr class="hover:bg-brand-inner/30 transition-colors">
                                                <td class="py-2.5 px-3 text-center">
                                                    <input type="radio" name="default_cap_radio"
                                                           :checked="cap.is_default"
                                                           @change="setDefaultCap(idx)"
                                                           class="w-3.5 h-3.5 accent-teal-500 cursor-pointer"
                                                           title="Set as Default Cap Construction">
                                                </td>
                                                <td class="py-2.5 px-3">
                                                    <input type="text"
                                                           x-model="cap.label"
                                                           placeholder="e.g. PU+Swiss Net (Standard)"
                                                           class="w-full min-w-[130px] sm:min-w-[200px] bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-semibold text-xs focus:border-brand-teal outline-none">
                                                </td>
                                                <td class="py-2.5 px-3 whitespace-nowrap">
                                                    <div class="flex items-center gap-1">
                                                        <input type="number"
                                                               x-model.number="cap.factor"
                                                               min="0.5" max="10" step="0.05"
                                                               class="w-20 bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-brand-tealLight font-mono font-bold text-xs focus:border-brand-teal outline-none text-center">
                                                        <span class="text-slate-400 font-mono text-[11px]">x</span>
                                                    </div>
                                                </td>
                                                <td class="py-2.5 px-3 whitespace-nowrap font-mono text-[11px]">
                                                    <span x-show="Number(cap.factor) === 1" class="text-slate-400">Standard</span>
                                                    <span x-show="Number(cap.factor) > 1" class="text-amber-300 font-bold"
                                                          x-text="'+' + Math.round((Number(cap.factor) - 1) * 100) + '% Base'"></span>
                                                    <span x-show="Number(cap.factor) < 1 && Number(cap.factor) > 0" class="text-emerald-300 font-bold"
                                                          x-text="Math.round((Number(cap.factor) - 1) * 100) + '% Base'"></span>
                                                </td>
                                                <td class="py-2.5 px-3 text-right">
                                                    <button type="button" @click="removeCapConstruction(idx)"
                                                        class="px-2 py-1.5 rounded-lg bg-rose-950/50 hover:bg-rose-900/70 border border-rose-800/60 text-rose-300 text-[11px] cursor-pointer"
                                                        title="Delete Cap Option">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Hair Density -->
                        <div class="xl:col-span-5 bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                            <div class="p-4 sm:p-5 border-b border-brand-border bg-brand-inner/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-heading font-bold text-base text-white flex items-center gap-2">
                                        <i class="fa-solid fa-chart-simple text-amber-400"></i>
                                        <span>Hair Density</span>
                                        <span class="text-[10px] text-amber-300 bg-amber-950 border border-amber-500/30 px-2 py-0.5 rounded-full font-mono"
                                              x-text="(pricingConfig.hair_densities || []).length + ' Levels'"></span>
                                    </h3>
                                    <p class="text-xs text-slate-400 mt-0.5">모발 밀도별 가중치 배율입니다. (계산식: Subtotal × (Factor − 1))</p>
                                </div>
                                <button type="button" @click="addHairDensity()"
                                    class="bronze-gradient hover:opacity-95 text-white font-bold text-xs px-3.5 py-2 rounded-xl shadow flex items-center gap-1.5 cursor-pointer shrink-0">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Add Density</span>
                                </button>
                            </div>

                            <!-- Mobile Hair Density Card List (md:hidden) -->
                            <div class="md:hidden divide-y divide-brand-border/60">
                                <template x-for="(den, idx) in (pricingConfig.hair_densities || [])" :key="'mob-den-' + (den.id || idx)">
                                    <div class="p-3.5 space-y-2 text-xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-amber-300">
                                                <input type="radio" name="default_density_radio_mob" :checked="den.is_default" @change="setDefaultDensity(idx)" class="w-3.5 h-3.5 accent-amber-500">
                                                <span>Default</span>
                                            </label>
                                            <div class="flex items-center gap-2">
                                                <span x-show="Number(den.factor) === 1" class="text-[10px] font-mono text-slate-400">Standard</span>
                                                <span x-show="Number(den.factor) > 1" class="text-[10px] font-mono text-amber-300 font-bold" x-text="'+' + Math.round((Number(den.factor) - 1) * 100) + '%'"></span>
                                                <button type="button" @click="removeHairDensity(idx)" class="w-7 h-7 rounded-lg bg-rose-950/60 border border-rose-800/60 text-rose-300 flex items-center justify-center"><i class="fa-solid fa-trash-can text-[10px]"></i></button>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-12 gap-2">
                                            <input type="text" x-model="den.label" placeholder="Density Label"
                                                   class="col-span-8 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-semibold text-xs outline-none focus:border-amber-400">
                                            <div class="col-span-4 flex items-center gap-1">
                                                <input type="number" x-model.number="den.factor" min="0.5" max="5" step="0.05"
                                                       class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-amber-300 font-mono font-bold text-xs text-center outline-none focus:border-amber-400">
                                                <span class="text-slate-400 font-mono text-[11px]">x</span>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Desktop Hair Density Table (md+) -->
                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full text-xs text-left">
                                    <thead class="bg-brand-inner text-slate-300 font-bold border-b border-brand-border uppercase text-[10px] tracking-wider">
                                        <tr>
                                            <th class="py-2.5 px-3 text-center whitespace-nowrap">Default</th>
                                            <th class="py-2.5 px-3">Density Label</th>
                                            <th class="py-2.5 px-3 whitespace-nowrap">Factor (x)</th>
                                            <th class="py-2.5 px-3 whitespace-nowrap">Impact</th>
                                            <th class="py-2.5 px-3 text-right">Del</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-brand-border/60">
                                        <template x-for="(den, idx) in (pricingConfig.hair_densities || [])" :key="den.id || idx">
                                            <tr class="hover:bg-brand-inner/30 transition-colors">
                                                <td class="py-2.5 px-3 text-center">
                                                    <input type="radio" name="default_density_radio"
                                                           :checked="den.is_default"
                                                           @change="setDefaultDensity(idx)"
                                                           class="w-3.5 h-3.5 accent-amber-500 cursor-pointer"
                                                           title="Set as Default Hair Density">
                                                </td>
                                                <td class="py-2.5 px-3">
                                                    <input type="text"
                                                           x-model="den.label"
                                                           placeholder="e.g. 100% Medium"
                                                           class="w-full min-w-[155px] bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white font-semibold text-xs focus:border-amber-400 outline-none">
                                                </td>
                                                <td class="py-2.5 px-3 whitespace-nowrap">
                                                    <div class="flex items-center gap-1">
                                                        <input type="number"
                                                               x-model.number="den.factor"
                                                               min="0.5" max="5" step="0.05"
                                                               class="w-20 bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-amber-300 font-mono font-bold text-xs focus:border-amber-400 outline-none text-center">
                                                        <span class="text-slate-400 font-mono text-[11px]">x</span>
                                                    </div>
                                                </td>
                                                <td class="py-2.5 px-3 whitespace-nowrap font-mono text-[11px]">
                                                    <span x-show="Number(den.factor) === 1" class="text-slate-400">Standard</span>
                                                    <span x-show="Number(den.factor) > 1" class="text-amber-300 font-bold"
                                                          x-text="'+' + Math.round((Number(den.factor) - 1) * 100) + '%'"></span>
                                                    <span x-show="Number(den.factor) < 1 && Number(den.factor) > 0" class="text-emerald-300 font-bold"
                                                          x-text="Math.round((Number(den.factor) - 1) * 100) + '%'"></span>
                                                </td>
                                                <td class="py-2.5 px-3 text-right">
                                                    <button type="button" @click="removeHairDensity(idx)"
                                                        class="px-2 py-1.5 rounded-lg bg-rose-950/50 hover:bg-rose-900/70 border border-rose-800/60 text-rose-300 text-[11px] cursor-pointer"
                                                        title="Delete Density Option">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 8: BEFORE / AFTER GALLERY MANAGER -->
            <div x-show="activeTab === 'gallery'" x-cloak class="space-y-6">
                <!-- Summary Stats Bar -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-brand-textMuted uppercase tracking-wider">Total B/A Cases</div>
                        <div class="text-2xl font-extrabold text-white mt-1" x-text="galleryCases.length"></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-sky-400 uppercase tracking-wider flex items-center justify-between">
                            <span>Men Cases</span>
                            <i class="fa-solid fa-mars text-xs"></i>
                        </div>
                        <div class="text-2xl font-extrabold text-sky-300 mt-1" x-text="galleryCases.filter(c => c.gender === 'male').length"></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm">
                        <div class="text-xs font-bold text-pink-400 uppercase tracking-wider flex items-center justify-between">
                            <span>Women Cases</span>
                            <i class="fa-solid fa-venus text-xs"></i>
                        </div>
                        <div class="text-2xl font-extrabold text-pink-300 mt-1" x-text="galleryCases.filter(c => c.gender === 'female').length"></div>
                    </div>
                    <div class="bg-brand-cardBg border border-brand-border p-4 rounded-xl shadow-sm flex flex-col justify-between">
                        <div class="text-xs font-bold text-amber-400 uppercase tracking-wider flex items-center justify-between">
                            <span>Client Preview</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </div>
                        <a href="gallery.html" target="_blank" class="mt-2 inline-flex items-center gap-1.5 text-xs text-amber-300 font-bold hover:underline">
                            <span>Open Public Gallery</span>
                            <i class="fa-solid fa-external-link text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Filter & Search Toolbar -->
                <div class="bg-brand-cardBg border border-brand-border rounded-xl p-4 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 shadow-sm">
                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Gender filter -->
                        <select x-model="galleryGenderFilter" class="bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-xs text-slate-200 outline-none">
                            <option value="all">All Genders</option>
                            <option value="male">Men</option>
                            <option value="female">Women</option>
                        </select>
                        <!-- Category filter -->
                        <select x-model="galleryCategoryFilter" class="bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-xs text-slate-200 outline-none">
                            <option value="all">All Categories</option>
                            <option value="Toupee">Toupee (Partial System)</option>
                            <option value="Full Wig">Full Cap Wig</option>
                            <option value="Topper">Hair Topper</option>
                            <option value="Hairpiece">Hairpiece / Other</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Keyword Search -->
                        <div class="relative w-full sm:w-64">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                            <input type="text" x-model="gallerySearchQuery" placeholder="Search (title, description, specs)..."
                                class="w-full bg-brand-darkBg border border-brand-border rounded-lg pl-8 pr-3 py-2 text-xs text-white placeholder-slate-500 outline-none focus:border-brand-tealLight">
                        </div>

                        <!-- Add Case Button -->
                        <button type="button" @click="openGalleryCaseModal('add')" class="teal-gradient hover:opacity-95 text-white font-bold text-xs uppercase tracking-wider px-4 py-2 rounded-lg shadow transition flex items-center gap-1.5 whitespace-nowrap cursor-pointer">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add B/A Case</span>
                        </button>
                        <button type="button" x-show="galleryCases.length > 0" @click="deleteAllGalleryCases()" class="px-3 py-2 rounded-lg bg-rose-950/70 hover:bg-rose-900 border border-rose-800 text-rose-300 font-bold text-xs flex items-center gap-1.5 transition cursor-pointer" title="Delete All Cases">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Delete All</span>
                        </button>
                    </div>
                </div>

                <!-- Cases List Table -->
                <div class="bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-brand-inner/70 text-slate-300 uppercase tracking-wider font-bold border-b border-brand-border">
                                <tr>
                                    <th class="py-3.5 px-4 w-12 text-center">#</th>
                                    <th class="py-3.5 px-4 w-28">BEFORE</th>
                                    <th class="py-3.5 px-4 w-52">AFTER Angles (1~4)</th>
                                    <th class="py-3.5 px-4">Category / Title / Details</th>
                                    <th class="py-3.5 px-4 w-36">Hair Type &amp; Age</th>
                                    <th class="py-3.5 px-4 w-28 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border/60 text-slate-200">
                                <template x-for="(c, idx) in filteredGalleryCases" :key="c.id">
                                    <tr class="hover:bg-brand-inner/40 transition-colors">
                                        <td class="py-3 px-4 text-center text-slate-400 font-mono" x-text="c.id"></td>
                                        <td class="py-3 px-4">
                                             <div class="relative w-16 aspect-[3/4] rounded-lg overflow-hidden bg-slate-950 border border-rose-500/40 group cursor-pointer shadow hover:border-rose-400 transition"
                                                  @click="openLightbox(c.before_img, 'BEFORE - ' + c.title)"
                                                  title="Click to view original photo">
                                                 <img :src="c.before_img" alt="Before" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                                 <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity text-white text-[10px]">
                                                     <i class="fa-solid fa-magnifying-glass-plus"></i>
                                                 </div>
                                                 <span class="absolute bottom-1 left-1 bg-rose-600 text-white text-[8px] font-extrabold px-1 rounded">BEFORE</span>
                                             </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <div class="relative w-12 aspect-[3/4] rounded-lg overflow-hidden bg-slate-950 border border-teal-500/40 group cursor-pointer shadow hover:border-teal-300 transition"
                                                     @click="openLightbox(c.after_img1, 'AFTER 1 (Main) - ' + c.title)"
                                                     title="Click to view original photo">
                                                    <img :src="c.after_img1" alt="After 1" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity text-white text-[8px]">
                                                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                                                    </div>
                                                    <span class="absolute bottom-0 inset-x-0 bg-teal-900/90 text-white text-[7px] text-center font-bold">#1 Main</span>
                                                </div>
                                                <template x-if="c.after_img2">
                                                    <div class="relative w-12 aspect-[3/4] rounded-lg overflow-hidden bg-slate-950 border border-brand-border">
                                                        <img :src="c.after_img2" alt="After 2" class="w-full h-full object-cover">
                                                        <span class="absolute bottom-0 inset-x-0 bg-slate-900/90 text-slate-300 text-[7px] text-center">#2 Side</span>
                                                    </div>
                                                </template>
                                                <template x-if="c.after_img3">
                                                    <div class="relative w-12 aspect-[3/4] rounded-lg overflow-hidden bg-slate-950 border border-brand-border">
                                                        <img :src="c.after_img3" alt="After 3" class="w-full h-full object-cover">
                                                        <span class="absolute bottom-0 inset-x-0 bg-slate-900/90 text-slate-300 text-[7px] text-center">#3 Back</span>
                                                    </div>
                                                </template>
                                                <template x-if="c.after_img4">
                                                    <div class="relative w-12 aspect-[3/4] rounded-lg overflow-hidden bg-slate-950 border border-brand-border">
                                                        <img :src="c.after_img4" alt="After 4" class="w-full h-full object-cover">
                                                        <span class="absolute bottom-0 inset-x-0 bg-slate-900/90 text-slate-300 text-[7px] text-center">#4 Top</span>
                                                    </div>
                                                </template>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-1.5 mb-1">
                                                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold" 
                                                    :class="c.gender === 'male' ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40' : 'bg-pink-500/20 text-pink-300 border border-pink-500/40'"
                                                    x-text="c.gender === 'male' ? 'Men' : 'Women'"></span>
                                                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40" x-text="c.category === '투페' ? 'Toupee' : (c.category === '가발' ? 'Full Wig' : (c.category === '톱퍼' ? 'Topper' : (c.category === '헤어피스' ? 'Hairpiece' : c.category)))"></span>
                                            </div>
                                            <div class="font-bold text-white text-sm" x-text="c.title"></div>
                                            <div class="text-slate-400 text-xs mt-1 line-clamp-2 leading-relaxed" x-text="c.description || '-'"></div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="text-slate-300 text-xs" x-text="c.hair_type || '100% Human Hair'"></div>
                                            <div class="text-slate-400 text-[11px] mt-0.5" x-text="c.age_group ? ('Age: ' + c.age_group) : ''"></div>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button type="button" @click="openGalleryCaseModal('edit', c)" class="p-2 rounded-lg bg-brand-inner hover:bg-slate-700 text-slate-300 hover:text-white transition cursor-pointer" title="Edit">
                                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                                </button>
                                                <button type="button" @click="deleteGalleryCase(c.id, c.title)" class="p-2 rounded-lg bg-rose-950/60 hover:bg-rose-900 border border-rose-800 text-rose-300 transition cursor-pointer" title="Delete">
                                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="filteredGalleryCases.length === 0">
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-slate-400">
                                            <i class="fa-regular fa-image text-3xl mb-2 text-slate-500 block"></i>
                                            No Before &amp; After cases found or match your search criteria.
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 9: WEBSITE VISITOR DAILY ANALYTICS -->
            <div x-show="activeTab === 'analytics'" x-cloak class="space-y-6">

                <!-- 1. Header & Date Filter Toolbar -->
                <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-4 sm:p-5 shadow-lg space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-10 h-10 rounded-xl bg-cyan-500/20 border border-cyan-500/40 flex items-center justify-center text-cyan-400 shadow-md">
                                    <i class="fa-solid fa-chart-line text-xl"></i>
                                </div>
                                <div>
                                    <h2 class="font-heading text-lg sm:text-xl font-bold text-white tracking-tight flex items-center gap-2">
                                        매일 방문자 분석 리포트
                                        <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-cyan-500/20 text-cyan-300 font-mono font-semibold border border-cyan-500/30">Live Analytics</span>
                                    </h2>
                                    <p class="text-xs text-brand-textMuted mt-0.5">David Hair 웹사이트의 일별 방문자 추이, 인기 페이지, 유입 경로, 기기 및 고객 행동 분석</p>
                                </div>
                            </div>
                        </div>

                        <!-- Date Range Presets -->
                        <div class="flex flex-wrap items-center gap-1.5 bg-brand-darkBg/90 p-1.5 rounded-xl border border-brand-border text-xs">
                            <button type="button" @click="setAnalyticsPeriod('today')" 
                                    :class="analyticsPeriod === 'today' ? 'bg-cyan-600 text-white font-bold shadow' : 'text-slate-400 hover:text-white'" 
                                    class="px-3 py-1.5 rounded-lg transition-all">오늘</button>
                            <button type="button" @click="setAnalyticsPeriod('yesterday')" 
                                    :class="analyticsPeriod === 'yesterday' ? 'bg-cyan-600 text-white font-bold shadow' : 'text-slate-400 hover:text-white'" 
                                    class="px-3 py-1.5 rounded-lg transition-all">어제</button>
                            <button type="button" @click="setAnalyticsPeriod('7days')" 
                                    :class="analyticsPeriod === '7days' ? 'bg-cyan-600 text-white font-bold shadow' : 'text-slate-400 hover:text-white'" 
                                    class="px-3 py-1.5 rounded-lg transition-all">최근 7일</button>
                            <button type="button" @click="setAnalyticsPeriod('14days')" 
                                    :class="analyticsPeriod === '14days' ? 'bg-cyan-600 text-white font-bold shadow' : 'text-slate-400 hover:text-white'" 
                                    class="px-3 py-1.5 rounded-lg transition-all">최근 14일</button>
                            <button type="button" @click="setAnalyticsPeriod('30days')" 
                                    :class="analyticsPeriod === '30days' ? 'bg-cyan-600 text-white font-bold shadow' : 'text-slate-400 hover:text-white'" 
                                    class="px-3 py-1.5 rounded-lg transition-all">최근 30일</button>
                            <button type="button" @click="setAnalyticsPeriod('this_month')" 
                                    :class="analyticsPeriod === 'this_month' ? 'bg-cyan-600 text-white font-bold shadow' : 'text-slate-400 hover:text-white'" 
                                    class="px-3 py-1.5 rounded-lg transition-all">이번 달</button>
                            <button type="button" @click="setAnalyticsPeriod('custom')" 
                                    :class="analyticsPeriod === 'custom' ? 'bg-cyan-600 text-white font-bold shadow' : 'text-slate-400 hover:text-white'" 
                                    class="px-3 py-1.5 rounded-lg transition-all">직접 설정</button>
                        </div>
                    </div>

                    <!-- Custom Date Picker & Filter Options -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-brand-border/60 text-xs">
                        <div class="flex flex-wrap items-center gap-3">
                            <!-- Custom Date Inputs (if custom is active) -->
                            <div x-show="analyticsPeriod === 'custom'" class="flex items-center gap-2">
                                <input type="date" x-model="analyticsStartDate" class="bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white text-xs outline-none">
                                <span class="text-slate-500">~</span>
                                <input type="date" x-model="analyticsEndDate" class="bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white text-xs outline-none">
                                <button type="button" @click="loadAnalytics('custom')" class="px-3 py-1.5 bg-cyan-700 hover:bg-cyan-600 text-white rounded-lg font-bold">조회</button>
                            </div>

                            <!-- Filter Toggles -->
                            <label class="flex items-center gap-2 cursor-pointer text-slate-300 hover:text-white select-none">
                                <input type="checkbox" x-model="analyticsExcludeAdmin" @change="loadAnalytics()" class="rounded border-slate-700 text-cyan-500 focus:ring-0">
                                <span>관리자 접속 제외</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-slate-300 hover:text-white select-none">
                                <input type="checkbox" x-model="analyticsExcludeBots" @change="loadAnalytics()" class="rounded border-slate-700 text-cyan-500 focus:ring-0">
                                <span>검색엔진/봇 제외</span>
                            </label>
                        </div>

                        <!-- Action Toolbar -->
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" @click="exportAnalyticsCsv()" class="px-3 py-1.5 bg-brand-darkBg hover:bg-slate-800 border border-brand-border rounded-lg text-slate-300 hover:text-white transition flex items-center gap-1.5" title="Export CSV">
                                <i class="fa-solid fa-file-csv text-emerald-400"></i>
                                <span>CSV 다운로드</span>
                            </button>
                            <button type="button" @click="syncApacheLogs()" :disabled="isSyncingLogs" class="px-3 py-1.5 bg-cyan-950/70 hover:bg-cyan-900 border border-cyan-800 text-cyan-300 rounded-lg transition flex items-center gap-1.5 disabled:opacity-50" title="Sync Server Logs">
                                <i class="fa-solid fa-arrows-rotate" :class="{ 'fa-spin': isSyncingLogs }"></i>
                                <span x-text="isSyncingLogs ? '동기화 중...' : '서버 로그 동기화'"></span>
                            </button>
                            <button type="button" @click="seedDemoAnalytics()" class="px-3 py-1.5 bg-amber-950/70 hover:bg-amber-900 border border-amber-800 text-amber-300 rounded-lg transition flex items-center gap-1.5" title="Generate Sample Visits for Testing">
                                <i class="fa-solid fa-wand-magic-sparkles text-amber-400"></i>
                                <span>샘플 데이터 채우기</span>
                            </button>
                            <button type="button" @click="confirmClearLogs()" class="px-2.5 py-1.5 bg-rose-950/60 hover:bg-rose-900 border border-rose-800 text-rose-300 rounded-lg transition" title="Clear Logs">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 2. KPI Summary Cards (5 Key Metrics) -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
                    <!-- KPI 1: Total Pageviews -->
                    <div class="bg-brand-cardBg border border-brand-border p-4 sm:p-5 rounded-2xl shadow-md relative overflow-hidden group hover:border-cyan-500/50 transition-colors">
                        <div class="flex items-center justify-between text-brand-textMuted text-xs font-bold uppercase tracking-wider mb-2">
                            <span>총 페이지뷰 (PV)</span>
                            <div class="w-7 h-7 rounded-lg bg-cyan-500/10 text-cyan-400 flex items-center justify-center">
                                <i class="fa-solid fa-eye"></i>
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight" x-text="analyticsKpi.total_pageviews.toLocaleString()">0</div>
                        <div class="mt-2 text-[11px] text-cyan-400 flex items-center gap-1.5 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                            <span>오늘 <span class="font-bold text-white" x-text="analyticsKpi.today_views"></span>회 조회</span>
                        </div>
                    </div>

                    <!-- KPI 2: Unique Visitors -->
                    <div class="bg-brand-cardBg border border-brand-border p-4 sm:p-5 rounded-2xl shadow-md relative overflow-hidden group hover:border-teal-500/50 transition-colors">
                        <div class="flex items-center justify-between text-brand-textMuted text-xs font-bold uppercase tracking-wider mb-2">
                            <span>순 방문자 수 (UV)</span>
                            <div class="w-7 h-7 rounded-lg bg-teal-500/10 text-teal-400 flex items-center justify-center">
                                <i class="fa-solid fa-users"></i>
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-teal-300 tracking-tight" x-text="analyticsKpi.unique_visitors.toLocaleString()">0</div>
                        <div class="mt-2 text-[11px] text-teal-400 flex items-center gap-1.5 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-pulse"></span>
                            <span>오늘 <span class="font-bold text-white" x-text="analyticsKpi.today_visitors"></span>명 방문</span>
                        </div>
                    </div>

                    <!-- KPI 3: Unique IPs -->
                    <div class="bg-brand-cardBg border border-brand-border p-4 sm:p-5 rounded-2xl shadow-md relative overflow-hidden group hover:border-indigo-500/50 transition-colors">
                        <div class="flex items-center justify-between text-brand-textMuted text-xs font-bold uppercase tracking-wider mb-2">
                            <span>고유 IP 수</span>
                            <div class="w-7 h-7 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center">
                                <i class="fa-solid fa-network-wired"></i>
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-indigo-300 tracking-tight" x-text="analyticsKpi.unique_ips.toLocaleString()">0</div>
                        <div class="mt-2 text-[11px] text-slate-400">
                            중복 없는 실제 접속 기기/망
                        </div>
                    </div>

                    <!-- KPI 4: New vs Returning -->
                    <div class="bg-brand-cardBg border border-brand-border p-4 sm:p-5 rounded-2xl shadow-md relative overflow-hidden group hover:border-amber-500/50 transition-colors">
                        <div class="flex items-center justify-between text-brand-textMuted text-xs font-bold uppercase tracking-wider mb-2">
                            <span>신규 vs 재방문</span>
                            <div class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center">
                                <i class="fa-solid fa-rotate-right"></i>
                            </div>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl sm:text-3xl font-extrabold text-amber-300" x-text="analyticsKpi.new_visitors">0</span>
                            <span class="text-xs text-slate-400">/ 재방문 <span class="text-amber-400 font-bold" x-text="analyticsKpi.returning_visitors">0</span></span>
                        </div>
                        <div class="mt-2 w-full bg-slate-800 rounded-full h-1.5 overflow-hidden flex">
                            <div class="bg-amber-400 h-full" :style="'width: ' + ((analyticsKpi.new_visitors / (analyticsKpi.unique_visitors || 1)) * 100) + '%'"></div>
                            <div class="bg-teal-400 h-full" :style="'width: ' + ((analyticsKpi.returning_visitors / (analyticsKpi.unique_visitors || 1)) * 100) + '%'"></div>
                        </div>
                    </div>

                    <!-- KPI 5: Avg Duration & Bounce Rate -->
                    <div class="bg-brand-cardBg border border-brand-border p-4 sm:p-5 rounded-2xl shadow-md relative overflow-hidden group hover:border-rose-500/50 transition-colors">
                        <div class="flex items-center justify-between text-brand-textMuted text-xs font-bold uppercase tracking-wider mb-2">
                            <span>평균 체류 시간</span>
                            <div class="w-7 h-7 rounded-lg bg-rose-500/10 text-rose-400 flex items-center justify-center">
                                <i class="fa-solid fa-stopwatch"></i>
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight" x-text="formatDuration(analyticsKpi.avg_duration_sec)">0초</div>
                        <div class="mt-2 text-[11px] text-slate-400">
                            이탈률: <span class="font-bold text-rose-300" x-text="analyticsKpi.bounce_rate + '%'">0%</span>
                        </div>
                    </div>
                </div>

                <!-- 3. Interactive Charts (Daily Trend & Hourly Breakdown) -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Daily Trend Chart (2 Cols) -->
                    <div class="lg:col-span-2 bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-lg space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-heading font-bold text-white text-base flex items-center gap-2">
                                    <i class="fa-solid fa-chart-area text-cyan-400"></i>
                                    일별 방문자 &amp; 페이지뷰 추이
                                </h3>
                                <span class="text-xs text-brand-textMuted">선택한 기간 동안 매일의 방문자 수(UV)와 페이지 조회수(PV) 비교</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs font-semibold">
                                <div class="flex items-center gap-1.5 text-cyan-400">
                                    <span class="w-3 h-3 rounded bg-cyan-500 inline-block"></span> 페이지뷰 (PV)
                                </div>
                                <div class="flex items-center gap-1.5 text-emerald-400">
                                    <span class="w-3 h-1 bg-emerald-400 inline-block"></span> 순방문자 (UV)
                                </div>
                            </div>
                        </div>
                        <div class="relative h-64 sm:h-72 w-full pt-2">
                            <canvas id="analyticsDailyChart"></canvas>
                        </div>
                    </div>

                    <!-- Hourly Traffic Distribution (1 Col) -->
                    <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-lg space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-heading font-bold text-white text-base flex items-center gap-2">
                                    <i class="fa-solid fa-clock text-amber-400"></i>
                                    시간대별 방문 패턴
                                </h3>
                                <span class="text-xs text-brand-textMuted">하루 중 가장 접속이 많은 시간대 (00시~23시)</span>
                            </div>
                        </div>
                        <div class="relative h-64 sm:h-72 w-full pt-2">
                            <canvas id="analyticsHourlyChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- 4. Device & Traffic Source Breakdown Charts -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Device Breakdown Doughnut -->
                    <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-4 sm:p-5 shadow-md space-y-3">
                        <h4 class="font-heading font-bold text-white text-sm flex items-center gap-2">
                            <i class="fa-solid fa-mobile-screen text-indigo-400"></i> 접속 기기 비율
                        </h4>
                        <div class="relative h-44 w-full flex items-center justify-center">
                            <canvas id="analyticsDeviceChart"></canvas>
                        </div>
                        <div class="space-y-1.5 pt-2 text-xs border-t border-brand-border/60">
                            <template x-for="d in analyticsDevices" :key="d.device">
                                <div class="flex items-center justify-between text-slate-300">
                                    <span class="capitalize flex items-center gap-1.5">
                                        <i :class="d.device === 'mobile' ? 'fa-solid fa-mobile-screen text-teal-400' : (d.device === 'tablet' ? 'fa-solid fa-tablet-screen-button text-purple-400' : 'fa-solid fa-laptop text-sky-400')"></i>
                                        <span x-text="d.device"></span>
                                    </span>
                                    <span class="font-bold font-mono text-white" x-text="d.count + '건'"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Traffic Referrers Doughnut/Bar -->
                    <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-4 sm:p-5 shadow-md space-y-3">
                        <h4 class="font-heading font-bold text-white text-sm flex items-center gap-2">
                            <i class="fa-solid fa-compass text-teal-400"></i> 유입 경로 (출처)
                        </h4>
                        <div class="relative h-44 w-full flex items-center justify-center">
                            <canvas id="analyticsReferrerChart"></canvas>
                        </div>
                        <div class="space-y-1.5 pt-2 text-xs border-t border-brand-border/60">
                            <template x-for="r in analyticsTopReferrers.slice(0, 4)" :key="r.source_name">
                                <div class="flex items-center justify-between text-slate-300">
                                    <span class="truncate max-w-[130px]" x-text="r.source_name"></span>
                                    <span class="font-bold font-mono text-white" x-text="r.count + '회'"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Top Operating Systems & Browsers -->
                    <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-4 sm:p-5 shadow-md space-y-3">
                        <h4 class="font-heading font-bold text-white text-sm flex items-center gap-2">
                            <i class="fa-solid fa-window-restore text-amber-400"></i> 브라우저 &amp; OS
                        </h4>
                        <div class="space-y-2 pt-1 text-xs">
                            <div class="font-bold text-slate-400 uppercase text-[10px]">인기 브라우저</div>
                            <template x-for="b in analyticsBrowsers.slice(0, 4)" :key="b.browser">
                                <div class="flex items-center justify-between text-slate-300 bg-brand-darkBg/50 p-1.5 rounded-lg">
                                    <span class="truncate" x-text="b.browser"></span>
                                    <span class="font-mono text-amber-300 font-bold" x-text="b.count"></span>
                                </div>
                            </template>
                            <div class="font-bold text-slate-400 uppercase text-[10px] pt-1">운영체제 (OS)</div>
                            <template x-for="o in analyticsOperatingSystems.slice(0, 3)" :key="o.os">
                                <div class="flex items-center justify-between text-slate-300 bg-brand-darkBg/50 p-1.5 rounded-lg">
                                    <span class="truncate" x-text="o.os"></span>
                                    <span class="font-mono text-sky-300 font-bold" x-text="o.count"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Top Countries & Cities -->
                    <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-4 sm:p-5 shadow-md space-y-3">
                        <h4 class="font-heading font-bold text-white text-sm flex items-center gap-2">
                            <i class="fa-solid fa-earth-oceania text-cyan-400"></i> 방문 지역 / 국가
                        </h4>
                        <div class="space-y-2 pt-1 text-xs">
                            <template x-for="loc in analyticsLocations.slice(0, 6)" :key="(loc.country + loc.city)">
                                <div class="flex items-center justify-between text-slate-300 bg-brand-darkBg/50 p-1.5 rounded-lg">
                                    <div class="flex items-center gap-1.5 truncate">
                                        <span x-text="getCountryFlag(loc.country_code)"></span>
                                        <span class="truncate font-medium text-white" x-text="(loc.city ? loc.city + ', ' : '') + loc.country"></span>
                                    </div>
                                    <span class="font-mono text-cyan-300 font-bold" x-text="loc.count + '회'"></span>
                                </div>
                            </template>
                            <template x-if="analyticsLocations.length === 0">
                                <div class="text-center text-slate-500 py-4 text-xs">방문 지역 데이터가 없습니다.</div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- 5. Top Visited Pages & Conversions Table -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Top Pages Ranking (2 Cols) -->
                    <div class="lg:col-span-2 bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-lg space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-heading font-bold text-white text-base flex items-center gap-2">
                                    <i class="fa-solid fa-fire text-rose-400"></i>
                                    가장 많이 방문한 페이지 순위
                                </h3>
                                <span class="text-xs text-brand-textMuted">고객들이 어떤 콘텐츠에 가장 큰 관심을 보였는지 확인하세요</span>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-brand-border text-brand-textMuted uppercase text-[10px] tracking-wider">
                                        <th class="pb-2.5 px-3">순위</th>
                                        <th class="pb-2.5 px-3">페이지 제목 &amp; URL</th>
                                        <th class="pb-2.5 px-3 text-right">조회수 (PV)</th>
                                        <th class="pb-2.5 px-3 text-right">순방문자 (UV)</th>
                                        <th class="pb-2.5 px-3 text-right">평균 체류</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand-border/40">
                                    <template x-for="(p, idx) in analyticsTopPages" :key="p.page_url">
                                        <tr class="hover:bg-brand-inner/40 transition">
                                            <td class="py-2.5 px-3 font-mono font-bold">
                                                <span :class="idx === 0 ? 'text-amber-400 font-black' : (idx === 1 ? 'text-slate-300 font-black' : (idx === 2 ? 'text-amber-600 font-black' : 'text-slate-500'))" x-text="idx + 1"></span>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <div class="font-bold text-white hover:text-cyan-400 transition cursor-pointer" x-text="p.page_title || p.page_url"></div>
                                                <div class="text-[11px] font-mono text-cyan-400/80 truncate max-w-sm mt-0.5" x-text="p.page_url"></div>
                                            </td>
                                            <td class="py-2.5 px-3 text-right font-mono font-bold text-white" x-text="Number(p.views).toLocaleString()"></td>
                                            <td class="py-2.5 px-3 text-right font-mono text-teal-300 font-semibold" x-text="Number(p.unique_visitors).toLocaleString()"></td>
                                            <td class="py-2.5 px-3 text-right font-mono text-slate-400" x-text="formatDuration(p.avg_duration)"></td>
                                        </tr>
                                    </template>
                                    <template x-if="analyticsTopPages.length === 0">
                                        <tr>
                                            <td colspan="5" class="py-8 text-center text-slate-500">조회된 페이지 데이터가 없습니다.</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Customer Conversion Actions & Events (1 Col) -->
                    <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-5 shadow-lg space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-heading font-bold text-white text-base flex items-center gap-2">
                                    <i class="fa-solid fa-bullseye text-emerald-400"></i>
                                    주요 고객 전환 행동
                                </h3>
                                <span class="text-xs text-brand-textMuted">전화, 상담, 견적 계산 등 행동 지표</span>
                            </div>
                        </div>

                        <div class="space-y-3 pt-1 text-xs">
                            <template x-for="ev in analyticsEvents" :key="ev.event_type">
                                <div class="bg-brand-darkBg/70 border border-brand-border p-3.5 rounded-xl flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0">
                                            <i :class="ev.event_type === 'booking_click' ? 'fa-solid fa-calendar-check' : (ev.event_type === 'quote_calc' ? 'fa-solid fa-calculator' : (ev.event_type === 'whatsapp_click' ? 'fa-brands fa-whatsapp' : 'fa-solid fa-phone'))"></i>
                                        </div>
                                        <div>
                                            <div class="font-bold text-white" x-text="formatEventName(ev.event_type)"></div>
                                            <div class="text-[10px] text-brand-textMuted font-mono" x-text="ev.event_type"></div>
                                        </div>
                                    </div>
                                    <span class="text-base font-extrabold font-mono text-emerald-300" x-text="ev.count + '회'"></span>
                                </div>
                            </template>
                            <template x-if="analyticsEvents.length === 0">
                                <div class="py-10 text-center text-slate-500 text-xs">
                                    <i class="fa-regular fa-bell text-2xl mb-2 text-slate-600 block"></i>
                                    아직 기록된 특정 전환 이벤트가 없습니다.<br>
                                    (견적 계산, 상담 버튼 클릭 시 자동 집계됩니다)
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- 6. Real-time Detailed Visitor Log Table -->
                <div class="bg-brand-cardBg border border-brand-border rounded-2xl shadow-lg p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-brand-border">
                        <div>
                            <h3 class="font-heading font-bold text-white text-base sm:text-lg flex items-center gap-2">
                                <i class="fa-solid fa-list-check text-cyan-400"></i>
                                실시간 방문자 상세 접속 로그
                                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-800 text-slate-300 font-mono font-normal" x-text="'총 ' + analyticsLogTotal.toLocaleString() + '건'"></span>
                            </h3>
                            <span class="text-xs text-brand-textMuted">접속 시각, IP, 방문 지역, 사용 기기, 방문 페이지 및 유입 경로 실시간 확인</span>
                        </div>

                        <!-- Table Search & Filter Controls -->
                        <div class="flex flex-wrap items-center gap-2">
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                <input type="text" x-model="analyticsLogSearch" @input.debounce.300ms="loadAnalyticsLogs(1)" placeholder="IP, 페이지, 국가 검색..." class="bg-brand-darkBg border border-brand-border rounded-lg pl-8 pr-3 py-1.5 text-xs text-white outline-none focus:border-cyan-500 w-48 sm:w-56">
                            </div>
                            <select x-model="analyticsLogDeviceFilter" @change="loadAnalyticsLogs(1)" class="bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-xs text-slate-300 outline-none">
                                <option value="all">모든 기기</option>
                                <option value="mobile">모바일</option>
                                <option value="desktop">데스크톱</option>
                                <option value="tablet">태블릿</option>
                            </select>
                            <button type="button" @click="loadAnalyticsLogs(1)" class="p-2 bg-brand-inner hover:bg-slate-700 rounded-lg text-slate-300 hover:text-white transition" title="Refresh Logs">
                                <i class="fa-solid fa-arrows-rotate text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Logs Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-brand-border text-brand-textMuted uppercase text-[10px] tracking-wider">
                                    <th class="py-2 px-3">접속 일시</th>
                                    <th class="py-2 px-3">방문자 / IP &amp; 지역</th>
                                    <th class="py-2 px-3">기기 / 브라우저</th>
                                    <th class="py-2 px-3">방문 페이지</th>
                                    <th class="py-2 px-3">유입 경로 (Referrer)</th>
                                    <th class="py-2 px-3 text-right">이벤트 / 체류</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border/40">
                                <template x-for="log in analyticsLogs" :key="log.id">
                                    <tr class="hover:bg-brand-inner/30 transition">
                                        <!-- Time -->
                                        <td class="py-3 px-3 whitespace-nowrap">
                                            <div class="text-white font-mono font-semibold" x-text="log.created_at.substring(5, 16)"></div>
                                            <div class="text-[10px] text-slate-500" x-text="timeAgo(log.created_at)"></div>
                                        </td>

                                        <!-- IP & Location -->
                                        <td class="py-3 px-3">
                                            <div class="flex items-center gap-1.5 font-mono text-slate-200">
                                                <span x-text="getCountryFlag(log.country_code)"></span>
                                                <span class="font-semibold" x-text="maskIp(log.ip_address)"></span>
                                            </div>
                                            <div class="text-[11px] text-cyan-400/90 truncate max-w-[180px]" x-text="(log.city ? log.city + ', ' : '') + log.country"></div>
                                        </td>

                                        <!-- Device / Browser -->
                                        <td class="py-3 px-3 whitespace-nowrap">
                                            <div class="flex items-center gap-1.5 text-slate-200">
                                                <i :class="log.device_type === 'mobile' ? 'fa-solid fa-mobile-screen text-teal-400' : (log.device_type === 'tablet' ? 'fa-solid fa-tablet-screen-button text-purple-400' : 'fa-solid fa-laptop text-sky-400')"></i>
                                                <span class="font-medium" x-text="log.os || 'Unknown OS'"></span>
                                            </div>
                                            <div class="text-[11px] text-slate-400" x-text="log.browser || 'Browser'"></div>
                                        </td>

                                        <!-- Page -->
                                        <td class="py-3 px-3 max-w-xs">
                                            <div class="text-white font-medium truncate" x-text="log.page_title || log.page_url"></div>
                                            <a :href="log.page_url" target="_blank" class="text-[11px] font-mono text-cyan-400 hover:underline flex items-center gap-1 truncate">
                                                <span x-text="log.page_url"></span>
                                                <i class="fa-solid fa-external-link text-[9px] shrink-0"></i>
                                            </a>
                                        </td>

                                        <!-- Referrer -->
                                        <td class="py-3 px-3 max-w-[200px]">
                                            <template x-if="log.referrer && log.referrer !== '-'">
                                                <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-slate-800 text-slate-300 border border-slate-700 truncate inline-block max-w-full" x-text="log.referrer_domain || log.referrer" :title="log.referrer"></span>
                                            </template>
                                            <template x-if="!log.referrer || log.referrer === '-'">
                                                <span class="text-slate-500 text-[11px]">Direct / 북마크</span>
                                            </template>
                                        </td>

                                        <!-- Event & Duration -->
                                        <td class="py-3 px-3 text-right whitespace-nowrap">
                                            <span :class="log.event_type === 'pageview' ? 'bg-cyan-500/10 text-cyan-300 border-cyan-500/30' : 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40'" class="px-2 py-0.5 rounded text-[10px] font-bold border uppercase inline-block" x-text="log.event_type"></span>
                                            <div class="text-[10px] font-mono text-slate-400 mt-1" x-text="formatDuration(log.duration_sec)"></div>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="analyticsLogs.length === 0">
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-slate-500">
                                            <i class="fa-solid fa-inbox text-3xl mb-2 text-slate-600 block"></i>
                                            표시할 방문자 로그가 없습니다.
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="flex items-center justify-between pt-3 border-t border-brand-border/60 text-xs">
                        <div class="text-slate-400">
                            페이지 <span class="font-bold text-white" x-text="analyticsLogPage"></span> / <span x-text="analyticsLogTotalPages || 1"></span> (총 <span x-text="analyticsLogTotal"></span>건)
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="loadAnalyticsLogs(analyticsLogPage - 1)" :disabled="analyticsLogPage <= 1" class="px-3 py-1.5 rounded-lg bg-brand-darkBg border border-brand-border text-slate-300 hover:text-white disabled:opacity-30 disabled:cursor-not-allowed">
                                <i class="fa-solid fa-chevron-left text-xs"></i> 이전
                            </button>
                            <button type="button" @click="loadAnalyticsLogs(analyticsLogPage + 1)" :disabled="analyticsLogPage >= analyticsLogTotalPages" class="px-3 py-1.5 rounded-lg bg-brand-darkBg border border-brand-border text-slate-300 hover:text-white disabled:opacity-30 disabled:cursor-not-allowed">
                                다음 <i class="fa-solid fa-chevron-right text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TAB 10: BUYER'S & STYLIST'S GUIDE (Men's Toupees & Women's Toppers) -->
            <div x-show="activeTab === 'cap_guide'" x-cloak class="space-y-4">
                <!-- Header & Summary Bar -->
                <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-lg">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-500/40">Buyer's &amp; Stylist's Guide</span>
                            <a href="/comparison.html" target="_blank" class="text-[11px] text-brand-tealLight hover:underline flex items-center gap-1 font-semibold">
                                <span>/comparison.html 미리보기</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                            </a>
                        </div>
                        <h2 class="font-heading text-lg sm:text-xl font-extrabold text-white">Men's Toupees &amp; Women's Toppers Guide Manager</h2>
                        <p class="text-xs text-brand-textMuted">캡 디자인별 사진, 별점(Realism / Breathability), 수명, 연간 비용, 장단점, 추천 대상을 MySQL에서 실시간으로 추가/수정/숨김/삭제합니다.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <div class="px-3 py-2 rounded-xl bg-brand-inner border border-brand-border text-center min-w-[76px]">
                            <div class="text-[10px] text-brand-textMuted font-bold uppercase">Men's</div>
                            <div class="text-base font-extrabold text-sky-400" x-text="capGuideItems.filter(i => i.category === 'men').length"></div>
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-brand-inner border border-brand-border text-center min-w-[76px]">
                            <div class="text-[10px] text-brand-textMuted font-bold uppercase">Women's</div>
                            <div class="text-base font-extrabold text-pink-400" x-text="capGuideItems.filter(i => i.category === 'women').length"></div>
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-brand-inner border border-brand-border text-center min-w-[76px]">
                            <div class="text-[10px] text-brand-textMuted font-bold uppercase">Visible</div>
                            <div class="text-base font-extrabold text-emerald-400" x-text="capGuideItems.filter(i => i.is_visible == 1).length"></div>
                        </div>
                        <button type="button" @click="openCapGuideModal('add')" class="bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold px-4 py-3 rounded-xl shadow-md transition-all flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Cap Design</span>
                        </button>
                    </div>
                </div>

                <!-- Filter & Search Bar -->
                <div class="w-full max-w-full overflow-hidden bg-brand-cardBg border border-brand-border p-3 rounded-xl grid grid-cols-1 md:grid-cols-12 gap-2.5 items-center">
                    <div class="md:col-span-5 flex items-center gap-1.5 bg-brand-inner p-1 rounded-xl border border-brand-border text-xs font-bold">
                        <button type="button" @click="capGuideCategoryFilter = 'all'"
                                :class="capGuideCategoryFilter === 'all' ? 'bg-indigo-600 text-white shadow' : 'text-slate-400 hover:text-white'"
                                class="flex-1 py-1.5 px-2 rounded-lg transition-all cursor-pointer">
                            All (<span x-text="capGuideItems.length"></span>)
                        </button>
                        <button type="button" @click="capGuideCategoryFilter = 'men'"
                                :class="capGuideCategoryFilter === 'men' ? 'bg-sky-600 text-white shadow' : 'text-slate-400 hover:text-white'"
                                class="flex-1 py-1.5 px-2 rounded-lg transition-all cursor-pointer">
                            Men's (<span x-text="capGuideItems.filter(i => i.category === 'men').length"></span>)
                        </button>
                        <button type="button" @click="capGuideCategoryFilter = 'women'"
                                :class="capGuideCategoryFilter === 'women' ? 'bg-pink-600 text-white shadow' : 'text-slate-400 hover:text-white'"
                                class="flex-1 py-1.5 px-2 rounded-lg transition-all cursor-pointer">
                            Women's (<span x-text="capGuideItems.filter(i => i.category === 'women').length"></span>)
                        </button>
                    </div>
                    <div class="md:col-span-7 relative min-w-0">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" x-model="capGuideSearch" placeholder="Search cap name, material, advantages, lifespan..." class="w-full min-w-0 bg-brand-inner border border-brand-border rounded-lg pl-8 pr-3 py-2 text-xs text-white outline-none focus:border-indigo-400">
                    </div>
                </div>

                <!-- Mobile Card View (< md: Galaxy S24 Ultra friendly) -->
                <div class="md:hidden space-y-3">
                    <template x-if="filteredCapGuideItems.length === 0">
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-8 text-center text-slate-400 text-xs">
                            No cap guide items match your filter.
                        </div>
                    </template>
                    <template x-for="cg in filteredCapGuideItems" :key="'mob-cg-' + cg.id">
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-3.5 shadow-lg space-y-3"
                             :class="{ 'opacity-60 border-slate-700': cg.is_visible != 1 }">
                            <div class="flex items-start gap-3">
                                <div class="w-20 h-20 rounded-xl overflow-hidden border border-brand-border bg-brand-inner shrink-0 cursor-pointer"
                                     @click="if(cg.image_url){ lightboxSrc = cg.image_url; lightboxTitle = cg.title; lightboxOpen = true; }">
                                    <template x-if="cg.image_url">
                                        <img :src="cg.image_url" :alt="cg.title" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!cg.image_url">
                                        <div class="w-full h-full flex items-center justify-center text-slate-500 text-lg"><i class="fa-solid fa-image"></i></div>
                                    </template>
                                </div>
                                <div class="flex-1 min-w-0 space-y-1">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase"
                                              :class="cg.category === 'women' ? 'bg-pink-500/20 text-pink-300 border border-pink-500/40' : 'bg-sky-500/20 text-sky-300 border border-sky-500/40'"
                                              x-text="cg.category === 'women' ? 'Women' : 'Men'"></span>
                                        <span class="text-[10px] font-mono text-slate-400">#<span x-text="cg.sort_order"></span></span>
                                        <template x-if="cg.is_visible != 1">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-950/80 border border-amber-700 text-amber-300">Hidden</span>
                                        </template>
                                    </div>
                                    <div class="font-bold text-white text-sm leading-snug" x-text="cg.title"></div>
                                    <div class="text-[11px] text-brand-textMuted" x-text="cg.subtitle"></div>
                                    <div class="flex flex-wrap gap-2 text-[10px] pt-0.5">
                                        <span class="text-amber-400 font-semibold" x-text="'Realism ' + '★'.repeat(cg.realism) + '☆'.repeat(5 - cg.realism)"></span>
                                        <span class="text-emerald-400 font-semibold" x-text="'Air ' + '★'.repeat(cg.breathability) + '☆'.repeat(5 - cg.breathability)"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-[11px] bg-brand-inner/60 p-2 rounded-xl border border-brand-border/60">
                                <div><span class="text-brand-textMuted block text-[10px]">Lifespan</span><span class="font-bold text-white" x-text="cg.lifespan || '-'"></span></div>
                                <div><span class="text-brand-textMuted block text-[10px]">Annual Cost</span><span class="font-bold text-white" x-text="cg.annual_cost + (cg.annual_cost_sub ? ' ' + cg.annual_cost_sub : '')"></span></div>
                            </div>
                            <!-- Real Hairstyle Photos Strip (Mobile) -->
                            <template x-if="cg.style_photos && cg.style_photos.length > 0">
                                <div class="space-y-1.5">
                                    <div class="text-[10px] font-bold text-teal-300 flex items-center gap-1">
                                        <i class="fa-solid fa-images"></i>
                                        <span>실제 헤어스타일 사진 (<span x-text="cg.style_photos.length"></span>장)</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-0.5">
                                        <template x-for="(spUrl, spIdx) in cg.style_photos" :key="'mob-sp-' + cg.id + '-' + spIdx">
                                            <img :src="spUrl" @click="lightboxSrc = spUrl; lightboxTitle = cg.title + ' — Hairstyle #' + (spIdx + 1); lightboxOpen = true;"
                                                 class="w-12 h-12 rounded-lg object-cover border border-teal-500/40 shrink-0 cursor-pointer">
                                        </template>
                                    </div>
                                </div>
                            </template>
                            <div class="pt-2 border-t border-brand-border/60 flex items-center justify-end gap-1.5">
                                <button type="button" @click="toggleCapGuideVisibility(cg)"
                                        :class="cg.is_visible == 1 ? 'bg-emerald-950/80 border-emerald-500/70 text-emerald-300' : 'bg-slate-800 border-slate-600 text-slate-400'"
                                        class="h-8 px-2.5 rounded-lg border text-[11px] font-bold flex items-center gap-1">
                                    <i class="fa-solid" :class="cg.is_visible == 1 ? 'fa-eye' : 'fa-eye-slash'"></i>
                                    <span x-text="cg.is_visible == 1 ? '노출' : '숨김'"></span>
                                </button>
                                <button type="button" @click="openCapGuideModal('edit', cg)" class="h-8 px-3 rounded-lg bg-indigo-950 border border-indigo-600 text-indigo-200 text-[11px] font-bold flex items-center gap-1">
                                    <i class="fa-solid fa-pen"></i> 수정
                                </button>
                                <button type="button" @click="copyCapGuideItem(cg)" class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-600 text-slate-200 flex items-center justify-center" title="Copy">
                                    <i class="fa-solid fa-copy text-xs"></i>
                                </button>
                                <button type="button" @click="deleteCapGuideItem(cg)" class="w-8 h-8 rounded-lg bg-rose-950/80 border border-rose-800 text-rose-300 flex items-center justify-center" title="Delete">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Desktop Compact Table (md+) -->
                <div class="hidden md:block bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                    <div class="dh-visible-scroll overflow-auto max-h-[70vh]">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead class="bg-brand-inner text-brand-textMuted uppercase font-bold text-[10px] border-b border-brand-border sticky top-0 z-20 shadow-sm">
                                <tr>
                                    <th class="py-2.5 px-2.5 w-12 text-center">Order</th>
                                    <th class="py-2.5 px-2.5 w-20">Photo</th>
                                    <th class="py-2.5 px-2.5">Cap Design &amp; Category</th>
                                    <th class="py-2.5 px-2.5 whitespace-nowrap">Ratings</th>
                                    <th class="py-2.5 px-2.5 whitespace-nowrap">Lifespan / Cost</th>
                                    <th class="py-2.5 px-2.5">Summary (Pros / Cons / Best For)</th>
                                    <th class="py-2.5 px-2.5 text-right whitespace-nowrap">노출 | 관리</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border/60">
                                <template x-if="filteredCapGuideItems.length === 0">
                                    <tr>
                                        <td colspan="7" class="py-10 text-center text-slate-400 text-xs">No cap guide items found. Click "Add Cap Design" to create one.</td>
                                    </tr>
                                </template>
                                <template x-for="cg in filteredCapGuideItems" :key="'cg-row-' + cg.id">
                                    <tr class="hover:bg-brand-inner/50 transition-colors" :class="{ 'opacity-60': cg.is_visible != 1 }">
                                        <td class="py-2.5 px-2.5 text-center font-mono font-bold text-slate-400 align-top" x-text="cg.sort_order"></td>
                                        <td class="py-2.5 px-2.5 align-top">
                                            <div class="w-16 h-16 rounded-xl overflow-hidden border border-brand-border bg-brand-inner cursor-pointer hover:border-indigo-400 transition-colors"
                                                 @click="if(cg.image_url){ lightboxSrc = cg.image_url; lightboxTitle = cg.title; lightboxOpen = true; }">
                                                <template x-if="cg.image_url">
                                                    <img :src="cg.image_url" :alt="cg.title" class="w-full h-full object-cover">
                                                </template>
                                                <template x-if="!cg.image_url">
                                                    <div class="w-full h-full flex items-center justify-center text-slate-500"><i class="fa-solid fa-image"></i></div>
                                                </template>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-2.5 align-top max-w-[200px]">
                                            <div class="flex items-center gap-1.5 flex-wrap mb-1">
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase border"
                                                      :class="cg.category === 'women' ? 'bg-pink-500/20 text-pink-300 border-pink-500/40' : 'bg-sky-500/20 text-sky-300 border-sky-500/40'"
                                                      x-text="cg.category === 'women' ? 'Women Topper' : 'Men Toupee'"></span>
                                                <template x-if="cg.is_visible != 1">
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-950/80 border border-amber-700 text-amber-300">Hidden</span>
                                                </template>
                                            </div>
                                            <div class="font-bold text-white text-xs leading-snug" x-text="cg.title"></div>
                                            <div class="text-[10px] text-brand-textMuted mt-0.5" x-text="cg.subtitle"></div>
                                            <template x-if="cg.style_photos && cg.style_photos.length > 0">
                                                <div class="mt-2 space-y-1">
                                                    <div class="text-[9px] font-bold text-teal-300 flex items-center gap-1">
                                                        <i class="fa-solid fa-images"></i>
                                                        <span>실제 스타일 <span x-text="cg.style_photos.length"></span>장</span>
                                                    </div>
                                                    <div class="flex flex-wrap gap-1">
                                                        <template x-for="(spUrl, spIdx) in cg.style_photos.slice(0, 4)" :key="'desk-sp-' + cg.id + '-' + spIdx">
                                                            <img :src="spUrl" @click="lightboxSrc = spUrl; lightboxTitle = cg.title + ' — Hairstyle #' + (spIdx + 1); lightboxOpen = true;"
                                                                 class="w-9 h-9 rounded-md object-cover border border-teal-500/40 hover:border-teal-300 cursor-pointer transition-transform hover:scale-105">
                                                        </template>
                                                        <template x-if="cg.style_photos.length > 4">
                                                            <button type="button" @click="openCapGuideModal('edit', cg)"
                                                                    class="w-9 h-9 rounded-md bg-teal-950/90 border border-teal-500/40 text-[10px] font-extrabold text-teal-300 flex items-center justify-center cursor-pointer"
                                                                    x-text="'+' + (cg.style_photos.length - 4)"></button>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </td>
                                        <td class="py-2.5 px-2.5 align-top whitespace-nowrap text-[11px] space-y-1">
                                            <div>
                                                <span class="text-[10px] text-brand-textMuted mr-1" x-text="cg.category === 'women' ? 'Part:' : 'Real:'"></span>
                                                <span class="text-amber-400 font-bold" x-text="'★'.repeat(cg.realism) + '☆'.repeat(5 - cg.realism)"></span>
                                            </div>
                                            <div>
                                                <span class="text-[10px] text-brand-textMuted mr-1" x-text="cg.category === 'women' ? 'Comf:' : 'Air:'"></span>
                                                <span class="text-emerald-400 font-bold" x-text="'★'.repeat(cg.breathability) + '☆'.repeat(5 - cg.breathability)"></span>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-2.5 align-top whitespace-nowrap text-[11px] space-y-1">
                                            <div class="font-bold"
                                                 :class="cg.lifespan_tone === 'rose' ? 'text-rose-400' : (cg.lifespan_tone === 'amber' ? 'text-amber-400' : (cg.lifespan_tone === 'emerald' ? 'text-emerald-400' : 'text-slate-200'))"
                                                 x-text="cg.lifespan || '-'"></div>
                                            <div class="text-[10px] text-slate-300">
                                                <span class="font-semibold" x-text="cg.annual_cost || '-'"></span>
                                                <span class="block text-brand-textMuted" x-show="cg.annual_cost_sub" x-text="cg.annual_cost_sub"></span>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-2.5 align-top max-w-[300px] space-y-1 text-[11px]">
                                            <div class="line-clamp-1 text-emerald-300/90" :title="cg.advantages"><strong class="text-emerald-400">+</strong> <span x-text="cg.advantages"></span></div>
                                            <div class="line-clamp-1 text-rose-300/80" :title="cg.drawbacks"><strong class="text-rose-400">−</strong> <span x-text="cg.drawbacks"></span></div>
                                            <div class="line-clamp-1 text-slate-300" :title="cg.best_suited"><strong class="text-indigo-400">★</strong> <span x-text="cg.best_suited"></span></div>
                                        </td>
                                        <td class="py-2.5 px-2.5 text-right whitespace-nowrap align-top">
                                            <div class="inline-flex items-center justify-end gap-1">
                                                <button type="button" @click="toggleCapGuideVisibility(cg)"
                                                        :class="cg.is_visible == 1 ? 'bg-emerald-950/80 hover:bg-emerald-900 border-emerald-500/70 text-emerald-300' : 'bg-slate-800/90 hover:bg-slate-700 border-slate-600 text-slate-400'"
                                                        class="w-7 h-7 rounded-lg border text-[11px] inline-flex items-center justify-center transition-all cursor-pointer"
                                                        :title="cg.is_visible == 1 ? '노출 중 (클릭 시 숨김)' : '숨김 상태 (클릭 시 노출)'">
                                                    <i class="fa-solid text-[11px]" :class="cg.is_visible == 1 ? 'fa-eye text-emerald-400' : 'fa-eye-slash text-slate-400'"></i>
                                                </button>
                                                <button type="button" @click="openCapGuideModal('edit', cg)"
                                                        class="w-7 h-7 rounded-lg bg-indigo-950 hover:bg-indigo-900 text-indigo-300 border border-indigo-700 text-[11px] inline-flex items-center justify-center cursor-pointer" title="수정">
                                                    <i class="fa-solid fa-pen text-[11px]"></i>
                                                </button>
                                                <button type="button" @click="copyCapGuideItem(cg)"
                                                        class="w-7 h-7 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-600 text-[11px] inline-flex items-center justify-center cursor-pointer" title="복사">
                                                    <i class="fa-solid fa-copy text-[11px]"></i>
                                                </button>
                                                <button type="button" @click="deleteCapGuideItem(cg)"
                                                        class="w-7 h-7 rounded-lg bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-[11px] inline-flex items-center justify-center cursor-pointer" title="삭제">
                                                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 11: HERO VIDEO CAROUSEL MANAGER (Main Page Hero Videos & Descriptions) -->
            <div x-show="activeTab === 'hero_videos'" x-cloak class="space-y-4">
                <!-- Header & Summary Bar -->
                <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-lg">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/40">Hero Carousel</span>
                            <a href="/" target="_blank" class="text-[11px] text-brand-tealLight hover:underline flex items-center gap-1 font-semibold">
                                <span>메인 페이지 Hero 미리보기</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                            </a>
                        </div>
                        <h2 class="font-heading text-lg sm:text-xl font-extrabold text-white">Hero Video Carousel &amp; Captions Manager</h2>
                        <p class="text-xs text-brand-textMuted">메인 페이지 Hero 동영상 캐러셀의 영상 파일/URL, 상단 라벨, 하단 제목·설명, 재생 순서를 MySQL에서 관리합니다. (최대 32MB MP4/WEBM/MOV 직접 업로드 지원)</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <div class="px-3 py-2 rounded-xl bg-brand-inner border border-brand-border text-center min-w-[76px]">
                            <div class="text-[10px] text-brand-textMuted font-bold uppercase">Total</div>
                            <div class="text-base font-extrabold text-white" x-text="heroVideos.length"></div>
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-brand-inner border border-brand-border text-center min-w-[76px]">
                            <div class="text-[10px] text-brand-textMuted font-bold uppercase">Visible</div>
                            <div class="text-base font-extrabold text-emerald-400" x-text="heroVideos.filter(v => v.is_visible == 1).length"></div>
                        </div>
                        <button type="button" @click="openHeroVideoModal('add')" class="bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold px-4 py-3 rounded-xl shadow-md transition-all flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Hero Video</span>
                        </button>
                    </div>
                </div>

                <!-- Mobile Card View (< md) -->
                <div class="md:hidden space-y-3">
                    <template x-if="heroVideos.length === 0">
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-8 text-center text-slate-400 text-xs">
                            등록된 Hero 동영상이 없습니다.
                        </div>
                    </template>
                    <template x-for="hv in heroVideos" :key="'mob-hv-' + hv.id">
                        <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-3.5 shadow-lg space-y-3"
                             :class="{ 'opacity-60 border-slate-700': hv.is_visible != 1 }">
                            <div class="flex items-start gap-3">
                                <div class="w-24 h-24 rounded-xl overflow-hidden border border-brand-border bg-black shrink-0 relative">
                                    <video :src="hv.video_url" :poster="hv.poster_url || '/images/TransMan.webp'" muted playsinline preload="metadata" class="w-full h-full object-cover"></video>
                                    <span class="absolute top-1 left-1 bg-black/75 text-white text-[9px] font-mono px-1.5 py-0.5 rounded">#<span x-text="hv.sort_order"></span></span>
                                </div>
                                <div class="flex-1 min-w-0 space-y-1">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/40" x-text="hv.title"></span>
                                        <template x-if="hv.is_visible != 1">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-950/80 border border-amber-700 text-amber-300">Hidden</span>
                                        </template>
                                    </div>
                                    <div class="font-bold text-white text-xs leading-snug" x-text="hv.caption_title || hv.title"></div>
                                    <div class="text-[11px] text-slate-300 line-clamp-2" x-text="hv.caption_desc || '-'"></div>
                                    <div class="text-[10px] font-mono text-slate-500 truncate" x-text="hv.video_url"></div>
                                </div>
                            </div>
                            <div class="pt-2 border-t border-brand-border/60 flex items-center justify-end gap-1.5">
                                <button type="button" @click="toggleHeroVideoVisibility(hv)"
                                        :class="hv.is_visible == 1 ? 'bg-emerald-950/80 border-emerald-500/70 text-emerald-300' : 'bg-slate-800 border-slate-600 text-slate-400'"
                                        class="h-8 px-2.5 rounded-lg border text-[11px] font-bold flex items-center gap-1">
                                    <i class="fa-solid" :class="hv.is_visible == 1 ? 'fa-eye' : 'fa-eye-slash'"></i>
                                    <span x-text="hv.is_visible == 1 ? '노출' : '숨김'"></span>
                                </button>
                                <button type="button" @click="openHeroVideoModal('edit', hv)" class="h-8 px-3 rounded-lg bg-rose-950 border border-rose-600 text-rose-200 text-[11px] font-bold flex items-center gap-1">
                                    <i class="fa-solid fa-pen"></i> 수정
                                </button>
                                <button type="button" @click="copyHeroVideoItem(hv)" class="w-8 h-8 rounded-lg bg-slate-800 border border-slate-600 text-slate-200 flex items-center justify-center" title="Copy">
                                    <i class="fa-solid fa-copy text-xs"></i>
                                </button>
                                <button type="button" @click="deleteHeroVideoItem(hv)" class="w-8 h-8 rounded-lg bg-rose-950/80 border border-rose-800 text-rose-300 flex items-center justify-center" title="Delete">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Desktop Table (md+) -->
                <div class="hidden md:block bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-xl">
                    <div class="dh-visible-scroll overflow-auto max-h-[70vh]">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead class="bg-brand-inner text-brand-textMuted uppercase font-bold text-[10px] border-b border-brand-border sticky top-0 z-20 shadow-sm">
                                <tr>
                                    <th class="py-2.5 px-2.5 w-14 text-center">Order</th>
                                    <th class="py-2.5 px-2.5 w-44">Video Preview</th>
                                    <th class="py-2.5 px-2.5">Top Badge &amp; Video Path</th>
                                    <th class="py-2.5 px-2.5">Bottom Caption &amp; Description</th>
                                    <th class="py-2.5 px-2.5 text-right whitespace-nowrap">노출 | 관리</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border/60">
                                <template x-if="heroVideos.length === 0">
                                    <tr>
                                        <td colspan="5" class="py-10 text-center text-slate-400 text-xs">등록된 Hero 동영상이 없습니다. "Add Hero Video" 버튼을 눌러 추가하세요.</td>
                                    </tr>
                                </template>
                                <template x-for="hv in heroVideos" :key="'hv-row-' + hv.id">
                                    <tr class="hover:bg-brand-inner/50 transition-colors" :class="{ 'opacity-60': hv.is_visible != 1 }">
                                        <td class="py-2.5 px-2.5 text-center font-mono font-bold text-slate-400 align-top" x-text="hv.sort_order"></td>
                                        <td class="py-2.5 px-2.5 align-top">
                                            <div class="w-36 h-24 rounded-xl overflow-hidden border border-brand-border bg-black">
                                                <video :src="hv.video_url" :poster="hv.poster_url || '/images/TransMan.webp'" muted playsinline controls preload="metadata" class="w-full h-full object-cover"></video>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-2.5 align-top max-w-[230px] space-y-1">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-500/20 text-teal-300 border border-teal-500/40" x-text="hv.title"></span>
                                                <template x-if="hv.is_visible != 1">
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-950/80 border border-amber-700 text-amber-300">Hidden</span>
                                                </template>
                                            </div>
                                            <div class="text-[10px] font-mono text-slate-400 break-all" x-text="hv.video_url"></div>
                                            <div class="text-[10px] text-slate-500 truncate" x-show="hv.poster_url">Poster: <span x-text="hv.poster_url"></span></div>
                                        </td>
                                        <td class="py-2.5 px-2.5 align-top max-w-[340px] space-y-1">
                                            <div class="font-bold text-white text-xs" x-text="hv.caption_title || hv.title"></div>
                                            <div class="text-[11px] text-slate-300 leading-relaxed" x-text="hv.caption_desc || '(설명 없음)'"></div>
                                        </td>
                                        <td class="py-2.5 px-2.5 text-right whitespace-nowrap align-top">
                                            <div class="inline-flex items-center justify-end gap-1">
                                                <button type="button" @click="toggleHeroVideoVisibility(hv)"
                                                        :class="hv.is_visible == 1 ? 'bg-emerald-950/80 hover:bg-emerald-900 border-emerald-500/70 text-emerald-300' : 'bg-slate-800/90 hover:bg-slate-700 border-slate-600 text-slate-400'"
                                                        class="w-7 h-7 rounded-lg border text-[11px] inline-flex items-center justify-center transition-all cursor-pointer"
                                                        :title="hv.is_visible == 1 ? '노출 중 (클릭 시 숨김)' : '숨김 상태 (클릭 시 노출)'">
                                                    <i class="fa-solid text-[11px]" :class="hv.is_visible == 1 ? 'fa-eye text-emerald-400' : 'fa-eye-slash text-slate-400'"></i>
                                                </button>
                                                <button type="button" @click="openHeroVideoModal('edit', hv)"
                                                        class="w-7 h-7 rounded-lg bg-rose-950 hover:bg-rose-900 text-rose-300 border border-rose-700 text-[11px] inline-flex items-center justify-center cursor-pointer" title="수정">
                                                    <i class="fa-solid fa-pen text-[11px]"></i>
                                                </button>
                                                <button type="button" @click="copyHeroVideoItem(hv)"
                                                        class="w-7 h-7 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-600 text-[11px] inline-flex items-center justify-center cursor-pointer" title="복사">
                                                    <i class="fa-solid fa-copy text-[11px]"></i>
                                                </button>
                                                <button type="button" @click="deleteHeroVideoItem(hv)"
                                                        class="w-7 h-7 rounded-lg bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 text-[11px] inline-flex items-center justify-center cursor-pointer" title="삭제">
                                                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 12: 원가 계산기 (Cost Calculator - code_artifact.html) -->
            <div x-show="activeTab === 'cost_calc'" x-cloak class="space-y-4">
                <!-- Top Info & Action Bar -->
                <div class="bg-brand-cardBg border border-brand-border rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-lg">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/40">
                                Total Cost Calculator
                            </span>
                            <span class="text-xs text-brand-textMuted font-mono">code_artifact.html</span>
                        </div>
                        <h2 class="font-heading text-lg sm:text-xl font-extrabold text-white flex items-center gap-2">
                            <i class="fa-solid fa-coins text-amber-400"></i>
                            가발 캡 제작비 · 낫팅 공임 · 원모 자재비 총원가 계산기
                        </h2>
                        <p class="text-xs text-brand-textMuted">
                            캡 기본 제작비, 낫팅 공임(수제/기계), 원모 등급 및 길이별 자재비 원가를 실시간으로 산출하고 마진율을 시뮬레이션합니다.
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="code_artifact.html" target="_blank"
                           class="px-4 py-2.5 rounded-xl bg-brand-inner hover:bg-slate-800 border border-brand-border text-amber-300 hover:text-amber-200 text-xs font-bold flex items-center gap-2 transition shadow cursor-pointer"
                           title="새 창으로 원가 계산기 열기">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            <span>새 창으로 열기</span>
                        </a>
                        <button type="button" @click="$refs.costCalcIframe.src = 'code_artifact.html?t=' + Date.now()"
                                class="px-3.5 py-2.5 rounded-xl bg-brand-inner hover:bg-slate-800 border border-brand-border text-slate-300 hover:text-white text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer"
                                title="계산기 새로고침">
                            <i class="fa-solid fa-rotate"></i>
                            <span>새로고침</span>
                        </button>
                    </div>
                </div>

                <!-- Iframe Container -->
                <div class="bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-2xl">
                    <iframe x-ref="costCalcIframe"
                            src="code_artifact.html"
                            class="w-full min-h-[950px] lg:min-h-[1200px] border-0 rounded-2xl bg-slate-100"
                            title="가발 원가 계산기 (code_artifact.html)"></iframe>
                </div>
            </div>

        </main>

        <!-- STICKY BOTTOM APP BAR (Mobile 5-Tab Dock + Desktop Compact All-11-Tab Dock) -->
        <nav class="no-print fixed bottom-0 inset-x-0 z-40 bg-brand-cardBg/95 backdrop-blur-lg border-t border-brand-border shadow-[0_-8px_30px_rgba(0,0,0,0.6)] mobile-safe-bottom">
            <!-- Mobile Dock (< md): 5 Thumb Buttons + All Tabs Sheet -->
            <div class="grid md:hidden grid-cols-5 h-12 text-[10px] font-bold">
                <button type="button" @click="activeTab = 'stock'; mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'stock' ? 'text-brand-tealLight' : 'text-slate-400'"
                        class="flex flex-col items-center justify-center gap-0.5 active:scale-95 transition-transform">
                    <i class="fa-solid fa-boxes-stacked text-sm"></i>
                    <span>Stock</span>
                </button>
                <button type="button" @click="activeTab = 'bookings'; loadBookings(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'bookings' ? 'text-emerald-400' : 'text-slate-400'"
                        class="flex flex-col items-center justify-center gap-0.5 relative active:scale-95 transition-transform">
                    <i class="fa-solid fa-calendar-check text-sm"></i>
                    <span>Bookings</span>
                    <template x-if="pendingBookingsCount > 0">
                        <span class="absolute top-0.5 right-3 min-w-[15px] h-3.5 px-1 rounded-full bg-rose-500 text-white text-[9px] font-black flex items-center justify-center" x-text="pendingBookingsCount"></span>
                    </template>
                </button>
                <button type="button" @click="activeTab = 'invoices'; loadInvoices(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'invoices' ? 'text-amber-300' : 'text-slate-400'"
                        class="flex flex-col items-center justify-center gap-0.5 active:scale-95 transition-transform">
                    <i class="fa-solid fa-file-invoice-dollar text-sm"></i>
                    <span>Invoices</span>
                </button>
                <button type="button" @click="activeTab = 'pricing'; loadPricingConfig(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'pricing' ? 'text-brand-tealLight' : 'text-slate-400'"
                        class="flex flex-col items-center justify-center gap-0.5 active:scale-95 transition-transform">
                    <i class="fa-solid fa-calculator text-sm"></i>
                    <span>Pricing</span>
                </button>
                <button type="button" @click="mobileMoreMenuOpen = !mobileMoreMenuOpen"
                        :class="mobileMoreMenuOpen || ['ai_styles','members','sections','gallery','analytics','cap_guide','hero_videos','cost_calc'].includes(activeTab) ? 'text-cyan-300' : 'text-slate-400'"
                        class="flex flex-col items-center justify-center gap-0.5 active:scale-95 transition-transform">
                    <i class="fa-solid text-sm" :class="mobileMoreMenuOpen ? 'fa-xmark' : 'fa-grip'"></i>
                    <span>All Tabs</span>
                </button>
            </div>

            <!-- Desktop / Tablet Dock (md+): Compact 12-Tab Bottom Navigation Bar -->
            <div class="hidden md:grid grid-cols-12 max-w-7xl mx-auto h-12 py-1 px-2 gap-1 text-[10px] font-bold">
                <button type="button" @click="activeTab = 'stock'; window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'stock' ? 'bg-brand-teal/20 text-brand-tealLight border border-brand-teal/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-boxes-stacked text-xs"></i>
                    <span>Stock</span>
                </button>
                <button type="button" @click="activeTab = 'ai_styles'; loadAiStyles(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'ai_styles' ? 'bg-brand-teal/20 text-amber-300 border border-brand-teal/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-scissors text-xs text-amber-400"></i>
                    <span>AI Styles</span>
                </button>
                <button type="button" @click="activeTab = 'bookings'; loadBookings(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'bookings' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 relative transition-all cursor-pointer">
                    <i class="fa-solid fa-calendar-check text-xs text-emerald-400"></i>
                    <span>Bookings</span>
                    <template x-if="pendingBookingsCount > 0">
                        <span class="absolute top-0.5 right-1.5 min-w-[15px] h-3.5 px-1 rounded-full bg-rose-500 text-white text-[9px] font-black flex items-center justify-center" x-text="pendingBookingsCount"></span>
                    </template>
                </button>
                <button type="button" @click="activeTab = 'members'; loadMembers(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'members' ? 'bg-purple-500/20 text-purple-300 border border-purple-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-users-gear text-xs text-purple-400"></i>
                    <span>Members</span>
                </button>
                <button type="button" @click="activeTab = 'sections'; loadSections(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'sections' ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-layer-group text-xs text-sky-400"></i>
                    <span>Sections</span>
                </button>
                <button type="button" @click="activeTab = 'invoices'; loadInvoices(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'invoices' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-file-invoice-dollar text-xs text-amber-300"></i>
                    <span>Invoices</span>
                </button>
                <button type="button" @click="activeTab = 'gallery'; loadGalleryCases(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'gallery' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-arrows-split-up-and-left text-xs text-amber-400"></i>
                    <span>B/A Gallery</span>
                </button>
                <button type="button" @click="activeTab = 'pricing'; loadPricingConfig(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'pricing' ? 'bg-brand-teal/20 text-brand-tealLight border border-brand-teal/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-calculator text-xs text-brand-tealLight"></i>
                    <span>Pricing</span>
                </button>
                <button type="button" @click="activeTab = 'analytics'; loadAnalytics(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'analytics' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 relative transition-all cursor-pointer">
                    <i class="fa-solid fa-chart-line text-xs text-cyan-400"></i>
                    <span>방문자</span>
                    <template x-if="analyticsKpi.today_visitors > 0">
                        <span class="absolute top-0.5 right-1.5 min-w-[15px] h-3.5 px-1 rounded-full bg-cyan-500 text-slate-950 text-[9px] font-black flex items-center justify-center" x-text="analyticsKpi.today_visitors"></span>
                    </template>
                </button>
                <button type="button" @click="activeTab = 'cap_guide'; loadCapGuide(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'cap_guide' ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-book-open text-xs text-indigo-400"></i>
                    <span>Cap Guide</span>
                </button>
                <button type="button" @click="activeTab = 'hero_videos'; loadHeroVideos(); window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'hero_videos' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-film text-xs text-rose-400"></i>
                    <span>Hero Video</span>
                </button>
                <button type="button" @click="activeTab = 'cost_calc'; window.scrollTo({top:0, behavior:'smooth'})"
                        :class="activeTab === 'cost_calc' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent'"
                        class="rounded-lg flex flex-col items-center justify-center gap-0.5 transition-all cursor-pointer">
                    <i class="fa-solid fa-coins text-xs text-amber-400"></i>
                    <span>원가계산</span>
                </button>
            </div>
        </nav>

        <!-- MOBILE ALL-TABS SLIDE-UP SHEET -->
        <div x-show="mobileMoreMenuOpen" x-cloak @click="mobileMoreMenuOpen = false"
             class="md:hidden fixed inset-0 z-30 bg-black/70 backdrop-blur-sm flex items-end pb-16">
            <div @click.stop class="w-full bg-brand-cardBg border-t-2 border-brand-teal/60 rounded-t-3xl p-4 space-y-3 shadow-2xl">
                <div class="flex items-center justify-between pb-2 border-b border-brand-border/70">
                    <span class="font-heading font-bold text-sm text-white">All Admin Menus (12)</span>
                    <button type="button" @click="mobileMoreMenuOpen = false" class="text-slate-400 hover:text-white px-2 py-1"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs font-bold">
                    <button type="button" @click="activeTab = 'stock'; mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'stock' ? 'bg-brand-teal text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-boxes-stacked text-base"></i><span>Stock</span>
                    </button>
                    <button type="button" @click="activeTab = 'bookings'; loadBookings(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'bookings' ? 'bg-brand-teal text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-calendar-check text-emerald-400 text-base"></i><span>Bookings</span>
                    </button>
                    <button type="button" @click="activeTab = 'invoices'; loadInvoices(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'invoices' ? 'bg-brand-teal text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-file-invoice-dollar text-amber-300 text-base"></i><span>Invoices</span>
                    </button>
                    <button type="button" @click="activeTab = 'pricing'; loadPricingConfig(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'pricing' ? 'bg-brand-teal text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-calculator text-brand-tealLight text-base"></i><span>Pricing</span>
                    </button>
                    <button type="button" @click="activeTab = 'analytics'; loadAnalytics(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'analytics' ? 'bg-cyan-600 text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-chart-line text-cyan-400 text-base"></i><span>방문자 분석</span>
                    </button>
                    <button type="button" @click="activeTab = 'cap_guide'; loadCapGuide(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'cap_guide' ? 'bg-indigo-600 text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-book-open text-indigo-400 text-base"></i><span>Cap Guide</span>
                    </button>
                    <button type="button" @click="activeTab = 'hero_videos'; loadHeroVideos(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'hero_videos' ? 'bg-rose-600 text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-film text-rose-400 text-base"></i><span>Hero Videos</span>
                    </button>
                    <button type="button" @click="activeTab = 'members'; loadMembers(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'members' ? 'bg-brand-teal text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-users-gear text-purple-400 text-base"></i><span>Members</span>
                    </button>
                    <button type="button" @click="activeTab = 'gallery'; loadGalleryCases(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'gallery' ? 'bg-brand-teal text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-arrows-split-up-and-left text-amber-400 text-base"></i><span>B/A Gallery</span>
                    </button>
                    <button type="button" @click="activeTab = 'ai_styles'; loadAiStyles(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'ai_styles' ? 'bg-brand-teal text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-scissors text-amber-400 text-base"></i><span>AI Styles</span>
                    </button>
                    <button type="button" @click="activeTab = 'sections'; loadSections(); mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'sections' ? 'bg-brand-teal text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-layer-group text-sky-400 text-base"></i><span>Sections</span>
                    </button>
                    <button type="button" @click="activeTab = 'cost_calc'; mobileMoreMenuOpen = false; window.scrollTo({top:0, behavior:'smooth'})"
                            :class="activeTab === 'cost_calc' ? 'bg-amber-600 text-white' : 'bg-brand-inner text-slate-200 border border-brand-border'"
                            class="p-3 rounded-xl flex flex-col items-center gap-1.5">
                        <i class="fa-solid fa-coins text-amber-400 text-base"></i><span>원가 계산</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- HERO VIDEO CAROUSEL ADD / EDIT MODAL -->
    <div x-show="heroVideoModalOpen" x-cloak @keydown.escape.window="heroVideoModalOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-brand-darkBg/90 backdrop-blur-md overflow-y-auto">
        <div class="bg-brand-cardBg border border-rose-500/40 rounded-3xl max-w-2xl w-full p-5 sm:p-6 space-y-4 shadow-2xl my-6 max-h-[92vh] flex flex-col">
            <div class="flex justify-between items-center border-b border-brand-border pb-3 shrink-0">
                <h3 class="font-heading font-bold text-white text-base sm:text-lg flex items-center gap-2">
                    <i class="fa-solid fa-film text-rose-400"></i>
                    <span x-text="heroVideoForm.id ? 'Edit Hero Carousel Video' : 'Add New Hero Carousel Video'"></span>
                </h3>
                <button type="button" @click="heroVideoModalOpen = false" class="w-8 h-8 rounded-lg bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form @submit.prevent="saveHeroVideoItem()" class="space-y-4 overflow-y-auto pr-1 flex-1 text-xs">
                <!-- Badge Title, Sort Order, Visibility -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-6">
                        <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1">Top Badge Title * (상단 라벨)</label>
                        <input type="text" required x-model="heroVideoForm.title" placeholder="e.g. Active Running / Daily Shampoo" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white placeholder-slate-500 outline-none focus:border-rose-400">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1">Sort Order</label>
                        <input type="number" min="0" x-model.number="heroVideoForm.sort_order" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white outline-none focus:border-rose-400">
                    </div>
                    <div class="sm:col-span-3 flex items-end pb-0.5">
                        <label class="flex items-center gap-2 cursor-pointer bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 w-full">
                            <input type="checkbox" x-model="heroVideoForm.is_visible" class="w-4 h-4 accent-emerald-500 rounded">
                            <span class="font-bold text-emerald-300">Visible</span>
                        </label>
                    </div>
                </div>

                <!-- Video Upload & Live Preview -->
                <div class="bg-brand-cardInner border border-rose-500/40 rounded-2xl p-3.5 space-y-3">
                    <div class="flex flex-col sm:flex-row gap-3.5 items-start">
                        <div class="w-full sm:w-44 h-28 rounded-xl overflow-hidden border border-brand-border bg-black shrink-0 flex items-center justify-center">
                            <template x-if="heroVideoPreviewUrl || heroVideoForm.video_url">
                                <video :src="heroVideoPreviewUrl || heroVideoForm.video_url" :poster="heroPosterPreviewUrl || heroVideoForm.poster_url || '/images/TransMan.webp'" muted playsinline controls class="w-full h-full object-cover"></video>
                            </template>
                            <template x-if="!heroVideoPreviewUrl && !heroVideoForm.video_url">
                                <div class="text-slate-600 text-center">
                                    <i class="fa-solid fa-film text-2xl block mb-1"></i>
                                    <span class="text-[10px]">No Video</span>
                                </div>
                            </template>
                        </div>
                        <div class="flex-1 w-full space-y-2">
                            <label class="block text-[11px] font-bold text-rose-300 uppercase">Video File Upload (MP4 / WEBM / MOV • Max 32MB)</label>
                            <div class="flex flex-wrap items-center gap-2">
                                <label class="cursor-pointer bg-rose-600 hover:bg-rose-500 text-white font-bold px-3 py-1.5 rounded-lg inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-cloud-arrow-up"></i> 동영상 파일 업로드
                                    <input type="file" accept="video/mp4,video/webm,video/quicktime,.mp4,.webm,.mov,.m4v" @change="handleHeroVideoFileChange($event)" class="hidden">
                                </label>
                                <span class="text-[10px] text-slate-400 truncate max-w-[200px]" x-text="heroVideoFile ? (heroVideoFile.name + ' (' + (heroVideoFile.size / 1048576).toFixed(1) + ' MB)') : '또는 아래 경로 입력'"></span>
                            </div>
                            <input type="text" x-model="heroVideoForm.video_url" placeholder="Or video path / URL (e.g. /videos/Runing.mp4)" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-[11px] text-white placeholder-slate-500 outline-none focus:border-rose-400">
                        </div>
                    </div>
                </div>

                <!-- Optional Poster Image -->
                <div class="bg-brand-cardInner border border-brand-border rounded-2xl p-3 flex flex-col sm:flex-row gap-3 items-start">
                    <div class="w-16 h-16 rounded-xl overflow-hidden border border-brand-border bg-brand-darkBg shrink-0 flex items-center justify-center">
                        <img :src="heroPosterPreviewUrl || heroVideoForm.poster_url || '/images/TransMan.webp'" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 w-full space-y-1.5">
                        <label class="block text-[11px] font-bold text-slate-300 uppercase">Poster Thumbnail Image (Optional • 로딩 전 썸네일)</label>
                        <div class="flex flex-wrap items-center gap-2">
                            <label class="cursor-pointer bg-slate-700 hover:bg-slate-600 text-white font-bold px-2.5 py-1 rounded-lg inline-flex items-center gap-1 text-[11px]">
                                <i class="fa-solid fa-image"></i> 썸네일 업로드
                                <input type="file" accept="image/*" @change="handleHeroPosterFileChange($event)" class="hidden">
                            </label>
                            <span class="text-[10px] text-slate-400" x-text="heroPosterFile ? heroPosterFile.name : '기본값: /images/TransMan.webp'"></span>
                        </div>
                        <input type="text" x-model="heroVideoForm.poster_url" placeholder="/images/TransMan.webp" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1 text-[11px] text-white placeholder-slate-500 outline-none focus:border-rose-400">
                    </div>
                </div>

                <!-- Bottom Caption Title & Description -->
                <div class="space-y-3 pt-1">
                    <div>
                        <label class="block text-[11px] font-bold text-teal-300 uppercase mb-1">Bottom Caption Title (동영상 하단 제목)</label>
                        <input type="text" x-model="heroVideoForm.caption_title" placeholder="e.g. Melbourne Master Cut-in" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white placeholder-slate-500 outline-none focus:border-teal-400">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-teal-300 uppercase mb-1">Bottom Description (동영상 하단 설명)</label>
                        <textarea rows="3" x-model="heroVideoForm.caption_desc" placeholder="동영상 아래에 표시될 상세 설명을 입력하세요..." class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white placeholder-slate-500 outline-none focus:border-teal-400"></textarea>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-brand-border shrink-0">
                    <button type="button" @click="heroVideoModalOpen = false" class="px-4 py-2 rounded-xl bg-brand-darkBg hover:bg-slate-800 text-slate-200 border border-brand-border font-bold cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" :disabled="isSavingHeroVideo" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold shadow-lg flex items-center gap-2 disabled:opacity-50 cursor-pointer">
                        <i class="fa-solid fa-spinner fa-spin" x-show="isSavingHeroVideo"></i>
                        <i class="fa-solid fa-floppy-disk" x-show="!isSavingHeroVideo"></i>
                        <span x-text="isSavingHeroVideo ? 'Uploading / Saving...' : (heroVideoForm.id ? 'Update Hero Video' : 'Add Hero Video')"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- CAP GUIDE ADD / EDIT MODAL (Buyer's & Stylist's Guide) -->
    <div x-show="capGuideModalOpen" x-cloak @keydown.escape.window="capGuideModalOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-brand-darkBg/90 backdrop-blur-md overflow-y-auto">
        <div class="bg-brand-cardBg border border-indigo-500/40 rounded-3xl max-w-2xl w-full p-5 sm:p-6 space-y-4 shadow-2xl my-6 max-h-[92vh] flex flex-col">
            <div class="flex justify-between items-center border-b border-brand-border pb-3 shrink-0">
                <h3 class="font-heading font-bold text-white text-base sm:text-lg flex items-center gap-2">
                    <i class="fa-solid fa-book-open text-indigo-400"></i>
                    <span x-text="capGuideForm.id ? 'Edit Cap Guide Design' : 'Add New Cap Guide Design'"></span>
                </h3>
                <button type="button" @click="capGuideModalOpen = false" class="w-8 h-8 rounded-lg bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form @submit.prevent="saveCapGuideItem()" class="space-y-4 overflow-y-auto pr-1 flex-1 text-xs">
                <!-- Category, Sort Order & Visibility -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1">Category *</label>
                        <select x-model="capGuideForm.category" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white outline-none focus:border-indigo-400">
                            <option value="men" class="bg-slate-900 text-white">Men's Toupees</option>
                            <option value="women" class="bg-slate-900 text-white">Women's Hair Toppers</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1">Sort Order</label>
                        <input type="number" min="0" x-model.number="capGuideForm.sort_order" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white outline-none focus:border-indigo-400">
                    </div>
                    <div class="flex items-end pb-1">
                        <label class="flex items-center gap-2 cursor-pointer bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 w-full">
                            <input type="checkbox" x-model="capGuideForm.is_visible" class="w-4 h-4 accent-emerald-500 rounded">
                            <span class="font-bold text-emerald-300">Visible on Guide</span>
                        </label>
                    </div>
                </div>

                <!-- Title & Subtitle -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1">Cap Design Title *</label>
                        <input type="text" required x-model="capGuideForm.title" placeholder="e.g. Ultra-Thin Skin / Silk Top" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white placeholder-slate-500 outline-none focus:border-indigo-400">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1">Material / Spec Subtitle</label>
                        <input type="text" x-model="capGuideForm.subtitle" placeholder="e.g. 0.02mm - 0.04mm PU / 3-Layer Hidden Knot" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white placeholder-slate-500 outline-none focus:border-indigo-400">
                    </div>
                </div>

                <!-- Photo Upload & URL -->
                <div class="bg-brand-cardInner border border-brand-border rounded-2xl p-3.5 flex flex-col sm:flex-row gap-3.5 items-start">
                    <div class="w-24 h-24 rounded-xl overflow-hidden border border-brand-border bg-brand-darkBg shrink-0 flex items-center justify-center">
                        <template x-if="capGuideImagePreview || capGuideForm.image_url">
                            <img :src="capGuideImagePreview || capGuideForm.image_url" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!capGuideImagePreview && !capGuideForm.image_url">
                            <i class="fa-solid fa-image text-2xl text-slate-600"></i>
                        </template>
                    </div>
                    <div class="flex-1 w-full space-y-2">
                        <label class="block text-[11px] font-bold text-indigo-300 uppercase">Cap Construction Photo (150×150 Thumb + Lightbox)</label>
                        <div class="flex flex-wrap items-center gap-2">
                            <label class="cursor-pointer bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-3 py-1.5 rounded-lg inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-cloud-arrow-up"></i> 사진 파일 업로드
                                <input type="file" accept="image/*" @change="handleCapGuideFileChange($event)" class="hidden">
                            </label>
                            <span class="text-[10px] text-slate-400" x-text="capGuideImageFile ? capGuideImageFile.name : 'JPG, PNG, WEBP'"></span>
                        </div>
                        <input type="text" x-model="capGuideForm.image_url" placeholder="Or image path / URL (e.g. images/caps/men_hybrid_cap.jpg)" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-[11px] text-white placeholder-slate-500 outline-none focus:border-indigo-400">
                    </div>
                </div>

                <!-- Real Hairstyle Photos (0 to Multiple Photos) -->
                <div class="bg-brand-cardInner border border-teal-500/40 rounded-2xl p-3.5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <label class="block text-[11px] font-bold text-teal-300 uppercase flex items-center gap-1.5">
                                <i class="fa-solid fa-images"></i>
                                <span>Real Hairstyle Photos (실제 헤어스타일 사진 • 0~다중 등록)</span>
                            </label>
                            <p class="text-[10px] text-slate-400 mt-0.5">이 캡 베이스로 완성된 실제 착용 헤어스타일 사진을 여러 장 추가할 수 있습니다. (없으면 0장 가능)</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-teal-950 border border-teal-500/40 text-teal-300 text-[10px] font-bold"
                              x-text="((capGuideForm.style_photos ? capGuideForm.style_photos.length : 0) + capGuideStylePhotoPreviews.length) + '장'"></span>
                    </div>

                    <!-- Multi-file upload + optional URL add -->
                    <div class="flex flex-col sm:flex-row gap-2">
                        <label class="cursor-pointer bg-teal-600 hover:bg-teal-500 text-white font-bold px-3.5 py-2 rounded-xl inline-flex items-center justify-center gap-1.5 shrink-0 transition-colors">
                            <i class="fa-solid fa-folder-plus"></i>
                            <span>여러 장 사진 선택 (다중 업로드)</span>
                            <input type="file" accept="image/*" multiple @change="handleCapGuideStylePhotosAdd($event)" class="hidden">
                        </label>
                        <div class="flex-1 flex gap-1.5 min-w-0">
                            <input type="text" x-model="capGuideNewStyleUrl" @keydown.enter.prevent="addCapGuideStylePhotoUrl()"
                                   placeholder="또는 사진 경로/URL 입력 후 추가..."
                                   class="flex-1 min-w-0 bg-brand-darkBg border border-brand-border rounded-xl px-2.5 py-1.5 text-[11px] text-white placeholder-slate-500 outline-none focus:border-teal-400">
                            <button type="button" @click="addCapGuideStylePhotoUrl()"
                                    class="px-3 py-1.5 rounded-xl bg-brand-darkBg hover:bg-slate-800 text-teal-300 border border-teal-500/40 font-bold text-[11px] shrink-0 cursor-pointer">
                                + 추가
                            </button>
                        </div>
                    </div>

                    <!-- Saved + Pending Photo Thumbnail Grid -->
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2"
                         x-show="(capGuideForm.style_photos && capGuideForm.style_photos.length > 0) || capGuideStylePhotoPreviews.length > 0">
                        <!-- Already Saved Photos -->
                        <template x-for="(spUrl, idx) in (capGuideForm.style_photos || [])" :key="'edit-sp-' + idx + '-' + spUrl">
                            <div class="relative group rounded-xl overflow-hidden border border-teal-500/40 bg-brand-darkBg aspect-square">
                                <img :src="spUrl" @click="lightboxSrc = spUrl; lightboxTitle = (capGuideForm.title || 'Style') + ' #' + (idx + 1); lightboxOpen = true;"
                                     class="w-full h-full object-cover cursor-pointer">
                                <span class="absolute top-1 left-1 bg-black/75 text-white text-[9px] font-mono px-1.5 py-0.5 rounded" x-text="'#' + (idx + 1)"></span>
                                <button type="button" @click="removeCapGuideSavedStylePhoto(idx)"
                                        class="absolute top-1 right-1 w-5 h-5 rounded-full bg-rose-600 hover:bg-rose-500 text-white text-[10px] flex items-center justify-center shadow cursor-pointer" title="사진 삭제">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                                <div class="absolute bottom-1 inset-x-1 flex items-center justify-between gap-1 opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                    <button type="button" @click="moveCapGuideSavedStylePhoto(idx, -1)" :disabled="idx === 0"
                                            class="w-5 h-5 rounded bg-black/75 text-white text-[9px] flex items-center justify-center disabled:opacity-30 cursor-pointer" title="앞으로">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </button>
                                    <button type="button" @click="moveCapGuideSavedStylePhoto(idx, 1)" :disabled="idx === capGuideForm.style_photos.length - 1"
                                            class="w-5 h-5 rounded bg-black/75 text-white text-[9px] flex items-center justify-center disabled:opacity-30 cursor-pointer" title="뒤로">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                        </template>

                        <!-- Newly Selected Pending Upload Photos -->
                        <template x-for="(prev, pIdx) in capGuideStylePhotoPreviews" :key="'pend-sp-' + pIdx">
                            <div class="relative rounded-xl overflow-hidden border-2 border-amber-400/80 bg-brand-darkBg aspect-square">
                                <img :src="prev.url" class="w-full h-full object-cover">
                                <span class="absolute top-1 left-1 bg-amber-400 text-slate-950 text-[8px] font-black uppercase px-1.5 py-0.5 rounded">NEW</span>
                                <button type="button" @click="removeCapGuidePendingStylePhoto(pIdx)"
                                        class="absolute top-1 right-1 w-5 h-5 rounded-full bg-rose-600 hover:bg-rose-500 text-white text-[10px] flex items-center justify-center shadow cursor-pointer" title="업로드 취소">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Ratings (1-5 Stars) -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1" x-text="capGuideForm.category === 'women' ? 'Part Realism (1~5)' : 'Realism (1~5)'"></label>
                        <select x-model.number="capGuideForm.realism" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-amber-400 font-bold outline-none focus:border-indigo-400">
                            <option value="5" class="bg-slate-900 text-amber-300">★★★★★ (5 / 5)</option>
                            <option value="4" class="bg-slate-900 text-amber-300">★★★★☆ (4 / 5)</option>
                            <option value="3" class="bg-slate-900 text-amber-300">★★★☆☆ (3 / 5)</option>
                            <option value="2" class="bg-slate-900 text-amber-300">★★☆☆☆ (2 / 5)</option>
                            <option value="1" class="bg-slate-900 text-amber-300">★☆☆☆☆ (1 / 5)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-300 uppercase mb-1" x-text="capGuideForm.category === 'women' ? 'Comfort & Weight (1~5)' : 'Breathability (1~5)'"></label>
                        <select x-model.number="capGuideForm.breathability" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-emerald-400 font-bold outline-none focus:border-indigo-400">
                            <option value="5" class="bg-slate-900 text-emerald-300">★★★★★ (5 / 5)</option>
                            <option value="4" class="bg-slate-900 text-emerald-300">★★★★☆ (4 / 5)</option>
                            <option value="3" class="bg-slate-900 text-emerald-300">★★★☆☆ (3 / 5)</option>
                            <option value="2" class="bg-slate-900 text-emerald-300">★★☆☆☆ (2 / 5)</option>
                            <option value="1" class="bg-slate-900 text-emerald-300">★☆☆☆☆ (1 / 5)</option>
                        </select>
                    </div>
                </div>

                <!-- Lifespan & Annual Cost -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-2 bg-brand-cardInner p-3 rounded-xl border border-brand-border/70">
                        <label class="block text-[11px] font-bold text-slate-300 uppercase">Lifespan</label>
                        <div class="grid grid-cols-3 gap-2">
                            <input type="text" x-model="capGuideForm.lifespan" placeholder="e.g. 4 - 8 Mos." class="col-span-2 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white placeholder-slate-500 outline-none focus:border-indigo-400">
                            <select x-model="capGuideForm.lifespan_tone" class="bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-white outline-none">
                                <option value="emerald" class="bg-slate-900 text-white">Green</option>
                                <option value="amber" class="bg-slate-900 text-white">Amber</option>
                                <option value="rose" class="bg-slate-900 text-white">Red</option>
                                <option value="slate" class="bg-slate-900 text-white">Neutral</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-2 bg-brand-cardInner p-3 rounded-xl border border-brand-border/70">
                        <label class="block text-[11px] font-bold text-slate-300 uppercase" x-text="capGuideForm.category === 'women' ? 'Upkeep & Cost' : 'Annual Cost'"></label>
                        <div class="grid grid-cols-3 gap-2">
                            <input type="text" x-model="capGuideForm.annual_cost" placeholder="e.g. Moderate" class="col-span-2 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white placeholder-slate-500 outline-none focus:border-indigo-400">
                            <select x-model="capGuideForm.annual_cost_tone" class="bg-brand-darkBg border border-brand-border rounded-lg px-2 py-1.5 text-white outline-none">
                                <option value="emerald" class="bg-slate-900 text-white">Green</option>
                                <option value="amber" class="bg-slate-900 text-white">Amber</option>
                                <option value="rose" class="bg-slate-900 text-white">Red</option>
                                <option value="slate" class="bg-slate-900 text-white">Neutral</option>
                            </select>
                        </div>
                        <input type="text" x-model="capGuideForm.annual_cost_sub" placeholder="Sub-note e.g. (2–4 units/yr) or (Low maintenance)" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-[11px] text-white placeholder-slate-500 outline-none focus:border-indigo-400">
                    </div>
                </div>

                <!-- Advantages, Drawbacks, Best Suited For -->
                <div class="space-y-3">
                    <div>
                        <label class="block text-[11px] font-bold text-emerald-400 uppercase mb-1">Advantages (장점)</label>
                        <textarea rows="2" x-model="capGuideForm.advantages" placeholder="Key strengths..." class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white placeholder-slate-500 outline-none focus:border-indigo-400"></textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-rose-400 uppercase mb-1">Drawbacks (단점 / 주의점)</label>
                        <textarea rows="2" x-model="capGuideForm.drawbacks" placeholder="Limitations or maintenance notes..." class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white placeholder-slate-500 outline-none focus:border-indigo-400"></textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-indigo-300 uppercase mb-1">Best Suited For (추천 대상)</label>
                        <textarea rows="2" x-model="capGuideForm.best_suited" placeholder="Ideal client profile..." class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white placeholder-slate-500 outline-none focus:border-indigo-400"></textarea>
                    </div>
                </div>

                <!-- Lightbox Modal Captions (Optional) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-brand-border/60">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase mb-1">Photo Popup Subtitle (Optional)</label>
                        <input type="text" x-model="capGuideForm.modal_subtitle" placeholder="Auto-filled if left blank" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-1.5 text-[11px] text-white placeholder-slate-500 outline-none focus:border-indigo-400">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-300 uppercase mb-1">Photo Popup Caption (Optional)</label>
                        <input type="text" x-model="capGuideForm.modal_desc" placeholder="Auto-filled from Advantages if blank" class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-1.5 text-[11px] text-white placeholder-slate-500 outline-none focus:border-indigo-400">
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-brand-border shrink-0">
                    <button type="button" @click="capGuideModalOpen = false" class="px-4 py-2 rounded-xl bg-brand-darkBg hover:bg-slate-800 text-slate-200 border border-brand-border font-bold cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" :disabled="isSavingCapGuide" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold shadow-lg flex items-center gap-2 disabled:opacity-50 cursor-pointer">
                        <i class="fa-solid fa-spinner fa-spin" x-show="isSavingCapGuide"></i>
                        <i class="fa-solid fa-floppy-disk" x-show="!isSavingCapGuide"></i>
                        <span x-text="isSavingCapGuide ? 'Saving...' : (capGuideForm.id ? 'Update Guide Item' : 'Add Guide Item')"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- BEFORE & AFTER GALLERY CASE REGISTER/EDIT MODAL -->
    <div x-show="galleryCaseModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-brand-darkBg/90 backdrop-blur-md overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-3xl max-w-2xl w-full p-6 space-y-4 shadow-2xl my-6 max-h-[92vh] flex flex-col">
            <div class="flex justify-between items-center border-b border-brand-border pb-3 shrink-0">
                <h3 class="font-heading font-bold text-white text-base sm:text-lg flex items-center gap-2">
                    <i class="fa-solid fa-arrows-split-up-and-left text-amber-400"></i>
                    <span x-text="galleryModalMode === 'edit' ? 'Edit Before & After Case' : 'Register New Before & After Case'"></span>
                </h3>
                <button type="button" @click="galleryCaseModalOpen = false" class="w-8 h-8 rounded-lg bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form @submit.prevent="saveGalleryCase()" class="space-y-4 text-xs overflow-y-auto flex-1 custom-scrollbar pr-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-200 mb-1">Gender <span class="text-rose-400">*</span></label>
                        <select x-model="galleryForm.gender" required class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white outline-none">
                            <option value="male">Men (Male)</option>
                            <option value="female">Women (Female)</option>
                            <option value="unisex">Unisex</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-200 mb-1">Product Category <span class="text-rose-400">*</span></label>
                        <select x-model="galleryForm.category" required class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white outline-none">
                            <option value="Toupee">Toupee (Partial Hair System)</option>
                            <option value="Full Wig">Full Cap Wig</option>
                            <option value="Topper">Hair Topper (Crown Volume)</option>
                            <option value="Hairpiece">Hairpiece / Other</option>
                            <option value="투페" x-show="galleryForm.category === '투페'">Toupee (투페)</option>
                            <option value="가발" x-show="galleryForm.category === '가발'">Full Wig (전두가발)</option>
                            <option value="톱퍼" x-show="galleryForm.category === '톱퍼'">Topper (톱퍼)</option>
                            <option value="헤어피스" x-show="galleryForm.category === '헤어피스'">Hairpiece (헤어피스)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-200 mb-1">Case Title <span class="text-rose-400">*</span></label>
                    <input type="text" x-model="galleryForm.title" required placeholder="e.g. 0.03mm Ultra-Thin Skin Men's Toupee for Receding Hairline & Crown" 
                        class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white outline-none focus:border-brand-tealLight">
                </div>

                <div>
                    <label class="block font-bold text-slate-200 mb-1">Case Description / Hair Loss Concern &amp; Solution</label>
                    <textarea x-model="galleryForm.description" rows="3" placeholder="Describe the client's hair situation before fitting, customized base specs, hair system type, and finished styling details..."
                        class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white outline-none focus:border-brand-tealLight"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-200 mb-1">Hair Type / Specs</label>
                        <input type="text" x-model="galleryForm.hair_type" placeholder="e.g. 100% Virgin Remy Human Hair / Natural Dark Brown"
                            class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-200 mb-1">Age Group</label>
                        <input type="text" x-model="galleryForm.age_group" placeholder="e.g. 30s, 40s, 50s"
                            class="w-full bg-brand-darkBg border border-brand-border rounded-xl px-3 py-2 text-white outline-none">
                    </div>
                </div>

                <!-- Photos Section (150x150 Preview with Lightbox Modal) -->
                <div class="border-t border-brand-border pt-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="font-bold text-white text-xs flex items-center gap-1.5">
                            <i class="fa-solid fa-images text-brand-tealLight"></i>
                            <span>Case Photos (150×150 Thumbnail • Click to enlarge in HD modal)</span>
                        </div>
                        <span class="text-[10px] text-slate-400 font-mono">150×150 Thumbnail Zoom</span>
                    </div>

                    <!-- 1. BEFORE PHOTO (150x150) -->
                    <div class="bg-brand-darkBg/90 p-3.5 rounded-2xl border border-rose-500/30 space-y-2.5">
                        <label class="block font-bold text-rose-400 flex items-center justify-between">
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle text-[8px]"></i> 1. BEFORE Photo (Before Fitting) <span class="text-rose-400">*</span></span>
                            <span class="text-[10px] text-rose-400/80 font-mono font-bold">REQUIRED</span>
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2 items-center">
                            <input type="file" @change="onGalleryFileChange($event, 'before')" accept="image/*" class="w-full sm:w-1/2 text-slate-300 text-xs">
                            <input type="text" x-model="galleryForm.before_img" @input="if(!galleryFiles.before) galleryPreviews.before = galleryForm.before_img" placeholder="Or image URL (images/transformations/...)" class="w-full sm:w-1/2 bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1 text-white text-xs">
                        </div>

                        <!-- 150x150 Preview Container -->
                        <template x-if="galleryPreviews.before || galleryForm.before_img">
                            <div class="pt-2 flex items-center gap-4 bg-slate-950/80 p-2.5 rounded-xl border border-rose-500/20">
                                <div class="relative w-[150px] h-[150px] rounded-xl overflow-hidden bg-slate-900 border-2 border-rose-500/60 shadow-lg group cursor-pointer shrink-0"
                                     @click="openLightbox(galleryPreviews.before || galleryForm.before_img, 'BEFORE Photo (Before Fitting)')"
                                     title="Click to view large photo">
                                    <img :src="galleryPreviews.before || galleryForm.before_img" alt="Before 150x150" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center transition-opacity text-white">
                                        <i class="fa-solid fa-magnifying-glass-plus text-xl text-rose-400 mb-1"></i>
                                        <span class="text-[10px] font-bold">Click to Enlarge</span>
                                    </div>
                                    <span class="absolute bottom-1 left-1 bg-rose-600 text-white text-[9px] font-black px-1.5 py-0.5 rounded shadow">150×150</span>
                                </div>
                                <div class="text-xs text-slate-300 space-y-1">
                                    <div class="font-bold text-rose-400 flex items-center gap-1.5">
                                        <i class="fa-solid fa-check-circle"></i> Uploaded BEFORE Photo
                                    </div>
                                    <p class="text-[11px] text-slate-400">Click thumbnail to view high-resolution image in full modal.</p>
                                    <button type="button" @click="galleryForm.before_img = ''; galleryPreviews.before = ''; galleryFiles.before = null;" 
                                        class="text-rose-400 hover:text-rose-300 text-[11px] underline flex items-center gap-1 mt-1 cursor-pointer">
                                        <i class="fa-solid fa-trash-can text-[10px]"></i> Remove this photo
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- 2. AFTER 1 PHOTO (150x150) -->
                    <div class="bg-brand-darkBg/90 p-3.5 rounded-2xl border border-teal-500/30 space-y-2.5">
                        <label class="block font-bold text-teal-300 flex items-center justify-between">
                            <span class="flex items-center gap-1.5"><i class="fa-solid fa-circle text-[8px]"></i> 2. AFTER 1 Main Photo (Front / Result) <span class="text-rose-400">*</span></span>
                            <span class="text-[10px] text-teal-400/80 font-mono font-bold">REQUIRED</span>
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2 items-center">
                            <input type="file" @change="onGalleryFileChange($event, 'after1')" accept="image/*" class="w-full sm:w-1/2 text-slate-300 text-xs">
                            <input type="text" x-model="galleryForm.after_img1" @input="if(!galleryFiles.after1) galleryPreviews.after1 = galleryForm.after_img1" placeholder="Or image URL" class="w-full sm:w-1/2 bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1 text-white text-xs">
                        </div>

                        <!-- 150x150 Preview Container -->
                        <template x-if="galleryPreviews.after1 || galleryForm.after_img1">
                            <div class="pt-2 flex items-center gap-4 bg-slate-950/80 p-2.5 rounded-xl border border-teal-500/20">
                                <div class="relative w-[150px] h-[150px] rounded-xl overflow-hidden bg-slate-900 border-2 border-teal-500/60 shadow-lg group cursor-pointer shrink-0"
                                     @click="openLightbox(galleryPreviews.after1 || galleryForm.after_img1, 'AFTER 1 Main Photo (Front / Result)')"
                                     title="Click to view large photo">
                                    <img :src="galleryPreviews.after1 || galleryForm.after_img1" alt="After 1 150x150" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center transition-opacity text-white">
                                        <i class="fa-solid fa-magnifying-glass-plus text-xl text-teal-300 mb-1"></i>
                                        <span class="text-[10px] font-bold">Click to Enlarge</span>
                                    </div>
                                    <span class="absolute bottom-1 left-1 bg-teal-600 text-white text-[9px] font-black px-1.5 py-0.5 rounded shadow">150×150</span>
                                </div>
                                <div class="text-xs text-slate-300 space-y-1">
                                    <div class="font-bold text-teal-300 flex items-center gap-1.5">
                                        <i class="fa-solid fa-check-circle"></i> Uploaded AFTER 1 Main Photo
                                    </div>
                                    <p class="text-[11px] text-slate-400">Click thumbnail to view high-resolution image in full modal.</p>
                                    <button type="button" @click="galleryForm.after_img1 = ''; galleryPreviews.after1 = ''; galleryFiles.after1 = null;" 
                                        class="text-rose-400 hover:text-rose-300 text-[11px] underline flex items-center gap-1 mt-1 cursor-pointer">
                                        <i class="fa-solid fa-trash-can text-[10px]"></i> Remove this photo
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- 3. AFTER 2, 3, 4 MULTI-ANGLES (150x150 each) -->
                    <div>
                        <div class="text-xs font-bold text-slate-300 mb-2">3. Additional Angle Photos (AFTER 2, 3, 4 Optional)</div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            
                            <!-- AFTER 2 (150x150) -->
                            <div class="bg-brand-darkBg/90 p-3 rounded-2xl border border-brand-border flex flex-col justify-between">
                                <div>
                                    <label class="block font-bold text-slate-200 mb-1 text-xs">AFTER 2 (Side)</label>
                                    <input type="file" @change="onGalleryFileChange($event, 'after2')" accept="image/*" class="w-full text-slate-300 text-[10px] mb-1">
                                    <input type="text" x-model="galleryForm.after_img2" @input="if(!galleryFiles.after2) galleryPreviews.after2 = galleryForm.after_img2" placeholder="Image URL" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-[11px] text-white">
                                </div>
                                <template x-if="galleryPreviews.after2 || galleryForm.after_img2">
                                    <div class="mt-2.5 flex flex-col items-center">
                                        <div class="relative w-[150px] h-[150px] rounded-xl overflow-hidden bg-slate-950 border-2 border-brand-border group cursor-pointer shadow-md"
                                             @click="openLightbox(galleryPreviews.after2 || galleryForm.after_img2, 'AFTER 2 (Side Angle)')"
                                             title="Click to enlarge">
                                            <img :src="galleryPreviews.after2 || galleryForm.after_img2" alt="After 2" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center transition-opacity text-white">
                                                <i class="fa-solid fa-magnifying-glass-plus text-lg text-amber-300 mb-0.5"></i>
                                                <span class="text-[9px] font-bold">Enlarge</span>
                                            </div>
                                            <span class="absolute bottom-1 left-1 bg-slate-900/90 text-amber-300 text-[8px] font-bold px-1 rounded">150×150</span>
                                        </div>
                                        <button type="button" @click="galleryForm.after_img2 = ''; galleryPreviews.after2 = ''; galleryFiles.after2 = null;" 
                                            class="text-rose-400 hover:text-rose-300 text-[10px] underline mt-1 cursor-pointer">Remove</button>
                                    </div>
                                </template>
                            </div>

                            <!-- AFTER 3 (150x150) -->
                            <div class="bg-brand-darkBg/90 p-3 rounded-2xl border border-brand-border flex flex-col justify-between">
                                <div>
                                    <label class="block font-bold text-slate-200 mb-1 text-xs">AFTER 3 (Back)</label>
                                    <input type="file" @change="onGalleryFileChange($event, 'after3')" accept="image/*" class="w-full text-slate-300 text-[10px] mb-1">
                                    <input type="text" x-model="galleryForm.after_img3" @input="if(!galleryFiles.after3) galleryPreviews.after3 = galleryForm.after_img3" placeholder="Image URL" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-[11px] text-white">
                                </div>
                                <template x-if="galleryPreviews.after3 || galleryForm.after_img3">
                                    <div class="mt-2.5 flex flex-col items-center">
                                        <div class="relative w-[150px] h-[150px] rounded-xl overflow-hidden bg-slate-950 border-2 border-brand-border group cursor-pointer shadow-md"
                                             @click="openLightbox(galleryPreviews.after3 || galleryForm.after_img3, 'AFTER 3 (Back Angle)')"
                                             title="Click to enlarge">
                                            <img :src="galleryPreviews.after3 || galleryForm.after_img3" alt="After 3" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center transition-opacity text-white">
                                                <i class="fa-solid fa-magnifying-glass-plus text-lg text-amber-300 mb-0.5"></i>
                                                <span class="text-[9px] font-bold">Enlarge</span>
                                            </div>
                                            <span class="absolute bottom-1 left-1 bg-slate-900/90 text-amber-300 text-[8px] font-bold px-1 rounded">150×150</span>
                                        </div>
                                        <button type="button" @click="galleryForm.after_img3 = ''; galleryPreviews.after3 = ''; galleryFiles.after3 = null;" 
                                            class="text-rose-400 hover:text-rose-300 text-[10px] underline mt-1 cursor-pointer">Remove</button>
                                    </div>
                                </template>
                            </div>

                            <!-- AFTER 4 (150x150) -->
                            <div class="bg-brand-darkBg/90 p-3 rounded-2xl border border-brand-border flex flex-col justify-between">
                                <div>
                                    <label class="block font-bold text-slate-200 mb-1 text-xs">AFTER 4 (Top / Crown)</label>
                                    <input type="file" @change="onGalleryFileChange($event, 'after4')" accept="image/*" class="w-full text-slate-300 text-[10px] mb-1">
                                    <input type="text" x-model="galleryForm.after_img4" @input="if(!galleryFiles.after4) galleryPreviews.after4 = galleryForm.after_img4" placeholder="Image URL" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-[11px] text-white">
                                </div>
                                <template x-if="galleryPreviews.after4 || galleryForm.after_img4">
                                    <div class="mt-2.5 flex flex-col items-center">
                                        <div class="relative w-[150px] h-[150px] rounded-xl overflow-hidden bg-slate-950 border-2 border-brand-border group cursor-pointer shadow-md"
                                             @click="openLightbox(galleryPreviews.after4 || galleryForm.after_img4, 'AFTER 4 (Top / Crown Angle)')"
                                             title="Click to enlarge">
                                            <img :src="galleryPreviews.after4 || galleryForm.after_img4" alt="After 4" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center transition-opacity text-white">
                                                <i class="fa-solid fa-magnifying-glass-plus text-lg text-amber-300 mb-0.5"></i>
                                                <span class="text-[9px] font-bold">Enlarge</span>
                                            </div>
                                            <span class="absolute bottom-1 left-1 bg-slate-900/90 text-amber-300 text-[8px] font-bold px-1 rounded">150×150</span>
                                        </div>
                                        <button type="button" @click="galleryForm.after_img4 = ''; galleryPreviews.after4 = ''; galleryFiles.after4 = null;" 
                                            class="text-rose-400 hover:text-rose-300 text-[10px] underline mt-1 cursor-pointer">Remove</button>
                                    </div>
                                </template>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-brand-border flex items-center justify-end gap-3 shrink-0">
                    <button type="button" @click="galleryCaseModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:text-white font-medium cursor-pointer">Cancel</button>
                    <button type="submit" :disabled="isSavingGalleryCase" class="teal-gradient hover:opacity-95 text-white font-bold px-6 py-2 rounded-xl transition shadow flex items-center gap-2 cursor-pointer disabled:opacity-50">
                        <i class="fa-solid fa-check"></i>
                        <span x-text="galleryModalMode === 'edit' ? 'Save Changes' : 'Publish to Gallery'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- STOCK ITEM EDIT MODAL -->
    <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/90 backdrop-blur-sm overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-4xl w-full p-6 space-y-4 shadow-2xl my-6 max-h-[92vh] overflow-y-auto">
            <div class="flex justify-between items-center border-b border-brand-border pb-3">
                <div class="flex items-center gap-2">
                    <h3 class="font-heading font-bold text-white text-lg flex items-center gap-2" x-text="modalMode === 'edit' ? 'Edit Stock Item' : (copiedNotice ? 'Add New Stock Item (Copied Draft)' : 'Add New Stock Item')"></h3>
                    <span x-show="modalMode === 'edit'" class="text-[11px] bg-brand-inner border border-brand-border px-2 py-0.5 rounded text-brand-tealLight font-mono">ID: <span x-text="form.id"></span></span>
                    <span x-show="copiedNotice" class="text-[10px] bg-indigo-500/20 text-indigo-300 border border-indigo-500/40 px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">Copy Mode</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" x-show="modalMode === 'edit'" @click="copyAsNewProduct()" class="px-3 py-1.5 bg-indigo-950 hover:bg-indigo-900 border border-indigo-600 text-indigo-200 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-all shadow-sm hover:border-indigo-400" title="Copy this product to create a new one">
                        <i class="fa-solid fa-copy text-indigo-400"></i>
                        <span>Copy as New</span>
                    </button>
                    <button @click="isModalOpen = false" class="text-slate-400 hover:text-white p-1"><i class="fa-solid fa-xmark text-lg"></i></button>
                </div>
            </div>

            <!-- Copied Notice Banner -->
            <div x-show="copiedNotice" x-cloak class="p-3 bg-indigo-950/90 border border-indigo-500/70 rounded-xl text-indigo-200 text-xs flex items-center justify-between gap-3 shadow-lg">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-indigo-400 text-base flex-shrink-0"></i>
                    <div>
                        <div class="font-bold text-white flex items-center gap-1.5">
                            <span>Product Copied (제품 복사 완료)</span>
                            <span class="text-[10px] bg-indigo-800/80 text-indigo-200 px-1.5 py-0.5 rounded font-mono">New Product Draft</span>
                        </div>
                        <p class="text-[11px] text-indigo-300 mt-0.5" x-text="copiedNotice"></p>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <button type="button" @click="saveStockItem()" class="px-2.5 py-1 bg-teal-600 hover:bg-teal-500 text-white rounded text-xs font-bold flex items-center gap-1 shadow transition-all whitespace-nowrap" title="Save this copied product immediately">
                        <i class="fa-solid fa-bolt"></i> Instant Save
                    </button>
                    <button type="button" @click="copiedNotice = ''" class="text-indigo-400 hover:text-white p-1 text-sm"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>

            <form @submit.prevent="saveStockItem()" class="space-y-4 text-xs">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- LEFT COLUMN: index.html 실물 크기 카드 미리보기 -->
                    <div class="lg:col-span-5 flex flex-col items-center">
                        <div class="w-full flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-200 flex items-center gap-1.5">
                                <i class="fa-solid fa-eye text-brand-tealLight"></i> Live Card Preview
                            </span>
                            <span class="text-[10px] text-brand-tealLight bg-brand-teal/20 px-2 py-0.5 rounded font-mono border border-brand-teal/30">index.html 실제 크기</span>
                        </div>

                        <!-- index.html 실물 카드 (동일한 1:1 aspect-square 및 카드 레이아웃) -->
                        <div class="w-full max-w-[280px] bg-brand-cardBg border border-brand-border rounded-2xl overflow-hidden shadow-2xl flex flex-col justify-between group hover:border-brand-teal transition-all">
                            <div>
                                <!-- 이미지 영역: index.html과 100% 동일한 1:1 aspect-square 비율 -->
                                <div class="relative aspect-square w-full overflow-hidden bg-brand-inner flex items-center justify-center">
                                    <template x-if="imagePreview || form.image_url">
                                        <img :src="imagePreview || form.image_url" :alt="form.name || 'Preview'" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!imagePreview && !form.image_url">
                                        <div class="flex flex-col items-center justify-center text-slate-500 p-4 text-center">
                                            <i class="fa-regular fa-image text-4xl mb-2 text-slate-600"></i>
                                            <span class="text-[11px] text-slate-400 font-semibold">이미지가 없습니다</span>
                                        </div>
                                    </template>

                                    <!-- 재고 수량 배지 -->
                                    <div class="absolute top-3 left-3 bg-brand-darkBg/90 text-brand-tealLight text-[10px] font-bold px-2.5 py-1 rounded-md border border-brand-border shadow-md"
                                         x-text="'Stock: ' + (form.stockQty || 0) + ' pcs'"></div>

                                    <!-- 노출 / 숨김 상태 배지 (프리뷰) -->
                                    <template x-if="form.is_visible == 0 || form.is_visible === false || form.is_visible === '0'">
                                        <div class="absolute top-3 right-3 bg-amber-950/90 text-amber-300 border border-amber-600 text-[10px] font-bold px-2 py-0.5 rounded shadow flex items-center gap-1 z-10">
                                            <i class="fa-solid fa-eye-slash text-[9px]"></i>
                                            <span>Hidden (미노출)</span>
                                        </div>
                                    </template>

                                    <!-- Badge Tag Overlay (New, Best Seller, MD's Pick, Limited, Promotion) -->
                                    <template x-if="form.badge">
                                        <div class="absolute bottom-3 left-3 z-10">
                                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider shadow-xl border flex items-center gap-1.5"
                                                  :class="getBadgeClass(form.badge)">
                                                <i :class="getBadgeIcon(form.badge)"></i>
                                                <span x-text="form.badge"></span>
                                            </span>
                                        </div>
                                    </template>
                                </div>

                                <!-- 메인사진 아래 다중 등록된 사진이 있다면: 한 줄에 3개씩 보여주기 -->
                                <template x-if="form.gallery_images && form.gallery_images.length > 1">
                                    <div class="p-2.5 bg-brand-inner/70 border-b border-brand-border/60">
                                        <div class="flex items-center justify-between mb-1.5 px-0.5">
                                            <span class="text-[10px] font-bold text-slate-300 flex items-center gap-1">
                                                <i class="fa-solid fa-images text-brand-tealLight"></i>
                                                <span>등록 사진 (<span x-text="form.gallery_images.length"></span>)</span>
                                            </span>
                                            <span class="text-[9px] text-brand-tealLight font-mono">한 줄에 3개씩</span>
                                        </div>
                                        <!-- 한 줄에 3개씩 그리드 -->
                                        <div class="grid grid-cols-3 gap-1.5">
                                            <template x-for="(gImg, idx) in form.gallery_images" :key="idx">
                                                <div @click="previewGalleryImage(gImg)"
                                                     class="relative aspect-square rounded-lg overflow-hidden border cursor-pointer transition-all group/thumb bg-brand-darkBg"
                                                     :class="(imagePreview === gImg) ? 'border-brand-teal ring-2 ring-brand-teal/40 shadow-sm' : 'border-brand-border/70 hover:border-slate-400 opacity-80 hover:opacity-100'">
                                                    <img :src="gImg" class="w-full h-full object-cover">
                                                    <!-- 대표사진 뱃지 -->
                                                    <template x-if="form.image_url === gImg">
                                                        <span class="absolute top-0.5 left-0.5 bg-brand-teal text-white text-[8px] font-black px-1 rounded shadow">대표</span>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- 카드 텍스트 정보 (index.html 카드와 동일) -->
                                <div class="p-4 space-y-2.5 bg-brand-cardBg">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[10px] font-mono text-brand-tealLight font-bold" x-text="form.sku || 'SKU-DH-...' "></span>
                                        <span class="text-[10px] text-brand-textMuted font-medium" x-text="form.category || 'Category'"></span>
                                    </div>
                                    <h4 class="font-bold text-white text-sm leading-snug truncate" x-text="form.name || '제품명을 입력하세요'"></h4>
                                    
                                    <!-- 제품 설명 실시간 미리보기 -->
                                    <div class="space-y-1">
                                        <span class="text-[9px] text-slate-400 uppercase tracking-wider font-bold block">Description Preview</span>
                                        <p class="text-xs text-brand-textMuted line-clamp-2 leading-relaxed bg-brand-inner/70 p-2 rounded-lg border border-brand-border/40 min-h-[44px]"
                                           x-text="form.description || '제품 설명이 여기에 표시됩니다...'"></p>
                                    </div>

                                    <div class="grid grid-cols-2 gap-1.5 text-[10px] text-brand-textMuted font-mono pt-1">
                                        <div class="bg-brand-inner px-2 py-1 rounded border border-brand-border/60 truncate">
                                            Base: <span class="text-slate-200" x-text="form.base || '-'"></span>
                                        </div>
                                        <div class="bg-brand-inner px-2 py-1 rounded border border-brand-border/60 truncate">
                                            Size: <span class="text-slate-200" x-text="form.size || '-'"></span>
                                        </div>
                                        <div class="bg-brand-inner px-2 py-1 rounded border border-brand-border/60 truncate">
                                            Density: <span class="text-slate-200" x-text="form.density || '-'"></span>
                                        </div>
                                        <div class="bg-brand-inner px-2 py-1 rounded border border-brand-border/60 truncate">
                                            Color: <span class="text-slate-200" x-text="form.color || '-'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 하단 가격 표시 바 -->
                            <div class="p-3 bg-brand-inner/80 border-t border-brand-border flex items-center justify-between">
                                <span class="text-[11px] text-slate-400 font-medium">Price (AUD)</span>
                                <span class="text-base font-extrabold text-brand-tealLight font-mono">$<span x-text="Number(form.price || 0).toFixed(2)"></span></span>
                            </div>
                        </div>
                        
                        <p class="text-[11px] text-slate-400 mt-3 text-center flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-circle-info text-brand-tealLight"></i>
                            <span>index.html에 방문자에게 보이는 실제 1:1 크기입니다.</span>
                        </p>
                    </div>

                    <!-- RIGHT COLUMN: 입력 및 수정 폼 -->
                    <div class="lg:col-span-7 space-y-3.5">
                        <!-- 노출 여부 (Website Visibility) 설정 토글 바 -->
                        <div class="bg-brand-inner/70 p-3 rounded-xl border border-brand-border flex items-center justify-between">
                            <div>
                                <label class="block font-bold text-slate-200 text-xs flex items-center gap-1.5">
                                    <i class="fa-solid" :class="form.is_visible ? 'fa-eye text-emerald-400' : 'fa-eye-slash text-slate-400'"></i>
                                    <span>Website Visibility (메인페이지 노출 여부)</span>
                                </label>
                                <p class="text-[11px] text-brand-textMuted mt-0.5">
                                    <span x-show="form.is_visible" class="text-emerald-300">✅ 메인페이지(index.html) 방문자에게 제품이 표시됩니다.</span>
                                    <span x-show="!form.is_visible" class="text-amber-300">⚠️ 메인페이지에서 숨겨지며 관리자 콘솔에서만 확인 가능합니다.</span>
                                </p>
                            </div>
                            <button type="button" 
                                    @click="form.is_visible = form.is_visible ? 0 : 1"
                                    :class="form.is_visible ? 'bg-emerald-600 hover:bg-emerald-500 text-white' : 'bg-slate-700 hover:bg-slate-600 text-slate-300'"
                                    class="px-3.5 py-2 rounded-lg font-bold text-xs flex items-center gap-1.5 shadow transition-all whitespace-nowrap cursor-pointer">
                                <span class="w-2 h-2 rounded-full" :class="form.is_visible ? 'bg-white animate-pulse' : 'bg-slate-400'"></span>
                                <span x-text="form.is_visible ? 'Visible (노출)' : 'Hidden (숨김)'"></span>
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-300 mb-1">SKU Code</label>
                                <input type="text" x-model="form.sku" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-300 mb-1">Item Name</label>
                                <input type="text" x-model="form.name" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-300 mb-1">Category</label>
                                <select x-model="form.category" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                                    <option value="Men's Toupee">Men's Toupee</option>
                                    <option value="Women's topper">Women's topper</option>
                                    <option value="Human Hair Wig">Human Hair Wig</option>
                                    <option value="Synthetic Wig">Synthetic Wig</option>
                                    <option value="Hair Extension">Hair Extension</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-300 mb-1">Base Construction</label>
                                <input type="text" x-model="form.base" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-300 mb-1">Badge Tag / 제품 구분 (사진 위 표시)</label>
                            <select x-model="form.badge" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal font-semibold">
                                <option value="">None (선택 안함)</option>
                                <option value="New">⭐ New (신상품)</option>
                                <option value="Best Seller">🔥 Best Seller (베스트셀러)</option>
                                <option value="MD's Pick">👑 MD's Pick (MD 추천)</option>
                                <option value="Limited">⚡ Limited (한정판)</option>
                                <option value="Promotion">🎉 Promotion (특가/프로모션)</option>
                            </select>
                        </div>

                        <!-- 제품 설명 텍스트 필드 (Textarea로 넉넉하게 편집 가능) -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block font-bold text-slate-200">
                                    <i class="fa-solid fa-align-left text-brand-tealLight mr-1"></i> Product Description / 제품 설명
                                </label>
                                <span class="text-[11px] text-brand-tealLight font-medium">수정 시 좌측 프리뷰에 실시간 반영</span>
                            </div>
                            <textarea x-model="form.description" 
                                      rows="3" 
                                      placeholder="e.g. 100% human hair, ultra-soft natural look, invisible hairline..." 
                                      class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal text-xs leading-relaxed resize-y"></textarea>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <label class="block font-bold text-slate-300 mb-1">Size</label>
                                <input type="text" x-model="form.size" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-2 text-white outline-none focus:border-brand-teal">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-300 mb-1">Density</label>
                                <input type="text" x-model="form.density" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-2 text-white outline-none focus:border-brand-teal">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-300 mb-1">Color</label>
                                <input type="text" x-model="form.color" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-2 text-white outline-none focus:border-brand-teal">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-300 mb-1">Price (AUD)</label>
                                <input type="number" step="0.01" x-model="form.price" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-300 mb-1">Stock Quantity</label>
                                <input type="number" x-model="form.stockQty" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                            </div>
                        </div>

                        <!-- MULTI-IMAGE GALLERY MANAGEMENT (다중 이미지 등록 & 대표사진 설정 & 한 줄에 3개씩 표시) -->
                        <div class="bg-brand-inner/70 p-3.5 rounded-xl border border-brand-border space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="block font-bold text-slate-200 text-xs flex items-center gap-2">
                                    <i class="fa-solid fa-images text-brand-tealLight"></i>
                                    <span>Product Gallery & Main Photo (다중 이미지 등록 및 대표사진 설정)</span>
                                </label>
                                <span class="text-[11px] text-brand-tealLight font-mono" x-show="form.gallery_images && form.gallery_images.length > 0">
                                    등록된 사진: <strong x-text="form.gallery_images.length"></strong>장
                                </span>
                            </div>

                            <!-- 파일 다중 업로드 & URL 직접 입력 -->
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5 items-end">
                                <div class="md:col-span-6">
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">
                                        <i class="fa-solid fa-cloud-arrow-up text-brand-tealLight mr-1"></i> 파일 다중 업로드 (여러 개 동시 선택 가능)
                                    </label>
                                    <input type="file" 
                                           accept="image/*" 
                                           multiple 
                                           @change="handleMultipleFileSelect($event)" 
                                           class="w-full text-slate-300 text-xs file:mr-2 file:py-1.5 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:bg-brand-teal/20 file:text-brand-tealLight file:border file:border-brand-teal/30 file:cursor-pointer hover:file:bg-brand-teal/30">
                                </div>

                                <div class="md:col-span-6">
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">
                                        <i class="fa-solid fa-link text-brand-tealLight mr-1"></i> 웹 이미지 URL 추가
                                    </label>
                                    <div class="flex gap-1.5">
                                        <input type="text" 
                                               x-model="newGalleryUrl" 
                                               @keydown.enter.prevent="addGalleryImageUrl()" 
                                               placeholder="https://... 이미지 주소 입력" 
                                               class="flex-1 bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1.5 text-white outline-none focus:border-brand-teal text-xs">
                                        <button type="button" 
                                                @click="addGalleryImageUrl()" 
                                                class="px-3 py-1.5 bg-brand-teal/20 hover:bg-brand-teal/30 border border-brand-teal/40 text-brand-tealLight rounded-lg text-xs font-bold whitespace-nowrap transition-all">
                                            + 추가
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- 업로드 중 인디케이터 -->
                            <div x-show="uploadingGallery" x-cloak class="p-2.5 bg-brand-teal/10 border border-brand-teal/30 rounded-lg text-brand-tealLight text-xs flex items-center gap-2">
                                <i class="fa-solid fa-spinner fa-spin text-sm"></i>
                                <span>이미지 업로드 중입니다... 잠시만 기다려주세요.</span>
                            </div>

                            <!-- 다중 등록된 사진 목록: 한 줄에 3개씩 그리드 표시 & 대표사진 선택 -->
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[11px] font-bold text-slate-300 flex items-center gap-1.5">
                                        <i class="fa-solid fa-grip text-brand-tealLight"></i>
                                        <span>등록된 사진 (한 줄에 3개씩 정렬 · 대표사진을 선택하세요)</span>
                                    </span>
                                    <span class="text-[10px] text-slate-400">클릭하거나 '대표 설정' 버튼으로 대표사진 지정</span>
                                </div>

                                <!-- 3개씩 표시 그리드 -->
                                <template x-if="form.gallery_images && form.gallery_images.length > 0">
                                    <div class="grid grid-cols-3 gap-2.5">
                                        <template x-for="(imgUrl, idx) in form.gallery_images" :key="idx">
                                            <div @click="previewGalleryImage(imgUrl)"
                                                 class="relative aspect-square rounded-xl overflow-hidden border bg-brand-darkBg group transition-all cursor-pointer"
                                                 :class="form.image_url === imgUrl ? 'border-2 border-brand-teal ring-2 ring-brand-teal/40 shadow-lg' : 'border-brand-border/80 hover:border-slate-400'">
                                                
                                                <!-- 썸네일 이미지 -->
                                                <img :src="imgUrl" class="w-full h-full object-cover">

                                                <!-- 대표사진 뱃지 (대표사진일 때) -->
                                                <template x-if="form.image_url === imgUrl">
                                                    <div class="absolute top-1.5 left-1.5 bg-brand-teal text-white text-[10px] font-black px-2 py-0.5 rounded-md shadow-md flex items-center gap-1 z-10">
                                                        <i class="fa-solid fa-star text-[9px]"></i>
                                                        <span>대표사진</span>
                                                    </div>
                                                </template>

                                                <!-- 대표로 설정 버튼 (대표사진이 아닐 때) -->
                                                <template x-if="form.image_url !== imgUrl">
                                                    <button type="button" 
                                                            @click.stop="setPrimaryImage(imgUrl)"
                                                            class="absolute bottom-1.5 inset-x-1.5 bg-brand-darkBg/95 hover:bg-brand-teal text-white border border-brand-border/80 text-[10px] font-bold py-1 px-1.5 rounded-md shadow transition-colors flex items-center justify-center gap-1 z-10 opacity-90 group-hover:opacity-100">
                                                        <i class="fa-regular fa-star text-[9px]"></i>
                                                        <span>대표 설정</span>
                                                    </button>
                                                </template>

                                                <!-- 삭제 버튼 -->
                                                <button type="button" 
                                                        @click.stop="removeGalleryImage(idx)" 
                                                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-rose-950/90 text-rose-300 hover:bg-rose-600 hover:text-white border border-rose-500/50 flex items-center justify-center text-xs transition-all shadow z-10" 
                                                        title="이 사진 삭제">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </template>

                                <!-- 등록된 사진이 없을 때 -->
                                <template x-if="!form.gallery_images || form.gallery_images.length === 0">
                                    <div class="p-5 rounded-xl border border-dashed border-brand-border text-center text-slate-400 bg-brand-darkBg/40">
                                        <i class="fa-regular fa-images text-2xl text-slate-500 mb-1.5 block"></i>
                                        <p class="text-xs font-semibold text-slate-300">등록된 사진이 없습니다.</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">상단의 '파일 다중 업로드' 또는 'URL 추가'를 통해 여러 장의 사진을 등록하세요.</p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MODAL FOOTER BUTTONS -->
                <div class="flex justify-between items-center pt-3 border-t border-brand-border">
                    <div>
                        <button type="button" x-show="modalMode === 'edit'" @click="copyAsNewProduct()" class="px-3.5 py-2 bg-indigo-950 hover:bg-indigo-900 border border-indigo-600 text-indigo-200 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-all shadow-sm hover:border-indigo-400">
                            <i class="fa-solid fa-copy text-indigo-400"></i>
                            <span>Copy as New Product (새 제품으로 복사)</span>
                        </button>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-brand-inner border border-brand-border rounded-lg text-slate-300 hover:text-white font-semibold">Cancel</button>
                        <button type="submit" class="px-4 py-2 teal-gradient rounded-lg text-white font-bold" x-text="modalMode === 'edit' ? 'Save Stock' : (copiedNotice ? 'Create Copied Product' : 'Save Stock')"></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- AI HAIRSTYLE MODAL -->
    <div x-show="aiModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/90 backdrop-blur-sm">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl">
            <div class="flex justify-between items-center border-b border-brand-border pb-3">
                <h3 class="font-heading font-bold text-white text-lg" x-text="aiModalMode === 'edit' ? 'Edit AI Hairstyle' : 'Add New AI Hairstyle'"></h3>
                <button @click="aiModalOpen = false" class="text-slate-400 hover:text-white p-1"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <form @submit.prevent="saveAiStyle()" class="space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-300 mb-1">Hairstyle Name (e.g. Crew Cut, Gentleman)</label>
                    <input type="text" x-model="aiForm.name" required placeholder="e.g. Textured Crop" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                </div>
                <div>
                    <label class="block font-bold text-slate-300 mb-1">Tagline / Subtitle (e.g. Clean Short Fade)</label>
                    <input type="text" x-model="aiForm.tag" placeholder="e.g. Modern Layered Fringe" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                </div>
                <div>
                    <label class="block font-bold text-slate-300 mb-1">Category / Gender</label>
                    <select x-model="aiForm.gender" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                        <option value="Men">Men's Style</option>
                        <option value="Women">Women's Style</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-300 mb-1">Option A: Upload New Transparent Overlay Image (PNG or SVG)</label>
                    <input type="file" id="aiFileInput" accept="image/png,image/svg+xml,image/webp,image/jpeg" @change="handleAiFileSelect($event)" class="w-full text-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-teal file:text-white hover:file:bg-teal-600 cursor-pointer">
                    <template x-if="aiSelectedFileName">
                        <div class="mt-2 p-2 rounded-lg bg-emerald-950/90 border border-emerald-700 text-emerald-300 text-[11px] font-bold flex items-center justify-between">
                            <span><i class="fa-solid fa-circle-check mr-1.5 text-emerald-400"></i> New File Attached: <span x-text="aiSelectedFileName" class="underline"></span></span>
                            <button type="button" @click="clearAiSelectedFile()" class="text-rose-400 hover:text-white text-[10px] underline ml-2">Clear File</button>
                        </div>
                    </template>
                    <div class="text-[10px] text-brand-textMuted mt-1">Uploading a new file will automatically replace the existing image URL upon saving.</div>
                </div>
                <div>
                    <label class="block font-bold text-slate-300 mb-1">Option B: Image URL / SVG Data URI</label>
                    <input type="text" x-model="aiForm.overlay_url" :disabled="!!aiSelectedFileName" :class="aiSelectedFileName ? 'opacity-50 bg-slate-900 cursor-not-allowed text-slate-400' : 'bg-brand-darkBg text-white'" :placeholder="aiSelectedFileName ? 'File attached above (URL text box cleared)...' : 'https://example.com/hair.png or data:image/svg+xml;...'" class="w-full border border-brand-border rounded-lg px-3 py-2 outline-none focus:border-brand-teal font-mono text-[11px]">
                    <div x-show="aiSelectedFileName" class="text-[10px] text-amber-400 font-bold mt-1"><i class="fa-solid fa-circle-info mr-1"></i> URL text box cleared & disabled because file "<span x-text="aiSelectedFileName"></span>" is selected above.</div>
                </div>

                <div x-show="aiImagePreview || aiForm.overlay_url" class="p-3 bg-slate-950 border border-brand-border rounded-xl flex items-center gap-3">
                    <div class="w-16 h-16 rounded bg-white p-1 flex items-center justify-center border border-brand-border">
                        <img :src="aiImagePreview || aiForm.overlay_url" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class="text-[11px] text-slate-300 font-bold">Transparent Hair Overlay Preview</div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="aiModalOpen = false" class="px-4 py-2 bg-brand-inner border border-brand-border rounded-lg text-slate-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 teal-gradient rounded-lg text-white font-bold">Save Hairstyle</button>
                </div>
            </form>
        </div>
    </div>

    <!-- BOOKING DETAIL MODAL -->
    <div x-show="bookingDetailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/90 backdrop-blur-sm overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-lg w-full p-6 space-y-5 shadow-2xl my-6" @click.away="closeBookingDetail()">
            <!-- Header -->
            <div class="flex justify-between items-center border-b border-brand-border pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg teal-gradient flex items-center justify-center text-white text-sm shadow">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-white text-base">Fitting Appointment Details</h3>
                        <span class="text-xs font-mono font-bold text-brand-tealLight" x-text="selectedBooking ? '#FIT-' + selectedBooking.id : ''"></span>
                    </div>
                </div>
                <button type="button" @click="closeBookingDetail()" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Body Content -->
            <template x-if="selectedBooking">
                <div class="space-y-4 text-xs">
                    <!-- Status & Time Banner -->
                    <div class="p-3 rounded-xl border flex items-center justify-between"
                         :class="{
                             'bg-amber-950/60 border-amber-600/60 text-amber-200': selectedBooking.status === 'Pending',
                             'bg-emerald-950/60 border-emerald-600/60 text-emerald-200': selectedBooking.status === 'Confirmed',
                             'bg-sky-950/60 border-sky-600/60 text-sky-200': selectedBooking.status === 'Completed',
                             'bg-rose-950/60 border-rose-600/60 text-rose-200': selectedBooking.status === 'Cancelled'
                         }">
                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-wider opacity-80 block">Appointment Date &amp; Time</span>
                            <span class="text-sm font-bold text-white font-mono flex items-center gap-1.5 mt-0.5">
                                <i class="fa-regular fa-calendar-days text-brand-tealLight"></i>
                                <span x-text="selectedBooking.booking_date"></span>
                                <span class="text-slate-400">|</span>
                                <i class="fa-regular fa-clock text-brand-tealLight"></i>
                                <span x-text="selectedBooking.booking_time"></span>
                            </span>
                        </div>
                        <div>
                            <select x-model="selectedBooking.status" 
                                    @change="updateBookingStatus(selectedBooking.id, $event.target.value)"
                                    class="text-xs font-bold rounded-lg px-2.5 py-1.5 outline-none cursor-pointer border bg-brand-darkBg text-white">
                                <option value="Pending">🟡 Pending</option>
                                <option value="Confirmed">🟢 Confirmed</option>
                                <option value="Completed">🔵 Completed</option>
                                <option value="Cancelled">🔴 Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Customer Info Grid -->
                    <div class="grid grid-cols-2 gap-3 bg-brand-inner/70 p-3.5 rounded-xl border border-brand-border">
                        <div>
                            <span class="text-slate-400 text-[11px] block">Customer Name</span>
                            <span class="text-white font-bold text-sm" x-text="selectedBooking.customer_name"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 text-[11px] block">Phone / WhatsApp</span>
                            <a :href="'https://wa.me/' + formatWhatsAppPhone(selectedBooking.phone)" target="_blank" class="text-emerald-400 hover:text-emerald-300 font-mono font-bold flex items-center gap-1 mt-0.5">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span x-text="selectedBooking.phone"></span>
                            </a>
                        </div>
                        <div class="col-span-2" x-show="selectedBooking.email">
                            <span class="text-slate-400 text-[11px] block">Email</span>
                            <span class="text-slate-200 font-mono" x-text="selectedBooking.email"></span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-slate-400 text-[11px] block">Selected Service</span>
                            <span class="text-brand-tealLight font-bold" x-text="selectedBooking.service_type"></span>
                        </div>
                    </div>

                    <!-- Notes / Memo -->
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="font-bold text-slate-300">Admin Notes / Remarks</label>
                            <button type="button" @click="saveSelectedBookingNotes()" class="text-brand-tealLight hover:underline text-[11px] font-bold">
                                <i class="fa-solid fa-floppy-disk mr-1"></i>Save Notes
                            </button>
                        </div>
                        <textarea x-model="selectedBooking.notes" 
                                  rows="3" 
                                  placeholder="Customer requirements, toupee base preferences, etc..."
                                  class="w-full bg-brand-darkBg border border-brand-border rounded-lg p-2.5 text-white outline-none focus:border-brand-teal leading-relaxed"></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-2 pt-2 border-t border-brand-border">
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" 
                                    @click="confirmAndWhatsApp(selectedBooking)" 
                                    class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2.5 px-3 rounded-xl transition-all flex items-center justify-center gap-2 shadow-md">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                <span>Confirm & WhatsApp</span>
                            </button>
                            <button type="button" 
                                    @click="addToGoogleCalendar(selectedBooking)" 
                                    class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 px-3 rounded-xl transition-all flex items-center justify-center gap-2 shadow-md">
                                <i class="fa-regular fa-calendar-plus text-sm"></i>
                                <span>Add to Google Cal</span>
                            </button>
                        </div>
                        <div class="flex justify-between items-center pt-1">
                            <button type="button" 
                                    @click="deleteBooking(selectedBooking); closeBookingDetail()" 
                                    class="text-rose-400 hover:text-rose-300 text-xs font-bold flex items-center gap-1.5 px-2 py-1">
                                <i class="fa-solid fa-trash-can"></i> Delete Booking
                            </button>
                            <button type="button" 
                                    @click="closeBookingDetail()" 
                                    class="px-4 py-2 bg-brand-inner hover:bg-slate-700 border border-brand-border text-slate-200 rounded-lg font-bold">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- SALON HOLIDAY & REGULAR OFF-DAYS MODAL -->
    <div x-show="isHolidayModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/90 backdrop-blur-sm overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-2xl w-full p-6 space-y-5 shadow-2xl my-6" @click.away="isHolidayModalOpen = false">
            <!-- Modal Header -->
            <div class="flex justify-between items-center border-b border-brand-border pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-400 border border-amber-500/30 flex items-center justify-center text-base shadow">
                        <i class="fa-solid fa-calendar-xmark"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-white text-base sm:text-lg">Salon Holiday & Regular Off-Day Settings (휴무일 설정)</h3>
                        <p class="text-[11px] text-slate-400">Manage weekly recurring closed days and holiday date ranges to block customer bookings.</p>
                    </div>
                </div>
                <button type="button" @click="isHolidayModalOpen = false" class="text-slate-400 hover:text-white p-1.5 transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- SECTION 1: WEEKLY REGULAR OFF-DAYS -->
            <div class="bg-brand-inner/70 border border-brand-border/80 rounded-xl p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-white text-xs flex items-center gap-1.5">
                            <i class="fa-solid fa-repeat text-brand-tealLight"></i>
                            <span>Weekly Regular Off-Days (정기 휴일 설정)</span>
                        </h4>
                        <p class="text-[11px] text-slate-400 mt-0.5">Select days of the week when David Hair Salon is regularly closed:</p>
                    </div>
                    <button type="button" @click="saveRegularOffDays()" :disabled="isSavingClosureRules" class="px-3.5 py-1.5 teal-gradient text-white rounded-lg text-xs font-bold shadow hover:opacity-95 flex items-center gap-1.5">
                        <i class="fa-solid fa-spinner fa-spin" x-show="isSavingClosureRules"></i>
                        <i class="fa-solid fa-check" x-show="!isSavingClosureRules"></i>
                        <span>Save Regular Days</span>
                    </button>
                </div>

                <!-- 7 Days Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-7 gap-2 pt-1">
                    <template x-for="day in [
                        { num: 0, en: 'Sun', ko: '일요일' },
                        { num: 1, en: 'Mon', ko: '월요일' },
                        { num: 2, en: 'Tue', ko: '화요일' },
                        { num: 3, en: 'Wed', ko: '수요일' },
                        { num: 4, en: 'Thu', ko: '목요일' },
                        { num: 5, en: 'Fri', ko: '금요일' },
                        { num: 6, en: 'Sat', ko: '토요일' }
                    ]" :key="day.num">
                        <button type="button" 
                                @click="toggleRegularOffDay(day.num)"
                                class="p-2.5 rounded-xl border text-center transition-all flex flex-col items-center justify-center gap-0.5"
                                :class="isDayRegularOff(day.num) ? 'bg-amber-500/20 border-amber-500/60 text-amber-300 font-bold shadow' : 'bg-brand-darkBg border-brand-border/60 text-slate-400 hover:border-slate-500'">
                            <span class="text-xs uppercase" x-text="day.en"></span>
                            <span class="text-[10px]" x-text="day.ko"></span>
                            <span class="text-[9px] px-1.5 py-0.5 rounded mt-1 font-semibold"
                                  :class="isDayRegularOff(day.num) ? 'bg-amber-500 text-slate-950 font-black' : 'bg-slate-800 text-slate-400'"
                                  x-text="isDayRegularOff(day.num) ? 'OFF' : 'OPEN'"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- SECTION 2: SPECIFIC CLOSURE PERIODS -->
            <div class="bg-brand-inner/70 border border-brand-border/80 rounded-xl p-4 space-y-3">
                <div>
                    <h4 class="font-bold text-white text-xs flex items-center gap-1.5">
                        <i class="fa-solid fa-calendar-days text-amber-400"></i>
                        <span>Special Closure Periods (특정 휴무 기간: 언제부터 언제까지)</span>
                    </h4>
                    <p class="text-[11px] text-slate-400 mt-0.5">Block booking for temporary holidays, vacations, or studio renovations:</p>
                </div>

                <!-- Add Form -->
                <form @submit.prevent="addClosurePeriod()" class="grid grid-cols-1 sm:grid-cols-12 gap-2 bg-brand-darkBg/80 p-3 rounded-lg border border-brand-border/60 text-xs">
                    <div class="sm:col-span-3">
                        <label class="block font-bold text-slate-300 text-[10px] mb-1">Start Date (시작일) *</label>
                        <input type="date" x-model="newClosurePeriod.start_date" required class="w-full bg-brand-inner border border-brand-border rounded px-2.5 py-1.5 text-white outline-none focus:border-brand-teal text-xs">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block font-bold text-slate-300 text-[10px] mb-1">End Date (종료일) *</label>
                        <input type="date" x-model="newClosurePeriod.end_date" required class="w-full bg-brand-inner border border-brand-border rounded px-2.5 py-1.5 text-white outline-none focus:border-brand-teal text-xs">
                    </div>
                    <div class="sm:col-span-4">
                        <label class="block font-bold text-slate-300 text-[10px] mb-1">Reason / Note (사유) *</label>
                        <input type="text" x-model="newClosurePeriod.reason" required placeholder="e.g. Christmas Break, Vacation..." class="w-full bg-brand-inner border border-brand-border rounded px-2.5 py-1.5 text-white outline-none focus:border-brand-teal text-xs">
                    </div>
                    <div class="sm:col-span-2 flex items-end">
                        <button type="submit" :disabled="isSavingClosureRules" class="w-full py-2 bg-brand-teal hover:bg-teal-600 text-white rounded font-bold transition-colors flex items-center justify-center gap-1 shadow">
                            <i class="fa-solid fa-plus text-xs"></i>
                            <span>Add</span>
                        </button>
                    </div>
                </form>

                <!-- List of Active Closure Periods -->
                <div class="space-y-1.5 max-h-48 overflow-y-auto">
                    <div class="text-[10px] font-bold uppercase text-slate-400 tracking-wider">Registered Holiday Periods:</div>
                    
                    <template x-if="!closureRules.closure_periods || closureRules.closure_periods.length === 0">
                        <div class="text-center py-4 text-slate-500 text-xs bg-brand-darkBg/50 rounded border border-dashed border-brand-border">
                            No special closure periods registered. The salon will follow regular weekly off-days.
                        </div>
                    </template>

                    <template x-for="p in closureRules.closure_periods" :key="p.id">
                        <div class="flex items-center justify-between p-2.5 bg-brand-darkBg rounded-lg border border-brand-border text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                <div>
                                    <span class="font-bold text-white font-mono" x-text="p.start_date + ' ~ ' + p.end_date"></span>
                                    <span class="text-amber-300 ml-2 font-medium" x-text="p.reason"></span>
                                </div>
                            </div>
                            <button type="button" @click="deleteClosurePeriod(p)" class="px-2 py-1 bg-rose-950/60 hover:bg-rose-900 border border-rose-500/40 text-rose-300 rounded text-[11px] font-semibold transition-colors flex items-center gap-1">
                                <i class="fa-solid fa-trash-can text-[10px]"></i>
                                <span>Delete</span>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Footer Close -->
            <div class="flex justify-end pt-2 border-t border-brand-border">
                <button type="button" @click="isHolidayModalOpen = false" class="px-4 py-2 bg-brand-inner border border-brand-border rounded-lg text-slate-300 hover:text-white font-semibold text-xs">
                    Close (닫기)
                </button>
            </div>
        </div>
    </div>

    <!-- BOOKING NOTIFICATION SETTINGS MODAL (Telegram & Email) -->
    <div x-show="isNotificationModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/90 backdrop-blur-sm overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-xl w-full p-6 space-y-5 shadow-2xl my-6" @click.away="isNotificationModalOpen = false">
            <div class="flex justify-between items-center border-b border-brand-border pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-sky-500/20 border border-sky-400/40 flex items-center justify-center text-sky-400 text-base shadow">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-white text-base">예약 실시간 알림 설정 (Telegram &amp; Email)</h3>
                        <p class="text-[11px] text-brand-textMuted">고객 예약 신청 시 스마트폰 텔레그램 및 이메일로 즉시 자동 전송</p>
                    </div>
                </div>
                <button type="button" @click="isNotificationModalOpen = false" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="space-y-4 text-xs">
                <!-- 1. Telegram Notification Section -->
                <div class="bg-brand-inner/70 border border-brand-border rounded-xl p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i class="fa-brands fa-telegram text-sky-400 text-base"></i>
                            <span class="font-bold text-white text-sm">텔레그램(Telegram) 푸시 알림</span>
                        </div>
                        <label class="flex items-center gap-1.5 cursor-pointer text-slate-300">
                            <input type="checkbox" x-model="notificationConfig.telegram_enabled" true-value="1" false-value="0" class="rounded bg-brand-cardBg border-brand-border text-teal-500 focus:ring-0">
                            <span class="font-semibold text-xs">알림 켜기</span>
                        </label>
                    </div>

                    <div class="space-y-2.5">
                        <div>
                            <label class="block text-slate-400 text-[11px] mb-1 font-semibold">1) Telegram Bot Token (봇 토큰)</label>
                            <input type="text" x-model="notificationConfig.telegram_bot_token" placeholder="예: 7123456789:AAHxxxxxxxxxxxxxxxxxxxx" class="w-full bg-brand-cardBg border border-brand-border rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-teal-400 font-mono">
                            <div class="text-[10px] text-slate-400 mt-1 flex items-center gap-1">
                                <span>💡 텔레그램 앱에서 <b>@BotFather</b> 검색 ➡️ <b>/newbot</b> 입력 후 발급받은 토큰을 붙여넣으세요.</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-slate-400 text-[11px] mb-1 font-semibold">2) Telegram Chat ID (내 채팅 ID)</label>
                            <input type="text" x-model="notificationConfig.telegram_chat_id" placeholder="예: 123456789" class="w-full bg-brand-cardBg border border-brand-border rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-teal-400 font-mono">
                            <div class="text-[10px] text-slate-400 mt-1 flex items-center gap-1">
                                <span>💡 텔레그램에서 <b>@userinfobot</b> 검색 ➡️ <b>/start</b> 누르면 나오는 Id 숫자를 입력하세요.</span>
                            </div>
                        </div>

                        <div class="pt-1 flex items-center justify-between">
                            <span class="text-[10px] text-amber-300">⚠️ 봇을 만든 후 본인 봇 채팅방에 들어가서 <b>[시작]</b>을 먼저 눌러주셔야 메시지가 도착합니다.</span>
                            <button type="button" @click="testTelegramAlert()" :disabled="isTestingTelegram" class="px-3 py-1.5 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-400/50 text-sky-300 font-bold text-xs flex items-center gap-1.5 cursor-pointer shrink-0">
                                <i class="fa-solid" :class="isTestingTelegram ? 'fa-spinner fa-spin' : 'fa-paper-plane'"></i>
                                <span x-text="isTestingTelegram ? '전송 중...' : '텔레그램 테스트 발송'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 2. Email Notification Section -->
                <div class="bg-brand-inner/70 border border-brand-border rounded-xl p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-teal-400 text-sm"></i>
                            <span class="font-bold text-white text-sm">이메일(Email) 알림</span>
                        </div>
                        <label class="flex items-center gap-1.5 cursor-pointer text-slate-300">
                            <input type="checkbox" x-model="notificationConfig.email_enabled" true-value="1" false-value="0" class="rounded bg-brand-cardBg border-brand-border text-teal-500 focus:ring-0">
                            <span class="font-semibold text-xs">알림 켜기</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-slate-400 text-[11px] mb-1 font-semibold">수신 이메일 주소</label>
                        <div class="flex items-center gap-2">
                            <input type="email" x-model="notificationConfig.notification_email" placeholder="shc9607@gmail.com" class="flex-1 bg-brand-cardBg border border-brand-border rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-teal-400 font-mono">
                            <button type="button" @click="testEmailAlert()" :disabled="isTestingEmail" class="px-3 py-2 rounded-lg bg-teal-500/20 hover:bg-teal-500/30 border border-teal-400/50 text-teal-300 font-bold text-xs flex items-center gap-1.5 cursor-pointer shrink-0">
                                <i class="fa-solid" :class="isTestingEmail ? 'fa-spinner fa-spin' : 'fa-paper-plane'"></i>
                                <span x-text="isTestingEmail ? '전송 중...' : '이메일 테스트 발송'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Save -->
            <div class="flex justify-between items-center pt-3 border-t border-brand-border">
                <span class="text-[11px] text-slate-400">설정을 저장하면 새 예약 시 즉시 발송됩니다.</span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="isNotificationModalOpen = false" class="px-4 py-2 bg-brand-inner border border-brand-border rounded-lg text-slate-300 hover:text-white font-semibold text-xs">
                        취소
                    </button>
                    <button type="button" @click="saveNotificationConfig()" :disabled="isSavingNotificationConfig" class="px-4 py-2 teal-gradient rounded-lg text-white font-bold text-xs shadow hover:opacity-95 flex items-center gap-1.5">
                        <i class="fa-solid" :class="isSavingNotificationConfig ? 'fa-spinner fa-spin' : 'fa-check'"></i>
                        <span x-text="isSavingNotificationConfig ? '저장 중...' : '설정 저장 (Save)'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- NEW BOOKING MANUAL MODAL -->
    <div x-show="newBookingModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/90 backdrop-blur-sm overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl my-6" @click.away="newBookingModalOpen = false">
            <div class="flex justify-between items-center border-b border-brand-border pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg teal-gradient flex items-center justify-center text-white text-sm shadow">
                        <i class="fa-solid fa-calendar-plus"></i>
                    </div>
                    <h3 class="font-heading font-bold text-white text-base">Add New Fitting Appointment</h3>
                </div>
                <button type="button" @click="newBookingModalOpen = false" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form @submit.prevent="submitNewBooking()" class="space-y-3.5 text-xs">
                <div>
                    <label class="block font-bold text-slate-300 mb-1">Customer Full Name *</label>
                    <input type="text" x-model="newBookingForm.customer_name" required placeholder="e.g. David Kim" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Phone / WhatsApp *</label>
                        <input type="text" x-model="newBookingForm.phone" required placeholder="+61 412 345 678" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal font-mono">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Email (Optional)</label>
                        <input type="email" x-model="newBookingForm.email" placeholder="customer@example.com" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal font-mono">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">Fitting Service *</label>
                    <select x-model="newBookingForm.service_type" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                        <option value="Free Consultation (15 mins)">Free Consultation (15 mins)</option>
                        <option value="Collecting Order and Fitting (45 mins)">Collecting Order and Fitting (45 mins)</option>
                        <option value="Maintenance (60 min)">Maintenance (60 min)</option>
                        <option value="Cleaning Hair Piece (30 min)">Cleaning Hair Piece (30 min)</option>
                        <option value="Rebonding & Cut (90 mins)">Rebonding & Cut (90 mins)</option>
                        <option value="Free Consultation & Hairline Assessment ($0 Free)">Free Consultation & Hairline Assessment ($0 Free)</option>
                        <option value="Cut-in Professional ($150 AUD)">Cut-in Professional ($150 AUD)</option>
                        <option value="Bonding Tape 2-3 weeks ($50 AUD)">Bonding Tape 2-3 weeks ($50 AUD)</option>
                        <option value="Bonding Tape + Lace Glue 3-4 weeks ($70 AUD)">Bonding Tape + Lace Glue 3-4 weeks ($70 AUD)</option>
                        <option value="Bonding (Full Glue 4-5 weeks) ($90 AUD)">Bonding (Full Glue 4-5 weeks) ($90 AUD)</option>
                        <option value="Daily Clip and Tape ($30 AUD)">Daily Clip and Tape ($30 AUD)</option>
                        <option value="Maintenance Hair Cut ($20 AUD)">Maintenance Hair Cut ($20 AUD)</option>
                        <option value="Shampoo ($20 AUD)">Shampoo ($20 AUD)</option>
                        <option value="Unit Shampoo and Treatment ($30 AUD)">Unit Shampoo and Treatment ($30 AUD)</option>
                        <option value="Colour From ($50 AUD)">Colour From ($50 AUD)</option>
                        <option value="Perm From ($50 AUD)">Perm From ($50 AUD)</option>
                        <option value="Bleached Knots (Natural Frontal Hairline) ($35 AUD)">Bleached Knots (Natural Frontal Hairline) ($35 AUD)</option>
                        <option value="Root Shadowing / Transition Color ($40 AUD)">Root Shadowing / Transition Color ($40 AUD)</option>
                        <option value="Rush Factory Production (5~6 Weeks) ($80 AUD)">Rush Factory Production (5~6 Weeks) ($80 AUD)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Booking Date *</label>
                        <input type="date" x-model="newBookingForm.booking_date" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal font-mono">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Booking Time *</label>
                        <select x-model="newBookingForm.booking_time" required class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal font-mono">
                            <option value="08:00 AM">08:00 AM</option>
                            <option value="09:00 AM">09:00 AM</option>
                            <option value="10:00 AM">10:00 AM</option>
                            <option value="11:00 AM">11:00 AM</option>
                            <option value="12:00 PM">12:00 PM</option>
                            <option value="01:00 PM">01:00 PM</option>
                            <option value="02:00 PM">02:00 PM</option>
                            <option value="03:00 PM">03:00 PM</option>
                            <option value="04:00 PM">04:00 PM</option>
                            <option value="05:00 PM">05:00 PM</option>
                            <option value="06:00 PM">06:00 PM</option>
                            <option value="07:00 PM">07:00 PM</option>
                            <option value="08:00 PM">08:00 PM</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">Consultation Notes</label>
                    <textarea x-model="newBookingForm.notes" rows="2" placeholder="Customer requests or specifications..." class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-brand-border">
                    <button type="button" @click="newBookingModalOpen = false" class="px-4 py-2 bg-brand-inner border border-brand-border rounded-lg text-slate-300 hover:text-white font-semibold">Cancel</button>
                    <button type="submit" class="px-5 py-2 teal-gradient rounded-lg text-white font-bold shadow-md">Create Booking</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MEMBER PROFILE MODAL (ADD / EDIT) -->
    <div x-show="isMemberModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/90 backdrop-blur-sm overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-2xl w-full p-6 space-y-4 shadow-2xl my-6" @click.away="isMemberModalOpen = false">
            <div class="flex justify-between items-center border-b border-brand-border pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg teal-gradient flex items-center justify-center text-white text-sm shadow">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <h3 class="font-heading font-bold text-white text-lg" x-text="memberModalMode === 'edit' ? 'Edit Member Profile' : 'Add New Member'"></h3>
                    <span x-show="memberModalMode === 'edit'" class="text-[11px] bg-brand-inner border border-brand-border px-2 py-0.5 rounded text-brand-tealLight font-mono" x-text="memberForm.member_code"></span>
                </div>
                <button type="button" @click="isMemberModalOpen = false" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form @submit.prevent="saveMember()" class="space-y-4 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Full Name *</label>
                        <input type="text" x-model="memberForm.full_name" required placeholder="John Smith" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Email Address *</label>
                        <input type="email" x-model="memberForm.email" required placeholder="client@example.com" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Phone / WhatsApp</label>
                        <input type="text" x-model="memberForm.phone" placeholder="+61 412 345 678" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">
                            <span x-text="memberModalMode === 'edit' ? 'Change Password (Leave blank to keep)' : 'Password *'"></span>
                        </label>
                        <input type="password" x-model="memberForm.password" :required="memberModalMode === 'add'" placeholder="••••••••" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Hair System Specification</label>
                        <select x-model="memberForm.hair_system_type" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                            <option value="Full Skin System (0.03mm)">Full Skin System (0.03mm)</option>
                            <option value="Full Swiss Lace">Full Swiss Lace</option>
                            <option value="Lace Front + PU Perimeter">Lace Front + PU Perimeter</option>
                            <option value="Silk Top System">Silk Top System</option>
                            <option value="CNC Premier Virgin Hair">CNC Premier Virgin Hair</option>
                            <option value="Women Silk Topper">Women Silk Topper</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Membership Tier</label>
                        <select x-model="memberForm.tier" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal font-semibold">
                            <option value="Bronze">Bronze Tier ($0 - $499)</option>
                            <option value="Silver">Silver Tier ($500 - $1,499)</option>
                            <option value="Gold">Gold Tier ($1,500 - $2,999)</option>
                            <option value="VIP Partner">VIP Partner Tier ($3,000+)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Total Spent ($ AUD)</label>
                        <input type="number" step="0.01" min="0" x-model="memberForm.total_spent" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Salon Visits</label>
                        <input type="number" min="0" x-model="memberForm.visit_count" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Loyalty Points</label>
                        <input type="number" min="0" x-model="memberForm.points" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Account Status</label>
                        <select x-model="memberForm.status" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                            <option value="Active">🟢 Active</option>
                            <option value="Inactive">⚪ Inactive</option>
                            <option value="Suspended">🔴 Suspended</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Referred By (Referral Code)</label>
                        <input type="text" x-model="memberForm.referred_by" placeholder="e.g. DH-REF-ABC1" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">Consultation / Fitting Notes</label>
                    <textarea x-model="memberForm.notes" rows="2" placeholder="Custom base measurements, haircut preferences, skin sensitivity notes..." class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal leading-relaxed"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-brand-border">
                    <button type="button" @click="isMemberModalOpen = false" class="px-4 py-2 bg-brand-inner border border-brand-border rounded-lg text-slate-300 hover:text-white font-semibold">Cancel</button>
                    <button type="submit" class="px-5 py-2 teal-gradient rounded-lg text-white font-bold shadow-md">
                        <span x-text="memberModalMode === 'edit' ? 'Save Changes' : 'Create Member'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- RECORD CLIENT ACTIVITY MODAL (PURCHASE / SERVICE / POINTS) -->
    <div x-show="isRecordModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/90 backdrop-blur-sm overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-2xl my-6" @click.away="isRecordModalOpen = false">
            <div class="flex justify-between items-center border-b border-brand-border pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg teal-gradient flex items-center justify-center text-white text-sm shadow">
                        <i class="fa-solid fa-plus-minus"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-white text-base">Record Activity &amp; Performance</h3>
                        <p class="text-[11px] text-slate-400" x-text="selectedMemberForRecord ? selectedMemberForRecord.full_name + ' (' + selectedMemberForRecord.member_code + ')' : ''"></p>
                    </div>
                </div>
                <button type="button" @click="isRecordModalOpen = false" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form @submit.prevent="submitMemberRecord()" class="space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-300 mb-1">Activity / Transaction Type *</label>
                    <select x-model="recordForm.type" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                        <option value="purchase">🛍️ Toupee / Product Purchase (Increases Spent &amp; Tiers)</option>
                        <option value="service">✂️ Salon Fitting &amp; Maintenance Service (Increases Visits)</option>
                        <option value="points_add">🎁 Loyalty Bonus Points Award</option>
                        <option value="points_redeem">🏷️ Points Redemption (Discount applied)</option>
                        <option value="referral">🤝 Referral Performance Reward (+Points)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-300 mb-1">Description / Service Title *</label>
                    <input type="text" x-model="recordForm.title" required placeholder="e.g. Full Skin System #0.03mm or Re-bond Service" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white outline-none focus:border-brand-teal">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Amount ($ AUD)</label>
                        <input type="number" step="0.01" min="0" x-model="recordForm.amount" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                        <p class="text-[10px] text-slate-400 mt-1">Added to member's total spending</p>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Points Delta (+ or -)</label>
                        <input type="number" step="1" x-model="recordForm.points_delta" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono outline-none focus:border-brand-teal">
                        <p class="text-[10px] text-slate-400 mt-1">e.g. +100 for earn, -200 for redeem</p>
                    </div>
                </div>

                <div class="p-3 rounded-lg bg-brand-inner/80 border border-brand-border text-[11px] text-slate-300 space-y-1">
                    <div class="font-bold text-brand-tealLight flex items-center gap-1.5">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <span>Automatic Tier Progression</span>
                    </div>
                    <p class="text-slate-400">
                        When total spending reaches thresholds, the membership tier automatically promotes:
                        Silver ($500+), Gold ($1,500+), VIP Partner ($3,000+).
                    </p>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-brand-border">
                    <button type="button" @click="isRecordModalOpen = false" class="px-4 py-2 bg-brand-inner border border-brand-border rounded-lg text-slate-300 hover:text-white font-semibold">Cancel</button>
                    <button type="submit" class="px-5 py-2 teal-gradient rounded-lg text-white font-bold shadow-md">Record Activity</button>
                </div>
            </form>
        </div>
    </div>

    <!-- PERFORMANCE HISTORY MODAL -->
    <div x-show="isHistoryModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-brand-darkBg/90 backdrop-blur-sm overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-2xl w-full p-6 space-y-4 shadow-2xl my-6" @click.away="closeHistoryModal()">
            <div class="flex justify-between items-center border-b border-brand-border pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-sky-600 flex items-center justify-center text-white text-sm shadow">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-white text-base">Client Performance &amp; Activity Log</h3>
                        <p class="text-[11px] text-slate-400" x-text="selectedMemberHistory ? selectedMemberHistory.full_name + ' (' + selectedMemberHistory.member_code + ')' : ''"></p>
                    </div>
                </div>
                <button type="button" @click="closeHistoryModal()" class="text-slate-400 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <template x-if="selectedMemberHistory">
                <div class="space-y-4">
                    <div class="grid grid-cols-3 gap-3 bg-brand-inner p-3 rounded-xl border border-brand-border text-center text-xs">
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Current Tier</span>
                            <span class="font-bold text-amber-300 mt-0.5 block" x-text="selectedMemberHistory.tier"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Total Spent</span>
                            <span class="font-bold text-brand-tealLight font-mono mt-0.5 block">$<span x-text="Number(selectedMemberHistory.total_spent || 0).toLocaleString('en-AU', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Points Balance</span>
                            <span class="font-bold text-sky-300 font-mono mt-0.5 block" x-text="Number(selectedMemberHistory.points || 0).toLocaleString() + ' Pts'"></span>
                        </div>
                    </div>

                    <div class="border border-brand-border rounded-xl overflow-hidden max-h-72 overflow-y-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-brand-inner/90 text-brand-textMuted uppercase tracking-wider text-[10px] border-b border-brand-border sticky top-0">
                                <tr>
                                    <th class="py-2.5 px-3">Date</th>
                                    <th class="py-2.5 px-3">Type</th>
                                    <th class="py-2.5 px-3">Title / Description</th>
                                    <th class="py-2.5 px-3 text-right">Amount</th>
                                    <th class="py-2.5 px-3 text-right">Points</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border/60">
                                <template x-if="memberRecordsList.length === 0">
                                    <tr>
                                        <td colspan="5" class="text-center py-8 text-slate-400">
                                            <span>No activity records recorded yet.</span>
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="r in memberRecordsList" :key="r.id">
                                    <tr class="hover:bg-brand-inner/30">
                                        <td class="py-2.5 px-3 font-mono text-[10px] text-slate-400" x-text="r.created_at ? r.created_at.substring(0, 16) : '-'"></td>
                                        <td class="py-2.5 px-3">
                                            <span class="text-[10px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded"
                                                  :class="{
                                                      'bg-emerald-950 text-emerald-300 border border-emerald-800': r.type === 'purchase',
                                                      'bg-purple-950 text-purple-300 border border-purple-800': r.type === 'service',
                                                      'bg-sky-950 text-sky-300 border border-sky-800': r.type === 'points_add',
                                                      'bg-rose-950 text-rose-300 border border-rose-800': r.type === 'points_redeem',
                                                      'bg-amber-950 text-amber-300 border border-amber-800': r.type === 'referral'
                                                  }" x-text="r.type"></span>
                                        </td>
                                        <td class="py-2.5 px-3 text-slate-200" x-text="r.title"></td>
                                        <td class="py-2.5 px-3 text-right font-mono font-bold" :class="Number(r.amount) > 0 ? 'text-brand-tealLight' : 'text-slate-400'" x-text="Number(r.amount) > 0 ? '$' + Number(r.amount).toFixed(2) : '-'"></td>
                                        <td class="py-2.5 px-3 text-right font-mono font-bold" :class="Number(r.points_delta) >= 0 ? 'text-emerald-400' : 'text-rose-400'" x-text="(Number(r.points_delta) >= 0 ? '+' : '') + Number(r.points_delta)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

            <div class="flex justify-end pt-2 border-t border-brand-border">
                <button type="button" @click="closeHistoryModal()" class="px-4 py-2 bg-brand-inner border border-brand-border rounded-lg text-slate-300 hover:text-white font-semibold text-xs">Close</button>
            </div>
        </div>
    </div>

    <!-- INVOICE CREATE / EDIT MODAL -->
    <div x-show="isInvoiceModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-brand-darkBg/90 backdrop-blur-sm overflow-y-auto">
        <div class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-4xl w-full p-5 sm:p-7 space-y-5 shadow-2xl my-6 max-h-[92vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="flex justify-between items-center border-b border-brand-border pb-3.5">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl teal-gradient flex items-center justify-center text-white text-base shadow">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-white text-lg tracking-tight" x-text="invoiceModalMode === 'edit' ? 'Edit Tax Invoice / Receipt' : 'Create Tax Invoice / Receipt'"></h3>
                        <span class="text-[11px] text-brand-textMuted">Issue professional tax invoice &amp; receipt with live calculations</span>
                    </div>
                </div>
                <button type="button" @click="isInvoiceModalOpen = false" class="text-slate-400 hover:text-white p-1.5 transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body Form -->
            <form @submit.prevent="saveInvoice()" class="space-y-5 text-xs">
                <!-- Row 1: Invoice Meta -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 bg-brand-inner/70 p-3.5 rounded-xl border border-brand-border/80">
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Invoice / Receipt #</label>
                        <div class="relative">
                            <input type="text" x-model="invoiceForm.invoice_number" required
                                class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono text-xs outline-none focus:border-brand-teal">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Document Type</label>
                        <select x-model="invoiceForm.invoice_type" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white text-xs outline-none focus:border-brand-teal">
                            <option value="Tax Invoice">Tax Invoice</option>
                            <option value="Invoice">Invoice</option>
                            <option value="Receipt">Receipt (Payment Received)</option>
                            <option value="Quote">Quote / Estimate</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Issue Date</label>
                        <input type="date" x-model="invoiceForm.invoice_date" required
                            class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono text-xs outline-none focus:border-brand-teal">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Due Date (Optional)</label>
                        <input type="date" x-model="invoiceForm.due_date"
                            class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono text-xs outline-none focus:border-brand-teal">
                    </div>
                </div>

                <!-- Row 2: Customer Information -->
                <div class="bg-brand-inner/70 p-3.5 rounded-xl border border-brand-border/80 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-brand-border/60 pb-2">
                        <span class="font-bold text-brand-tealLight uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                            <i class="fa-solid fa-user-tag"></i> Customer Information
                        </span>
                        <!-- Quick Member Select Dropdown -->
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400 text-[11px]">Quick Member:</span>
                            <select @change="onSelectMemberDropdown($event.target.value)" class="bg-brand-darkBg border border-brand-border rounded-lg px-2.5 py-1 text-slate-200 text-xs outline-none focus:border-brand-teal">
                                <option value="">-- Select Member / VIP --</option>
                                <template x-for="m in members" :key="m.id">
                                    <option :value="m.id" x-text="m.full_name + ' (' + (m.phone || m.email) + ')'"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Customer Name <span class="text-rose-400">*</span></label>
                            <input type="text" x-model="invoiceForm.customer_name" required placeholder="e.g. John Smith"
                                class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white text-xs outline-none focus:border-brand-teal">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Mobile / Phone</label>
                            <input type="text" x-model="invoiceForm.customer_phone" placeholder="e.g. 0433 484 882"
                                class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono text-xs outline-none focus:border-brand-teal">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Email (Optional)</label>
                            <input type="email" x-model="invoiceForm.customer_email" placeholder="customer@example.com"
                                class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white text-xs outline-none focus:border-brand-teal">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Payment Method</label>
                            <select x-model="invoiceForm.payment_method" 
                                @change="if (invoiceForm.payment_method === 'Cash' && invoiceForm.invoice_type === 'Tax Invoice') { invoiceForm.invoice_type = 'Invoice'; } else if (invoiceForm.payment_method !== 'Cash' && invoiceForm.invoice_type === 'Invoice') { invoiceForm.invoice_type = 'Tax Invoice'; }"
                                class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white text-xs outline-none focus:border-brand-teal">
                                <option value="Card / EFTPOS">Card / EFTPOS</option>
                                <option value="Cash">Cash</option>
                                <option value="Bank Transfer">Bank Transfer (EFT)</option>
                                <option value="Afterpay">Afterpay / Zip</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Payment Status</label>
                            <select x-model="invoiceForm.status" class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white text-xs outline-none focus:border-brand-teal font-semibold">
                                <option value="Paid">Paid (Full)</option>
                                <option value="Unpaid / Due">Unpaid / Due</option>
                                <option value="Partial">Partial Payment</option>
                                <option value="Quote">Quote / Draft</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Address / Note (Optional)</label>
                            <input type="text" x-model="invoiceForm.customer_address" placeholder="e.g. Springvale VIC"
                                class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white text-xs outline-none focus:border-brand-teal">
                        </div>
                    </div>
                </div>

                <!-- Row 3: Multi-Item Entry Section -->
                <div class="bg-brand-inner/70 p-3.5 rounded-xl border border-brand-border/80 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-brand-border/60 pb-2.5">
                        <span class="font-bold text-brand-tealLight uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                            <i class="fa-solid fa-list-check"></i> Products &amp; Services Line Items
                        </span>

                        <!-- Quick Presets -->
                        <div class="flex flex-wrap items-center gap-2">
                        <div class="flex justify-between items-center pt-2 border-t border-brand-border text-white">
                            <span class="font-heading font-bold text-sm sm:text-base">Grand Total:</span>
                            <div class="text-right">
                                <div class="font-mono font-black text-lg sm:text-xl text-emerald-400">
                                    AUD $<span x-text="computedInvoiceTotal.toFixed(2)"></span>
                                </div>
                                <span class="text-[10px] text-slate-400" x-text="invoiceForm.payment_method === 'Cash' ? '(No GST Applied)' : (invoiceForm.tax_included ? '(Inclusive of 10% GST)' : '(Plus 10% GST)')"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="flex items-center justify-between pt-3 border-t border-brand-border">
                    <button type="button" @click="isInvoiceModalOpen = false"
                        class="px-4 py-2 bg-brand-inner border border-brand-border rounded-lg text-slate-300 hover:text-white font-semibold">
                        Cancel
                    </button>
                    <div class="flex items-center gap-2">
                        <button type="submit" :disabled="isSavingInvoice"
                            class="teal-gradient hover:opacity-95 text-white px-5 py-2.5 rounded-xl font-bold uppercase tracking-wider text-xs shadow-lg transition-all flex items-center gap-2 disabled:opacity-50">
                            <i class="fa-solid fa-floppy-disk" :class="{ 'fa-spin': isSavingInvoice }"></i>
                            <span x-text="isSavingInvoice ? 'Saving to MySQL...' : (invoiceModalMode === 'edit' ? 'Update Invoice' : 'Save Invoice & Generate')"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- INVOICE & RECEIPT PRINT / PREVIEW MODAL -->
    <div id="printable-invoice-modal" x-show="isInvoicePrintModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-brand-darkBg/95 backdrop-blur-md overflow-y-auto">
        <div class="max-w-4xl w-full my-6 space-y-4">
            <!-- Modal Action Bar (Hidden during print) -->
            <div class="no-print bg-brand-cardBg border border-brand-border rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3 shadow-xl">
                <div class="flex items-center gap-3">
                    <!-- Quick Back to List Button -->
                    <button type="button" @click="isInvoicePrintModalOpen = false; activeTab = 'invoices';"
                        class="px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white rounded-xl text-xs font-bold border border-brand-border flex items-center gap-2 transition cursor-pointer shadow-sm"
                        title="Back to Invoices List">
                        <i class="fa-solid fa-arrow-left text-brand-tealLight"></i>
                        <span>Back to List</span>
                    </button>

                    <div class="w-10 h-10 rounded-xl teal-gradient flex items-center justify-center text-white text-lg shadow">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <div class="font-heading font-bold text-white text-base flex items-center gap-2">
                            <span>Receipt / Invoice Preview</span>
                            <span class="text-xs font-mono text-brand-tealLight" x-text="selectedInvoice ? '#' + selectedInvoice.invoice_number : ''"></span>
                        </div>
                        <span class="text-[11px] text-brand-textMuted">Ready to print, download PDF, or dispatch via WhatsApp / Telegram</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <!-- Print Button -->
                    <button type="button" @click="printInvoice()"
                        class="px-4 py-2 bg-brand-teal hover:bg-teal-600 text-white rounded-xl font-bold text-xs flex items-center gap-1.5 shadow transition-all cursor-pointer">
                        <i class="fa-solid fa-print"></i>
                        <span>Print</span>
                    </button>

                    <!-- PDF Download Button -->
                    <button type="button" @click="downloadInvoicePdf()"
                        class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-xs flex items-center gap-1.5 shadow transition-all cursor-pointer">
                        <i class="fa-solid fa-file-pdf"></i>
                        <span>PDF</span>
                    </button>

                    <!-- WhatsApp Button -->
                    <button type="button" @click="sendWhatsAppInvoice(selectedInvoice)"
                        class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs flex items-center gap-1.5 shadow transition-all cursor-pointer">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>WhatsApp</span>
                    </button>

                    <!-- Telegram Button -->
                    <button type="button" @click="sendTelegramInvoice(selectedInvoice)" :disabled="isSendingTelegramInvoice"
                        class="px-3.5 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-bold text-xs flex items-center gap-1.5 shadow transition-all cursor-pointer disabled:opacity-50">
                        <i class="fa-brands fa-telegram text-sm" :class="{ 'fa-spin': isSendingTelegramInvoice }"></i>
                        <span>Telegram</span>
                    </button>

                    <!-- Copy Text Button -->
                    <button type="button" @click="copyInvoiceText(selectedInvoice)"
                        class="px-3 py-2 bg-brand-inner hover:bg-slate-800 text-slate-300 border border-brand-border rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer" title="Copy receipt text to clipboard">
                        <i class="fa-solid fa-copy"></i>
                        <span class="hidden sm:inline">Copy Text</span>
                    </button>

                    <!-- Return to List Button -->
                    <button type="button" @click="isInvoicePrintModalOpen = false; activeTab = 'invoices';"
                        class="px-4 py-2 bg-amber-600 hover:bg-amber-500 text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow cursor-pointer">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to List</span>
                    </button>
                </div>
            </div>

            <!-- ACTUAL PRINTABLE INVOICE DOCUMENT (#printable-invoice) -->
            <div id="printable-invoice" class="bg-white text-slate-800 p-8 sm:p-12 rounded-2xl shadow-2xl max-w-3xl mx-auto font-sans leading-relaxed border border-slate-200">
                <template x-if="selectedInvoice">
                    <div class="space-y-8">
                        <!-- Invoice Header -->
                        <div class="flex flex-col sm:flex-row justify-between items-start gap-6 border-b-2 border-slate-900 pb-6">
                            <div class="space-y-1.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center font-heading font-extrabold text-2xl tracking-tight shadow">
                                        DH
                                    </div>
                                    <div>
                                        <h1 class="font-heading text-2xl font-black text-slate-900 tracking-tight leading-none">DAVID HAIR SHOP</h1>
                                        <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider block mt-1">Premium Men &amp; Women's Hair Systems &amp; Salon</span>
                                    </div>
                                </div>
                                <div class="text-xs text-slate-600 space-y-0.5 pt-2">
                                    <div>Shop F16 (Level 1 Springvale Shopping Centre Central),</div>
                                    <div>46-58 Buckingham Ave, Springvale VIC 3171</div>
                                    <div>Phone: <strong>+61 433 484 882</strong> &bull; Email: <strong>shc9607@gmail.com</strong></div>
                                    <div>Web: <strong>www.davidhairshop.com</strong> &bull; ABN: <strong>85 541 218 317</strong></div>
                                </div>
                            </div>

                            <!-- Document Title & Status Stamp -->
                            <div class="text-left sm:text-right space-y-2">
                                <div class="font-heading font-black text-2xl uppercase tracking-wider text-slate-900" 
                                    x-text="(selectedInvoice.payment_method || '').trim().toLowerCase() === 'cash' 
                                        ? ((selectedInvoice.invoice_type || 'INVOICE').replace(/tax\s*/i, '').trim().toUpperCase() || 'INVOICE')
                                        : (selectedInvoice.invoice_type || 'TAX INVOICE')"></div>
                                <div class="inline-block px-3 py-1 rounded-md text-xs font-black uppercase tracking-wider border-2"
                                    :class="{
                                        'border-emerald-600 text-emerald-700 bg-emerald-50': selectedInvoice.status === 'Paid',
                                        'border-rose-600 text-rose-700 bg-rose-50': selectedInvoice.status !== 'Paid' && selectedInvoice.status !== 'Quote',
                                        'border-sky-600 text-sky-700 bg-sky-50': selectedInvoice.status === 'Quote'
                                    }" x-text="selectedInvoice.status === 'Paid' ? 'PAID IN FULL' : selectedInvoice.status">
                                </div>
                            </div>
                        </div>

                        <!-- Meta Info Grid -->
                        <div class="grid grid-cols-2 gap-6 text-xs border-b border-slate-200 pb-6">
                            <!-- Billed To -->
                            <div class="space-y-1">
                                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px] block">BILLED TO:</span>
                                <div class="text-base font-bold text-slate-900" x-text="selectedInvoice.customer_name"></div>
                                <div x-show="selectedInvoice.customer_phone" class="text-slate-700">Tel: <strong x-text="selectedInvoice.customer_phone"></strong></div>
                                <div x-show="selectedInvoice.customer_email" class="text-slate-700" x-text="selectedInvoice.customer_email"></div>
                                <div x-show="selectedInvoice.customer_address" class="text-slate-700" x-text="selectedInvoice.customer_address"></div>
                            </div>

                            <!-- Invoice Details -->
                            <div class="space-y-1 text-right">
                                <span class="font-bold text-slate-400 uppercase tracking-wider text-[10px] block">INVOICE DETAILS:</span>
                                <div>Invoice #: <strong class="font-mono text-slate-900" x-text="selectedInvoice.invoice_number"></strong></div>
                                <div>Date: <strong x-text="selectedInvoice.invoice_date"></strong></div>
                                <div x-show="selectedInvoice.due_date">Due Date: <strong x-text="selectedInvoice.due_date"></strong></div>
                                <div>Payment Method: <strong x-text="selectedInvoice.payment_method || 'Card / EFTPOS'"></strong></div>
                            </div>
                        </div>

                        <!-- Items Table -->
                        <div>
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="border-b-2 border-slate-800 text-slate-900 font-bold uppercase text-[11px]">
                                        <th class="py-2.5 px-2 w-12">#</th>
                                        <th class="py-2.5 px-2">Item &amp; Description</th>
                                        <th class="py-2.5 px-2 text-center w-20">Qty</th>
                                        <th class="py-2.5 px-2 text-right w-28">Unit Price</th>
                                        <th class="py-2.5 px-2 text-right w-28">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <template x-for="(it, i) in (selectedInvoice.items || [])" :key="i">
                                        <tr>
                                            <td class="py-3 px-2 font-mono text-slate-400" x-text="i + 1"></td>
                                            <td class="py-3 px-2">
                                                <div class="font-bold text-slate-900" x-text="it.item_name"></div>
                                                <div x-show="it.description" class="text-[11px] text-slate-500 italic mt-0.5" x-text="it.description"></div>
                                            </td>
                                            <td class="py-3 px-2 text-center font-mono font-medium" x-text="it.quantity"></td>
                                            <td class="py-3 px-2 text-right font-mono" x-text="'$' + Number(it.unit_price).toFixed(2)"></td>
                                            <td class="py-3 px-2 text-right font-mono font-bold text-slate-900" x-text="'$' + Number(it.amount).toFixed(2)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <!-- Calculations Box -->
                        <div class="flex justify-end pt-2">
                            <div class="w-72 space-y-2 text-xs border-t-2 border-slate-900 pt-4">
                                <div class="flex justify-between text-slate-600">
                                    <span>Subtotal:</span>
                                    <span class="font-mono font-bold text-slate-900">$<span x-text="Number(selectedInvoice.subtotal || 0).toFixed(2)"></span></span>
                                </div>
                                <template x-if="Number(selectedInvoice.discount || 0) > 0">
                                    <div class="flex justify-between text-rose-600 font-medium">
                                        <span>Discount:</span>
                                        <span class="font-mono">-$<span x-text="Number(selectedInvoice.discount).toFixed(2)"></span></span>
                                    </div>
                                </template>
                                <template x-if="Number(selectedInvoice.tax_amount || 0) > 0 && (selectedInvoice.payment_method || '').trim().toLowerCase() !== 'cash'">
                                    <div class="flex justify-between text-slate-600">
                                        <span>Includes 10% GST:</span>
                                        <span class="font-mono">$<span x-text="Number(selectedInvoice.tax_amount).toFixed(2)"></span></span>
                                    </div>
                                </template>
                                <div class="flex justify-between text-slate-900 font-bold text-base border-t-2 border-slate-900 pt-2.5">
                                    <span>TOTAL AUD:</span>
                                    <span class="font-mono text-xl text-slate-900">$<span x-text="Number(selectedInvoice.total_amount || 0).toFixed(2)"></span></span>
                                </div>
                            </div>
                        </div>

                        <!-- Notes & Footer Terms -->
                        <div class="border-t border-slate-200 pt-6 space-y-3 text-[11px] text-slate-500 leading-relaxed">
                            <div x-show="selectedInvoice.notes" class="p-3 bg-slate-50 border border-slate-200 rounded-lg text-slate-700">
                                <strong class="block text-slate-900 mb-1">Notes &amp; Instructions:</strong>
                                <span x-text="(selectedInvoice.notes || '').replace(/within 14 days/gi, 'within 7 days')"></span>
                            </div>

                            <div class="space-y-1">
                                <div><strong>Warranty &amp; Complimentary Service:</strong> All custom hair systems fitted at David Hair Shop include 1 complimentary fitting check &amp; styling touch-up within 7 days of appointment.</div>
                                <div><strong>Direct Bank Deposit (if required):</strong> BSB: <strong>083-214</strong> &bull; ACC: <strong>19-869-4174</strong> &bull; Name: <strong>Pink Age Hair</strong></div>
                            </div>

                            <div class="text-center pt-4 text-slate-400 border-t border-slate-100">
                                Thank you for choosing David Hair Shop Springvale &bull; www.davidhairshop.com
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Bottom Action Bar (Hidden during print, easily accessible after scrolling or printing) -->
            <div class="no-print bg-brand-cardBg border border-brand-border rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3 shadow-xl">
                <div class="text-xs text-slate-300 flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <span class="font-bold text-white block">출력 / 검토 완료</span>
                        <span class="text-[11px] text-slate-400">인보이스 <strong class="text-brand-tealLight font-mono" x-text="selectedInvoice ? '#' + selectedInvoice.invoice_number : ''"></strong> 출력이 끝난 후 목록으로 돌아가실 수 있습니다.</span>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <!-- WhatsApp Button -->
                    <button type="button" @click="sendWhatsAppInvoice(selectedInvoice)"
                        class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs flex items-center gap-1.5 shadow transition-all cursor-pointer">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>WhatsApp 전송</span>
                    </button>

                    <!-- Telegram Button -->
                    <button type="button" @click="sendTelegramInvoice(selectedInvoice)" :disabled="isSendingTelegramInvoice"
                        class="px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-bold text-xs flex items-center gap-1.5 shadow transition-all cursor-pointer disabled:opacity-50">
                        <i class="fa-brands fa-telegram text-sm" :class="{ 'fa-spin': isSendingTelegramInvoice }"></i>
                        <span>Telegram 전송</span>
                    </button>

                    <!-- Print Button -->
                    <button type="button" @click="printInvoice()"
                        class="px-4 py-2.5 bg-brand-teal hover:bg-teal-600 text-white rounded-xl font-bold text-xs flex items-center gap-1.5 shadow transition-all cursor-pointer">
                        <i class="fa-solid fa-print"></i>
                        <span>다시 인쇄 (Print)</span>
                    </button>

                    <!-- Back to List Button -->
                    <button type="button" @click="isInvoicePrintModalOpen = false; activeTab = 'invoices';"
                        class="px-5 py-2.5 bg-gradient-to-r from-amber-600 to-amber-500 hover:from-amber-500 hover:to-amber-400 text-white rounded-xl font-bold text-xs flex items-center gap-2 shadow-lg transition-all cursor-pointer">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>인보이스 리스트로 돌아가기 (Back to List)</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- BASE SIZE ADD / EDIT / DELETE MODAL -->
    <div x-show="isBaseSizeModalOpen" x-cloak
         @keydown.escape.window="closeBaseSizeModal()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm overflow-y-auto">
        <div @click.away="closeBaseSizeModal()"
             class="bg-brand-cardBg border border-brand-border rounded-2xl max-w-xl w-full shadow-2xl overflow-hidden my-auto">
            <!-- Modal Header -->
            <div class="px-5 py-4 bg-brand-inner/80 border-b border-brand-border flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl teal-gradient flex items-center justify-center text-white shadow">
                        <i class="fa-solid fa-ruler-combined"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-base text-white"
                            x-text="baseSizeModalMode === 'edit' ? ('Edit Base Size: ' + editingBaseSizeOriginalKey) : 'Add New Base Size (AUD)'"></h3>
                        <p class="text-[11px] text-slate-400">사이즈별 기본가, 프로모션 가격, 배지, 특이사항(Special Note)을 관리합니다.</p>
                    </div>
                </div>
                <button type="button" @click="closeBaseSizeModal()"
                    class="w-8 h-8 rounded-lg bg-brand-darkBg hover:bg-slate-800 border border-brand-border text-slate-400 hover:text-white flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form @submit.prevent="saveBaseSizeModal()" class="p-5 space-y-4 text-xs">
                <!-- Dimensions (Width x Length) -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 items-end">
                    <div>
                        <label class="block text-slate-300 font-bold mb-1">Width (W inch) <span class="text-rose-400">*</span></label>
                        <input type="number" x-model="baseSizeForm.width" min="1" max="30" step="0.5" required placeholder="e.g. 7"
                               class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono font-bold focus:border-brand-teal outline-none">
                    </div>
                    <div>
                        <label class="block text-slate-300 font-bold mb-1">Length (L inch) <span class="text-rose-400">*</span></label>
                        <input type="number" x-model="baseSizeForm.length" min="1" max="30" step="0.5" required placeholder="e.g. 9"
                               class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono font-bold focus:border-brand-teal outline-none">
                    </div>
                    <div class="col-span-2 sm:col-span-1 bg-brand-inner/70 border border-brand-border rounded-lg px-3 py-2 text-center">
                        <div class="text-[10px] text-slate-400 uppercase">Size Key / Sum</div>
                        <div class="font-mono font-bold text-brand-tealLight text-sm"
                             x-text="(baseSizeForm.width && baseSizeForm.length) ? (baseSizeForm.width + 'x' + baseSizeForm.length + ' (' + (parseFloat(baseSizeForm.width) + parseFloat(baseSizeForm.length)) + ' in)') : '—'"></div>
                    </div>
                </div>

                <!-- Display Target Checkboxes (Men / Women Calculator Visibility) -->
                <div class="p-3 rounded-xl bg-brand-inner/70 border border-brand-border space-y-2">
                    <label class="block text-slate-300 font-bold text-xs">Calculator Display Visibility (계산기 Base Size 표시 선택)</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2.5 p-2.5 rounded-lg border cursor-pointer transition-colors"
                               :class="baseSizeForm.show_men ? 'bg-sky-500/15 border-sky-400/50 text-sky-200' : 'bg-brand-darkBg border-brand-border text-slate-400'">
                            <input type="checkbox" x-model="baseSizeForm.show_men" class="w-4 h-4 rounded accent-sky-500 cursor-pointer">
                            <div>
                                <div class="font-bold text-xs">Men's Base Size</div>
                                <div class="text-[10px] opacity-80">남성용 계산기에 표시</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-2.5 p-2.5 rounded-lg border cursor-pointer transition-colors"
                               :class="baseSizeForm.show_women ? 'bg-rose-500/15 border-rose-400/50 text-rose-200' : 'bg-brand-darkBg border-brand-border text-slate-400'">
                            <input type="checkbox" x-model="baseSizeForm.show_women" class="w-4 h-4 rounded accent-rose-500 cursor-pointer">
                            <div>
                                <div class="font-bold text-xs">Women's Base Size</div>
                                <div class="text-[10px] opacity-80">여성용 계산기에 표시</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Base Prices (Men / Women) & Promo Price -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-slate-300 font-bold mb-1">Men's Base Price ($ AUD) <span class="text-rose-400">*</span></label>
                        <input type="number" x-model.number="baseSizeForm.men" min="0" step="10" required
                               class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono font-bold focus:border-brand-teal outline-none">
                    </div>
                    <div>
                        <label class="block text-slate-300 font-bold mb-1">Women's Base Price ($ AUD) <span class="text-rose-400">*</span></label>
                        <input type="number" x-model.number="baseSizeForm.women" min="0" step="10" required
                               class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-mono font-bold focus:border-brand-teal outline-none">
                    </div>
                    <div>
                        <label class="block text-amber-300 font-bold mb-1">Promo Price ($ AUD) <span class="text-slate-500 font-normal">(Optional)</span></label>
                        <div class="relative">
                            <input type="number" x-model="baseSizeForm.promo_price" min="0" step="10" placeholder="Leave empty if none"
                                   class="w-full bg-brand-darkBg border border-amber-500/40 rounded-lg px-3 py-2 text-amber-300 font-mono font-bold focus:border-amber-400 outline-none placeholder-slate-600">
                        </div>
                    </div>
                </div>

                <!-- Badge Input + Quick Preset Chips -->
                <div class="space-y-2">
                    <label class="block text-rose-300 font-bold">Badge <span class="text-slate-500 font-normal">(Optional — shown on calculator chip &amp; quote)</span></label>
                    <input type="text" x-model="baseSizeForm.badge" maxlength="40" placeholder="e.g. Limited Special, Best Seller, Popular, Hot Deal"
                           class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-white font-semibold focus:border-rose-400 outline-none placeholder-slate-600">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-[10px] text-slate-400 mr-1">Quick Pick:</span>
                        <template x-for="presetBadge in ['Limited Special', 'Best Seller', 'Popular', 'Hot Deal', 'New']" :key="presetBadge">
                            <button type="button" @click="baseSizeForm.badge = presetBadge"
                                class="text-[10px] px-2 py-0.5 rounded-full bg-rose-500/15 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 font-bold cursor-pointer transition-colors"
                                x-text="presetBadge"></button>
                        </template>
                        <button type="button" @click="baseSizeForm.badge = ''"
                            class="text-[10px] px-2 py-0.5 rounded-full bg-slate-800 hover:bg-slate-700 border border-slate-600 text-slate-300 cursor-pointer">
                            Clear
                        </button>
                    </div>
                </div>

                <!-- Special Note -->
                <div>
                    <label class="block text-slate-300 font-bold mb-1">Special Note <span class="text-slate-500 font-normal">(Optional — displayed in price table &amp; calculator)</span></label>
                    <textarea x-model="baseSizeForm.special_note" rows="2" maxlength="160"
                              placeholder="e.g. Men's Standard Special Promo, Includes free front contour trim..."
                              class="w-full bg-brand-darkBg border border-brand-border rounded-lg px-3 py-2 text-slate-100 focus:border-brand-teal outline-none placeholder-slate-600 resize-none"></textarea>
                </div>

                <!-- Live Calculator Preview -->
                <div class="p-3 rounded-xl bg-brand-darkBg/90 border border-brand-border/80 space-y-1.5">
                    <div class="text-[10px] font-mono uppercase tracking-wider text-slate-400">Live Calculator Chip Preview</div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-brand-cardBg border border-teal-500/40 text-white font-semibold">
                            <span x-text="(baseSizeForm.width || '?') + '\&quot; × ' + (baseSizeForm.length || '?') + '\&quot;'"></span>
                            <span class="text-slate-400">&bull;</span>
                            <template x-if="Number(baseSizeForm.promo_price) > 0 && Number(baseSizeForm.men) > Number(baseSizeForm.promo_price)">
                                <span class="inline-flex items-center gap-1">
                                    <span class="line-through text-slate-500 font-mono" x-text="'$' + baseSizeForm.men"></span>
                                    <span class="text-amber-300 font-mono font-extrabold" x-text="'$' + baseSizeForm.promo_price"></span>
                                </span>
                            </template>
                            <template x-if="!(Number(baseSizeForm.promo_price) > 0 && Number(baseSizeForm.men) > Number(baseSizeForm.promo_price))">
                                <span class="text-teal-300 font-mono font-bold"
                                      x-text="'$' + (Number(baseSizeForm.promo_price) > 0 ? baseSizeForm.promo_price : (baseSizeForm.men || 0))"></span>
                            </template>
                            <template x-if="baseSizeForm.badge && baseSizeForm.badge.trim() !== ''">
                                <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-rose-500 text-white font-bold" x-text="baseSizeForm.badge"></span>
                            </template>
                        </span>
                    </div>
                    <div x-show="baseSizeForm.special_note && baseSizeForm.special_note.trim() !== ''"
                         class="text-[11px] text-amber-300/90 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-info text-[10px]"></i>
                        <span x-text="baseSizeForm.special_note"></span>
                    </div>
                </div>

                <!-- Modal Footer Buttons -->
                <div class="pt-3 border-t border-brand-border flex items-center justify-between gap-2">
                    <div>
                        <button type="button" x-show="baseSizeModalMode === 'edit'" @click="deleteBaseSize(editingBaseSizeOriginalKey)"
                            class="px-3.5 py-2 rounded-xl bg-rose-950/60 hover:bg-rose-900 border border-rose-700/70 text-rose-200 font-bold text-xs flex items-center gap-1.5 cursor-pointer transition-colors">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Delete Size</span>
                        </button>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="closeBaseSizeModal()"
                            class="px-4 py-2 rounded-xl bg-brand-inner hover:bg-slate-800 border border-brand-border text-slate-300 font-semibold text-xs cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" :disabled="isSavingPricing"
                            class="px-5 py-2 rounded-xl teal-gradient hover:opacity-95 text-white font-bold text-xs shadow-lg flex items-center gap-1.5 cursor-pointer disabled:opacity-50">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span x-text="baseSizeModalMode === 'edit' ? 'Update & Save' : 'Add & Save'"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ALPINE LOGIC -->
    <script>
        function stockManagerApp() {
            return {
                activeTab: 'stock',
                mobileMoreMenuOpen: false,
                isAuthenticated: false,
                isLoggingIn: false,
                loginError: '',
                lang: localStorage.getItem('dh_lang') || 'en',
                setLang(l) {
                    this.lang = l;
                    localStorage.setItem('dh_lang', l);
                },
                currentUser: '',
                showPassword: false,
                loginForm: { email: 'shc9607@gmail.com', password: '' },

                items: [],
                searchQuery: '',
                selectedCategory: 'All',
                selectedVisibility: 'All', // 'All', 'visible', 'hidden'
                togglingItemIds: [],

                // Sorting state (name, category, size, price, stockQty, is_visible)
                sortColumn: '',
                sortDirection: 'asc',

                // Inline row edit state
                editingRowId: null,
                inlineForm: {},
                inlineSaving: false,
                inlineSelectedFile: null,
                inlineImagePreview: '',
                toastMessage: '',
                toastTimeout: null,

                isModalOpen: false,
                modalMode: 'add',
                copiedNotice: '',
                form: { id: null, sku: '', name: '', category: '', type: '', base: '', size: '', density: '', color: '', price: 0, stockQty: 0, image_url: '', description: '', badge: '', is_visible: 1 },
                selectedFile: null,
                imagePreview: '',

                // AI Hairstyles state
                aiStyles: [],
                aiModalOpen: false,
                aiModalMode: 'add',
                aiForm: { id: null, name: '', tag: '', gender: 'Men', overlay_url: '' },
                aiSelectedFile: null,
                aiSelectedFileName: '',
                previousOverlayUrl: '',
                aiImagePreview: '',

                // Fitting Bookings state
                bookings: [],
                bookingViewMode: (typeof window !== 'undefined' && window.innerWidth < 768) ? 'list' : 'week', // 'week' or 'list'
                weekStartDate: '', // Starting date for 7-day display
                draggedBooking: null,
                dragOverCell: '',
                get currentWeekMonday() { return this.weekStartDate; },
                set currentWeekMonday(val) { this.weekStartDate = val; },
                bookingSearchQuery: '',
                bookingStatusFilter: 'All',
                bookingDateFilter: 'All',
                isLoadingBookings: false,
                bookingDetailModalOpen: false,
                selectedBooking: null,
                newBookingModalOpen: false,
                newBookingForm: {
                    customer_name: '',
                    phone: '',
                    email: '',
                    service_type: 'Free Consultation (15 mins)',
                    booking_date: '',
                    booking_time: '11:00 AM',
                    notes: ''
                },

                // Salon Holiday & Closure Rules state
                isHolidayModalOpen: false,
                isLoadingClosureRules: false,
                isSavingClosureRules: false,
                closureRules: { regular_off_days: [0], closure_periods: [] },
                newClosurePeriod: { start_date: '', end_date: '', reason: '' },

                // Booking Notification Settings state
                isNotificationModalOpen: false,
                isLoadingNotificationConfig: false,
                isSavingNotificationConfig: false,
                isTestingTelegram: false,
                isTestingEmail: false,
                notificationConfig: {
                    telegram_bot_token: '',
                    telegram_chat_id: '',
                    telegram_enabled: '1',
                    notification_email: 'shc9607@gmail.com',
                    email_enabled: '1'
                },

                // Calculator Pricing state
                pricingConfig: null,
                isLoadingPricing: false,
                isSavingPricing: false,
                pricingActiveSubTab: 'base_sizes', // 'base_sizes', 'lengths_hair', 'textures_grey', 'salon_services', 'craft_custom'
                pricingLastUpdated: '',

                // Base Size CRUD Modal state
                isBaseSizeModalOpen: false,
                baseSizeModalMode: 'add', // 'add' | 'edit'
                editingBaseSizeOriginalKey: '',
                baseSizeForm: {
                    width: '',
                    length: '',
                    men: 0,
                    women: 0,
                    show_men: true,
                    show_women: true,
                    promo_price: '',
                    badge: '',
                    special_note: ''
                },

                // Website Visitor Daily Analytics state
                analyticsPeriod: '7days',
                analyticsStartDate: '',
                analyticsEndDate: '',
                analyticsExcludeAdmin: true,
                analyticsExcludeBots: true,
                isLoadingAnalytics: false,
                isSyncingLogs: false,
                analyticsKpi: {
                    total_pageviews: 0,
                    unique_visitors: 0,
                    unique_ips: 0,
                    avg_duration_sec: 0,
                    bounce_rate: 0,
                    new_visitors: 0,
                    returning_visitors: 0,
                    today_views: 0,
                    today_visitors: 0
                },
                analyticsDailyTrends: [],
                analyticsHourlyTrends: [],
                analyticsTopPages: [],
                analyticsTopReferrers: [],
                analyticsDevices: [],
                analyticsBrowsers: [],
                analyticsOperatingSystems: [],
                analyticsLocations: [],
                analyticsEvents: [],
                analyticsLogs: [],
                analyticsLogPage: 1,
                analyticsLogTotalPages: 1,
                analyticsLogTotal: 0,
                analyticsLogSearch: '',
                analyticsLogDeviceFilter: 'all',
                analyticsLogEventFilter: 'all',
                chartDailyInstance: null,
                chartHourlyInstance: null,
                chartDeviceInstance: null,
                chartReferrerInstance: null,

                // Cap Guide Manager (Buyer's & Stylist's Guide: Men's Toupees & Women's Toppers)
                capGuideItems: [],
                isLoadingCapGuide: false,
                isSavingCapGuide: false,
                capGuideCategoryFilter: 'all',
                capGuideSearch: '',
                capGuideModalOpen: false,
                capGuideImageFile: null,
                capGuideImagePreview: '',
                capGuideStylePhotoFiles: [],
                capGuideStylePhotoPreviews: [],
                capGuideNewStyleUrl: '',
                capGuideForm: {
                    id: null,
                    category: 'men',
                    title: '',
                    subtitle: '',
                    image_url: '',
                    modal_subtitle: '',
                    modal_desc: '',
                    realism: 4,
                    breathability: 4,
                    lifespan: '',
                    lifespan_tone: 'slate',
                    annual_cost: '',
                    annual_cost_sub: '',
                    annual_cost_tone: 'slate',
                    advantages: '',
                    drawbacks: '',
                    best_suited: '',
                    style_photos: [],
                    sort_order: 0,
                    is_visible: true
                },

                // Hero Video Carousel Manager (Main Page Hero Videos & Captions)
                heroVideos: [],
                isLoadingHeroVideos: false,
                isSavingHeroVideo: false,
                heroVideoModalOpen: false,
                heroVideoFile: null,
                heroVideoPreviewUrl: '',
                heroPosterFile: null,
                heroPosterPreviewUrl: '',
                heroVideoForm: {
                    id: null,
                    title: '',
                    video_url: '',
                    poster_url: '/images/TransMan.webp',
                    caption_title: '',
                    caption_desc: '',
                    sort_order: 0,
                    is_visible: true
                },

                async init() {
                    await this.checkAuth();
                    this.initWeek();
                    await this.loadClosureRules();
                    try { localStorage.setItem('dh_admin_logged', '1'); } catch(e) {}
                    this.fetchTodayBadge();
                    this.loadCapGuide();
                    this.loadHeroVideos();
                },

                normalizeLocalBaseSizes(cfg) {
                    if (!cfg || !cfg.base_size_prices) return cfg;
                    const defaultVis = {
                        '2x3': [false, true], '2x4': [false, true], '3x4': [false, true],
                        '4x4': [false, true], '5x5': [false, true], '6x6': [false, true],
                        '6x7': [true, false], '6x8': [true, false], '7x9': [true, false],
                        '8x10': [true, false], '10x12': [true, true]
                    };
                    Object.keys(cfg.base_size_prices).forEach(k => {
                        const row = cfg.base_size_prices[k] || {};
                        const dv = defaultVis[k] || [true, true];
                        if (row.show_men === undefined || row.show_men === null) row.show_men = dv[0];
                        else row.show_men = Boolean(row.show_men);
                        if (row.show_women === undefined || row.show_women === null) row.show_women = dv[1];
                        else row.show_women = Boolean(row.show_women);
                        if (row.promo_price === undefined || row.promo_price === null) row.promo_price = '';
                        if (row.badge === undefined || row.badge === null) row.badge = '';
                        if (row.special_note === undefined || row.special_note === null) row.special_note = '';
                        cfg.base_size_prices[k] = row;
                    });
                    return cfg;
                },

                openBaseSizeModal(szKey = null) {
                    if (szKey && this.pricingConfig && this.pricingConfig.base_size_prices && this.pricingConfig.base_size_prices[szKey]) {
                        const row = this.pricingConfig.base_size_prices[szKey];
                        const parts = String(szKey).split('x');
                        this.baseSizeModalMode = 'edit';
                        this.editingBaseSizeOriginalKey = szKey;
                        this.baseSizeForm = {
                            width: parts[0] || '',
                            length: parts[1] || '',
                            men: Number(row.men) || 0,
                            women: Number(row.women) || 0,
                            show_men: Boolean(row.show_men),
                            show_women: Boolean(row.show_women),
                            promo_price: (row.promo_price !== null && row.promo_price !== undefined && row.promo_price !== '' && Number(row.promo_price) > 0) ? Number(row.promo_price) : '',
                            badge: row.badge || '',
                            special_note: row.special_note || ''
                        };
                    } else {
                        this.baseSizeModalMode = 'add';
                        this.editingBaseSizeOriginalKey = '';
                        this.baseSizeForm = {
                            width: '',
                            length: '',
                            men: 500,
                            women: 550,
                            show_men: true,
                            show_women: true,
                            promo_price: '',
                            badge: '',
                            special_note: ''
                        };
                    }
                    this.isBaseSizeModalOpen = true;
                },

                closeBaseSizeModal() {
                    this.isBaseSizeModalOpen = false;
                },

                async saveBaseSizeModal() {
                    if (!this.pricingConfig) return;
                    if (!this.pricingConfig.base_size_prices) this.pricingConfig.base_size_prices = {};
                    const w = parseFloat(this.baseSizeForm.width);
                    const l = parseFloat(this.baseSizeForm.length);
                    if (!w || !l || w <= 0 || l <= 0) {
                        this.showToast('Please enter valid Width and Length values.', 'error');
                        return;
                    }
                    const minD = Math.min(w, l);
                    const maxD = Math.max(w, l);
                    const fmtNum = (n) => Number.isInteger(n) ? String(n) : String(n);
                    const newKey = `${fmtNum(minD)}x${fmtNum(maxD)}`;

                    if (this.baseSizeModalMode === 'add' && this.pricingConfig.base_size_prices[newKey]) {
                        this.showToast(`Size "${newKey}" already exists. Use Edit to modify it.`, 'error');
                        return;
                    }
                    if (this.baseSizeModalMode === 'edit' && newKey !== this.editingBaseSizeOriginalKey && this.pricingConfig.base_size_prices[newKey]) {
                        this.showToast(`Cannot rename: size "${newKey}" already exists.`, 'error');
                        return;
                    }

                    const promoNum = (this.baseSizeForm.promo_price !== '' && this.baseSizeForm.promo_price !== null && Number(this.baseSizeForm.promo_price) > 0)
                        ? Number(this.baseSizeForm.promo_price)
                        : null;

                    const entry = {
                        men: Number(this.baseSizeForm.men) || 0,
                        women: Number(this.baseSizeForm.women) || 0,
                        show_men: Boolean(this.baseSizeForm.show_men),
                        show_women: Boolean(this.baseSizeForm.show_women),
                        promo_price: promoNum,
                        badge: String(this.baseSizeForm.badge || '').trim(),
                        special_note: String(this.baseSizeForm.special_note || '').trim()
                    };

                    if (this.baseSizeModalMode === 'edit' && this.editingBaseSizeOriginalKey && this.editingBaseSizeOriginalKey !== newKey) {
                        delete this.pricingConfig.base_size_prices[this.editingBaseSizeOriginalKey];
                    }
                    this.pricingConfig.base_size_prices[newKey] = entry;
                    this.isBaseSizeModalOpen = false;
                    await this.savePricingConfig();
                },

                async deleteBaseSize(szKey) {
                    if (!szKey || !this.pricingConfig || !this.pricingConfig.base_size_prices) return;
                    if (!confirm(`Delete base size "${szKey}" from the price table?`)) {
                        return;
                    }
                    delete this.pricingConfig.base_size_prices[szKey];
                    if (this.isBaseSizeModalOpen && this.editingBaseSizeOriginalKey === szKey) {
                        this.isBaseSizeModalOpen = false;
                    }
                    await this.savePricingConfig();
                },

                addCapConstruction() {
                    if (!this.pricingConfig) return;
                    if (!Array.isArray(this.pricingConfig.cap_constructions)) this.pricingConfig.cap_constructions = [];
                    this.pricingConfig.cap_constructions.push({
                        id: 'cap_' + Date.now(),
                        label: 'New Cap Construction',
                        factor: 1.2,
                        is_default: this.pricingConfig.cap_constructions.length === 0
                    });
                },

                removeCapConstruction(idx) {
                    if (!this.pricingConfig || !Array.isArray(this.pricingConfig.cap_constructions)) return;
                    if (this.pricingConfig.cap_constructions.length <= 1) {
                        this.showToast('At least one Cap Construction option is required.', 'error');
                        return;
                    }
                    const item = this.pricingConfig.cap_constructions[idx];
                    if (!confirm(`Delete "${item ? item.label : 'this cap option'}"?`)) return;
                    this.pricingConfig.cap_constructions.splice(idx, 1);
                    if (!this.pricingConfig.cap_constructions.some(c => c.is_default)) {
                        this.pricingConfig.cap_constructions[0].is_default = true;
                    }
                },

                setDefaultCap(idx) {
                    if (!this.pricingConfig || !Array.isArray(this.pricingConfig.cap_constructions)) return;
                    this.pricingConfig.cap_constructions.forEach((c, i) => { c.is_default = (i === idx); });
                },

                addHairDensity() {
                    if (!this.pricingConfig) return;
                    if (!Array.isArray(this.pricingConfig.hair_densities)) this.pricingConfig.hair_densities = [];
                    this.pricingConfig.hair_densities.push({
                        id: 'den_' + Date.now(),
                        label: '140% Ultra Full',
                        factor: 1.6,
                        is_default: this.pricingConfig.hair_densities.length === 0
                    });
                },

                removeHairDensity(idx) {
                    if (!this.pricingConfig || !Array.isArray(this.pricingConfig.hair_densities)) return;
                    if (this.pricingConfig.hair_densities.length <= 1) {
                        this.showToast('At least one Hair Density option is required.', 'error');
                        return;
                    }
                    const item = this.pricingConfig.hair_densities[idx];
                    if (!confirm(`Delete "${item ? item.label : 'this density option'}"?`)) return;
                    this.pricingConfig.hair_densities.splice(idx, 1);
                    if (!this.pricingConfig.hair_densities.some(d => d.is_default)) {
                        this.pricingConfig.hair_densities[0].is_default = true;
                    }
                },

                setDefaultDensity(idx) {
                    if (!this.pricingConfig || !Array.isArray(this.pricingConfig.hair_densities)) return;
                    this.pricingConfig.hair_densities.forEach((d, i) => { d.is_default = (i === idx); });
                },

                async loadPricingConfig() {
                    this.isLoadingPricing = true;
                    try {
                        const res = await fetch('admin_stock_api.php?action=get_calculator_pricing', { cache: 'no-store' });
                        const data = await res.json();
                        if (data && data.status === 'success' && data.pricing) {
                            this.pricingConfig = this.normalizeLocalBaseSizes(data.pricing);
                            this.pricingLastUpdated = data.updated_at || '';
                        } else {
                            this.showToast('Failed to load calculator pricing.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Error connecting to pricing API.', 'error');
                    } finally {
                        this.isLoadingPricing = false;
                    }
                },

                async savePricingConfig() {
                    if (!this.pricingConfig) return;
                    this.isSavingPricing = true;
                    try {
                        const res = await fetch('admin_stock_api.php?action=save_calculator_pricing', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ pricing: this.pricingConfig })
                        });
                        const data = await res.json();
                        if (data && data.status === 'success') {
                            this.pricingConfig = this.normalizeLocalBaseSizes(data.pricing);
                            this.pricingLastUpdated = data.updated_at || '';
                            this.showToast('✅ Calculator pricing saved successfully!');
                        } else {
                            this.showToast(data.message || 'Failed to save pricing.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Network error while saving pricing.', 'error');
                    } finally {
                        this.isSavingPricing = false;
                    }
                },

                async resetPricingConfig() {
                    if (!confirm('Are you sure you want to reset all calculator prices to factory defaults? Any custom modifications will be replaced.')) {
                        return;
                    }
                    this.isSavingPricing = true;
                    try {
                        const res = await fetch('admin_stock_api.php?action=reset_calculator_pricing', {
                            method: 'POST'
                        });
                        const data = await res.json();
                        if (data && data.status === 'success') {
                            this.pricingConfig = this.normalizeLocalBaseSizes(data.pricing);
                            this.pricingLastUpdated = data.updated_at || '';
                            this.showToast('🔄 Calculator pricing reset to factory defaults.');
                        } else {
                            this.showToast(data.message || 'Failed to reset pricing.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Network error while resetting pricing.', 'error');
                    } finally {
                        this.isSavingPricing = false;
                    }
                },

                get totalQty() {
                    return this.items.reduce((sum, item) => sum + parseInt(item.stockQty || 0), 0);
                },

                get visibleItemsCount() {
                    return this.items.filter(i => i.is_visible === undefined || i.is_visible === null || i.is_visible == 1 || i.is_visible === true || i.is_visible === '1').length;
                },

                get hiddenItemsCount() {
                    return this.items.filter(i => i.is_visible !== undefined && i.is_visible !== null && (i.is_visible == 0 || i.is_visible === false || i.is_visible === '0')).length;
                },

                get pendingBookingsCount() {
                    return this.bookings.filter(b => b.status === 'Pending').length;
                },

                get confirmedBookingsCount() {
                    return this.bookings.filter(b => b.status === 'Confirmed').length;
                },

                get todayBookingsCount() {
                    const today = this.formatDate(new Date());
                    return this.bookings.filter(b => b.booking_date === today).length;
                },

                get weekDays() {
                    if (!this.weekStartDate) this.initWeek();
                    const parts = (this.weekStartDate || this.formatDate(new Date())).split('-');
                    const base = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
                    const days = [];
                    const namesKo = ['일', '월', '화', '수', '목', '금', '토'];
                    const namesEn = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                    const today = this.formatDate(new Date());

                    for (let i = 0; i < 7; i++) {
                        const d = new Date(base);
                        d.setDate(base.getDate() + i);
                        const dateStr = this.formatDate(d);
                        const dayOfWeek = d.getDay();
                        const dayBookings = this.bookings.filter(b => b.booking_date === dateStr);
                        const closure = this.checkDateClosed(dateStr);
                        days.push({
                            dateStr: dateStr,
                            nameKo: namesKo[dayOfWeek],
                            nameEn: namesEn[dayOfWeek],
                            monthDay: String(d.getMonth() + 1).padStart(2, '0') + '.' + String(d.getDate()).padStart(2, '0'),
                            isToday: dateStr === today,
                            isClosed: closure.isClosed,
                            closureReason: closure.reason,
                            bookingsCount: dayBookings.length,
                            confirmedCount: dayBookings.filter(b => b.status === 'Confirmed').length,
                            pendingCount: dayBookings.filter(b => b.status === 'Pending').length
                        });
                    }
                    return days;
                },

                get weekRangeLabel() {
                    const days = this.weekDays;
                    if (!days || days.length === 0) return '';
                    return `${days[0].dateStr} (${days[0].nameEn}) ~ ${days[6].dateStr} (${days[6].nameEn})`;
                },

                get weekTotalBookingsCount() {
                    const days = this.weekDays;
                    const dates = new Set(days.map(d => d.dateStr));
                    return this.bookings.filter(b => dates.has(b.booking_date)).length;
                },

                get weekConfirmedBookingsCount() {
                    const days = this.weekDays;
                    const dates = new Set(days.map(d => d.dateStr));
                    return this.bookings.filter(b => dates.has(b.booking_date) && b.status === 'Confirmed').length;
                },

                get weekPendingBookingsCount() {
                    const days = this.weekDays;
                    const dates = new Set(days.map(d => d.dateStr));
                    return this.bookings.filter(b => dates.has(b.booking_date) && b.status === 'Pending').length;
                },

                timeSlots: [
                    '08:00', '09:00', '10:00', '11:00', '12:00', 
                    '13:00', '14:00', '15:00', '16:00', '17:00', 
                    '18:00', '19:00', '20:00'
                ],

                get filteredBookings() {
                    let list = this.bookings;
                    const query = (this.bookingSearchQuery || '').toLowerCase().trim();
                    if (query) {
                        list = list.filter(b => 
                            (b.customer_name && b.customer_name.toLowerCase().includes(query)) ||
                            (b.phone && b.phone.toLowerCase().includes(query)) ||
                            (b.service_type && b.service_type.toLowerCase().includes(query)) ||
                            (b.notes && b.notes.toLowerCase().includes(query)) ||
                            ('fit-' + b.id).includes(query)
                        );
                    }
                    if (this.bookingStatusFilter !== 'All') {
                        list = list.filter(b => b.status === this.bookingStatusFilter);
                    }
                    if (this.bookingDateFilter === 'Today') {
                        const today = new Date().toISOString().slice(0, 10);
                        list = list.filter(b => b.booking_date === today);
                    } else if (this.bookingDateFilter === 'Upcoming') {
                        const today = new Date().toISOString().slice(0, 10);
                        list = list.filter(b => b.booking_date >= today);
                    }
                    return list;
                },

                get filteredItems() {
                    let result = this.items.filter(item => {
                        const matchesCategory = this.selectedCategory === 'All' || item.category === this.selectedCategory;
                        const isVis = (item.is_visible === undefined || item.is_visible === null || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1');
                        const matchesVisibility = this.selectedVisibility === 'All' || 
                            (this.selectedVisibility === 'visible' && isVis) || 
                            (this.selectedVisibility === 'hidden' && !isVis);
                        const query = this.searchQuery.toLowerCase();
                        const matchesQuery = !query || 
                            item.name.toLowerCase().includes(query) || 
                            item.sku.toLowerCase().includes(query) || 
                            item.base.toLowerCase().includes(query);
                        return matchesCategory && matchesVisibility && matchesQuery;
                    });

                    if (this.sortColumn) {
                        const col = this.sortColumn;
                        const dir = this.sortDirection === 'asc' ? 1 : -1;

                        result = [...result].sort((a, b) => {
                            let valA = a[col];
                            let valB = b[col];

                            // 노출 상태 정렬: is_visible
                            if (col === 'is_visible') {
                                const visA = (a.is_visible === undefined || a.is_visible === null || a.is_visible == 1 || a.is_visible === true || a.is_visible === '1') ? 1 : 0;
                                const visB = (b.is_visible === undefined || b.is_visible === null || b.is_visible == 1 || b.is_visible === true || b.is_visible === '1') ? 1 : 0;
                                return (visA - visB) * dir;
                            }

                            // 숫자형 정렬: price, stockQty
                            if (col === 'price' || col === 'stockQty') {
                                valA = parseFloat(valA) || 0;
                                valB = parseFloat(valB) || 0;
                                return (valA - valB) * dir;
                            }

                            // 문자열 정렬: name, category, size
                            valA = (valA || '').toString().toLowerCase();
                            valB = (valB || '').toString().toLowerCase();
                            return valA.localeCompare(valB) * dir;
                        });
                    }

                    return result;
                },

                sortBy(col) {
                    if (this.sortColumn === col) {
                        this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                    } else {
                        this.sortColumn = col;
                        this.sortDirection = (col === 'price' || col === 'stockQty' || col === 'is_visible') ? 'desc' : 'asc';
                    }
                },

                getSortIcon(col) {
                    if (this.sortColumn !== col) {
                        return 'fa-sort text-slate-500 opacity-40 group-hover:opacity-100';
                    }
                    return this.sortDirection === 'asc' 
                        ? 'fa-sort-up text-brand-tealLight scale-125' 
                        : 'fa-sort-down text-brand-tealLight scale-125';
                },

                applySelectSort(val) {
                    if (val === 'id-desc') {
                        this.sortColumn = '';
                        this.sortDirection = 'asc';
                        return;
                    }
                    const [col, dir] = val.split('-');
                    this.sortColumn = col;
                    this.sortDirection = dir;
                },

                async checkAuth() {
                    try {
                        const res = await fetch('/admin_stock_api.php?action=check_auth');
                        const data = await res.json();
                        if (data.status === 'authenticated') {
                            this.isAuthenticated = true;
                            this.currentUser = data.user;
                            await this.loadItems();
                            await this.loadAiStyles();
                            await this.loadBookings();
                            await this.loadMembers();
                            await this.loadSections();
                            await this.loadInvoices();
                        } else {
                            this.isAuthenticated = false;
                        }
                    } catch (e) {
                        this.isAuthenticated = false;
                    }
                },

                async login() {
                    this.isLoggingIn = true;
                    this.loginError = '';

                    const formData = new FormData();
                    formData.append('action', 'login');
                    formData.append('email', this.loginForm.email);
                    formData.append('password', this.loginForm.password);

                    try {
                        const res = await fetch('/admin_stock_api.php', { method: 'POST', body: formData });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.isAuthenticated = true;
                            this.currentUser = data.user;
                            this.loginForm.password = '';
                            await this.loadItems();
                            await this.loadAiStyles();
                            await this.loadBookings();
                            await this.loadMembers();
                            await this.loadSections();
                            await this.loadInvoices();
                        } else {
                            this.loginError = data.message || 'Login failed.';
                        }
                    } catch (e) {
                        this.loginError = 'Network error during login.';
                    } finally {
                        this.isLoggingIn = false;
                    }
                },

                async logout() {
                    try {
                        await fetch('/admin_stock_api.php?action=logout');
                        this.isAuthenticated = false;
                        this.currentUser = '';
                        this.items = [];
                    } catch (e) {
                        this.isAuthenticated = false;
                    }
                },

                async loadItems() {
                    try {
                        const res = await fetch('/admin_stock_api.php?action=list');
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.items = data.data;
                        }
                    } catch (e) {
                        console.log('Error loading items:', e);
                    }
                },

                async loadAiStyles() {
                    try {
                        const res = await fetch('/admin_stock_api.php?action=list_ai_styles&t=' + Date.now());
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.aiStyles = data.data;
                        }
                    } catch (e) {
                        console.log('Error loading AI styles:', e);
                    }
                },

                openModal(mode, item = null) {
                    this.modalMode = mode;
                    this.selectedFile = null;
                    this.copiedNotice = '';
                    this.uploadingGallery = false;
                    this.newGalleryUrl = '';
                    this.previewActiveImage = '';

                    if (mode === 'edit' && item) {
                        const isVis = (item.is_visible === undefined || item.is_visible === null || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') ? 1 : 0;
                        
                        // Parse gallery images into clean array
                        let gallery = [];
                        if (Array.isArray(item.gallery_images)) {
                            gallery = [...item.gallery_images];
                        } else if (typeof item.gallery_images === 'string' && item.gallery_images.trim().startsWith('[')) {
                            try { gallery = JSON.parse(item.gallery_images); } catch(e) { gallery = []; }
                        }
                        if (gallery.length === 0 && item.image) {
                            gallery = [item.image];
                        } else if (item.image && !gallery.includes(item.image)) {
                            gallery.unshift(item.image);
                        }

                        this.form = { 
                            ...item, 
                            image_url: item.image || (gallery[0] || ''), 
                            gallery_images: gallery,
                            description: item.description || '', 
                            badge: item.badge || '', 
                            is_visible: isVis 
                        };
                        this.imagePreview = this.form.image_url;
                    } else {
                        this.form = {
                            id: null,
                            sku: 'SKU-DH-' + (100 + this.items.length + 1),
                            name: '', category: "Men's Toupee", type: "Skin Systems",
                            base: "0.03mm Skin", size: '8x10"', density: '90%',
                            color: '#1B Off Black', price: 450, stockQty: 10, 
                            image_url: '',
                            gallery_images: [],
                            description: '', badge: '', is_visible: 1
                        };
                        this.imagePreview = '';
                    }
                    this.isModalOpen = true;
                },

                copyAsNewProduct() {
                    if (!this.form.name && !this.form.sku) {
                        alert('복사할 제품 정보가 없습니다.');
                        return;
                    }

                    const originalSku = this.form.sku || 'SKU';
                    const originalName = this.form.name || 'Product';

                    // Generate unique new SKU
                    let newSku = `${originalSku}-COPY`;
                    let counter = 1;
                    while (this.items.some(item => item.sku && item.sku.toLowerCase() === newSku.toLowerCase())) {
                        counter++;
                        newSku = `${originalSku}-COPY-${counter}`;
                    }

                    // New name
                    let newName = originalName;
                    if (!newName.includes('(Copy)')) {
                        newName = `${newName} (Copy)`;
                    }

                    // Convert modal to Add New mode with copied specs
                    this.modalMode = 'add';
                    this.form.id = null; // Important: Clear ID so backend performs INSERT, not UPDATE
                    this.form.sku = newSku;
                    this.form.name = newName;
                    if (!this.form.image_url && this.imagePreview) {
                        this.form.image_url = this.imagePreview;
                    }
                    if (this.form.gallery_images) {
                        this.form.gallery_images = [...this.form.gallery_images];
                    }
                    this.selectedFile = null;

                    this.copiedNotice = `"${originalSku}" 제품 정보가 복사되었습니다. SKU 및 세부 사양을 검토/수정한 후 저장하세요.`;
                },

                copyItemFromTable(item) {
                    this.openModal('edit', item);
                    this.copyAsNewProduct();
                },

                setPrimaryImage(imgUrl) {
                    if (!imgUrl) return;
                    this.form.image_url = imgUrl;
                    this.imagePreview = imgUrl;
                    this.previewActiveImage = imgUrl;
                    if (!this.form.gallery_images) this.form.gallery_images = [];
                    if (!this.form.gallery_images.includes(imgUrl)) {
                        this.form.gallery_images.unshift(imgUrl);
                    }
                },

                removeGalleryImage(index) {
                    if (!this.form.gallery_images || index < 0 || index >= this.form.gallery_images.length) return;
                    const removed = this.form.gallery_images.splice(index, 1)[0];
                    if (this.form.image_url === removed) {
                        this.form.image_url = this.form.gallery_images.length > 0 ? this.form.gallery_images[0] : '';
                        this.imagePreview = this.form.image_url;
                    }
                    if (this.previewActiveImage === removed) {
                        this.previewActiveImage = this.form.image_url;
                    }
                },

                addGalleryImageUrl() {
                    const url = (this.newGalleryUrl || '').trim();
                    if (!url) return;
                    if (!this.form.gallery_images) this.form.gallery_images = [];
                    if (!this.form.gallery_images.includes(url)) {
                        this.form.gallery_images.push(url);
                    }
                    if (!this.form.image_url) {
                        this.setPrimaryImage(url);
                    }
                    this.newGalleryUrl = '';
                },

                async handleMultipleFileSelect(event) {
                    const files = event.target.files;
                    if (!files || files.length === 0) return;

                    this.uploadingGallery = true;
                    const formData = new FormData();
                    formData.append('action', 'upload_stock_images');
                    for (let i = 0; i < files.length; i++) {
                        formData.append('images[]', files[i]);
                    }

                    try {
                        const res = await fetch('/admin_stock_api.php', { method: 'POST', body: formData });
                        const data = await res.json();
                        if (data.status === 'success' && data.urls && data.urls.length > 0) {
                            if (!this.form.gallery_images) this.form.gallery_images = [];
                            data.urls.forEach(u => {
                                if (!this.form.gallery_images.includes(u)) {
                                    this.form.gallery_images.push(u);
                                }
                            });
                            if (!this.form.image_url && this.form.gallery_images.length > 0) {
                                this.setPrimaryImage(this.form.gallery_images[0]);
                            }
                        } else {
                            alert('업로드 실패: ' + (data.message || '알 수 없는 오류'));
                        }
                    } catch (e) {
                        alert('이미지 업로드 오류: ' + e.message);
                    } finally {
                        this.uploadingGallery = false;
                        event.target.value = '';
                    }
                },

                previewGalleryImage(imgUrl) {
                    this.previewActiveImage = imgUrl;
                    this.imagePreview = imgUrl;
                },

                handleFileSelect(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.selectedFile = file;
                        const reader = new FileReader();
                        reader.onload = (e) => { this.imagePreview = e.target.result; };
                        reader.readAsDataURL(file);
                    }
                },

                async saveStockItem() {
                    const formData = new FormData();
                    formData.append('action', 'save');
                    if (this.form.id) formData.append('id', this.form.id);
                    formData.append('sku', this.form.sku);
                    formData.append('name', this.form.name);
                    formData.append('category', this.form.category);
                    formData.append('type', this.form.type);
                    formData.append('base', this.form.base);
                    formData.append('size', this.form.size);
                    formData.append('density', this.form.density);
                    formData.append('color', this.form.color);
                    formData.append('price', this.form.price);
                    formData.append('stockQty', this.form.stockQty);
                    formData.append('description', this.form.description || '');
                    formData.append('badge', this.form.badge || '');
                    formData.append('is_visible', (this.form.is_visible === undefined || this.form.is_visible === null || this.form.is_visible == 1 || this.form.is_visible === true || this.form.is_visible === '1') ? 1 : 0);
                    
                    // Primary Image
                    formData.append('image_url', this.form.image_url || '');
                    // Multi-Image Gallery JSON
                    formData.append('gallery_images', JSON.stringify(this.form.gallery_images || []));
                    if (this.selectedFile) formData.append('image_file', this.selectedFile);

                    try {
                        const res = await fetch('/admin_stock_api.php', { method: 'POST', body: formData });
                        const result = await res.json();
                        if (result.status === 'success') {
                            alert(result.message);
                            this.isModalOpen = false;
                            this.copiedNotice = '';
                            await this.loadItems();
                        } else {
                            alert('Error: ' + result.message);
                        }
                    } catch (e) {
                        alert('Network error saving stock item.');
                    }
                },

                async deleteItem(item) {
                    if (confirm(`Delete "${item.name}" (${item.sku})?`)) {
                        try {
                            const res = await fetch(`/admin_stock_api.php?action=delete&id=${item.id}`);
                            const result = await res.json();
                            if (result.status === 'success') {
                                alert(result.message);
                                await this.loadItems();
                            }
                        } catch (e) { alert('Network error deleting item.'); }
                    }
                },

                showToast(msg) {
                    this.toastMessage = msg;
                    if (this.toastTimeout) clearTimeout(this.toastTimeout);
                    this.toastTimeout = setTimeout(() => { this.toastMessage = ''; }, 3500);
                },

                startInlineEdit(item) {
                    this.editingRowId = item.id;
                    this.inlineSelectedFile = null;
                    this.inlineImagePreview = item.image || '';
                    const isVis = (item.is_visible === undefined || item.is_visible === null || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1');
                    this.inlineForm = { 
                        ...item, 
                        price: parseFloat(item.price) || 0,
                        stockQty: parseInt(item.stockQty) || 0,
                        description: item.description || '',
                        badge: item.badge || '',
                        image_url: item.image || '',
                        is_visible: isVis
                    };
                },

                cancelInlineEdit() {
                    this.editingRowId = null;
                    this.inlineSelectedFile = null;
                    this.inlineImagePreview = '';
                    this.inlineForm = {};
                },

                handleInlineFileSelect(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.inlineSelectedFile = file;
                        const reader = new FileReader();
                        reader.onload = (e) => { this.inlineImagePreview = e.target.result; };
                        reader.readAsDataURL(file);
                    }
                },

                async saveInlineEdit() {
                    if (!this.inlineForm.sku || !this.inlineForm.name) {
                        alert('SKU와 제품명을 입력해주세요.');
                        return;
                    }
                    this.inlineSaving = true;
                    try {
                        const formData = new FormData();
                        formData.append('action', 'save');
                        formData.append('id', this.inlineForm.id);
                        formData.append('sku', this.inlineForm.sku);
                        formData.append('name', this.inlineForm.name);
                        formData.append('category', this.inlineForm.category);
                        formData.append('type', this.inlineForm.type || '');
                        formData.append('base', this.inlineForm.base);
                        formData.append('size', this.inlineForm.size);
                        formData.append('density', this.inlineForm.density);
                        formData.append('color', this.inlineForm.color);
                        formData.append('price', this.inlineForm.price);
                        formData.append('stockQty', this.inlineForm.stockQty);
                        formData.append('description', this.inlineForm.description || '');
                        formData.append('badge', this.inlineForm.badge || '');
                        formData.append('is_visible', this.inlineForm.is_visible ? 1 : 0);
                        formData.append('image_url', this.inlineForm.image_url || this.inlineForm.image || '');
                        if (this.inlineSelectedFile) {
                            formData.append('image_file', this.inlineSelectedFile);
                        }

                        const res = await fetch('/admin_stock_api.php', { method: 'POST', body: formData });
                        const result = await res.json();
                        if (result.status === 'success') {
                            this.showToast(`✅ [${this.inlineForm.sku}] "${this.inlineForm.name}" 정보 및 사진이 저장되었습니다.`);
                            this.editingRowId = null;
                            this.inlineSelectedFile = null;
                            this.inlineImagePreview = '';
                            await this.loadItems();
                        } else {
                            alert('저장 실패: ' + result.message);
                        }
                    } catch (e) {
                        alert('네트워크 오류가 발생했습니다.');
                    } finally {
                        this.inlineSaving = false;
                    }
                },

                async quickUploadImage(item, event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    const formData = new FormData();
                    formData.append('action', 'save');
                    formData.append('id', item.id);
                    formData.append('sku', item.sku);
                    formData.append('name', item.name);
                    formData.append('category', item.category);
                    formData.append('type', item.type || '');
                    formData.append('base', item.base);
                    formData.append('size', item.size);
                    formData.append('density', item.density);
                    formData.append('color', item.color);
                    formData.append('price', item.price);
                    formData.append('stockQty', item.stockQty);
                    formData.append('description', item.description || '');
                    formData.append('badge', item.badge || '');
                    formData.append('is_visible', (item.is_visible === undefined || item.is_visible === null || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') ? 1 : 0);
                    formData.append('image_file', file);

                    this.showToast(`📸 [${item.sku}] 새 사진을 업로드하는 중...`);

                    try {
                        const res = await fetch('/admin_stock_api.php', { method: 'POST', body: formData });
                        const result = await res.json();
                        if (result.status === 'success') {
                            this.showToast(`✅ [${item.sku}] 사진이 즉시 변경되었습니다!`);
                            await this.loadItems();
                        } else {
                            alert('사진 업로드 실패: ' + result.message);
                        }
                    } catch (e) {
                        alert('네트워크 오류로 사진 업로드 실패');
                    }
                },

                async quickUpdateStockQty(item, delta) {
                    const newQty = Math.max(0, parseInt(item.stockQty || 0) + delta);
                    if (newQty === parseInt(item.stockQty)) return;
                    
                    const oldQty = item.stockQty;
                    item.stockQty = newQty; // UI 즉시 반영

                    try {
                        const formData = new FormData();
                        formData.append('action', 'save');
                        formData.append('id', item.id);
                        formData.append('sku', item.sku);
                        formData.append('name', item.name);
                        formData.append('category', item.category);
                        formData.append('type', item.type || '');
                        formData.append('base', item.base);
                        formData.append('size', item.size);
                        formData.append('density', item.density);
                        formData.append('color', item.color);
                        formData.append('price', item.price);
                        formData.append('stockQty', newQty);
                        formData.append('description', item.description || '');
                        formData.append('badge', item.badge || '');
                        formData.append('is_visible', (item.is_visible === undefined || item.is_visible === null || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1') ? 1 : 0);
                        formData.append('image_url', item.image || '');

                        const res = await fetch('/admin_stock_api.php', { method: 'POST', body: formData });
                        const result = await res.json();
                        if (result.status === 'success') {
                            this.showToast(`📦 [${item.sku}] 재고가 ${newQty}개로 변경되었습니다.`);
                        } else {
                            item.stockQty = oldQty;
                            alert('재고 변경 실패: ' + result.message);
                        }
                    } catch (e) {
                        item.stockQty = oldQty;
                        alert('네트워크 오류');
                    }
                },

                async toggleItemVisibility(item) {
                    if (this.togglingItemIds.includes(item.id)) return;
                    this.togglingItemIds.push(item.id);

                    const currentVis = (item.is_visible === undefined || item.is_visible === null || item.is_visible == 1 || item.is_visible === true || item.is_visible === '1');
                    const nextVis = currentVis ? 0 : 1;
                    const previousValue = item.is_visible;

                    // Optimistic update
                    item.is_visible = nextVis;

                    try {
                        const formData = new FormData();
                        formData.append('action', 'toggle_visibility');
                        formData.append('id', item.id);
                        formData.append('is_visible', nextVis);

                        const res = await fetch('/admin_stock_api.php', { method: 'POST', body: formData });
                        const data = await res.json();

                        if (data.status === 'success') {
                            item.is_visible = data.is_visible;
                            const statusText = item.is_visible ? '노출 (Visible)' : '숨김 (Hidden)';
                            const icon = item.is_visible ? '👁️' : '🙈';
                            this.showToast(`${icon} [${item.sku}] "${item.name}" 제품이 메인페이지에서 "${statusText}"(으)로 변경되었습니다.`);
                        } else {
                            item.is_visible = previousValue; // Revert
                            alert('노출 설정 변경 실패: ' + (data.message || 'Error'));
                        }
                    } catch (err) {
                        item.is_visible = previousValue; // Revert
                        alert('네트워크 오류가 발생했습니다.');
                    } finally {
                        this.togglingItemIds = this.togglingItemIds.filter(id => id !== item.id);
                    }
                },

                getBadgeClass(badge) {
                    switch (badge) {
                        case 'New':
                            return 'bg-cyan-500/90 text-slate-950 border-cyan-400 font-black';
                        case 'Best Seller':
                            return 'bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 border-amber-300 font-black';
                        case "MD's Pick":
                            return 'bg-purple-600 text-white border-purple-400 font-black';
                        case 'Limited':
                            return 'bg-rose-600 text-white border-rose-400 font-black';
                        case 'Promotion':
                            return 'bg-emerald-500 text-slate-950 border-emerald-300 font-black';
                        default:
                            return 'bg-slate-800 text-slate-200 border-slate-700';
                    }
                },

                getBadgeIcon(badge) {
                    switch (badge) {
                        case 'New': return 'fa-solid fa-star';
                        case 'Best Seller': return 'fa-solid fa-fire';
                        case "MD's Pick": return 'fa-solid fa-crown';
                        case 'Limited': return 'fa-solid fa-bolt';
                        case 'Promotion': return 'fa-solid fa-tag';
                        default: return 'fa-solid fa-tag';
                    }
                },

                openAiModal(mode, style = null) {
                    this.aiModalMode = mode;
                    this.aiSelectedFile = null;
                    this.aiSelectedFileName = '';
                    this.previousOverlayUrl = '';
                    const fileInput = document.getElementById('aiFileInput');
                    if (fileInput) fileInput.value = '';

                    if (mode === 'edit' && style) {
                        this.aiForm = { ...style, overlay_url: style.overlay };
                        this.previousOverlayUrl = style.overlay || '';
                        this.aiImagePreview = style.overlay;
                    } else {
                        this.aiForm = { id: null, name: '', tag: '', gender: 'Men', overlay_url: '' };
                        this.aiImagePreview = '';
                    }
                    this.aiModalOpen = true;
                },

                handleAiFileSelect(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.aiSelectedFile = file;
                        this.aiSelectedFileName = file.name;
                        if (this.aiForm.overlay_url) {
                            this.previousOverlayUrl = this.aiForm.overlay_url;
                        }
                        this.aiForm.overlay_url = '';

                        const reader = new FileReader();
                        reader.onload = (e) => { 
                            this.aiImagePreview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    } else {
                        this.clearAiSelectedFile();
                    }
                },

                clearAiSelectedFile() {
                    this.aiSelectedFile = null;
                    this.aiSelectedFileName = '';
                    const fileInput = document.getElementById('aiFileInput');
                    if (fileInput) fileInput.value = '';

                    if (this.previousOverlayUrl) {
                        this.aiForm.overlay_url = this.previousOverlayUrl;
                        this.aiImagePreview = this.previousOverlayUrl;
                    } else {
                        this.aiForm.overlay_url = '';
                        this.aiImagePreview = '';
                    }
                },

                async saveAiStyle() {
                    const formData = new FormData();
                    formData.append('action', 'save_ai_style');
                    if (this.aiForm.id) formData.append('id', this.aiForm.id);
                    formData.append('name', this.aiForm.name || '');
                    formData.append('tag', this.aiForm.tag || '');
                    formData.append('gender', this.aiForm.gender || 'Men');
                    
                    if (this.aiSelectedFile) {
                        formData.append('overlay_file', this.aiSelectedFile);
                    } else {
                        formData.append('overlay_url', this.aiForm.overlay_url || this.previousOverlayUrl || '');
                    }

                    try {
                        const res = await fetch('/admin_stock_api.php', { method: 'POST', body: formData });
                        const text = await res.text();
                        let result;
                        try {
                            result = JSON.parse(text);
                        } catch(parseErr) {
                            alert('Server response error: ' + text.substring(0, 150));
                            return;
                        }

                        if (result && result.status === 'success') {
                            alert(result.message || 'AI Hairstyle saved successfully.');
                            this.aiModalOpen = false;
                            this.aiSelectedFile = null;
                            this.aiSelectedFileName = '';
                            this.previousOverlayUrl = '';
                            await this.loadAiStyles();
                        } else {
                            alert('Error: ' + (result?.message || 'Failed to save AI Hairstyle.'));
                        }
                    } catch (e) {
                        alert('Network error saving AI style: ' + e.message);
                    }
                },

                async deleteAiStyle(style) {
                    if (confirm(`Delete AI Hairstyle "${style.name}"?`)) {
                        try {
                            const res = await fetch(`/admin_stock_api.php?action=delete_ai_style&id=${style.id}`);
                            const text = await res.text();
                            let result = JSON.parse(text);
                            if (result && result.status === 'success') {
                                alert(result.message || 'AI Hairstyle deleted.');
                                await this.loadAiStyles();
                            } else {
                                alert('Error: ' + (result?.message || 'Could not delete style.'));
                            }
                        } catch (e) { alert('Error deleting AI hairstyle.'); }
                    }
                },

                isDateToday(dateStr) {
                    if (!dateStr) return false;
                    const today = new Date().toISOString().slice(0, 10);
                    return dateStr === today;
                },

                async loadBookings() {
                    this.isLoadingBookings = true;
                    try {
                        const res = await fetch('/api_booking.php?action=list_bookings');
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.bookings = data.data || [];
                        }
                        await this.loadClosureRules();
                    } catch (e) {
                        console.error('Failed to load bookings:', e);
                    } finally {
                        this.isLoadingBookings = false;
                    }
                },

                async updateBookingStatus(id, newStatus) {
                    try {
                        const formData = new FormData();
                        formData.append('id', id);
                        formData.append('status', newStatus);
                        const res = await fetch('/api_booking.php?action=update_status', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            const b = this.bookings.find(x => x.id == id);
                            if (b) b.status = newStatus;
                            this.showToast(`Booking #${id} status changed to ${newStatus}`);
                        } else {
                            alert(data.message || 'Status update failed.');
                        }
                    } catch (e) {
                        alert('Server error updating status.');
                    }
                },

                async deleteBooking(b) {
                    if (!confirm(`Delete booking #${b.id} for ${b.customer_name}?`)) return;
                    try {
                        const res = await fetch(`/api_booking.php?action=delete_booking&id=${b.id}`);
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.bookings = this.bookings.filter(x => x.id !== b.id);
                            this.showToast(`Booking #${b.id} deleted.`);
                        } else {
                            alert(data.message || 'Failed to delete booking.');
                        }
                    } catch (e) {
                        alert('Error deleting booking.');
                    }
                },

                formatWhatsAppPhone(phone) {
                    if (!phone) return '';
                    let clean = phone.replace(/[^0-9]/g, '');
                    if (clean.startsWith('0') && clean.length === 10) {
                        clean = '61' + clean.substring(1);
                    } else if (clean.startsWith('61')) {
                        // already has 61
                    } else if (clean.length === 9 && clean.startsWith('4')) {
                        clean = '61' + clean;
                    }
                    return clean;
                },

                async confirmAndWhatsApp(b) {
                    // 1. If status is not Confirmed, update it in DB
                    if (b.status !== 'Confirmed') {
                        await this.updateBookingStatus(b.id, 'Confirmed');
                    }

                    // 2. Prepare WhatsApp message
                    const cleanPhone = this.formatWhatsAppPhone(b.phone);
                    const msg = `Hi ${b.customer_name}, this is David Hair Studio Springvale.\n\nYour fitting appointment has been CONFIRMED:\n📅 Date: ${b.booking_date}\n⏰ Time: ${b.booking_time}\n✂️ Service: ${b.service_type}\n📍 Studio: David Hair Studio, Springvale VIC, Melbourne\n\nPlease let us know if you have any questions or need to reschedule. See you soon!`;

                    const url = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(msg)}`;
                    window.open(url, '_blank');
                    this.showToast(`Booking #${b.id} Confirmed & WhatsApp launched!`);
                },

                addToGoogleCalendar(b) {
                    // Parse time to hours (e.g. 11:00 AM, 01:00 PM)
                    let match = (b.booking_time || '').match(/(\d+):(\d+)\s*(AM|PM)?/i);
                    let startH = 11;
                    let endH = 12;
                    if (match) {
                        let h = parseInt(match[1]);
                        let ampm = match[3] ? match[3].toUpperCase() : '';
                        if (ampm === 'PM' && h < 12) h += 12;
                        if (ampm === 'AM' && h === 12) h = 0;
                        startH = h;
                        endH = h + 1;
                    }

                    const dateClean = (b.booking_date || '').replace(/[^0-9]/g, '');
                    const startStr = dateClean + 'T' + String(startH).padStart(2, '0') + '0000';
                    const endStr = dateClean + 'T' + String(endH).padStart(2, '0') + '0000';
                    const datesParam = `${startStr}/${endStr}`;

                    const title = `[David Hair Fitting] ${b.customer_name} (${b.booking_time})`;
                    const details = `Customer: ${b.customer_name}\nPhone: ${b.phone}\nService: ${b.service_type}\nBooking ID: #FIT-${b.id}\nStatus: ${b.status}\nNotes: ${b.notes || 'None'}`;
                    const location = `David Hair Fitting Studio, Springvale VIC, Melbourne, Australia`;

                    const gcalUrl = `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(title)}&dates=${datesParam}&details=${encodeURIComponent(details)}&location=${encodeURIComponent(location)}`;
                    window.open(gcalUrl, '_blank');
                    this.showToast(`Google Calendar link opened for #${b.id}!`);
                },

                initWeek() {
                    this.goToMondayWeek();
                },

                formatDate(d) {
                    if (!d) return '';
                    const dateObj = (d instanceof Date) ? d : new Date(d);
                    const year = dateObj.getFullYear();
                    const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                    const day = String(dateObj.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                },

                getMonday(d) {
                    const date = new Date(d);
                    const day = date.getDay(); // 0 is Sun, 1 is Mon...
                    const diff = date.getDate() - day + (day === 0 ? -6 : 1);
                    return new Date(date.setDate(diff));
                },

                setStartDate(val) {
                    if (!val) return;
                    this.weekStartDate = val;
                },

                goToTodayWeek() {
                    this.weekStartDate = this.formatDate(new Date());
                },

                goToMondayWeek() {
                    const now = new Date();
                    this.weekStartDate = this.formatDate(this.getMonday(now));
                },

                prevWeek() {
                    if (!this.weekStartDate) this.initWeek();
                    const parts = this.weekStartDate.split('-');
                    const current = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
                    current.setDate(current.getDate() - 7);
                    this.weekStartDate = this.formatDate(current);
                },

                nextWeek() {
                    if (!this.weekStartDate) this.initWeek();
                    const parts = this.weekStartDate.split('-');
                    const current = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
                    current.setDate(current.getDate() + 7);
                    this.weekStartDate = this.formatDate(current);
                },

                jumpToDate(val) {
                    this.setStartDate(val);
                },

                handleDragStart(e, b) {
                    this.draggedBooking = b;
                    if (e.dataTransfer) {
                        e.dataTransfer.effectAllowed = 'move';
                        try {
                            e.dataTransfer.setData('text/plain', String(b.id));
                        } catch (err) {}
                    }
                },

                handleDragEnd(e) {
                    this.draggedBooking = null;
                    this.dragOverCell = '';
                },

                handleDragOver(e, dateStr, slot) {
                    e.preventDefault();
                    if (e.dataTransfer) {
                        e.dataTransfer.dropEffect = 'move';
                    }
                    const key = dateStr + '_' + slot;
                    if (this.dragOverCell !== key) {
                        this.dragOverCell = key;
                    }
                },

                handleDragLeave(e, dateStr, slot) {
                    if (e.currentTarget && e.relatedTarget && e.currentTarget.contains(e.relatedTarget)) {
                        return;
                    }
                    const key = dateStr + '_' + slot;
                    if (this.dragOverCell === key) {
                        this.dragOverCell = '';
                    }
                },

                async handleDrop(e, targetDate, targetSlot) {
                    e.preventDefault();
                    this.dragOverCell = '';
                    if (!this.draggedBooking) return;

                    const b = this.draggedBooking;
                    const oldDate = b.booking_date;
                    const oldTime = b.booking_time;
                    const newTime = this.convertSlotToAmPm(targetSlot);

                    // If dropped on the exact same slot, reset
                    if (oldDate === targetDate && oldTime === newTime) {
                        this.draggedBooking = null;
                        return;
                    }

                    // Check if target date is closed
                    const closureCheck = this.checkDateClosed(targetDate);
                    if (closureCheck.isClosed) {
                        alert(`Cannot move appointment: Selected date (${targetDate}) is closed (${closureCheck.reason}).`);
                        this.draggedBooking = null;
                        return;
                    }

                    const confirmMsg = `[Reschedule Appointment]\n\nCustomer: ${b.customer_name} (#FIT-${b.id})\n\nFrom: ${oldDate} ${oldTime}\nTo: ${targetDate} ${newTime}\n\nDo you want to move this appointment to the new date and time?`;
                    if (!confirm(confirmMsg)) {
                        this.draggedBooking = null;
                        return;
                    }

                    // Optimistic UI update
                    b.booking_date = targetDate;
                    b.booking_time = newTime;
                    const bookingId = b.id;
                    this.draggedBooking = null;

                    try {
                        const formData = new FormData();
                        formData.append('id', bookingId);
                        formData.append('booking_date', targetDate);
                        formData.append('booking_time', newTime);

                        const res = await fetch('/api_booking.php?action=reschedule_booking', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast(`✅ Booking #${bookingId} rescheduled to ${targetDate} ${newTime}`);
                        } else {
                            // Revert on error
                            b.booking_date = oldDate;
                            b.booking_time = oldTime;
                            alert(data.message || 'Failed to reschedule appointment');
                        }
                    } catch (err) {
                        // Revert on network error
                        b.booking_date = oldDate;
                        b.booking_time = oldTime;
                        alert('Network error rescheduling appointment: ' + err.message);
                    }
                },

                formatSlotLabel(slot) {
                    const h = parseInt(slot.split(':')[0], 10);
                    const ampm = h >= 12 ? 'PM' : 'AM';
                    const displayH = h > 12 ? h - 12 : (h === 0 ? 12 : h);
                    return `${displayH}:00 ${ampm}`;
                },

                parseBookingHour(timeStr) {
                    if (!timeStr) return null;
                    const match = timeStr.match(/(\d{1,2}):(\d{2})\s*(AM|PM)?/i);
                    if (!match) return null;
                    let h = parseInt(match[1], 10);
                    const ampm = match[3] ? match[3].toUpperCase() : '';
                    if (ampm === 'PM' && h < 12) h += 12;
                    if (ampm === 'AM' && h === 12) h = 0;
                    return String(h).padStart(2, '0') + ':00';
                },

                getBookingsForSlot(dateStr, hourSlot) {
                    let list = this.bookings.filter(b => {
                        if (b.booking_date !== dateStr) return false;
                        const bHour = this.parseBookingHour(b.booking_time);
                        return bHour === hourSlot;
                    });

                    const query = (this.bookingSearchQuery || '').toLowerCase().trim();
                    if (query) {
                        list = list.filter(b => 
                            (b.customer_name && b.customer_name.toLowerCase().includes(query)) ||
                            (b.phone && b.phone.toLowerCase().includes(query)) ||
                            (b.service_type && b.service_type.toLowerCase().includes(query)) ||
                            (b.notes && b.notes.toLowerCase().includes(query)) ||
                            ('fit-' + b.id).includes(query)
                        );
                    }
                    if (this.bookingStatusFilter !== 'All') {
                        list = list.filter(b => b.status === this.bookingStatusFilter);
                    }
                    return list;
                },

                openBookingDetail(b) {
                    if (this.draggedBooking) return;
                    this.selectedBooking = { ...b };
                    this.bookingDetailModalOpen = true;
                },

                closeBookingDetail() {
                    this.bookingDetailModalOpen = false;
                    this.selectedBooking = null;
                },

                async saveSelectedBookingNotes() {
                    if (!this.selectedBooking) return;
                    try {
                        const formData = new FormData();
                        formData.append('id', this.selectedBooking.id);
                        formData.append('status', this.selectedBooking.status);
                        formData.append('notes', this.selectedBooking.notes || '');
                        const res = await fetch('/api_booking.php?action=update_status', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            const b = this.bookings.find(x => x.id == this.selectedBooking.id);
                            if (b) {
                                b.status = this.selectedBooking.status;
                                b.notes = this.selectedBooking.notes;
                            }
                            this.showToast(`Booking #${this.selectedBooking.id} notes saved!`);
                        } else {
                            alert(data.message || 'Update failed');
                        }
                    } catch (e) {
                        alert('Server error saving booking notes.');
                    }
                },

                openNewBookingModal(dateStr = '', timeSlot = '') {
                    this.newBookingForm = {
                        customer_name: '',
                        phone: '',
                        email: '',
                        service_type: 'Free Consultation (15 mins)',
                        booking_date: dateStr || this.formatDate(new Date()),
                        booking_time: timeSlot ? this.convertSlotToAmPm(timeSlot) : '11:00 AM',
                        notes: ''
                    };
                    this.newBookingModalOpen = true;
                },

                convertSlotToAmPm(slot) {
                    const h = parseInt(slot.split(':')[0], 10);
                    const ampm = h >= 12 ? 'PM' : 'AM';
                    const displayH = h > 12 ? h - 12 : (h === 0 ? 12 : h);
                    return `${String(displayH).padStart(2, '0')}:00 ${ampm}`;
                },

                async submitNewBooking() {
                    if (!this.newBookingForm.customer_name || !this.newBookingForm.phone || !this.newBookingForm.booking_date || !this.newBookingForm.booking_time) {
                        alert('Please enter customer name, phone number, booking date, and time.');
                        return;
                    }
                    try {
                        const formData = new FormData();
                        formData.append('customer_name', this.newBookingForm.customer_name);
                        formData.append('phone', this.newBookingForm.phone);
                        formData.append('email', this.newBookingForm.email || '');
                        formData.append('service_type', this.newBookingForm.service_type);
                        formData.append('booking_date', this.newBookingForm.booking_date);
                        formData.append('booking_time', this.newBookingForm.booking_time);
                        formData.append('notes', this.newBookingForm.notes || '');

                        const res = await fetch('/api_booking.php?action=create_booking', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast(`✅ New fitting appointment (#FIT-${data.booking_id}) registered!`);
                            this.newBookingModalOpen = false;
                            await this.loadBookings();
                        } else {
                            alert(data.message || 'Failed to register appointment');
                        }
                    } catch (e) {
                        alert('Network error registering appointment');
                    }
                },

                // Closure & Holiday Rules Management Methods
                async loadClosureRules() {
                    this.isLoadingClosureRules = true;
                    try {
                        const res = await fetch('/api_booking.php?action=get_closure_rules');
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.closureRules = {
                                regular_off_days: data.regular_off_days || [0],
                                closure_periods: data.closure_periods || []
                            };
                        }
                    } catch (e) {
                        console.error('Failed to load closure rules:', e);
                    } finally {
                        this.isLoadingClosureRules = false;
                    }
                },

                openHolidayModal() {
                    this.isHolidayModalOpen = true;
                    this.loadClosureRules();
                },

                async openNotificationModal() {
                    this.isNotificationModalOpen = true;
                    this.isLoadingNotificationConfig = true;
                    try {
                        const res = await fetch('/api_booking.php?action=get_notification_config');
                        const data = await res.json();
                        if (data.status === 'success' && data.data) {
                            this.notificationConfig = {
                                telegram_bot_token: data.data.telegram_bot_token_masked || data.data.telegram_bot_token || '',
                                telegram_chat_id: data.data.telegram_chat_id || '',
                                telegram_enabled: data.data.telegram_enabled ?? '1',
                                notification_email: data.data.notification_email || 'shc9607@gmail.com',
                                email_enabled: data.data.email_enabled ?? '1'
                            };
                        }
                    } catch (e) {
                        console.error('Failed to load notification config:', e);
                    } finally {
                        this.isLoadingNotificationConfig = false;
                    }
                },

                async saveNotificationConfig() {
                    this.isSavingNotificationConfig = true;
                    try {
                        const fd = new FormData();
                        fd.append('telegram_bot_token', this.notificationConfig.telegram_bot_token);
                        fd.append('telegram_chat_id', this.notificationConfig.telegram_chat_id);
                        fd.append('telegram_enabled', this.notificationConfig.telegram_enabled);
                        fd.append('notification_email', this.notificationConfig.notification_email);
                        fd.append('email_enabled', this.notificationConfig.email_enabled);

                        const res = await fetch('/api_booking.php?action=save_notification_config', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast('알림 설정이 성공적으로 저장되었습니다!');
                            this.isNotificationModalOpen = false;
                        } else {
                            alert(data.message || '저장 실패');
                        }
                    } catch (e) {
                        alert('서버 저장 에러');
                    } finally {
                        this.isSavingNotificationConfig = false;
                    }
                },

                async testTelegramAlert() {
                    if (!this.notificationConfig.telegram_bot_token || !this.notificationConfig.telegram_chat_id) {
                        alert('텔레그램 봇 토큰(Bot Token)과 챗 ID(Chat ID)를 먼저 입력해주세요.');
                        return;
                    }
                    this.isTestingTelegram = true;
                    try {
                        const fd = new FormData();
                        fd.append('type', 'telegram');
                        fd.append('telegram_bot_token', this.notificationConfig.telegram_bot_token);
                        fd.append('telegram_chat_id', this.notificationConfig.telegram_chat_id);

                        const res = await fetch('/api_booking.php?action=test_notification', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            alert('✅ 텔레그램 테스트 알림이 성공적으로 전송되었습니다! 텔레그램 앱을 확인해보세요.');
                        } else {
                            alert('❌ 전송 실패: ' + (data.message || '오류 발생'));
                        }
                    } catch (e) {
                        alert('테스트 발송 서버 오류');
                    } finally {
                        this.isTestingTelegram = false;
                    }
                },

                async testEmailAlert() {
                    if (!this.notificationConfig.notification_email) {
                        alert('수신할 이메일 주소를 입력해주세요.');
                        return;
                    }
                    this.isTestingEmail = true;
                    try {
                        const fd = new FormData();
                        fd.append('type', 'email');
                        fd.append('notification_email', this.notificationConfig.notification_email);

                        const res = await fetch('/api_booking.php?action=test_notification', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            alert('✅ 이메일 테스트 발송 완료: ' + this.notificationConfig.notification_email);
                        } else {
                            alert('⚠️ 알림: ' + (data.message || '이메일 발송에 실패했습니다.'));
                        }
                    } catch (e) {
                        alert('테스트 발송 서버 오류');
                    } finally {
                        this.isTestingEmail = false;
                    }
                },

                isDayRegularOff(dayNum) {
                    return (this.closureRules.regular_off_days || []).includes(dayNum);
                },

                toggleRegularOffDay(dayNum) {
                    let list = [...(this.closureRules.regular_off_days || [])];
                    const idx = list.indexOf(dayNum);
                    if (idx > -1) {
                        list.splice(idx, 1);
                    } else {
                        list.push(dayNum);
                    }
                    list.sort((a, b) => a - b);
                    this.closureRules.regular_off_days = list;
                },

                async saveRegularOffDays() {
                    this.isSavingClosureRules = true;
                    try {
                        const formData = new FormData();
                        formData.append('days', JSON.stringify(this.closureRules.regular_off_days || []));
                        const res = await fetch('/api_booking.php?action=save_regular_off_days', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.closureRules.regular_off_days = data.regular_off_days || [];
                            this.showToast('✅ Regular off-days (정기휴일) updated successfully.');
                        } else {
                            alert(data.message || 'Failed to save regular off-days.');
                        }
                    } catch (e) {
                        alert('Server error saving regular off-days.');
                    } finally {
                        this.isSavingClosureRules = false;
                    }
                },

                async addClosurePeriod() {
                    if (!this.newClosurePeriod.start_date || !this.newClosurePeriod.end_date) {
                        alert('Please select both Start Date and End Date.');
                        return;
                    }
                    this.isSavingClosureRules = true;
                    try {
                        const formData = new FormData();
                        formData.append('start_date', this.newClosurePeriod.start_date);
                        formData.append('end_date', this.newClosurePeriod.end_date);
                        formData.append('reason', this.newClosurePeriod.reason || 'Salon Holiday');

                        const res = await fetch('/api_booking.php?action=add_closure_period', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.closureRules.closure_periods = data.closure_periods || [];
                            this.newClosurePeriod = { start_date: '', end_date: '', reason: '' };
                            this.showToast('✅ Holiday closure period (휴무 기간) registered.');
                        } else {
                            alert(data.message || 'Failed to add closure period.');
                        }
                    } catch (e) {
                        alert('Server error adding closure period.');
                    } finally {
                        this.isSavingClosureRules = false;
                    }
                },

                async deleteClosurePeriod(period) {
                    if (!confirm(`Delete holiday closure period "${period.reason || 'Holiday'}" (${period.start_date} ~ ${period.end_date})?`)) return;
                    try {
                        const res = await fetch(`/api_booking.php?action=delete_closure_period&id=${period.id}`);
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.closureRules.closure_periods = data.closure_periods || [];
                            this.showToast('✅ Closure period removed.');
                        } else {
                            alert(data.message || 'Failed to delete closure period.');
                        }
                    } catch (e) {
                        alert('Error deleting closure period.');
                    }
                },

                checkDateClosed(dateStr) {
                    if (!dateStr) return { isClosed: false, reason: '' };
                    const parts = dateStr.split('-');
                    if (parts.length !== 3) return { isClosed: false, reason: '' };
                    const d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
                    const dayOfWeek = d.getDay();
                    const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

                    if ((this.closureRules.regular_off_days || []).includes(dayOfWeek)) {
                        return { isClosed: true, reason: `Regular Off-Day (${dayNames[dayOfWeek]})` };
                    }

                    const periods = this.closureRules.closure_periods || [];
                    for (const p of periods) {
                        if (dateStr >= p.start_date && dateStr <= p.end_date) {
                            return { isClosed: true, reason: p.reason || 'Salon Holiday' };
                        }
                    }

                    return { isClosed: false, reason: '' };
                },

                // ==========================================
                // SECTION & MENU MANAGER METHODS
                // ==========================================
                sections: [],
                activeSectionFilter: 'All',
                isSavingSections: false,
                draggedSec: null,
                dragOverId: null,

                onDragStart(evt, sec) {
                    this.draggedSec = sec;
                    this.dragOverId = null;
                    try {
                        evt.dataTransfer.effectAllowed = 'move';
                        evt.dataTransfer.setData('text/plain', String(sec.id));
                    } catch (e) {}
                },

                onDragOver(evt, sec) {
                    evt.preventDefault();
                    if (evt.dataTransfer) {
                        evt.dataTransfer.dropEffect = 'move';
                    }
                    if (this.draggedSec && this.draggedSec.id !== sec.id) {
                        this.dragOverId = sec.id;
                    }
                },

                onDragEnter(evt, sec) {
                    if (this.draggedSec && this.draggedSec.id !== sec.id) {
                        this.dragOverId = sec.id;
                    }
                },

                onDragLeave(evt, sec) {
                    if (evt.currentTarget && evt.relatedTarget && evt.currentTarget.contains(evt.relatedTarget)) {
                        return;
                    }
                    if (this.dragOverId === sec.id) {
                        this.dragOverId = null;
                    }
                },

                onDrop(evt, targetSec) {
                    evt.preventDefault();
                    if (!this.draggedSec || this.draggedSec.id === targetSec.id) {
                        this.draggedSec = null;
                        this.dragOverId = null;
                        return;
                    }

                    this.sections.sort((a, b) => (Number(a.sort_order) || 0) - (Number(b.sort_order) || 0));

                    const fromIdx = this.sections.findIndex(s => s.id === this.draggedSec.id);
                    const toIdx = this.sections.findIndex(s => s.id === targetSec.id);

                    if (fromIdx !== -1 && toIdx !== -1) {
                        const [moved] = this.sections.splice(fromIdx, 1);
                        this.sections.splice(toIdx, 0, moved);

                        this.normalizeAndSaveSectionOrders();
                        this.showToast(`"${moved.name}" moved to position #${toIdx + 1}`);
                    }

                    this.draggedSec = null;
                    this.dragOverId = null;
                },

                onDragEnd(evt) {
                    this.draggedSec = null;
                    this.dragOverId = null;
                },

                get filteredSectionsList() {
                    if (this.activeSectionFilter === 'All') return this.sections;
                    return this.sections.filter(s => s.category === this.activeSectionFilter);
                },

                get visibleSectionsCount() {
                    return this.sections.filter(s => s.is_visible == 1).length;
                },

                get hiddenSectionsCount() {
                    return this.sections.filter(s => s.is_visible == 0).length;
                },

                get inMenuSectionsCount() {
                    return this.sections.filter(s => s.in_menu == 1).length;
                },

                async loadSections() {
                    try {
                        const res = await fetch('api_sections.php?action=get_public_sections&t=' + Date.now());
                        const data = await res.json();
                        if (data.status === 'success' && Array.isArray(data.sections)) {
                            this.sections = data.sections.sort((a, b) => (Number(a.sort_order) || 0) - (Number(b.sort_order) || 0));
                        }
                    } catch (e) {
                        console.error('Failed to load sections:', e);
                    }
                },

                changeOrder(sec, newOrderVal) {
                    const targetPos = parseInt(newOrderVal, 10);
                    if (isNaN(targetPos) || targetPos < 1) {
                        this.sections = [...this.sections];
                        return;
                    }

                    this.sections.sort((a, b) => (Number(a.sort_order) || 0) - (Number(b.sort_order) || 0));

                    const fromIdx = this.sections.findIndex(s => s.id === sec.id);
                    if (fromIdx === -1) return;

                    const toIdx = Math.max(0, Math.min(this.sections.length - 1, targetPos - 1));

                    if (fromIdx === toIdx) {
                        sec.sort_order = toIdx + 1;
                        this.sections = [...this.sections];
                        return;
                    }

                    const [moved] = this.sections.splice(fromIdx, 1);
                    this.sections.splice(toIdx, 0, moved);

                    this.normalizeAndSaveSectionOrders();
                    this.showToast(`"${moved.name}" moved to position #${toIdx + 1}`);
                },

                moveSection(sec, direction) {
                    this.sections.sort((a, b) => (Number(a.sort_order) || 0) - (Number(b.sort_order) || 0));
                    const currIdx = this.sections.findIndex(s => s.id === sec.id);
                    if (currIdx === -1) return;
                    const targetIdx = currIdx + direction;
                    if (targetIdx < 0 || targetIdx >= this.sections.length) return;

                    const [moved] = this.sections.splice(currIdx, 1);
                    this.sections.splice(targetIdx, 0, moved);

                    this.normalizeAndSaveSectionOrders();
                    this.showToast(`"${moved.name}" moved to position #${targetIdx + 1}`);
                },

                isFirstSection(sec) {
                    if (!this.sections.length) return true;
                    return this.sections[0].id === sec.id;
                },

                isLastSection(sec) {
                    if (!this.sections.length) return true;
                    return this.sections[this.sections.length - 1].id === sec.id;
                },

                normalizeAndSaveSectionOrders() {
                    this.sections.forEach((s, idx) => {
                        s.sort_order = idx + 1;
                    });
                    this.sections = [...this.sections];
                    this.saveAllSections();
                },

                async toggleSectionVisibility(sec) {
                    const nextVal = sec.is_visible ? 0 : 1;
                    sec.is_visible = nextVal;
                    try {
                        const formData = new FormData();
                        formData.append('id', sec.id);
                        formData.append('section_key', sec.section_key);
                        formData.append('is_visible', nextVal);

                        const res = await fetch('api_sections.php?action=toggle_visibility', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast(`"${sec.name}" is now ${nextVal ? 'Visible' : 'Hidden'} on homepage.`);
                        }
                    } catch (e) {
                        this.showToast('Error saving visibility: ' + e.message);
                    }
                },

                async toggleSectionMenu(sec) {
                    const nextVal = sec.in_menu ? 0 : 1;
                    sec.in_menu = nextVal;
                    try {
                        const formData = new FormData();
                        formData.append('id', sec.id);
                        formData.append('section_key', sec.section_key);
                        formData.append('in_menu', nextVal);

                        const res = await fetch('api_sections.php?action=toggle_menu', {
                            method: 'POST',
                            body: formData
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast(`"${sec.menu_title}" ${nextVal ? 'added to' : 'removed from'} navigation menu.`);
                        }
                    } catch (e) {
                        this.showToast('Error saving menu setting: ' + e.message);
                    }
                },

                async saveAllSections() {
                    this.isSavingSections = true;
                    try {
                        const res = await fetch('api_sections.php?action=bulk_update', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ sections: this.sections })
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            try {
                                const orders = {};
                                const visibility = {};
                                const in_menu = {};
                                this.sections.forEach(s => {
                                    orders[s.section_key] = Number(s.sort_order);
                                    visibility[s.section_key] = Number(s.is_visible) === 1;
                                    in_menu[s.section_key] = Number(s.in_menu) === 1;
                                });
                                localStorage.setItem('dh_sections_cache', JSON.stringify({
                                    visibility,
                                    in_menu,
                                    orders,
                                    sections: this.sections,
                                    timestamp: Date.now()
                                }));
                            } catch (eCache) {}
                            this.showToast('All section & menu configurations saved to database!');
                        } else {
                            this.showToast(data.message || 'Save failed.');
                        }
                    } catch (e) {
                        this.showToast('Failed to save changes: ' + e.message);
                    } finally {
                        this.isSavingSections = false;
                    }
                },

                async resetAllSectionsToVisible() {
                    if (!confirm('Do you want to reset and show all sections on the homepage?')) return;
                    try {
                        const res = await fetch('api_sections.php?action=reset_defaults', { method: 'POST' });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.sections.forEach(s => s.is_visible = 1);
                            this.showToast('All sections are now set to visible.');
                        }
                    } catch (e) {
                        this.showToast('Reset failed: ' + e.message);
                    }
                },

                // ==========================================
                // INVOICES & RECEIPTS MANAGEMENT METHODS
                // ==========================================
                invoices: [],
                invoiceStats: {
                    total_count: 0,
                    total_amount_all: 0,
                    total_paid: 0,
                    total_unpaid: 0,
                    unpaid_count: 0,
                    this_month_paid: 0
                },
                isLoadingInvoices: false,
                invoiceSearchQuery: '',
                invoiceStatusFilter: 'All',
                isInvoiceModalOpen: false,
                invoiceModalMode: 'create', // 'create' or 'edit'
                isSavingInvoice: false,
                isInvoicePrintModalOpen: false,
                selectedInvoice: null,
                isSendingTelegramInvoice: false,

                // Invoice Form State
                invoiceForm: {
                    id: null,
                    invoice_number: '',
                    invoice_type: 'Tax Invoice',
                    invoice_date: new Date().toISOString().split('T')[0],
                    due_date: '',
                    customer_name: '',
                    customer_phone: '',
                    customer_email: '',
                    customer_address: '',
                    payment_method: 'Card / EFTPOS',
                    status: 'Paid',
                    tax_rate: 10,
                    tax_included: true,
                    discount: 0,
                    notes: 'Thank you for choosing David Hair Systems. All custom hair systems include 1 complimentary fitting check & styling touch-up within 7 days.',
                    send_telegram_on_create: true,
                    items: [
                        { item_name: 'Men Custom Toupee (Standard Skin)', description: 'Ultra-thin 0.06mm skin base European hair', quantity: 1, unit_price: 650.00, amount: 650.00 },
                        { item_name: 'VIP 1-on-1 Fitting Consultation', description: 'Cut, blend & perimeter attachment', quantity: 1, unit_price: 150.00, amount: 150.00 }
                    ]
                },

                // Preset Services for Quick Selection
                salonServicePresets: [
                    { name: 'VIP 1-on-1 Fitting Consultation', price: 150.00, desc: 'Complete custom fitting, sizing & attachment' },
                    { name: 'Men Custom Toupee (Standard Skin)', price: 650.00, desc: 'Ultra-thin 0.06mm skin base European hair' },
                    { name: 'Men Custom Toupee (French/Swiss Lace)', price: 680.00, desc: 'Breathable Swiss lace base custom contour' },
                    { name: 'Toupee Maintenance & Scalp Clean', price: 120.00, desc: 'Deep scalp wash, adhesive removal & re-taping' },
                    { name: 'Haircut & Natural Hair Blend', price: 60.00, desc: 'Precision blend cut with natural bio-hair' },
                    { name: 'Base Perimeter Re-bonding Service', price: 80.00, desc: 'Front hairline adhesive touch-up & bond' },
                    { name: 'Ultra-Hold Contour Tape Roll (36pcs)', price: 35.00, desc: 'Medical-grade 4-week double-sided adhesive' },
                    { name: 'Ghost Bond XL Adhesive (1.3oz)', price: 45.00, desc: 'Water-based invisible lace scalp bond' },
                    { name: 'Scalp Protector Dab-On Primer', price: 28.00, desc: 'Sweat & oil barrier skin primer' },
                    { name: 'Custom Order Booking Deposit', price: 200.00, desc: 'Non-refundable fitting template deposit' }
                ],

                get filteredInvoices() {
                    return this.invoices.filter(inv => {
                        const q = this.invoiceSearchQuery.toLowerCase().trim();
                        const matchesQuery = !q ||
                            (inv.invoice_number && inv.invoice_number.toLowerCase().includes(q)) ||
                            (inv.customer_name && inv.customer_name.toLowerCase().includes(q)) ||
                            (inv.customer_phone && inv.customer_phone.toLowerCase().includes(q)) ||
                            (inv.customer_email && inv.customer_email.toLowerCase().includes(q));

                        const matchesStatus = this.invoiceStatusFilter === 'All' || inv.status === this.invoiceStatusFilter;
                        return matchesQuery && matchesStatus;
                    });
                },

                get computedInvoiceSubtotal() {
                    if (!this.invoiceForm.items || !this.invoiceForm.items.length) return 0;
                    return this.invoiceForm.items.reduce((sum, it) => {
                        const q = Number(it.quantity) || 0;
                        const p = Number(it.unit_price) || 0;
                        return sum + (q * p);
                    }, 0);
                },

                get computedInvoiceTax() {
                    if ((this.invoiceForm.payment_method || '').trim().toLowerCase() === 'cash') {
                        return 0;
                    }
                    const net = Math.max(0, this.computedInvoiceSubtotal - (Number(this.invoiceForm.discount) || 0));
                    if (this.invoiceForm.tax_included) {
                        return net / 11;
                    } else {
                        const rate = Number(this.invoiceForm.tax_rate) || 10;
                        return net * (rate / 100);
                    }
                },

                get computedInvoiceTotal() {
                    const net = Math.max(0, this.computedInvoiceSubtotal - (Number(this.invoiceForm.discount) || 0));
                    if ((this.invoiceForm.payment_method || '').trim().toLowerCase() === 'cash') {
                        return net;
                    }
                    if (this.invoiceForm.tax_included) {
                        return net;
                    } else {
                        return net + this.computedInvoiceTax;
                    }
                },

                async loadInvoices() {
                    this.isLoadingInvoices = true;
                    try {
                        const res = await fetch('api_invoices.php?action=list');
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.invoices = data.invoices || [];
                            this.invoiceStats = data.stats || this.invoiceStats;
                        }
                    } catch (e) {
                        console.error('Failed to load invoices:', e);
                    } finally {
                        this.isLoadingInvoices = false;
                    }
                },

                async openNewInvoiceModal() {
                    this.invoiceModalMode = 'create';
                    let nextNum = 'INV-' + new Date().toISOString().substring(2, 4) + (new Date().getMonth() + 1).toString().padStart(2, '0') + '-001';
                    try {
                        const res = await fetch('api_invoices.php?action=get_next_number');
                        const data = await res.json();
                        if (data.status === 'success' && data.next_number) {
                            nextNum = data.next_number;
                        }
                    } catch (e) {}

                    this.invoiceForm = {
                        id: null,
                        invoice_number: nextNum,
                        invoice_type: 'Tax Invoice',
                        invoice_date: new Date().toISOString().split('T')[0],
                        due_date: '',
                        customer_name: '',
                        customer_phone: '',
                        customer_email: '',
                        customer_address: '',
                        payment_method: 'Card / EFTPOS',
                        status: 'Paid',
                        tax_rate: 10,
                        tax_included: true,
                        discount: 0,
                        notes: 'Thank you for choosing David Hair Systems. All custom hair systems include 1 complimentary fitting check & styling touch-up within 7 days.',
                        send_telegram_on_create: true,
                        items: [
                            { item_name: 'Men Custom Toupee (Standard Skin)', description: 'Ultra-thin 0.06mm skin base European hair', quantity: 1, unit_price: 650.00, amount: 650.00 },
                            { item_name: 'VIP 1-on-1 Fitting Consultation', description: 'Cut, blend & perimeter attachment', quantity: 1, unit_price: 150.00, amount: 150.00 }
                        ]
                    };
                    this.isInvoiceModalOpen = true;
                },

                onSelectMemberDropdown(memberId) {
                    if (!memberId) return;
                    const m = this.members.find(mem => String(mem.id) === String(memberId));
                    if (m) {
                        this.invoiceForm.customer_name = m.full_name || '';
                        this.invoiceForm.customer_phone = m.phone || '';
                        this.invoiceForm.customer_email = m.email || '';
                        this.showToast(`Selected member: ${m.full_name}`);
                    }
                },

                onSelectServicePreset(idx) {
                    if (idx === '' || idx === undefined) return;
                    const preset = this.salonServicePresets[parseInt(idx, 10)];
                    if (preset) {
                        this.invoiceForm.items.push({
                            item_name: preset.name,
                            description: preset.desc,
                            quantity: 1,
                            unit_price: preset.price,
                            amount: preset.price
                        });
                        this.showToast(`Added "${preset.name}" ($${preset.price})`);
                    }
                },

                onSelectStockPreset(itemId) {
                    if (!itemId) return;
                    const item = this.items.find(i => String(i.id) === String(itemId));
                    if (item) {
                        const price = Number(item.price) || 0;
                        const desc = [item.category, item.base, item.size].filter(Boolean).join(' • ');
                        this.invoiceForm.items.push({
                            item_name: item.name,
                            description: desc,
                            quantity: 1,
                            unit_price: price,
                            amount: price
                        });
                        this.showToast(`Added stock item: "${item.name}" ($${price})`);
                    }
                },

                addInvoiceItem() {
                    this.invoiceForm.items.push({
                        item_name: '',
                        description: '',
                        quantity: 1,
                        unit_price: 0,
                        amount: 0
                    });
                },

                removeInvoiceItem(idx) {
                    if (this.invoiceForm.items.length > 1) {
                        this.invoiceForm.items.splice(idx, 1);
                    }
                },

                async saveInvoice() {
                    this.isSavingInvoice = true;
                    try {
                        const payload = {
                            ...this.invoiceForm,
                            subtotal: this.computedInvoiceSubtotal,
                            tax_amount: this.computedInvoiceTax,
                            total_amount: this.computedInvoiceTotal
                        };

                        const action = this.invoiceModalMode === 'edit' ? 'update' : 'create';
                        const res = await fetch(`api_invoices.php?action=${action}`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(payload)
                        });
                        const data = await res.json();

                        if (data.status === 'success') {
                            this.showToast(data.message || 'Invoice saved successfully!');
                            this.isInvoiceModalOpen = false;
                            await this.loadInvoices();

                            // Automatically open preview modal for the saved invoice
                            if (data.invoice) {
                                this.selectedInvoice = data.invoice;
                                this.isInvoicePrintModalOpen = true;
                            }
                        } else {
                            this.showToast('Save error: ' + (data.message || 'Unknown error'));
                        }
                    } catch (e) {
                        this.showToast('Network error while saving invoice: ' + e.message);
                    } finally {
                        this.isSavingInvoice = false;
                    }
                },

                async editInvoice(inv) {
                    try {
                        const res = await fetch(`api_invoices.php?action=get&id=${inv.id}`);
                        const data = await res.json();
                        if (data.status === 'success' && data.invoice) {
                            const i = data.invoice;
                            this.invoiceModalMode = 'edit';
                            this.invoiceForm = {
                                id: i.id,
                                invoice_number: i.invoice_number,
                                invoice_type: i.invoice_type,
                                invoice_date: i.invoice_date,
                                due_date: i.due_date || '',
                                customer_name: i.customer_name,
                                customer_phone: i.customer_phone || '',
                                customer_email: i.customer_email || '',
                                customer_address: i.customer_address || '',
                                payment_method: i.payment_method || 'Card / EFTPOS',
                                status: i.status || 'Paid',
                                tax_rate: Number(i.tax_rate) || 10,
                                tax_included: true,
                                discount: Number(i.discount) || 0,
                                notes: (i.notes || '').replace(/within 14 days/gi, 'within 7 days'),
                                send_telegram_on_create: false,
                                items: (i.items && i.items.length) ? i.items.map(it => ({
                                    item_name: it.item_name,
                                    description: it.description || '',
                                    quantity: Number(it.quantity) || 1,
                                    unit_price: Number(it.unit_price) || 0,
                                    amount: Number(it.amount) || 0
                                })) : [{ item_name: 'Salon Service', description: '', quantity: 1, unit_price: 100, amount: 100 }]
                            };
                            this.isInvoicePrintModalOpen = false;
                            this.isInvoiceModalOpen = true;
                        }
                    } catch (e) {
                        this.showToast('Failed to load invoice details: ' + e.message);
                    }
                },

                async deleteInvoice(inv) {
                    if (!confirm(`Are you sure you want to delete invoice "${inv.invoice_number}" for ${inv.customer_name}?`)) return;
                    try {
                        const res = await fetch('api_invoices.php?action=delete', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id: inv.id })
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast('Invoice deleted successfully');
                            await this.loadInvoices();
                        } else {
                            this.showToast(data.message || 'Delete failed');
                        }
                    } catch (e) {
                        this.showToast('Error deleting invoice: ' + e.message);
                    }
                },

                async quickToggleInvoiceStatus(inv) {
                    const nextStatus = inv.status === 'Paid' ? 'Unpaid / Due' : 'Paid';
                    try {
                        const res = await fetch('api_invoices.php?action=update_status', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id: inv.id, status: nextStatus })
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            inv.status = nextStatus;
                            this.showToast(`Invoice #${inv.invoice_number} marked as ${nextStatus}`);
                            await this.loadInvoices();
                        }
                    } catch (e) {
                        this.showToast('Failed to update status');
                    }
                },

                async openInvoicePreview(inv) {
                    try {
                        const res = await fetch(`api_invoices.php?action=get&id=${inv.id}`);
                        const data = await res.json();
                        if (data.status === 'success' && data.invoice) {
                            this.selectedInvoice = data.invoice;
                            this.isInvoicePrintModalOpen = true;
                        } else {
                            this.showToast('Failed to load invoice details');
                        }
                    } catch (e) {
                        this.showToast('Network error loading invoice');
                    }
                },

                printInvoice() {
                    window.print();
                },

                downloadInvoicePdf() {
                    if (!this.selectedInvoice) return;
                    const element = document.getElementById('printable-invoice');
                    if (!element) return;

                    const invNum = this.selectedInvoice.invoice_number || 'INV';
                    const custName = (this.selectedInvoice.customer_name || 'Customer').replace(/[^a-zA-Z0-9]/g, '_');
                    const filename = `DavidHair_${invNum}_${custName}.pdf`;

                    this.showToast('Generating high-resolution PDF...');

                    const opt = {
                        margin: [10, 10, 10, 10],
                        filename: filename,
                        image: { type: 'jpeg', quality: 0.98 },
                        html2canvas: { scale: 2, useCORS: true, logging: false },
                        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                    };

                    if (typeof html2pdf !== 'undefined') {
                        html2pdf().set(opt).from(element).save().then(() => {
                            this.showToast(`PDF downloaded: ${filename}`);
                        }).catch(err => {
                            console.error(err);
                            window.print();
                        });
                    } else {
                        window.print();
                    }
                },

                sendWhatsAppInvoice(inv) {
                    if (!inv) return;
                    const invNum = inv.invoice_number || 'N/A';
                    const date = inv.invoice_date || '';
                    const name = inv.customer_name || 'Customer';
                    const total = Number(inv.total_amount || 0).toFixed(2);
                    const payment = inv.payment_method || 'Card';
                    const status = inv.status || 'Paid';

                    let itemsText = '';
                    if (inv.items && inv.items.length) {
                        inv.items.forEach(it => {
                            itemsText += `• ${it.item_name} x ${it.quantity}: $${Number(it.amount).toFixed(2)}\n`;
                        });
                    }

                    const isCash = (inv.payment_method || '').trim().toLowerCase() === 'cash';
                    const docType = isCash 
                        ? ((inv.invoice_type || 'Invoice').replace(/tax\s*/i, '').trim() || 'Invoice')
                        : (inv.invoice_type || 'Tax Invoice');

                    const message = 
`🧾 *DAVID HAIR SHOP*
*${docType} / Receipt*
━━━━━━━━━━━━━━━━━━━━
🔖 *Invoice #:* ${invNum}
📅 *Date:* ${date}
👤 *Customer:* ${name}
━━━━━━━━━━━━━━━━━━━━
🛍️ *Purchased Items & Services:*
${itemsText}--------------------
💰 *Total Amount:* AUD $${total} (${status.toUpperCase()})
💳 *Payment:* ${payment}
━━━━━━━━━━━━━━━━━━━━
📍 Shop F16 (Level 1 Springvale Shopping Centre Central),
46-58 Buckingham Ave, Springvale VIC 3171
📞 +61 433 484 882 | www.davidhairshop.com
Thank you for choosing David Hair Shop!`;

                    let rawPhone = (inv.customer_phone || '').replace(/[^0-9]/g, '');
                    if (rawPhone.startsWith('0')) {
                        rawPhone = '61' + rawPhone.substring(1);
                    } else if (!rawPhone.startsWith('61') && rawPhone.length === 9) {
                        rawPhone = '61' + rawPhone;
                    }

                    const url = rawPhone ? 
                        `https://wa.me/${rawPhone}?text=${encodeURIComponent(message)}` :
                        `https://wa.me/?text=${encodeURIComponent(message)}`;

                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(message);
                    }

                    window.open(url, '_blank');
                    this.showToast('WhatsApp opened! Receipt text also copied to clipboard.');
                },

                async sendTelegramInvoice(inv) {
                    if (!inv) return;
                    this.isSendingTelegramInvoice = true;
                    try {
                        const res = await fetch('api_invoices.php?action=send_telegram', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id: inv.id })
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast('✅ Invoice notification sent to your Telegram!');
                        } else {
                            this.showToast('Telegram Error: ' + (data.message || 'Check bot settings'));
                        }
                    } catch (e) {
                        this.showToast('Failed to send Telegram message: ' + e.message);
                    } finally {
                        this.isSendingTelegramInvoice = false;
                    }
                },

                // B/A Gallery State
                galleryCases: [],
                isLoadingGallery: false,
                isSavingGalleryCase: false,
                gallerySearchQuery: '',
                galleryGenderFilter: 'all',
                galleryCategoryFilter: 'all',
                galleryCaseModalOpen: false,
                galleryModalMode: 'add',
                galleryForm: {
                    id: null,
                    gender: 'male',
                    category: 'Toupee',
                    title: '',
                    description: '',
                    hair_type: '',
                    age_group: '',
                    before_img: '',
                    after_img1: '',
                    after_img2: '',
                    after_img3: '',
                    after_img4: ''
                },
                galleryFiles: {
                    before: null,
                    after1: null,
                    after2: null,
                    after3: null,
                    after4: null
                },
                galleryPreviews: {
                    before: '',
                    after1: '',
                    after2: '',
                    after3: '',
                    after4: ''
                },
                lightboxOpen: false,
                lightboxSrc: '',
                lightboxTitle: '',

                openLightbox(src, title = 'Photo Zoom Preview') {
                    if (!src) return;
                    this.lightboxSrc = src;
                    this.lightboxTitle = title;
                    this.lightboxOpen = true;
                },

                get filteredGalleryCases() {
                    return this.galleryCases.filter(c => {
                        const matchGender = (this.galleryGenderFilter === 'all' || c.gender === this.galleryGenderFilter);
                        const matchCat = (this.galleryCategoryFilter === 'all' || 
                                          c.category === this.galleryCategoryFilter ||
                                          (this.galleryCategoryFilter === 'Toupee' && c.category === '투페') ||
                                          (this.galleryCategoryFilter === 'Full Wig' && c.category === '가발') ||
                                          (this.galleryCategoryFilter === 'Topper' && c.category === '톱퍼') ||
                                          (this.galleryCategoryFilter === 'Hairpiece' && c.category === '헤어피스'));
                        const q = this.gallerySearchQuery.trim().toLowerCase();
                        const matchQuery = !q || (
                            (c.title || '') + ' ' + (c.description || '') + ' ' + (c.hair_type || '') + ' ' + (c.category || '')
                        ).toLowerCase().includes(q);
                        return matchGender && matchCat && matchQuery;
                    });
                },

                async loadGalleryCases() {
                    this.isLoadingGallery = true;
                    try {
                        const res = await fetch('api_gallery.php', { cache: 'no-store' });
                        const json = await res.json();
                        if (json && json.success) {
                            this.galleryCases = json.data || [];
                        } else {
                            this.showToast('Failed to load gallery data.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Gallery API connection failed: ' + e.message, 'error');
                    } finally {
                        this.isLoadingGallery = false;
                    }
                },

                openGalleryCaseModal(mode = 'add', item = null) {
                    this.galleryModalMode = mode;
                    this.galleryFiles = { before: null, after1: null, after2: null, after3: null, after4: null };
                    this.galleryPreviews = { before: '', after1: '', after2: '', after3: '', after4: '' };
                    if (mode === 'edit' && item) {
                        this.galleryForm = { ...item };
                        // Normalize legacy Korean categories to English
                        if (this.galleryForm.category === '투페') this.galleryForm.category = 'Toupee';
                        else if (this.galleryForm.category === '가발') this.galleryForm.category = 'Full Wig';
                        else if (this.galleryForm.category === '톱퍼') this.galleryForm.category = 'Topper';
                        else if (this.galleryForm.category === '헤어피스') this.galleryForm.category = 'Hairpiece';

                        this.galleryPreviews.before = item.before_img || '';
                        this.galleryPreviews.after1 = item.after_img1 || '';
                        this.galleryPreviews.after2 = item.after_img2 || '';
                        this.galleryPreviews.after3 = item.after_img3 || '';
                        this.galleryPreviews.after4 = item.after_img4 || '';
                    } else {
                        this.galleryForm = {
                            id: null,
                            gender: 'male',
                            category: 'Toupee',
                            title: '',
                            description: '',
                            hair_type: '',
                            age_group: '',
                            before_img: '',
                            after_img1: '',
                            after_img2: '',
                            after_img3: '',
                            after_img4: ''
                        };
                    }
                    this.galleryCaseModalOpen = true;
                },

                onGalleryFileChange(e, slot) {
                    const file = e.target.files && e.target.files[0];
                    if (file) {
                        this.galleryFiles[slot] = file;
                        const reader = new FileReader();
                        reader.onload = (ev) => {
                            this.galleryPreviews[slot] = ev.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                },

                async saveGalleryCase() {
                    if (!this.galleryForm.title) {
                        this.showToast('Please enter a case title.', 'error');
                        return;
                    }
                    this.isSavingGalleryCase = true;
                    try {
                        const formData = new FormData();
                        formData.append('action', this.galleryModalMode === 'edit' ? 'update' : 'create');
                        if (this.galleryForm.id) formData.append('id', this.galleryForm.id);
                        formData.append('gender', this.galleryForm.gender);
                        formData.append('category', this.galleryForm.category);
                        formData.append('title', this.galleryForm.title);
                        formData.append('description', this.galleryForm.description || '');
                        formData.append('hair_type', this.galleryForm.hair_type || '');
                        formData.append('age_group', this.galleryForm.age_group || '');

                        if (this.galleryFiles.before) formData.append('before_file', this.galleryFiles.before);
                        formData.append('before_img', this.galleryForm.before_img || '');

                        if (this.galleryFiles.after1) formData.append('after1_file', this.galleryFiles.after1);
                        formData.append('after_img1', this.galleryForm.after_img1 || '');

                        if (this.galleryFiles.after2) formData.append('after2_file', this.galleryFiles.after2);
                        formData.append('after_img2', this.galleryForm.after_img2 || '');

                        if (this.galleryFiles.after3) formData.append('after3_file', this.galleryFiles.after3);
                        formData.append('after_img3', this.galleryForm.after_img3 || '');

                        if (this.galleryFiles.after4) formData.append('after4_file', this.galleryFiles.after4);
                        formData.append('after_img4', this.galleryForm.after_img4 || '');

                        const res = await fetch('api_gallery.php', {
                            method: 'POST',
                            body: formData
                        });
                        const json = await res.json();
                        if (json && json.success) {
                            this.showToast(this.galleryModalMode === 'edit' ? '✅ Case updated successfully.' : '✅ New B/A case published to gallery.');
                            this.galleryCaseModalOpen = false;
                            await this.loadGalleryCases();
                        } else {
                            this.showToast('Save failed: ' + (json.message || 'Error occurred'), 'error');
                        }
                    } catch (e) {
                        this.showToast('Network error: ' + e.message, 'error');
                    } finally {
                        this.isSavingGalleryCase = false;
                    }
                },

                async deleteGalleryCase(id, title) {
                    if (!confirm(`Are you sure you want to delete the case '${title}'?`)) return;
                    try {
                        const res = await fetch('api_gallery.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: 'action=delete&id=' + encodeURIComponent(id)
                        });
                        const json = await res.json();
                        if (json && json.success) {
                            this.showToast('✅ Case deleted successfully.');
                            await this.loadGalleryCases();
                        } else {
                            this.showToast('Delete failed: ' + (json.message || ''), 'error');
                        }
                    } catch (e) {
                        this.showToast('Network error: ' + e.message, 'error');
                    }
                },

                async deleteAllGalleryCases() {
                    if (!confirm('WARNING: Are you sure you want to delete ALL Before & After cases?\nThis action cannot be undone.')) return;
                    try {
                        const res = await fetch('api_gallery.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: 'action=delete_all'
                        });
                        const json = await res.json();
                        if (json && json.success) {
                            this.showToast('✅ All gallery cases have been deleted.');
                            await this.loadGalleryCases();
                        } else {
                            this.showToast('Delete failed: ' + (json.message || ''), 'error');
                        }
                    } catch (e) {
                        this.showToast('Network error: ' + e.message, 'error');
                    }
                },

                copyInvoiceText(inv) {
                    if (!inv) return;
                    const invNum = inv.invoice_number || 'N/A';
                    const date = inv.invoice_date || '';
                    const name = inv.customer_name || 'Customer';
                    const total = Number(inv.total_amount || 0).toFixed(2);
                    const payment = inv.payment_method || 'Card';
                    const status = inv.status || 'Paid';

                    let itemsText = '';
                    if (inv.items && inv.items.length) {
                        inv.items.forEach(it => {
                            itemsText += `• ${it.item_name} x ${it.quantity}: $${Number(it.amount).toFixed(2)}\n`;
                        });
                    }

                    const isCash = (inv.payment_method || '').trim().toLowerCase() === 'cash';
                    const docType = isCash 
                        ? ((inv.invoice_type || 'Invoice').replace(/tax\s*/i, '').trim() || 'Invoice')
                        : (inv.invoice_type || 'Tax Invoice');

                    const text = 
`[David Hair Shop - ${docType}]
Invoice #: ${invNum}
Date: ${date}
Customer: ${name}
Phone: ${inv.customer_phone || '-'}
--------------------------------
${itemsText}--------------------------------
Subtotal: $${Number(inv.subtotal || 0).toFixed(2)}
Total AUD: $${total} (${status})
Payment: ${payment}
--------------------------------
David Hair Shop Springvale
Shop F16 (Level 1 Springvale Shopping Centre Central),
46-58 Buckingham Ave, Springvale VIC 3171
Tel: +61 433 484 882 | www.davidhairshop.com`;

                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(text);
                        this.showToast('Receipt text copied to clipboard!');
                    }
                },

                // ==========================================
                // WEBSITE VISITOR DAILY ANALYTICS METHODS
                // ==========================================
                async fetchTodayBadge() {
                    try {
                        const res = await fetch('api_analytics.php?action=summary&period=today', { cache: 'no-store' });
                        const data = await res.json();
                        if (data && data.status === 'success' && data.kpis) {
                            this.analyticsKpi.today_visitors = data.kpis.today_visitors || 0;
                            this.analyticsKpi.today_views = data.kpis.today_views || 0;
                        }
                    } catch(e) {}
                },

                setAnalyticsPeriod(p) {
                    this.analyticsPeriod = p;
                    if (p !== 'custom') {
                        this.loadAnalytics(p);
                    }
                },

                async loadAnalytics(periodOverride) {
                    const period = periodOverride || this.analyticsPeriod;
                    this.isLoadingAnalytics = true;
                    try {
                        let url = `api_analytics.php?action=summary&period=${period}&exclude_admin=${this.analyticsExcludeAdmin ? 1 : 0}&exclude_bots=${this.analyticsExcludeBots ? 1 : 0}`;
                        if (period === 'custom' && this.analyticsStartDate && this.analyticsEndDate) {
                            url += `&start_date=${this.analyticsStartDate}&end_date=${this.analyticsEndDate}`;
                        }
                        const res = await fetch(url, { cache: 'no-store' });
                        const data = await res.json();
                        if (data && data.status === 'success') {
                            this.analyticsKpi = data.kpis || this.analyticsKpi;
                            this.analyticsDailyTrends = data.daily_trends || [];
                            this.analyticsHourlyTrends = data.hourly_trends || [];
                            this.analyticsTopPages = data.top_pages || [];
                            this.analyticsTopReferrers = data.top_referrers || [];
                            this.analyticsDevices = data.devices || [];
                            this.analyticsBrowsers = data.browsers || [];
                            this.analyticsOperatingSystems = data.operating_systems || [];
                            this.analyticsLocations = data.locations || [];
                            this.analyticsEvents = data.events || [];

                            this.$nextTick(() => {
                                this.renderAnalyticsCharts();
                            });
                        }
                    } catch (e) {
                        console.error('Analytics load error:', e);
                    } finally {
                        this.isLoadingAnalytics = false;
                    }
                    this.loadAnalyticsLogs(1);
                },

                renderAnalyticsCharts() {
                    if (typeof Chart === 'undefined') return;

                    // 1. Daily Trend Chart (Area + Line)
                    const dailyCanvas = document.getElementById('analyticsDailyChart');
                    if (dailyCanvas) {
                        if (this.chartDailyInstance) this.chartDailyInstance.destroy();
                        const ctx = dailyCanvas.getContext('2d');
                        const labels = this.analyticsDailyTrends.map(d => d.display_date || d.date);
                        const pvData = this.analyticsDailyTrends.map(d => d.pageviews);
                        const uvData = this.analyticsDailyTrends.map(d => d.unique_visitors);

                        this.chartDailyInstance = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        type: 'line',
                                        label: '순방문자 (UV)',
                                        data: uvData,
                                        borderColor: '#10B981',
                                        backgroundColor: 'rgba(16, 185, 129, 0.15)',
                                        borderWidth: 2.5,
                                        pointRadius: 3,
                                        pointBackgroundColor: '#10B981',
                                        tension: 0.35,
                                        fill: false,
                                        yAxisID: 'y'
                                    },
                                    {
                                        type: 'bar',
                                        label: '페이지뷰 (PV)',
                                        data: pvData,
                                        backgroundColor: 'rgba(6, 182, 212, 0.65)',
                                        borderColor: '#06B6D4',
                                        borderWidth: 1,
                                        borderRadius: 6,
                                        yAxisID: 'y'
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: { mode: 'index', intersect: false },
                                plugins: {
                                    legend: { display: false }
                                },
                                scales: {
                                    x: {
                                        grid: { color: 'rgba(255,255,255,0.05)' },
                                        ticks: { color: '#94A3B8', font: { size: 10 } }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        grid: { color: 'rgba(255,255,255,0.05)' },
                                        ticks: { color: '#94A3B8', font: { size: 10 }, precision: 0 }
                                    }
                                }
                            }
                        });
                    }

                    // 2. Hourly Distribution Chart
                    const hourlyCanvas = document.getElementById('analyticsHourlyChart');
                    if (hourlyCanvas) {
                        if (this.chartHourlyInstance) this.chartHourlyInstance.destroy();
                        const ctx = hourlyCanvas.getContext('2d');
                        const hLabels = this.analyticsHourlyTrends.map(h => h.hour);
                        const hData = this.analyticsHourlyTrends.map(h => h.pageviews);

                        this.chartHourlyInstance = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: hLabels,
                                datasets: [{
                                    label: '조회수',
                                    data: hData,
                                    backgroundColor: 'rgba(245, 158, 11, 0.75)',
                                    borderRadius: 4
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: { legend: { display: false } },
                                scales: {
                                    x: {
                                        grid: { display: false },
                                        ticks: { color: '#94A3B8', font: { size: 9 }, maxTicksLimit: 12 }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        grid: { color: 'rgba(255,255,255,0.05)' },
                                        ticks: { color: '#94A3B8', font: { size: 9 }, precision: 0 }
                                    }
                                }
                            }
                        });
                    }

                    // 3. Device Doughnut
                    const devCanvas = document.getElementById('analyticsDeviceChart');
                    if (devCanvas) {
                        if (this.chartDeviceInstance) this.chartDeviceInstance.destroy();
                        const ctx = devCanvas.getContext('2d');
                        const devLabels = this.analyticsDevices.map(d => d.device.toUpperCase());
                        const devCounts = this.analyticsDevices.map(d => d.count);

                        this.chartDeviceInstance = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: devLabels.length ? devLabels : ['NO DATA'],
                                datasets: [{
                                    data: devCounts.length ? devCounts : [1],
                                    backgroundColor: ['#14B8A6', '#6366F1', '#EC4899', '#94A3B8'],
                                    borderWidth: 0
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom', labels: { color: '#94A3B8', boxWidth: 10, font: { size: 10 } } }
                                },
                                cutout: '70%'
                            }
                        });
                    }

                    // 4. Referrer Doughnut
                    const refCanvas = document.getElementById('analyticsReferrerChart');
                    if (refCanvas) {
                        if (this.chartReferrerInstance) this.chartReferrerInstance.destroy();
                        const ctx = refCanvas.getContext('2d');
                        const rLabels = this.analyticsTopReferrers.map(r => r.source_name);
                        const rCounts = this.analyticsTopReferrers.map(r => r.count);

                        this.chartReferrerInstance = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: rLabels.length ? rLabels : ['Direct'],
                                datasets: [{
                                    data: rCounts.length ? rCounts : [1],
                                    backgroundColor: ['#06B6D4', '#10B981', '#F59E0B', '#F43F5E', '#8B5CF6'],
                                    borderWidth: 0
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom', labels: { color: '#94A3B8', boxWidth: 10, font: { size: 10 } } }
                                },
                                cutout: '70%'
                            }
                        });
                    }
                },

                async loadAnalyticsLogs(page) {
                    this.analyticsLogPage = page || 1;
                    try {
                        let url = `api_analytics.php?action=logs&page=${this.analyticsLogPage}&limit=25&search=${encodeURIComponent(this.analyticsLogSearch)}&device=${this.analyticsLogDeviceFilter}&exclude_admin=${this.analyticsExcludeAdmin ? 1 : 0}&exclude_bots=${this.analyticsExcludeBots ? 1 : 0}`;
                        const res = await fetch(url, { cache: 'no-store' });
                        const data = await res.json();
                        if (data && data.status === 'success') {
                            this.analyticsLogs = data.logs || [];
                            this.analyticsLogTotal = data.total || 0;
                            this.analyticsLogTotalPages = data.pages || 1;
                        }
                    } catch (e) {
                        console.error('Logs load error:', e);
                    }
                },

                async syncApacheLogs() {
                    this.isSyncingLogs = true;
                    try {
                        const res = await fetch('api_analytics.php?action=sync_apache_logs', { method: 'POST' });
                        const data = await res.json();
                        if (data && data.status === 'success') {
                            this.showToast(data.message || `동기화 완료! ${data.imported}건의 방문 기록을 가져왔습니다.`);
                            await this.loadAnalytics();
                        } else {
                            this.showToast('로그 동기화 실패: ' + (data.message || '서버 확인 필요'), 'error');
                        }
                    } catch (e) {
                        this.showToast('서버 로그 동기화 중 오류가 발생했습니다.', 'error');
                    } finally {
                        this.isSyncingLogs = false;
                    }
                },

                async seedDemoAnalytics() {
                    if (!confirm('최근 14일간의 사실적인 방문자 샘플 데이터를 생성하시겠습니까?')) return;
                    try {
                        const res = await fetch('api_analytics.php?action=seed_demo_logs', { method: 'POST' });
                        const data = await res.json();
                        if (data && data.status === 'success') {
                            this.showToast(data.message || '샘플 데이터가 생성되었습니다.');
                            await this.loadAnalytics();
                        }
                    } catch (e) {
                        this.showToast('샘플 생성 실패', 'error');
                    }
                },

                async confirmClearLogs() {
                    const choice = prompt('로그 정리 방식을 선택하세요:\n1: 30일 이전 로그 삭제\n2: 90일 이전 로그 삭제\n3: 검색엔진/봇 로그만 삭제\n4: 전체 로그 비우기\n(번호 입력)');
                    if (!choice) return;
                    let mode = '';
                    if (choice === '1') mode = 'older_than_30_days';
                    else if (choice === '2') mode = 'older_than_90_days';
                    else if (choice === '3') mode = 'only_bots';
                    else if (choice === '4') {
                        if (!confirm('정말로 모든 방문자 로그를 삭제하시겠습니까?')) return;
                        mode = 'all';
                    } else return;

                    try {
                        const formData = new FormData();
                        formData.append('mode', mode);
                        const res = await fetch('api_analytics.php?action=clear_logs', { method: 'POST', body: formData });
                        const data = await res.json();
                        if (data && data.status === 'success') {
                            this.showToast(data.message || '로그가 정리되었습니다.');
                            await this.loadAnalytics();
                        }
                    } catch (e) {
                        this.showToast('오류 발생', 'error');
                    }
                },

                exportAnalyticsCsv() {
                    window.location.href = `api_analytics.php?action=export_csv&start_date=${this.analyticsStartDate || ''}&end_date=${this.analyticsEndDate || ''}&exclude_admin=${this.analyticsExcludeAdmin ? 1 : 0}&exclude_bots=${this.analyticsExcludeBots ? 1 : 0}`;
                },

                formatDuration(sec) {
                    const s = parseInt(sec) || 0;
                    if (s < 60) return s + '초';
                    const m = Math.floor(s / 60);
                    const rem = s % 60;
                    return `${m}분 ${rem}초`;
                },

                formatEventName(ev) {
                    const map = {
                        'pageview': '페이지 조회',
                        'booking_click': '상담 예약 버튼 클릭',
                        'quote_calc': '견적 계산기 사용',
                        'calculator_view': '계산기 열람',
                        'whatsapp_click': '왓츠앱 상담 문의',
                        'phone_call_click': '전화 상담 연결',
                        'gallery_view': '비포/애프터 갤러리 탐색'
                    };
                    return map[ev] || ev;
                },

                getCountryFlag(code) {
                    if (!code || code === 'Unknown') return '🌐';
                    const c = code.toUpperCase();
                    if (c === 'AU') return '🇦🇺';
                    if (c === 'KR') return '🇰🇷';
                    if (c === 'US') return '🇺🇸';
                    if (c === 'NZ') return '🇳🇿';
                    if (c === 'GB') return '🇬🇧';
                    if (c === 'CN') return '🇨🇳';
                    if (c === 'JP') return '🇯🇵';
                    if (c === 'CA') return '🇨🇦';
                    if (c === 'SG') return '🇸🇬';
                    return '🌐';
                },

                maskIp(ip) {
                    if (!ip) return '***';
                    const parts = ip.split('.');
                    if (parts.length === 4) {
                        return `${parts[0]}.${parts[1]}.***.${parts[3]}`;
                    }
                    return ip;
                },

                timeAgo(dtStr) {
                    if (!dtStr) return '';
                    const now = new Date();
                    const d = new Date(dtStr.replace(' ', 'T'));
                    const diffSec = Math.floor((now - d) / 1000);
                    if (diffSec < 60) return '방금 전';
                    if (diffSec < 3600) return Math.floor(diffSec / 60) + '분 전';
                    if (diffSec < 86400) return Math.floor(diffSec / 3600) + '시간 전';
                    return Math.floor(diffSec / 86400) + '일 전';
                },

                // ==========================================================
                // CAP GUIDE MANAGER (Buyer's & Stylist's Guide CRUD)
                // ==========================================================
                get filteredCapGuideItems() {
                    const q = (this.capGuideSearch || '').trim().toLowerCase();
                    return (this.capGuideItems || []).filter(item => {
                        if (this.capGuideCategoryFilter !== 'all' && item.category !== this.capGuideCategoryFilter) {
                            return false;
                        }
                        if (!q) return true;
                        const haystack = [
                            item.title, item.subtitle, item.lifespan, item.annual_cost,
                            item.annual_cost_sub, item.advantages, item.drawbacks, item.best_suited
                        ].join(' ').toLowerCase();
                        return haystack.includes(q);
                    });
                },

                async loadCapGuide() {
                    this.isLoadingCapGuide = true;
                    try {
                        const res = await fetch('/admin_stock_api.php?action=list_cap_guide&include_hidden=1&t=' + Date.now(), { cache: 'no-store' });
                        const data = await res.json();
                        if (data.status === 'success' && Array.isArray(data.data)) {
                            this.capGuideItems = data.data;
                        }
                    } catch (e) {
                        console.error('Failed to load Cap Guide items:', e);
                    } finally {
                        this.isLoadingCapGuide = false;
                    }
                },

                openCapGuideModal(mode = 'add', item = null) {
                    this.capGuideImageFile = null;
                    this.capGuideImagePreview = '';
                    this.capGuideStylePhotoFiles = [];
                    this.capGuideStylePhotoPreviews = [];
                    this.capGuideNewStyleUrl = '';
                    if (mode === 'edit' && item) {
                        this.capGuideForm = {
                            id: item.id,
                            category: item.category === 'women' ? 'women' : 'men',
                            title: item.title || '',
                            subtitle: item.subtitle || '',
                            image_url: item.image_url || '',
                            modal_subtitle: item.modal_subtitle || '',
                            modal_desc: item.modal_desc || '',
                            realism: Number(item.realism) || 4,
                            breathability: Number(item.breathability) || 4,
                            lifespan: item.lifespan || '',
                            lifespan_tone: item.lifespan_tone || 'slate',
                            annual_cost: item.annual_cost || '',
                            annual_cost_sub: item.annual_cost_sub || '',
                            annual_cost_tone: item.annual_cost_tone || 'slate',
                            advantages: item.advantages || '',
                            drawbacks: item.drawbacks || '',
                            best_suited: item.best_suited || '',
                            style_photos: Array.isArray(item.style_photos) ? [...item.style_photos] : [],
                            sort_order: Number(item.sort_order) || 0,
                            is_visible: item.is_visible == 1
                        };
                    } else {
                        const defaultCat = this.capGuideCategoryFilter === 'women' ? 'women' : 'men';
                        const sameCat = (this.capGuideItems || []).filter(i => i.category === defaultCat);
                        const nextOrder = sameCat.reduce((m, i) => Math.max(m, Number(i.sort_order) || 0), 0) + 1;
                        this.capGuideForm = {
                            id: null,
                            category: defaultCat,
                            title: '',
                            subtitle: '',
                            image_url: '',
                            modal_subtitle: '',
                            modal_desc: '',
                            realism: 4,
                            breathability: 4,
                            lifespan: '',
                            lifespan_tone: 'emerald',
                            annual_cost: '',
                            annual_cost_sub: '',
                            annual_cost_tone: 'slate',
                            advantages: '',
                            drawbacks: '',
                            best_suited: '',
                            style_photos: [],
                            sort_order: nextOrder,
                            is_visible: true
                        };
                    }
                    this.capGuideModalOpen = true;
                },

                copyCapGuideItem(item) {
                    this.openCapGuideModal('edit', item);
                    this.capGuideForm.id = null;
                    this.capGuideForm.title = (item.title || '') + ' (Copy)';
                    const sameCat = (this.capGuideItems || []).filter(i => i.category === this.capGuideForm.category);
                    this.capGuideForm.sort_order = sameCat.reduce((m, i) => Math.max(m, Number(i.sort_order) || 0), 0) + 1;
                },

                handleCapGuideFileChange(event) {
                    const file = event.target.files && event.target.files[0];
                    if (!file) return;
                    this.capGuideImageFile = file;
                    const reader = new FileReader();
                    reader.onload = (e) => { this.capGuideImagePreview = e.target.result; };
                    reader.readAsDataURL(file);
                },

                handleCapGuideStylePhotosAdd(event) {
                    const files = Array.from(event.target.files || []);
                    if (!files.length) return;
                    files.forEach(file => {
                        this.capGuideStylePhotoFiles.push(file);
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.capGuideStylePhotoPreviews.push({ name: file.name, url: e.target.result });
                        };
                        reader.readAsDataURL(file);
                    });
                    event.target.value = '';
                },

                addCapGuideStylePhotoUrl() {
                    const url = (this.capGuideNewStyleUrl || '').trim();
                    if (!url) return;
                    if (!Array.isArray(this.capGuideForm.style_photos)) {
                        this.capGuideForm.style_photos = [];
                    }
                    if (!this.capGuideForm.style_photos.includes(url)) {
                        this.capGuideForm.style_photos.push(url);
                    }
                    this.capGuideNewStyleUrl = '';
                },

                removeCapGuideSavedStylePhoto(idx) {
                    if (!Array.isArray(this.capGuideForm.style_photos)) return;
                    this.capGuideForm.style_photos.splice(idx, 1);
                },

                moveCapGuideSavedStylePhoto(idx, dir) {
                    const arr = this.capGuideForm.style_photos;
                    if (!Array.isArray(arr)) return;
                    const target = idx + dir;
                    if (target < 0 || target >= arr.length) return;
                    const tmp = arr[idx];
                    arr[idx] = arr[target];
                    arr[target] = tmp;
                    this.capGuideForm.style_photos = [...arr];
                },

                removeCapGuidePendingStylePhoto(pIdx) {
                    this.capGuideStylePhotoFiles.splice(pIdx, 1);
                    this.capGuideStylePhotoPreviews.splice(pIdx, 1);
                },

                async saveCapGuideItem() {
                    if (!this.capGuideForm.title || !this.capGuideForm.title.trim()) {
                        this.showToast('Cap Design Title is required.', 'error');
                        return;
                    }
                    this.isSavingCapGuide = true;
                    try {
                        const fd = new FormData();
                        fd.append('action', 'save_cap_guide');
                        if (this.capGuideForm.id) fd.append('id', this.capGuideForm.id);
                        fd.append('category', this.capGuideForm.category);
                        fd.append('title', this.capGuideForm.title.trim());
                        fd.append('subtitle', this.capGuideForm.subtitle || '');
                        fd.append('image_url', this.capGuideForm.image_url || '');
                        fd.append('modal_subtitle', this.capGuideForm.modal_subtitle || '');
                        fd.append('modal_desc', this.capGuideForm.modal_desc || '');
                        fd.append('realism', this.capGuideForm.realism);
                        fd.append('breathability', this.capGuideForm.breathability);
                        fd.append('lifespan', this.capGuideForm.lifespan || '');
                        fd.append('lifespan_tone', this.capGuideForm.lifespan_tone || 'slate');
                        fd.append('annual_cost', this.capGuideForm.annual_cost || '');
                        fd.append('annual_cost_sub', this.capGuideForm.annual_cost_sub || '');
                        fd.append('annual_cost_tone', this.capGuideForm.annual_cost_tone || 'slate');
                        fd.append('advantages', this.capGuideForm.advantages || '');
                        fd.append('drawbacks', this.capGuideForm.drawbacks || '');
                        fd.append('best_suited', this.capGuideForm.best_suited || '');
                        fd.append('style_photos_json', JSON.stringify(this.capGuideForm.style_photos || []));
                        fd.append('sort_order', this.capGuideForm.sort_order || 0);
                        fd.append('is_visible', this.capGuideForm.is_visible ? '1' : '0');
                        if (this.capGuideImageFile) {
                            fd.append('image_file', this.capGuideImageFile);
                        }
                        (this.capGuideStylePhotoFiles || []).forEach(f => {
                            fd.append('style_photo_files[]', f);
                        });

                        const res = await fetch('/admin_stock_api.php?action=save_cap_guide', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast(data.message || 'Cap Guide saved successfully!');
                            this.capGuideModalOpen = false;
                            await this.loadCapGuide();
                        } else {
                            this.showToast(data.message || 'Failed to save Cap Guide item.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Network error while saving Cap Guide item.', 'error');
                    } finally {
                        this.isSavingCapGuide = false;
                    }
                },

                async toggleCapGuideVisibility(item) {
                    try {
                        const fd = new FormData();
                        fd.append('action', 'toggle_cap_guide_visibility');
                        fd.append('id', item.id);
                        const res = await fetch('/admin_stock_api.php?action=toggle_cap_guide_visibility', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            item.is_visible = data.is_visible;
                            this.showToast(data.message || 'Visibility updated.');
                        } else {
                            this.showToast(data.message || 'Failed to update visibility.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Error toggling visibility.', 'error');
                    }
                },

                async deleteCapGuideItem(item) {
                    if (!confirm(`Delete "${item.title}" from the Buyer's & Stylist's Guide?`)) return;
                    try {
                        const fd = new FormData();
                        fd.append('action', 'delete_cap_guide');
                        fd.append('id', item.id);
                        const res = await fetch('/admin_stock_api.php?action=delete_cap_guide', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast(data.message || 'Deleted successfully.');
                            await this.loadCapGuide();
                        } else {
                            this.showToast(data.message || 'Delete failed.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Error deleting Cap Guide item.', 'error');
                    }
                },

                // ==========================================================
                // HERO VIDEO CAROUSEL MANAGER CRUD
                // ==========================================================
                async loadHeroVideos() {
                    this.isLoadingHeroVideos = true;
                    try {
                        const res = await fetch('/admin_stock_api.php?action=list_hero_videos&include_hidden=1&t=' + Date.now(), { cache: 'no-store' });
                        const data = await res.json();
                        if (data.status === 'success' && Array.isArray(data.data)) {
                            this.heroVideos = data.data;
                        }
                    } catch (e) {
                        console.error('Failed to load Hero Videos:', e);
                    } finally {
                        this.isLoadingHeroVideos = false;
                    }
                },

                openHeroVideoModal(mode = 'add', item = null) {
                    if (this.heroVideoPreviewUrl && this.heroVideoPreviewUrl.startsWith('blob:')) {
                        try { URL.revokeObjectURL(this.heroVideoPreviewUrl); } catch (e) {}
                    }
                    this.heroVideoFile = null;
                    this.heroVideoPreviewUrl = '';
                    this.heroPosterFile = null;
                    this.heroPosterPreviewUrl = '';

                    if (mode === 'edit' && item) {
                        this.heroVideoForm = {
                            id: item.id,
                            title: item.title || '',
                            video_url: item.video_url || '',
                            poster_url: item.poster_url || '/images/TransMan.webp',
                            caption_title: item.caption_title || '',
                            caption_desc: item.caption_desc || '',
                            sort_order: Number(item.sort_order) || 0,
                            is_visible: item.is_visible == 1
                        };
                    } else {
                        const nextOrder = (this.heroVideos || []).reduce((m, v) => Math.max(m, Number(v.sort_order) || 0), 0) + 1;
                        this.heroVideoForm = {
                            id: null,
                            title: '',
                            video_url: '',
                            poster_url: '/images/TransMan.webp',
                            caption_title: '',
                            caption_desc: '',
                            sort_order: nextOrder,
                            is_visible: true
                        };
                    }
                    this.heroVideoModalOpen = true;
                },

                copyHeroVideoItem(item) {
                    this.openHeroVideoModal('edit', item);
                    this.heroVideoForm.id = null;
                    this.heroVideoForm.title = (item.title || '') + ' (Copy)';
                    this.heroVideoForm.sort_order = (this.heroVideos || []).reduce((m, v) => Math.max(m, Number(v.sort_order) || 0), 0) + 1;
                },

                handleHeroVideoFileChange(event) {
                    const file = event.target.files && event.target.files[0];
                    if (!file) return;
                    if (file.size > 32 * 1024 * 1024) {
                        this.showToast('Video file is larger than 32MB. Please compress it first.', 'error');
                        event.target.value = '';
                        return;
                    }
                    if (this.heroVideoPreviewUrl && this.heroVideoPreviewUrl.startsWith('blob:')) {
                        try { URL.revokeObjectURL(this.heroVideoPreviewUrl); } catch (e) {}
                    }
                    this.heroVideoFile = file;
                    this.heroVideoPreviewUrl = URL.createObjectURL(file);
                },

                handleHeroPosterFileChange(event) {
                    const file = event.target.files && event.target.files[0];
                    if (!file) return;
                    this.heroPosterFile = file;
                    const reader = new FileReader();
                    reader.onload = (e) => { this.heroPosterPreviewUrl = e.target.result; };
                    reader.readAsDataURL(file);
                },

                async saveHeroVideoItem() {
                    if (!this.heroVideoForm.title || !this.heroVideoForm.title.trim()) {
                        this.showToast('Top Badge Title is required.', 'error');
                        return;
                    }
                    if (!this.heroVideoForm.id && !this.heroVideoFile && !(this.heroVideoForm.video_url || '').trim()) {
                        this.showToast('Please upload a video file or enter a video URL.', 'error');
                        return;
                    }
                    this.isSavingHeroVideo = true;
                    try {
                        const fd = new FormData();
                        fd.append('action', 'save_hero_video');
                        if (this.heroVideoForm.id) fd.append('id', this.heroVideoForm.id);
                        fd.append('title', this.heroVideoForm.title.trim());
                        fd.append('video_url', (this.heroVideoForm.video_url || '').trim());
                        fd.append('poster_url', (this.heroVideoForm.poster_url || '').trim());
                        fd.append('caption_title', (this.heroVideoForm.caption_title || '').trim());
                        fd.append('caption_desc', (this.heroVideoForm.caption_desc || '').trim());
                        fd.append('sort_order', this.heroVideoForm.sort_order || 0);
                        fd.append('is_visible', this.heroVideoForm.is_visible ? '1' : '0');
                        if (this.heroVideoFile) {
                            fd.append('video_file', this.heroVideoFile);
                        }
                        if (this.heroPosterFile) {
                            fd.append('poster_file', this.heroPosterFile);
                        }

                        const res = await fetch('/admin_stock_api.php?action=save_hero_video', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast(data.message || 'Hero video saved successfully!');
                            this.heroVideoModalOpen = false;
                            await this.loadHeroVideos();
                        } else {
                            this.showToast(data.message || 'Failed to save Hero video.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Network error while uploading/saving Hero video.', 'error');
                    } finally {
                        this.isSavingHeroVideo = false;
                    }
                },

                async toggleHeroVideoVisibility(item) {
                    try {
                        const fd = new FormData();
                        fd.append('action', 'toggle_hero_video_visibility');
                        fd.append('id', item.id);
                        const res = await fetch('/admin_stock_api.php?action=toggle_hero_video_visibility', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            item.is_visible = data.is_visible;
                            this.showToast(data.message || 'Visibility updated.');
                        } else {
                            this.showToast(data.message || 'Failed to update visibility.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Error toggling visibility.', 'error');
                    }
                },

                async deleteHeroVideoItem(item) {
                    if (!confirm(`Delete "${item.title}" from the Hero Video Carousel?`)) return;
                    try {
                        const fd = new FormData();
                        fd.append('action', 'delete_hero_video');
                        fd.append('id', item.id);
                        const res = await fetch('/admin_stock_api.php?action=delete_hero_video', {
                            method: 'POST',
                            body: fd
                        });
                        const data = await res.json();
                        if (data.status === 'success') {
                            this.showToast(data.message || 'Hero video deleted.');
                            await this.loadHeroVideos();
                        } else {
                            this.showToast(data.message || 'Delete failed.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Error deleting Hero video.', 'error');
                    }
                }
            }
        }
    </script>
    <!-- IMAGE LIGHTBOX / ZOOM MODAL -->
    <div x-show="lightboxOpen" x-cloak
         @keydown.escape.window="lightboxOpen = false"
         class="fixed inset-0 z-[9999] flex items-center justify-center p-3 sm:p-6 bg-black/90 backdrop-blur-md overflow-hidden"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">
        <div @click.away="lightboxOpen = false"
             class="relative max-w-4xl max-h-[90vh] bg-brand-cardBg border border-brand-border rounded-3xl overflow-hidden shadow-2xl flex flex-col">
            <!-- Lightbox Header -->
            <div class="px-5 py-3.5 bg-brand-inner/90 border-b border-brand-border flex items-center justify-between shrink-0">
                <span class="text-xs sm:text-sm font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-magnifying-glass-plus text-brand-tealLight"></i>
                    <span x-text="lightboxTitle || 'Photo Zoom Preview'"></span>
                </span>
                <button type="button" @click="lightboxOpen = false" class="w-8 h-8 rounded-lg bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center transition cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <!-- Lightbox Image -->
            <div class="p-4 flex items-center justify-center bg-slate-950/90 max-h-[80vh] overflow-auto">
                <img :src="lightboxSrc" alt="Enlarged Photo" class="max-w-full max-h-[75vh] object-contain rounded-xl shadow-2xl border border-slate-800">
            </div>
        </div>
    </div>

</body>
</html>
