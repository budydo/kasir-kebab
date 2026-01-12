<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Struk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <div class="text-center font-semibold">{{ config('app.name') }}</div>
                    <div class="text-sm text-gray-600">Tanggal: {{ $transaction->created_at->format('d M Y H:i') }}</div>

                    <div class="mt-3">
                        @foreach($transaction->items as $it)
                            <div class="flex justify-between text-sm py-1 border-b">
                                <div>{{ $it->menu->nama_menu }} x {{ $it->jumlah }}</div>
                                <div>Rp {{ number_format($it->subtotal,0,',','.') }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3 text-sm">
                        <div class="flex justify-between py-1"><div>Subtotal</div><div>Rp {{ number_format($transaction->subtotal,0,',','.') }}</div></div>
                        <div class="flex justify-between py-1"><div>Diskon</div><div>- Rp {{ number_format($transaction->diskon,0,',','.') }}</div></div>
                        <div class="flex justify-between py-1"><div>Pajak (11%)</div><div>Rp {{ number_format($transaction->pajak,0,',','.') }}</div></div>
                        <div class="flex justify-between font-semibold py-1"><div>Total Akhir</div><div>Rp {{ number_format($transaction->total,0,',','.') }}</div></div>
                    </div>

                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('invoices.pdf', $transaction) }}" target="_blank" class="flex-1 bg-gray-800 text-white text-center py-2 rounded">Unduh PDF</a>
                        <button onclick="window.print()" class="flex-1 bg-kebabta-600 text-white py-2 rounded">Cetak</button>
                        <a href="{{ route('cashier.index') }}" class="flex-1 text-center border rounded py-2">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>