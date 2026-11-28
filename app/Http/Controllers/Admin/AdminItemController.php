<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class AdminItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['user', 'category', 'location']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        $items = $query->latest()->paginate(20);

        return view('admin.items.index', compact('items'));
    }

    public function verify(Item $item)
    {
        $item->update(['status' => 'verified']);
        return back()->with('success', 'Item berhasil diverifikasi!');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return back()->with('success', 'Item berhasil dihapus!');
    }
}