@extends('layouts.app')
@section('title', 'View Purchase')
@section('content')

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="mb-0">View Purchase #{{ $purchase->id }}</h4>
        </div>
        <div class="col-md-6 d-flex justify-content-end gap-2">
            @can('purchases.update')
                <a href="{{ route('purchases.edit', $purchase->id) }}" class="btn btn-primary">
                    <i class="bx bx-edit"></i> Edit
                </a>
            @endcan
            <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                <span class="icon-base bx bx-arrow-back me-1"></span> Back
            </a>
        </div>
    </div>

    <!-- Purchase Information Card -->
    <div class="card mb-4">
        <div class="card-header border-bottom">
            <h5 class="mb-0">Purchase Information</h5>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-3">
                    <label class="form-label text-muted mb-1">Consignee Name</label>
                    <div class="fw-bold fs-6">{{ $purchase->consignee_name ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted mb-1">Marka</label>
                    <div class="fw-bold fs-6">{{ $purchase->marka->name ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted mb-1">Purchase Date</label>
                    <div class="fw-bold fs-6">{{ $purchase->purchase_date ? \Carbon\Carbon::parse($purchase->purchase_date)->format('d-m-Y') : '-' }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted mb-1">Status</label>
                    <div>
                        <span class="fs-6">{{ $purchase->status->name ?? '-' }}</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted mb-1">BL NO</label>
                    <div class="fw-bold fs-6">{{ $purchase->bill_no ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted mb-1">Invoice No</label>
                    <div class="fw-bold fs-6">{{ $purchase->invoice_no ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted mb-1">Vessel</label>
                    <div class="fw-bold fs-6">{{ $purchase->vessel ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted mb-1">Warehouse</label>
                    <div class="fw-bold fs-6">{{ $purchase->warehouse ?? '-' }}</div>
                </div>
                <div class="col-md-12">
                    <label class="form-label text-muted mb-1">Remarks</label>
                    <div class="fw-bold fs-6">{{ $purchase->remarks ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase Details Table -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="mb-0">Purchase Details</h5>
            <div class="fw-bold">
                Total Purchased: <span class="text-primary">{{ $purchase->total_purchased_qty ?? 0 }}</span> |
                Total Sold: <span class="text-success">{{ $purchase->total_sold_qty ?? 0 }}</span> |
                Total Balance: <span class="text-danger">{{ $purchase->total_balance_qty ?? 0 }}</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Company</th>
                            <th>Lot No</th>
                            <th>Garden</th>
                            <th>Purchased Qty</th>
                            <th>Wgt/Unit</th>
                            <th>Expected Wgt</th>
                            <th>Shortage Wgt</th>
                            <th>Received Wgt</th>
                            <th>Rate</th>
                            <th>Total Amount</th>
                            <th>Sold Qty</th>
                            <th class="pe-3">Remaining Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchase->details as $detail)
                            <tr>
                                <td class="ps-3">{{ $detail->company }}</td>
                                <td>{{ $detail->lot_no }}</td>
                                <td>{{ $detail->garden_name }}</td>
                                <td>{{ $detail->purchased_qty }}</td>
                                <td>{{ $detail->wgt_per_unit }}</td>
                                <td>{{ $detail->expected_wgt }}</td>
                                <td>{{ $detail->shortage_wgt }}</td>
                                <td>{{ $detail->received_wgt }}</td>
                                <td>{{ $detail->rate }}</td>
                                <td><span class="fw-bold">{{ $detail->amount }}</span></td>
                                <td><span class="text-success fw-bold">{{ $detail->sold_qty }}</span></td>
                                <td class="pe-3"><span class="text-danger fw-bold">{{ $detail->balance_qty }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-3">No details found for this purchase.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Timeline -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header border-bottom">
                    <h5 class="mb-0">Timelines</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" style="width: 20%">Date</th>
                                    <th>Description</th>
                                    <th class="pe-3" style="width: 20%">Created By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($timelines as $item)
                                    <tr>
                                        <td class="ps-3 fw-bold text-primary">{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td class="pe-3 text-muted">{{ $item->createdBy->name ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No timelines found for this purchase.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    

        @can(auth()->user()->can('purchases.media_view'))
            <div class="col-md-6">
                <x-attachments :attachments="$attachments" :canDelete="auth()->user()->can('purchases.media_delete')"  />
            </div>
        @endcan
    </div>

@endsection
