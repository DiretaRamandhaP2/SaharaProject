@extends('pages.layout.main')

@section('content')
    <div class="space-y-12 pb-24 md:pb-20" x-data="{
        activeTab: 'semua',
        initLucide() {
            this.$nextTick(() => {
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            });
        }
    }" x-init="initLucide()">

        <header class="relative px-2">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-10">
                <div class="relative">
                    <div class="flex items-center gap-4 mb-6">
                        <div
                            class="w-10 h-10 bg-sahara-dark rounded-full flex items-center justify-center text-sahara-accent rotate-12 shadow-lg">
                            <i data-lucide="activity" class="w-5 h-5"></i>
                        </div>
                        <span class="h-px w-12 bg-sahara-light/50"></span>
                        <p class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30">System v3.0 //
                            Dashboard</p>
                    </div>
                    <h1
                        class="text-6xl md:text-8xl font-black italic uppercase tracking-tighter text-sahara-dark leading-[0.85] mb-2">
                        SAHARA<br><span class="font-outline-text text-transparent">HEALTH</span>
                    </h1>
                </div>

                <div
                    class="bg-white p-2 rounded-[2.5rem] border border-sahara-light/50 flex items-center shadow-xl shadow-sahara-dark/5 backdrop-blur-md self-start lg:self-auto">
                    <div class="bg-sahara-dark text-white px-8 py-5 rounded-[2rem] flex flex-col items-center shadow-lg">
                        <span class="text-2xl font-black italic leading-none">{{ now()->translatedFormat('d') }}</span>
                        <span
                            class="text-[8px] font-black uppercase tracking-widest opacity-60">{{ now()->translatedFormat('M') }}</span>
                    </div>
                    <div class="px-8 py-2">
                        <p class="text-[9px] font-black uppercase text-sahara-primary/30 tracking-widest mb-1">Health Cycle
                        </p>
                        <p class="text-xs font-black italic uppercase text-sahara-dark">
                            {{ now()->translatedFormat('l, Y') }}</p>
                    </div>
                </div>
            </div>
        </header>

        <section class="grid grid-cols-1 md:grid-cols-12 gap-8 px-2">
            <div
                class="md:col-span-8 bg-sahara-dark rounded-[4rem] p-8 md:p-12 text-white relative overflow-hidden group shadow-2xl shadow-sahara-dark/30">
                <div class="relative z-10 h-full flex flex-col justify-between min-h-[300px]">
                    <div class="space-y-6">
                        <div
                            class="w-16 h-16 bg-white/10 rounded-[2rem] flex items-center justify-center border border-white/10 group-hover:rotate-12 transition-transform duration-500">
                            <i data-lucide="message-circle" class="w-8 h-8 text-sahara-accent"></i>
                        </div>
                        <h2 class="text-4xl md:text-5xl font-black italic uppercase tracking-tighter leading-[0.9]">
                            Konsultasi<br><span class="text-sahara-accent">Online</span></h2>
                        <p class="text-white/40 text-[11px] font-bold uppercase tracking-[0.2em] max-w-sm leading-relaxed">
                            Akses cepat ke tenaga medis profesional Sahara 24/7 tanpa antre.</p>
                    </div>
                    <button @click="window.location.href = '{{ route('public.consultation') }}'"
                        class="bg-white text-sahara-dark px-10 py-5 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] hover:bg-sahara-accent hover:text-white transition-all w-fit active:scale-95 shadow-xl cursor-pointer">
                        Mulai Chat Sekarang
                    </button>
                </div>
                <i data-lucide="stethoscope"
                    class="absolute -right-10 -bottom-10 w-72 h-72 text-white/5 rotate-12 group-hover:rotate-0 transition-transform duration-1000"></i>
            </div>

            <div
                class="md:col-span-4 bg-sahara-accent rounded-[4rem] p-10 md:p-12 text-white relative overflow-hidden shadow-2xl shadow-sahara-accent/20 group">
                <div class="relative z-10 flex flex-col justify-between h-full">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.4em] text-white/50 mb-4">Upcoming Schedule
                        </p>
                        <h3 class="text-3xl font-black italic uppercase tracking-tighter leading-tight">Suntik KB<br>3 Bulan
                        </h3>
                    </div>
                    <div class="mt-12 space-y-6">
                        <div class="flex justify-between items-end">
                            <span class="text-7xl font-black italic leading-none tracking-tighter">08</span>
                            <span class="text-[10px] font-black uppercase tracking-[0.3em] opacity-60 pb-3">Days Left</span>
                        </div>
                        <div class="w-full bg-white/20 h-3 rounded-full overflow-hidden p-0.5 border border-white/10">
                            <div class="bg-white h-full rounded-full w-2/3 shadow-sm"></div>
                        </div>
                    </div>
                </div>
                <div
                    class="absolute -right-20 -top-20 w-64 h-64 bg-white/10 rounded-full blur-3xl group-hover:scale-110 transition-transform duration-700">
                </div>
            </div>
        </section>

        <section class="grid grid-cols-2 lg:grid-cols-4 gap-6 px-2">
            <template
                x-for="item in [
            { title: 'Sanitasi', label: 'Lapor Baru', icon: 'droplets', color: 'bg-blue-600', url: '{{ route('public.sanitation.report') }}' },
            { title: 'Imunisasi', label: 'DPT-HB-Hib 3', icon: 'syringe', color: 'bg-red-600', url: '#' },
            { title: 'Obat', label: 'Cek Stok', icon: 'pill', color: 'bg-emerald-600', url: '#' },
            { title: 'Bantuan', label: 'Pusat Support', icon: 'help-circle', color: 'bg-sahara-dark', url: '#' }
        ]"
                :key="item.title">
                <div @click="window.location.href = item.url"
                    class="group bg-white p-6 md:p-8 rounded-[3rem] border border-sahara-light/30 hover:border-sahara-dark transition-all duration-500 shadow-sm hover:shadow-xl cursor-pointer">
                    <div :class="item.color"
                        class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg mb-6 group-hover:rotate-12 transition-transform">
                        <i :data-lucide="item.icon" class="w-6 h-6"></i>
                    </div>
                    <p class="text-[9px] font-black uppercase tracking-[0.3em] text-gray-400 mb-1" x-text="item.title"></p>
                    <span class="text-xs font-black uppercase italic text-sahara-dark" x-text="item.label"></span>
                </div>
            </template>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 px-2 pt-6">
            <div class="lg:col-span-8 space-y-12">
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark">Modul GIZIKU</h3>
                        <a href="{{ route('public.nutrition') }}"
                            class="text-[10px] font-black uppercase text-sahara-accent tracking-widest flex items-center gap-2 hover:gap-4 transition-all">
                            Detail Profile <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </a>
                    </div>
                    <div
                        class="bg-white rounded-[3rem] md:rounded-[4rem] p-8 md:p-10 border border-sahara-light/30 shadow-sm relative overflow-hidden group border-l-8 border-l-sahara-dark">
                        <div class="relative z-10 flex flex-col md:flex-row gap-8 md:gap-10 items-center">
                            <div class="shrink-0 relative">
                                <div
                                    class="w-32 h-32 md:w-36 md:h-36 bg-sahara-dark rounded-[2.5rem] md:rounded-[3rem] rotate-3 group-hover:rotate-0 transition-transform duration-500 overflow-hidden shadow-2xl">
                                    <img src="https://api.dicebear.com/7.x/notionists/svg?seed=Rafa"
                                        class="w-full h-full object-cover">
                                </div>
                                <div
                                    class="absolute -bottom-2 -right-2 bg-green-500 text-white px-4 py-1.5 rounded-xl shadow-lg text-[8px] font-black uppercase border-4 border-white">
                                    Normal</div>
                            </div>
                            <div class="flex-1 w-full text-center md:text-left">
                                <h4 class="text-3xl font-black italic uppercase text-sahara-dark tracking-tighter">Rafa
                                    Alamsyah</h4>
                                <div class="flex justify-center md:justify-start gap-3 mt-3">
                                    <span
                                        class="text-[9px] font-black uppercase text-sahara-accent bg-sahara-accent/5 px-3 py-1 rounded-lg border border-sahara-accent/10">24
                                        Months</span>
                                    <span class="text-[9px] font-black uppercase text-gray-400 py-1">Laki-laki</span>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mt-8">
                                    <div class="bg-sahara-light/5 p-5 rounded-[2rem] border border-sahara-light/20">
                                        <p class="text-[8px] font-black uppercase opacity-40 mb-1">Height</p>
                                        <p class="text-xl font-black italic text-sahara-dark uppercase">85.4 <span
                                                class="text-[10px]">cm</span></p>
                                    </div>
                                    <div class="bg-sahara-light/5 p-5 rounded-[2rem] border border-sahara-light/20">
                                        <p class="text-[8px] font-black uppercase opacity-40 mb-1">Weight</p>
                                        <p class="text-xl font-black italic text-sahara-dark uppercase">12.5 <span
                                                class="text-[10px]">kg</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                        <h3 class="text-4xl font-black italic uppercase tracking-tighter text-sahara-dark leading-none">
                            Activity Log</h3>
                        <div class="flex gap-2 bg-white p-1.5 rounded-2xl border border-sahara-light/30 shadow-sm">
                            <button @click="activeTab = 'semua'; initLucide()"
                                :class="activeTab === 'semua' ? 'bg-sahara-dark text-white shadow-lg' :
                                    'text-sahara-dark/40 hover:text-sahara-dark'"
                                class="px-5 py-2.5 rounded-xl text-[8px] font-black uppercase tracking-widest transition-all cursor-pointer">Semua</button>
                            <button @click="activeTab = 'medis'; initLucide()"
                                :class="activeTab === 'medis' ? 'bg-sahara-dark text-white shadow-lg' :
                                    'text-sahara-dark/40 hover:text-sahara-dark'"
                                class="px-5 py-2.5 rounded-xl text-[8px] font-black uppercase tracking-widest transition-all cursor-pointer">Medis</button>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div x-show="activeTab === 'semua' || activeTab === 'medis'"
                            class="bg-white p-5 md:p-6 rounded-[2.5rem] border border-sahara-light/30 flex items-center justify-between group hover:border-sahara-dark transition-all cursor-pointer shadow-sm">
                            <div class="flex items-center gap-4 md:gap-6">
                                <div
                                    class="w-14 h-14 md:w-16 md:h-16 bg-sahara-dark rounded-[1.5rem] flex items-center justify-center text-sahara-accent rotate-2 group-hover:rotate-0 transition-transform shadow-lg">
                                    <i data-lucide="message-square" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <p class="text-[8px] font-black text-blue-500 uppercase tracking-widest mb-1">
                                        Konsultasi Selesai</p>
                                    <h5 class="text-lg font-black italic uppercase text-sahara-dark leading-none">Dr. Sarah
                                        Anindya</h5>
                                    <p class="text-[9px] font-bold text-gray-400 uppercase mt-1">14 Mar • 15:30</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right"
                                class="w-5 h-5 text-gray-300 group-hover:text-sahara-dark group-hover:translate-x-1 transition-all"></i>
                        </div>

                        <div x-show="activeTab === 'semua'"
                            class="bg-white p-5 md:p-6 rounded-[2.5rem] border border-sahara-light/30 flex items-center justify-between group hover:border-sahara-dark transition-all cursor-pointer shadow-sm">
                            <div class="flex items-center gap-4 md:gap-6">
                                <div
                                    class="w-14 h-14 md:w-16 md:h-16 bg-sahara-accent rounded-[1.5rem] flex items-center justify-center text-white -rotate-2 group-hover:rotate-0 transition-transform shadow-lg">
                                    <i data-lucide="droplets" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <p class="text-[8px] font-black text-emerald-500 uppercase tracking-widest mb-1">
                                        Laporan Sanitasi</p>
                                    <h5 class="text-lg font-black italic uppercase text-sahara-dark leading-none">Kualitas
                                        Air Bersih</h5>
                                    <p class="text-[9px] font-bold text-gray-400 uppercase mt-1">08 Mar • Terverifikasi</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right"
                                class="w-5 h-5 text-gray-300 group-hover:text-sahara-dark group-hover:translate-x-1 transition-all"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-10">
                <div
                    class="bg-gradient-to-br from-sahara-dark to-sahara-primary p-10 rounded-[4rem] text-white shadow-2xl relative overflow-hidden group">
                    <p class="text-[10px] font-black uppercase tracking-[0.4em] text-white/40 mb-6">Health Score</p>
                    <div class="flex items-end gap-2 mb-8">
                        <span class="text-7xl font-black italic leading-none tracking-tighter">92</span>
                        <span class="text-xl font-black text-sahara-accent uppercase italic pb-1">A+</span>
                    </div>
                    <p class="text-[10px] font-bold text-white/40 uppercase leading-relaxed">Kondisi kesehatan keluarga
                        Anda berada dalam kategori sangat baik bulan ini.</p>
                    <div
                        class="absolute -right-8 -top-8 w-32 h-32 bg-white/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-1000">
                    </div>
                </div>

                <div class="space-y-6">
                    <h3
                        class="text-2xl font-black italic uppercase tracking-tighter text-sahara-dark flex items-center gap-4">
                        Health Feed <span class="h-px flex-1 bg-sahara-light/30"></span>
                    </h3>
                    <div class="space-y-5">
                        <template x-for="i in [1, 2]" :key="i">
                            <div
                                class="group bg-white p-4 rounded-[2.5rem] border border-sahara-light/20 flex items-center gap-5 hover:border-sahara-dark transition-all cursor-pointer shadow-sm">
                                <div
                                    class="w-20 h-20 rounded-[1.5rem] overflow-hidden shrink-0 border-2 border-white shadow-md">
                                    <img src="https://images.unsplash.com/photo-1490818387583-1baba5e638af?w=300&h=300&fit=crop"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                </div>
                                <div class="space-y-1">
                                    <h5
                                        class="text-[10px] font-black text-sahara-dark uppercase italic leading-tight group-hover:text-sahara-accent transition-all line-clamp-2">
                                        Pentingnya Nutrisi Mikro Pada Balita</h5>
                                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-tighter">4 Min Read •
                                        Nutrition</p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Safe Outline Text */
        .font-outline-text {
            -webkit-text-stroke: 2px #2D2D2D;
            /* Hex Sahara Dark */
            text-stroke: 2px #2D2D2D;
            -webkit-text-fill-color: transparent;
            paint-order: stroke fill;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
@endsection
