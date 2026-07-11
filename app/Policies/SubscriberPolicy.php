<?php

namespace App\Policies;

class SubscriberPolicy extends BasePermissionPolicy
{
    protected string $permissionPrefix = 'subscriber';
}
