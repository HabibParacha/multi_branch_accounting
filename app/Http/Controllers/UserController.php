<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:users.view')->only(['index']);
        $this->middleware('permission:users.create') ->only(['create', 'store']);
        $this->middleware('permission:users.update')->only(['edit', 'update']);
        $this->middleware('permission:users.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = User::query()

                    ->withoutSuperAdmin()
                    ->ofCurrentBranch()
                    ->with(['roles','branch'])
                    ->orderByDesc('id');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('role', function (User $row) {
                        return $row->roles->pluck('name')
                            ->map(fn (string $role) => '<span class="badge bg-info me-1">' . e(ucwords(str_replace('-', ' ', $role))) . '</span>')
                            ->implode('');
                    })
                    ->addColumn('branch_name', function (User $row) {
                        return $row->branch?->name ?? '-';
                    })
                    ->addColumn('is_active', function ($row) {
                        return $row->is_active
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-danger">Inactive</span>';
                    })
                    ->addColumn('action', function (User $row) {
                        return view('users._actions', [
                            'id' => $row->id,
                        ])->render();
                    })
                    ->rawColumns(['role', 'action','is_active'])
                    ->make(true);
            }

            return view('users.index', [
                'title' => 'Users',
                // Only super admin can create super admins
                'roles' => Role::query()
                    ->when(! auth()->user()->isSuperAdmin(), fn ($query) =>
                        $query->where('name', '!=', UserRole::SUPER_ADMIN->value)
                    )
                    ->orderBy('name')
                    ->get(['id', 'name']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while fetching data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $userId = $request->input('id');

        // Editing: branch admins may only touch users of their own branch
        if ($userId) {
            $this->authorize('update', User::findOrFail($userId));
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'is_active' => $data['is_active'],
            // Branch users always create users in their own branch
            'branch_id' => auth()->user()->isSuperAdmin()
                ? ($data['branch_id'] ?? null)
                : auth()->user()->branch_id,
        ];

        if ($request->filled('password')) {
            $payload['password'] = $data['password'];
        }

        $user = User::updateOrCreate(
            ['id' => $userId],
            $payload
        );

        $user->syncRoles([$data['role']]);

        return response()->json([
            'message' => 'User saved successfully',
            'data' => $user,
            'updated_by' => Auth::id(),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        try {
            return response()->json([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_active' => (bool) $user->is_active,
                'branch_id' => $user->branch_id,
                'role' => $user->roles->pluck('name')->first(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while fetching the record: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        try {
            if ((int) $user->id === (int) Auth::id()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You cannot delete your own account.',
                ], 422);
            }

            $user->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data deleted successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while deleting data: ' . $e->getMessage(),
            ], 500);
        }
    }
}
