@extends('pages.layout.main')

@section('content')
    <div class="space-y-10 pb-20" x-data="{
        initLucide() {
            this.$nextTick(() => { if (typeof lucide !== 'undefined') lucide.createIcons(); });
        }
    }" x-init="initLucide()">

        <header class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div
                        class="px-3 py-1 bg-sahara-accent text-white text-[8px] font-black uppercase tracking-[0.3em] rounded-lg">
                        Environmental Health
                    </div>
                    <span class="h-px w-8 bg-sahara-light/50"></span>
                    <p
                        class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30 underline decoration-sahara-accent">
                        Audit Penyehatan Lingkungan</p>
                </div>
                <h1
                    class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-sahara-dark leading-[0.85]">
                    SANITASI<br><span class="font-outline-text">LINGKUNGAN</span>
                </h1>
            </div>

            <div class="flex gap-4">
                <button
                    class="bg-sahara-dark text-white px-8 py-5 rounded-[2.5rem] font-black uppercase italic tracking-tighter flex items-center gap-3 hover:bg-sahara-accent transition-all shadow-xl active:scale-95">
                    <i data-lucide="map-pin" class="w-5 h-5 text-sahara-accent"></i>
                    Input Laporan Baru
                </button>
            </div>
        </header>

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 px-2">
            <div class="lg:col-span-4 bg-sahara-dark rounded-[4rem] p-10 text-white relative overflow-hidden shadow-2xl">
                <div class="relative z-10 flex flex-col justify-between h-full">
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-sahara-accent mb-12">Index Kebersihan
                        Wilayah</p>
                    <div>
                        <h2 class="text-8xl font-black italic tracking-tighter leading-none mb-2">84<span
                                class="text-3xl text-sahara-accent">/100</span></h2>
                        <p class="text-[11px] font-bold uppercase tracking-widest text-white/50">Predikat: Sangat Layak
                            (Grade A)</p>
                    </div>
                    <div class="mt-8 flex gap-2">
                        <span
                            class="px-3 py-1 bg-white/10 rounded-full text-[8px] font-black uppercase tracking-widest">Update:
                            26 Mar 2026</span>
                    </div>
                </div>
                <i data-lucide="droplets" class="absolute -right-12 -top-12 w-56 h-56 text-white/5 rotate-12"></i>
            </div>

            <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div
                    class="bg-white rounded-[3rem] p-8 border border-sahara-light/30 flex items-center justify-between group hover:border-sahara-dark transition-all shadow-sm">
                    <div>
                        <p class="text-[9px] font-black uppercase text-gray-400 tracking-widest mb-2">Akses Air Bersih</p>
                        <h4 class="text-4xl font-black italic text-sahara-dark uppercase tracking-tighter">98.2%</h4>
                        <p class="text-[9px] font-bold text-green-500 uppercase mt-2 italic">+1.2% Bulan Ini</p>
                    </div>
                    <div class="w-16 h-16 bg-sahara-light/10 rounded-3xl flex items-center justify-center text-sahara-dark">
                        <i data-lucide="waves" class="w-8 h-8"></i>
                    </div>
                </div>

                <div
                    class="bg-white rounded-[3rem] p-8 border border-sahara-light/30 flex items-center justify-between group hover:border-sahara-dark transition-all shadow-sm">
                    <div>
                        <p class="text-[9px] font-black uppercase text-gray-400 tracking-widest mb-2">Kepemilikan Jamban</p>
                        <h4 class="text-4xl font-black italic text-sahara-dark uppercase tracking-tighter">76.5%</h4>
                        <p class="text-[9px] font-bold text-red-500 uppercase mt-2 italic">Butuh Intervensi</p>
                    </div>
                    <div class="w-16 h-16 bg-sahara-light/10 rounded-3xl flex items-center justify-center text-sahara-dark">
                        <i data-lucide="home" class="w-8 h-8"></i>
                    </div>
                </div>

                <div
                    class="md:col-span-2 bg-sahara-accent rounded-[3rem] p-8 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg shadow-sahara-accent/20">
                    <div class="flex items-center gap-6">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                            <i data-lucide="alert-octagon" class="w-7 h-7"></i>
                        </div>
                        <div>
                            <h5 class="text-lg font-black uppercase italic tracking-tighter leading-none mb-1">Fogging
                                Terjadwal</h5>
                            <p class="text-[9px] font-bold uppercase tracking-widest text-sahara-dark">RW 04 & RW 09 - BESOK
                                JAM 07:00 WIB</p>
                        </div>
                    </div>
                    <button
                        class="bg-sahara-dark px-8 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:scale-105 transition-transform">Konfirmasi
                        Petugas</button>
                </div>
            </div>
        </section>

        <div class="px-2 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark">Daftar Audit Tempat Umum
                    (TTU)</h3>
                <button
                    class="text-[9px] font-black uppercase text-sahara-accent tracking-[0.2em] border-b-2 border-sahara-accent pb-1">Filter
                    Wilayah</button>
            </div>

            <div class="bg-white rounded-[3.5rem] border border-sahara-light/30 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-sahara-light/5 border-b border-sahara-light/20">
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">
                                    Lokasi / Fasilitas</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">
                                    Kategori</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">
                                    Skor Audit</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">
                                    Status</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">
                                    Inspektor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sahara-light/10">
                            @foreach ([['lokasi' => 'Pasar Tradisional Sahara', 'cat' => 'Tempat Umum', 'score' => '65', 'status' => 'Kurang Layak', 'inspector' => 'Ahmad J.'], ['lokasi' => 'SD Negeri 01 Sahara', 'cat' => 'Sekolah', 'score' => '92', 'status' => 'Sangat Layak', 'inspector' => 'Siti K.'], ['lokasi' => 'Masjid Al-Falah', 'cat' => 'Tempat Ibadah', 'score' => '88', 'status' => 'Layak', 'inspector' => 'Ahmad J.'], ['lokasi' => 'Pusat Jajanan RW 02', 'cat' => 'TPM (Makanan)', 'score' => '72', 'status' => 'Layak Bersyarat', 'inspector' => 'Dewi S.']] as $audit)
                                <tr class="group hover:bg-sahara-light/5 transition-colors">
                                    <td class="px-8 py-6">
                                        <p class="text-sm font-black text-sahara-dark uppercase italic tracking-tighter">
                                            {{ $audit['lokasi'] }}</p>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span
                                            class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $audit['cat'] }}</span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="text-lg font-black italic {{ (int) $audit['score'] < 70 ? 'text-red-500' : 'text-sahara-dark' }}">
                                                {{ $audit['score'] }}
                                            </div>
                                            <div class="w-16 h-1.5 bg-sahara-light/20 rounded-full overflow-hidden">
                                                <div class="h-full {{ (int) $audit['score'] < 70 ? 'bg-red-500' : 'bg-sahara-accent' }}"
                                                    style="width: {{ $audit['score'] }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span
                                            class="px-4 py-1.5 {{ (int) $audit['score'] < 70 ? 'bg-red-100 text-red-600' : 'bg-sahara-light text-sahara-dark' }} rounded-full text-[8px] font-black uppercase tracking-widest whitespace-nowrap">
                                            {{ $audit['status'] }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-sahara-primary/10 flex items-center justify-center text-[8px] font-black text-sahara-dark border border-sahara-primary/20">
                                                {{ substr($audit['inspector'], 0, 1) }}
                                            </div>
                                            <span
                                                class="text-[10px] font-bold text-sahara-dark/60 uppercase">{{ $audit['inspector'] }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .font-outline-text {
            -webkit-text-stroke: 2px #5D2E17;
            text-stroke: 2px #5D2E17;
            -webkit-text-fill-color: transparent;
            paint-order: stroke fill;
        }
    </style>
@endsection
