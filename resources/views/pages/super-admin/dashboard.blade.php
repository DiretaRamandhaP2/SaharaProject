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
                <div class="px-3 py-1 bg-red-600 text-white text-[8px] font-black uppercase tracking-[0.3em] rounded-lg shadow-lg shadow-red-600/20">
                    High-Level Authority
                </div>
                <span class="h-px w-8 bg-sahara-light/50"></span>
                <p class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30 underline decoration-sahara-accent">Master Command Center</p>
            </div>
            <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-sahara-dark leading-[0.85]">
                GLOBAL<br><span class="font-outline-text">CONTROLLER</span>
            </h1>
        </div>

        <div class="flex flex-wrap gap-4">
            <div class="bg-white p-6 rounded-[2.5rem] border border-sahara-light/30 shadow-sm flex items-center gap-6">
                <div class="text-right border-r border-sahara-light/50 pr-6">
                    <p class="text-[8px] font-black uppercase text-gray-400 tracking-widest mb-1">Server Status</p>
                    <p class="text-2xl font-black italic text-green-500 uppercase">Optimal</p>
                </div>
                <div class="w-12 h-12 bg-sahara-dark text-sahara-accent rounded-2xl flex items-center justify-center">
                    <i data-lucide="cpu" class="w-6 h-6"></i>
                </div>
            </div>
        </div>
    </header>

    <section class="grid grid-cols-1 md:grid-cols-4 gap-6 px-2">
        <div class="bg-sahara-dark rounded-[3rem] p-8 text-white relative overflow-hidden group">
            <p class="text-[9px] font-black uppercase tracking-widest text-sahara-accent mb-2">Total Mitra Faskes</p>
            <h3 class="text-5xl font-black italic tracking-tighter">148</h3>
            <p class="text-[8px] font-bold text-white/40 mt-4 uppercase">Tersebar di 24 Provinsi</p>
            <i data-lucide="building-2" class="absolute -right-6 -bottom-6 w-24 h-24 text-white/5 rotate-12 transition-transform group-hover:rotate-0"></i>
        </div>

        <div class="bg-white border border-sahara-light/30 rounded-[3rem] p-8 shadow-sm group">
            <p class="text-[9px] font-black uppercase tracking-widest text-gray-400 mb-2">Populasi Pengguna</p>
            <h3 class="text-5xl font-black italic tracking-tighter text-sahara-dark">24.8k</h3>
            <p class="text-[8px] font-bold text-sahara-accent mt-4 uppercase">+12% Pertumbuhan Bulan Ini</p>
        </div>

        <div class="bg-sahara-accent rounded-[3rem] p-8 text-white shadow-xl shadow-sahara-accent/20">
            <p class="text-[9px] font-black uppercase tracking-widest text-white/60 mb-2">Prevalensi Stunting</p>
            <h3 class="text-5xl font-black italic tracking-tighter text-sahara-dark leading-none">12.4%</h3>
            <div class="mt-4 flex items-center gap-2">
                <i data-lucide="trending-down" class="w-3 h-3 text-sahara-dark"></i>
                <p class="text-[8px] font-black uppercase text-sahara-dark italic">Menurun dari 14.1%</p>
            </div>
        </div>

        <div class="bg-white border border-sahara-light/30 rounded-[3rem] p-8 shadow-sm">
            <p class="text-[9px] font-black uppercase tracking-widest text-gray-400 mb-2">Laporan Sanitasi</p>
            <h3 class="text-5xl font-black italic tracking-tighter text-sahara-dark">3.2k</h3>
            <p class="text-[8px] font-bold text-red-500 mt-4 uppercase">18 Butuh Validasi Pusat</p>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 px-2">

        <div class="lg:col-span-7 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark">Audit Trail System</h3>
                <button class="text-[9px] font-black uppercase text-sahara-accent tracking-[0.2em] border-b-2 border-sahara-accent pb-1">Full System Logs</button>
            </div>

            <div class="bg-white rounded-[3.5rem] border border-sahara-light/30 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-sahara-light/10 bg-sahara-light/5 flex items-center gap-4">
                    <div class="w-3 h-3 rounded-full bg-red-500 animate-pulse"></div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-sahara-dark">Live Activity Monitor</span>
                </div>
                <div class="divide-y divide-sahara-light/10">
                    @foreach([
                        ['user' => 'Admin Puskesmas Sahara', 'action' => 'Melakukan restok Vaksin DPT', 'time' => '02:14 PM', 'status' => 'success'],
                        ['user' => 'Super Admin (You)', 'action' => 'Verifikasi Laporan Sanitasi Wilayah Barat', 'time' => '01:55 PM', 'status' => 'security'],
                        ['user' => 'System Engine', 'action' => 'Backup database bulanan selesai', 'time' => '12:00 PM', 'status' => 'system'],
                        ['user' => 'Nakes Arjuna', 'action' => 'Gagal login (Salah Password 3x)', 'time' => '11:20 AM', 'status' => 'warning']
                    ] as $log)
                    <div class="px-8 py-6 flex items-center justify-between hover:bg-sahara-light/5 transition-colors">
                        <div class="flex items-center gap-5">
                            <div class="w-2 h-10 {{ $log['status'] == 'warning' ? 'bg-red-500' : ($log['status'] == 'security' ? 'bg-sahara-accent' : 'bg-sahara-dark') }} rounded-full"></div>
                            <div>
                                <h5 class="text-[11px] font-black uppercase text-sahara-dark leading-none mb-1">{{ $log['user'] }}</h5>
                                <p class="text-xs font-bold text-gray-500 tracking-tighter italic">{{ $log['action'] }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-black text-sahara-light tracking-widest">{{ $log['time'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-8">
            <div class="space-y-6">
                <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark">Quick Otoritas</h3>

                <button class="w-full bg-sahara-dark p-8 rounded-[3rem] text-white flex items-center justify-between group shadow-2xl relative overflow-hidden transition-all hover:translate-y-[-4px]">
                    <div class="relative z-10 text-left">
                        <p class="text-[9px] font-black uppercase tracking-widest text-sahara-accent mb-2">Otoritas Pengguna</p>
                        <h4 class="text-2xl font-black uppercase italic tracking-tighter leading-none">Manajemen<br>Akses Akun</h4>
                    </div>
                    <div class="w-16 h-16 bg-white/10 rounded-3xl flex items-center justify-center group-hover:bg-sahara-accent transition-all duration-500">
                        <i data-lucide="shield-check" class="w-8 h-8 text-white"></i>
                    </div>
                    <i data-lucide="key" class="absolute -left-4 -bottom-4 w-24 h-24 text-white/5 -rotate-12"></i>
                </button>

                <button class="w-full bg-white border border-sahara-light/30 p-8 rounded-[3rem] text-sahara-dark flex items-center justify-between group hover:border-sahara-dark transition-all">
                    <div class="text-left">
                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-400 mb-2">E-Learning CMS</p>
                        <h4 class="text-2xl font-black uppercase italic tracking-tighter leading-none">Kelola Artikel<br>& Edukasi</h4>
                    </div>
                    <div class="w-16 h-16 bg-sahara-light/20 rounded-3xl flex items-center justify-center group-hover:bg-sahara-dark group-hover:text-white transition-all">
                        <i data-lucide="book-open" class="w-8 h-8"></i>
                    </div>
                </button>
            </div>

            <div class="bg-red-500/10 border-2 border-red-500/20 rounded-[3rem] p-8">
                <div class="flex items-center gap-4 mb-4">
                    <i data-lucide="alert-circle" class="w-6 h-6 text-red-600"></i>
                    <h5 class="text-xs font-black uppercase tracking-widest text-red-600">Urgent System Alert</h5>
                </div>
                <p class="text-[11px] font-bold text-sahara-dark leading-relaxed uppercase italic">
                    Terdapat percobaan akses ilegal terdeteksi pada Node Surabaya-02. Firewall telah melakukan pemblokiran IP otomatis.
                </p>
                <button class="mt-4 text-[9px] font-black uppercase text-red-600 border-b border-red-600">Investigasi Sekarang</button>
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
