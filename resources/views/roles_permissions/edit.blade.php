@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Edit Team Permissions</h4>
                    <p class="text-muted mb-0">Modify access levels across all roles</p>
                </div>
                <a href="{{ route('role-permissions.show') }}" class="btn btn-primary">
                    <i class="mdi mdi-eye"></i>
                    View
                </a>
            </div>

            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-shield-lock fs-4 text-primary"></i>
                        <h5 class="mb-0 fw-semibold">Permissions by Module</h5>
                    </div>
                </div>

                <!-- Role Headers -->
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

                <form action="{{ route('role-permissions.update') }}" method="POST">
                    @csrf
                    @method('PUT')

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
                                                                    $actionPart = substr(
                                                                        $permission->name,
                                                                        strlen($moduleKey) + 1,
                                                                    );
                                                                    $action = str_replace(['.', '_'], ' ', $actionPart);
                                                                    echo ucwords(trim($action));
                                                                @endphp
                                                            </td>

                                                            @foreach ($roleNames as $roleName)
                                                                <td class="text-center"
                                                                    style="width: {{ 55 / count($roleNames) }}%;">
                                                                    <div
                                                                        class="form-check d-inline-flex justify-content-center">
                                                                        <input type="checkbox" class="form-check-input"
                                                                            name="permissions[{{ $roleName }}][]"
                                                                            value="{{ $permission->id }}"
                                                                            {{ in_array($permission->id, $assignedMap[$roleName] ?? []) ? 'checked' : '' }}
                                                                            style="width: 15px; height: 15px; cursor: pointer;border:1px solid black">
                                                                    </div>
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
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-4 small text-muted">
                                <div><i class="bi bi-check-square-fill text-success me-1"></i>Enabled</div>
                                <div><i class="bi bi-square text-secondary me-1"></i>Disabled</div>
                            </div>

                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-check-circle me-2"></i>Save Permissions
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
