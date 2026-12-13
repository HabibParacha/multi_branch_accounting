<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Marka;

class MarkaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q');

        $markas = Marka::where('is_active', true)
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->limit(30)
            ->get()
            ->map(function ($marka) {
                return [
                    'id'   => $marka->id,
                    'text' => $marka->name,
                ];
            });


        return response()->json([
            'results' => $markas
        ]);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:255', 'unique:markas,name'],
            'start_date' => ['sometimes', 'nullable', 'date'],
            'end_date'   => ['sometimes', 'nullable', 'date', 'after_or_equal:start_date'],
            'is_active'  => ['sometimes', 'boolean'],
        ]);

        // Default to the start and end of the current year if not provided
        $data['start_date'] = $data['start_date'] ?? Carbon::now()->startOfYear()->toDateString();
        $data['end_date']   = $data['end_date']   ?? Carbon::now()->endOfYear()->toDateString();
        $data['is_active']  = $data['is_active']  ?? true;

        $marka = Marka::create($data);

        return response()->json([
            'success' => true,
            'marka'   => [
                'id'   => $marka->id,
                'text' => $marka->name,
            ],
        ]);
    }
}
