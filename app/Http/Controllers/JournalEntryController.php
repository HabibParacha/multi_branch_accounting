<?php

namespace App\Http\Controllers;

use App\Http\Requests\JournalEntryRequest;
use App\Models\JournalEntry;
use App\Models\Party;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class JournalEntryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:journal_entries.view')->only(['index', 'show']);
        $this->middleware('permission:journal_entries.create') ->only(['create', 'store']);
        $this->middleware('permission:journal_entries.update')->only(['edit', 'update']);
        $this->middleware('permission:journal_entries.delete')->only(['destroy']);
        $this->middleware('branch.selected')->only(['create', 'store']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {

                $request->validate([
                    'start_date' => 'nullable|date|date_format:Y-m-d',
                    'end_date'   => 'nullable|date|date_format:Y-m-d',
                    'created_by' => 'nullable|integer',
                    'type'       => 'nullable|in:debit,credit',   
                ]);

                $data = JournalEntry::query()
                    ->with(['party:id,full_name,sensitivity','createdBy:id,name','updatedBy:id,name','branch:id,name'])
                    ->visibleTo(auth()->user())
                    ->when($request->filled('start_date'), fn($q) => $q->whereDate('date', '>=', $request->start_date))
                    ->when($request->filled('end_date'), fn($q) => $q->whereDate('date', '<=', $request->end_date))
                    ->when($request->filled('created_by'), fn($q) => $q->where('created_by', $request->created_by))
                    ->when($request->filled('updated_by'), fn($q) => $q->where('updated_by', $request->updated_by))
                    ->when($request->filled('type'), fn($q) => $q->where('type', $request->type))
                    ->latest();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch_name', fn($row) => $row->branch?->name ?? '-')
                    ->addColumn('date', fn($row) => date('d-m-Y', strtotime($row->date)))

                    ->addColumn('created_by', fn($row) => $row->createdBy->name ?? '-')
                    ->addColumn('updated_by', fn($row) => $row->updatedBy->name ?? '-')

                    ->addColumn('is_approved', fn($row) => $row->is_approved
                        ? '<i class="mdi mdi-check-circle text-success"></i>'
                        : '<i class="mdi mdi-close-circle text-danger"></i>'
                    )
                   
                    ->addColumn('action', function ($row) {
                        return view('journal_entries.partials._actions', ['id' => $row->id ])->render();
                    })
                    ->rawColumns(['action','is_approved'])
                    ->make(true);
            }
            return view('journal_entries.index',[
                'title' => 'Journal Entries',
                'users' => \App\Models\User::ofCurrentBranch()->select('id', 'name')->get(),
                'default_start_date' => \Carbon\Carbon::now()->subDays(30)->format('Y-m-d'),
                'default_end_date' => \Carbon\Carbon::now()->format('Y-m-d')
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse(
                message: 'An error occurred while fetching data: ' . $e->getMessage(),
                statusCode: 500
            );
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        if (!$request->has('date')) {
            return redirect()->route('journal-entries.create', [
                'date' => date('Y-m-d')
            ]);
        }

        $date = $request->date;

    
        return view('journal_entries.create',[
            'date' => $date,
            'parties' => Party::visibleTo(auth()->user())->active()->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JournalEntryRequest $request)
    {
        
        
        $validated = $request->validated();
        // If the user has permission to auto-approve journal entries,
        // automatically approve the entry and record the current user as the approver.
        $canAutoApprove = auth()->user()->can('journal_entries.auto_approve_entries');

        $validated['is_approved'] = $canAutoApprove;
        $validated['approved_by'] = $canAutoApprove ? auth()->id() : null;
        
        $journalEntry = JournalEntry::create($validated);
        
        // Save attachments using Spatie Media Library
        if ($request->hasFile('attachments')) {

            foreach ($request->file('attachments') as $file) {

                $journalEntry
                    ->addMedia($file)
                    ->preservingOriginal()
                    ->toMediaCollection($validated['type']);
            }
        }

        return $this->successResponse(
            data: null,
            message: "{$journalEntry->type}  Entry created successfully!"
        );
        
        
        
    }

    /**
     * Display the specified resource.
     */
    public function show(JournalEntry $journalEntry)
    {
        $this->authorize('view',$journalEntry); 
    
        $journalEntry->load('party:id,full_name,sensitivity');
        $attachments = $journalEntry->getMedia($journalEntry->type);


        return view('journal_entries.show', [
            'entry' => $journalEntry,
            'attachments' => $attachments,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JournalEntry $journalEntry)
    {
        $this->authorize('update',$journalEntry);
        $journalEntry->load('party:id,full_name,sensitivity');
        $attachments = $journalEntry->getMedia($journalEntry->type);

        return view('journal_entries.edit', [
            'entry' => $journalEntry,
            'attachments' => $attachments,
            'parties' => Party::visibleTo(auth()->user())->active()->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JournalEntryRequest $request, JournalEntry $journalEntry)
    {
        $this->authorize('update',$journalEntry);
        $validated = $request->validated();
        $journalEntry->update($validated);
        
        // Save attachments using Spatie Media Library
        if ($request->hasFile('attachments')) {

            foreach ($request->file('attachments') as $file) {

                $journalEntry
                    ->addMedia($file)
                    ->preservingOriginal()
                    ->toMediaCollection($validated['type']);
            }
        }

        return $this->successResponse(
            data: null,
            message: "{$journalEntry->type}  Entry updated successfully!"
        );

        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JournalEntry $journalEntry)
    {
        $journalEntry->delete();

        
        return $this->successResponse(
            data: null,
            message: 'Journal entry deleted successfully!'
        );
    }


}
