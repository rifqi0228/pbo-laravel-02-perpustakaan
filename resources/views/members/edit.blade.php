<x-app-layout>
    <div class="max-w-xl mx-auto p-6 space-y-4">
        <h1 class="text-2xl font-bold">Ubah Anggota</h1>
        @foreach ($errors->all() as $error) <p class="text-red-700">{{ $error }}</p> @endforeach
        <form method="POST" action="{{ route('members.update', $member) }}" class="space-y-3">
            @csrf @method('PUT')
            <input name="member_code" value="{{ old('member_code', $member->member_code) }}" class="border rounded w-full" required>
            <input name="name" value="{{ old('name', $member->name) }}" class="border rounded w-full" required>
            <input name="phone" value="{{ old('phone', $member->phone) }}" class="border rounded w-full">
            <button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
