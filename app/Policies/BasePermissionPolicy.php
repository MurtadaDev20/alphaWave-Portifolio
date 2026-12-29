<?php

namespace App\Policies;

use App\Models\User;

abstract class BasePermissionPolicy
{
    protected string $permissionPrefix;

    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super_admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'view');
    }

    public function view(User $user): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user): bool
    {
        return $this->allows($user, 'delete');
    }

    // Filament treats a missing *Any method as "allowed", so bulk actions need these.
    public function deleteAny(User $user): bool
    {
        return $this->allows($user, 'delete');
    }

    public function restoreAny(User $user): bool
    {
        return $this->allows($user, 'restore');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $this->allows($user, 'force_delete');
    }

    public function restore(User $user): bool
    {
        return $this->allows($user, 'restore');
    }

    public function forceDelete(User $user): bool
    {
        return $this->allows($user, 'force_delete');
    }

    public function publish(User $user): bool
    {
        return $this->allows($user, 'publish');
    }

    public function export(User $user): bool
    {
        return $this->allows($user, 'export');
    }

    protected function allows(User $user, string $action): bool
    {
        return $user->can("{$action} {$this->permissionPrefix}");
    }
}