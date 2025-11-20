<div class="fixed left-0 top-0 w-64 h-full bg-gray-800 text-white p-4 z-50 sidebar-menu transition-transform">
    <a href="{{ route('dokter.dashboard') }}" class="flex items-center pb-4 border-b border-b-gray-700">
        <span class="text-lg font-bold">Dokter Panel</span>
    </a>

    <ul class="mt-4">
        <li class="mb-1 group">
            <x-nav-link :href="route('dokter.dashboard')" ...>
                {{ __('Antrian Hari Ini') }}
            </x-nav-link>
        </li>
        
        <li class="mb-1 group">
            <x-nav-link href="#" :active="false">
                {{ __('Kelola Jadwal Saya') }}
            </x-nav-link>
        </li>
    </ul>
</div>