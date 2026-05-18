<x-default-layout title="Majors" section_title="Majors List">
    @if (session('success'))
        <div class="bg-green-50 border-green-500 text-green-500 px-3 py-2 mb-4">{{ session('success') }}</div>
    @endif

    @can('store-major')
        <div class="flex mb-4">
            <a href="{{ route('majors.create') }}" class="bg-green-50 text-green-500 border border-green-500 px-3 py-2 flex items-center gap-2">
                <i class="ph ph-plus"></i> Add Major
            </a>
        </div>
    @endcan

    <table class="min-w-full bg-white shadow">
        <thead>
            <tr class="border-b border-zinc-200 text-sm">
                <th class="py-3 px-6 text-left">#</th>
                <th class="py-3 px-6 text-left">Code</th>
                <th class="py-3 px-6 text-left">Major Name</th>
                <th class="py-3 px-6 text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($majors as $major)
                <tr class="border-b border-zinc-200 hover:bg-zinc-50">
                    <td class="py-3 px-6">{{ $loop->iteration }}</td>
                    <td class="py-3 px-6 font-mono">{{ $major->code }}</td>
                    <td class="py-3 px-6">{{ $major->name }}</td>
                    <td class="py-3 px-6 flex justify-center gap-2 items-center">
                        <a href="{{ route('majors.show', $major->id) }}" class="text-blue-500 border border-blue-500 p-2"><i class="ph ph-eye"></i></a>

                        @can('edit-major')
                            <a href="{{ route('majors.edit', $major->id) }}" class="text-yellow-500 border border-yellow-500 p-2"><i class="ph ph-note-pencil"></i></a>
                        @endcan

                        @can('destroy-major')
                            <form action="{{ route('majors.destroy', $major->id) }}" method="POST" onsubmit="return confirm('Delete this major?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 border border-red-500 p-2"><i class="ph ph-trash"></i></button>
                            </form>
                        @endcan

                        <form action="{{ route('majors.insights', $major->id) }}" method="POST" class="flex items-center gap-1">
                            @csrf
                            <button class="text-indigo-600 border border-indigo-500 p-2" title="Analisis AI (Gemini)">
                                <i class="ph ph-sparkle"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-4 text-center text-zinc-500">No majors found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-default-layout>