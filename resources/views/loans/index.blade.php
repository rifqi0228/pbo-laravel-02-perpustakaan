<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-4">
        <a href="{{ route('dashboard') }}" class="underline">Kembali</a>
        <h1 class="text-2xl font-bold">Peminjaman</h1>
        @if (session('success')) <p class="text-green-700">{{ session('success') }}</p> @endif
        @if (session('error')) <p class="text-red-700">{{ session('error') }}</p> @endif

        <form method="POST" action="{{ route('loans.store') }}" class="flex flex-wrap gap-2">
            @csrf
            <select name="member_id" class="border rounded" required>
                <option value="">Pilih anggota</option>
                @foreach ($members as $member) <option value="{{ $member->id }}">{{ $member->name }}</option> @endforeach
            </select>
            <select name="item_id" class="border rounded" required>
                <option value="">Pilih koleksi</option>
                @foreach ($items as $item) <option value="{{ $item->id }}">{{ $item->title }} (stok {{ $item->stock }})</option> @endforeach
            </select>
            <button class="px-4 py-2 bg-gray-800 text-white rounded">Pinjam</button>
        </form>

        <div class="flex gap-4">
            <a class="underline" href="{{ route('loans.index') }}">Semua</a>
            <a class="underline" href="{{ route('loans.index', ['status' => 'active']) }}">Dipinjam</a>
            <a class="underline" href="{{ route('loans.index', ['status' => 'returned']) }}">Dikembalikan</a>
        </div>

        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="w-full text-left">
                <tr><th class="p-2">Anggota</th><th class="p-2">Koleksi</th><th class="p-2">Pinjam</th><th class="p-2">Jatuh tempo</th><th class="p-2">Kembali</th><th class="p-2">Denda</th><th class="p-2">Aksi</th></tr>
                @forelse ($loans as $loan)
                    <tr class="border-t">
                        <td class="p-2">{{ $loan->member->name }}</td>
                        <td class="p-2">{{ $loan->item->title }}</td>
                        <td class="p-2">{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                        <td class="p-2">{{ $loan->due_at->format('d/m/Y') }}</td>
                        <td class="p-2">
                            @if ($loan->returned_at)
                                {{ $loan->returned_at->format('d/m/Y') }}
                            @else
                                <form method="POST" action="{{ route('loans.return', $loan) }}">
                                    @csrf @method('PATCH')
                                    <button class="underline">Kembalikan</button>
                                </form>
                            @endif
                        </td>
                        <td class="p-2">
                            @if ($loan->fine)
                                Rp{{ number_format($loan->fine->amount, 0, ',', '.') }}
                                @if ($loan->fine->is_paid)
                                    (lunas)
                                @else
                                    <form method="POST" action="{{ route('fines.pay', $loan->fine) }}">
                                        @csrf @method('PATCH')
                                        <button class="underline">Bayar</button>
                                    </form>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td class="p-2">
                            @if ($loan->returned_at && (! $loan->fine || $loan->fine->is_paid))
                                <form method="POST" action="{{ route('loans.destroy', $loan) }}" onsubmit="return confirm('Hapus riwayat ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-700">Hapus</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-2" colspan="7">Belum ada peminjaman.</td></tr>
                @endforelse
            </table>
        </div>
        {{ $loans->links() }}
    </div>
</x-app-layout>
