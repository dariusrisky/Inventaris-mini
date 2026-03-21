<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-8">
                <h2 class="font-bold text-2xl text-gray-800">
                    Daftar Periperal
                </h2>
                <a href="{{ route('periperal.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 transition ease-in-out duration-150">
                    + Tambah Periperal
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($periperals as $periperal)
                    <div class="bg-white overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 border border-gray-200 rounded-xl flex flex-col">
                        
                        <div class="p-6 flex-grow">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <p class="text-xs font-bold text-indigo-600 uppercase tracking-wider mb-1">
                                        {{ $periperal->penggunaAsset->loc_komp }}
                                    </p>
                                    <h3 class="text-xl font-bold text-gray-900 leading-tight">
                                        {{ $periperal->nama_perp }}
                                    </h3>
                                </div>
                            </div>
                            
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                                {{ $periperal->deskripsi ?? 'Tidak ada deskripsi tambahan untuk aset ini.' }}
                            </p>

                            <div class="flex flex-col space-y-2 border-t pt-4">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Category Periperal:</span>
                                    <span class="font-mono text-gray-700 font-bold">{{ $periperal->category->nama_cat }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Tanggal Input:</span>
                                    <span class="text-gray-700">{{ $periperal->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2">
                            <div class="bg-gray-50 px-2 py-4 flex border-t border-gray-100">
                                <a href="{{ route('periperal.show', $periperal->id) }}" class="flex-1 text-center py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition">
                                    Detail
                                </a>
                            </div>
                            <div class="bg-gray-50 px-2 py-4 flex border-t border-gray-100">
                                <a href="{{ route('periperal.edit', $periperal->id) }}" class="flex-1 text-center py-2 text-sm font-semibold text-white bg-blue-500 border border-gray-300 rounded-md hover:bg-blue-700 transition">
                                    Manage
                                </a>
                            </div>
                        </div>


                    </div>
                @empty
                     <div class="col-span-full py-12 bg-white rounded-xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center">
                        <svg class="h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <p class="text-gray-500 text-lg">Belum ada asset yang terdaftar.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-6">
                {{ $periperals->links() }}
            </div>
        </div>
    </div>
</x-app-layout>