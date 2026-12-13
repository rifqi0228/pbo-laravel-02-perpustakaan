<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 space-y-4">
        <a href="{{ route('dashboard') }}" class="underline">Kembali</a>
        <h1 class="text-2xl font-bold">Anggota</h1>
        @if (session('success')) <p class="text-green-700">{{ session('success') }}</p> @endif
        @if (session('error')) <p class="text-red-700">{{ session('error') }}</p> @endif
        @foreach ($errors->all() as $error) <p class="text-red-700">{{ $error }}</p> @endforeach

        <form method="POST" action="{{ route('members.store') }}" class="flex flex-wrap gap-2">
            @csrf
            <input name="member_code" placeholder="Kode anggota" class="border rounded" required>
            <input name="name" placeholder="Nama" class="border rounded flex-1" required>
            <input name="phone" placeholder="No. HP" class="border rounded">
            <button class="px-4 py-2 bg-gray-800 text-white rounded">Tambah</button>
        </form>

        <form class="flex gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau kode" class="border rounded flex-1">
            <button class="px-4 py-2 border rounded">Cari</button>
        </form>

        @foreach ($members as $member)
            <div class="flex justify-between p-3 bg-white rounded shadow">
                <span>{{ $member->member_code }} - {{ $member->name }} {{ $member->phone }}</span>
                <div class="flex gap-3">
                    <a href="{{ route('members.edit', $member) }}" class="underline">Ubah</a>
                    <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Hapus?')">
                        @csrf @method('DELETE')
                        <button class="text-red-700">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
