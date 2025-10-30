<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    Selamat datang, <b>{{ $user->nama }}</b>!<br>
                    Username: <b>{{ $user->username }}</b><br>
                    Role: <b>{{ $user->role->nama_role ?? '-' }}</b><br>
                    <br>
                    <b>Menu Navigasi:</b><br>
                    <ul>
                        @if($user->role->nama_role === 'ADMIN')
                            <li><a href="#">Manajemen User</a></li>
                            <li><a href="{{ route('masterdata.index') }}">Master Data</a></li>
                            <li><a href="{{ route('keuangan.index') }}">Keuangan</a></li>
                            <li><a href="{{ route('keamanan.index') }}">Keamanan</a></li>
                            <li><a href="{{ route('audit.index') }}">Audit</a></li>
                            <li><a href="{{ route('syncdata.index') }}">Sync Data</a></li>
                        @elseif($user->role->nama_role === 'SEKRETARIS')
                            <li><a href="{{ route('masterdata.index') }}">Master Data</a></li>
                        @elseif($user->role->nama_role === 'BENDAHARA')
                            <li><a href="{{ route('keuangan.index') }}">Keuangan</a></li>
                        @elseif($user->role->nama_role === 'KEAMANAN')
                            <li><a href="{{ route('keamanan.index') }}">Keamanan</a></li>
                        @elseif($user->role->nama_role === 'PENGASUH')
                            <li><a href="{{ route('monitoringsantri.index') }}">Monitoring Santri</a></li>
                        @endif
                    </ul>
                    <br>
                    Anda berhasil login ke sistem.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
