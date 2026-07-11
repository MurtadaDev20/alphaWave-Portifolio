<?php

namespace App\Policies;

class UserPolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'user';
}
