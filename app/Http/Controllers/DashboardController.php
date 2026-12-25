<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use App\Models\Claim;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_items' => Item::count(),
            'total_users' => User::count(),
            'total_claims' => Claim::count(),
            'pending_claims' => Claim::where(
                'status', 'pending'
            )->count(),
            'approved_claims' => Claim::where(
                'status', 'approved'
            )->count(),
            'rejected_claims' => Claim::where(
                'status', 'rejected'
            )->count(),
        ]);
    }
}