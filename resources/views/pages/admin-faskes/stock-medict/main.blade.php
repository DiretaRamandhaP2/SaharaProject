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
                        Inventory System
                    </div>
                    <span class="h-px w-8 bg-sahara-light/50"></span>
                    <p
                        class="text-[9px] font-black uppercase tracking-[0.4em] text-sahara-primary/30 underline decoration-sahara-accent">
                        Logistik Puskesmas Sahara</p>
                </div>
                <h1
                    class="text-5xl md:text-7xl font-black italic uppercase tracking-tighter text-sahara-dark leading-[0.85]">
                    STOK<br><span class="font-outline-text">LOGISTIK</span>
                </h1>
            </div>

            <div class="flex gap-4">
                <button
                    class="bg-sahara-dark text-white px-8 py-4 rounded-[2rem] font-black uppercase italic tracking-tighter flex items-center gap-3 hover:bg-sahara-accent transition-all shadow-xl active:scale-95">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    Tambah Item Baru
                </button>
            </div>
        </header>

        <section class="grid grid-cols-1 md:grid-cols-4 gap-6 px-2">
            <div class="bg-white border border-sahara-light/30 rounded-[2.5rem] p-8 shadow-sm">
                <p class="text-[9px] font-black uppercase tracking-widest text-gray-400 mb-2">Total SKU</p>
                <h3 class="text-4xl font-black italic text-sahara-dark">482</h3>
                <div class="mt-4 flex items-center gap-2 text-[10px] font-bold text-sahara-accent">
                    <i data-lucide="package" class="w-3 h-3"></i> Terdata
                </div>
            </div>

            <div class="bg-red-500 rounded-[2.5rem] p-8 text-white shadow-lg shadow-red-500/20">
                <p class="text-[9px] font-black uppercase tracking-widest text-white/60 mb-2">Stok Kritis</p>
                <h3 class="text-4xl font-black italic">12</h3>
                <div class="mt-4 flex items-center gap-2 text-[10px] font-bold text-white/90 uppercase italic">
                    Segera Order <i data-lucide="arrow-right" class="w-3 h-3"></i>
                </div>
            </div>

            <div class="bg-sahara-dark rounded-[2.5rem] p-8 text-white">
                <p class="text-[9px] font-black uppercase tracking-widest text-white/40 mb-2">Masuk (Hari Ini)</p>
                <h3 class="text-4xl font-black italic">240</h3>
                <p class="mt-4 text-[10px] font-bold text-sahara-accent uppercase tracking-widest">Unit Diterima</p>
            </div>

            <div class="bg-sahara-light/10 border border-sahara-light/30 rounded-[2.5rem] p-8">
                <p class="text-[9px] font-black uppercase tracking-widest text-sahara-dark/40 mb-2">Keluar (Hari Ini)</p>
                <h3 class="text-4xl font-black italic text-sahara-dark">85</h3>
                <p class="mt-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest">Unit Terpakai</p>
            </div>
        </section>

        <div class="bg-white rounded-[3.5rem] border border-sahara-light/30 shadow-sm overflow-hidden mx-2">
            <div class="p-8 border-b border-sahara-light/20 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="relative w-full md:w-96">
                    <i data-lucide="search"
                        class="absolute left-5 top-1/2 -translate-y-1/2 w-4 h-4 text-sahara-dark/30"></i>
                    <input type="text" placeholder="CARI NAMA OBAT / ALKES..."
                        class="w-full pl-14 pr-6 py-4 bg-sahara-light/10 border-none rounded-2xl text-[10px] font-black tracking-widest focus:ring-2 focus:ring-sahara-accent">
                </div>

                <div class="flex gap-3 overflow-x-auto w-full md:w-auto">
                    @foreach (['Semua', 'Obat', 'Vaksin', 'Alat Medis', 'BMHP'] as $cat)
                        <button
                            class="px-6 py-3 rounded-xl text-[9px] font-black uppercase tracking-widest whitespace-nowrap {{ $loop->first ? 'bg-sahara-dark text-white' : 'bg-sahara-light/10 text-sahara-dark' }}">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-sahara-light/5">
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Item
                                Medis</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">
                                Kategori</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Sisa
                                Stok</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">
                                Status</th>
                            <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-sahara-dark/50">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sahara-light/10">
                        @foreach ([['name' => 'Paracetamol 500mg', 'cat' => 'Obat Bebas', 'stock' => 120, 'unit' => 'Strip', 'status' => 'Aman'], ['name' => 'Vaksin Sinovac 0.5ml', 'cat' => 'Vaksin', 'stock' => 12, 'unit' => 'Vial', 'status' => 'Kritis'], ['name' => 'Masker Bedah 3-Ply', 'cat' => 'BMHP', 'stock' => 450, 'unit' => 'Pcs', 'status' => 'Aman'], ['name' => 'Amoxicillin 250mg', 'cat' => 'Obat Keras', 'stock' => 5, 'unit' => 'Box', 'status' => 'Kritis']] as $item)
                            <tr class="group hover:bg-sahara-light/5 transition-colors">
                                <td class="px-8 py-6">
                                    <p class="text-sm font-black text-sahara-dark uppercase italic tracking-tighter">
                                        {{ $item['name'] }}</p>
                                    <p class="text-[8px] font-bold text-gray-400 tracking-widest">SKU-{{ rand(1000, 9999) }}
                                    </p>
                                </td>
                                <td class="px-8 py-6">
                                    <span
                                        class="text-[10px] font-bold text-sahara-primary/60 uppercase tracking-widest">{{ $item['cat'] }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        <span
                                            class="text-lg font-black italic text-sahara-dark leading-none">{{ $item['stock'] }}</span>
                                        <span
                                            class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">{{ $item['unit'] }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    @if ($item['status'] == 'Kritis')
                                        <span
                                            class="px-4 py-1.5 bg-red-100 text-red-600 rounded-full text-[8px] font-black uppercase tracking-widest inline-flex items-center gap-2">
                                            <span class="w-1.5 h-1.5 bg-red-600 rounded-full animate-pulse"></span> Kritis
                                        </span>
                                    @else
                                        <span
                                            class="px-4 py-1.5 bg-green-100 text-green-600 rounded-full text-[8px] font-black uppercase tracking-widest">Aman</span>
                                    @endif
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex gap-2">
                                        <button
                                            class="w-9 h-9 bg-sahara-light/20 text-sahara-dark rounded-lg flex items-center justify-center hover:bg-sahara-dark hover:text-white transition-all shadow-sm">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </button>
                                        <button
                                            class="w-9 h-9 bg-sahara-accent text-white rounded-lg flex items-center justify-center hover:bg-sahara-dark transition-all shadow-sm">
                                            <i data-lucide="history" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-8 bg-sahara-light/5 flex justify-between items-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase">Menampilkan 4 dari 482 Items</p>
                <div class="flex gap-2">
                    <button class="p-2 border border-sahara-light/30 rounded-lg text-sahara-dark hover:bg-white"><i
                            data-lucide="chevron-left" class="w-4 h-4"></i></button>
                    <button class="p-2 border border-sahara-light/30 rounded-lg text-sahara-dark hover:bg-white"><i
                            data-lucide="chevron-right" class="w-4 h-4"></i></button>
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
