<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->q, fn ($query, $q) => $query->where(
                fn ($w) => $w->where('title', 'like', "%$q%")->orWhere('author', 'like', "%$q%")
            ))
            ->when($request->type, fn ($query, $type) => $query->where('type', $type))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        return $this->form(new Item());
    }

    public function store(Request $request)
    {
        Item::create($this->validated($request));

        return redirect()->route('items.index')->with('success', 'Koleksi ditambahkan.');
    }

    public function edit(Item $item)
    {
        return $this->form($item);
    }

    public function update(Request $request, Item $item)
    {
        $item->update($this->validated($request));

        return redirect()->route('items.index')->with('success', 'Koleksi diubah.');
    }

    public function destroy(Item $item)
    {
        if (Loan::where('item_id', $item->id)->exists()) {
            return back()->with('error', 'Koleksi punya riwayat peminjaman.');
        }

        $item->delete();

        return back()->with('success', 'Koleksi dihapus.');
    }

    private function form(Item $item)
    {
        return view('items.form', ['item' => $item, 'categories' => Category::orderBy('name')->get()]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:book,journal',
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|min:1901|max:' . date('Y'),
            'stock' => 'required|integer|min:0',
        ]);
    }
}
