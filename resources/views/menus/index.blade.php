<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Menu</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <div class="flex justify-end mb-3">
                        <a href="{{ route('menus.create') }}" class="text-sm text-white bg-kebabta-600 px-3 py-1 rounded">Tambah</a>
                    </div>

                    <div class="space-y-2">
                        @foreach($menus as $menu)
                            <div class="p-3 bg-gray-50 rounded shadow-sm flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <div class="w-16 h-16 bg-gray-100 rounded overflow-hidden flex-shrink-0">
                                            <img src="{{ $menu->image_url }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ $menu->nama_menu }}</div>
                                        <div class="text-sm text-gray-500">{{ $menu->kategori }} • Rp {{ number_format($menu->harga,0,',','.') }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('menus.edit', $menu) }}" class="text-sm text-kebabta-600">Edit</a>
                                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Yakin?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm text-red-600">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">{{ $menus->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>