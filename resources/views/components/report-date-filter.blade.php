<div class="row g-3 align-items-end">

    <div class="col-md-4">
        <label class="form-label">Period</label>
        <select name="period" id="period" class="form-select report-period">
            <option value="">Custom Range</option>
            <option value="today">Today</option>
            <option value="yesterday">Yesterday</option>
            <option value="this_week">This Week</option>
            <option value="this_month">This Month</option>
            <option value="last_month">Last Month</option>
            <option value="last_3_months">Last 3 Months</option>
            <option value="last_6_months">Last 6 Months</option>
            <option value="this_year">This Year</option>
            <option value="last_year">Last Year</option>
            <option value="all_time">All Time</option>
        </select>
    </div>

    <div class="col-md-4" id="startDateWrapper">
        <label class="form-label">Start Date</label>
        <input type="date" name="start_date" id="start_date"
            class="form-control @error('start_date') is-invalid @enderror"
            value="{{ request('start_date', $startDate) }}">

        @error('start_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>


    <div class="col-md-4">
        <label class="form-label">End Date</label>
        <input type="date" name="end_date" id="end_date"
            class="form-control @error('end_date') is-invalid @enderror" value="{{ request('end_date', $endDate) }}">

        @error('end_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

@push('scripts')
    <script>
        $(document).ready(function() {

            // Formats a Date object using LOCAL year/month/day
            // (avoids the UTC shift caused by toISOString())
            function formatDate(date) {
                let year = date.getFullYear();
                let month = String(date.getMonth() + 1).padStart(2, '0');
                let day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            $('#period').on('change', function() {

                let today = new Date();
                let startDate = null;
                let endDate = null;

                switch ($(this).val()) {

                    case 'today':
                        startDate = new Date(today);
                        endDate = new Date(today);
                        break;

                    case 'yesterday':
                        startDate = new Date(today);
                        startDate.setDate(startDate.getDate() - 1);
                        endDate = new Date(startDate);
                        break;

                    case 'this_week':
                        // Monday as the first day of the week
                        startDate = new Date(today);
                        let day = startDate.getDay(); // Sunday = 0, Monday = 1, ...
                        let diff = day === 0 ? 6 : day - 1;
                        startDate.setDate(startDate.getDate() - diff);

                        endDate = new Date(today);
                        break;

                    case 'this_month':
                        startDate = new Date(today.getFullYear(), today.getMonth(), 1);
                        endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                        break;

                    case 'last_month':
                        startDate = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                        endDate = new Date(today.getFullYear(), today.getMonth(), 0);
                        break;

                    case 'last_3_months':
                        startDate = new Date(today.getFullYear(), today.getMonth() - 2, 1);
                        endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                        break;

                    case 'last_6_months':
                        startDate = new Date(today.getFullYear(), today.getMonth() - 5, 1);
                        endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                        break;

                    case 'this_year':
                        startDate = new Date(today.getFullYear(), 0, 1);
                        endDate = new Date(today.getFullYear(), 11, 31);
                        break;

                    case 'last_year':
                        startDate = new Date(today.getFullYear() - 1, 0, 1);
                        endDate = new Date(today.getFullYear() - 1, 11, 31);
                        break;

                    case 'all_time':
                        $('#start_date').val('');
                        $('#end_date').val('');
                        return;

                    default:
                        return; // Custom Range
                }

                $('#start_date').val(formatDate(startDate));
                $('#end_date').val(formatDate(endDate));
            });

        });
    </script>
@endpush
