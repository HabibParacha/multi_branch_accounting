<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function __construct()
    {
        // $this->middleware('permission:cities.view')->only('index');
        // $this->middleware('permission:cities.create')->only('store');
    }

    public function index(Request $request)
    {
        $search = $request->get('q');
        
        $cities = City::active()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->limit(30)
            ->get()
            ->map(function ($city) {
                return [
                    'id' => $city->id,
                    'text' => $city->name,
                ];
            });

        return response()->json([
            'results' => $cities
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:cities,name'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $data['is_active'] ?? 1;

        $city = City::create($data);

        return response()->json([
            'success' => true,
            'city' => [
                'id' => $city->id,
                'name' => $city->name,
            ]
        ]);
    }
}
