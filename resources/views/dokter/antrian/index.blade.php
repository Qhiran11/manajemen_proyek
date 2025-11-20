<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Antrian Pasien Hari Ini') }} ({{ \Carbon\Carbon::now()->translatedFormat('d F Y') }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h3 class="text-lg font-medium text-gray-900">Selamat Datang, Dr. {{ $dokter->nama_lengkap }}!</h3>
            <p class="mb-4 text-sm text-gray-600">Poli Anda: <span class="font-semibold">{{ $dokter->poli->nama_poli }}</span></p>

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @include('dokter.antrian._antrian-saat-ini-card', ['antrianDiproses' => $antrianDiproses])
            
            @include('dokter.antrian._antrian-berikutnya-list', ['antrianMenunggu' => $antrianMenunggu])

            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold">Antrian Selesai</h3>
                    <ul class="mt-4 divide-y divide-gray-200">
                        @forelse($antrianSelesai as $antrian)
                             <li class="py-3 flex justify-between items-center">
                                <div>
                                    <span class="font-bold text-gray-800">No: {{ $antrian->nomor_antrian }}</span>
                                    <span class="ml-4 text-gray-600">{{ $antrian->pendaftaran->pasien->name }}</span>
                                </div>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                    {{ $antrian->status }}
                                </span>
                             </li>
                        @empty
                            <li class="py-3 text-gray-500">Belum ada antrian yang selesai hari ini.</li>
                        @endforelse
                    </ul>
                    <div class="mt-4">
                        {{ $antrianSelesai->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>