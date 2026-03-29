<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sahara Health | Premium Navigation</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style type="text/tailwindcss">
        @theme {
            --color-sahara-dark: #5D2E17;
            --color-sahara-primary: #8B4513;
            --color-sahara-accent: #CD853F;
            --color-sahara-light: #E5D2B8;
        }

        .bg-pattern {
            background-color: #fdfbf7;
            background-image: radial-gradient(#e5d2b8 0.5px, transparent 0.5px);
            background-size: 30px 30px;
        }

        .custom-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background: rgba(93, 46, 23, 0.1);
            border-radius: 10px;
        }

        [x-cloak] {
            display: none !important;
        }

        /* Smooth Sidebar Transition */
        .sidebar-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>

<body class="bg-pattern font-sans text-sahara-dark overflow-hidden selection:bg-sahara-accent selection:text-white"
    x-data="{
        sidebarOpen: window.innerWidth > 1024,
        showMore: false,
        initLucide() {
            this.$nextTick(() => lucide.createIcons());
        }
    }" x-init="initLucide()">

    <div class="flex h-screen overflow-hidden">

        <aside :class="sidebarOpen ? 'w-72' : 'w-24'"
            class="hidden md:flex h-full bg-sahara-dark transition-all duration-500 flex-col border-r border-white/5 lg:rounded-r-[2.5rem] shadow-[20px_0_50px_rgba(0,0,0,0.15)] relative z-50">

            <div class="h-28 flex items-center px-7 shrink-0">
                <div class="flex items-center gap-4">
                    <div
                        class="w-11 h-11 bg-sahara-accent rounded-2xl flex items-center justify-center shadow-lg shadow-sahara-accent/20 shrink-0 transform hover:rotate-12 transition-transform">
                        <i data-lucide="leaf" class="text-white w-6 h-6"></i>
                    </div>
                    <div x-show="sidebarOpen" x-cloak x-transition:enter="transition ease-out duration-300 delay-100"
                        x-transition:enter-start="opacity-0 -translate-x-2"
                        x-transition:enter-end="opacity-100 translate-x-0">
                        <span
                            class="text-white font-black tracking-tighter text-2xl uppercase italic leading-none block">Sahara</span>
                        <span class="text-sahara-accent text-[8px] font-bold uppercase tracking-[0.3em] mt-1">Health
                            Platform</span>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scroll">
                @auth
                    @php
                        $role = auth()->user()->role;
                        $isSuper = $role === 'super_admin';
                        $isPublic = $role === 'public';
                        $isAdminNakes = $role === 'admin_faskes' || $role === 'nakes';
                    @endphp

                    <button
                        @click="window.location.href = '{{ $isSuper ? route('super-admin.dashboard') : ($isPublic ? route('public.dashboard') : route('admin-faskes.dashboard')) }}'"
                        class="sidebar-item w-full flex items-center gap-4 px-4 py-4 rounded-2xl group cursor-pointer {{ Request::is('*/dashboard') ? 'bg-sahara-accent text-white shadow-xl shadow-sahara-accent/30' : 'text-sahara-light/40 hover:bg-white/5 hover:text-white' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>
                        <span x-show="sidebarOpen" x-cloak class="font-bold text-sm tracking-wide">Dashboard</span>
                    </button>

                     @if ($isSuper)
                        <div class="pt-6 pb-2 px-5" x-show="sidebarOpen" x-cloak>
                            <p class="text-[9px] font-black uppercase tracking-[0.3em] text-red-400/50">System Control</p>
                        </div>

                        <button @click="window.location.href = '#'"
                            class="sidebar-item w-full flex items-center gap-4 px-4 py-4 rounded-2xl group cursor-pointer {{ Request::is('*users*') ? 'bg-red-500 text-white shadow-xl shadow-red-500/30' : 'text-sahara-light/40 hover:bg-white/5 hover:text-white' }}">
                            <i data-lucide="users" class="w-5 h-5 shrink-0"></i>
                            <span x-show="sidebarOpen" x-cloak class="font-bold text-sm tracking-wide">Kelola User</span>
                        </button>

                        <button @click="window.location.href = '#'"
                            class="sidebar-item w-full flex items-center gap-4 px-4 py-4 rounded-2xl group cursor-pointer {{ Request::is('*analytics*') ? 'bg-sahara-accent text-white shadow-xl shadow-sahara-accent/30' : 'text-sahara-light/40 hover:bg-white/5 hover:text-white' }}">
                            <i data-lucide="bar-chart-3" class="w-5 h-5 shrink-0"></i>
                            <span x-show="sidebarOpen" x-cloak class="font-bold text-sm tracking-wide">Analitik
                                Global</span>
                        </button>
                    @endif

                    @if ($isPublic || $isSuper)
                        <div class="pt-6 pb-2 px-5" x-show="sidebarOpen" x-cloak>
                            <p class="text-[9px] font-black uppercase tracking-[0.3em] text-sahara-light/20">Layanan Medis
                            </p>
                        </div>

                        <button @click="window.location.href = '{{ route('public.consultation') }}'"
                            class="sidebar-item w-full flex items-center gap-4 px-4 py-4 rounded-2xl group cursor-pointer {{ Request::is('*consultation*') ? 'bg-sahara-accent text-white shadow-xl shadow-sahara-accent/30' : 'text-sahara-light/40 hover:bg-white/5 hover:text-white' }}">
                            <i data-lucide="message-square-plus" class="w-5 h-5 shrink-0"></i>
                            <span x-show="sidebarOpen" x-cloak class="font-bold text-sm tracking-wide">Konsultasi</span>
                        </button>

                        <button @click="window.location.href = '{{ route('public.nutrition') }}'"
                            class="sidebar-item w-full flex items-center gap-4 px-4 py-4 rounded-2xl group cursor-pointer {{ Request::is('*nutrition*') ? 'bg-sahara-accent text-white shadow-xl shadow-sahara-accent/30' : 'text-sahara-light/40 hover:bg-white/5 hover:text-white' }}">
                            <i data-lucide="baby" class="w-5 h-5 shrink-0"></i>
                            <span x-show="sidebarOpen" x-cloak class="font-bold text-sm tracking-wide">Modul GIZIKU</span>
                        </button>
                    @endif

                    <div class="pt-6 pb-2 px-5" x-show="sidebarOpen" x-cloak>
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-sahara-light/20">Operational</p>
                    </div>

                    @if ($isAdminNakes || $isSuper)
                        <button @click="window.location.href = '{{ route('admin-faskes.stock-medict.index') }}'"
                            class="sidebar-item w-full flex items-center gap-4 px-4 py-4 rounded-2xl group cursor-pointer {{ Request::is('*stock*') ? 'bg-sahara-accent text-white shadow-xl shadow-sahara-accent/30' : 'text-sahara-light/40 hover:bg-white/5 hover:text-white' }}">
                            <i data-lucide="package" class="w-5 h-5 shrink-0"></i>
                            <span x-show="sidebarOpen" x-cloak class="font-bold text-sm tracking-wide">Stok Medis</span>
                        </button>

                        <button @click="window.location.href = '{{ route('admin-faskes.environmental-sanitation') }}'"
                            class="sidebar-item w-full flex items-center gap-4 px-4 py-4 rounded-2xl group cursor-pointer {{ Request::is('*environmental-sanitation*') ? 'bg-sahara-accent text-white shadow-xl shadow-sahara-accent/30' : 'text-sahara-light/40 hover:bg-white/5 hover:text-white' }}">
                            <i data-lucide="droplets" class="w-5 h-5 shrink-0"></i>
                            <span x-show="sidebarOpen" x-cloak class="font-bold text-sm tracking-wide">Sanitasi
                                Lingkungan</span>
                        </button>
                    @endif
                    @if ($isPublic || $isSuper)
                        <button @click="window.location.href = '{{ route('public.sanitation.report') }}'"
                            class="sidebar-item w-full flex items-center gap-4 px-4 py-4 rounded-2xl group cursor-pointer {{ Request::is('*sanitation-report*') ? 'bg-sahara-accent text-white shadow-xl shadow-sahara-accent/30' : 'text-sahara-light/40 hover:bg-white/5 hover:text-white' }}">
                            <i data-lucide="droplets" class="w-5 h-5 shrink-0"></i>
                            <span x-show="sidebarOpen" x-cloak class="font-bold text-sm tracking-wide">Sanitasi
                                Report</span>
                        </button>
                    @endif


                @endauth
            </nav>

            <div class="p-6">
                <button @click.prevent="$refs.logoutForm.submit()"
                    class="w-full flex items-center gap-4 px-5 py-4 text-red-400/70 hover:text-red-400 hover:bg-red-400/10 rounded-2xl transition-all group">
                    <i data-lucide="log-out"
                        class="w-5 h-5 shrink-0 group-hover:-translate-x-1 transition-transform"></i>
                    <span x-show="sidebarOpen" x-cloak class="font-bold text-sm italic">Keluar Sesi</span>
                </button>
                <form x-ref="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-full overflow-hidden relative">

            <header
                class="h-24 flex items-center justify-between px-8 bg-white/70 backdrop-blur-xl border-b border-sahara-light/30 relative z-40 shadow-sm">
                <div class="flex items-center gap-6">
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="hidden md:flex w-10 h-10 items-center justify-center text-sahara-primary hover:bg-sahara-light/20 rounded-xl transition-colors">
                        <i :data-lucide="sidebarOpen ? 'align-left' : 'menu'" class="w-6 h-6"></i>
                    </button>
                    <div class="flex items-center gap-3">
                        <div
                            class="w-9 h-9 bg-sahara-accent rounded-xl flex items-center justify-center md:hidden shadow-lg transform rotate-3">
                            <i data-lucide="leaf" class="text-white w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-xl lg:text-2xl font-black uppercase italic tracking-tighter leading-none">
                                Sahara</h2>
                            <p
                                class="text-[8px] font-bold text-sahara-accent uppercase tracking-[0.2em] mt-1 hidden sm:block italic">
                                Dashboard Monitoring</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-5">
                    <div class="hidden sm:flex flex-col text-right mr-1">
                        <p class="text-[11px] font-black uppercase text-sahara-dark leading-none mb-1">
                            {{ auth()->user()->name }}</p>
                        <p class="text-[8px] font-bold text-sahara-accent uppercase tracking-tighter">
                            {{ str_replace('_', ' ', auth()->user()->role) }}</p>
                    </div>
                    <div class="relative group cursor-pointer">
                        <div
                            class="absolute inset-0 bg-sahara-accent blur-md opacity-20 group-hover:opacity-40 transition-opacity">
                        </div>
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ auth()->user()->name }}"
                            class="relative w-12 h-12 rounded-2xl bg-sahara-light border-2 border-white shadow-sm"
                            alt="User">
                        <div
                            class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full">
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto px-8 py-10 pb-32 md:pb-10 custom-scroll">
                @yield('content')
            </div>

            <nav
                class="md:hidden fixed bottom-8 left-6 right-6 h-20 bg-sahara-dark shadow-[0_20px_50px_rgba(93,46,23,0.3)] flex items-center justify-around px-4 z-50 border border-white/10 rounded-[2.5rem] backdrop-blur-md">
                @auth
                    @php
                        $isPublic = auth()->user()->role === 'public';
                    @endphp

                    <button
                        @click="window.location.href = '{{ $isPublic ? route('public.dashboard') : route('admin-faskes.dashboard') }}'"
                        class="flex flex-col items-center gap-1.5 transition-all {{ Route::is('*.dashboard') ? 'text-sahara-accent scale-110' : 'text-sahara-light/40' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span class="text-[8px] font-black uppercase tracking-tighter">Home</span>
                    </button>

                    <button @click="window.location.href = '{{ $isPublic ? route('public.consultation') : '#' }}'"
                        class="flex flex-col items-center gap-1.5 transition-all {{ Route::is('public.consultation*') || Request::is('*stok*') ? 'text-sahara-accent scale-110' : 'text-sahara-light/40' }}">
                        <i data-lucide="{{ $isPublic ? 'message-square' : 'package' }}" class="w-5 h-5"></i>
                        <span
                            class="text-[8px] font-black uppercase tracking-tighter">{{ $isPublic ? 'Konsul' : 'Stok' }}</span>
                    </button>

                    <div class="relative -top-8">
                        <button @click="showMore = true; initLucide()"
                            class="w-16 h-16 bg-sahara-accent rounded-full border-[6px] border-[#fdfbf7] flex items-center justify-center shadow-2xl text-white active:scale-90 transition-all">
                            <i data-lucide="grid-2x2" class="w-7 h-7"></i>
                        </button>
                    </div>

                    <button @click="window.location.href = '{{ $isPublic ? route('public.nutrition') : '#' }}'"
                        class="flex flex-col items-center gap-1.5 transition-all {{ Route::is('public.nutrition*') || Request::is('*gizi*') ? 'text-sahara-accent scale-110' : 'text-sahara-light/40' }}">
                        <i data-lucide="{{ $isPublic ? 'baby' : 'clipboard-check' }}" class="w-5 h-5"></i>
                        <span
                            class="text-[8px] font-black uppercase tracking-tighter">{{ $isPublic ? 'Gizi' : 'Validasi' }}</span>
                    </button>

                    <button @click="window.location.href = '{{ $isPublic ? route('public.sanitation.report') : '#' }}'"
                        class="flex flex-col items-center gap-1.5 transition-all {{ Route::is('public.sanitation.report*') || Request::is('*sanitasi*') ? 'text-sahara-accent scale-110' : 'text-sahara-light/40' }}">
                        <i data-lucide="droplets" class="w-5 h-5"></i>
                        <span class="text-[8px] font-black uppercase tracking-tighter">Sanitasi</span>
                    </button>
                @endauth
            </nav>

            <div x-show="showMore" x-cloak class="fixed inset-0 z-[100] flex items-end justify-center" x-transition>
                <div class="absolute inset-0 bg-sahara-dark/80 backdrop-blur-md" @click="showMore = false"
                    x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"></div>

                <div class="relative bg-white w-full rounded-t-[3.5rem] p-10 pb-16 shadow-2xl"
                    x-transition:enter="transition ease-out duration-500 transform"
                    x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0">

                    <div class="w-16 h-1.5 bg-sahara-light/50 rounded-full mx-auto mb-10"></div>

                    <div class="flex justify-between items-center mb-10">
                        <h3 class="text-xl font-black uppercase italic tracking-tighter text-sahara-dark">Menu Layanan
                        </h3>
                        <button @click="showMore = false"
                            class="w-10 h-10 bg-sahara-light/20 rounded-xl flex items-center justify-center text-sahara-dark"><i
                                data-lucide="x" class="w-5 h-5"></i></button>
                    </div>

                    <div class="grid grid-cols-4 gap-8">
                        @if (auth()->user()->role === 'public')
                            <button @click="window.location.href = '{{ route('public.nutrition') }}'"
                                class="flex flex-col items-center gap-3">
                                <div
                                    class="w-16 h-16 bg-sahara-light/30 rounded-2xl flex items-center justify-center text-sahara-primary shadow-sm hover:bg-sahara-accent hover:text-white transition-all">
                                    <i data-lucide="baby" class="w-7 h-7"></i>
                                </div>
                                <span class="text-[10px] font-black uppercase text-center leading-tight">Gizi</span>
                            </button>
                        @else
                            <button @click="window.location.href = '#'" class="flex flex-col items-center gap-3">
                                <div
                                    class="w-16 h-16 bg-sahara-light/30 rounded-2xl flex items-center justify-center text-sahara-primary shadow-sm">
                                    <i data-lucide="package" class="w-7 h-7"></i>
                                </div>
                                <span class="text-[10px] font-black uppercase">Stok</span>
                            </button>
                            <button @click="window.location.href = '#'" class="flex flex-col items-center gap-3">
                                <div
                                    class="w-16 h-16 bg-sahara-light/30 rounded-2xl flex items-center justify-center text-sahara-primary shadow-sm">
                                    <i data-lucide="clipboard-check" class="w-7 h-7"></i>
                                </div>
                                <span class="text-[10px] font-black uppercase">Gizi</span>
                            </button>
                        @endif

                        <button @click.prevent="$refs.logoutForm.submit()" class="flex flex-col items-center gap-3">
                            <div
                                class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center text-red-500 shadow-sm">
                                <i data-lucide="log-out" class="w-7 h-7"></i>
                            </div>
                            <span class="text-[10px] font-black uppercase text-red-500">Keluar</span>
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>

</html>
