<x-guest-layout>

<div class="flex bg-white shadow-lg border border-gray-300 rounded">

    <div class="w-72 bg-indigo-500 text-white p-6 flex flex-col justify-between">

        <div>
            <h2 class="font-bold text-lg mb-4 leading-snug">
                Halaman login ke management asset
            </h2>

            <div class="bg-yellow-400 text-black text-center py-5 mb-4 font-bold">
                LOGO
            </div>

            <p class="text-sm leading-relaxed">
                Web ini dibuat untuk kebutuhan mendata barang milik kantor, gunakan ID yang sudah diberikan kepada anda.
            </p>
        </div>

        <p class="text-xs mt-6">
            * Laporkan bug ke IT
        </p>

    </div>

    <div class="w-96 p-8 flex items-center">

        <form method="POST" action="{{ route('login') }}" class="w-full">
            @csrf

            <div class="mb-4">
                <label class="block text-sm mb-1">Username</label>
                <input type="text" name="email" required autofocus
                    class="w-full border px-3 py-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block text-sm mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border px-3 py-2 rounded">
            </div>

            <div class="mt-4">
                <button type="submit"
                    class="px-4 py-2 bg-gray-200 border rounded hover:bg-gray-300">
                    Masuk
                </button>
            </div>

        </form>

    </div>

</div>

</x-guest-layout>