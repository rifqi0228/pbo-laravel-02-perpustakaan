<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::when($request->q, fn ($query, $q) => $query
            ->where('name', 'like', "%$q%")->orWhere('member_code', 'like', "%$q%"))
            ->orderBy('name')->get();

        return view('members.index', compact('members'));
    }

    public function store(Request $request)
    {
        Member::create($this->validated($request));

        return back()->with('success', 'Anggota ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->update($this->validated($request, $member->id));

        return redirect()->route('members.index')->with('success', 'Anggota diubah.');
    }

    public function destroy(Member $member)
    {
        if ($member->loans()->exists()) {
            return back()->with('error', 'Anggota punya riwayat peminjaman.');
        }

        $member->delete();

        return back()->with('success', 'Anggota dihapus.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'member_code' => 'required|max:30|unique:members,member_code,' . $id,
            'name' => 'required|max:100',
            'phone' => 'nullable|max:20',
        ]);
    }
}
