<?php

namespace App\Http\Controllers;

use App\Models\Marka;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class MarkaController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:markas.view')->only('index');
        $this->middleware('permission:markas.create')->only('store');
        $this->middleware('permission:markas.update')->only('update');
        $this->middleware('permission:markas.delete')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $markas = Marka::withCount('purchases')
            ->latest('id')
            ->get();

        return view('markas.index', [
            'title' => 'Marka',
            'markas' => $markas,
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
            'name' => ['required', 'string', 'max:255', 'unique:markas,name'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['required', 'boolean'],
        ]);

        Marka::create($data);

        return redirect()
            ->route('markas.index')
            ->with('success', 'Marka created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Marka $marka)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marka $marka)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Marka $marka)
    {
        $data = $request->validate([
            'markas_id' => ['required', 'integer', Rule::exists('markas', 'id')],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('markas', 'name')->ignore($marka->id),
            ],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['required', 'boolean'],
        ]);

        $marka->update([
            'name' => $data['name'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'is_active' => $data['is_active'],
        ]);

        return redirect()
            ->route('markas.index')
            ->with('success', 'Marka updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marka $marka)
    {
        $marka->delete();

        return redirect()
            ->route('markas.index')
            ->with('success', 'Marka deleted successfully.');
    }
}