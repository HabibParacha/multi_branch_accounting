<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class UnapprovedJournalEntryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:unapproved_journal_entries.view')->only('index');
        $this->middleware('permission:unapproved_journal_entries.approve')->only(['approve', 'bulkApprove']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $request->validate([
                'start_date' => ['nullable', 'date', 'date_format:Y-m-d'],
                'end_date' => ['nullable', 'date', 'date_format:Y-m-d', 'after_or_equal:start_date'],
                'created_by' => ['nullable', 'integer'],
                'updated_by' => ['nullable', 'integer'],
            ]);

            $entries = JournalEntry::query()
                ->with(['party:id,full_name', 'createdBy:id,name', 'updatedBy:id,name', 'branch:id,name'])
                ->unapproved()
                ->when($request->filled('start_date'), fn ($query) => $query->whereDate('date', '>=', $request->start_date))
                ->when($request->filled('end_date'), fn ($query) => $query->whereDate('date', '<=', $request->end_date))
                ->when($request->filled('created_by'), fn ($query) => $query->where('created_by', $request->created_by))
                ->when($request->filled('updated_by'), fn ($query) => $query->where('updated_by', $request->updated_by))
                ->orderByDesc('id');

            return DataTables::eloquent($entries)
                ->addIndexColumn()
                ->addColumn('branch_name', fn ($row) => $row->branch?->name ?? '-')
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="form-check-input entry-checkbox" value="' . $row->id . '">';
                })
                ->addColumn('date', fn ($row) => Carbon::parse($row->date)->format('d-m-Y'))
                ->addColumn('party', fn ($row) => $row->party?->full_name ?? '-')
                ->addColumn('created_by', fn ($row) => $row->createdBy->name ?? '-')
                ->addColumn('updated_by', fn ($row) => $row->updatedBy->name ?? '-')
                ->addColumn('action', function ($row) {
                    return view('journal_entries.unapproved.partials._actions', [
                        'entry' => $row,
                    ])->render();
                })
                ->rawColumns(['checkbox', 'type_badge', 'action'])
                ->make(true);
        }

        return view('journal_entries.unapproved.index', [
            'title' => 'Unapproved Journal Entries',
            'users' => User::ofCurrentBranch()->select('id', 'name')->get(),
            'default_start_date' => Carbon::now()->subDays(30)->format('Y-m-d'),
            'default_end_date' => Carbon::now()->format('Y-m-d')
        ]);
    }

    public function approve(JournalEntry $journalEntry)
    {
        if ($journalEntry->is_approved) {
            return $this->successResponse(
                message: 'Journal entry is already approved.'
            );
        }

        $journalEntry->update([
            'is_approved' => true,
            'updated_by' => auth()->id(),
            'approved_by' => auth()->id(),
        ]);

        return $this->successResponse(
            message: 'Journal entry approved successfully.'
        );
    }

    public function bulkApprove(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => [
                'integer',
                Rule::exists('journal_entries', 'id')->when(
                    auth()->user()->currentBranchId(),
                    fn ($rule, $branchId) => $rule->where('branch_id', $branchId)
                ),
            ],
        ]);

        $updated = JournalEntry::query()
            ->unapproved()
            ->whereIn('id', $validated['ids'])
            ->update([
                'is_approved' => true,
                'updated_by' => auth()->id(),
                'updated_at' => now(),
            ]);

        return $this->successResponse(
            data: ['approved_count' => $updated],
            message: "{$updated} journal entries approved successfully."
        );
    }
}
