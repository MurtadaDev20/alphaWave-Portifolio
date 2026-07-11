<?php

namespace App\Policies;

class TeamMemberPolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'team_member';
}
