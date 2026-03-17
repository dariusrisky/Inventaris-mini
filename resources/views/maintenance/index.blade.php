<x-app-layout>

<div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold text-gray-800">
                Riwayat Perawatan
            </h2>

            <a href="{{ route('maintenance.create') }}"
            class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Tambah Perawatan
            </a>

        </div>


        <div class="bg-white shadow rounded-lg overflow-hidden">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Asset
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Periperal
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Deskripsi Perawatan
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Tanggal
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Kondisi
                        </th>

                    </tr>
                </thead>


                <tbody class="bg-white divide-y divide-gray-200">

                    @forelse($perawatan as $item)

                    <tr>

                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $item->asset->loc_komp ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $item->periperal->nama_perp ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $item->perawatan }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $item->created_at->format('d M Y') }}
                        </td>

                        <td>

                            @if($item->periperal)
    
                                @if($item->periperal->kondisi_baik)
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded text-sm">
                                        Baik
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded text-sm">
                                        Rusak
                                    </span>
                                @endif
    
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-10 text-gray-500">
                            Belum ada data perawatan
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- Pagination -->
        <div class="mt-6">
            {{ $perawatan->links() }}
        </div>


    </div>
</div>

</x-app-layout>