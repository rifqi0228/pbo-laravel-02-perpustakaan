<x-app-layout>
    <div class="max-w-xl mx-auto p-6 space-y-4">
        <h1 class="text-2xl font-bold">{{ $item->exists ? 'Ubah' : 'Tambah' }} Koleksi</h1>
        @foreach ($errors->all() as $error) <p class="text-red-700">{{ $error }}</p> @endforeach

        <form method="POST" action="{{ $item->exists ? route('items.update', $item) : route('items.store') }}" class="space-y-3">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <select name="category_id" class="border rounded w-full" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="type" class="border rounded w-full">
                <option value="book" @selected(old('type', $item->type) === 'book')>Buku</option>
                <option value="journal" @selected(old('type', $item->type) === 'journal')>Jurnal</option>
            </select>
            <input name="title" value="{{ old('title', $item->title) }}" placeholder="Judul" class="border rounded w-full" required>
            <input name="author" value="{{ old('author', $item->author) }}" placeholder="Penulis" class="border rounded w-full" required>
            <input name="year" type="number" value="{{ old('year', $item->year) }}" placeholder="Tahun terbit" class="border rounded w-full" required>
            <input name="stock" type="number" min="0" value="{{ old('stock', $item->stock) }}" placeholder="Stok" class="border rounded w-full" required>

            <button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
