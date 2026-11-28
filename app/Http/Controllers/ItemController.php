<?php
namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['category', 'location', 'user'])
            ->where('status', 'verified')
            ->latest()
            ->paginate(15);
        
        return view('items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('items.create', compact('categories', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'type' => 'required|in:lost,found',
            'date' => 'required|date',
            'image' => 'nullable|image|max:2048',
        ]);

        $validated['user_id'] = auth()->id();
        
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('items', 'public');
        }

        Item::create($validated);

        return redirect()->route('items.my-reports')
            ->with('success', 'Laporan berhasil dibuat!');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'location', 'user', 'claims.user']);
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        if ($item->user_id !== auth()->id()) {
            abort(403);
        }
        
        $categories = Category::all();
        $locations = Location::all();
        
        return view('items.edit', compact('item', 'categories', 'locations'));
    }

    public function update(Request $request, Item $item)
    {
        if ($item->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'date' => 'required|date',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($validated);

        return redirect()->route('items.my-reports')
            ->with('success', 'Laporan berhasil diupdate!');
    }

    public function destroy(Item $item)
    {
        if ($item->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }
        
        $item->delete();

        return redirect()->route('items.my-reports')
            ->with('success', 'Laporan berhasil dihapus!');
    }

    public function myReports()
    {
        $myItems = auth()->user()->items()
            ->with(['category', 'location'])
            ->latest()
            ->paginate(10);

        $myClaims = auth()->user()->claims()
            ->with(['item.category'])
            ->latest()
            ->paginate(10);

        return view('items.my-reports', compact('myItems', 'myClaims'));
    }
}