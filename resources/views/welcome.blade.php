<x-guest-layout>
    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <!-- Hero -->
            <div class="text-center">
                <span class="glass-chip mx-auto mb-5 bg-indigo-100/80 text-indigo-700 text-sm">
                    🎯 Sistem Absensi Sekolah Modern
                </span>
                <h1 class="text-4xl font-extrabold tracking-tight text-transparent sm:text-6xl bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-500 bg-clip-text">
                    Absensi Online
                </h1>
                <p class="mx-auto mt-5 max-w-2xl text-lg text-gray-600">
                    Sistem absensi sekolah berbasis <strong>QR Code</strong> dengan
                    <strong>notifikasi WhatsApp</strong> yang terkirim ke orang tua.
                    <span class="font-semibold text-indigo-600">Cepat, aman, &amp; rapi!</span>
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('login') }}" class="btn-gradient px-7 py-3 text-base">
                        🚀 Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-white/80 bg-white/70 px-7 py-3 text-base font-semibold text-gray-700 shadow-lg shadow-indigo-500/10 backdrop-blur transition hover:bg-white">
                            Daftar Gratis
                        </a>
                    @endif
                </div>
            </div>

            <!-- Fitur -->
            <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div class="glass-card p-6 text-center transition hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/10">
                    <div class="mx-auto mb-4 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-2xl shadow-lg shadow-indigo-500/30">🔐</div>
                    <h3 class="text-lg font-bold text-gray-900">3 Peran Pengguna</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Admin/Guru membuat sesi, Siswa melakukan scan, dan Orang Tua memantau kehadiran.
                    </p>
                </div>
                <div class="glass-card p-6 text-center transition hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-500/10">
                    <div class="mx-auto mb-4 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-600 text-2xl shadow-lg shadow-violet-500/30">📱</div>
                    <h3 class="text-lg font-bold text-gray-900">QR Code Dinamis</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Tiap sesi punya QR berlaku sementara yang otomatis kadaluwarsa demi keamanan.
                    </p>
                </div>
                <div class="glass-card p-6 text-center transition hover:-translate-y-1 hover:shadow-xl hover:shadow-fuchsia-500/10">
                    <div class="mx-auto mb-4 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-pink-600 text-2xl shadow-lg shadow-fuchsia-500/30">💬</div>
                    <h3 class="text-lg font-bold text-gray-900">Notifikasi WhatsApp</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Setiap absensi tercatat, tautan WhatsApp siap kirim dihasilkan untuk orang tua.
                    </p>
                </div>
            </div>

            <!-- Alur -->
            <div class="glass-card mt-12 p-8">
                <h3 class="mb-8 text-center text-xl font-extrabold text-gray-900">Cara Kerja 💡</h3>
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-3 text-center">
                    <div>
                        <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-indigo-600 to-violet-600 text-lg font-bold text-white shadow-lg shadow-indigo-500/30">1</div>
                        <p class="mt-4 font-bold text-gray-900">Guru buat sesi</p>
                        <p class="mt-1 text-sm text-gray-600">Pilih kelas &amp; mapel, sistem menampilkan QR sementara.</p>
                    </div>
                    <div>
                        <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-violet-600 to-fuchsia-600 text-lg font-bold text-white shadow-lg shadow-violet-500/30">2</div>
                        <p class="mt-4 font-bold text-gray-900">Siswa scan QR</p>
                        <p class="mt-1 text-sm text-gray-600">Siswa memindai dengan kamera HP untuk mencatat hadir.</p>
                    </div>
                    <div>
                        <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-fuchsia-600 to-pink-600 text-lg font-bold text-white shadow-lg shadow-fuchsia-500/30">3</div>
                        <p class="mt-4 font-bold text-gray-900">Orang tua dapat info</p>
                        <p class="mt-1 text-sm text-gray-600">Notifikasi WhatsApp siap kirim dibuat untuk tiap absensi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>