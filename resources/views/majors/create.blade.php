<x-default-layout title="Add Major" section_title="Add New Major">
    <form action="{{ route('majors.store') }}" method="POST" class="bg-white p-6 border border-zinc-300 shadow max-w-lg">
        @csrf
        <div class="mb-4 flex flex-col gap-2">
            <label>Major Code</label>
            <input type="text" name="code" class="border p-2 bg-slate-50" placeholder="e.g. 0001" value="{{ old('code') }}">
            @error('code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4 flex flex-col gap-2">
            <label>Major Name</label>
            <input type="text" name="name" class="border p-2 bg-slate-50" placeholder="e.g. S1 Teknik Informatika" value="{{ old('name') }}">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4 flex flex-col gap-2">
            <label>Description <span class="text-red-500">*</span></label>
            <textarea name="description" class="border p-2 bg-slate-50" placeholder="Enter major description" rows="4">{{ old('description') }}</textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="flex gap-2 justify-end">
            <a href="{{ route('majors.index') }}" class="px-4 py-2 border border-zinc-400">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-50 border border-blue-500 text-blue-500">Save Major</button>
        </div>
        <div class="mt-4 p-3 bg-indigo-50 border border-indigo-200 text-indigo-700 text-sm">
            Opsi AI Insight tersedia setelah jurusan tersimpan. Kamu bisa pilih provider AI di halaman list/detail major.
        </div>
    </form>
</x-default-layout>