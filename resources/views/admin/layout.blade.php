<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - PowerCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            pink: {
                                50: '#fdf2f8',
                                100: '#fce7f3',
                                300: '#f9a8d4',
                                500: '#ec4899',
                                600: '#db2777',
                            },
                            purple: {
                                50: '#f5f3ff',
                                500: '#8b5cf6',
                                600: '#7c3aed',
                            },
                            dark: '#1e1b4b',
                        }
                    },
                    backgroundImage: {
                        'brand-gradient': 'linear-gradient(135deg, #ec4899, #8b5cf6)',
                    },
                    borderRadius: {
                        '2xl': '1.25rem',
                        '3xl': '1.5rem',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        html, body { overflow-x: hidden; max-width: 100%; }
        .nav-active {
            background: linear-gradient(90deg, rgba(236, 72, 153, 0.15) 0%, rgba(139, 92, 246, 0.15) 100%);
            border-right: 4px solid #ec4899;
        }
        #sidebar {
            transform: translateX(-100%);
        }
        @media (min-width: 1024px) {
            #sidebar { transform: translateX(0); }
        }
        #sidebar.sidebar-open {
            transform: translateX(0);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#fcf8ff] text-brand-dark">
    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside id="sidebar" class="w-72 bg-brand-dark flex-shrink-0 flex flex-col min-h-screen fixed top-0 left-0 z-50 shadow-2xl transition-transform duration-300">
            <!-- Brand -->
            <div class="px-8 py-10 flex items-center gap-3">
                <div class="w-10 h-10 bg-brand-gradient rounded-xl flex items-center justify-center text-white shadow-lg shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 7.5V9M12 15v1.5M16.5 12H15M9 12H7.5M15.182 8.818 14.12 9.88M9.88 14.12 8.818 15.182M15.182 15.182 14.12 14.12M9.88 9.88 8.818 8.818"/></svg>
                </div>
                <div class="min-w-0">
                    <h1 class="text-xl font-extrabold text-white tracking-tight whitespace-nowrap">PowerCare</h1>
                    <p class="text-[10px] text-brand-pink-300 uppercase tracking-[0.2em] font-bold whitespace-nowrap">Admin portal</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
                <p class="px-4 pt-4 pb-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">General</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-semibold transition-all group whitespace-nowrap
                   {{ request()->routeIs('admin.dashboard') ? 'text-white nav-active' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-brand-pink-400' : 'group-hover:text-brand-pink-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-semibold transition-all group whitespace-nowrap
                   {{ request()->routeIs('admin.products*') ? 'text-white nav-active' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.products*') ? 'text-brand-pink-400' : 'group-hover:text-brand-pink-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Products
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-semibold transition-all group whitespace-nowrap
                   {{ request()->routeIs('admin.categories*') ? 'text-white nav-active' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.categories*') ? 'text-brand-pink-400' : 'group-hover:text-brand-pink-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Categories
                </a>

                <p class="px-4 pt-8 pb-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Business</p>

                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-semibold transition-all group whitespace-nowrap
                   {{ request()->routeIs('admin.orders*') ? 'text-white nav-active' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.orders*') ? 'text-brand-pink-400' : 'group-hover:text-brand-pink-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Orders
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-4 px-4 py-3.5 rounded-xl text-sm font-semibold transition-all group whitespace-nowrap
                   {{ request()->routeIs('admin.users*') ? 'text-white nav-active' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.users*') ? 'text-brand-pink-400' : 'group-hover:text-brand-pink-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Users
                </a>
            </nav>

            <!-- Bottom Actions -->
            <div class="p-4 border-t border-white/5">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-4 w-full px-4 py-3 rounded-xl text-sm font-semibold text-red-400 hover:bg-red-500/10 transition-all whitespace-nowrap">
                        <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden"></div>

        <!-- Main Content -->
        <main class="flex-1 min-w-0 lg:ml-72">

            <!-- Top Header -->
            <header class="bg-white/80 backdrop-blur-md border-b border-brand-pink-100 px-6 md:px-10 py-5 sticky top-0 z-30 flex items-center justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    <button id="sidebar-toggle" class="lg:hidden p-2 text-brand-dark hover:bg-brand-pink-50 rounded-lg transition-all shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h2 class="text-xl font-extrabold text-brand-dark tracking-tight truncate">@yield('title', 'Admin dashboard')</h2>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="text-right hidden md:block">
                        <p class="text-xs font-extrabold text-brand-dark whitespace-nowrap">Administrator</p>
                        <p class="text-[10px] font-bold text-brand-pink-500 uppercase tracking-widest whitespace-nowrap">Master control</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-brand-gradient p-0.5 shadow-lg shrink-0">
                        <div class="w-full h-full rounded-[9px] bg-white flex items-center justify-center font-black text-brand-pink-600">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="p-6 md:p-10 max-w-full overflow-x-auto">
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl shadow-sm mb-8 flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        <span class="text-sm font-bold">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl shadow-sm mb-8 flex items-center gap-3">
                        <span class="text-sm font-bold">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        document.getElementById('sidebar-toggle')?.addEventListener('click', function() {
            sidebar.classList.toggle('sidebar-open');
            overlay.classList.toggle('hidden');
        });
        overlay?.addEventListener('click', function() {
            sidebar.classList.remove('sidebar-open');
            overlay.classList.add('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
