<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 space-y-4">
        <h1 class="text-2xl font-bold">Ubah Kategori</h1>
        @error('name') <p class="text-red-700">{{ $message }}</p> @enderror
        <form method="POST" action="{{ route('categories.update', $category) }}" class="flex gap-2">
            @csrf @method('PUT')
            <input name="name" value="{{ old('name', $category->name) }}" class="border rounded flex-1" required>
            <button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
