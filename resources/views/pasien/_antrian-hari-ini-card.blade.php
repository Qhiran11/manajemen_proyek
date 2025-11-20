<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
    <div class="p-6 text-gray-900">
         <h4 class="text-lg font-semibold text-gray-800">Antrian Anda Hari Ini ({{ \Carbon\Carbon::parse($antrianHariIni->tgl_antrian)->translatedFormat('d F Y') }})</h4>

         <div class="border-t border-gray-200 mt-4 pt-4">
            <dl class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nomor Antrian</dt>
                    <dd class="mt-1 text-4xl font-bold text-indigo-600">{{ $antrianHariIni->nomor_antrian }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1 text-2xl font-semibold uppercase 
                        @if($antrianHariIni->status == 'menunggu') text-yellow-600
                        @elseif($antrianHariIni->status == 'diproses') text-blue-600
                        @elseif($antrianHariIni->status == 'selesai') text-green-600
                        @else text-gray-600
                        @endif">
                        {{ $antrianHariIni->status }}
                    </dd>
                </div>
                 <div>
                    <dt class="text-sm font-medium text-gray-500">Antrian Saat Ini</dt>
                    <dd class="mt-1 text-2xl font-semibold text-gray-700">A-05</dd>
                </div>
            </dl>
         </div>

         <div class="border-t border-gray-200 mt-4 pt-4">
            <dl>
                <div class="py-2 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Dokter</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $antrianHariIni->pendaftaran->dokter->nama_lengkap }}</dd>
                </div>
                <div class="py-2 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Poli</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $antrianHariIni->pendaftaran->poli->nama_poli }}</dd>
                </div>
                <div class="py-2 sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Keluhan</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $antrianHariIni->pendaftaran->keluhan ?? '-' }}</dd>
                </div>
            </dl>
         </div>

    </div>
</div>