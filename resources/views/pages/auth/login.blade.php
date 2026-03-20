<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} | Auth</title>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --color-sahara-dark: #5D2E17;
            --color-sahara-primary: #8B4513;
            --color-sahara-accent: #CD853F;
            --color-sahara-light: #E5D2B8;
        }

        .bg-pattern {
            background-color: #fdfbf7;
            background-image: radial-gradient(#e5d2b8 0.5px, transparent 0.5px);
            background-size: 24px 24px;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-pattern min-h-screen flex items-center justify-center p-4 md:p-8" x-data="{
    tab: 'login',
    // State untuk Login
    loginData: { email: '', password: '' },
    // State untuk Register
    regData: {
        nama: '',
        email: '',
        nik: '',
        pass: '',
        confirmPass: '',
        alamat: ''
    },
    // Helper Validasi
    isValidEmail(email) {
        return /^\S+@\S+\.\S+$/.test(email);
    },
    get nikError() {
        return this.regData.nik && this.regData.nik.length !== 16;
    },
    get passMismatch() {
        return this.regData.confirmPass && this.regData.pass !== this.regData.confirmPass;
    },
    get isLoginValid() {
        return this.isValidEmail(this.loginData.email) && this.loginData.password.length >= 8;
    },
    get isRegisterValid() {
        return this.regData.nama && this.isValidEmail(this.regData.email) &&
            this.regData.nik.length === 16 && this.regData.pass.length >= 8 &&
            !this.passMismatch && this.regData.alamat;
    }
}">

    <div
        class="max-w-6xl w-full bg-white rounded-[2.5rem] shadow-[0_50px_100px_-20px_rgba(93,46,23,0.15)] overflow-hidden flex flex-col md:flex-row border border-sahara-light/30 min-h-[700px]">

        <div
            class="md:w-5/12 bg-sahara-primary p-10 text-white flex flex-col justify-center items-center text-center relative overflow-hidden">
            <div class="relative z-10">
                <div
                    class="w-32 h-32 mb-6 bg-white mx-auto rounded-3xl flex items-center justify-center overflow-hidden border-4 border-sahara-light shadow-xl">
                    <img src="{{ asset('images/logo/logo-sahara.png') }}" alt="Logo"
                        class="w-full h-full object-cover">
                </div>
                <h1 class="text-4xl font-black mb-2 uppercase tracking-tighter">Sahara Health</h1>
                <p class="text-sahara-light italic opacity-80"
                    x-text="tab === 'login' ? 'Masuk ke portal kesehatan Anda' : 'Daftar untuk layanan medis terpadu'">
                </p>
            </div>
        </div>

        <div class="md:w-7/12 p-8 lg:p-20 bg-white flex flex-col justify-center relative">

            <div x-show="tab === 'login'" x-transition:enter="transition duration-500 transform"
                x-transition:enter-start="opacity-0 translate-x-12">
                <div class="mb-10 text-center md:text-left">
                    <h2 class="text-4xl font-black text-sahara-dark mb-2">Selamat Datang</h2>
                    <p class="text-gray-400 font-medium">Silakan masuk untuk melanjutkan.</p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="group">
                        <label class="block text-sm font-bold text-sahara-primary mb-2">Email</label>
                        <input type="email" name="email" x-model="loginData.email" required
                            :class="loginData.email && !isValidEmail(loginData.email) ? 'border-red-300 bg-red-50' :
                                'border-gray-100 bg-gray-50'"
                            class="w-full pl-5 pr-4 py-4 border-2 rounded-2xl focus:bg-white focus:border-sahara-accent focus:outline-none transition-all"
                            placeholder="nama@email.com">
                    </div>

                    <div class="group">
                        <label class="block text-sm font-bold text-sahara-primary mb-2">Kata Sandi</label>
                        <input type="password" name="password" x-model="loginData.password" required
                            class="w-full pl-5 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl focus:bg-white focus:border-sahara-accent focus:outline-none transition-all"
                            placeholder="••••••••">
                    </div>

                    <button type="submit" :disabled="!isLoginValid"
                        :class="!isLoginValid ? 'opacity-50 cursor-not-allowed grayscale' :
                            'hover:shadow-sahara-primary/40 hover:-translate-y-1'"
                        class="w-full bg-sahara-primary text-white font-black py-5 rounded-2xl shadow-xl transition-all duration-300 transform">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="mt-8 text-center text-gray-500">
                    Belum punya akun? <button @click="tab = 'register'"
                        class="text-sahara-primary font-bold border-b-2 border-sahara-primary/20 hover:border-sahara-accent">Buat
                        Akun Baru</button>
                </div>
            </div>

            <div x-show="tab === 'register'" x-cloak x-transition:enter="transition duration-500 transform"
                x-transition:enter-start="opacity-0 -translate-x-12" class="max-w-xl mx-auto w-full">
                <div class="mb-8">
                    <h2 class="text-3xl font-black text-sahara-dark mb-2">Registrasi Pasien</h2>
                    <p class="text-gray-400 text-sm font-medium">Pastikan data sesuai dengan kartu identitas (KTP).</p>
                </div>

                <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="group">
                            <label class="block text-xs font-bold text-sahara-primary mb-1 uppercase">Nama
                                Lengkap</label>
                            <input type="text" name="nama_lengkap" x-model="regData.nama" required
                                class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-100 rounded-xl focus:border-sahara-accent focus:outline-none transition-all">
                        </div>
                        <div class="group">
                            <label class="block text-xs font-bold text-sahara-primary mb-1 uppercase">Email</label>
                            <input type="email" name="email" x-model="regData.email" required
                                :class="regData.email && !isValidEmail(regData.email) ? 'border-red-300 bg-red-50' :
                                    'border-gray-100'"
                                class="w-full px-4 py-3 border-2 bg-gray-50 rounded-xl focus:border-sahara-accent focus:outline-none transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="group">
                            <label class="block text-xs font-bold text-sahara-primary mb-1 uppercase">NIK (16
                                Digit)</label>
                            <input type="number" name="nomor_ktp" x-model="regData.nik" required
                                :class="nikError ? 'border-red-300 bg-red-50' : 'border-gray-100'"
                                class="w-full px-4 py-3 border-2 bg-gray-50 rounded-xl focus:border-sahara-accent focus:outline-none transition-all">
                            <p x-show="nikError" class="text-[10px] text-red-500 mt-1">* Harus 16 digit</p>
                        </div>
                        <div class="group">
                            <label class="block text-xs font-bold text-sahara-primary mb-1 uppercase">Tgl Lahir</label>
                            <input type="date" name="tanggal_lahir" required
                                class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-100 rounded-xl focus:border-sahara-accent focus:outline-none transition-all text-gray-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="group">
                            <label class="block text-xs font-bold text-sahara-primary mb-1 uppercase">Kata Sandi</label>
                            <input type="password" name="password" x-model="regData.pass" required
                                class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-100 rounded-xl focus:border-sahara-accent focus:outline-none transition-all">
                        </div>
                        <div class="group">
                            <label class="block text-xs font-bold text-sahara-primary mb-1 uppercase">Konfirmasi</label>
                            <input type="password" x-model="regData.confirmPass" required
                                :class="passMismatch ? 'border-red-300 bg-red-50' : 'border-gray-100'"
                                class="w-full px-4 py-3 border-2 bg-gray-50 rounded-xl focus:border-sahara-accent focus:outline-none transition-all">
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-xs font-bold text-sahara-primary mb-1 uppercase">Alamat
                            Domisili</label>
                        <textarea name="alamat" rows="2" x-model="regData.alamat" required
                            class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-100 rounded-xl focus:border-sahara-accent focus:outline-none transition-all"></textarea>
                    </div>

                    <input type="hidden" name="role_id" value="2">

                    <button type="submit" :disabled="!isRegisterValid"
                        :class="!isRegisterValid ? 'opacity-50 cursor-not-allowed grayscale' :
                            'hover:shadow-sahara-accent/40 hover:-translate-y-1'"
                        class="w-full bg-sahara-accent text-white font-black py-4 rounded-xl shadow-lg transition-all duration-300 transform">
                        Daftar Akun Sekarang
                    </button>
                </form>

                <div class="mt-6 text-center text-gray-500 text-sm">
                    Sudah punya akun? <button @click="tab = 'login'"
                        class="text-sahara-primary font-bold border-b-2 border-sahara-primary/20 hover:border-sahara-accent">Masuk
                        di sini</button>
                </div>
            </div>

        </div>
    </div>
</body>

</html>
