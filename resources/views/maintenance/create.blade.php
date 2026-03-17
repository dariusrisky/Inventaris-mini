<x-app-layout>

<div class="py-10">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-gray-800">
            Tambah Maintenance
            </h2>

            <a href="{{ route('pengguna.detail', $asset->id) }}"
            class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
            Kembali
            </a>

        </div>


        <div class="bg-white shadow rounded-lg p-6">

            <form method="POST" action="{{ route('maintenance.store') }}">
            @csrf

                <input type="hidden" name="pengguna_asset_id" value="{{ $asset->id }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                        Asset
                        </label>

                        <p class="mt-2 font-semibold text-gray-800">
                        {{ $asset->loc_komp }} ({{ $asset->code }})
                        </p>
                    </div>


                    <div>
                    <label class="block text-sm font-medium text-gray-700">
                    Periperal
                    </label>

                    <select name="periperal_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">

                    <option value="">Tidak ada periperal</option>

                    @foreach($periperals as $p)

                    <option value="{{ $p->id }}">
                    {{ $p->nama_perp }}
                    </option>

                    @endforeach

                    </select>
                    </div>


                    <div>
                    <label class="block text-sm font-medium text-gray-700">
                    Kondisi Setelah Perawatan
                    </label>

                    <select name="kondisi" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">

                    <option value="1">Baik</option>
                    <option value="0">Rusak</option>

                    </select>
                    </div>


                    <div class="md:col-span-2">

                    <label class="block text-sm font-medium text-gray-700">
                    Deskripsi Maintenance
                    </label>

                    <textarea
                    required
                    name="perawatan"
                    rows="4"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                    placeholder="Contoh: Membersihkan debu, mengganti kabel, memperbaiki mouse..."></textarea>

                    </div>

                </div>


                <div class="mt-6">

                    <button
                    type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">

                    Simpan Maintenance

                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

</x-app-layout>
