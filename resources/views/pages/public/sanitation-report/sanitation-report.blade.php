@extends('pages.layout.main')

@section('content')
    <div class="space-y-16 pb-32 md:pb-10" x-data="{
        step: 1,
        sanitationType: '',
        location: '',
        fileName: '',
        initLucide() {
            // Memastikan Lucide merender ulang icon setelah DOM diupdate oleh Alpine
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
                        <a href="{{ route('public.dashboard') }}"
                            class="group flex items-center gap-2 bg-sahara-dark p-2 pr-6 rounded-full text-white transition-all hover:bg-sahara-accent cursor-pointer">
                            <div
                                class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center group-hover:bg-white group-hover:text-sahara-dark transition-colors">
                                <i data-lucide="arrow-left" class="w-5 h-5"></i>
                            </div>
                            <span class="text-[9px] font-black uppercase tracking-widest">Back</span>
                        </a>
                        <span class="h-px w-12 bg-sahara-light/50"></span>
                        <p class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30">Environmental
                            Safety</p>
                    </div>

                    <h1
                        class="text-7xl md:text-8xl font-black italic uppercase tracking-tighter text-sahara-dark leading-[0.8] mb-2">
                        LAPOR<br>
                        <span class="font-outline-text text-transparent">SANITASI</span>
                    </h1>
                </div>

                <div
                    class="hidden lg:flex bg-white/50 backdrop-blur-md p-6 rounded-[3rem] border border-sahara-light/30 items-center gap-6 shadow-sm">
                    <div
                        class="w-16 h-16 bg-sahara-dark rounded-[2rem] flex items-center justify-center text-sahara-accent shadow-xl">
                        <i data-lucide="shield-alert" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <p class="text-[9px] font-black uppercase text-sahara-primary/30 tracking-widest mb-1">Total Laporan
                            Anda</p>
                        <p class="text-2xl font-black italic uppercase text-sahara-dark tracking-tighter">12 Terverifikasi
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-10">
                <div
                    class="bg-white rounded-[4rem] p-8 md:p-12 border border-sahara-light/30 shadow-sm relative overflow-hidden">

                    <div class="flex gap-4 mb-16">
                        <template x-for="i in [1, 2, 3]">
                            <div class="h-2 flex-1 rounded-full transition-all duration-700"
                                :class="step >= i ? 'bg-sahara-accent shadow-[0_0_20px_rgba(205,133,63,0.4)]' :
                                    'bg-sahara-light/30'">
                            </div>
                        </template>
                    </div>

                    <div x-show="step === 1" x-transition:enter="transition ease-out duration-300 transform"
                        x-transition:enter-start="opacity-0 translate-y-4" class="space-y-10">
                        <div>
                            <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark mb-4">Pilih
                                Kategori Masalah</h3>
                            <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Identifikasi jenis gangguan
                                sanitasi di lingkungan Anda</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <template
                                x-for="cat in [
                                { id: 'air', label: 'Air Bersih', icon: 'droplets', desc: 'Kualitas/Debit Air Buruk' },
                                { id: 'limbah', label: 'Limbah Cair', icon: 'waves', desc: 'Saluran Air Mampet' },
                                { id: 'sampah', label: 'Sampah', icon: 'trash-2', desc: 'Penumpukan Sampah Liar' },
                                { id: 'jamban', label: 'Jamban Sehat', icon: 'bath', desc: 'Fasilitas WC Umum Rusak' }
                            ]"
                                :key="cat.id">
                                <button @click="sanitationType = cat.id; step = 2; initLucide()"
                                    class="p-8 rounded-[3rem] border-2 border-sahara-light/20 text-left hover:border-sahara-dark hover:bg-sahara-dark group/btn transition-all duration-500 shadow-inner bg-sahara-light/5 cursor-pointer">
                                    <div
                                        class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-sahara-dark mb-6 shadow-lg group-hover/btn:bg-sahara-accent group-hover/btn:text-white transition-all">
                                        <i :data-lucide="cat.icon" class="w-7 h-7"></i>
                                    </div>
                                    <h4 class="text-xl font-black italic uppercase text-sahara-dark group-hover/btn:text-white"
                                        x-text="cat.label"></h4>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2 group-hover/btn:text-white/40"
                                        x-text="cat.desc"></p>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div x-show="step === 2" x-transition:enter="transition ease-out duration-300 transform"
                        x-transition:enter-start="opacity-0 translate-y-4" class="space-y-10" x-cloak>
                        <div class="flex items-center justify-between">
                            <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark">Detail
                                Laporan</h3>
                            <button @click="step = 1; initLucide()"
                                class="text-[9px] font-black uppercase text-sahara-accent tracking-widest hover:underline cursor-pointer">Ubah
                                Kategori</button>
                        </div>

                        <div class="space-y-8">
                            <div class="relative">
                                <label
                                    class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30 ml-4 mb-2 block">Lokasi
                                    Kejadian</label>
                                <div class="relative group">
                                    <input type="text" x-model="location" placeholder="Jl. Raya Sahara No. 12..."
                                        class="w-full bg-sahara-light/10 border-2 border-sahara-light/20 rounded-[2rem] px-8 py-6 text-xs font-black uppercase focus:ring-0 focus:border-sahara-dark transition-all pl-16">
                                    <i data-lucide="map-pin"
                                        class="absolute left-6 top-1/2 -translate-y-1/2 w-6 h-6 text-sahara-dark group-focus-within:text-sahara-accent transition-colors"></i>
                                </div>
                            </div>

                            <div class="relative">
                                <label
                                    class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30 ml-4 mb-2 block">Bukti
                                    Foto</label>
                                <input type="file" id="fileUpload" class="hidden"
                                    @change="fileName = $event.target.files[0].name">
                                <label for="fileUpload"
                                    class="border-4 border-dashed border-sahara-light/30 rounded-[3rem] p-12 flex flex-col items-center justify-center text-center group/upload hover:border-sahara-accent transition-colors cursor-pointer bg-sahara-light/5">
                                    <div
                                        class="w-20 h-20 bg-sahara-dark rounded-[2.5rem] flex items-center justify-center text-white mb-6 group-hover/upload:scale-110 transition-transform">
                                        <i data-lucide="camera" class="w-8 h-8"></i>
                                    </div>
                                    <p class="text-xs font-black uppercase italic tracking-widest text-sahara-dark leading-none"
                                        x-text="fileName ? fileName : 'Tap to Upload Evidence'"></p>
                                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-4">JPG, PNG up
                                        to 10MB</p>
                                </label>
                            </div>

                            <button @click="step = 3; initLucide()"
                                class="w-full bg-sahara-dark text-white py-8 rounded-[2.5rem] text-[10px] font-black uppercase tracking-[0.4em] shadow-2xl hover:bg-sahara-accent transition-all active:scale-95 mt-6 cursor-pointer">
                                Kirim Laporan Sekarang
                            </button>
                        </div>
                    </div>

                    <div x-show="step === 3" x-transition:enter="transition ease-out duration-500"
                        class="py-20 flex flex-col items-center text-center" x-cloak>
                        <div
                            class="w-32 h-32 bg-green-500 rounded-[3.5rem] flex items-center justify-center text-white shadow-[0_0_50px_rgba(34,197,94,0.3)] mb-10 animate-bounce">
                            <i data-lucide="check-circle" class="w-16 h-16"></i>
                        </div>
                        <h3
                            class="text-5xl font-black italic uppercase tracking-tighter text-sahara-dark mb-4 leading-none">
                            Laporan<br>Diterima</h3>
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-[0.2em] max-w-sm">Tim Sahara Health
                            akan memverifikasi laporan Anda dalam 1x24 jam.</p>
                        <a href="{{ route('public.dashboard') }}"
                            class="mt-12 px-12 py-6 bg-sahara-light/20 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-sahara-dark hover:text-white transition-all">Back
                            to public.Dashboard</a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-10">
                <div class="bg-sahara-dark rounded-[4rem] p-10 md:p-12 text-white relative overflow-hidden shadow-2xl">
                    <div class="relative z-10">
                        <div class="flex items-center gap-4 mb-8">
                            <div
                                class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-sahara-accent">
                                <i data-lucide="info" class="w-6 h-6"></i>
                            </div>
                            <h4 class="text-xl font-black italic uppercase tracking-tighter">Panduan</h4>
                        </div>
                        <ul class="space-y-6">
                            <li class="flex gap-4">
                                <span class="text-sahara-accent font-black">01</span>
                                <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest leading-relaxed">
                                    Berikan detail lokasi yang spesifik.</p>
                            </li>
                            <li class="flex gap-4">
                                <span class="text-sahara-accent font-black">02</span>
                                <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest leading-relaxed">
                                    Pastikan foto bukti terlihat jelas.</p>
                            </li>
                        </ul>
                    </div>
                    <i data-lucide="alert-triangle"
                        class="absolute -right-10 -bottom-10 w-48 h-48 text-white/5 rotate-12"></i>
                </div>

                <div
                    class="bg-sahara-accent rounded-[4rem] p-12 text-white shadow-2xl group cursor-pointer hover:scale-[1.02] transition-transform">
                    <div class="flex flex-col items-center text-center">
                        <i data-lucide="phone-call" class="w-12 h-12 mb-6 animate-pulse"></i>
                        <h4 class="text-2xl font-black italic uppercase tracking-tighter leading-none mb-2">
                            Darurat<br>Sanitasi</h4>
                        <span
                            class="bg-white text-sahara-dark px-8 py-4 rounded-2xl text-xs font-black tracking-widest italic mt-4">0800-1-SAHARA</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Outline text styling yang aman */
        .font-outline-text {
            -webkit-text-stroke: 2px #2D2D2D;
            /* Ganti dengan hex color sahara-dark Anda */
            text-stroke: 2px #2D2D2D;
            -webkit-text-fill-color: transparent;
            paint-order: stroke fill;
        }

        /* Fallback jika browser tidak support stroke */
        @supports not (-webkit-text-stroke: 2px red) {
            .font-outline-text {
                color: #2D2D2D !important;
                -webkit-text-fill-color: currentColor;
            }
        }
    </style>
@endsection
