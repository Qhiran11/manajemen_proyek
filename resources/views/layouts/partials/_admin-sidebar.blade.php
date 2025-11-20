<div class="fixed left-0 top-0 w-64 h-full bg-gray-800 text-white p-4 z-50 sidebar-menu transition-transform">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center pb-4 border-b border-b-gray-700">
        <span class="text-lg font-bold">Admin Klinik</span>
    </a>

    <ul class="mt-4">
        <li class="mb-1 group">
            <x-nav-link :href="route('admin.dashboard')" ...>
                {{ __('Dashboard') }}
            </x-nav-link>
        </li>
        
        <li class="mb-1 group">
            <span class="text-gray-400 text-sm font-bold">Master Data</span>
        </li>
        <li class="mb-1 group">
            <x-nav-link :href="route('admin.poli.index')" :active="request()->routeIs('admin.poli.*')">
                {{ __('Kelola Poli') }}
            </x-nav-link>
        </li>
        <li class="mb-1 group">
            <x-nav-link :href="route('admin.dokter.index')" :active="request()->routeIs('admin.dokter.*')">
                {{ __('Kelola Dokter') }}
            </x-nav-link>
        </li>
        <li class="mb-1 group">
            <x-nav-link :href="route('admin.jadwal.index')" :active="request()->routeIs('admin.jadwal.*')">
                {{ __('Kelola Jadwal') }}
            </x-nav-link>
        </li>
        
        <li class="mb-1 group mt-4">
            <span class="text-gray-400 text-sm font-bold">Manajemen Akun</span>
        </li>
        <li class="mb-1 group">
            <x-nav-link :href="route('admin.user.index')" :active="request()->routeIs('admin.user.*')">
                {{ __('Kelola Akun') }}
            </x-nav-link>
        </li>

    </ul>
</div>