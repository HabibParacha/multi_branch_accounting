@if(auth()->user()->hasRole('super-admin'))
    <div class="dropdown d-inline-block">
        <button type="button" class="btn header-item waves-effect"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="mdi mdi-office-building me-1"></i>
            <span class="d-none d-xl-inline-block ms-1" id="current-branch-label">
                {{ session('current_branch_name', 'All Branches') }}
            </span>
            <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
        </button>

        <div class="dropdown-menu dropdown-menu-end" id="branch-switcher-menu">
            <a href="javascript:void(0)"
               class="dropdown-item branch-switch-link {{ !session('current_branch_id') ? 'active' : '' }}"
               data-url="{{ route('branch.reset') }}">
                All Branches
                <small class="d-block text-muted">View only - pick a branch to add records</small>
            </a>

            <div class="dropdown-divider"></div>

            @foreach($branches as $branch)
                <a href="javascript:void(0)"
                   class="dropdown-item branch-switch-link {{ session('current_branch_id') == $branch->id ? 'active' : '' }}"
                   data-url="{{ route('branch.switch', $branch) }}">
                    {{ $branch->name }}
                </a>
            @endforeach
        </div>
    </div>
@elseif(auth()->user()->branch)
    {{-- Branch users: show their branch, no switching --}}
    <div class="d-inline-block">
        <span class="btn header-item d-flex align-items-center">
            <i class="mdi mdi-office-building me-1"></i>
            <span class="d-none d-xl-inline-block ms-1">{{ auth()->user()->branch->name }}</span>
        </span>
    </div>
@endif