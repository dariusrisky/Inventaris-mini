<x-app-layout>

<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div   div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-xl font-bold mb-6">
            Tambah Periperal
            </h2>

            <form method="POST" action="{{ route('periperal.store') }}">
                @csrf

                <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                Asset / Lokasi
                </label>

                <select name="pengguna_asset_id" class="w-full border rounded p-2">
                @foreach($assets as $asset)
                <option value="{{ $asset->id }}">
                {{ $asset->loc_komp }}
                </option>
                @endforeach
                </select>
                </div>


                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kategori
                    </label>

                    <select name="jenis_cat" class="w-full border rounded p-2">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->nama_cat }}
                        </option>
                        @endforeach
                    </select>
                </div>


                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Periperal
                    </label>

                    <input
                    type="text"
                    name="nama_perp"
                    class="w-full border rounded p-2"
                    placeholder="Contoh: Mouse Wireless Logitech"
                    >
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                    Deskripsi
                    </label>

                    <input
                    type="text"
                    name="deskripsi"
                    class="w-full h-40 border rounded p-2"
                    placeholder="Contoh: Mouse Wireless Logitech"
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kondisi
                </label>

                    <select name="kondisi_baik" class="w-full border rounded p-2">
                        <option value="1">Baik</option>
                        <option value="0">Rusak</option>
                    </select>
                </div>


                <div class="flex gap-3">

                    <button
                    type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                    >
                    Simpan
                    </button>

                    <a
                    href="{{ route('periperal.index') }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600"
                    >
                    Batal
                    </a>

                </div>

            </form>

        </div>
    </div>
</div>

</x-app-layout>
