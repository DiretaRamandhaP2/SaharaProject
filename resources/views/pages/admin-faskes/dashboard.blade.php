@extends('pages.layout.main')

@section('content')
<div class="space-y-10 pb-20" x-data="{
    initLucide() {
        this.$nextTick(() => { if(typeof lucide !== 'undefined') lucide.createIcons(); });
    }
}" x-init="initLucide()">

    <header class="flex flex-col md:flex-row md:items-end justify-between gap-8 px-2">
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="px-3 py-1 bg-sahara-accent text-white text-[8px] font-black uppercase tracking-[0.3em] rounded-lg">
                    Live Monitor
                </div>
                <span class="h-px w-8 bg-sahara-light/50"></span>
                <p class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30 underline decoration-sahara-accent">Puskesmas Sahara Center</p>
            </div>
            <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-sahara-dark leading-[0.85]">
                FASKES<br><span class="font-outline-text">CONTROL</span>
            </h1>
        </div>

        <div class="flex gap-4">
            <div class="bg-white p-6 rounded-[2.5rem] border border-sahara-light/30 shadow-sm flex items-center gap-6">
                <div class="text-right border-r border-sahara-light/50 pr-6">
                    <p class="text-[8px] font-black uppercase text-gray-400 tracking-widest mb-1">Total Pasien Hari Ini</p>
                    <p class="text-3xl font-black italic text-sahara-dark">124</p>
                </div>
                <div class="w-12 h-12 bg-green-500/10 text-green-600 rounded-2xl flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
            </div>
        </div>
    </header>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-8 px-2">
        <div class="bg-sahara-dark rounded-[3.5rem] p-10 text-white relative overflow-hidden group shadow-2xl">
            <div class="relative z-10 flex flex-col justify-between h-full min-h-[180px]">
                <div class="flex justify-between items-start">
                    <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center border border-white/10">
                        <i data-lucide="users" class="w-7 h-7 text-sahara-accent"></i>
                    </div>
                    <span class="text-[9px] font-black uppercase tracking-widest text-white/40">Antrean Aktif</span>
                </div>
                <div>
                    <h3 class="text-6xl font-black italic tracking-tighter leading-none mb-2">12</h3>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-sahara-accent">Menunggu Panggilan</p>
                </div>
            </div>
            <i data-lucide="clock" class="absolute -right-10 -bottom-10 w-48 h-48 text-white/5 rotate-12"></i>
        </div>

        <div class="bg-white rounded-[3.5rem] p-10 border border-sahara-light/30 relative overflow-hidden group shadow-sm">
            <div class="relative z-10 flex flex-col justify-between h-full min-h-[180px]">
                <div class="flex justify-between items-start">
                    <div class="w-14 h-14 bg-sahara-light/10 rounded-2xl flex items-center justify-center border border-sahara-light">
                        <i data-lucide="pill" class="w-7 h-7 text-sahara-dark"></i>
                    </div>
                    <span class="text-[9px] font-black uppercase tracking-widest text-gray-400">Logistik Medis</span>
                </div>
                <div>
                    <h3 class="text-6xl font-black italic tracking-tighter text-sahara-dark leading-none mb-2">08</h3>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-red-500">Item Perlu Restok</p>
                </div>
            </div>
        </div>

        <div class="bg-sahara-accent rounded-[3.5rem] p-10 text-white relative overflow-hidden group shadow-2xl shadow-sahara-accent/20">
            <div class="relative z-10 flex flex-col justify-between h-full min-h-[180px]">
                <div class="flex justify-between items-start">
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center border border-white/20">
                        <i data-lucide="file-text" class="w-7 h-7 text-white"></i>
                    </div>
                    <span class="text-[9px] font-black uppercase tracking-widest text-white/60">Sanitasi & Imunisasi</span>
                </div>
                <div>
                    <h3 class="text-6xl font-black italic tracking-tighter leading-none mb-2">24</h3>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-sahara-dark">Laporan Masuk</p>
                </div>
            </div>
            <i data-lucide="alert-circle" class="absolute -right-8 -top-8 w-40 h-40 text-white/10 -rotate-12"></i>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 px-2">

        <div class="lg:col-span-8 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark">Monitor Antrean</h3>
                <button class="text-[9px] font-black uppercase text-sahara-accent tracking-[0.2em] border-b-2 border-sahara-accent pb-1">Lihat Semua Antrean</button>
            </div>

            <div class="bg-white rounded-[3.5rem] border border-sahara-light/30 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-sahara-light/20 bg-sahara-light/5">
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Pasien</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Layanan</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Status</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sahara-light/10">
                            @foreach(['Rizky Kurniawan', 'Siti Aminah', 'Budi Santoso'] as $index => $name)
                            <tr class="group hover:bg-sahara-light/5 transition-colors">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-sahara-dark rounded-xl flex items-center justify-center text-sahara-accent text-xs font-black">
                                            0{{ $index + 1 }}
                                        </div>
                                        <p class="text-sm font-black text-sahara-dark uppercase italic tracking-tighter">{{ $name }}</p>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Poli Umum</span>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-4 py-1.5 bg-yellow-100 text-yellow-700 rounded-full text-[8px] font-black uppercase tracking-widest">Menunggu</span>
                                </td>
                                <td class="px-8 py-6">
                                    <button class="w-10 h-10 bg-sahara-dark text-white rounded-xl flex items-center justify-center hover:bg-sahara-accent transition-all shadow-lg active:scale-95">
                                        <i data-lucide="play" class="w-4 h-4 fill-current"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark">Stok Kritis</h3>
            <div class="space-y-4">
                @foreach([
                    ['name' => 'Vaksin DPT', 'stock' => '12 Vial', 'color' => 'bg-red-500'],
                    ['name' => 'Paracetamol 500mg', 'stock' => '2 Box', 'color' => 'bg-orange-500'],
                    ['name' => 'Alat Suntik 3ml', 'stock' => '45 Pcs', 'color' => 'bg-red-500']
                ] as $item)
                <div class="bg-white p-6 rounded-[2.5rem] border border-sahara-light/30 flex items-center justify-between group hover:border-sahara-dark transition-all shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-2 h-10 {{ $item['color'] }} rounded-full"></div>
                        <div>
                            <h5 class="text-[11px] font-black uppercase text-sahara-dark leading-none mb-1">{{ $item['name'] }}</h5>
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">Sisa Stok: {{ $item['stock'] }}</p>
                        </div>
                    </div>
                    <button class="w-10 h-10 bg-sahara-light/20 rounded-xl flex items-center justify-center text-sahara-dark hover:bg-sahara-dark hover:text-white transition-all">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                    </button>
                </div>
                @endforeach
            </div>

            <div class="pt-6">
                <button class="w-full bg-gradient-to-r from-sahara-dark to-sahara-primary text-white p-8 rounded-[3rem] shadow-2xl relative overflow-hidden group text-left">
                    <div class="relative z-10">
                        <p class="text-[9px] font-black uppercase tracking-[0.3em] text-white/40 mb-2">Administrasi</p>
                        <h4 class="text-xl font-black uppercase italic tracking-tighter leading-none mb-4">Input Data<br>Layanan Baru</h4>
                        <div class="w-10 h-10 bg-sahara-accent text-white rounded-xl flex items-center justify-center group-hover:translate-x-2 transition-transform">
                            <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <i data-lucide="plus-circle" class="absolute -right-6 -top-6 w-32 h-32 text-white/5 rotate-12"></i>
                </button>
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
