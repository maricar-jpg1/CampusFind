<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Claim;
use App\Models\Item;

class ClaimController extends Controller
{
    public function index()
    {
        $claims = auth()->user()->role === 'admin'
            ? Claim::with(['user', 'item'])->latest()->paginate(10)
            : Claim::with(['user', 'item'])
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10);

        return view('claims.index', compact('claims'));
    }

    public function store(Request $request, Item $item)
    {
        abort_if($item->user_id === auth()->id(), 403);

        abort_if(
            !in_array($item->type, ['found']) ||
            in_array($item->status, ['claimed', 'returned']),
            403,
            'This item is not available for claiming.'
        );

        $validated = $request->validate([
            'proof' => 'required|string|min:10|max:2000',
        ]);

        $existingClaim = Claim::where('item_id', $item->id)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->exists();

        if ($existingClaim) {
            return back()->withErrors([
                'proof' => 'You already have a pending claim for this item.',
            ]);
        }

        Claim::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'proof' => $validated['proof'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Claim submitted successfully!');
    }

    public function update(Request $request, Claim $claim)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        if ($claim->status !== 'pending') {
            return back()->withErrors([
                'status' => 'This claim has already been reviewed.',
            ]);
        }

        $claim->update($validated);

        if ($validated['status'] === 'approved') {
            $claim->item->update([
                'status' => 'claimed',
            ]);
        }

        return back()->with('success', 'Claim reviewed successfully!');
    }
}
