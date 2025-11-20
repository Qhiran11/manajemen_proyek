<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Jadwal: ') }} {{ $jadwalDokter->dokter->nama_lengkap }} ({{ $jadwalDokter->hari }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded">
                            <strong class="font-bold">Oops! Ada yang salah:</strong>
                            <ul class="mt-2 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.jadwal.update', $jadwalDokter->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mt-4">
                            <x-input-label for="dokter_id" :value="__('Dokter')" />
                            <select name="dokter_id" id="dokter_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Dokter --</option>
                                @foreach ($dokters as $dokter)
                                    <option value="{{ $dokter->id }}" {{ old('dokter_id', $jadwalDokter->dokter_id) == $dokter->id ? 'selected' : '' }}>
                                        {{ $dokter->nama_lengkap }} ({{ $dokter->spesialisasi }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('dokter_id')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="hari" :value="__('Hari')" />
                            <select name="hari" id="hari" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach ($hari as $h)
                                    <option value="{{ $h }}" {{ old('hari', $jadwalDokter->hari) == $h ? 'selected' : '' }}>
                                        {{ $h }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('hari')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="jam_mulai" :value="__('Jam Mulai (Contoh: 09:00)')" />
                            <x-text-input id="jam_mulai" class="block mt-1 w-full" type="time" name="jam_mulai" :value="old('jam_mulai', $jadwalDokter->jam_mulai)" required />
                            <x-input-error :messages="$errors->get('jam_mulai')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="jam_selesai" :value="__('Jam Selesai (Contoh: 15:00)')" />
                            <x-text-input id="jam_selesai" class="block mt-1 w-full" type="time" name="jam_selesai" :value="old('jam_selesai', $jadwalDokter->jam_selesai)" required />
                            <x-input-error :messages="$errors->get('jam_selesai')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.jadwal.index') }}" class="text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-4">
                                Batal
                            </a>
                            <x-primary-button>
                                {{ __('Update') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>