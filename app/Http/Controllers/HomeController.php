<?php
namespace App\Http\Controllers;

use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $lostItems = Item::where('type', 'lost')
            ->where('status', 'verified')
            ->with(['category', 'location', 'user'])
            ->latest()
            ->paginate(6, ['*'], 'lost');
            
        $foundItems = Item::where('type', 'found')
            ->where('status', 'verified')
            ->with(['category', 'location', 'user'])
            ->latest()
            ->paginate(6, ['*'], 'found');

        return view('home', compact('lostItems', 'foundItems'));
    }
}