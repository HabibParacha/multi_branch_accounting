@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h4 class="fw-bold mb-1">Team Permissions Overview</h4>
                <p class="text-muted mb-0">Current access levels across all roles</p>
            </div>
            <a href="{{ route('role-permissions.edit') }}" class="btn btn-primary">
                <i class="bi bi-pencil-square me-2"></i>Edit Permissions
            </a>
        </div>

        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-shield-check fs-4 text-success"></i>
                    <h5 class="mb-0 fw-semibold ">Permissions by Module</h5>
                </div>
            </div>

            <!-- Role Headers (Shown Once) -->
            <div class="bg-skote border-bottom py-3 px-4">
                <div class="row">
                    <div class="col-5">
                        <strong class="text-white">Module &amp; Permission</strong>
                    </div>
                    @foreach ($roleNames as $roleName)
                        <div class="col text-center">
                            
                            <span class="fw-semibold text-white">
                                {{ ucfirst($roleName) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-body p-0">
                <div class="accordion" id="permissionsAccordion">
                    @foreach ($groupedPermissions as $moduleKey => $modulePermissions)
                        {{-- Party sensitivity is disabled: hidden only, so saving keeps the assigned permissions --}}
                        <div class="accordion-item border-0 border-bottom {{ $moduleKey === 'party_sensitivity' ? 'd-none' : '' }}">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-light fw-semibold" type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#module-{{ str_replace(['.', '_'], '-', $moduleKey) }}">
                                    {{ $formattedModules[$moduleKey] ?? ucwords(str_replace(['.', '_'], ' ', $moduleKey)) }}
                                </button>
                            </h2>
                            <div id="module-{{ str_replace(['.', '_'], '-', $moduleKey) }}" 
                                 class="accordion-collapse collapse show">
                                <div class="accordion-body p-0">
                                    <table class="table table-borderless mb-0 permission-table">
                                        <tbody>
                                            @foreach ($modulePermissions as $permission)
                                                <tr>
                                                    <td class="fw-medium ps-4" style="width: 45%;">
                                                        @php
                                                            $actionPart = substr($permission->name, strlen($moduleKey) + 1);
                                                            $action = str_replace(['.', '_'], ' ', $actionPart);
                                                            echo ucwords(trim($action));
                                                        @endphp
                                                    </td>
                                                    
                                                    @foreach ($roleNames as $roleName)
                                                        <td class="text-center" style="width: {{ 55 / count($roleNames) }}%;">
                                                            @if (in_array($permission->id, $assignedMap[$roleName] ?? []))
                                                                <span class="text-success fs-4">
                                                                    <i class="mdi mdi-check-circle"></i>
                                                                </span>
                                                            @else
                                                                <span class="text-danger fs-4 opacity-75">
                                                                    <i class="mdi mdi-close-circle"></i>
                                                                </span>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-footer bg-light py-3">
                <div class="d-flex gap-4 justify-content-center small text-muted">
                    <div><i class="bi bi-check-circle-fill text-success me-1"></i>Has Permission</div>
                    <div><i class="bi bi-x-circle-fill text-danger me-1"></i>No Access</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
