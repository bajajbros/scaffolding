<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SaaS Platform Admin - Scaffolding')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-heading { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="h-full bg-slate-50 text-slate-900 antialiased flex overflow-hidden">

    <!-- Fixed Left Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col justify-between border-r border-slate-800 flex-shrink-0 z-30">
        <div>
            <!-- Sidebar Header / Logo -->
            <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800/80">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-xl bg-brand-500 text-white font-heading font-bold text-lg flex items-center justify-center shadow-lg shadow-brand-500/20">
                        S
                    </div>
                    <div>
                        <span class="font-heading font-bold text-white text-lg tracking-tight">Scaffold<span class="text-brand-400">SaaS</span></span>
                        <span class="block text-[10px] text-slate-400 font-semibold tracking-wider uppercase">Master Command</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="px-3 py-4 space-y-5 overflow-y-auto max-h-[calc(100vh-140px)] text-xs font-medium">
                <!-- Main Platform -->
                <div>
                    <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Platform Overview</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">📊</span>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('users.index') }}" class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ request()->routeIs('users.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <div class="flex items-center space-x-2.5">
                                <span class="text-sm">👥</span>
                                <span>Vendors & Clients</span>
                            </div>
                            <span class="px-1.5 py-0.5 text-[9px] font-bold bg-slate-800 text-brand-400 rounded-full border border-slate-700">360°</span>
                        </a>
                    </div>
                </div>

                <!-- Logistics & Procurement -->
                <div>
                    <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Logistics & Supply</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('transporters.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('transporters.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">🚚</span>
                            <span>Transporters & Fleet</span>
                        </a>

                        <a href="{{ route('purchases.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('purchases.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">🛒</span>
                            <span>Purchases & POs</span>
                        </a>

                        <a href="{{ route('inventory.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('inventory.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">📦</span>
                            <span>Stock Master</span>
                        </a>
                    </div>
                </div>

                <!-- Site Operations & Billing -->
                <div>
                    <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Operations & Financials</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('rentals.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('rentals.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">🏗️</span>
                            <span>Sites & Gate Passes</span>
                        </a>

                        <a href="{{ route('challans.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('challans.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">📜</span>
                            <span>Challans & Returns</span>
                        </a>

                        <a href="{{ route('sales.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('sales.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">📄</span>
                            <span>Sale Invoices & PIs</span>
                        </a>

                        <a href="{{ route('ledger.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('ledger.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">⚖️</span>
                            <span>Party Ledgers</span>
                        </a>
                    </div>
                </div>

                <!-- HR, Payroll & Finance -->
                <div>
                    <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">HR & Accounting</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('staff.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('staff.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">👷</span>
                            <span>Staff, Attendance & Payroll</span>
                        </a>

                        <a href="{{ route('expenses.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('expenses.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">💸</span>
                            <span>Expenses & Banking</span>
                        </a>

                        <a href="{{ route('gst.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('gst.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">📑</span>
                            <span>GST & Tax Reports</span>
                        </a>

                        <a href="{{ route('reminders.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('reminders.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">⏰</span>
                            <span>Reminders & Alerts</span>
                        </a>
                    </div>
                </div>

                <!-- Mobile App Content & Banners CMS -->
                <div>
                    <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Mobile App CMS</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('app_cms.banners') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('app_cms.banners') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">🖼️</span>
                            <span>App Banners</span>
                        </a>

                        <a href="{{ route('app_cms.legal') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('app_cms.legal') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">📜</span>
                            <span>Terms & Privacy Policy</span>
                        </a>

                        <a href="{{ route('app_cms.content') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('app_cms.content') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">🎧</span>
                            <span>App FAQs & Support</span>
                        </a>
                    </div>
                </div>

                <!-- System Control -->
                <div>
                    <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Super Admin Control</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('reports.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('reports.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">📈</span>
                            <span>Audit Log Reports</span>
                        </a>

                        <a href="{{ route('settings.index') }}" class="flex items-center space-x-2.5 px-3 py-2 rounded-xl transition {{ request()->routeIs('settings.*') ? 'bg-brand-600 text-white font-bold shadow-md shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <span class="text-sm">⚙️</span>
                            <span>System Settings</span>
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Sidebar Footer Admin User Badge -->
        <div class="p-4 border-t border-slate-800 bg-slate-950/60">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-brand-600 to-teal-400 text-white font-bold text-xs flex items-center justify-center shadow">
                    SA
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs font-bold text-white truncate">Super Admin</p>
                    <span class="text-[10px] text-emerald-400 font-semibold flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1 animate-pulse"></span> Master Operator
                    </span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Canvas Container -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- Top Canvas Header Bar -->
        <header class="h-16 bg-white border-b border-slate-200 shadow-sm flex items-center justify-between px-6 z-20">
            <div class="flex items-center space-x-4">
                <div class="relative w-80">
                    <input type="text" placeholder="Global search: vendor, transporter, invoice, PO..." class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    <span class="absolute left-3 top-2.5 text-slate-400 text-xs">🔍</span>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200 text-xs font-semibold text-emerald-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>12 Modules Active</span>
                </div>

                <a href="{{ route('reminders.index') }}" class="w-8 h-8 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 font-bold text-xs hover:bg-slate-200 cursor-pointer relative">
                    🔔
                    <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-500 text-white font-bold text-[9px] flex items-center justify-center">2</span>
                </a>
            </div>
        </header>

        <!-- Flash Success Toast -->
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-5 right-5 z-50 flex items-center p-4 text-sm text-slate-800 bg-white rounded-2xl shadow-xl border border-emerald-200 space-x-3">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-base">✓</div>
            <div>
                <p class="font-bold text-slate-900">Operation Successful</p>
                <p class="text-slate-600 text-xs">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600 ml-4">✕</button>
        </div>
        @endif

        <!-- Scrollable Main View -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-slate-50">
            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>
</html>
