<?php

namespace App\Policies;

class ServicePolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'service';
}
