<?php
namespace App\Http\Controllers;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\support\Facades\Storage;

class ItemController extends Controller
{
    // Display all items
    
    public function index(Request $request)
    {
        $query = Item::with(['category', 'user']);

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $items = $query->latest()->get();

        return response()->json($items);
    }

    // Display one item
    public function show($id)
    {
        $item = Item::with(['category', 'user'])
            ->findOrFail($id);

        return response()->json($item);
    }

    // Create a new item
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:perdu,trouve',
            'location' => 'required|string|max:255',
            'date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpj,webp|max:2048',
        ]);
        if ($request->hasFile('image')){
            $validated['image']=$request->file('image')
                ->store('items','public');
        }

        $validated['user_id'] = $request->user()->id;

        $item = Item::create($validated);

        return response()->json([
            'message' => 'Item created successfully',
            'item' => $item
        ], 201);
    }

    // Update an item
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        if ($request->user()->id !== $item->user_id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'sometimes|exists:categories,id',
            'type' => 'sometimes|in:perdu,trouve',
            'location' => 'sometimes|string|max:255',
            'date' => 'nullable|date',
        ]);

        $item->update($validated);

        return response()->json([
            'message' => 'Item updated successfully',
            'item' => $item
        ]);
    }

    // Delete an item
    public function destroy(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        if ($request->user()->id !== $item->user_id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $item->delete();

        return response()->json([
            'message' => 'Item deleted successfully'
        ]);
    }
}
