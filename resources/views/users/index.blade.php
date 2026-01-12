<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Pengguna</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-2 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr>
                                <td class="px-6 py-3 text-sm text-gray-700">{{ $user->id }}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">{{ $user->name }}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">{{ $user->email }}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">{{ $user->role }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>