<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Enums\StatusType;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $type = $request->type;
        $types = StatusType::cases();

        if ($request->ajax()) {
            $query = Status::query();
            
            if ($type) {
                $query->where('type', $type);
            }

            return \Yajra\DataTables\Facades\DataTables::eloquent($query)
                ->addIndexColumn()
                ->addColumn('type_label', function ($row) {
                    $enum = StatusType::tryFrom($row->type);
                    return $enum ? $enum->name : $row->type;
                })
                ->addColumn('action', function ($row) {
                    return view('statuses._actions', [
                        'row' => $row
                    ])->render();
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('statuses.index', compact('types', 'type'), [
            'title' => 'Statuses'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Status::create($data);

        return redirect()
            ->route('statuses.index', ['type' => $request->type])
            ->with('success', 'Status created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Status $status)
    {
        $data = $request->validate([
            'status_id' => ['required', 'integer', \Illuminate\Validation\Rule::exists('statuses', 'id')],
            'type' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $status->update($data);

        return redirect()
            ->route('statuses.index', ['type' => $request->type])
            ->with('success', 'Status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Status $status)
    {
        $type = $status->type;
        $status->delete();

        return redirect()
            ->route('statuses.index', ['type' => $type])
            ->with('success', 'Status deleted successfully.');
    }
}
