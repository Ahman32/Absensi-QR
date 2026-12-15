<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-transparent bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-500 bg-clip-text">
                Dashboard ✨
            </h2>
            <p class="mt-1 text-sm text-gray-500">Selamat datang, {{ auth()->user()->name }}!</p>
        </div>
    </x-slot>

    <div class="glass-card p-8 text-center sm:p-12">
        <div class="mx-auto mb-5 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-fuchsia-600 text-3xl shadow-lg shadow-indigo-500/30">🎉</div>
        <h3 class="text-xl font-extrabold text-gray-900">Kamu berhasil login!</h3>
        <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">
            Sistem Absensi QR siap digunakan. Daftarkan peran yang benar agar halamanmu tampil sesuai.
        </p>
        <a href="{{ route('logout') }}" class="btn-gradient mt-6"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Keluar
        </a>
        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
    </div>
</x-app-layout>