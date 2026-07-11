<?php

namespace App\Policies;

class ProjectRequestPolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'project_request';
}
