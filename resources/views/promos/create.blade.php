<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Promo</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <form action="{{ route('promos.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-sm">Nama</label>
                            <input name="nama" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm">Jenis</label>
                            <select name="jenis" class="w-full border rounded p-2">
                                <option value="nominal">Potongan Nominal</option>
                                <option value="persentase">Potongan Persentase</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Nilai</label>
                            <input type="number" name="nilai" step="0.01" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm">Mulai</label>
                            <input type="date" name="mulai" class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block text-sm">Selesai</label>
                            <input type="date" name="selesai" class="w-full border rounded p-2">
                        </div>
                        <div class="flex justify-end">
                            <button class="bg-kebabta-600 text-white px-4 py-2 rounded">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>