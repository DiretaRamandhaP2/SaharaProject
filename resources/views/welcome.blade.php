<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sahara Health | Premium Healthcare Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sahara: {
                            dark: '#5D2E17',
                            primary: '#8B4513',
                            accent: '#CD853F',
                            light: '#E5D2B8',
                        }
                    }
                }
            }
        }
    </script>

    <style type="text/css">
        .bg-pattern {
            background-color: #fdfbf7;
            background-image: radial-gradient(circle at 2px 2px, #e5d2b8 1px, transparent 0);
            background-size: 40px 40px;
        }

        .glass-nav {
            background: rgba(253, 251, 247, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .text-gradient {
            background: linear-gradient(to right, #5D2E17, #CD853F);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Konsistensi Outline dari halaman dashboard */
        .font-outline-text {
            -webkit-text-stroke: 2px #5D2E17;
            text-stroke: 2px #5D2E17;
            -webkit-text-fill-color: transparent;
        }

        .blob-animate {
            animation: blobby 20s infinite alternate;
        }

        @keyframes blobby {
            0% {
                border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
                transform: scale(1);
            }

            100% {
                border-radius: 70% 30% 30% 70% / 70% 70% 30% 30%;
                transform: scale(1.1);
            }
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-pattern font-sans text-sahara-dark selection:bg-sahara-accent selection:text-white"
    x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">

    <nav class="fixed w-full z-50 transition-all duration-500 py-4"
        :class="scrolled ? 'glass-nav border-b border-sahara-light/30 py-3 shadow-sm' : 'bg-transparent py-6'">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex justify-between items-center">
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="relative">
                    <div
                        class="absolute inset-0 bg-sahara-accent blur-md opacity-0 group-hover:opacity-40 transition-opacity">
                    </div>
                    <div
                        class="relative w-11 h-11 bg-sahara-primary rounded-2xl flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform">
                        <div class="w-8 h-8 flex items-center justify-center text-white">
                            <i data-lucide="leaf" class="w-6 h-6"></i>
                        </div>
                    </div>
                </div>
                <span class="text-2xl font-black tracking-tighter uppercase italic">Sahara<span
                        class="text-sahara-accent">.</span></span>
            </div>

            <div
                class="hidden md:flex items-center gap-10 font-black text-[10px] uppercase tracking-[0.2em] text-sahara-primary/80">
                <a href="#" class="hover:text-sahara-accent transition-colors relative group">
                    Layanan
                    <span
                        class="absolute -bottom-1 left-0 w-0 h-0.5 bg-sahara-accent transition-all group-hover:w-full"></span>
                </a>
                <a href="#" class="hover:text-sahara-accent transition-colors relative group">
                    Spesialis
                    <span
                        class="absolute -bottom-1 left-0 w-0 h-0.5 bg-sahara-accent transition-all group-hover:w-full"></span>
                </a>
                <a href="{{ route('login') }}"
                    class="relative inline-flex items-center justify-center px-8 py-4 overflow-hidden font-black text-white bg-sahara-dark rounded-full shadow-2xl group transition-all">
                    <span
                        class="absolute w-0 h-0 transition-all duration-500 ease-out bg-sahara-accent rounded-full group-hover:w-56 group-hover:h-56"></span>
                    <span class="relative">Masuk Portal</span>
                </a>
            </div>
        </div>
    </nav>

    <header class="relative pt-40 pb-20 lg:pt-56 lg:pb-32 overflow-hidden">
        <div class="absolute top-20 right-[-5%] w-[600px] h-[600px] bg-sahara-light/40 blur-[100px] blob-animate -z-10">
        </div>
        <div
            class="absolute bottom-0 left-[-10%] w-[400px] h-[400px] bg-sahara-accent/10 blur-[80px] blob-animate -z-10">
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
            <div class="text-center md:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 mb-8 text-[9px] font-black tracking-[0.3em] text-sahara-primary uppercase bg-white/60 border border-sahara-light/50 backdrop-blur-md rounded-full"
                    data-aos="fade-down">
                    <span class="flex h-2 w-2 relative">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sahara-accent opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-sahara-accent"></span>
                    </span>
                    Future of Healthcare
                </div>

                <h1 class="text-6xl lg:text-[100px] font-black leading-[0.85] mb-10 tracking-tighter"
                    data-aos="fade-right">
                    Kesehatan<br><span class="font-outline-text">Tanpa </span><span
                        class="italic font-light text-sahara-accent">Batas.</span>
                </h1>

                <p class="text-lg text-gray-500 font-medium leading-relaxed mb-12 max-w-xl mx-auto md:mx-0"
                    data-aos="fade-right" data-aos-delay="200">
                    Nikmati kemudahan akses medis premium dengan teknologi AI yang dipersonalisasi khusus untuk gaya
                    hidup Anda di Sahara Health.
                </p>

                <div class="flex flex-wrap justify-center md:justify-start gap-6" data-aos="fade-up"
                    data-aos-delay="400">
                    <button
                        class="px-12 py-6 bg-sahara-dark text-white font-black uppercase text-[10px] tracking-widest rounded-[2rem] shadow-2xl hover:bg-sahara-accent transition-all transform hover:-translate-y-2 active:scale-95">
                        Daftar Pasien Baru
                    </button>
                    <button
                        class="flex items-center gap-4 px-8 py-6 text-sahara-dark font-black uppercase text-[10px] tracking-widest group transition-all">
                        <span
                            class="w-14 h-14 rounded-full border-2 border-sahara-light flex items-center justify-center group-hover:bg-sahara-dark group-hover:text-white transition-all">
                            <i data-lucide="play" class="w-5 h-5 fill-current"></i>
                        </span>
                        Tonton Story
                    </button>
                </div>
            </div>
        </div>

        <div class="hidden lg:block absolute top-1/2 right-12 transform -translate-y-1/2 w-80 h-[450px] bg-white rounded-[3rem] shadow-2xl border border-sahara-light/30 p-8 rotate-3 hover:rotate-0 transition-all duration-700 overflow-hidden group"
            data-aos="zoom-in">
            <div
                class="h-full border-2 border-dashed border-sahara-light/50 rounded-[2rem] p-6 flex flex-col justify-end relative">
                <div class="absolute top-0 left-0 w-full h-40 bg-gradient-to-b from-sahara-light/20 to-transparent">
                </div>
                <div
                    class="w-12 h-12 bg-sahara-accent/20 rounded-2xl flex items-center justify-center text-sahara-accent mb-6">
                    <i data-lucide="quote" class="w-6 h-6"></i>
                </div>
                <h4 class="text-2xl font-black mb-2 leading-tight uppercase italic">Prioritas Anda</h4>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest leading-relaxed">"Sahara
                    memberikan sentuhan personal yang tidak ditemukan di tempat lain."</p>
                <div class="mt-8 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-sahara-dark overflow-hidden">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Amanda" alt="Amanda">
                    </div>
                    <div>
                        <p class="font-black text-[9px] uppercase">Amanda Rizky</p>
                        <p class="text-[8px] text-sahara-accent font-black uppercase tracking-tighter">VIP Member</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-24 bg-white/30 backdrop-blur-sm border-y border-sahara-light/20">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12">
                <div class="text-center group" data-aos="fade-up">
                    <div
                        class="text-5xl font-black text-sahara-dark mb-2 tracking-tighter group-hover:text-sahara-accent transition-colors">
                        15K+</div>
                    <div class="h-1 w-6 bg-sahara-accent mx-auto mb-4"></div>
                    <p class="text-[9px] font-black uppercase tracking-[0.3em] text-sahara-primary/40">Pasien Terlayani
                    </p>
                </div>
                <div class="text-center group" data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="text-5xl font-black text-sahara-dark mb-2 tracking-tighter group-hover:text-sahara-accent transition-colors">
                        98%</div>
                    <div class="h-1 w-6 bg-sahara-accent mx-auto mb-4"></div>
                    <p class="text-[9px] font-black uppercase tracking-[0.3em] text-sahara-primary/40">Kepuasan User</p>
                </div>
                <div class="text-center group" data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="text-5xl font-black text-sahara-dark mb-2 tracking-tighter group-hover:text-sahara-accent transition-colors">
                        200+</div>
                    <div class="h-1 w-6 bg-sahara-accent mx-auto mb-4"></div>
                    <p class="text-[9px] font-black uppercase tracking-[0.3em] text-sahara-primary/40">Dokter Spesialis
                    </p>
                </div>
                <div class="text-center group" data-aos="fade-up" data-aos-delay="300">
                    <div
                        class="text-5xl font-black text-sahara-dark mb-2 tracking-tighter group-hover:text-sahara-accent transition-colors">
                        12</div>
                    <div class="h-1 w-6 bg-sahara-accent mx-auto mb-4"></div>
                    <p class="text-[9px] font-black uppercase tracking-[0.3em] text-sahara-primary/40">Penghargaan</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-32 bg-sahara-dark text-white rounded-t-[5rem]">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="text-center mb-24" data-aos="fade-up">
                <h2 class="text-5xl lg:text-7xl font-black tracking-tighter mb-6 uppercase italic">Inovasi <span
                        class="text-sahara-accent">Terdepan.</span></h2>
                <p class="text-sahara-light/40 font-black max-w-xl mx-auto uppercase tracking-[0.3em] text-[9px]">
                    Layanan unggulan yang dirancang untuk masa depan</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="group relative p-12 rounded-[3.5rem] bg-white/5 border border-white/10 hover:bg-white/10 transition-all duration-500 overflow-hidden"
                    data-aos="fade-up">
                    <div
                        class="mb-10 w-20 h-20 bg-sahara-accent text-white rounded-[1.5rem] flex items-center justify-center transform group-hover:scale-110 group-hover:rotate-6 transition-all">
                        <i data-lucide="scan-eye" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-3xl font-black mb-6 uppercase italic">AI Diagnostics</h3>
                    <p class="text-sahara-light/50 font-medium text-sm leading-relaxed mb-8">Analisis kesehatan akurat
                        menggunakan algoritma cerdas yang mendeteksi gejala secara dini.</p>
                    <a href="#"
                        class="inline-flex items-center gap-3 text-sahara-accent font-black uppercase text-[10px] tracking-widest group-hover:translate-x-2 transition-transform">
                        Pelajari <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="group relative p-12 rounded-[3.5rem] bg-sahara-accent text-sahara-dark transition-all duration-500 transform md:-translate-y-12 shadow-2xl shadow-sahara-accent/20"
                    data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="mb-10 w-20 h-20 bg-sahara-dark text-white rounded-[1.5rem] flex items-center justify-center transform group-hover:scale-110 transition-all">
                        <i data-lucide="zap" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-3xl font-black mb-6 uppercase italic">Fast Track</h3>
                    <p class="text-sahara-dark/70 font-medium text-sm leading-relaxed mb-8">Tanpa antrean panjang.
                        Hubungkan diri Anda langsung dengan tenaga medis spesialis pilihan.</p>
                    <a href="#"
                        class="inline-flex items-center gap-3 text-sahara-dark font-black uppercase text-[10px] tracking-widest">
                        Selengkapnya <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="group relative p-12 rounded-[3.5rem] bg-white/5 border border-white/10 hover:bg-white/10 transition-all duration-500 overflow-hidden"
                    data-aos="fade-up" data-aos-delay="400">
                    <div
                        class="mb-10 w-20 h-20 bg-sahara-primary text-white rounded-[1.5rem] flex items-center justify-center transform group-hover:scale-110 group-hover:rotate-6 transition-all">
                        <i data-lucide="home" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-3xl font-black mb-6 uppercase italic">Home Care</h3>
                    <p class="text-sahara-light/50 font-medium text-sm leading-relaxed mb-8">Layanan medis profesional
                        yang datang langsung ke rumah Anda untuk kenyamanan maksimal keluarga.</p>
                    <a href="#"
                        class="inline-flex items-center gap-3 text-sahara-accent font-black uppercase text-[10px] tracking-widest group-hover:translate-x-2 transition-transform">
                        Cek Lokasi <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-sahara-dark py-20 text-sahara-light/40 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 text-center">
            <h3 class="text-white text-3xl font-black mb-8 italic uppercase tracking-[0.2em]">Sahara Health<span
                    class="text-sahara-accent">.</span></h3>
            <div class="flex justify-center gap-10 mb-12 text-[10px] font-black uppercase tracking-widest">
                <a href="#" class="hover:text-sahara-accent transition-colors">Instagram</a>
                <a href="#" class="hover:text-sahara-accent transition-colors">Twitter</a>
                <a href="#" class="hover:text-sahara-accent transition-colors">LinkedIn</a>
            </div>
            <p class="text-[8px] uppercase tracking-[0.5em] mb-4">&copy; 2026 Sahara Health. Crafted for Excellence.
            </p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-quart'
        });

        // Initialize Lucide Icons
        lucide.createIcons();
    </script>
</body>

</html>
