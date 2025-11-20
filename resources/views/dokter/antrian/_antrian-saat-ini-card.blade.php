<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
    <div class="p-6 text-gray-900">
        <h3 class="text-lg font-semibold border-b border-gray-200 pb-3">Antrian Saat Ini</h3>
        
        @if($antrianDiproses)
            <div class="mt-4">
                <div class="flex justify-between items-center">
                    <div>
                        <span class="text-sm text-gray-500">Nomor Antrian</span>
                        <p class="text-4xl font-bold text-indigo-600">{{ $antrianDiproses->nomor_antrian }}</p>
                    </div>
                    <div>
                        <form action="{{ route('dokter.antrian.selesai', $antrianDiproses->id) }}" method="POST" class="inline-block">
                            @csrf
                            <x-primary-button class="bg-green-600 hover:bg-green-500 focus:bg-green-700 focus:ring-green-300">
                                {{ __('Selesai') }}
                            </x-primary-button>
                        </form>
                        
                        <form action="{{ route('dokter.antrian.lewati', $antrianDiproses->id) }}" method="POST" class="inline-block ml-2">
                            @csrf
                            <x-secondary-button type="submit" onclick="return confirm('Anda yakin ingin melewati antrian ini?')">
                                {{ __('Lewati') }}
                            </x-secondary-button>
                        </form>
                    </div>
                </div>
                
                <div class="mt-4 border-t pt-4">
                    <p class="text-sm text-gray-500">Nama Pasien</p>
                    <p class="text-lg font-medium">{{ $antrianDiproses->pendaftaran->pasien->name }}</p>
                    
                    <p class="text-sm text-gray-500 mt-2">Keluhan</p>
                    <p class="text-lg font-medium">{{ $antrianDiproses->pendaftaran->keluhan ?? '-' }}</p>
                </div>
            </div>
        @else
            <p class="mt-4 text-gray-500">Tidak ada antrian yang sedang diproses. Silakan panggil antrian berikutnya.</p>
        @endif
    </div>
</div>