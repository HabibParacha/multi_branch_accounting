<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:cities.view')->only('index');
        $this->middleware('permission:cities.create')->only('store');
        $this->middleware('permission:cities.update')->only('update');
        $this->middleware('permission:cities.delete')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cities = City::query()
        ->withExists('parties')
        ->orderByDesc('id')
        ->get();

        return view('cities.index', [
            'title' => 'Cities',
            'cities' => $cities,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:cities,name'],
            'is_active' => ['required', 'boolean'],
        ]);

        City::create($data);

        return redirect()->route('cities.index')
            ->with('success', 'City created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(City $city)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(City $city)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, City $city)
    {
        $data = $request->validate([
            'city_id' => ['required', 'integer', Rule::exists('cities', 'id')],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cities', 'name')->ignore($city->id),
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        $city->update([
            'name' => $data['name'],
            'is_active' => $data['is_active'],
        ]);

        return redirect()->route('cities.index')
            ->with('success', 'City updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        $city->delete();

        return redirect()->route('cities.index')
            ->with('success', 'City deleted successfully.');
    }
}
