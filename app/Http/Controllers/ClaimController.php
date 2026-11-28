<?php
namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    // Form Ajukan Klaim
    public function create(Request $request)
    {
        $item = Item::findOrFail($request->item_id);
        return view('claims.create', compact('item'));
    }

    // Simpan Klaim ke DB + Upload Gambar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'description' => 'required|string',
            'proof' => 'nullable|image|max:2048', // opsional, max 2MB
        ]);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('proofs', 'public'); // simpan di storage/app/public/proofs
            $validated['proof'] = $path;
        }

        Claim::create($validated);

        return redirect()->route('items.my-reports')
            ->with('success', 'Klaim berhasil diajukan!');
    }

    // Detail Klaim
    public function show(Claim $claim)
    {
        $this->authorize('view', $claim); // pastikan user punya akses
        return view('claims.show', compact('claim'));
    }
}
