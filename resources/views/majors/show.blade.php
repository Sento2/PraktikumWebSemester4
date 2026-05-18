<x-default-layout title="Major Detail" section_title="Major Detail">
    <div class="bg-white p-6 border border-zinc-300 shadow max-w-2xl flex flex-col gap-4">
        <div class="flex flex-col gap-2">
            <div class="text-sm text-zinc-500">Code</div>
            <div class="px-3 py-2 border border-zinc-300">{{ $major->code }}</div>
        </div>
        <div class="flex flex-col gap-2">
            <div class="text-sm text-zinc-500">Name</div>
            <div class="px-3 py-2 border border-zinc-300">{{ $major->name }}</div>
        </div>
        <div class="flex flex-col gap-2">
            <div class="text-sm text-zinc-500">Description</div>
            <div class="px-3 py-2 border border-zinc-300">{{ $major->description ?? '-' }}</div>
        </div>

        <div class="self-end flex gap-2">
            <form action="{{ route('majors.insights', $major->id) }}" method="POST" class="flex items-center gap-2">
                @csrf
                <button type="submit" class="bg-indigo-50 border border-indigo-500 text-indigo-600 px-3 py-2 flex items-center gap-2">
                    <i class="ph ph-sparkle block"></i>
                    <span>Analisis AI</span>
                </button>
            </form>

            <a href="{{ route('majors.index') }}" class="border border-slate-500 text-slate-500 px-3 py-2 cursor-pointer">
                <span>Back</span>
            </a>

            @can('edit-major')
                <a href="{{ route('majors.edit', $major->id) }}" class="bg-yellow-50 border border-yellow-500 text-yellow-500 px-3 py-2 cursor-pointer">
                    <span>Edit</span>
                </a>
            @endcan

            @can('destroy-major')
                <form action="{{ route('majors.destroy', $major->id) }}" method="POST" onsubmit="return confirm('Delete this major?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-50 border border-red-500 text-red-500 px-3 py-2">Delete</button>
                </form>
            @endcan
        </div>
    </div>
</x-default-layout>