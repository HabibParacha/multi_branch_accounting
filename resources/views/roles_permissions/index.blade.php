@extends('layouts.app')
@section('title', $title ?? env('APP_NAME'))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">{{ $title ?? 'Role Management' }}</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="80">#</th>
                                <th>Role</th>
                                <th>Permissions Count</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($roles as $index => $role)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ ucwords(str_replace('-', ' ', $role->name)) }}</td>
                                    <td>{{ $role->permissions_count }}</td>
                                    <td>
                                        <a href="{{ route('role-permissions.edit', $role->id) }}" class="btn btn-sm btn-primary">
                                            Manage Permissions
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No roles found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

