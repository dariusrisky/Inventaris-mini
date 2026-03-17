<x-app-layout>

<div class="py-8">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-gray-800">
            Detail Periperal
            </h2>

            <a href="{{ route('periperal.index') }}"
            class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
            Kembali
            </a>

        </div>

        <div class="bg-white shadow rounded-lg p-6 mb-6">

            <h3 class="text-lg font-semibold mb-4">
            Informasi Periperal
            </h3>

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <p class="text-sm text-gray-500">Nama Periperal</p>
                    <p class="font-medium">{{ $periperal->nama_perp }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kategori</p>
                    <p class="font-medium">{{ $periperal->category->nama_cat }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Lokasi Asset</p>
                    <p class="font-medium">{{ $periperal->penggunaAsset->loc_komp }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kondisi</p>

                    @if($periperal->kondisi_baik)
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded text-sm">
                    Baik
                    </span>
                    @else
                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded text-sm">
                    Rusak
                    </span>
                    @endif

                </div>

            </div>

        </div>


        <!-- Riwayat Perawatan -->
        <div class="bg-white shadow rounded-lg p-6">

            <h3 class="text-lg font-semibold mb-4">
            Riwayat Perawatan
            </h3>

            <ul class="space-y-3">

            @forelse($periperal->perawatans as $perawatan)

            <li class="border p-3 rounded">

            <p class="font-medium">
            {{ $perawatan->perawatan }}
            </p>

            <p class="text-sm text-gray-500">
            {{ $perawatan->created_at->format('d M Y') }}
            </p>

            </li>

            @empty

            <li class="text-gray-500">
            Belum ada riwayat perawatan
            </li>

            @endforelse

            </ul>

        </div>

    </div>
</div>

</x-app-layout>
