<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Claim;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();

        $lostItems = Item::where('type', 'lost')->count();

        $foundItems = Item::where('type', 'found')->count();

        $myClaims = Claim::where('user_id', Auth::id())->count();

        return view('dashboard', compact(
            'totalItems',
            'lostItems',
            'foundItems',
            'myClaims'
        ));
    }
}
