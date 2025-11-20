<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Anda login sebagai **Admin**. Anda memiliki hak akses penuh untuk mengelola data master sistem.
                    </p>

                    <div class="mt-6 border-t border-gray-200 pt-6">
                        <h4 class="text-md font-semibold">Tugas Cepat:</h4>
                        <ul class="mt-4 space-y-3">
                            <li>
                                <a href="{{ route('admin.poli.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                    → Kelola Data Poliklinik
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.dokter.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                    → Kelola Data Dokter
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.user.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                    → Kelola Akun Pengguna
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
