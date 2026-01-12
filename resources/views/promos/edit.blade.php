<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Promo</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <form action="{{ route('promos.update', $promo) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm">Nama</label>
                            <input name="nama" value="{{ old('nama', $promo->nama) }}" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm">Jenis</label>
                            <select name="jenis" class="w-full border rounded p-2">
                                <option value="nominal" {{ $promo->jenis === 'nominal' ? 'selected' : '' }}>Nominal</option>
                                <option value="persentase" {{ $promo->jenis === 'persentase' ? 'selected' : '' }}>Persentase</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Nilai</label>
                            <input type="number" name="nilai" step="0.01" value="{{ old('nilai', $promo->nilai) }}" class="w-full border rounded p-2" required>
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