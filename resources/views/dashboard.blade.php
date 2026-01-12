<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-2">Selamat datang, {{ auth()->user()->name }} 👋</h3>
                <div class="mb-4 text-sm text-gray-500" id="dashboard-datetime">
                    <span id="date-time">{{ now()->format('d-m-Y H:i:s') }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @if(auth()->user()->isCashier() || auth()->user()->isOwner())
                        <a href="{{ route('cashier.index') }}" class="block bg-gradient-to-r from-kebabta-400 to-kebabta-600 text-white rounded-lg p-4 shadow hover:shadow-lg transition relative z-20 pointer-events-auto" role="button" aria-label="Buka Kasir">
                            <div class="flex items-center gap-4">
                                <div class="text-3xl">🧾</div>
                                <div>
                                    <div class="font-semibold">Kasir</div>
                                    <div class="text-sm opacity-90">Buka tampilan kasir untuk melayani transaksi</div>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('reports.index') }}" class="block bg-gradient-to-r from-kebabta-400 to-kebabta-600 text-white rounded-lg p-4 shadow hover:shadow-lg transition relative z-20 pointer-events-auto" role="button" aria-label="Lihat Laporan">
                            <div class="flex items-center gap-4">
                                <div class="text-3xl">📊</div>
                                <div>
                                    <div class="font-semibold">Laporan</div>
                                    <div class="text-sm opacity-90">Lihat ringkasan penjualan harian/mingguan/bulanan</div>
                                </div>
                            </div>
                        </a>
                    @endif

                    @if(auth()->user()->isOwner())
                        <a href="{{ route('menus.index') }}" class="block bg-white border rounded-lg p-4 shadow hover:shadow-lg transition relative z-20 pointer-events-auto" role="button" aria-label="Kelola Menu">
                            <div class="flex items-center gap-4">
                                <div class="text-3xl">🍽️</div>
                                <div>
                                    <div class="font-semibold">Menu</div>
                                    <div class="text-sm text-gray-600">Kelola daftar menu dan harga</div>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('promos.index') }}" class="block bg-white border rounded-lg p-4 shadow hover:shadow-lg transition relative z-20 pointer-events-auto" role="button" aria-label="Kelola Promo">
                            <div class="flex items-center gap-4">
                                <div class="text-3xl">🏷️</div>
                                <div>
                                    <div class="font-semibold">Promo</div>
                                    <div class="text-sm text-gray-600">Buat dan kelola promosi</div>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('users.index') }}" class="block bg-white border rounded-lg p-4 shadow hover:shadow-lg transition relative z-20 pointer-events-auto" role="button" aria-label="Kelola Pengguna">
                            <div class="flex items-center gap-4">
                                <div class="text-3xl">👥</div>
                                <div>
                                    <div class="font-semibold">Pengguna</div>
                                    <div class="text-sm text-gray-600">Kelola akun pemilik/petugas</div>
                                </div>
                            </div>
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <script>
        (function(){
            const el = document.getElementById('date-time');
            if (!el) return;

            let t = new Date("{{ now()->toIso8601String() }}");

            function pad(n){ return n.toString().padStart(2, '0'); }
            function format(dt){
                return [pad(dt.getDate()), pad(dt.getMonth()+1), dt.getFullYear()].join('-') + ' ' + [pad(dt.getHours()), pad(dt.getMinutes()), pad(dt.getSeconds())].join(':');
            }

            el.textContent = format(t);
            setInterval(function(){ t.setSeconds(t.getSeconds() + 1); el.textContent = format(t); }, 1000);
        })();
    </script>
</x-app-layout>
