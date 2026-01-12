<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Menu</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <form action="{{ route('menus.store') }}" method="POST" class="space-y-3" enctype="multipart/form-data">
                        @csrf
                        <div>
                            <label class="block text-sm">Nama</label>
                            <input name="nama_menu" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm">Gambar (opsional)</label>
                            <input type="file" name="image" accept="image/*" class="w-full border rounded p-2" />
                        </div>
                        <div>
                            <label class="block text-sm">Kategori</label>
                            <select name="kategori" class="w-full border rounded p-2">
                                <option value="makanan">Makanan</option>
                                <option value="minuman">Minuman</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Harga</label>
                            <input type="number" name="harga" class="w-full border rounded p-2" required>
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