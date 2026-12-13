<div class="row g-3">

    {{-- Party --}}
    <div class="col-md-4">
        <label class="form-label">Customer / Party <span class="text-danger">*</span></label>
        <select class="form-control select2" name="party_id" required>
            <option value="">Select Customer</option>
            @foreach ($parties as $party)
                <option value="{{ $party->id }}" @selected($invoice->party_id == $party->id)>
                    {{ $party->full_name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Invoice Date --}}
    <div class="col-md-3">
        <label class="form-label">Invoice Date</label>
        <input type="date" class="form-control" id="invoice_date" name="invoice_date"
            value="{{ $invoice->invoice_date }}">
    </div>

    {{-- Due Days --}}
    <div class="col-md-2">
        <label class="form-label">Due Days</label>
        <input type="number" class="form-control" id="due_days" name="due_days" value="{{ $invoice->due_days ?? 0 }}"
            min="0">
    </div>

    {{-- Due Date --}}
    <div class="col-md-3">
        <label class="form-label">Due Date</label>
        <input type="date" class="form-control" id="due_date" name="due_date" value="{{ $invoice->due_date }}"
            readonly>
    </div>

    {{-- Broker Name --}}
    <div class="col-md-3">
        <label class="form-label">Broker Name</label>
        <input type="text" class="form-control" name="broker_name" placeholder="Broker Name"
            value="{{ $invoice->broker_name }}">
    </div>

    {{-- Delivery Point --}}
    <div class="col-md-3">
        <label class="form-label">Delivery Point</label>
        <input type="text" class="form-control" name="delivery_point" placeholder="Delivery Point"
            value="{{ $invoice->delivery_point }}">
    </div>

    {{-- Fields moved to summary table --}}

    {{-- Remarks --}}
    <div class="col-md-6">
        <label class="form-label">Remarks</label>
        <textarea class="form-control" name="remarks" rows="1" placeholder="Any remarks...">{{ $invoice->remarks }}</textarea>
    </div>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#invoice_date, #due_days').on('keyup', function() {
                let invoiceDate = $('#invoice_date').val();
                let dueDays = $('#due_days').val();
                if (invoiceDate && dueDays) {
                    let dueDate = new Date(invoiceDate);
                    dueDate.setDate(dueDate.getDate() + parseInt(dueDays));
                    $('#due_date').val(dueDate.toISOString().split('T')[0]);
                }
            });
        });
    </script>
@endpush
