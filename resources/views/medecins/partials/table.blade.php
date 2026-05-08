<table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-6 py-3 text-left">Photo</th>
            <th class="px-6 py-3 text-left">Nom complet</th>
            <th class="px-6 py-3 text-left">Spécialité</th>
            <th class="px-6 py-3 text-left">Téléphone</th>
            <th class="px-6 py-3 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($medecins as $medecin)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">
                @if($medecin->photo)
                    <img src="{{ Storage::url($medecin->photo) }}" class="w-10 h-10 rounded-full object-cover">
                @else
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-user-md text-blue-600"></i>
                    </div>
                @endif
            </td>
            <td class="px-6 py-4 font-medium">Dr. {{ $medecin->first_name }} {{ $medecin->last_name }}</td>
            <td class="px-6 py-4">{{ $medecin->specialty }}</td>
            <td class="px-6 py-4">{{ $medecin->phone }}</td>
            <td class="px-6 py-4 space-x-2">
                <a href="{{ route('medecins.show', $medecin) }}" class="text-blue-600"><i class="fas fa-eye"></i></a>
                <a href="{{ route('medecins.edit', $medecin) }}" class="text-green-600"><i class="fas fa-edit"></i></a>
                <form action="{{ route('medecins.destroy', $medecin) }}" method="POST" class="inline" onsubmit="return confirm('Confirmer la suppression ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600"><i class="fas fa-trash"></i></button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center py-4">Aucun médecin trouvé</td></tr>
        @endforelse
    </tbody>
</table>
<div class="px-6 py-4">{{ $medecins->links() }}</div>
