<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 space-y-4">
        <a href="{{ route('dashboard') }}" class="underline">Kembali</a>
        <h1 class="text-2xl font-bold">Kategori</h1>
        @if (session('success')) <p class="text-green-700">{{ session('success') }}</p> @endif
        @if (session('error')) <p class="text-red-700">{{ session('error') }}</p> @endif
        @error('name') <p class="text-red-700">{{ $message }}</p> @enderror

        <form method="POST" action="{{ route('categories.store') }}" class="flex gap-2">
            @csrf
            <input name="name" placeholder="Nama kategori" class="border rounded flex-1" required>
            <button class="px-4 py-2 bg-gray-800 text-white rounded">Tambah</button>
        </form>

        @foreach ($categories as $category)
            <div class="flex justify-between p-3 bg-white rounded shadow">
                <span>{{ $category->name }} ({{ $category->items_count }})</span>
                <div class="flex gap-3">
                    <a href="{{ route('categories.edit', $category) }}" class="underline">Ubah</a>
                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus?')">
                        @csrf @method('DELETE')
                        <button class="text-red-700">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
