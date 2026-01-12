<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Menu</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <form action="{{ route('menus.update', $menu) }}" method="POST" class="space-y-3" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm">Nama</label>
                            <input name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm">Gambar saat ini</label>
                            <div class="w-20 h-20 bg-gray-100 rounded overflow-hidden">
                                <img src="{{ $menu->image_url }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm">Ganti gambar (opsional)</label>
                            <input type="file" name="image" accept="image/*" class="w-full border rounded p-2" />
                        </div>
                        <div>
                            <label class="block text-sm">Kategori</label>
                            <select name="kategori" class="w-full border rounded p-2">
                                <option value="makanan" {{ $menu->kategori === 'makanan' ? 'selected' : '' }}>Makanan</option>
                                <option value="minuman" {{ $menu->kategori === 'minuman' ? 'selected' : '' }}>Minuman</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Harga</label>
                            <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" class="w-full border rounded p-2" required>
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