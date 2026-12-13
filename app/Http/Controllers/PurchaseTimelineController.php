<?php

namespace App\Http\Controllers;

use App\Models\PurchaseTimeline;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseTimelineController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:purchases.update')->only(['store', 'destroy']);
    }

    /**
     * Return JSON list of timelines for a given purchase.
     * GET /purchase-timelines?purchase_id=X
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = PurchaseTimeline::with('createdBy')
                ->where('purchase_id', $request->purchase_id);

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addColumn('created_by', function ($row) {
                    return $row->createdBy?->name ?? '—';
                })
                ->addColumn('actions', function ($row) {
                    return '
                        <button type="button" class="btn btn-sm btn-icon btn-info btn-edit-timeline" data-id="' . $row->id . '"><i class="bx bx-edit"></i></button>
                        <button type="button" class="btn btn-sm btn-icon btn-danger btn-delete-timeline" data-id="' . $row->id . '"><i class="bx bx-trash"></i></button>
                    ';
                })
                ->rawColumns(['actions'])
                ->make(true);
        }
    }

    /**
     * Create or update a timeline entry.
     * POST /purchase-timelines  (with hidden `id` for update)
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'id'          => 'nullable|integer|exists:purchase_timelines,id',
                'purchase_id' => 'required|integer|exists:purchases,id',
                'date'        => 'required|date',
                'title'       => 'nullable|string|max:255',
                'description' => 'nullable|string',
            ]);

            $timeline = PurchaseTimeline::updateOrCreate(
                ['id' => $data['id'] ?? null],
                [
                    'purchase_id' => $data['purchase_id'],
                    'date'        => $data['date'],
                    'title'       => $data['title'] ?? null,
                    'description' => $data['description'] ?? null,
                ]
            );

            $this->updatePurchaseRemarks($data['purchase_id'], $timeline->id);

            return response()->json([
                'message' => 'Timeline entry saved successfully.',
                'data'    => $timeline,
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * Return JSON for a single entry (for edit modal population).
     * GET /purchase-timelines/{id}/edit
     */
    public function edit(PurchaseTimeline $purchaseTimeline)
    {
        try {
            return response()->json([
                'id'          => $purchaseTimeline->id,
                'purchase_id' => $purchaseTimeline->purchase_id,
                'date'        => $purchaseTimeline->date,
                'title'       => $purchaseTimeline->title,
                'description' => $purchaseTimeline->description,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete a timeline entry.
     * DELETE /purchase-timelines/{id}
     */
    public function destroy(PurchaseTimeline $purchaseTimeline)
    {
        try {
            $purchaseTimeline->delete();

            return response()->json(['message' => 'Timeline entry deleted successfully.']);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    private function updatePurchaseRemarks($purchase_id,$purchaseTimeline_id)
    {   
        $latestTimeline = PurchaseTimeline::where('purchase_id', $purchase_id)
        ->orderBy('date','desc')
        ->orderBy('id','desc')
        ->first();

        if($latestTimeline) {
            Purchase::where('id', $purchase_id)->update([
                'remarks' => date('d/m/y', strtotime($latestTimeline->date)) . ' - ' . $latestTimeline->description,
            ]);
        }
    }
}
