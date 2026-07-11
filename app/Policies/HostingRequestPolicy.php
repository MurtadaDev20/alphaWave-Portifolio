<?php

namespace App\Policies;

class HostingRequestPolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'hosting_request';
}
