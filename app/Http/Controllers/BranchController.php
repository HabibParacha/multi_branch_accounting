<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Party;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function __construct()
    {
        // Branches are shared by the whole company - only super admin manages them
        $this->middleware('role:super-admin');
        $this->middleware('permission:branches.view')->only('index');
        $this->middleware('permission:branches.create')->only('store');
        $this->middleware('permission:branches.update')->only('update');
        $this->middleware('permission:branches.delete')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $branches = Branch::query()
            ->orderByDesc('id')
            ->get();

        return view('branches.index', [
            'title' => 'Branches',
            'branches' => $branches,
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
            'name' => ['required', 'string', 'max:255', 'unique:branches,name'],
            'is_active' => ['required', 'boolean'],
        ]);

        Branch::create($data);

        return redirect()->route('branches.index')
            ->with('success', 'Branch created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Branch $branch)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Branch $branch)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer', Rule::exists('branches', 'id')],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('branches', 'name')->ignore($branch->id),
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        $branch->update([
            'name' => $data['name'],
            'is_active' => $data['is_active'],
        ]);

        return redirect()->route('branches.index')
            ->with('success', 'Branch updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Branch $branch)
    {
        $hasData = User::where('branch_id', $branch->id)->exists()
            || Party::withoutGlobalScopes()->where('branch_id', $branch->id)->exists();

        if ($hasData) {
            return redirect()->route('branches.index')
                ->withErrors(['branch' => 'This branch cannot be deleted because it has users or parties. Mark it inactive instead.']);
        }

        $branch->delete();

        return redirect()->route('branches.index')
            ->with('success', 'Branch deleted successfully.');
    }
}
