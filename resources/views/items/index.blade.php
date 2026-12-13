<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-4">
        <a href="{{ route('dashboard') }}" class="underline">Kembali</a>
        <h1 class="text-2xl font-bold">Koleksi</h1>
        @if (session('success')) <p class="text-green-700">{{ session('success') }}</p> @endif
        @if (session('error')) <p class="text-red-700">{{ session('error') }}</p> @endif

        <form class="flex flex-wrap gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari judul atau penulis" class="border rounded flex-1">
            <select name="type" class="border rounded">
                <option value="">Semua jenis</option>
                <option value="book" @selected(request('type') === 'book')>Buku</option>
                <option value="journal" @selected(request('type') === 'journal')>Jurnal</option>
            </select>
            <button class="px-4 py-2 bg-gray-800 text-white rounded">Cari</button>
        </form>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('items.create') }}" class="underline">+ Tambah koleksi</a>
        @endif

        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="w-full text-left">
                <tr><th class="p-2">Judul</th><th class="p-2">Penulis</th><th class="p-2">Jenis</th><th class="p-2">Kategori</th><th class="p-2">Stok</th><th class="p-2"></th></tr>
                @forelse ($items as $item)
                    <tr class="border-t">
                        <td class="p-2">{{ $item->title }} ({{ $item->year }})</td>
                        <td class="p-2">{{ $item->author }}</td>
                        <td class="p-2">{{ $item->toDomain()->getType() }}</td>
                        <td class="p-2">{{ $item->category->name }}</td>
                        <td class="p-2">{{ $item->stock }}</td>
                        <td class="p-2">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('items.edit', $item) }}" class="underline">Ubah</a>
                                <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm('Hapus?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-700">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-2" colspan="6">Belum ada koleksi.</td></tr>
                @endforelse
            </table>
        </div>
        {{ $items->links() }}
    </div>
</x-app-layout>
