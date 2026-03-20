@extends('pages.layout.main')

@section('content')
    <div class="space-y-16 pb-32 md:pb-10" x-data="{
        search: '',
        initLucide() {
            this.$nextTick(() => {
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            });
        }
    }" x-init="initLucide()">

        <div class="relative px-2">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-10">
                <div class="relative">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex h-3 w-3 relative">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sahara-accent opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-sahara-accent"></span>
                        </div>
                        <span class="h-px w-12 bg-sahara-light/50"></span>
                        <p class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30">Medical Experts
                            Live</p>
                    </div>

                    <h1
                        class="text-7xl md:text-8xl font-black italic uppercase tracking-tighter text-sahara-dark leading-[0.8] mb-2">
                        PAKAR<br><span class="font-outline-text text-transparent">MEDIS</span>
                    </h1>
                </div>

                <div class="relative w-full lg:w-[450px] group">
                    <input type="text" x-model="search" placeholder="Cari Spesialis..."
                        class="w-full bg-white border-b-4 border-sahara-dark rounded-[2.5rem] px-10 py-7 text-xs font-black uppercase tracking-widest focus:ring-0 focus:border-sahara-accent transition-all pl-16 shadow-2xl shadow-sahara-dark/5">
                    <i data-lucide="search"
                        class="absolute left-7 top-1/2 -translate-y-1/2 w-6 h-6 text-sahara-dark group-focus-within:text-sahara-accent transition-colors"></i>
                </div>
            </div>
        </div>

        <section class="space-y-8">
            <div class="flex items-center gap-6 px-4">
                <h3 class="text-2xl font-black italic uppercase tracking-tighter text-sahara-dark">Top Specialists</h3>
                <div class="h-px flex-1 bg-gradient-to-r from-sahara-light to-transparent"></div>
            </div>

            <div class="flex overflow-x-auto gap-10 pb-10 no-scrollbar snap-x px-4">
                <div class="min-w-[350px] md:min-w-[450px] snap-center relative group">
                    <div
                        class="absolute inset-0 bg-sahara-dark rounded-[4rem] rotate-3 scale-[0.98] blur-2xl opacity-10 group-hover:rotate-0 transition-transform duration-700">
                    </div>
                    <div
                        class="relative bg-sahara-dark rounded-[4rem] p-12 text-white overflow-hidden shadow-2xl shadow-sahara-dark/40">
                        <div class="relative z-10 flex flex-col h-full justify-between">
                            <div class="flex gap-8 items-center mb-10">
                                <div class="relative shrink-0">
                                    <div
                                        class="w-32 h-32 bg-white/10 rounded-[3rem] rotate-6 group-hover:rotate-0 transition-transform duration-500 overflow-hidden border-2 border-white/20 p-1">
                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Sarah"
                                            class="w-full h-full object-cover rounded-[2.5rem] bg-sahara-accent/20">
                                    </div>
                                    <div
                                        class="absolute -bottom-2 -right-2 w-10 h-10 bg-green-500 border-4 border-sahara-dark rounded-2xl flex items-center justify-center shadow-xl">
                                        <i data-lucide="check" class="w-5 h-5 text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="text-3xl font-black italic uppercase leading-[0.9] tracking-tighter mb-3">Dr.
                                        Sarah<br>Anindya</h4>
                                    <span
                                        class="bg-sahara-accent text-white px-4 py-1.5 rounded-full text-[8px] font-black uppercase tracking-widest">Pediatrician</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-8 border-t border-white/10">
                                <div class="space-y-1">
                                    <p class="text-[8px] font-black text-white/30 uppercase tracking-widest">Experience</p>
                                    <p class="text-xl font-black italic text-sahara-accent">12+ <span
                                            class="text-xs uppercase">Years</span></p>
                                </div>
                                <button
                                    class="bg-white text-sahara-dark px-10 py-5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-sahara-accent hover:text-white transition-all shadow-xl active:scale-95 cursor-pointer">
                                    Consult Now
                                </button>
                            </div>
                        </div>
                        <i data-lucide="heart-pulse"
                            class="absolute -right-10 -top-10 w-48 h-48 text-white/5 rotate-12"></i>
                    </div>
                </div>

                <div class="min-w-[350px] md:min-w-[450px] snap-center relative group cursor-pointer">
                    <div
                        class="relative bg-white rounded-[4rem] p-12 border border-sahara-light/50 overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500">
                        <div class="relative z-10 flex flex-col h-full justify-between">
                            <div class="flex gap-8 items-center mb-10">
                                <div class="relative shrink-0">
                                    <div
                                        class="w-32 h-32 bg-sahara-light/20 rounded-[3rem] -rotate-6 group-hover:rotate-0 transition-transform duration-500 overflow-hidden p-1 border border-sahara-light">
                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Budi"
                                            class="w-full h-full object-cover rounded-[2.5rem]">
                                    </div>
                                </div>
                                <div>
                                    <h4
                                        class="text-3xl font-black italic uppercase leading-[0.9] tracking-tighter text-sahara-dark mb-3">
                                        Dr. Budi<br>Utomo</h4>
                                    <span
                                        class="bg-sahara-light text-sahara-dark px-4 py-1.5 rounded-full text-[8px] font-black uppercase tracking-widest">Nutritionist</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-8 border-t border-sahara-light/50">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-green-50 text-green-600 rounded-xl flex items-center justify-center">
                                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                                    </div>
                                    <p class="text-[10px] font-black text-sahara-dark uppercase tracking-tighter">Available
                                        <br><span class="text-green-600">Now</span></p>
                                </div>
                                <button
                                    class="bg-sahara-dark text-white px-10 py-5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-sahara-accent transition-all active:scale-95">
                                    Start Chat
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 px-4">
            <template
                x-for="cat in [
                {name: 'Anak', icon: 'baby', color: 'bg-orange-500'},
                {name: 'Umum', icon: 'stethoscope', color: 'bg-blue-500'},
                {name: 'Gizi', icon: 'apple', color: 'bg-yellow-500'},
                {name: 'Ibu', icon: 'heart', color: 'bg-purple-500'}
            ]"
                :key="cat.name">
                <div
                    class="group bg-white p-10 rounded-[3.5rem] border border-sahara-light/20 hover:border-sahara-dark transition-all duration-500 flex flex-col items-center text-center shadow-sm hover:-translate-y-2 cursor-pointer">
                    <div :class="cat.color"
                        class="w-20 h-20 rounded-[2.5rem] flex items-center justify-center text-white shadow-2xl mb-6 group-hover:rotate-12 transition-transform">
                        <i :data-lucide="cat.icon" class="w-8 h-8"></i>
                    </div>
                    <span class="text-[11px] font-black uppercase tracking-[0.3em] text-sahara-dark"
                        x-text="cat.name"></span>
                </div>
            </template>
        </div>

        <div class="space-y-10 pt-10 px-4">
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark flex items-center gap-4">
                    <span class="w-3 h-10 bg-sahara-accent rounded-full"></span> Recommended
                </h3>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <template x-for="i in [1, 2, 3, 4]" :key="i">
                    <div
                        class="bg-white p-8 rounded-[3.5rem] border border-sahara-light/20 flex items-center justify-between group hover:border-sahara-accent transition-all duration-500 shadow-sm">
                        <div class="flex items-center gap-6">
                            <div
                                class="w-20 h-20 bg-sahara-light/10 rounded-[2rem] p-1 border border-sahara-light overflow-hidden">
                                <img :src="`https://api.dicebear.com/7.x/avataaars/svg?seed=Doc${i}`"
                                    class="w-full h-full object-cover rounded-[1.5rem]">
                            </div>
                            <div>
                                <h5 class="text-xl font-black uppercase italic text-sahara-dark leading-none mb-2">Dr. Nina
                                    Amelia</h5>
                                <div class="flex items-center gap-3">
                                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest leading-none">
                                        Maternal Health</p>
                                    <div class="w-1 h-1 bg-sahara-accent rounded-full"></div>
                                    <div class="flex items-center gap-1">
                                        <i data-lucide="star" class="w-2.5 h-2.5 text-sahara-accent fill-sahara-accent"></i>
                                        <span class="text-[10px] font-black italic">5.0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="#"
                            class="w-14 h-14 bg-sahara-light/30 rounded-2xl flex items-center justify-center text-sahara-dark group-hover:bg-sahara-dark group-hover:text-white transition-all shadow-inner">
                            <i data-lucide="chevron-right" class="w-6 h-6"></i>
                        </a>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <style>
        .font-outline-text {
            /* Fallback menggunakan warna solid jika stroke gagal */
            -webkit-text-stroke: 2px #2D2D2D;
            text-stroke: 2px #2D2D2D;
            -webkit-text-fill-color: transparent;
            paint-order: stroke fill;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Proteksi tambahan untuk elemen x-cloak */
        [x-cloak] {
            display: none !important;
        }
    </style>
@endsection
