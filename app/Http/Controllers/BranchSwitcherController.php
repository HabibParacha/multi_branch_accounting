<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\JsonResponse;

class BranchSwitcherController extends Controller
{
    public function switch(Branch $branch): JsonResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        session([
            'current_branch_id'   => $branch->id,
            'current_branch_name' => $branch->name,
        ]);

        return response()->json([
            'success' => true,
            'branch'  => [
                'id'   => $branch->id,
                'name' => $branch->name,
            ],
        ]);
    }

    public function reset(): JsonResponse
    {
        abort_unless(auth()->user()->hasRole('super-admin'), 403);

        session()->forget(['current_branch_id', 'current_branch_name']);

        return response()->json([
            'success' => true,
            'branch'  => null,
        ]);
    }
}