<x-guest-layout>

    <!-- Container Utama: Dibuat responsif dan di tengah -->
    <div class="flex flex-col md:flex-row bg-white shadow-2xl rounded-2xl overflow-hidden max-w-4xl w-full mx-auto font-sans">

        <!-- Sisi Kiri: Informasi & Branding (Background Biru) -->
        <div class="md:w-5/12 bg-blue-600 text-white p-10 flex flex-col justify-between relative overflow-hidden">
            
            <!-- Ornamen Dekorasi Background -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
                <div class="absolute -top-16 -right-16 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-16 -left-16 w-48 h-48 bg-blue-400 opacity-20 rounded-full blur-2xl"></div>
            </div>

            <!-- Konten Kiri (Di atas dekorasi) -->
            <div class="relative z-10">
                <!-- Logo MerbabuInv -->
                <div class="flex items-center gap-2 text-white mb-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                    <span class="text-2xl font-bold tracking-tight">Merbabu<span class="text-blue-200">Inv</span></span>
                </div>

                <h2 class="font-bold text-3xl mb-4 leading-tight">
                    Manajemen <br/>Aset Internal
                </h2>

                <p class="text-blue-100 text-sm leading-relaxed mt-4">
                    Web ini dibuat untuk kebutuhan mendata barang milik kantor. Gunakan ID yang sudah diberikan kepada Anda oleh administrator.
                </p>
            </div>

            <div class="relative z-10 mt-12 md:mt-0">
                <div class="bg-blue-700/50 border border-blue-500 rounded-lg p-4 flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-xs text-blue-100 leading-relaxed">
                        Kendala login? <br/>
                        <span class="font-medium text-white">* Laporkan bug atau masalah akses ke tim IT Support.</span>
                    </p>
                </div>
            </div>

        </div>

        <!-- Sisi Kanan: Form Login -->
        <div class="md:w-7/12 p-10 lg:p-14 flex flex-col justify-center bg-white">

            <div class="mb-8">
                <h3 class="text-2xl font-bold text-slate-800">Selamat Datang Kembali</h3>
                <p class="text-slate-500 text-sm mt-2">Silakan masukkan kredensial Anda untuk melanjutkan.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="w-full space-y-5">
                @csrf

                <!-- Input Username -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Username / Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text" name="email" required autofocus
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            placeholder="Masukkan username anda">
                    </div>
                </div>

                <!-- Input Password -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" required
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            placeholder="••••••••">
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <button type="submit"
                        class="w-full flex justify-center items-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-md shadow-blue-200 transition-all">
                        Masuk ke Sistem
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </div>

            </form>

        </div>

    </div>

</x-guest-layout>