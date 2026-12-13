<?php

namespace App\Http\Controllers;

use App\Enums\Sensitivity;
use App\Http\Requests\StorePartyRequest;
use App\Http\Requests\UpdatePartyRequest;
use App\Models\City;
use App\Models\JournalEntry;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PartyController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:parties.view'  )->only(['index', 'show']);
        $this->middleware('permission:parties.create')->only(['create', 'store']);
        $this->middleware('permission:parties.update')->only(['edit', 'update']);
        $this->middleware('permission:parties.delete')->only(['destroy']);
        $this->middleware('branch.selected')->only(['create', 'store']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
      
        try {
            if ($request->ajax()) {
                $data = Party::query()
                ->with(['city','branch'])
                ->visibleTo(auth()->user())
                ->when($request->filled('city_id'), fn ($query) =>
                    $query->where('city_id', $request->city_id)
                )
                // ->when($request->filled('sensitivity'), fn ($query) =>
                //     $query->where('sensitivity', $request->sensitivity)
                // )
                ->when($request->filled('is_active'), fn ($query) =>
                    $query->where('is_active', $request->is_active)
                )
                ->latest()
                ->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch_name', fn ($row) => $row->branch?->name ?? '-')
                    ->addColumn('is_active', function ($row) {
                        return $row->is_active
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-danger">Inactive</span>';
                    })
                    // ->editColumn('sensitivity', fn ($row) => Sensitivity::from($row->sensitivity)->badgeHtml())
                    ->addColumn('action', function ($row) {
                        return view('parties._actions', [
                            'id' => $row->id
                        ])->render();
                    })
                    ->rawColumns(['action', 'is_active'])
                    ->make(true);
            }

            return view('parties.index', [
                'title' => 'Party',
                'cities' => City::query()->active()->get(),
                // 'sensitivities' => Sensitivity::cases(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'An error occurred while fetching data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $party = new Party();
        $party->is_active = true;
        // $party->sensitivity = 'medium';

        $cities = City::query()->active()->get();
        return view('parties.create', [
            'title' => 'Create Party',
            'cities' => City::query()->active()->get(),
            'party' => $party
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePartyRequest $request)
    {
        $data = $request->validated();

        $data['full_name']  = trim($data['first_name'] . ' ' . ($data['last_name'] ?? ''));

        DB::transaction(function () use ($data) {
            $party = Party::create($data);

            $this->syncOpeningBalanceEntry($party);
        });

        return redirect()->route('parties.index')
            ->with('success', 'Party created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Party $party)
    {
        $this->authorize('update', $party);

        return view('parties.edit', [
            'title' => 'Edit Party',
            'party' => $party,
            'cities' => City::query()->active()->get(),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Party $party)
    {
        $this->authorize('view', $party);

        $party->load('city');

        return view('parties.show', [
            'title' => 'Party Details',
            'party' => $party,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePartyRequest $request, Party $party)
    {
        $this->authorize('update', $party);

        $data = $request->validated();

        $data['full_name']  = trim($data['first_name'] . ' ' . ($data['last_name'] ?? ''));

        DB::transaction(function () use ($party, $data) {
            $party->update($data);

            $this->syncOpeningBalanceEntry($party);
        });

        return redirect()->route('parties.index')
            ->with('success', 'Party updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Party $party)
    {
        $this->authorize('delete', $party);

        if (! $this->canDelete($party)) {
            return response()->json([
                'status' => 'error',
                'message' => 'This party cannot be deleted because it has related ledgers.'
            ], 422);
        }

        $party->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data deleted successfully!'
        ]);
    }

    private function canDelete(Party $party): bool
    {
        return ! $party->ledgers()->exists();
    }

    public function getFirstAvailableCode()
    {
        return response()->json([
            'status' => 'success',
            'code'   => Party::getFirstAvailablePartyCode()
        ]);
    }


    private function syncOpeningBalanceEntry(Party $party): void
    {
        $amount = (float) $party->opening_balance;
        $type = $party->opening_balance_type;

        $journalEntry = $party->opening_journal_entry_id
            ? JournalEntry::where('party_id', $party->id)->find($party->opening_journal_entry_id)
            : null;

        if ($amount <= 0) {
            if ($journalEntry) {
                $journalEntry->delete();
            }

            if ($party->opening_journal_entry_id) {
                $party->update(['opening_journal_entry_id' => null]);
            }

            return;
        }

        $canAutoApprove = auth()->user()->can('journal_entries.auto_approve_entries');

        $journalEntryData = [
            'date' => date('Y-m-d'),
            'party_id' => $party->id,
            'narration' => 'Opening Balance',
            'type' => $type,
            'debit' => $type == 'debit' ? $amount : 0,
            'credit' => $type == 'credit' ? $amount : 0,
            // 'sensitivity' => $party->sensitivity,
            'is_approved' => $canAutoApprove,
            'approved_by' => $canAutoApprove ? auth()->id() : null,
            'branch_id' => $party->branch_id,
        ];

        if ($journalEntry) {
            $sameAmount = (float) $journalEntry->debit === (float) $journalEntryData['debit']
                && (float) $journalEntry->credit === (float) $journalEntryData['credit'];

            $sameType = $journalEntry->type === $journalEntryData['type'];

            if ($sameAmount && $sameType) {
                return;
            }

            $journalEntry->update($journalEntryData);

            return;
        }

        $journalEntry = JournalEntry::create($journalEntryData);

        $party->update([
            'opening_journal_entry_id' => $journalEntry->id
        ]);
    }
}
