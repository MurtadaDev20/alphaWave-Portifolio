<?php

namespace App\Policies;

class CounterPolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'counter';
}
