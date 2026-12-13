@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))
@section('content')



@push('scripts')
<script>
    $(document).ready(function () {
        // alert('yes');
    });
</script>

@endpush
@endsection