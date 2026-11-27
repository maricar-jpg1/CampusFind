<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Display all lost and found items.
     */
    public function index()
    {
        $items = Item::with(['user', 'category'])
            ->latest()
            ->paginate(12);

        return view('items.index', compact('items'));
    }

    /**
     * Display the report item form.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('items.create', compact('categories'));
    }

    /**
     * Save a new lost or found item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'date_reported' => 'required|date',
            'type' => 'required|in:lost,found',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload item image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('items', 'public');
        }

        // Set item owner and initial status
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'reported';

        // Save item
        Item::create($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item reported successfully!');
    }

    /**
     * Display item details.
     */
    public function show(Item $item)
    {
        $item->load(['user', 'category', 'claims']);

        return view('items.show', compact('item'));
    }

    /**
     * Display the edit item form.
     */
    public function edit(Item $item)
    {
        $this->authorizeItem($item);

        $categories = Category::orderBy('name')->get();

        return view('items.edit', compact('item', 'categories'));
    }

    /**
     * Update an existing item.
     */
    public function update(Request $request, Item $item)
    {
        // Check if the logged-in user can edit this item
        $this->authorizeItem($item);

        // Validate submitted information
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'date_reported' => 'required|date',
            'type' => 'required|in:lost,found',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload a replacement image if provided
        if ($request->hasFile('image')) {

            $oldImage = $item->image;

            $newImage = $request->file('image')
                ->store('items', 'public');

            if (!$newImage) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => 'Unable to upload the new image.'
                    ]);
            }

            $validated['image'] = $newImage;

            // Delete old image after successful upload
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        // Update item information
        $item->update($validated);

        return redirect()
            ->route('items.show', $item->id)
            ->with('success', 'Item updated successfully!');
    }

    /**
     * Delete an item.
     */
    public function destroy(Item $item)
    {
        // Check if the logged-in user can delete this item
        $this->authorizeItem($item);

        // Delete associated image
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        // Delete item record
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Item deleted successfully!');
    }

    /**
     * Check if the logged-in user owns the item or is an admin.
     */
    private function authorizeItem(Item $item)
    {
        $user = auth()->user();

        abort_unless(
            $user &&
            (
                $user->id === $item->user_id ||
                $user->role === 'admin'
            ),
            403,
            'You are not authorized to manage this item.'
        );
    }
}
