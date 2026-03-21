<x-app-layout>

<div class="py-8">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div   div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-xl font-bold mb-6">
            Edit Periperal
            </h2>

            <form method="POST" action="{{ route('periperal.update', $periperal->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                Asset / Lokasi
                </label>

                <select name="pengguna_asset_id" class="w-full border rounded p-2">
                @foreach($assets as $asset)
                <option value="{{ $asset->id }}" @if($asset->id == $periperal->pengguna_asset_id) selected @endif>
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
                        <option value="{{ $cat->id }}" @if($cat->id == $periperal->jenis_cat) selected @endif>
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
                    value="{{ $periperal->nama_perp }}"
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
                    value="{{ $periperal->deskripsi }}"
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kondisi
                </label>

                    <select name="kondisi_baik" class="w-full border rounded p-2">
                        <option value="1" @if($periperal->kondisi_baik == 1) selected @endif>Baik</option>
                        <option value="0" @if($periperal->kondisi_baik == 0) selected @endif>Rusak</option>
                    </select>
                </div>


                <div class="flex gap-3">

                    <button
                    type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                    >
                    Update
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