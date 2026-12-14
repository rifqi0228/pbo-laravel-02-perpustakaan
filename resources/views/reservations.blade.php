<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 space-y-4">
        <a href="{{ route('dashboard') }}" class="underline">Kembali</a>
        <h1 class="text-2xl font-bold">Antrean Reservasi</h1>
        @if (session('success')) <p class="text-green-700">{{ session('success') }}</p> @endif
        @if (session('error')) <p class="text-red-700">{{ session('error') }}</p> @endif

        <form method="POST" action="{{ route('reservations.store') }}" class="flex flex-wrap gap-2">
            @csrf
            <select name="member_id" class="border rounded" required>
                <option value="">Pilih anggota</option>
                @foreach ($members as $member) <option value="{{ $member->id }}">{{ $member->name }}</option> @endforeach
            </select>
            <select name="item_id" class="border rounded" required>
                <option value="">Pilih koleksi</option>
                @foreach ($items as $item) <option value="{{ $item->id }}">{{ $item->title }} (stok {{ $item->stock }})</option> @endforeach
            </select>
            <button class="px-4 py-2 bg-gray-800 text-white rounded">Reservasi</button>
        </form>

        @forelse ($reservations as $r)
            <div class="flex justify-between p-3 bg-white rounded shadow">
                <span>{{ $r->member->name }} - {{ $r->item->title }} ({{ $r->status === 'ready' ? 'siap diambil' : 'menunggu' }})</span>
                <form method="POST" action="{{ route('reservations.destroy', $r) }}" onsubmit="return confirm('Batalkan?')">
                    @csrf @method('DELETE')
                    <button class="text-red-700">Batalkan</button>
                </form>
            </div>
        @empty
            <p>Belum ada antrean.</p>
        @endforelse
    </div>
</x-app-layout>
