<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                Gestion des utilisateurs
            </h2>

            <a href="{{ route('admin.users.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                + Ajouter un utilisateur
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4">
                {{ session('error') }}
            </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">
                        Liste des utilisateurs
                    </h3>
                    <p class="text-gray-500 text-sm">
                        Gestion des comptes et des rôles de l'application.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-100 text-gray-700 uppercase">
                        <tr>
                            <th class="px-6 py-4">Nom</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Rôle</th>
                            <th class="px-6 py-4">Date de création</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($users as $user)
                        <tr class="border-b hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium">
                                {{ $user->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $user->email }}
                            </td>

                            <td class="px-6 py-4">
                                @forelse($user->roles as $role)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">
                                                {{ $role->name }}
                                            </span>
                                @empty
                                <span class="text-gray-400">
                                                Aucun rôle
                                            </span>
                                @endforelse
                            </td>

                            <td class="px-6 py-4">
                                {{ $user->created_at?->format('d/m/Y') }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-3">

                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                       class="text-blue-600 hover:underline">
                                        Modifier
                                    </a>

                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:underline">
                                            Supprimer
                                        </button>
                                    </form>
                                    @endif

                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-500">
                                Aucun utilisateur enregistré.
                            </td>
                        </tr>
                        @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="p-6">
                    {{ $users->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

</body>
</html>
