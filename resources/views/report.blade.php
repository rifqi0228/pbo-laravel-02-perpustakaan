<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-4">
        <a href="{{ route('dashboard') }}" class="underline">Kembali</a>
        <h1 class="text-2xl font-bold">Laporan Peminjaman</h1>
        @foreach ($errors->all() as $error) <p class="text-red-700">{{ $error }}</p> @endforeach

        <form class="flex flex-wrap gap-2">
            <input type="date" name="from" value="{{ $from }}" class="border rounded">
            <input type="date" name="to" value="{{ $to }}" class="border rounded">
            <button class="px-4 py-2 bg-gray-800 text-white rounded">Tampilkan</button>
        </form>

        <p>Total peminjaman: {{ $loans->count() }} | Total denda: Rp{{ number_format($loans->sum(fn ($l) => $l->fine?->amount ?? 0), 0, ',', '.') }}</p>

        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="w-full text-left">
                <tr><th class="p-2">Tanggal</th><th class="p-2">Anggota</th><th class="p-2">Koleksi</th><th class="p-2">Status</th><th class="p-2">Denda</th></tr>
                @forelse ($loans as $loan)
                    <tr class="border-t">
                        <td class="p-2">{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                        <td class="p-2">{{ $loan->member->name }}</td>
                        <td class="p-2">{{ $loan->item->title }}</td>
                        <td class="p-2">{{ $loan->returned_at ? 'Dikembalikan' : 'Dipinjam' }}</td>
                        <td class="p-2">Rp{{ number_format($loan->fine?->amount ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td class="p-2" colspan="5">Tidak ada data.</td></tr>
                @endforelse
            </table>
        </div>
    </div>
</x-app-layout>
