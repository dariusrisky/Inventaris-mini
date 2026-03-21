<footer class="bg-slate-900 text-slate-300 py-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 md:grid-cols-12 gap-10">
      
      {{-- Brand Col --}}
      <div class="md:col-span-5 space-y-4">
        <div class="flex items-center gap-2 text-white mb-6">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
              <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
          </svg>
          <span class="text-2xl font-bold tracking-tight">Merbabu<span class="text-slate-400">Inv</span></span>
        </div>
        <p class="text-slate-400 leading-relaxed max-w-sm">
          Sistem manajemen inventaris internal Toko Buku Merbabu. Dibangun untuk mempermudah operasional dan akurasi data stok toko.
        </p>
      </div>

      {{-- Links Col 1 --}}
      <div class="md:col-span-3 space-y-4">
        <h3 class="text-white font-semibold mb-4">Tautan Cepat</h3>
        <ul class="space-y-3 text-sm">
          <li><a href="#" class="hover:text-blue-400 transition-colors">Dashboard Admin</a></li>
          <li><a href="#" class="hover:text-blue-400 transition-colors">Tambah Barang Baru</a></li>
          <li><a href="#" class="hover:text-blue-400 transition-colors">Laporan Bulanan</a></li>
          <li><a href="#" class="hover:text-blue-400 transition-colors">Pengaturan Sistem</a></li>
        </ul>
      </div>

      {{-- Links Col 2 / Contact --}}
      <div class="md:col-span-4 space-y-4">
        <h3 class="text-white font-semibold mb-4">Bantuan & Dukungan</h3>
        <ul class="space-y-4 text-sm">
          <li class="flex items-start gap-3">
            <!-- Icon MapPin -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
            </svg>
            <span>Jl. Pahlawan No. 123, Semarang, Jawa Tengah, Indonesia</span>
          </li>
          <li class="flex items-center gap-3">
            <!-- Icon Phone -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
            </svg>
            <span>(024) 123-4567</span>
          </li>
          <li class="flex items-center gap-3">
            <!-- Icon Mail -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            <span>it-support@merbabu.co.id</span>
          </li>
        </ul>
      </div>

    </div>
    
    <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-12 pt-8 border-t border-slate-800 text-sm text-slate-500 flex flex-col md:flex-row justify-between items-center gap-4">
      <p>&copy; {{ date('Y') }} Toko Buku Merbabu. Hak Cipta Dilindungi.</p>
      <div class="flex gap-4">
        <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
        <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
      </div>
    </div>
  </footer>
