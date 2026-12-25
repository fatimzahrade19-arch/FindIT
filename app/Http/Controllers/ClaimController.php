<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'message' => 'required|string|min:5'
        ]);

        $claim = Claim::create([
            'item_id' => $data['item_id'],
            'user_id' => $request->user()->id,
            'message' => $data['message'],
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Claim submitted successfully',
            'claim' => $claim
        ], 201);
    }

    public function index(Request $request)
    {
        return response()->json(
            Claim::with(['item', 'user'])
                ->where('user_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }
}