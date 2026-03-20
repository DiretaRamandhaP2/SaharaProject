@extends('pages.layout.main')

@section('content')
    <div class="space-y-16 pb-32 md:pb-10" x-data="{
        tab: 'overview',
        initLucide() {
            this.$nextTick(() => {
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            });
        }
    }" x-init="initLucide()">

        <div class="relative px-2">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-10">
                <div class="relative">
                    <div class="flex items-center gap-4 mb-6">
                        <a href="{{ route('public.dashboard') }}"
                            class="group flex items-center gap-2 bg-sahara-dark p-2 pr-6 rounded-full text-white transition-all hover:bg-sahara-accent">
                            <div
                                class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center group-hover:bg-white group-hover:text-sahara-dark transition-colors">
                                <i data-lucide="arrow-left" class="w-5 h-5"></i>
                            </div>
                            <span class="text-[9px] font-black uppercase tracking-widest">Back</span>
                        </a>
                        <span class="h-px w-12 bg-sahara-light/50"></span>
                        <p class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30">Health Analytics
                            2.0</p>
                    </div>

                    <h1
                        class="text-7xl md:text-8xl font-black italic uppercase tracking-tighter text-sahara-dark leading-[0.8] mb-2">
                        GIZI<span class="font-outline-text text-transparent">KU</span>
                    </h1>
                </div>

                <div class="bg-sahara-light/20 p-2 rounded-[2.5rem] border border-white flex shadow-inner backdrop-blur-md">
                    <button @click="tab = 'overview'; initLucide()"
                        :class="tab === 'overview' ? 'bg-sahara-dark text-white shadow-2xl scale-105' :
                            'text-sahara-primary/40 hover:text-sahara-dark'"
                        class="px-10 py-5 rounded-[2rem] text-[10px] font-black uppercase tracking-[0.3em] transition-all cursor-pointer">Overview</button>
                    <button @click="tab = 'history'; initLucide()"
                        :class="tab === 'history' ? 'bg-sahara-dark text-white shadow-2xl scale-105' :
                            'text-sahara-primary/40 hover:text-sahara-dark'"
                        class="px-10 py-5 rounded-[2rem] text-[10px] font-black uppercase tracking-[0.3em] transition-all cursor-pointer">Records</button>
                </div>
            </div>
        </div>

        <div x-show="tab === 'overview'" x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-8" class="space-y-16">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-5 relative group">
                    <div
                        class="absolute inset-0 bg-sahara-accent rounded-[4rem] rotate-3 scale-[0.98] blur-2xl opacity-20 group-hover:rotate-0 transition-transform duration-700">
                    </div>
                    <div
                        class="relative bg-white rounded-[4rem] p-12 border border-sahara-light/50 shadow-sm overflow-hidden h-full">
                        <div class="flex flex-col items-center">
                            <div class="relative mb-10">
                                <div
                                    class="w-48 h-48 bg-sahara-dark rounded-[4rem] rotate-6 group-hover:rotate-0 transition-transform duration-700 overflow-hidden shadow-2xl">
                                    <img src="https://api.dicebear.com/7.x/notionists/svg?seed=Rafa"
                                        class="w-full h-full object-cover scale-110">
                                </div>
                                <div
                                    class="absolute -bottom-4 -left-4 bg-sahara-accent text-white px-6 py-3 rounded-2xl shadow-xl rotate-[-12deg] group-hover:rotate-0 transition-transform">
                                    <p class="text-[10px] font-black uppercase tracking-widest">Normal Status</p>
                                </div>
                            </div>

                            <div class="text-center space-y-2">
                                <h3 class="text-4xl font-black italic uppercase tracking-tighter text-sahara-dark">Rafa
                                    Alamsyah</h3>
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-[0.4em]">Growth Cycle:
                                    Stage 2</p>
                            </div>

                            <div class="grid grid-cols-2 gap-6 w-full mt-12">
                                <div
                                    class="p-8 rounded-[3rem] bg-sahara-light/10 border border-white shadow-inner group/stat hover:bg-sahara-dark hover:text-white transition-all duration-500">
                                    <i data-lucide="scale" class="w-5 h-5 text-sahara-accent mb-4"></i>
                                    <p class="text-[9px] font-black uppercase opacity-40 mb-1 group-hover:text-white/40">
                                        Weight</p>
                                    <p class="text-2xl font-black italic">12.5 <span class="text-xs">kg</span></p>
                                </div>
                                <div
                                    class="p-8 rounded-[3rem] bg-sahara-light/10 border border-white shadow-inner group/stat hover:bg-sahara-dark hover:text-white transition-all duration-500">
                                    <i data-lucide="ruler" class="w-5 h-5 text-sahara-accent mb-4"></i>
                                    <p class="text-[9px] font-black uppercase opacity-40 mb-1 group-hover:text-white/40">
                                        Height</p>
                                    <p class="text-2xl font-black italic">85.4 <span class="text-xs">cm</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div
                        class="bg-sahara-dark rounded-[4rem] p-10 text-white relative overflow-hidden flex flex-col justify-between shadow-2xl">
                        <div class="relative z-10">
                            <div
                                class="w-14 h-14 bg-sahara-accent rounded-2xl flex items-center justify-center mb-8 shadow-lg shadow-sahara-accent/20">
                                <i data-lucide="brain-circuit" class="w-7 h-7 text-white"></i>
                            </div>
                            <h4 class="text-3xl font-black italic uppercase tracking-tighter leading-none mb-4">
                                Diagnosis<br>AI Sahara</h4>
                            <p class="text-sm font-medium text-white/40 leading-relaxed uppercase tracking-tighter">
                                Anak Anda berkembang melampaui rata-rata pertumbuhan lokal. Nutrisi harian terserap 94%
                                secara optimal.
                            </p>
                        </div>
                        <i data-lucide="dna" class="absolute -right-10 -bottom-10 w-48 h-48 text-white/5 rotate-45"></i>
                    </div>

                    <div
                        class="bg-white rounded-[4rem] p-10 border border-sahara-light/30 shadow-sm flex flex-col justify-between relative overflow-hidden group">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.4em] text-sahara-primary/30 mb-2">Weight
                                Trend</p>
                            <h4 class="text-xl font-black italic uppercase text-sahara-dark">+2.4% MoM</h4>
                        </div>
                        <div class="flex items-end justify-between h-32 gap-3 mt-8 relative z-10">
                            <template x-for="(h, i) in ['30%', '45%', '60%', '55%', '85%', '100%']">
                                <div :style="`height: ${h}`"
                                    class="w-full rounded-2xl transition-all duration-1000 bg-sahara-light/50 group-hover/bar:bg-sahara-accent">
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-8 space-y-10">
                    <div class="flex items-center gap-6 px-4">
                        <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark">Daily Intake</h3>
                        <div class="h-px flex-1 bg-gradient-to-r from-sahara-light to-transparent"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <template
                            x-for="item in [
                            { label: 'Protein Target', val: '60', unit: 'g', icon: 'beef', color: 'bg-orange-500' },
                            { label: 'Daily Energy', val: '1.200', unit: 'kcal', icon: 'zap', color: 'bg-yellow-500' },
                            { label: 'Iron Intake', val: '7', unit: 'mg', icon: 'component', color: 'bg-blue-500' },
                            { label: 'Vitamins', val: '100', unit: '%', icon: 'sparkles', color: 'bg-purple-500' }
                        ]">
                            <div
                                class="bg-white p-10 rounded-[3.5rem] border border-sahara-light/20 hover:border-sahara-dark transition-all duration-500 group shadow-sm hover:shadow-2xl">
                                <div class="flex justify-between items-start mb-10">
                                    <div :class="item.color"
                                        class="w-16 h-16 rounded-[2rem] flex items-center justify-center text-white shadow-2xl rotate-3 group-hover:rotate-0 transition-transform">
                                        <i :data-lucide="item.icon" class="w-7 h-7"></i>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[9px] font-black uppercase text-gray-300 tracking-[0.3em] mb-1"
                                            x-text="item.label"></p>
                                        <p class="text-3xl font-black text-sahara-dark italic tracking-tighter"
                                            x-text="item.val + item.unit"></p>
                                    </div>
                                </div>
                                <div class="w-full bg-sahara-light/20 h-2 rounded-full overflow-hidden">
                                    <div :class="item.color" class="h-full rounded-full w-[70%] shadow-lg"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-10">
                    <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark px-4">Food Journal
                    </h3>
                    <div class="bg-sahara-dark rounded-[4rem] p-12 text-white relative overflow-hidden shadow-2xl">
                        <div class="space-y-12 relative z-10">
                            <template
                                x-for="log in [
                                { time: '08:00', icon: 'sun', title: 'Breakfast', menu: 'Oatmeal & Milk' },
                                { time: '12:30', icon: 'utensils', title: 'Lunch', menu: 'Salmon Steamed' }
                            ]">
                                <div class="flex gap-8 group/item">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-sahara-accent group-hover/item:bg-sahara-accent group-hover/item:text-white transition-all">
                                            <i :data-lucide="log.icon" class="w-6 h-6"></i>
                                        </div>
                                        <div class="w-0.5 flex-1 bg-white/5 my-4"></div>
                                    </div>
                                    <div class="pt-2">
                                        <p class="text-sahara-accent text-[9px] font-black uppercase tracking-widest mb-1"
                                            x-text="log.time"></p>
                                        <h5 class="text-lg font-black italic uppercase tracking-tighter"
                                            x-text="log.title"></h5>
                                        <p class="text-[10px] font-bold text-white/30 uppercase mt-1" x-text="log.menu">
                                        </p>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <button
                            class="mt-16 w-full py-6 bg-white text-sahara-dark rounded-[2.5rem] font-black uppercase tracking-[0.3em] shadow-2xl hover:bg-sahara-accent hover:text-white transition-all active:scale-95 cursor-pointer">
                            Add Entry
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="tab === 'history'" x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-8" x-cloak>
            <div class="bg-white rounded-[4rem] p-12 border border-sahara-light/30 text-center">
                <i data-lucide="database" class="w-16 h-16 text-sahara-light mx-auto mb-6"></i>
                <h3 class="text-2xl font-black italic uppercase text-sahara-dark">History Records</h3>
                <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mt-2">Data riwayat pertumbuhan akan
                    tampil di sini.</p>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Outline text styling yang lebih aman dibanding font-outline-2 original */
        .font-outline-text {
            -webkit-text-stroke: 2px #2D2D2D;
            /* Gunakan Hex code Sahara Dark Anda */
            text-stroke: 2px #2D2D2D;
            -webkit-text-fill-color: transparent;
            paint-order: stroke fill;
        }

        /* Fallback jika browser sangat lama */
        @supports not (-webkit-text-stroke: 2px red) {
            .font-outline-text {
                color: #2D2D2D !important;
                -webkit-text-fill-color: currentColor;
            }
        }
    </style>
@endsection
