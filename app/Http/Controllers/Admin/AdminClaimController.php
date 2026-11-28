<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use Illuminate\Http\Request;

class AdminClaimController extends Controller
{
    public function index()
    {
        $claims = Claim::with(['user', 'item.category'])
            ->latest()
            ->paginate(20);

        return view('admin.claims.index', compact('claims'));
    }

    public function approve(Request $request, Claim $claim)
    {
        $claim->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes,
        ]);

        // Update status item
        $claim->item->update(['status' => 'claimed']);

        return back()->with('success', 'Klaim berhasil disetujui!');
    }

    public function reject(Request $request, Claim $claim)
    {
        $claim->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'Klaim ditolak!');
    }

    /**
     * Menampilkan bukti klaim
     */
    public function showProof(Claim $claim)
    {
        return view('admin.claims.proof', compact('claim'));
    }

    /**
     * (Opsional) Hapus klaim
     */
    public function destroy(Claim $claim)
    {
        $claim->delete();

        return back()->with('success', 'Klaim berhasil dihapus.');
    }
}
