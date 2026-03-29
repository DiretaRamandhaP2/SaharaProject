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
                    Nutrition Audit
                </div>
                <span class="h-px w-8 bg-sahara-light/50"></span>
                <p class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30 underline decoration-sahara-accent">Layanan Ibu & Anak Sahara</p>
            </div>
            <h1 class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-sahara-dark leading-[0.85]">
                VALIDASI<br><span class="font-outline-text">STATUS GIZI</span>
            </h1>
        </div>

        <div class="flex gap-4">
            <div class="bg-white p-6 rounded-[2.5rem] border border-sahara-light/30 shadow-sm flex items-center gap-6">
                <div class="text-right border-r border-sahara-light/50 pr-6">
                    <p class="text-[8px] font-black uppercase text-gray-400 tracking-widest mb-1">Butuh Validasi</p>
                    <p class="text-3xl font-black italic text-red-500">18</p>
                </div>
                <div class="w-12 h-12 bg-sahara-dark text-sahara-accent rounded-2xl flex items-center justify-center">
                    <i data-lucide="clipboard-check" class="w-6 h-6"></i>
                </div>
            </div>
        </div>
    </header>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-8 px-2">
        <div class="bg-sahara-dark rounded-[3.5rem] p-10 text-white relative overflow-hidden group shadow-2xl">
            <div class="relative z-10">
                <p class="text-[9px] font-black uppercase tracking-widest text-sahara-accent mb-4">Waspada Stunting</p>
                <h3 class="text-6xl font-black italic tracking-tighter leading-none mb-2 text-white">05</h3>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/40 italic">Balita di bawah standar Z-Score</p>
            </div>
            <i data-lucide="trending-down" class="absolute -right-10 -bottom-10 w-48 h-48 text-white/5 rotate-12"></i>
        </div>

        <div class="bg-white rounded-[3.5rem] p-10 border border-sahara-light/30 relative overflow-hidden group shadow-sm">
            <div class="relative z-10">
                <p class="text-[9px] font-black uppercase tracking-widest text-gray-400 mb-4">Target Imunisasi</p>
                <h3 class="text-6xl font-black italic tracking-tighter text-sahara-dark leading-none mb-2">92%</h3>
                <div class="w-full bg-sahara-light/20 h-2 rounded-full overflow-hidden mt-4">
                    <div class="bg-sahara-accent h-full w-[92%]"></div>
                </div>
            </div>
        </div>

        <div class="bg-sahara-accent rounded-[3.5rem] p-10 text-white relative overflow-hidden group shadow-2xl shadow-sahara-accent/20">
            <div class="relative z-10">
                <p class="text-[9px] font-black uppercase tracking-widest text-white/60 mb-4">Total Kunjungan Posyandu</p>
                <h3 class="text-6xl font-black italic tracking-tighter leading-none mb-2 text-sahara-dark">342</h3>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white italic">Bulan Maret 2026</p>
            </div>
            <i data-lucide="heart" class="absolute -right-8 -top-8 w-40 h-40 text-white/10 -rotate-12"></i>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-10 px-2">
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-3xl font-black italic uppercase tracking-tighter text-sahara-dark">Antrean Input Gizi</h3>
                <div class="flex gap-2">
                    <button class="px-5 py-2 bg-sahara-light/20 rounded-full text-[9px] font-black uppercase text-sahara-dark tracking-widest hover:bg-sahara-dark hover:text-white transition-all">Filter: Terbaru</button>
                    <button class="px-5 py-2 bg-sahara-light/20 rounded-full text-[9px] font-black uppercase text-sahara-dark tracking-widest hover:bg-sahara-dark hover:text-white transition-all text-red-500">Urgent</button>
                </div>
            </div>

            <div class="bg-white rounded-[3.5rem] border border-sahara-light/30 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-sahara-light/20 bg-sahara-light/5">
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Anak / Bayi</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Umur</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">BB/TB (Z-Score)</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Status Gizi</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sahara-light/10">
                            @foreach([
                                ['nama' => 'Aditya Pratama', 'umur' => '14 Bulan', 'bb' => '9.2 kg', 'tb' => '75 cm', 'status' => 'Gizi Baik', 'score' => 'bg-green-500'],
                                ['nama' => 'Kayla Az-Zahra', 'umur' => '24 Bulan', 'bb' => '8.1 kg', 'tb' => '72 cm', 'status' => 'Gizi Kurang', 'score' => 'bg-red-500'],
                                ['nama' => 'Rayyan Putra', 'umur' => '08 Bulan', 'bb' => '7.5 kg', 'tb' => '68 cm', 'status' => 'Gizi Baik', 'score' => 'bg-green-500'],
                                ['nama' => 'Nabila Syakira', 'umur' => '36 Bulan', 'bb' => '12.4 kg', 'tb' => '90 cm', 'status' => 'Risiko Gemuk', 'score' => 'bg-yellow-500']
                            ] as $index => $data)
                            <tr class="group hover:bg-sahara-light/5 transition-colors">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-sahara-light rounded-xl flex items-center justify-center text-sahara-dark text-[10px] font-black border border-sahara-light/30">
                                            A{{ $index + 1 }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-sahara-dark uppercase italic tracking-tighter">{{ $data['nama'] }}</p>
                                            <p class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em]">Orang Tua: Ibu {{ ['Indah', 'Rina', 'Santi', 'Maya'][$index] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-[10px] font-black text-sahara-dark/60 uppercase">{{ $data['umur'] }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-black text-sahara-dark">{{ $data['bb'] }} / {{ $data['tb'] }}</span>
                                        <span class="text-[8px] font-bold text-gray-400 uppercase">Input: 12 Mar 2026</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full {{ $data['score'] }}"></div>
                                        <span class="text-[9px] font-black uppercase tracking-widest {{ str_contains($data['status'], 'Kurang') ? 'text-red-500' : 'text-sahara-dark' }}">
                                            {{ $data['status'] }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex gap-2">
                                        <button class="px-4 py-2 bg-sahara-dark text-white rounded-xl text-[8px] font-black uppercase tracking-widest hover:bg-sahara-accent transition-all shadow-lg active:scale-95">
                                            Validasi
                                        </button>
                                        <button class="w-8 h-8 bg-sahara-light/20 text-sahara-dark rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all">
                                            <i data-lucide="x" class="w-4 h-4"></i>
                                        </button>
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

    <div class="px-2">
        <div class="bg-gradient-to-r from-red-500 to-orange-600 rounded-[2.5rem] p-8 text-white flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6 text-center md:text-left">
                <div class="w-16 h-16 bg-white/20 rounded-3xl flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-8 h-8 text-white animate-bounce"></i>
                </div>
                <div>
                    <h4 class="text-xl font-black uppercase italic tracking-tighter leading-none mb-1">Perhatian Tenaga Gizi</h4>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/70 italic">Ditemukan 2 kasus gizi buruk baru di Wilayah Sahara Barat. Butuh Tindakan Cepat.</p>
                </div>
            </div>
            <button class="px-10 py-4 bg-white text-red-600 rounded-[1.5rem] font-black uppercase italic text-xs tracking-tighter hover:scale-105 transition-transform shadow-xl">
                Buka Peta Wilayah
            </button>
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
