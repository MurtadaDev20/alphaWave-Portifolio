<?php

namespace App\Policies;

class SystemPolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'system';
}
