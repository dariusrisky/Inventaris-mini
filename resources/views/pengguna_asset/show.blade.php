<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Detail Asset
                </h2>

                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    Kembali
                </a>
            </div>


            <!-- INFO ASSET -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Asset</h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Code</p>
                        <p class="font-medium">{{ $asset->code }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Lokasi Komputer</p>
                        <p class="font-medium">{{ $asset->loc_komp }}</p>
                    </div>

                    <div class="col-span-2">
                        <p class="text-sm text-gray-500">Deskripsi</p>
                        <p class="font-medium">{{ $asset->deskripsi }}</p>
                    </div>
                </div>
            </div>


            <!-- PERIPERAL -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">

                <h3 class="text-lg font-semibold mb-4">
                    Daftar Periperal
                </h3>

                <table class="w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 border">Nama</th>
                            <th class="p-2 border">Kategori</th>
                            <th class="p-2 border">Kondisi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($asset->periperals as $periperal)
                        <tr>
                            <td class="p-2 border">
                                {{ $periperal->nama_perp }}
                            </td>

                            <td class="p-2 border">
                                {{ $periperal->category->nama_cat ?? '-' }}
                            </td>

                            <td class="p-2 border">
                                @if($periperal->kondisi_baik)
                                    <span class="text-green-600 font-semibold">
                                        Baik
                                    </span>
                                @else
                                    <span class="text-red-600 font-semibold">
                                        Rusak
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center p-4 text-gray-500">
                                Tidak ada periperal
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>


            <div class="bg-white shadow rounded-lg p-6">

                <div class="flex justify-between mb-4">
                    <h3 class="text-lg font-semibold ">
                        Riwayat Perawatan
                    </h3>
                    <a href="{{ route('maintenance.create', $asset->id) }}"
                    class="px-4 py-2 bg-indigo-600 text-white rounded">
                    Tambah Maintenance
                    </a>
                </div>

                <ul class="space-y-3">

                    @forelse($asset->perawatans as $perawatan)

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
                        Tidak ada riwayat perawatan
                    </li>
                    @endforelse

                </ul>

            </div>

        </div>
    </div>
</x-app-layout>