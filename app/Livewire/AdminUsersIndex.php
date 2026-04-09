<?php

namespace App\Livewire;

use App\Models\AuditLog;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminUsersIndex extends Component
{
    use WithPagination;

    // ── Tab ──────────────────────────────────────────────────────────────────
    public string $activeTab = 'users';

    // ── Filters ───────────────────────────────────────────────────────────────
    public string $search     = '';
    public string $filterRole = '';
    public string $filterStatus = '';
    public string $sortBy     = 'created_at';
    public string $sortDir    = 'desc';

    protected $queryString = ['search', 'filterRole', 'filterStatus', 'activeTab'];

    // ── Create Modal ──────────────────────────────────────────────────────────
    public bool   $showCreateModal            = false;
    public string $createName                 = '';
    public string $createEmail                = '';
    public string $createPassword             = '';
    public string $createPasswordConfirmation = '';
    public string $createRole                 = 'clinic_admin';

    // ── Edit Modal ────────────────────────────────────────────────────────────
    public bool   $showEditModal  = false;
    public ?int   $editUserId     = null;
    public string $editName       = '';
    public string $editEmail      = '';
    public string $editRole       = '';
    public string $editStatus     = '';

    // ── Roles & Permissions Matrix ────────────────────────────────────────────
    public ?int   $selectedRoleId    = null;
    public array  $rolePermissions   = []; 

    // ── Create/Clone Role Modal ───────────────────────────────────────────────
    public bool   $showRoleModal  = false;
    public string $newRoleName    = '';
    public ?int   $cloneFromRoleId = null;

    protected function rules(): array
    {
        return [
            'createName'                 => 'required|string|max:100',
            'createEmail'                => 'required|email|unique:users,email',
            'createPassword'             => 'required|string|min:8',
            'createPasswordConfirmation' => 'required|same:createPassword',
            'createRole'                 => 'required|string',
        ];
    }

    public function updatingSearch(): void  { $this->resetPage(); }
    public function updatingFilterRole(): void { $this->resetPage(); }
    public function updatingFilterStatus(): void { $this->resetPage(); }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->createName                 = '';
        $this->createEmail                = '';
        $this->createPassword             = '';
        $this->createPasswordConfirmation = '';
        $this->createRole                 = 'clinic_admin';
        $this->showCreateModal            = true;
    }

    public function createUser(UserRepository $repository): void
    {
        $this->validate();

        $user = $repository->create([
            'name'     => $this->createName,
            'email'    => $this->createEmail,
            'password' => $this->createPassword,
            'role'     => $this->createRole,
            'status'   => 'active',
        ]);

        if (Role::where('name', $this->createRole)->where('guard_name', 'web')->exists()) {
            $user->assignRole($this->createRole);
        }

        AuditLog::record('user_created', "Created {$user->email} as {$user->role}", 'User', $user->id);

        $this->showCreateModal = false;
        session()->flash('success', "User {$user->name} created successfully!");
        $this->resetPage();
    }

    public function openEditModal(int $userId): void
    {
        $user = User::findOrFail($userId);
        $this->editUserId = $userId;
        $this->editName   = $user->name;
        $this->editEmail  = $user->email;
        $this->editRole   = $user->role;
        $this->editStatus = $user->status;
        $this->showEditModal = true;
    }

    public function updateUser(UserRepository $repository): void
    {
        $this->validate([
            'editName'   => 'required|string|max:100',
            'editEmail'  => "required|email|unique:users,email,{$this->editUserId}",
            'editRole'   => 'required|string',
            'editStatus' => 'required|in:active,invited,suspended',
        ]);

        $user = $repository->update($this->editUserId, [
            'name'   => $this->editName,
            'email'  => $this->editEmail,
            'role'   => $this->editRole,
            'status' => $this->editStatus,
        ]);

        if (Role::where('name', $this->editRole)->where('guard_name', 'web')->exists()) {
            $user->syncRoles([$this->editRole]);
        }

        $this->showEditModal = false;
        session()->flash('success', "User updated successfully.");
    }

    public function suspendUser(int $userId, UserRepository $repository): void
    {
        $repository->update($userId, ['status' => 'suspended']);
        AuditLog::record('user_suspended', "Suspended user ID: {$userId}", 'User', $userId);
        session()->flash('success', "User has been suspended.");
    }

    public function activateUser(int $userId, UserRepository $repository): void
    {
        $repository->update($userId, ['status' => 'active']);
        AuditLog::record('user_activated', "Activated user ID: {$userId}", 'User', $userId);
        session()->flash('success', "User has been re-activated.");
    }

    public function deleteUser(int $id, UserRepository $repository): void
    {
        if ($id === auth()->id()) {
            session()->flash('error', 'You cannot delete yourself.');
            return;
        }
        $repository->delete($id);
        session()->flash('success', "User deleted successfully.");
        $this->resetPage();
    }

    public function selectRole(int $roleId): void
    {
        $this->selectedRoleId = $roleId;
        $role = Role::findOrFail($roleId);
        $this->rolePermissions = Permission::all()->mapWithKeys(fn ($p) =>
            [$p->id => $role->hasPermissionTo($p->name)]
        )->toArray();
    }

    public function togglePermission(int $permissionId): void
    {
        $this->rolePermissions[$permissionId] = ! ($this->rolePermissions[$permissionId] ?? false);
    }

    public function savePermissions(): void
    {
        if (! $this->selectedRoleId) return;

        $role = Role::findOrFail($this->selectedRoleId);
        $grantedIds = array_keys(array_filter($this->rolePermissions));
        $permissions = Permission::whereIn('id', $grantedIds)->pluck('name')->toArray();
        $role->syncPermissions($permissions);

        session()->flash('success', "Permissions saved for {$role->name}.");
    }

    public function openCreateRoleModal(?int $cloneId = null): void
    {
        $this->newRoleName    = '';
        $this->cloneFromRoleId = $cloneId;
        $this->showRoleModal  = true;
    }

    public function saveRole(): void
    {
        $this->validate(['newRoleName' => 'required|string|max:60|unique:roles,name']);
        $role = Role::create(['name' => $this->newRoleName, 'guard_name' => 'web']);

        if ($this->cloneFromRoleId) {
            $source = Role::findOrFail($this->cloneFromRoleId);
            $role->syncPermissions($source->permissions);
        }

        $this->showRoleModal = false;
        $this->selectRole($role->id);
        session()->flash('success', "Role '{$this->newRoleName}' created.");
    }

    public function deleteRole(int $roleId): void
    {
        $role = Role::findOrFail($roleId);
        if ($role->name === 'super_admin') {
            session()->flash('error', 'Cannot delete the Super Admin role.');
            return;
        }
        $role->delete();
        $this->selectedRoleId  = null;
        session()->flash('success', "Role deleted successfully.");
    }

    public function sortBy(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy  = $column;
            $this->sortDir = 'asc';
        }
    }

    public function render(UserRepository $repository)
    {
        $users = $repository->getAllPaged($this->search, $this->filterRole, $this->filterStatus, 10);

        $roles       = Role::withCount('permissions')->get();
        $permissions = Permission::all()->groupBy(fn ($p) => explode('.', $p->name)[0] ?? 'general');

        if ($this->activeTab === 'roles' && ! $this->selectedRoleId && $roles->isNotEmpty()) {
            $this->selectRole($roles->first()->id);
        }

        $recentLogs = AuditLog::with('user')->latest()->limit(20)->get();

        return view('super-admin.users', [
            'users'          => $users,
            'totalUsers'     => User::count(),
            'activeNow'      => User::where('last_login_at', '>=', now()->subMinutes(15))->count(),
            'totalRoles'     => Role::count(),
            'securityAlerts' => AuditLog::where('event', 'like', '%fail%')->where('created_at', '>=', now()->subDay())->count(),
            'roles'          => $roles,
            'permissions'    => $permissions,
            'recentLogs'     => $recentLogs,
        ])->layout('layouts.super-admin');
    }
}
