<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'user';

    public function before(User $user, string $ability): ?bool
    {
        // Deletion is decided below, so nobody removes their own account or locks everyone out.
        return in_array($ability, ['delete', 'deleteAny', 'forceDelete', 'forceDeleteAny'], true) ? null : parent::before($user, $ability);
    }

    public function update(User $user, ?User $target = null): bool
    {
        return $this->allows($user, 'update') && $this->mayManage($user, $target);
    }

    public function delete(User $user, ?User $target = null): bool
    {
        return $this->allows($user, 'delete') && $this->mayManage($user, $target) && ! $target?->is($user);
    }

    private function mayManage(User $user, ?User $target): bool
    {
        return $user->hasRole('super_admin') || ! $target?->hasRole('super_admin');
    }
}
