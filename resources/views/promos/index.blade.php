<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Promo</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <div class="flex justify-end mb-3">
                        <a href="{{ route('promos.create') }}" class="text-sm text-white bg-kebabta-600 px-3 py-1 rounded">Tambah</a>
                    </div>

                    <div class="space-y-2">
                        @foreach($promos as $promo)
                            <div class="p-3 bg-gray-50 rounded shadow-sm flex justify-between items-center">
                                <div>
                                    <div class="font-medium">{{ $promo->nama }}</div>
                                    <div class="text-sm text-gray-500">{{ $promo->jenis }} • {{ $promo->nilai }}</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('promos.edit', $promo) }}" class="text-sm text-kebabta-600">Edit</a>
                                    <form action="{{ route('promos.destroy', $promo) }}" method="POST" onsubmit="return confirm('Yakin?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm text-red-600">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">{{ $promos->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>