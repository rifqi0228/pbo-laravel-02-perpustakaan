<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-4">
        <h1 class="text-2xl font-bold">Perpustakaan Digital</h1>
        <a class="block p-4 bg-white rounded shadow" href="{{ route('items.index') }}">Koleksi Buku dan Jurnal</a>
        @if (auth()->user()->isAdmin())
            <a class="block p-4 bg-white rounded shadow" href="{{ route('categories.index') }}">Kelola Kategori</a>
            <a class="block p-4 bg-white rounded shadow" href="{{ route('members.index') }}">Kelola Anggota</a>
            <a class="block p-4 bg-white rounded shadow" href="{{ route('loans.index') }}">Peminjaman dan Denda</a>
        @endif
    </div>
</x-app-layout>
