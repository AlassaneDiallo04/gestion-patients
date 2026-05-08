<table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Photo</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom complet</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Téléphone</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Âge</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        @forelse($patients as $patient)
        <tr class="hover:bg-gray-50 transition duration-200">
            <td class="px-6 py-4">
                @if($patient->photo)
                    <img src="{{ Storage::url($patient->photo) }}" alt="Photo" class="w-10 h-10 rounded-full object-cover">
                @else
                    <div class="w-10 h-10 rounded-full bg-medical-100 flex items-center justify-center">
                        <i class="fas fa-user text-medical-500"></i>
                    </div>
                @endif
            </td>
            <td class="px-6 py-4 font-medium">{{ $patient->full_name }}</td>
            <td class="px-6 py-4">{{ $patient->user->email }}</td>
            <td class="px-6 py-4">{{ $patient->phone }}</td>
            <td class="px-6 py-4">{{ $patient->age }} ans</td>
            <td class="px-6 py-4 space-x-2">
                <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('patients.edit', $patient) }}" class="text-green-600 hover:text-green-800">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Confirmer la suppression ?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Aucun patient trouvé</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="px-6 py-4">
    {{ $patients->links() }}
</div>
