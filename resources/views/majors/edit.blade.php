<x-default-layout title="Edit Major" section_title="Edit Major">
    <form action="{{ route('majors.update', $major->id) }}" method="POST" class="bg-white p-6 border border-zinc-300 shadow max-w-lg">
        @csrf
        @method('PUT')
        <div class="mb-4 flex flex-col gap-2">
            <label>Major Code</label>
            <input type="text" name="code" class="border p-2 bg-slate-50" placeholder="e.g. 0001" value="{{ old('code', $major->code) }}">
            @error('code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4 flex flex-col gap-2">
            <label>Major Name</label>
            <input type="text" name="name" class="border p-2 bg-slate-50" placeholder="e.g. S1 Teknik Informatika" value="{{ old('name', $major->name) }}">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4 flex flex-col gap-2">
            <label>Description <span class="text-red-500">*</span></label>
            <textarea name="description" class="border p-2 bg-slate-50" placeholder="Enter major description" rows="4">{{ old('description', $major->description) }}</textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="flex gap-2 justify-end">
            <a href="{{ route('majors.index') }}" class="px-4 py-2 border border-zinc-400">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-yellow-50 border border-yellow-500 text-yellow-500">Update Major</button>
        </div>
        <div class="mt-4 p-3 bg-indigo-50 border border-indigo-200 text-indigo-700 text-sm">
            Opsi AI Insight tersedia di halaman list/detail major, lengkap dengan pilihan provider AI.
        </div>
    </form>
</x-default-layout>