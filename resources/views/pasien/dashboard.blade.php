<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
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

            @if($antrianHariIni)
                
                @include('pasien._antrian-hari-ini-card', ['antrianHariIni' => $antrianHariIni])
            
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-medium text-gray-900">Selamat Datang, {{ Auth::user()->name }}!</h3>
                        <p class="mt-2 text-sm text-gray-600 mb-4">
                            Silakan isi form di bawah ini untuk mendaftar kunjungan baru.
                        </p>

                        <form method="POST" action="{{ route('pasien.pendaftaran.store') }}">
                            @csrf
                            
                            <div class="mt-4">
                                <x-input-label for="poli_id" :value="__('Pilih Poliklinik')" />
                                <select name="poli_id" id="poli_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Poli --</option>
                                    @foreach($polis as $poli)
                                        <option value="{{ $poli->id }}" {{ old('poli_id') == $poli->id ? 'selected' : '' }}>
                                            {{ $poli->nama_poli }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="dokter_id" :value="__('Pilih Dokter')" />
                                <select name="dokter_id" id="dokter_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required disabled>
                                    <option value="">-- (Pilih Poli Terlebih Dahulu) --</option>
                                </select>
                                <x-input-error :messages="$errors->get('dokter_id')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="tgl_kunjungan" :value="__('Pilih Tanggal Kunjungan')" />
                                <x-text-input id="tgl_kunjungan" class="block mt-1 w-full" type="date" name="tgl_kunjungan" :value="old('tgl_kunjungan', date('Y-m-d'))" required />
                                <x-input-error :messages="$errors->get('tgl_kunjungan')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="keluhan" :value="__('Keluhan Singkat (Opsional)')" />
                                <textarea id="keluhan" name="keluhan" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('keluhan') }}</textarea>
                            </div>

                            <div id="info_jadwal" class="mt-4 p-3 bg-gray-50 rounded-md border border-gray-200" style="display: none;">
                                </div>

                            <div class="flex items-center justify-end mt-6">
                                <x-primary-button id="btn_submit_daftar" disabled>
                                    {{ __('Daftar & Dapatkan Antrian') }}
                                </x-primary-button>
                            </div>

                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const poliSelect = document.getElementById('poli_id');
            const dokterSelect = document.getElementById('dokter_id');
            const tglKunjunganInput = document.getElementById('tgl_kunjungan');
            const infoJadwal = document.getElementById('info_jadwal');
            const btnSubmit = document.getElementById('btn_submit_daftar');

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // --- FUNGSI UNTUK MENGAMBIL DOKTER ---
            function fetchDokter() {
                const poliId = poliSelect.value;
                dokterSelect.innerHTML = '<option value="">-- Memuat Dokter... --</option>';
                dokterSelect.disabled = true;
                infoJadwal.style.display = 'none';
                btnSubmit.disabled = true;

                if (!poliId) {
                    dokterSelect.innerHTML = '<option value="">-- (Pilih Poli Terlebih Dahulu) --</option>';
                    return;
                }

                fetch('{{ route("pasien.ajax.dokterByPoli") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ poli_id: poliId })
                })
                .then(response => response.json())
                .then(dokters => {
                    dokterSelect.innerHTML = '<option value="">-- Pilih Dokter --</option>';
                    if (dokters.length > 0) {
                        dokters.forEach(dokter => {
                            const option = document.createElement('option');
                            option.value = dokter.id;
                            option.textContent = `${dokter.nama_lengkap} (${dokter.spesialisasi})`;
                            dokterSelect.appendChild(option);
                        });
                        dokterSelect.disabled = false;
                    } else {
                        dokterSelect.innerHTML = '<option value="">-- (Tidak ada dokter di poli ini) --</option>';
                    }
                });
            }

            // --- FUNGSI UNTUK CEK JADWAL ---
            function fetchJadwal() {
                const dokterId = dokterSelect.value;
                const tglKunjungan = tglKunjunganInput.value;
                
                infoJadwal.style.display = 'none';
                btnSubmit.disabled = true;

                if (!dokterId || !tglKunjungan) return;

                fetch('{{ route("pasien.ajax.jadwalByDokter") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ dokter_id: dokterId, tgl_kunjungan: tglKunjungan })
                })
                .then(response => response.json())
                .then(jadwal => {
                    infoJadwal.style.display = 'block';
                    if (jadwal) {
                        infoJadwal.innerHTML = `Jadwal tersedia: ${jadwal.hari}, Pukul ${jadwal.jam_mulai.substring(0,5)} - ${jadwal.jam_selesai.substring(0,5)}`;
                        infoJadwal.className = 'mt-4 p-3 bg-green-50 text-green-700 rounded-md border border-green-200';
                        btnSubmit.disabled = false;
                    } else {
                        infoJadwal.innerHTML = 'Dokter tidak tersedia pada tanggal yang dipilih.';
                        infoJadwal.className = 'mt-4 p-3 bg-red-50 text-red-700 rounded-md border border-red-200';
                        btnSubmit.disabled = true;
                    }
                });
            }

            // --- EVENT LISTENERS ---
            poliSelect.addEventListener('change', fetchDokter);
            dokterSelect.addEventListener('change', fetchJadwal);
            tglKunjunganInput.addEventListener('change', fetchJadwal);

            // Jika ada data old() saat validasi gagal, panggil fetchDokter()
            if (poliSelect.value) {
                fetchDokter();
            }
        });
    </script>
    @endpush
</x-app-layout>