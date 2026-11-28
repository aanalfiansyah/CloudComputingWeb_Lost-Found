<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Claim;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_lost' => Item::where('type', 'lost')->count(),
            'total_found' => Item::where('type', 'found')->count(),
            'pending_items' => Item::where('status', 'pending')->count(),
            'pending_claims' => Claim::where('status', 'pending')->count(),
            'total_students' => User::where('role', 'student')->count(),
        ];

        $recentItems = Item::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $recentClaims = Claim::with(['user', 'item'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentItems', 'recentClaims'));
    }
}