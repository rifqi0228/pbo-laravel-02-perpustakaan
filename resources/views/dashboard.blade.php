<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-4">
        <h1 class="text-2xl font-bold">Perpustakaan Digital</h1>
        <p>Masuk sebagai: <strong>{{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}</strong></p>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
            @foreach ($summary as $label => $value)
                <div class="p-4 bg-white rounded shadow">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="text-xl font-bold">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <a class="block p-4 bg-white rounded shadow" href="{{ route('items.index') }}">Koleksi Buku dan Jurnal</a>
        @if (auth()->user()->isAdmin())
            <a class="block p-4 bg-white rounded shadow" href="{{ route('categories.index') }}">Kelola Kategori</a>
            <a class="block p-4 bg-white rounded shadow" href="{{ route('members.index') }}">Kelola Anggota</a>
            <a class="block p-4 bg-white rounded shadow" href="{{ route('loans.index') }}">Peminjaman dan Denda</a>
            <a class="block p-4 bg-white rounded shadow" href="{{ route('reports.index') }}">Laporan</a>
            <a class="block p-4 bg-white rounded shadow" href="{{ route('reservations.index') }}">Antrean Reservasi</a>
        @endif
    </div>
</x-app-layout>
